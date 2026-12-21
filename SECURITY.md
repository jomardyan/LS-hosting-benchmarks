# Security reporting for LS Hosting Benchmarks

Use **Report a vulnerability** in this repository's Security tab if available. Otherwise, ask the maintainer for a private channel through the project support contact or a public issue containing only the contact request. Keep vulnerability details private.

Include the affected release or commit, relevant WordPress, PHP and WooCommerce versions, required role, impact and minimal reproduction steps using synthetic data. Remove credentials, tokens, customer records and private URLs. Do not test on live stores or other people's systems.

## Maintainer response

- Confirm receipt privately, reproduce on an isolated installation, determine affected versions and assess exposure. Coordinate containment and credential rotation with the owner if needed.
- Prepare the smallest compatible fix and regression tests. Verify authorization, failure paths and upgrade behavior. Follow the [privacy checklist](docs/PRIVACY.md) and [release checks](docs/RELEASE.md).
- Coordinate publication with the maintainer. Record the corrected version, affected versions and safe upgrade guidance. Keep sensitive reproduction details out of public notes.
