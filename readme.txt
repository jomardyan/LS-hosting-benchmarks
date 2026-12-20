=== LS Hosting Benchmarks ===
Requires at least: 6.5
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.1.2
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html
Tags: benchmark, performance, hosting, diagnostics, admin

Measure WordPress hosting performance, compare reports over time and export results in JSON or CSV.

== Description ==

LS Hosting Benchmarks runs short diagnostics for PHP, CPU, memory, database, autoloaded option footprint, filesystem, cache, real-world WordPress request paths, loopback latency, and WordPress bootstrap timing.

Features include:

* Administrator dashboard, WP-CLI commands and optional daily or weekly WP-Cron runs
* Transparent 0-100 scoring with category scores
* Real-world content query and REST API request coverage
* Environment details and recommendations
* Configurable history, side-by-side comparisons and Site Health integration
* JSON and CSV exports
* Uninstall cleanup

== Installation ==

1. Upload the installation ZIP under Plugins → Add New Plugin → Upload Plugin.
2. Activate the plugin through the Plugins screen in WordPress.
3. Open the **LS Hosting Benchmarks** admin page.

== Frequently Asked Questions ==

= Is this safe for shared hosting? =

Benchmarks consume CPU, memory, database and filesystem resources. Start with a low intensity outside peak hours, review your hosting provider’s limits and keep scheduling off until you have tested a manual run.

= Does this expose public benchmark endpoints? =

No. Dashboard actions require `manage_options` and valid nonces.

= Where is history stored? =

History is stored in the `wp_hosting_benchmark_history` option.

== Screenshots ==

1. Low-intensity report with category scores, test coverage and a cache recommendation.

== Changelog ==

= 1.1.2 =
* Refresh release documentation and record verified WordPress/PHP compatibility, dependency checks and coverage limits.


= 1.1.0 =
* New Settings page: default intensity, history limit (1–200), schedule (off/daily/weekly), and per-test enable/disable.
* New Compare page: side-by-side comparison of any two stored runs with delta indicators.
* New CSV export for each run (alongside JSON export).
* New WP-Cron based scheduled benchmark runs with a 5-minute lock to prevent overlap.
* New Site Health integration: latest run score and loopback latency surfaced under Tools → Site Health.
* New WP-CLI command: `wp hosting-benchmark run|list|delete|export`.
* New benchmark history trend sparkline on the dashboard.
* Reorganised admin menu with a dedicated Dashboard submenu plus Settings and Compare entries.
* Hardened option writes to avoid false-positive "save failed" notices when a run is identical.
* Reordered nonce-before-capability checks in bootstrap probe and JSON export handler.
* Bumped supported WordPress to 6.5+ and minimum PHP to 7.4.
* Increased default history retention from 20 to 50 runs.
* Improved labels, empty states, and admin notices.

= 1.0.2 =

* Redesigned the admin dashboard with a responsive layout.
* Added a final verdict panel and speedometer-style score graphic.
* Improved table autofit behavior for smaller screens.

= 1.0.1 =

* Added autoloaded options footprint measurement.
* Added real-world content query and REST posts latency benchmarks.
* Expanded benchmark guidance in the admin UI.

= 1.0.0 =

* Initial release.

== Privacy and external services ==

Benchmark results and environment information are stored in site options and included in administrator-requested exports. Loopback tests contact this site only. There is no external benchmark collection or analytics service. Do not publish exported server/environment details without reviewing them.

== Source code ==

Readable PHP and browser assets are included in this package.
See BUILD.md in the repository for the directory edition build instructions.
