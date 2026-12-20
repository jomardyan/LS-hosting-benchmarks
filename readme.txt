=== LS Hosting Benchmarks ===
Contributors: jomardyan
Tags: benchmark, hosting, performance, diagnostics, site health
Requires at least: 6.5
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.1.2
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Compare hosting performance before and after a site change. Run 13 local checks, review category scores and export reports as JSON or CSV.

== Description ==

Wondering whether a hosting move or a cache change helped your site? Record a baseline, make one change, then run the same checks again. Compare runs shows the difference between the two reports, including individual timings and the overall score.

**What you can measure**

* PHP execution, CPU work and memory performance.
* Database reads, temporary writes and the size of autoloaded options.
* File operations in the uploads directory, persistent object cache and transients.
* WordPress content queries, the REST posts collection, homepage response time and authenticated WordPress startup.

**How to use the results**

The dashboard shows scores from 0 to 100, test coverage, category results and recommendations. Check the detailed table for skipped tests and failures. Compare runs at the same intensity under similar traffic. An unavailable test can affect coverage, and a single score cannot predict how many visitors your site can serve.

* Choose Low, Standard or High intensity and select individual checks.
* Keep up to 200 reports on the current site. The default is 50.
* Run tests manually or enable a daily or weekly WP-Cron schedule.
* See the latest score and loopback measurement in Tools → Site Health.
* Export individual reports as JSON or CSV. WP-CLI also supports running, listing, exporting and deleting reports.

== Installation ==

1. Install and activate the plugin from the Plugins screen. On multisite, activate it separately on each site you want to test.
2. Open **LS Hosting Benchmarks → Dashboard** as an administrator.
3. Select **Low** and click **Run benchmark**. Review the results before scheduling tests or increasing the intensity.
4. To compare two reports, repeat the run and open **Compare runs**.

Only one edition of the plugin should be active on a site. Deactivate the private edition before activating the directory edition. Both use the same local settings and history.

== Frequently Asked Questions ==

= Can I use this on shared hosting? =

Check the hosting provider's resource policy first. Tests use CPU, memory, database connections and file operations. Start with Low during a quiet period. Scheduling is off by default.

= Are WooCommerce, an account or a license key required? =

No. The checks run on the WordPress installation where the plugin is active. There is no paid feature gate or external benchmark account.

= Why are some tests unavailable? =

The persistent object cache test needs an active persistent cache. The filesystem test needs write access to uploads. HTTP checks require the server to reach its own site. The authenticated startup probe needs an administrator session and can be unavailable in WP-CLI or scheduled runs.

= Who can run tests or download reports? =

The admin screens and report downloads require the manage_options capability. Dashboard actions and downloads verify WordPress nonces. There is no public benchmark submission endpoint.

= How do I use WP-CLI? =

Run these commands from the WordPress directory with the plugin active.

    wp hosting-benchmark run --intensity=low
    wp hosting-benchmark list --limit=5
    wp hosting-benchmark export > latest-report.json

= What happens when I deactivate or uninstall? =

Deactivation clears the schedule and keeps local settings and reports. Uninstall removes settings and history for the current site. Download any reports you want to keep first.

== Screenshots ==

1. Low-intensity report with category scores, test coverage and a cache recommendation.

== Privacy and external services ==

The plugin keeps results and environment details in the current site's database. Reports include server and software details and can include error messages. Review files before sharing them. History is stored in the non-autoloaded wp_hosting_benchmark_history option.

HTTP checks request the site's configured homepage and REST posts endpoint. Those requests may follow site redirects. The administrator-only startup probe sends WordPress authentication cookies and a nonce to the site's admin endpoint with redirects disabled. The plugin has no external results service, tracking pixel or telemetry endpoint.

== Source code ==

The distribution includes readable PHP, browser code, styles and license notices. BUILD.txt describes how to build the directory package.

== Changelog ==

= 1.1.2 =
* Keep comparison tables inside the screen and support keyboard scrolling on narrow displays.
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
