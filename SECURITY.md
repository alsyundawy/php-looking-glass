<!-- markdownlint-disable MD013 -->

# Security Policy

## Supported Versions

Security updates are provided for the latest release of **Alsyundawy PHP Looking Glass**. Users on older releases are strongly encouraged to upgrade to `1.1.4`.

| Version  | Supported          |
| :------- | :----------------- |
| `1.1.4`  | :white_check_mark: |
| `1.1.3`  | :x:                |
| `1.1.2`  | :x:                |
| `< 1.1.2`| :x:                |

## Runtime Security Requirements

- Run a patched PHP runtime to protect against **PHP2Shell (CVE-2026-109618 & CVE-2026-109619)**: upgrade to **PHP 8.2.35+**, **8.3.36+**, **8.4.27+**, or **8.5.12+**.
- As defense-in-depth, set `session.upload_progress.enabled = 0` in `php.ini` or PHP-FPM pool configuration (because `session.upload_progress.enabled` is `PHP_INI_PERDIR`, runtime `ini_set()` alone cannot block pre-request parsing).
- Always deploy behind HTTPS so `Strict-Transport-Security`, `upgrade-insecure-requests`, and `Secure` session cookies are active.
- Keep `$allowPrivateTargets = false;` on public Looking Glass nodes to prevent probing loopback, link-local (`169.254.169.254`), RFC 1918, and reserved IP ranges.

## Reporting a Vulnerability

Please do **not** open public GitHub issues for suspected security vulnerabilities.

Report vulnerabilities privately using one of the following channels:

- **GitHub Security Advisories:** [Report a vulnerability](https://github.com/alsyundawy/php-looking-glass/security/advisories/new)
- **Email:** `alsyundawy@gmail.com` or `noc@alsyundawy.com`

Please include:

1. Affected version (`APP_VERSION`) and PHP version (`php -v`).
2. Steps to reproduce or minimal proof of concept.
3. Expected vs actual behavior and estimated impact.

We aim to acknowledge reports within **48 hours** and provide a remediation plan or patch once validated.
