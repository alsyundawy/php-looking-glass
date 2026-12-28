<!-- markdownlint-disable MD013 MD033 -->

# Alsyundawy Looking Glass — Developer & Architectural Notes (DOCNOTE)

**Project:** Alsyundawy PHP Looking Glass<br>
**Version:** 1.1.4 (`APP_VERSION = '1.1.4'`, `APP_UPDATED = '2026-12-29'`)<br>
**Branch:** `main`<br>
**Author:** Harry Dertin Sutisna Alsyundawy (<alsyundawy@gmail.com>)<br>
**Maintainer:** ALSYUNDAWY IT SOLUTION<br>
**License:** MIT License

---

## 1. Architecture Overview

Single-file PHP network diagnostics application with no database, no Composer/npm runtime dependencies, and no changes to the original UI layout.

```text
+-----------------------------------------------------------------------+
|                              Browser                                  |
|  - Original UI layout (320px to 4K, safe-area insets, 100dvh)         |
|  - Light/dark theme (data-theme + data-bs-theme + cookie/localStorage)|
|  - WAI-ARIA tabs, CSP nonce scripts, Bootstrap 5.3.9, jQuery 4.1.0,   |
|    Font Awesome 7.3.1                                                 |
|  - Real-time streaming via stream_init -> runner (job=) ->            |
|    stream_poll (300ms) -> stream_stop (Reset/Esc)                     |
+-----------------------------------+-----------------------------------+
                                    | HTTPS GET/POST (CSRF + CSP nonce)
                                    v
+-----------------------------------------------------------------------+
|                          PHP Web Server                               |
|        (PHP 8.1+ / Apache / Nginx / Caddy / PHP cli-server)           |
|  - Canonical file: index.php (identical copy: lg-github-1.1.4.php)    |
|  - Session-bound CSPRNG job temp files (chmod 0600, LOCK_EX, 90s GC)  |
|  - Backward-compatible direct text/plain POST streaming (no job=)     |
|  - Strict host validation, download allowlist, COOP & nonce CSP       |
+-----------------------------------+-----------------------------------+
                                    | proc_open() argv list (no shell)
                                    v
+-----------------------------------------------------------------------+
|                         OS System Utilities                           |
|  ping / ping6 | traceroute / traceroute6 | mtr | host | dig | whois   |
|  (Linux streaming wrapped with stdbuf -oL -eL when available)         |
+-----------------------------------------------------------------------+
```

---

## 2. Core Technical Decisions

### 2.1 Safe Command Execution (`proc_open` Argv Array)

All diagnostics pass typed `list<string>` argv arrays directly to `proc_open()`, bypassing `/bin/sh` and `/bin/bash` (`CWE-78`). On Linux, `ping`, `ping6`, `traceroute`, `traceroute6`, `mtr`, and `mtr6` are wrapped with `stdbuf -oL -eL` (when found) without changing the displayed command string.

### 2.2 Proxy-Proof Real-Time Streaming (`stream_init` / `stream_poll` / `stream_stop`)

- **Problem:** Buffering proxies such as Apache `mod_proxy_fcgi` (default `flushpackets=off`), Nginx, and Cloudflare hold small `ping`/`traceroute` chunks until EOF.
- **Implementation:**
  1. `POST cmd=stream_init`: runs GC (`lg_stream_*` older than 90s), creates a CSPRNG 32-hex job ID (`random_bytes(16)`), stores it in `$_SESSION['lg_jobs']` (capped at 20 per session), closes the session lock, and returns `{"job":"<32hex>"}`.
  2. `POST cmd=<tool>&host=<target>&job=<32hex>`: validates CSRF, host, and session ownership, closes the session lock, runs `runProcess()` with `ignore_user_abort(true)`, and appends each chunk atomically (`FILE_APPEND | LOCK_EX`) to `sys_get_temp_dir()/lg_stream_<job>.log` (`chmod 0600`). Writes `.done` in `finally`.
  3. `POST cmd=stream_poll&job=<32hex>&offset=<int>`: checks session ownership and `.done` **before** reading bytes from `$offset` (`fread` up to 64 KB), deletes `.log`/`.done`/`.stop` once EOF is reached after `.done`, and returns `{"chunk","offset","done"}`.
  4. `POST cmd=stream_stop&job=<32hex>`: writes `.stop` (`chmod 0600`); `runProcess()` checks `is_file($stopFile)` with a 250ms `stream_select()` timeout and terminates the child process (`SIGTERM`, then `SIGKILL` if still running).
- **Backward compatibility:** Direct `POST` requests without `job=` stream `text/plain` with `ob_end_clean()` before the banner, `ob_implicit_flush(true)`, `zlib.output_compression=0`, `implicit_flush=1`, `apache_setenv('no-gzip', '1')`, `Cache-Control: no-store, no-cache, must-revalidate, max-age=0, no-transform`, `X-Accel-Buffering: no`, `Content-Encoding: none`, and `connection_aborted()` cleanup.

### 2.3 Security Controls (OWASP Top 10:2025 & CWE)

- **CSP Nonce (`A05:2025` / `CWE-79`):** Per-request `base64_encode(random_bytes(16))` nonce emitted on all 3 executable `<script>` elements; `'unsafe-inline'` removed from `script-src`. `upgrade-insecure-requests` and `Strict-Transport-Security` are sent only when `isHttpsRequest()` is true.
- **SSRF & Option Injection (`A01:2025` / `CWE-918`):** `validateHost()` rejects leading `-` flags, private/reserved/loopback/link-local IPs (`FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE`), `localhost`, `.local`, and `.internal` unless `$allowPrivateTargets = true`.
- **Download Handler (`CWE-22`, `CWE-113`, `CWE-770`):** Enforces `realpath()` with trailing `DIRECTORY_SEPARATOR`, `ALLOWED_DOWNLOAD_EXTENSIONS = ['bin', 'zip', 'dat', 'test', 'img', 'iso']`, dotfile/null-byte rejection, sanitized `Content-Disposition` filenames, `MAX_DYNAMIC_DOWNLOAD_MB = 2048`, and `PHP_INT_MAX` overflow check.
- **Stream Job Isolation (`CWE-22`, `CWE-639`):** Strict `/^[a-f0-9]{32}$/` job ID validation, mandatory `$_SESSION['lg_jobs'][$jobId]` ownership check on runner, poll, and stop (cross-session and traversal requests return HTTP `403`).
- **Headers & TLS Detection (`A02:2025` / `CWE-200`):** `Cross-Origin-Opener-Policy: same-origin`, `header_remove('X-Powered-By')`, aligned `Referrer-Policy: strict-origin-when-cross-origin`, JSON-parsed `CF-Visitor`, token-bounded RFC 7239 `Forwarded` regex, and `SERVER_PORT` strict string check.
- **Error Pages (`400.html`–`504.html`):** Inline `onclick` removed in favor of `addEventListener` (`id="back-btn"`), strict `new URL(document.referrer).host === window.location.host` check, `viewport-fit=cover`, `overflow-x: clip`, and `100dvh`.
- **PHP Runtime Advisory (`CVE-2026-109618` / `CVE-2026-109619`):** `session.upload_progress.enabled` is `PHP_INI_PERDIR` and must be set to `0` in `php.ini`/`.user.ini`. Upgrade PHP runtimes to `8.2.35+`, `8.3.36+`, `8.4.27+`, or `8.5.12+` (local test server reported `PHP/8.4.23`).

### 2.4 Frontend Stack (Original UI Preserved)

No extra toolbars, modals, dropdowns, filter bars, or collapsed mobile navbars were added.

- **Bootstrap `5.3.9`** (`cdn.jsdelivr.net`):
  - CSS SRI: `sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX`
  - JS Bundle SRI: `sha384-WyOxWvTyr1QaMPfiPJSv76iReVthorl5uWlFtZPyK0IEB0hGzo9y5Bp9mYanr8Bu`
  - Under-the-hood usage: `data-bs-theme` SSR + toggle sync, `bootstrap.Tooltip` on existing `#themeToggle` and `#scrollToTop`, `bootstrap.Tab.getOrCreateInstance` for URL hash tabs, temporary `.spinner-border-sm` inside the submit button while busy, and local `.min-w-0 { min-width: 0; }`.
- **jQuery `4.1.0`** (`cdn.jsdelivr.net`):
  - JS SRI: `sha384-UGSi5euAzE1p4sK41+yKs3vtdPcidmaW6fY2NUITZkjIPyMVUUYB/BV4A5Oa8uu2`
  - Under-the-hood usage: single consolidated `(function ($) { ... })(window.jQuery)` IIFE with namespaced `.lg` delegated handlers, per-tab `AbortController` map, `submit` busy locking, inline HTTP `403` `Reload Page` button, `prefers-reduced-motion` scroll guard, `Ctrl/Cmd+Enter` submit, and `Esc` abort.
- **Font Awesome `7.3.1`** (`cdn.jsdelivr.net`):
  - CSS SRI: `sha384-qrALq7+6jBOZIQsNnT6xGkMDru64qD6uTlDra39xrt2SoXl4pO3FX6Roz/RpR/BS`
  - Under-the-hood usage: canonical `fa-solid` prefixes, `fa-fw` alignment in `SERVER INFO` / `YOUR IP ADDRESS` / `WHOIS` rows, and FA7 icon names (`fa-location-dot`, `fa-circle-question`, `fa-circle-info`).
- **Removed dead assets:** `purecss@3.0.0`, unused `Montserrat`/`Roboto` Google Fonts, unused `cdnjs.cloudflare.com` preconnect/CSP entries, dead `.btn-green` CSS, dead `$tab['link']` branch, unused `SearchAction` schema, and ineffective `PHP_INI_SYSTEM` `@ini_set()` calls.

### 2.5 SEO, Accessibility & Responsive

- Unescaped `$metaDescription` (escaped at echo only), JSON-LD `dateModified` pinned to `APP_UPDATED`, `php-looking-glass.png` screenshot URL, `og:image` `1134×909`, `hreflang="x-default"`, relative favicon/manifest URLs, and populated `site.webmanifest`.
- `role="tablist"` / `role="presentation"`, `aria-live="polite"`, `role="alert"`, `aria-pressed`, `aria-expanded`, skip-link, `:focus-visible`, `scroll-margin-top`, `prefers-reduced-motion`, `h1` → `h2` → `h3`, iOS `16px` mobile input floor, `44px` mobile touch targets, and breakpoints from `320px` to `3840px` (4K) with safe-area insets.
- **`.data-table` Alignment Fix (`index.php`, `lg-github-1.1.4.php`, and backported to `lg-github-1.1.3.php`):** Switched from `table-layout: fixed` (`40% / 5% / 55%`) to `table-layout: auto`, `vertical-align: middle`, `white-space: nowrap` label column (`width: 146px` desktop / `auto` at `<= 576px`), centered `:` column (`width: 14px` / `12px` mobile), `overflow-wrap: anywhere` value column, and `margin-right: 0.35rem` icon spacing (lines `2096–2101` & `2286–2288` in `1.1.4`; lines `1633–1638` & `1802–1804` in `1.1.3`).

---

## 3. GitHub Actions CI & Verification Matrix

All `.github/workflows/*.yml` actions are pinned to 40-char commit SHAs (`devskim.yml` removed and replaced by `trivy.yml` with pinned `version: v0.77.0`):

| Workflow | Status (pre-squash verified) | Notes |
| :--- | :---: | :--- |
| `Super-Linter` (`v9.0.0`) | **success** | `VALIDATE_ALL_CODEBASE: true`, `VALIDATE_HTML: true`, `phpcs.xml`, top-level `permissions: {}` |
| `MegaLinter` (`v10.2.0`) | **success** | `phplint`, `phpcs`, `php-cs-fixer`, `phpstan` (`level: max`), `psalm` (`6.20.1`, `errorLevel="1"`), `djlint`, `htmlhint`, `markdownlint`, `actionlint`, `zizmor`, `lychee`, `checkov`, `trivy`, `xmllint`, `yamllint` |
| `CodeQL Advanced` (`v4.39.7`) | **success** | `actions` + `javascript-typescript` |
| `Trivy Security Scan` (`v0.36.0`) | **success** | `version: v0.77.0`, `scanners: vuln,misconfig,secret`, SARIF upload (`category: trivy`) |
| `Deploy Jekyll` | **success** | `upload-pages-artifact` / `deploy-pages` `v5.0.1` |

`COPYPASTE_JSCPD`, `SPELL_CSPELL`, and `REPOSITORY_OSV_SCANNER` are disabled in `.mega-linter.yml` (intentional release snapshots, Indonesian docs, no package lockfiles). `https://x\.com/.*` is ignored in `.lycheeignore` due to `403` bot blocking.

### Live Verification (`https://alsyundawy.test`)

- `stream_poll` with traversal (`../etc/passwd`), unknown ID, and cross-session ID (IDOR): **`403`**.
- `ping 1.1.1.1` real-time stream (350ms poll, stop at 4.2s): `0.01s` `stream_init` → `0.38s` banner → `1.10s` `seq=1` → `2.19s` `seq=2` → `3.27s` `seq=3` → `4.36s` `seq=4` → `4.72s` done (`5` live chunks, `551 B`).
- `traceroute 1.1.1.1` real-time stream (stop at 3.0s): `0.38s` banner → `3.29s` `stream_stop` → `3.67s` done (`2` live chunks, `541 B`).

---

## 4. Release Files & Checksums

```text
====================================================================================================
FILE NAME             FILE SIZE     SHA-256 CHECKSUM
====================================================================================================
index.php             180,576 B     ab463d6f4f9195b18f6d1af5db5e97176ff09c41f61ffa1581b3b48c1795366c
lg-github-1.1.4.php   180,576 B     ab463d6f4f9195b18f6d1af5db5e97176ff09c41f61ffa1581b3b48c1795366c
lg-github-1.1.3.php   139,786 B     fda6cfd76bc7d1c7ca1570872635bf6b2ff64dec1edea5c974cec44fd7667e59
====================================================================================================
```

- Do not modify gitignored drafts (`index-1.1.*.php`).
- Never commit `.env`, `.env.vm`, or `.vscode/settings.json` (local URL `https://alsyundawy.test` lives in gitignored `.env`; template in `.env.example`; local `.vscode/settings.json` disables `phpResolver.enableWorkspaceDiagnosticsModule` and `phpResolver.definitionUsePersistentCache` to silence cross-snapshot duplicate warnings).
- Verify live SRI hashes whenever changing CDN URLs:

  ```bash
  curl -fsSL "<cdn-url>" | openssl dgst -sha384 -binary | openssl base64 -A
  ```
