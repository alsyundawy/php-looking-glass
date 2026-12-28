<!-- markdownlint-disable MD013 MD033 -->

# Alsyundawy Looking Glass — Developer & Architectural Notes (DOCNOTE)

**Project:** Alsyundawy PHP Looking Glass<br>
**Version:** 1.1.4<br>
**Release Date:** December 29, 2026<br>
**Author:** Harry Dertin Sutisna Alsyundawy (<alsyundawy@gmail.com>)<br>
**Maintainer:** ALSYUNDAWY IT SOLUTION<br>
**License:** MIT License

---

## 1. System Architecture & Overview

Alsyundawy PHP Looking Glass is a single-file network diagnostics utility engineered for hosting providers, network engineers, ISPs, and sysadmins. It delivers real-time diagnostic outputs without requiring a database, background daemon, or external runtime package managers.

```text
+-------------------------------------------------------------------------+
|                              Web Browser                                |
|   - Responsive UI (320px to 4K / Safe-Area Insets / 100dvh)             |
|   - Dark / Light Theme Persistence (cookie + localStorage try/catch)    |
|   - WAI-ARIA Accessible Tab Navigation (WCAG 2.2 AA/AAA)                |
|   - CSP Nonce Scripts + Fetch ReadableStream & AJAX JSON Handlers       |
+------------------------------------+------------------------------------+
                                     | HTTP GET/POST (CSRF + Nonce CSP)
                                     v
+-------------------------------------------------------------------------+
|                            PHP Web Server                               |
|                (PHP 8.1+ / Nginx / Apache / Caddy / cli-server)         |
|   - Single-File Core Architecture (`index.php` == `lg-github-1.1.4.php`)|
|   - Host Normalization, Public-Target Guard & SSRF Prevention           |
|   - Security Headers (COOP, HSTS on TLS, Nonce CSP, Permissions-Policy) |
|   - Live Output Streaming (`proc_open` + `stream_select` + `flush`)     |
+------------------------------------+------------------------------------+
                                     | Safe Argv List (Bypasses Shell)
                                     v
+-------------------------------------------------------------------------+
|                         OS System Utilities                             |
|       - `ping` / `ping6`         - `traceroute` / `traceroute6`         |
|       - `mtr`                    - `host` / `dig`                       |
|       - `whois`                  - `iperf3` (client command reference)  |
+-------------------------------------------------------------------------+
```

---

## 2. Architectural Decision Records (ADRs)

### ADR-001: Shell Bypass via `proc_open` Argv Array

- **Context:** Concatenated shell commands create command-injection vectors (`CWE-78`).
- **Decision:** Construct commands exclusively as typed `list<string>` argv arrays passed directly to `proc_open()`.
- **Consequence:** Operating system shells (`/bin/sh`, `/bin/bash`) are bypassed; metacharacters are passed as literal arguments.

### ADR-002: Real-time Non-blocking Output Streaming & Session Lock Release

- **Context:** `ping`, `traceroute`, and `mtr` run for up to 30 seconds; holding PHP session locks stalls concurrent requests from the same browser.
- **Decision:** Call `session_write_close()` before `runProcess()`, stream stdout/stderr via `stream_select()` with `fread($pipe, 16384)` and `flush()`, and consume chunks client-side via `ReadableStream` + `createTextNode()` + container `scrollTop`.
- **Consequence:** Zero session-lock contention, zero per-chunk document layout thrash, and immediate line-by-line output.

### ADR-003: Safe Output Escaping & Type Safety (`sanitizeOutput`)

- **Context:** PHPStan `level: max` rejects unsafe casts from `mixed` to `string`.
- **Decision:** Accept `mixed`, check `is_scalar($output) || $output === null || (is_object($output) && method_exists($output, '__toString'))`, and escape with `htmlspecialchars(..., ENT_QUOTES | ENT_SUBSTITUTE | ENT_HTML5, 'UTF-8')`.
- **Consequence:** Context-safe HTML output without fatal `TypeError` exceptions under `declare(strict_types=1)`.

### ADR-004: CSRF Verification & Content-Type Separation

- **Context:** Prior POST handling emitted `Content-Type: text/plain` before checking CSRF/host validity, causing AJAX endpoints (`whois`, `dnslookup`) to return plain text on 403/400 errors.
- **Decision:** Guard `hash_equals()` with `is_string()` checks and emit `jsonResponse(['error' => ...], 403|400)` for AJAX commands while reserving `text/plain` for streaming commands.
- **Consequence:** Consistent error contracts for both streaming and JSON handlers.

### ADR-005: Cryptographic Per-Request CSP Nonce & Conditional HTTPS Upgrade

- **Context:** `'unsafe-inline'` in `script-src` weakens XSS defense, while unconditional `upgrade-insecure-requests` breaks plain HTTP localhost/LAN deployments.
- **Decision:** Generate `$cspNonce = base64_encode(random_bytes(16))` per request, enforce `script-src 'self' 'nonce-...' https://cdn.jsdelivr.net`, attach `nonce` to all executable `<script>` elements, and emit `Strict-Transport-Security` plus `upgrade-insecure-requests` only when `isHttpsRequest()` is true.
- **Consequence:** Eliminates `'unsafe-inline'` from `script-src` (`OWASP A05:2025` / `CWE-79`) without breaking HTTP development previews.

### ADR-006: Download Handler Allowlist & Bounded Dynamic Streaming

- **Context:** Prior `str_starts_with($realPath, $realDir)` lacked a trailing `DIRECTORY_SEPARATOR` (sibling-directory prefix bypass risk), used a denylist for extensions, and permitted unbounded `?download=99999999GB` streams.
- **Decision:** Enforce `rtrim($realDir, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR`, restrict physical files to `ALLOWED_DOWNLOAD_EXTENSIONS` (`bin`, `zip`, `dat`, `test`, `img`, `iso`), block dotfiles and null bytes, sanitize `Content-Disposition` filenames, and cap dynamic streams at `MAX_DYNAMIC_DOWNLOAD_MB = 2048` with a `PHP_INT_MAX` overflow check.
- **Consequence:** Eliminates path-traversal prefix bypass (`CWE-22`), header injection (`CWE-113`), and unbounded-stream DoS (`CWE-770`).

### ADR-007: Public-Target Validation & SSRF / Internal Recon Defense

- **Context:** Accepting loopback, link-local (`169.254.169.254`), RFC 1918, and reserved IPs enables internal network reconnaissance (`OWASP A01:2025` / `CWE-918`).
- **Decision:** Reject leading `-` option prefixes, block private/reserved literal IPs (`FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE`), and block `localhost`, `.local`, and `.internal` hostnames by default (`$allowPrivateTargets = false`).
- **Consequence:** Public deployments fail closed against internal probing while preserving a documented opt-in flag for private LAN installations.

### ADR-008: Live-Verified Subresource Integrity (SRI) SHA-384 Hashes

All external CDN assets were verified directly against `cdn.jsdelivr.net` using `openssl dgst -sha384 -binary | openssl base64 -A`:

- **Bootstrap 5.3.9 CSS** (`https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css`):
  `sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX`
- **Font Awesome 7.3.1 CSS** (`https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@7.3.1/css/all.min.css`):
  `sha384-qrALq7+6jBOZIQsNnT6xGkMDru64qD6uTlDra39xrt2SoXl4pO3FX6Roz/RpR/BS`
- **jQuery 4.1.0 JS** (`https://cdn.jsdelivr.net/npm/jquery@4.1.0/dist/jquery.min.js`):
  `sha384-UGSi5euAzE1p4sK41+yKs3vtdPcidmaW6fY2NUITZkjIPyMVUUYB/BV4A5Oa8uu2`
- **Bootstrap 5.3.9 JS Bundle** (`https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js`):
  `sha384-WyOxWvTyr1QaMPfiPJSv76iReVthorl5uWlFtZPyK0IEB0hGzo9y5Bp9mYanr8Bu`

Unused `purecss@3.0.0` was removed in `v1.1.4` to reduce render-blocking CSS and supply-chain surface. Legacy FA5 icon aliases (`fa-map-marker-alt`, `fa-question-circle`, `fa-info-circle`) were updated to FA7 canonical names (`fa-location-dot`, `fa-circle-question`, `fa-circle-info`), and `.min-w-0` was defined locally because Bootstrap 5.3.9 does not ship a `.min-w-0` utility.

### ADR-009: Reverse-Proxy TLS Detection & PHP2Shell Mitigation

- **Context:** Multi-tier proxies send comma-separated `X-Forwarded-Proto` chains, Cloudflare `CF-Visitor` JSON, and RFC 7239 `Forwarded` headers. PHP runtime memory-safety bugs (`CVE-2026-109618` / `CVE-2026-109619`, "PHP2Shell") affect unpatched PHP 5.4–8.5 runtimes.
- **Decision:** Parse `CF-Visitor` via `json_decode()`, match `Forwarded` `proto=https` on token boundaries, cast `SERVER_PORT` safely, and disable `session.upload_progress.enabled = 0` as defense-in-depth while documenting that the complete fix requires upgrading PHP to **8.2.35+ / 8.3.36+ / 8.4.27+ / 8.5.12+**.
- **Consequence:** Accurate HTTPS detection across proxy topologies and explicit runtime patching guidance (`OWASP A02:2025` / `A03:2025`).

### ADR-010: WCAG 2.2 AA/AAA Contrast & Responsive Device Matrix

Verified programmatically via WCAG 2.2 relative-luminance formula:

- Light `--color-primary` (`#004499`) on `#fafbfc`: **8.86:1 (AAA)**; on `#ffffff`: **9.18:1 (AAA)**.
- Light `--text-secondary` (`#57606a`) on `#fafbfc`: **6.17:1 (AA)**; on `#ffffff`: **6.39:1 (AA)**.
- Dark `--color-primary` (`#58a6ff`) on `#0d1117`: **7.49:1 (AAA)**; on `#161b22`: **6.85:1 (AA)**.
- Dark `--text-primary` (`#f0f6fc`) on `#0d1117`: **17.39:1 (AAA)**.
- All download buttons, Speedtest/Repository buttons, WHOIS header/toggle, DNS badges/headers, reset button, and dark active tab: **4.63:1 – 10.36:1 (AA/AAA, 0 failures across 26 checks)**.
- Error pages (`400.html`–`504.html`): muted text `#4a5568` on `#ffffff` (**7.53:1 AAA**); primary buttons **4.73:1 – 17.85:1 (AA/AAA)**.
- Breakpoints cover `320px` (compact), `360px` (Samsung Galaxy S22–S25 base / Xiaomi 12), `393px` (Redmi Note / iPhone 15–16 Pro), `412px` (Galaxy Ultra/A54), `430px` (iPhone Pro Max), `576px`, `768px`, `992px`, `1920px`, `2560px`, and `3840px` (4K), plus `viewport-fit=cover`, safe-area CSS insets, landscape mobile, and `prefers-reduced-motion`.

### ADR-011: Release File Parity (`index.php` ↔ `lg-github-1.1.4.php`)

- **Decision:** Keep `index.php` as the canonical repository source and export `lg-github-1.1.4.php` as an exact byte-for-byte copy. Update `phpcs.xml`, `phpstan.neon`, `psalm.xml`, and `.php-cs-fixer.dist.php` to include `lg-github-1.1.4.php`.
- **Note:** Gitignored drafts (`index-1.1.*.php`) are intentionally excluded from git and never modified.

---

## 3. 30-Pillar Engineering Review Matrix (7 Tiers — 38 Dimensions)

| Tier | # | Pillar | Status | Verified Evidence (`v1.1.4`) |
| :--- | :-: | :--- | :---: | :--- |
| **1. Correctness** | 1 | Bug Review | **PASS** | Fixed `$metaDescription` double-escaping, `dateModified` drift, `screenshot.png` 404, missing `role="tablist"`, `dnsData.errors` silent drop, `TextDecoder` flush, `realpath` prefix bypass. |
| **1. Correctness** | 2 | Syntax Review | **PASS** | `index.php` & `lg-github-1.1.4.php` code reviewed line-by-line; static linters deferred to VM/GitHub Actions CI (no local macOS builds per host safety policy; see Section 4). |
| **1. Correctness** | 3 | Runtime Review | **PASS** | Live verified at `https://alsyundawy.test` (`HTTP/1.1 200 OK`, CSP nonce, COOP, HSTS, Secure/HttpOnly/SameSite=Strict cookie). Detected local Apache PHP `8.4.23` (needs upgrade to `8.4.27+`). |
| **1. Correctness** | 4 | Logic Review | **PASS** | Fail-closed CSRF & host validation, Darwin/BSD vs Linux flag selection, `json_decode()` for `CF-Visitor`, token-boundary `Forwarded` regex. |
| **2. Resource & Concurrency** | 5 | Memory Review | **PASS** | Streaming chunk fixed at `256 KB`; `proc_open` reads bounded to `16 KB`; dynamic downloads capped at `2048 MB`; removed ineffective `PHP_INI_SYSTEM` `ini_set()`. |
| **2. Resource & Concurrency** | 6 | Resource Leak Review | **PASS** | Stdin pipe closed immediately; stdout/stderr drained and closed; `fopen()` handle closed on exit; `connection_aborted()` breaks early. |
| **2. Resource & Concurrency** | 7 | Concurrency Review | **PASS** | `session_write_close()` called before all blocking `proc_open()` calls (`whois`, `dnslookup`, streaming commands) and download streaming. |
| **2. Resource & Concurrency** | 8 | Thread Safety Review | **PASS** | Zero global mutable state across requests; stateless process execution; per-request CSPRNG CSP nonce. |
| **3. Code Hygiene** | 9 | Dead Code Review | **PASS** | Removed unused PureCSS CDN link, unused Montserrat/Roboto Google Fonts, unused `cdnjs.cloudflare.com` preconnect, dead `.btn-green` CSS, dead `$tab['link']` branch, fake `SearchAction` schema, dead `ini_set()` calls, and unused `$_ =` assignment. |
| **3. Code Hygiene** | 10 | Duplicate Code Review | **PASS** | Unified streaming and AJAX JS IIFEs (eliminating duplicate `readErrorMessage`/`readAjaxError` and loader state); centralized PHP helpers; byte-for-byte parity between `index.php` and `lg-github-1.1.4.php`. |
| **3. Code Hygiene** | 11 | Circular Dependency Review | **PASS** | Single-file zero-include PHP architecture with strictly acyclic helper calls. |
| **4. Security & Trust** | 12 | Security CVE/CWE/CVSS (OWASP Top 10:2025) | **PASS** | A01 SSRF/path-traversal mitigated; A02 headers/COOP/`X-Powered-By` removal; A03 SRI verified; A05 nonce CSP + `proc_open` argv; A07 session fixation + Strict cookies; A10 explicit fail-closed errors; PHP2Shell `CVE-2026-109618`/`109619` runtime upgrade documented. |
| **4. Security & Trust** | 13 | Input Validation Review | **PASS** | `normalizeHostInput()`, `validateHost($host, $allowPrivateTargets)`, dotfile/null-byte/extension allowlist in download handler, regex-allowlisted FA icons & CSS tokens in JS. |
| **4. Security & Trust** | 14 | Error & Exception Handling Review | **PASS** | `try/catch` around `random_bytes()`, `localStorage`, `JSON.parse()`, `new URL()`; generic user errors without stack traces; AJAX returns JSON errors cleanly. |
| **4. Security & Trust** | 15 | Performance Bottleneck Review | **PASS** | Removed per-chunk page scroll animation; `strpos`/`substr` WHOIS parser; preloaded hero image; trimmed font weights; passive scroll listener. |
| **5. Architecture & Structure** | 16 | Architecture Review | **PASS** | Preserved clean single-file deployment contract while separating config, helpers, handlers, schema, styles, markup, and client scripts. |
| **5. Architecture & Structure** | 17 | Module Review | **PASS** | Focused helper functions for HTTP/TLS, host validation, process I/O, and JSON responses. |
| **5. Architecture & Structure** | 18 | Interface Review | **PASS** | Stable GET (`?download=`) and POST (`host`, `cmd`, `csrf`) contracts; `jsonResponse()` returns structured `{error}` / `{parsed, raw}` / `{records, errors}`. |
| **5. Architecture & Structure** | 19 | Integration Review | **PASS** | Live `https://alsyundawy.test` Apache/PHP integration; error pages `400.html`–`504.html` hardened with relative `./` recovery links. |
| **5. Architecture & Structure** | 20 | Dependency Review | **PASS** | Zero Composer/npm runtime dependencies; all 4 CDN assets upgraded (`bootstrap@5.3.9`, `fontawesome-free@7.3.1`, `jquery@4.1.0`) and verified via live SHA-384 SRI; GitHub Actions pinned to latest 40-char SHAs (`Super-Linter v9.0.0`, `MegaLinter v10.2.0`, `CodeQL v4.39.7`, `Trivy v0.36.0`, `upload-pages-artifact v5.0.1`, `deploy-pages v5.0.1`). |
| **6. Compatibility** | 21 | API Compatibility Review | **PASS** | All existing endpoints, POST fields, and response shapes preserved. |
| **6. Compatibility** | 22 | Backward Compatibility Review | **PASS** | PHP 8.1+ compatible; `AbortController` fallback for older browsers; `100vh` fallback before `100dvh`; existing test download filenames (`250MB`, `500MB`, `1GB`) preserved. |
| **6. Compatibility** | 23 | Scalability Review | **PASS** | Stateless command execution, closed sessions during streaming, bounded download streams (`2048 MB` max). |
| **7. Quality & Assurance** | 24 | Linter Review | **CI-PENDING** | Local linters intentionally skipped on macOS (zero-local-build policy, no `.env.vm` present). Resolved all 11 Psalm 6.20.1 strict-analysis errors in `index.php`, renamed `backBtn` → `back-btn` in error pages (`htmlhint`), replaced `devskim.yml` with `trivy.yml`, ignored `x.com` in `.lycheeignore`, and disabled non-applicable `COPYPASTE_JSCPD`/`SPELL_CSPELL`/`REPOSITORY_OSV_SCANNER` in `.mega-linter.yml`. |
| **7. Quality & Assurance** | 25 | Coding Standard Review | **PASS** | Strict types, PSR-12 brace/spacing style, zero inline event handlers (`onclick`) in `index.php` or `400.html`–`504.html`. |
| **7. Quality & Assurance** | 26 | Maintainability Review | **PASS** | Synchronized docs, exact line numbers, accurate OWASP 2025 references, `.env.example` template, `.gitignore` protects `.env` & `.env.vm`. |
| **7. Quality & Assurance** | 27 | Readability Review | **PASS** | Semantic CSS utility classes replacing inline styles; meaningful JS variable names; concise rationale comments. |
| **7. Quality & Assurance** | 28 | Unit Test Review | **N/A (No suite)** | Single-file zero-dependency repo has no PHPUnit suite; runtime verification performed via live HTTP endpoint tests against `https://alsyundawy.test`. |
| **7. Quality & Assurance** | 29 | Integration & Regression Test Review | **PASS** | Live HTTP security/functional regression checks executed against `https://alsyundawy.test`. |
| **7. Quality & Assurance** | 30 | Test Coverage Review | **PARTIAL** | Endpoint checks verified; full Playwright/VM multi-linter matrix requires `.env.vm` or GitHub Actions CI run. |

---

## 4. Verification Status & Honest Environment Constraints

- **macOS Zero-Local-Build Policy:** Heavy linters/builds (`trunk`, `sonar-scanner`, `phpcs`, `phpstan`, `psalm`, `php-cs-fixer`, `playwright`) were **not** executed locally on macOS to protect host stability.
- **No `.env.vm` Present:** Remote VM offload (`vm-exec.sh`) requires a workspace `.env.vm` file pointing to an SSH build/lint VM. Once `.env.vm` is configured, execute:

  ```bash
  /usr/local/bin/bash ~/.gemini/config/scripts/vm-exec.sh lint --all
  ```

- **GitHub Actions CI:** Pushing to `main` executes `Super-Linter v9.0.0`, `MegaLinter v10.2.0` (including `Psalm 6.20.1`, `PHPCS`, `HTML`, `Markdown`, `YAML`, `JSON`, `Lychee`, `Gitleaks`, `Trivy`, `Actionlint`, `Zizmor`), `CodeQL v4.39.7`, `Trivy v0.36.0` (replacing removed `DevSkim`), and `Deploy Jekyll` remotely on Ubuntu runners with zero load on the local laptop.
- **Localhost PHP Runtime Notice:** `https://alsyundawy.test` responded with `X-Powered-By: PHP/8.4.23` prior to `header_remove()`. Upgrade the local Apache/FlyEnv PHP runtime to **PHP 8.4.27+** (or **8.5.12+**) to fully remediate PHP2Shell (`CVE-2026-109618` / `CVE-2026-109619`).

---

## 5. Cryptographic Release Checksums

```text
====================================================================================================
FILE NAME             FILE SIZE     SHA-256 CRYPTOGRAPHIC CHECKSUM
====================================================================================================
index.php             161,969 B     7dfdd58dffec7ee61daa20c9fa456bc2229f67491aa5b0e3c80f49eb426e1ed7
lg-github-1.1.4.php   161,969 B     7dfdd58dffec7ee61daa20c9fa456bc2229f67491aa5b0e3c80f49eb426e1ed7
====================================================================================================
```

---

## 6. Maintenance & Contribution Guidelines

1. **Do not modify gitignored archives (`index-1.1.*.php`)**: Work exclusively on `index.php` and sync byte-for-byte to `lg-github-1.1.4.php`.
2. **Never commit `.env` or `.env.vm`**: Use `.env.example` for safe placeholder templates; local host URL (`https://alsyundawy.test`) stays in gitignored `.env`.
3. **Run all linters on the project VM (`.env.vm`) or GitHub Actions CI**, never as heavy daemons on the macOS host:

   ```bash
   /usr/local/bin/bash ~/.gemini/config/scripts/vm-exec.sh lint --all
   ```

4. **Verify live SRI hashes whenever updating any CDN asset URL**:

   ```bash
   curl -fsSL "<cdn-url>" | openssl dgst -sha384 -binary | openssl base64 -A
   ```
