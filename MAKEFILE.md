# Make commands

Run `make` or `make help` to list this project's commands. GNU Make is required.
On Windows install Git Bash at its standard location, or pass `BASH="C:/path to/bash.exe"`.
Python 3.10+ is used for portable help, source archives and guarded cleanup. Override
executables with `PYTHON`, `PHP`, `POWERSHELL`, `GIT` or `GITLEAKS`. Quote an executable path containing spaces, for example
`make help PYTHON="C:/Python 3/python.exe"`. Values identify one executable,
not an executable plus arguments.

Use `make install` to check PHP availability. `make check` runs syntax checks, output safeguards, PHP regressions and the private ZIP build. `make -n <target>` prints commands without running that target.
Development servers, database changes, deployments, version bumps, and publication
remain explicit targets and are never run by the default help target.

`make package` / `make source-package` archives **committed HEAD sources** to
`SOURCE_ZIP` (default `dist/source.zip`). It does not include uncommitted changes.
Use the project's named production/WordPress distribution target for installable
artifacts. The helper checks configured output and cleanup paths against the
repository boundary and refuses tracked files, repository metadata and symlink
escapes. Cleanup never removes configuration or application data intentionally.

## Project workflow

`make build` / `make zip` packages the current plugin version through the existing platform-specific builder. Version changes require the explicit `make bump` command. The default output directory is `dist/build/`. Builds use a temporary staging directory and replace only the ZIP for the current version. The output guard refuses tracked sources and paths outside the repository. `make wordpress-org-package` remains the preferred audited WordPress directory edition. `make lint` runs the complete repository source checks, and `make check` runs the existing lint/test/build gate. No services are started by installation or help.
