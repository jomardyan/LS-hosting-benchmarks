# LS Hosting Benchmarks

Measure how your WordPress site performs before and after a hosting change, a plugin update or a cache configuration change. Run the same tests twice and use **Compare runs** to see how individual measurements and the overall score changed.

[See the benchmark screens and requirements](https://lolisoft.eu/en/plugins/hosting-benchmarks/?utm_source=github&utm_medium=referral&utm_campaign=ls_plugins&utm_content=hosting-benchmarks_en) · [Opis wtyczki po polsku](https://lolisoft.eu/plugins/hosting-benchmarks/?utm_source=github&utm_medium=referral&utm_campaign=ls_plugins&utm_content=hosting-benchmarks_pl)

## Install

Requires WordPress 6.5 or later, PHP 7.4 or later and an administrator with `manage_options`. The filesystem test needs write access to the WordPress uploads directory.

1. From a Git checkout, run `make build`. This creates `dist/build/wp-hosting-benchmark-<version>.zip`. See [Build and test](#build-and-test) for prerequisites. The older archive directly under `dist/` is a historical release.
2. In WordPress, choose **Plugins → Add New Plugin → Upload Plugin**, select the new ZIP, then install and activate **LS Hosting Benchmarks**.
3. Open **LS Hosting Benchmarks → Dashboard**. On multisite, activate the plugin separately on each site you want to measure.

The [WordPress.org edition](WORDPRESS-ORG.md) has a different plugin folder. Both editions use the same settings and history. Keep one edition active per site.

## Run and compare benchmarks

Start with **Low** and click **Run benchmark**. **Standard** is the default profile. **High** runs more iterations and asks for confirmation in the dashboard. Run heavier tests off-peak.

- Check **Detailed result table** for throughput, latency, failures and skipped tests. The 13 tests cover PHP, CPU, memory, database reads and writes, autoloaded options, uploads, persistent object cache, transients, content queries, the REST posts collection, homepage loopback and authenticated WordPress bootstrap.
- Choose **View** in **Benchmark history** to inspect an earlier result. **Export JSON** includes the environment snapshot, scores and detailed results. **Export CSV** writes one row per test. Review exports before sharing them because they can include server details and error messages.
- Open **Compare runs** after recording at least two reports. Compare the same intensity and enabled tests under similar site traffic. Differences are calculated as run B minus run A.
- In **Settings**, choose a default intensity, keep 1–200 runs (50 by default), or select tests to skip. The retention limit applies when the next report is saved. **Clear all history** deletes stored reports.
- Scheduling is off by default. Daily and weekly runs depend on WP-Cron and use the configured intensity. **Tools → Site Health** shows the latest score and loopback measurement.

### Reading a report

![Low-intensity run on a local WordPress site showing the score, confidence, category breakdown and cache recommendation](docs/screenshots/benchmark-summary.png)

Each successful measurement scores 0–100 by linear interpolation between the thresholds in [Runner.php](src/Benchmark/Runner.php). A failed required test contributes zero to its category. Unavailable tests and failed optional tests have no category score. Confidence measures coverage of the enabled tests.

[Scorer.php](src/Benchmark/Scorer.php) combines the weighted category average (55%) with total runtime (45%) using thresholds for the selected intensity. The PHP/CPU and database categories each carry 25 weight points, network and application each carry 15, and filesystem and cache each carry 10. Only categories with scores enter the weighted average. A run with no successful measurements earns zero points and zero confidence.

### Troubleshooting

- An unavailable object cache test is expected without a persistent cache such as Redis or Memcached.
- The web server must be able to reach its own homepage, REST API and admin URL. Check DNS, TLS and request filtering if loopbacks fail. A single-worker development server may block while waiting for itself.
- The bootstrap probe requires a logged-in administrator's cookies. It is normally unavailable in WP-CLI and WP-Cron. A time limit can also cause later tests to be skipped.
- The plugin stores reports in the non-autoloaded `wp_hosting_benchmark_history` option. Deactivation clears the schedule and keeps the reports. Uninstall removes settings and history for the current site.

## WP-CLI

Run these commands from the WordPress installation with the plugin active.

```sh
wp hosting-benchmark run --intensity=low
wp hosting-benchmark list --limit=5
wp hosting-benchmark export > latest-report.json
```

Use a run ID from the list with `wp hosting-benchmark export <id>` or `wp hosting-benchmark delete <id>`. Omitting `--intensity` uses the saved default.

## Build and test

Use Git, GNU Make, Python 3.10+, PHP CLI and Bash with `zip` on Linux or macOS. On Windows, use Git Bash and PowerShell. No Composer packages are required.

```sh
make test                 # Isolated PHP regressions with WordPress test doubles
make check                # Output safety checks, syntax, regressions and installable ZIP
make build                # Rebuild the private ZIP without changing the version
make wordpress-org-check  # Check translation domains and build the directory edition
```

`make package` archives the committed sources for development. For WordPress installation use a ZIP from `make build` or `make wordpress-org-check`.

See the [Make reference](MAKEFILE.md), [verification guide](docs/repository-verification.md) and [maintenance audit](AUDIT-2026-11-09.md) for additional commands and test scope.

## License

[GPL-2.0-or-later](LICENSE). Copyright (c) 2026 Hayk Jomardyan - Lolisoft. Existing licenses and third-party notices remain in effect.

## Admin stylesheet maintenance

This plugin ships the [RaisingStars admin kit at 31be35b](https://github.com/jomardyan/RaisingStars/tree/31be35bb778d54ae14a08e75b2faab40781bcd3d/design-system) locally in [`src/Admin/raisingstars-admin.css`](src/Admin/raisingstars-admin.css). Keep `raisingstars-icon.svg` beside each stylesheet. The shared rules apply inside `.rsa-suite`. Keep plugin-specific styles separate.

Check the packaged CSS with `sha256sum` against `ab314dfff0c90585b082b6bea729785d3ffea367133e60f4c1109ecf60a31932`. After updating, refresh cached admin assets and check keyboard focus, disabled buttons, the active tab and long labels at 320px and desktop widths. If the previous styles persist, purge the asset cache and reload the page. To roll back, restore the stylesheet and corresponding local assets from `75411952923d`. No database changes are needed.
