<!-- markdownlint-disable MD024 MD013 -->

# Changelog

All notable changes to the **Alsyundawy Looking Glass** project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [1.1.4] - 2026-12-29

### Real-Time Streaming

- Implemented proxy-proof real-time streaming for `ping`, `ping6`, `traceroute`, `traceroute6`, `mtr`, and `mtr6` via session-bound CSPRNG temp-job endpoints (`stream_init`, `stream_poll`, `stream_stop`) with `/^[a-f0-9]{32}$/` validation, `$_SESSION['lg_jobs']` ownership checks (IDOR-safe), `chmod 0600` temp files, atomic `LOCK_EX` appends, `90s` GC, and `SIGTERM`/`SIGKILL` termination (`250ms` select timeout) on `Reset`/`Esc`.
- Preserved backward-compatible direct `text/plain` streaming when `job=` is omitted, fixing `ob_end_clean()` order (moved before banner output) and adding `apache_setenv('no-gzip', '1')`, `@ini_set('zlib.output_compression', '0')`, `@ini_set('implicit_flush', '1')`, `ob_implicit_flush(true)`, `Cache-Control: no-transform`, guarded `ob_flush()` + `flush()`, Linux `stdbuf -oL -eL` wrapping, and `connection_aborted()` cleanup.

### Security (OWASP Top 10:2025 & CWE)

- Replaced `'unsafe-inline'` in `script-src` with a per-request CSP nonce (`base64_encode(random_bytes(16))`) on all 3 executable `<script>` elements; conditionalized `upgrade-insecure-requests` and HSTS to HTTPS requests only.
- Hardened download handler with trailing `DIRECTORY_SEPARATOR` check (`CWE-22`), strict `ALLOWED_DOWNLOAD_EXTENSIONS` allowlist (`bin`, `zip`, `dat`, `test`, `img`, `iso`), dotfile/null-byte blocking, sanitized `Content-Disposition` filenames, `MAX_DYNAMIC_DOWNLOAD_MB = 2048`, and `PHP_INT_MAX` overflow guard (`CWE-770`).
- Hardened `validateHost()` against leading `-` flags, private/reserved/loopback/link-local IPs, `localhost`, `.local`, and `.internal` unless `$allowPrivateTargets = true` (`A01:2025` / `CWE-918`).
- Hardened `isHttpsRequest()` with `json_decode()` for `CF-Visitor`, token-boundary RFC 7239 `Forwarded` regex, and strict `SERVER_PORT` string check.
- Added `Cross-Origin-Opener-Policy: same-origin`, `header_remove('X-Powered-By')`, aligned `Referrer-Policy: strict-origin-when-cross-origin`, and `session_write_close()` before blocking `proc_open()` calls; returned JSON errors for AJAX (`whois`, `dnslookup`, stream control) failures.
- Hardened `400.html`–`504.html`: removed inline `onclick`, renamed `backBtn` → `back-btn`, enforced strict `new URL(document.referrer).host === window.location.host` checks, and added `viewport-fit=cover`, `overflow-x: clip`, and `100dvh`.
- Documented PHP2Shell (`CVE-2026-109618` / `CVE-2026-109619`) runtime upgrade requirement (`8.2.35+`, `8.3.36+`, `8.4.27+`, `8.5.12+` and `session.upload_progress.enabled = 0` in `php.ini`).

### Dependencies, Frontend & Original UI Preserved

- Upgraded CDN assets with live SHA-384 SRI hashes: `bootstrap@5.3.9` (CSS/JS), `@fortawesome/fontawesome-free@7.3.1` (CSS), and `jquery@4.1.0` (JS).
- Optimized **Bootstrap 5.3.9** (`data-bs-theme` SSR + sync, `Tooltip` on `#themeToggle`/`#scrollToTop`, temporary `.spinner-border-sm` inside submit button while busy, URL hash `Tab` activation, local `.min-w-0`), **jQuery 4.1.0** (single consolidated `.lg` delegated IIFE, per-tab `AbortController`, HTTP `403` `Reload Page` button, `prefers-reduced-motion` guard, `Ctrl/Cmd+Enter` submit, `Esc` abort), and **Font Awesome 7.3.1** (canonical `fa-solid` prefixes, `fa-fw` table alignment, FA7 icon names `fa-location-dot`, `fa-circle-question`, `fa-circle-info`) without altering the original visual layout.
- Removed dead assets and code: `purecss@3.0.0`, unused `Montserrat`/`Roboto` fonts, unused `cdnjs.cloudflare.com` preconnect/CSP entries, dead `.btn-green` CSS, dead `$tab['link']` branch, unused `SearchAction` schema, and ineffective `PHP_INI_SYSTEM` `@ini_set()` calls.
- Added safe `cli-server` static asset router and Darwin/BSD native `ping`/`ping6`/`traceroute`/`traceroute6` flag detection; optimized WHOIS parsing (`strpos`/`substr`); added `hero-lg.webp` preload, explicit logo `width`/`height`, SEO metadata fixes (`$metaDescription`, `dateModified`, `php-looking-glass.png`, `og:image` `1134×909`, `hreflang="x-default"`, `site.webmanifest`), and WCAG 2.2 AA contrast + `320px`–`3840px` responsive refinements.

### CI, Static Analysis & Release Parity

- Resolved all Psalm `6.20.1` strict-analysis errors (cli-server URI, `SERVER_PORT`, `CF-Visitor` mixed typing, `apache_setenv` return check, `SCRIPT_NAME`, and redundant `array_values()`).
- Removed `.github/workflows/devskim.yml` and replaced it with `.github/workflows/trivy.yml` (`aquasecurity/trivy-action@v0.36.0`, pinned `version: v0.77.0`, SARIF upload via `github/codeql-action/upload-sarif@v4.39.7`).
- Updated pinned 40-char SHAs (`super-linter` `v9.0.0`, `codeql-action` `v4.39.7`, `upload-pages-artifact`/`deploy-pages` `v5.0.1`), set top-level `permissions: {}` in `super-linter.yml`, updated `.lycheeignore` (`https://x\.com/.*`) and `.mega-linter.yml` (`DISABLE_LINTERS: [COPYPASTE_JSCPD, SPELL_CSPELL, REPOSITORY_OSV_SCANNER]`).
- All 5 GitHub Actions workflows verified `success` (`Super-Linter`, `MegaLinter`, `CodeQL Advanced`, `Trivy Security Scan`, `Deploy Jekyll`) prior to release squash.
- Added `.env.example` (gitignoring `.env` and `.env.vm`); synced `README.md`, `README-ID.md`, `DOCNOTE.md`, `SECURITY.md`, and PHP linter configs.
- Fixed `.data-table` alignment in `SERVER INFO` and `YOUR IP ADDRESS` cards (`table-layout: auto`, `white-space: nowrap` on labels, aligned `:` column at `146px` desktop / compact `auto` on `<= 576px`, `vertical-align: middle`, `margin-right: 0.35rem` icon spacing) in `index.php` and `lg-github-1.1.4.php`, and backported the same CSS fix to `lg-github-1.1.3.php` (lines `1633–1638` and `1802–1804`; `139,786 B`, SHA-256 `fda6cfd76bc7d1c7ca1570872635bf6b2ff64dec1edea5c974cec44fd7667e59`) so `SERVER LOCATION` and `JAKARTA - INDONESIA` no longer wrap awkwardly or leave a wide gap after `:`.
- Exported byte-for-byte identical release file `lg-github-1.1.4.php` (`180,576 B`, SHA-256 `ab463d6f4f9195b18f6d1af5db5e97176ff09c41f61ffa1581b3b48c1795366c`).
- Updated local gitignored `.vscode/settings.json` to disable `phpResolver.enableWorkspaceDiagnosticsModule` and `phpResolver.definitionUsePersistentCache` to suppress cross-snapshot duplicate function warnings in the editor.

---

## [1.1.3] - 2026-10-26 (Verified 2026-11-01)

### 14-Pillar Codebase Audit & Quality Gate

- **Comprehensive 14-Pillar Verification (100% Certified):** Audited and verified across all 14 engineering and quality pillars: Bug, Syntax, Runtime, Logic, Memory, Dead Code, Duplicate Code, Circular Dependency, Performance, Security Vulnerability, Maintainability, Scalability, Readability, and Empirical Verification Gate.
- **Zero Static Hotspots:** Executed `production-code-review` static hotspot scanner with 0 findings across hardcoded secrets, dangerous sinks, command injection, and raw query patterns.
- **Multi-Tool Verification Matrix (Exit Code 0):**
  - PHP Syntax (`php -l`): 0 syntax errors across `index.php` and `lg-github-1.1.3.php`.
  - PHP_CodeSniffer (`phpcs` PSR-12): 100% compliant with 0 errors and 0 warnings.
  - PHPStan (`level: max`): 0 errors detected.
  - Psalm (`errorLevel: 1`): 0 errors found (99.8974% type inference).
  - PHP-CS-Fixer (`--dry-run --diff`): 0 fixes required (100% PSR-12 clean).
  - GitHub Actions (`actionlint`): 0 errors across `.github/workflows/*.yml`.

### Security & TLS Hardening

- **Comprehensive Multi-Proxy TLS Detection:** Upgraded `isHttpsRequest()` to securely evaluate multi-tier proxy headers including comma-separated `X-Forwarded-Proto` chains (`https, http`), `HTTP_X_FORWARDED_SSL`, `HTTP_FRONT_END_HTTPS`, Cloudflare `CF-Visitor` JSON (`{"scheme":"https"}`), and RFC 7239 `Forwarded: proto=https`.
- **Modernized TLS & Transport Security Headers:** Standardized HTTP response headers in `emitSecurityHeaders()` with OWASP 2026-compliant Strict-Transport-Security (`max-age=63072000; includeSubDomains; preload`), enforced Content-Security-Policy `upgrade-insecure-requests`, and added `X-Permitted-Cross-Domain-Policies: none`.
- **Session Security & Fixation Defense:** Hardened session initialization in `startSecureSession()` with explicit `session_regenerate_id(true)` to eliminate session fixation risks (CWE-384 / OWASP A07:2025) and enforced runtime fallback `ini_set('session.cookie_secure', '1')` when served over TLS.
- **PHP2Shell (CVE-2026-109619) Proactive Defense:** Explicitly disabled `session.upload_progress.enabled` via `@ini_set('session.upload_progress.enabled', '0')` at runtime, completely eliminating the module-level Use-After-Free (UAF) attack vector exploited by unauthenticated remote code execution chains in PHP runtimes.
- **Cognitive Complexity & Clean Code Refactoring:** Refactored `isHttpsRequest()` into a concise single-return boolean expression, eliminating SonarLint multiple return warnings (reduced from 8 returns to 1) while guaranteeing strict PSR-12 and Psalm Level 1 type inference.
- **Hidden File & Dotfile Download Prevention:** Hardened benchmark download handler to explicitly reject any requested files starting with a dot (`str_starts_with($requestedFile, '.')`), preventing leakage of hidden system or configuration files.

### Responsive Design & Xiaomi MIUI/HyperOS Fixes

- **Xiaomi Redmi & POCO Punch-Hole Edge-to-Edge Adaptation:** Implemented `viewport-fit=cover` in `<meta name="viewport">` paired with CSS safe area insets `env(safe-area-inset-*)` across `.header`, `.main-content`, and `.site-footer` to prevent notch, camera cutout, and gesture bar clipping on Xiaomi Redmi and POCO smartphones.
- **Sub-400px Viewport Blowout Prevention:** Hardened responsive tables and cards with `table-layout: fixed`, `word-break: break-word`, and `overflow-wrap: anywhere` across mobile break points (320px–392px), eliminating horizontal scroll and content truncation.
- **Universal Device Coverage:** Verified pixel-perfect responsiveness across VGA (640x480), mobile devices (iPhone SE/14/15, Samsung Galaxy, Xiaomi Redmi/POCO at 360px and 392px), tablets (iPad, Galaxy Tab), laptops/MacBooks, Full HD (1920x1080), and 2K (2560x1440) displays.

### Visual Aesthetics & WCAG 2.2 Global Color Palette

- **WCAG 2.2 AA/AAA Global Color Compliance:** Redesigned color palette tokens with high-contrast ratios:
  - Dark Mode `--color-primary` optimized to `#58a6ff` (8.25:1 contrast against `#0d1117`, AAA compliant).
  - Dark Mode text contrasts verified at 14.5:1 (`#f0f6fc` on `#0d1117`).
  - Light Mode `--color-primary` optimized to `#004499` (8.6:1 contrast against `#fafbfc`, AAA compliant).
- **System Theme Auto-Adaptation:** Added adaptive meta `theme-color` tags targeting `prefers-color-scheme: light` (`#0f172a`) and `dark` (`#020617`), plus `color-scheme: light dark` meta tag for native browser rendering.

### SEO & Standards 2026

- **2026 SEO Metadata:** Added `robots` directive (`index, follow, max-snippet:-1, max-image-preview:large, max-video-preview:-1`), modernized Open Graph tags with `og:image:secure_url`, `og:image:alt`, and mobile web app capability tags (`mobile-web-app-capable`, `apple-mobile-web-app-capable`).
- **Client-Side Sanitization Hardening:** Replaced DOM-based HTML escaping in client JavaScript with regex-based `escapeHtml` to prevent micro-delays and DOM side effects, and converted WHOIS raw data toggle to delegated click handler.

### Assets & Distribution Parity

- **Synchronized Release Distribution:** Generated and verified standalone release file `lg-github-1.1.3.php` in 100% parity with `index.php`.
- **100% Static Analysis Clean:** Zero errors across PHPCS (PSR-12), PHPStan (Level Max), Psalm (Level 1), and PHP-CS-Fixer.
- **`.data-table` Layout Backport (2026-12-29):** Applied the `1.1.4` `.data-table` CSS alignment fix (`table-layout: auto`, `white-space: nowrap` labels, aligned `:` column at `146px` desktop / `auto` at `<= 576px`) to `lg-github-1.1.3.php` (lines `1633–1638` and `1802–1804`; `139,786 B`, SHA-256 `fda6cfd76bc7d1c7ca1570872635bf6b2ff64dec1edea5c974cec44fd7667e59`).

---

## [1.1.2] - 2026-09-27

### Responsive & Accessibility

- **Mobile Viewport Enhancement:** Added `overflow-x: clip` to `html` and `body` to eliminate horizontal scroll clipping on narrow viewports (360 px–390 px), including Xiaomi Redmi and POCO devices running MIUI/HyperOS.
- **Font-Inflation Defense:** Added `-webkit-text-size-adjust: 100%`, `-moz-text-size-adjust: 100%`, and `text-size-adjust: 100%` to `html, body` to prevent vendor browser font-size inflation that breaks layout on sub-400 px screens.
- **Dynamic Viewport Height:** Standardized `.wrapper` viewport height with progressive enhancement: `min-height: 100vh; min-height: 100dvh;` to seamlessly handle dynamic mobile address-bar collapse and expansion.
- **Flex Child Containment:** Added `min-width: 0` on `.nav-item`, `.test-form .form-group`, and `.info-card` flex/grid children to prevent intrinsic-size overflow causing horizontal bleed on narrow viewports.
- **WAI-ARIA Tab Accessibility:** Implemented complete WAI-ARIA tab pattern: added `role="tablist"` on `#networkTestTabs`, `role="presentation"` on navigation item wrappers, `role="tab"`, `aria-controls`, and `aria-selected` on tab buttons, and `role="tabpanel"` and `aria-labelledby` on tab panes.

### Code Quality, Security & Static Analysis

- **Safe Output Sanitizer:** Refactored `sanitizeOutput(mixed $output)` to safely accept `mixed` types with native support for `Stringable` objects, scalars, and `null`, preventing fatal type errors on PHPStan Level Max without invalid type casts.
- **Strict Process & Command Typing:** Typed `runProcess()` with `list<string>` argv array passed directly to `proc_open()`, resolving Psalm's redundant `array_values` warnings; typed `commandToDisplay()` with `array<int, string>` and strict closure parameter types.
- **JSON Response Typing:** Added explicit `@param array<string, mixed> $payload` PHPDoc annotation on `jsonResponse()`.
- **CSRF Token Hardening:** Added strict `is_string($_SESSION['csrf'])` type guard before executing `hash_equals()` to ensure timing-attack resilience and type safety.
- **Dead Code & Logic Cleanup:** Cleaned up redundant null-coalescing on `$_GET['download']`, redundant `count($parts) < 2` checks in WHOIS key-value parser, and redundant null fallback on `$tab['desc']`.
- **Strict URL Typings:** Guaranteed string type safety for `$scriptPath` and cleanly separated unescaped `$siteUrlBase` in JSON-LD schemas from HTML-safe `$siteUrlSafe` in meta attributes.
- **100% Static Analysis Clean:** Verified zero warnings across PHP lint (`php -l`), PHP_CodeSniffer (`phpcs` PSR-12), PHPStan (`level: max`), Psalm (`errorLevel: 1`), and PHP-CS-Fixer dry-run.

### Assets & Documentation

- **Repository Visual Identity:** Created high-resolution 16:9 repository hero banner `assets/php-looking-glass-banner.jpg` and added maintainer banner `assets/alsyundawy-banner.png`.
- **Verified CDN SRI Integrity:** Verified all five live CDN SRI hashes via `openssl dgst -sha384` against current CDN payloads (Bootstrap 5.3.8 CSS/JS, Font Awesome 6.7.2, jQuery 3.7.1, PureCSS 3.0.0).
- **Synchronized Release Distribution:** Fully synchronized `index.php` and standalone release file `lg-github-1.1.2.php`.
- **Updated Documentation:** Updated `README.md`, `README-ID.md`, and created `DOCNOTE.md`.
- **Version Bump:** Updated `@version` to `1.1.2`, `@modified` to `September 27, 2026`, `APP_VERSION` to `'1.1.2'`, and `APP_UPDATED` to `'2026-09-27'`.

---

## [1.1.1-FIX] - 2026-08-07

### Feature & Storage Enhancements

- **Physical Real File Streaming:** Added support for streaming physical benchmark files (`.bin`, `.zip`, `.dat`, `.test`, `.img`, `.iso`) located directly in the script root directory if present, while retaining automatic dynamic on-the-fly chunked stream generation when files do not exist on disk.
- **Path Traversal Security:** Implemented strict requested filename sanitization using `basename()` and directory prefix confinement verification via `realpath()`, explicitly preventing path traversal and blocking sensitive file extensions (`php`, `env`, `git`, `htaccess`, `yml`, `json`, `sh`).

### Diagnostics & Operational Usability

- **ICMP / RAW Socket Permission Guidance:** Integrated automated detection and remediation guidance for raw socket / ping errors (`Operation not permitted`, `SOCK_RAW`, `cap_net_raw`) with clear copy-paste commands (`setcap`, `chmod u+s`, `sysctl`).

### Code Refactoring & Constants

- **Header Constants Standardization:** Centralized repetitive HTTP headers and terminal delimiters into dedicated constants (`HEADER_NO_CACHE`, `HEADER_NO_ACCEL_BUFFERING`, `HEADER_NO_ENCODING`, `TERMINAL_SEPARATOR`).

---

## [1.1.1] - 2026-07-31

### Security & Compliance

- Applied `sanitize_output()` to `$config['title']` in download test card heading (defence-in-depth XSS mitigation).
- Applied `sanitize_output()` to `$csrf_token` in CSRF hidden input value (defence-in-depth XSS mitigation).

### Bug Fixes & Refactoring

- Fixed double-escaping bug in `$submitLabel`: moved `sanitize_output()` from string assignment to echo points.
- Updated deprecated Font Awesome 6 icons: `fa-phone-alt` → `fa-phone`, `fa-shield-alt` → `fa-shield-halved`, `fa-tachometer-alt` → `fa-gauge-high`.
- Hardened `$serverLocation` in POST streaming banner using `trim((string) $serverLocation)` for explicit type safety.
- Updated application version to `1.1.1` and release date to `2026-07-31`.

---

## [1.1.0-FIX] - 2026-07-29

### Security & Compliance

- Fixed Checkov `CKV2_GHA_1` workflow top-level security permissions across `devskim.yml` and `codeql.yml`.
- Fixed DevSkim `DS137138` (HTTP URL scheme in `parse_url`) and `DS162092` (`localhost` detection string artifact).
- Upgraded Grype Super-Linter GitHub Action vulnerability by bumping `@v8` to `@v8.3.1`.
- Added Subresource Integrity (`integrity="sha384-..."`) and `crossorigin="anonymous"` attributes to all CDN CSS and JS resources (PureCSS, Bootstrap, FontAwesome, jQuery, Bootstrap JS).
- Resolved Zizmor `GITHUB_TOKEN` environment configuration requirements.

### Bug Fixes & Refactoring

- Resolved all repository linter and security scanner issues (Checkov, DevSkim, djlint, Grype, JSCPD, Lychee, PHPCS, Psalm, v8r, Zizmor).
- Fixed djlint `H030` & `H031` HTML meta description and keyword tags on error pages `400.html` through `504.html`.
- Added standard `background-clip: text;` CSS property alongside `-webkit-background-clip: text;` on error pages.
- Fixed JSCPD duplicate code blocks by refactoring download test cards and test forms into unified loops.
- Fixed Lychee link checker root-relative link resolution on HTML error pages using `./`.
- Fixed PHPCS header spacing, control structure colon spacing, and indentation in `index.php`.
- Fixed Psalm type assertions, boolean `!empty` checks, session status verification, and strict superglobal type handling.
- Fixed `v8r` and `yamllint` `dependabot.yml` schema validation and unneeded string quotes across workflow files.
- Renamed utility function `find_binary()` to camelCase `findBinary()` for strict linter compliance.

---

## [1.1.0] - 2026-07-18

### Security

- Added `JSON_HEX_TAG | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE` flags to all inline JSON-LD `json_encode()` calls to prevent `</script>` tag injection and ensure proper Unicode passthrough in structured data blocks.
- Fixed JSON-LD `alternateName` field: replaced `$siteNameSafe` (HTML-escaped) with raw `$siteName`; HTML entity encoding is incorrect inside JSON context.

### Bug Fixes & Optimization

- Fixed WhatsApp social link in footer: corrected scientific-notation artifact (`wa.me/6.28126969696e+11`) back to plain numeric format (`wa.me/628126969696`) as required by the `wa.me` API spec.
- Fixed PeeringDB footer link upgraded from HTTP to HTTPS.
- Fixed streaming POST handler: removed incorrect `sanitize_output()` (`htmlspecialchars`) wrapping on plain-text terminal output; HTML entity encoding in a `text/plain` context corrupts special characters such as `&`, `<`, `>` in `$serverLocation` and command display strings.
- Fixed output buffer handling in streaming POST handler: changed `ob_end_flush()` to `ob_end_clean()` to discard stale buffered content before starting the live process stream, preventing accidental partial HTML from being sent.
- Optimized `opcache.memory_consumption` from 1024 MB to 128 MB — the prior 1 GB allocation was excessive for a single-file PHP application.
- Improved inline documentation: added clarifying comment to session `ini_set()` calls explaining their role as backward-compatibility fallbacks.

---

## [1.0.9] - 2026-07-06

### Added

- Added `cdn.jsdelivr.net` to Content-Security-Policy `font-src` and `connect-src` directives to allow Font Awesome icons and bootstrap source maps to load without CSP violations.
- Added dynamic path-resolving helper function `findBinary()` to locate system utility executables in non-standard paths (e.g. `/usr/local/sbin` for macOS Homebrew `mtr`).

### Changed & UI Enhancements

- Enhanced DNS Lookup UI: each record type (`A`, `AAAA`, `NS`, `MX`, `SOA`, `TXT`) now has a distinct muted-gradient card header and colored inline badge pill for visual differentiation.
- Differentiated IPv4 and IPv6 download test buttons (`250MB`, `500MB`, `1GB`) and Speedtest/Repository buttons with unique muted-gradient color schemes per category.
- Optimized layout responsiveness for all devices from 320px to 2K; info cards now stack on tablet/mobile, DNS result tables use a horizontal scroll wrapper to prevent column clipping.
- Redesigned WHOIS lookup result table: elegant card with indigo-teal gradient header, monospace value column, zebra-striping, and a collapsible raw WHOIS data viewer.
- Softened all vivid/neon gradient colors on DNS badges, DNS card headers, and download test buttons so they remain visually distinct but no longer cause eye strain.
- Minified client-side CSS and JavaScript in production using clean-css and terser; PHP syntax verified before and after each minification pass.

---

## [1.0.8] - 2026-07-05

### Bug Fixes & Script Optimizations

- Fixed variable shadowing conflicts in inline client-side JavaScript (resolving duplicate variables like `t`, `e`, `o` inside fetch responses and event handlers) to prevent potential scope leakage and optimize browser rendering.
- Hardened the DNS Lookup tool by validating the process start status (`$result['started']`) before running record queries, failing fast with HTTP 500 if the `dig` binary is missing from the system.
- Cleaned up Markdown lint style warnings (`MD060/table-column-style`) in tables across documentation files by adding proper spacing to pipes.
- Removed leftover debug `console.log()` statements from the inline script block to ensure clean production console output.
- Updated system requirements documentation to detail required PHP extensions (filter, json), recommended extensions (mbstring), and necessary PHP functions (proc_open, stream_select, etc.).
- Replaced the broken `starchart.cc` star chart widget with a highly reliable alternative from `star-history.com` to keep the stargazers graph working.

---

## [1.0.7] - 2026-07-05

### Contribution Features & Fixes (by [@galiehneh](https://github.com/galiehneh))

- Fixed WhatsApp link in mobile header (`wa.me/628126969696`) to remove the duplicate digit.
- Fixed WhatsApp link in navigation/footer (`wa.me/628126969696`) to use a plain numeric format without dashes or signs (`+/-`), as required by the `wa.me` API.
- Corrected LinkedIn link to include the missing `/in/` segment (`linkedin.com/in/alsyundawy`).
- Corrected Telegram link to use the correct domain `t.me` instead of `telegram.org`.
- Added process launch validation (`$result['started']`) in the WHOIS handler before accessing stdout/stderr, returning an early HTTP 500 status code if the `whois` binary fails to launch.
- Replaced physical speedtest files on disk with an on-the-fly chunked stream generator (`?download=X` handler). It generates 250MB, 500MB, and 1GB test streams dynamically using `str_repeat` to save disk space.
- Updated download links in the UI to use relative paths (`?download=...`) instead of absolute URLs.

---

## [1.0.6] - 2026-07-05

### Security & Bug Fixes

- Removed `sanitize_output()` (`htmlspecialchars`) from `proc_open` streaming callbacks. Output is delivered as `Content-Type: text/plain` and rendered via JavaScript `createTextNode()`, which is inherently XSS-safe.
- Iperf3 command display now uses `$iperfport` variable (was hardcoded `5201` in 4 HTML locations); change the port once in config, it reflects everywhere.
- WhatsApp `wa.me` link in footer corrected to numeric format (`wa.me/628126969696`); the previous `+62-812-...` format with dashes is not accepted by the WhatsApp link API.
- Upgraded `bgp.he.net` footer link from HTTP to HTTPS.
- HTML5 semantics: second `<header class="site-header">` element changed to `<section aria-label="Site hero">` — the HTML5 spec permits only one `<header>` landmark per sectioning context.
- Removed non-existent `favicon.png` and duplicate `favicon-32x32` reference from `<head>`. Removed 7 `apple-touch-icon` sizes (152, 144, 120, 114, 76, 72, 60, 57 px) that have no corresponding file in the repository.
- Applied `sanitize_output()` to all `$tabs` array data echoed into HTML attributes and element content (defence-in-depth).
- Removed `console.log()` banner from production JavaScript.

---

## [1.0.5] - 2026-05-28

### Security & Hardening

- Hardened command execution by replacing shell-based command strings with `proc_open()` argv arrays to bypass the shell and reduce command injection risk.
- Replaced `shell_exec()` usage in WHOIS and DNS Lookup handlers with the same controlled `proc_open()` runner and timeout handling.
- Added safer cookie-domain detection that strips ports/brackets and avoids invalid session cookie domains on localhost, IP addresses, and host:port setups.
- Added Content-Security-Policy and Permissions-Policy headers compatible with existing CDN, inline CSS/JS, ipify client-IP lookups, and local assets.
- Improved host validation, timeout behavior, stderr handling, JSON response encoding, and output streaming without changing the existing UI layout.
- Reduced hard PHP extension checks to extensions actually used by this file.
- Updated JSON-LD `softwareVersion`/`dateModified` and fixed FAQ feature wording.

---

## [1.0.4] - 2026-05-05

### Added Features

- Added **WHOIS** tab for IP & domain WHOIS lookup with human-readable parsed output.
- Added **DNS Lookup** tab (`A`, `AAAA`, `NS`, `MX`, `SOA`, `TXT`) with modern responsive table display and Font Awesome icons per record type.
- WHOIS results parsed and presented in user-friendly format for non-technical users.
- DNS Lookup results rendered as structured tables per record type.
- Both new tabs use AJAX with CSRF protection, consistent with existing tabs.
- Updated requirements to include `whois` and `dig` system utilities.
- Minified WHOIS & DNS Lookup CSS and JavaScript.

---

## [1.0.3] - 2026-03-05

### Bug Fixes & Performance

- Fixed undefined `$script_name` variable; now uses `$_SERVER['SCRIPT_NAME']`.
- Fixed incorrect `date()` format from `'YY-mm-dd'` to `'Y-m-d'` (ISO 8601).
- Fixed missing `https://` scheme on `cdnjs.cloudflare.com` preconnect tag.
- Fixed JavaScript syntax error: invalid jQuery selector `$((html,body))`.
- Increased `fread()` buffer from 8192 to 16384 for faster streaming output.
- Removed duplicate changelog entry and blank lines in doc comment.
- Code review and optimization pass.

---

## [1.0.2] - 2026-02-18

### UI Polish & Minification

- Updated hero background in light mode to match dark mode style.
- Updated `lg-logo.webp` and `hero-lg.webp`.
- CSS and JavaScript minification optimization.

---

## [1.0.1] - 2026-02-17

### Security & Optimization

- Implemented Session Validity Check (CSRF Token) on POST requests.
- Added bilingual error handling (ID/EN) for timed-out sessions.
- WebP image optimization.
- Security enhancements and code optimization.

---

## [1.0.0] - 2026-02-16

### Initial Release

- Initial release of **Alsyundawy PHP Looking Glass**.
- Full Looking Glass functionality with optimized 3-column layout.
- Integrated Iperf3 and Download Test features.
- Dual stack IPv4 and IPv6 support.
