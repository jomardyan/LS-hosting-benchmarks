<?php
// Deterministic scoring behavior without starting a live benchmark.
define( 'ABSPATH', __DIR__ . '/' );
function __( $message, $domain = '' ) { return $message; }
function esc_html__( $message, $domain = "" ) { return htmlspecialchars( $message ); }
require dirname( __DIR__ ) . '/src/Benchmark/Scorer.php';
function check( $condition, $message ) {
    if ( ! $condition ) { throw new RuntimeException( $message ); }
}
$scorer = new WPHostingBenchmark\Benchmark\Scorer();
$metric = array( 'category' => 'php_cpu', 'status' => 'success', 'scoring' => array( 'value' => 50, 'poor' => 0, 'excellent' => 100, 'higher_is_better' => true ) );
$scores = $scorer->score_results( array( $metric ) );
check( 50 === $scores['overall'], 'A midpoint metric must receive the midpoint score.' );
check( 100 === $scores['confidence'], 'Successful metrics must have full confidence.' );
$metric['scoring']['value'] = 200;
check( 100 === $scorer->score_results( array( $metric ) )['overall'], 'Scores must be capped at 100.' );
$metric['status'] = 'failed';
check( 0 === $scorer->score_results( array( $metric ) )['overall'], 'Failed required tests must lower the score.' );
echo "4 benchmark scoring regressions passed.\n";

require dirname( __DIR__ ) . '/src/Storage.php';
require dirname( __DIR__ ) . '/src/Benchmark/Execution_Limit_Exception.php';
require dirname( __DIR__ ) . '/src/Benchmark/Time_Guard.php';
require dirname( __DIR__ ) . '/src/Benchmark/Runner.php';
require dirname( __DIR__ ) . '/src/Schedule/Cron.php';

define( 'MINUTE_IN_SECONDS', 60 );
$settings = array();
$cache = $transients = array();
function get_option( $key, $default = false ) {
	return WPHostingBenchmark\Storage::SETTINGS_OPTION === $key ? $GLOBALS['settings'] : $default;
}
function sanitize_key( $value ) { return strtolower( $value ); }
function sanitize_text_field( $value ) { return trim( $value ); }
function current_time( $type ) { return '2026-01-01 10:00:00'; }
function wp_generate_password( $length ) { return str_repeat( 'a', $length ); }
function wp_using_ext_object_cache() { return true; }
function wp_cache_set( $key, $value ) { $GLOBALS['cache'][ $key ] = $value; return true; }
function wp_cache_get( $key ) { return false; } // Simulate a failed read after a successful write.
function wp_cache_delete( $key ) { unset( $GLOBALS['cache'][ $key ] ); }
function set_transient( $key, $value ) { $GLOBALS['transients'][ $key ] = $value; return true; }
function get_transient( $key ) { return false; }
function delete_transient( $key ) { unset( $GLOBALS['transients'][ $key ] ); }
function home_url( $path ) { return 'https://example.test/'; }
function rest_url( $path ) { return home_url( '/' ) . $path; }
function add_query_arg( $args, $url ) { return $url; }
function wp_parse_url( $url, $component ) { return parse_url( $url, $component ); }
function wp_remote_get( $url, $args ) { return $GLOBALS['response']; }
function is_wp_error( $response ) { return false; }
function wp_remote_retrieve_response_code( $response ) { return $response['status']; }
function wp_remote_retrieve_body( $response ) { return $response['body']; }

foreach ( array( array(), array( $metric ) ) as $results ) {
	$scores = $scorer->score_results( $results, 1 );
	check( 0 === $scores['overall'] && 0 === $scores['confidence'], 'Empty or failed runs must not earn runtime points or confidence.' );
}
$metric['status'] = 'success';
$metric['scoring']['value'] = 0;
check( 45 === $scorer->score_results( array( $metric ), 1 )['overall'], 'A real measurement must still include the runtime score.' );

$guard = new class extends WPHostingBenchmark\Benchmark\Time_Guard {
	public function set_budget( $seconds ) {
		$this->started_at              = microtime( true );
		$this->allowed_runtime_seconds = $seconds;
	}
};
$guard->set_budget( 2.9 );
check( 2 === $guard->http_timeout( 10 ), 'Probe timeout must fit within remaining whole seconds.' );
check( 1 === $guard->http_timeout( 1 ), 'A shorter requested timeout must be preserved.' );
$guard->set_budget( 0.9 );
try {
	$guard->http_timeout( 10 );
	throw new LogicException( 'Probes must stop before the remaining budget falls below one second.' );
} catch ( WPHostingBenchmark\Benchmark\Execution_Limit_Exception $expected ) {
}

$storage = new class extends WPHostingBenchmark\Storage {
	public $runs = array();
	public function save_run( array $run ) {
		$this->runs[] = $run;
		return (string) count( $this->runs );
	}
};
$runner = new class( $storage, $scorer ) extends WPHostingBenchmark\Benchmark\Runner {
	protected function get_environment_details() { return array(); }
};
$all_tests = array_column( $runner->get_all_tests(), 'slug' );
$settings['disabled_tests'] = $all_tests;
try {
	$runner->run_benchmark();
	throw new LogicException( 'A run with no enabled tests must be refused.' );
} catch ( RuntimeException $expected ) {
	check( empty( $storage->runs ), 'Empty runs must never replace a saved report.' );
}

$settings['disabled_tests'] = array_diff( $all_tests, array( 'object_cache', 'transients' ) );
$run = $runner->run_benchmark( 'low' );
check( 2 === $run['summary']['failed'], 'Failed cache reads must be reported.' );
check( empty( $cache ) && empty( $transients ), 'Failed cache reads must still clean up both written keys.' );

$settings['disabled_tests'] = array_diff( $all_tests, array( 'loopback_latency', 'rest_posts_latency' ) );
$response = array( 'status' => 302, 'body' => '[]' );
check( 2 === $runner->run_benchmark( 'low' )['summary']['failed'], 'An unresolved redirect is not a successful probe.' );
$response = array( 'status' => 200, 'body' => '{"error":"invalid response"}' );
check( 1 === $runner->run_benchmark( 'low' )['summary']['failed'], 'A JSON object is not a REST collection.' );
$response['body'] = '[]';
check( 2 === $runner->run_benchmark( 'low' )['summary']['success'], 'An empty REST collection is valid.' );

$cron = new WPHostingBenchmark\Schedule\Cron( $runner );
$before = count( $storage->runs );
$cron->run_scheduled_benchmark();
check( $before === count( $storage->runs ), 'A stale cron event must not run when scheduling is disabled.' );
$settings['schedule'] = 'daily';
$settings['default_intensity'] = 'low';
$cron->run_scheduled_benchmark();
check( $before + 1 === count( $storage->runs ) && 'low' === $storage->runs[ $before ]['intensity'], 'Scheduled runs must use the configured intensity.' );
check( empty( $transients ), 'The scheduled lock must be released.' );
echo "Runtime, cleanup, HTTP and scheduling regressions passed.\n";
