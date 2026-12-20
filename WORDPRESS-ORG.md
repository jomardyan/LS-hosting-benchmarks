# WordPress.org submission preparation

Copyright (c) 2026 Hayk Jomardyan - Lolisoft.

Build with `python tools/build_wordpress_org.py` (Python 3.10+ and PHP 7.4+ for translation tokenization). This produces the exact installation ZIP and its SHA-256/per-file manifest in `wordpress-org/`. ZIP contents are CRC-checked, have one plugin folder each, include the runtime PHP/assets/readable sources/license/COPYRIGHT.txt/BUILD.txt/readme, and preserve existing options, hooks and tables. Directory-only slug/domain mappings are explicit in tools/wordpress-org.json; private installation identities remain unchanged. No dev vendor/node_modules tree or old release ZIP is included.

## Directory identity

The directory edition uses the public name **Lolisoft Hosting Benchmarks** so WordPress.org can derive the intended slug `lolisoft-hosting-benchmarks`. The admin menu retains the short **LS Hosting Benchmarks** label used in the screenshot and on existing installations. The archive includes one complete translation template and the public readme. The repository README contains developer instructions and stays in Git.

## Upload candidates

- `wordpress-org/lolisoft-hosting-benchmarks.zip` — directory candidate; source `.`.

WordPress.org approval is decided by the Plugin Review Team; a clean automated check is not approval.

## Submission checklist

- Confirm the real WordPress.org account/Contributors field; no GitHub identity, placeholder company or automated assistant is asserted as an account.
- Run the official Plugin Check plugin on the built ZIP and resolve every reported error and warning. The added workflow runs all default checks without ignores and blocks errors while retaining warnings for manual review; its actual result must be reviewed.
- Exercise activation, admin/frontend workflows, uninstall/data retention and upgrade compatibility on the WordPress/WooCommerce versions you intend to claim. Set `Tested up to` only after that verification; unsupported historical version claims were removed.
- Verify GPL compatibility and preserve all bundled third-party notices. Readable sources and exact frontend build instructions are included in BUILD.md.
- Review privacy/external-service disclosure in readme.txt. Do not add opt-out tracking, external executable updates, built-in feature paywalls, unsolicited public credits or unlicensed assets.
- Directory artwork is optional and is not required for installation. Add real screenshots/artwork only after checking rights.
- Submit the chosen ZIP at https://wordpress.org/plugins/developers/add/ using the confirmed account; this repository does not submit, create an account or publish SVN/releases automatically.

Official guidance: https://developer.wordpress.org/plugins/wordpress-org/detailed-plugin-guidelines/ and https://developer.wordpress.org/plugins/wordpress-org/common-issues/

## Recorded local validation

Tested on WordPress 7.2, PHP 8.4 and MariaDB 11.8. A Low run completed with 12 successful measurements and one unavailable test because the site had no persistent object cache. The browser checks covered the report at desktop and mobile widths and downloaded both JSON and CSV. WP-CLI listed and exported the same report. The directory package activated on a separate test site. Official Plugin Check reported warnings and no errors. Review warnings before submitting to the directory.

Directory edition folder/text domain: `lolisoft-hosting-benchmarks`; source/private folder and stored options, hooks, REST namespaces and block names remain unchanged. The packaging script rewrites only literal translation domains, header/catalog metadata and the documented JavaScript translation domain. Deactivate an older private release before replacing it with this directory edition; existing settings and records are reused.

Archive members use ZIP_STORED with a fixed Unix creator, timestamps and permissions so the upload ZIP does not depend on the host zlib version or checkout line endings. This increases archive size slightly; manifests verify every runtime file.
