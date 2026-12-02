# WP fail2ban CLI

[![Release](https://img.shields.io/badge/release-1.0-blue?logo=github)](https://github.com/wp-fail2ban/wp-fail2ban-cli/releases)
[![WP-CLI](https://img.shields.io/badge/WP--CLI-package-blue)](https://wp-cli.org/)
[![WP fail2ban](https://img.shields.io/badge/WP%20fail2ban-6.3%2B-blue)](https://github.com/wp-fail2ban/wp-fail2ban)
[![Composer](https://img.shields.io/badge/Composer-available-885630?logo=composer)](https://packagist.org/packages/wp-fail2ban/wp-fail2ban-cli)
[![License](https://img.shields.io/badge/licence-GPL--3.0--only-blue)](https://www.gnu.org/licenses/gpl-3.0.html)
[![Documentation](https://img.shields.io/badge/docs-manual-blue)](https://docs.wp-fail2ban.com/en/stable/operating/wp-cli.html#operating-wp-cli)

[![Signed tags](https://img.shields.io/badge/git%20tags-GPG%20signed-2e7d32?logo=git&logoColor=white)](https://github.com/wp-fail2ban/wp-fail2ban-cli/tags)
[![SBOM](https://img.shields.io/badge/SBOM-included-blue)](assets/bom.json)

**Manage WP fail2ban from the command line.**

WP fail2ban CLI provides [WP-CLI](https://wp-cli.org/) commands for configuring, managing, and monitoring [WP fail2ban](https://github.com/wp-fail2ban/wp-fail2ban) (WPf2b) and its add-ons.

For administrators managing WordPress sites over SSH or through scripts, the CLI provides access to WPf2b without needing to open the WordPress dashboard.

This is the release repository for WP fail2ban CLI. It is a free WP-CLI package, distributed separately from the WordPress plugin.

## Features

- **Configuration:** inspect effective settings and their sources, and change settings using the same configuration model as the plugin UI.
- **QuickStart:** inspect, enable, and disable QuickStart cards, including those registered by add-ons.
- **Diagnostics:** inspect plugin status, view recent log messages, and run WP fail2ban's Site Health checks.
- **Event history (Premium):** query, filter, and export security events.
- **Reports (Premium):** analyse event history by country, IP address, username, or password.

JSON output and single-field queries make the CLI suitable for scripted administration and monitoring. Site Health checks return a non-zero exit status when a critical result is found.

WP fail2ban CLI manages the WordPress side of the integration. It is not a replacement for `fail2ban-client` or the host administrator's firewall tools.

## Installation

Install [WP-CLI](https://wp-cli.org/) and a compatible release of WP fail2ban (6.3 or later on the current release line).

Install WP fail2ban CLI using WP-CLI's package manager:

```sh
wp package install wp-fail2ban/wp-fail2ban-cli
```

The package is available through [Packagist](https://packagist.org/packages/wp-fail2ban/wp-fail2ban-cli). It is a WP-CLI package, not a WordPress plugin: it does not need to be installed or activated through the WordPress dashboard.

Manage package updates through WP-CLI rather than the WordPress plugin updater.

## Usage

From a WordPress installation, use WP-CLI's built-in help to discover the available commands:

```sh
wp help fail2ban
```

Inspect the installation, its effective configuration, and available QuickStart cards:

```sh
wp fail2ban status --format=json
wp fail2ban config list
wp fail2ban config get block_user_enumeration --field=source
wp fail2ban quickstart list
```

View recent messages and run Site Health checks:

```sh
wp fail2ban message list
wp fail2ban check
```

With Premium (Bronze or higher), query event history and generate reports:

```sh
wp fail2ban event list --per-page=50 --format=json
wp fail2ban report ip --period=month --format=json
```

Event and report output may contain sensitive, attacker-controlled data. Treat exports as untrusted evidence.

The available functionality depends on the installed edition and version of WP fail2ban and its add-ons. See the [WP-CLI chapter of the WP fail2ban manual](https://docs.wp-fail2ban.com/en/stable/operating/wp-cli.html#operating-wp-cli) for the complete command reference, configuration behaviour, and operational guidance.

## Release integrity

Releases have GPG-signed Git tags. The software bill of materials (SBOM) is included in the distribution at [`assets/bom.json`](assets/bom.json).

To verify a Git tag in a local clone of the repository:

```sh
git verify-tag <tag>
```

Verify the signing key's fingerprint against a trusted source before relying on a signature. Installing the package through WP-CLI does not itself verify the Git tag's signature.

## Documentation and support

- [WP fail2ban manual — WP-CLI](https://docs.wp-fail2ban.com/en/stable/operating/wp-cli.html#operating-wp-cli)
- [Release notes](https://github.com/wp-fail2ban/wp-fail2ban-cli/releases)
- [Composer package](https://packagist.org/packages/wp-fail2ban/wp-fail2ban-cli)
- [WP fail2ban release repository](https://github.com/wp-fail2ban/wp-fail2ban)
- [WP-CLI documentation](https://make.wordpress.org/cli/handbook/)
- [Website](https://wp-fail2ban.com/)
- [Support](https://wp-fail2ban.com/support/)

This is the release repository for WP fail2ban CLI, rather than the development repository. For support, please use the channels listed on the support page.

For reporting security vulnerabilities, see the [security policy](SECURITY.md).

## Licence

WP fail2ban CLI is licensed under the [GNU General Public License, version 3](https://www.gnu.org/licenses/gpl-3.0.html) (GPL-3.0-only).
