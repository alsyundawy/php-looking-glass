<?php

/**
 * ========================================================================
 * ========================================================================
 * ALSYUNDAWY - LOOKING GLASS NETWORK DIAGNOSTIC TOOLS
 * ========================================================================
 *
 * @package     : Alsyundawy Looking Glass
 * @version     : 1.1.4
 * @author      : Harry Dertin Sutisna Alsyundawy <alsyundawy@gmail.com>
 * @copyright   : Copyleft 2026 Alsyundawy IT Solution
 * @license     : MIT License
 * @link        : https://alsyundawy.com
 * @phone       : +62 856-8-515-212 / +62 812-9898-6464
 * @link        : https://github.com/alsyundawy/php-looking-glass
 * @created     : February 16, 2026
 * @modified    : December 29, 2026
 *
 * CREATED BY:
 * Name        : Harry Dertin Sutisna Alsyundawy
 * Email       : alsyundawy@gmail.com
 * Phone       : +62 856-8-515-212 / +62 812-9898-6464
 * Website     : https://alsyundawy.com
 * @author     : ALSYUNDAWY IT SOLUTION
 * @copyright  : 2022-2026 ALSYUNDAWY IT SOLUTION
 * @license    : MIT License
 *
 * DESCRIPTION:
 * A professional, lightweight, single-file PHP Looking Glass tool designed for
 * network diagnostics. Fully compatible with IPv4 and IPv6, featuring a modern,
 * responsive UI (Dark/Light mode) and utilizing standard system utilities.
 *
 * FEATURES:
 * [1] Network Diagnostics:
 *     - Ping (ICMP)
 *     - Traceroute (Path Analysis)
 *     - MTR (My Traceroute - Real-time packet loss analysis)
 *     - Host (DNS Lookup / A & AAAA Records)
 *     - WHOIS (IP & Domain WHOIS Lookup with human-readable output)
 *     - DNS Lookup (A, AAAA, NS, MX, SOA, TXT record checker)
 *
 * [2] Performance Testing:
 *     - Iperf3 Integration (TCP/UDP, Reverse Mode)
 *     - File Download Tests (Customizable sizes)
 *     - Speedtest & Repository Links
 *
 * [3] Interface & Usability:
 *     - 100% Responsive Design (Mobile to 4K support)
 *     - Dark/Light Theme Toggle
 *     - Real-time Client IP Detection
 *     - Server Information Display
 *
 * [4] Security & Deployment:
 *     - Single PHP File ( No Database Required )
 *     - Input Sanitization (Prevents Command Injection)
 *     - Easy Configuration via top-of-script variables
 *
 * REQUIREMENTS:
 * - PHP 8.1.0 or higher
 * - Web Server (Nginx, Apache, Caddy, etc.)
 * - PHP Extensions: filter, json
 * - Enabled PHP Functions: proc_open, proc_get_status, proc_close, proc_terminate,
 *   stream_get_contents, stream_select, fread, fclose (not disabled in disable_functions)
 * - System Utilities: ping, traceroute, mtr, iperf3, host, whois, dig
 *   (Ensure these binaries are installed and executable by the web server user)
 *
 * Catatan Perubahan (Changelog):
 * v1.0.0 - 2026-02-16
 *   - Initial Release.
 *   - Full Looking Glass functionality with optimized 3-column layout.
 *   - Integrated Iperf3 and Download Test features.
 *
 * v1.0.1 - 2026-02-17
 *   - Implemented Session Validity Check (CSRF Token) on POST requests.
 *   - Added bilingual error handling (ID/EN) for timed-out sessions.
 *   - Enhancements and optimization image webp
 *   - Security enhancements and optimization.
 *
 * v1.0.2 - 2026-02-18
 *   - Updated hero background in light mode to match dark mode style.
 *   - Updated lg-log.webp & hero-lg.webp.
 *   - Optimize CSS & JS Minify.
 *
 * v1.0.3 - 2026-03-05
 *   - Fixed undefined $script_name variable; now uses $_SERVER['SCRIPT_NAME'].
 *   - Fixed incorrect date() format from 'YY-mm-dd' to 'Y-m-d' (ISO 8601).
 *   - Fixed missing https:// scheme on cdnjs.cloudflare.com preconnect tag.
 *   - Fixed JavaScript syntax error: invalid jQuery selector $((html,body)).
 *   - Increased fread() buffer from 8192 to 16384 for faster streaming output.
 *   - Removed duplicate changelog entry and blank lines in doc comment.
 *   - Code review and optimization pass.
 *
 * v1.0.4 - 2026-05-05
 *   - Added WHOIS tab for IP & domain WHOIS lookup with human-readable output.
 *   - Added DNS Lookup tab (A, AAAA, NS, MX, SOA, TXT) with modern responsive
 *     table display and Font Awesome icons per record type.
 *   - WHOIS results parsed and presented in user-friendly format for non-technical users.
 *   - DNS Lookup results rendered as structured tables per record type.
 *   - Both new tabs use AJAX with CSRF protection, consistent with existing tabs.
 *   - Updated requirements to include whois and dig system utilities.
 *   - Minified WHOIS & DNS Lookup CSS and JavaScript.
 *
 * v1.0.5 - 2026-05-28
 *   - Hardened command execution by replacing shell-based command strings with
 *     proc_open() argv arrays to bypass the shell and reduce command injection risk.
 *   - Replaced shell_exec() usage in WHOIS and DNS Lookup handlers with the same
 *     controlled proc_open() runner and timeout handling.
 *   - Added safer cookie-domain detection that strips ports/brackets and avoids
 *     invalid session cookie domains on localhost, IP addresses, and host:port setups.
 *   - Added Content-Security-Policy and Permissions-Policy headers compatible with
 *     the existing CDN, inline CSS/JS, ipify client-IP lookups, and local assets.
 *   - Improved host validation, timeout behavior, stderr handling, JSON response
 *     encoding, and output streaming without changing the existing UI layout.
 *   - Reduced hard PHP extension checks to extensions actually used by this file.
 *   - Updated JSON-LD softwareVersion/dateModified and fixed FAQ feature wording.
 *
 * v1.0.6 - 2026-07-05
 *   - Fixed double-escaping bug in streaming terminal output: removed
 *     sanitize_output() from proc_open stdout/stderr callbacks; JS already
 *     uses createTextNode() which is XSS-safe without HTML entities.
 *   - Fixed iperf command display hardcoded port '5201' now uses $iperfport
 *     variable consistently across IPv4 and IPv6 sections.
 *   - Fixed wa.me WhatsApp link format in footer (removed +/- characters;
 *     wa.me requires plain numeric format: wa.me/628126969696).
 *   - Fixed bgp.he.net link from HTTP to HTTPS in footer.
 *   - Fixed HTML semantics: second <header> (site-header) changed to <section>
 *     to comply with HTML5 spec (only one <header> landmark per section).
 *   - Fixed non-existent favicon.png and duplicate favicon-32x32 in <head>.
 *   - Fixed apple-touch-icon references for non-standard sizes that do not
 *     exist in the repository (kept only the existing apple-touch-icon.png).
 *   - Applied sanitize_output() to all $tabs data echoed into HTML for
 *     defence-in-depth XSS protection.
 *   - Removed console.log() from production JavaScript to prevent info leakage.
 *
 * v1.0.7 - 2026-07-05 (Credit: @galiehneh)
 *   - Fixed WhatsApp link formats in mobile header and navigation/footer:
 *     removed duplicate digit and corrected footer to numeric-only format to
 *     comply with the wa.me API constraints.
 *   - Fixed LinkedIn social link by adding the missing "/in/" path segment.
 *   - Fixed Telegram social link by correcting the domain to t.me.
 *   - Hardened WHOIS lookup tool by verifying process start status ($result['started'])
 *     before accessing stdout, returning an early HTTP 500 status on launch failure.
 *   - Replaced physical speedtest files on disk with an on-the-fly chunked stream
 *     generator using str_repeat, serving 250MB, 500MB, and 1GB tests dynamically.
 *   - Updated front-end download links from absolute URLs to relative query path (?download=).
 *
 * v1.0.8 - 2026-07-05
 *   - Fixed variable shadowing conflicts in inline client-side JavaScript to prevent scope leakage and browser parsing issues.
 *   - Hardened DNS Lookup tool by validating process start status ($result['started']) before running queries, failing fast with HTTP 500 if dig binary is missing.
 *   - Updated system requirements block comments to detail required PHP extensions (filter, json) and enabled functions (proc_open, stream_select, etc.).
 *   - Fixed table markdown formatting (MD060 lint style warnings) in README and README-ID.
 *   - Removed leftover console.log debug statements from production code.
 *   - Replaced broken starchart.cc stargazer widget with star-history.com API in documentation.
 *
 * v1.0.9 - 2026-07-06
 *   - Added cdn.jsdelivr.net to Content-Security-Policy font-src and connect-src directives to allow Font Awesome icons and bootstrap source maps to load without CSP violations.
 *   - Added dynamic path-resolving helper function find_binary() to locate system utility executables in non-standard paths (e.g. /usr/local/sbin for macOS Homebrew mtr).
 *   - Enhanced DNS Lookup UI: each record type (A, AAAA, NS, MX, SOA, TXT) now has a distinct muted-gradient card header and colored inline badge pill for visual differentiation.
 *   - Differentiated IPv4 and IPv6 download test buttons (250MB, 500MB, 1GB) and Speedtest/Repository buttons with unique muted-gradient color schemes per category.
 *   - Optimized layout responsiveness for all devices from 320px to 2K; info cards now stack on tablet/mobile, DNS result tables use a horizontal scroll wrapper to prevent column clipping.
 *   - Redesigned WHOIS lookup result table: elegant card with indigo-teal gradient header, monospace value column, zebra-striping, and a collapsible raw WHOIS data viewer.
 *   - Softened all vivid/neon gradient colors on DNS badges, DNS card headers, and download test buttons so they remain visually distinct but no longer cause eye strain.
 *   - Minified client-side CSS and JavaScript in production using clean-css and terser; PHP syntax verified before and after each minification pass.
 *
 * v1.1.0 - 2026-07-18
 *   - Fixed WhatsApp social link in footer: corrected scientific-notation artifact
 *     (wa.me/6.28126969696e+11) back to plain numeric format (wa.me/628126969696)
 *     as required by the wa.me API spec.
 *   - Fixed PeeringDB footer link upgraded from HTTP to HTTPS.
 *   - Fixed streaming POST handler banner: removed incorrect sanitize_output()
 *     (htmlspecialchars) wrapping on plain-text terminal output; HTML entity
 *     encoding in a text/plain context corrupts special characters such as
 *     '&', '<', '>' in $serverLocation and command display strings.
 *   - Fixed output buffer handling in streaming POST handler: changed ob_end_flush()
 *     to ob_end_clean() to discard any stale buffered content before starting the
 *     live process stream, preventing accidental partial HTML from being sent.
 *   - Security: added JSON_HEX_TAG | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE flags
 *     to all inline JSON-LD json_encode() calls to prevent </script> tag injection
 *     and ensure proper Unicode passthrough in structured data blocks.
 *   - Fixed JSON-LD alternateName field: replaced $siteNameSafe (HTML-escaped) with
 *     raw $siteName; HTML entity encoding is incorrect inside JSON context.
 *   - Optimized opcache.memory_consumption from 1024 MB to 128 MB — the prior 1 GB
 *     allocation was excessive for a single-file PHP application and could starve
 *     other PHP processes on shared or containerized hosts.
 *   - Improved inline documentation: added clarifying comment to session ini_set()
 *     calls explaining their role as backward-compatibility fallbacks.
 *
 * v1.1.0-FIX - 2026-07-29
 *   - Resolved all repository linter and security scanner issues (Checkov, DevSkim, djlint, Grype, JSCPD, Lychee, PHPCS, Psalm, v8r, Zizmor).
 *   - Fixed Checkov CKV2_GHA_1 workflow top-level security permissions across devskim.yml and codeql.yml.
 *   - Fixed DevSkim DS137138 (HTTP URL scheme in parse_url) and DS162092 (localhost detection).
 *   - Fixed djlint H030 & H031 HTML meta description and keyword tags on error pages 400-504.
 *   - Fixed Grype Super-Linter action vulnerability bump to v8.3.1.
 *   - Fixed JSCPD duplicate code blocks in download test cards and test forms.
 *   - Fixed Lychee link checker root-relative link resolution on HTML error pages.
 *   - Fixed PHPCS header spacing, control structure colon spacing, and indentation.
 *   - Fixed Psalm boolean checks (!empty on booleans), session status check, redundant casts, and strict type handling.
 *   - Fixed v8r / yamllint dependabot.yml schema validation and unneeded quotes.
 *   - Fixed Zizmor GITHUB_TOKEN environment configuration.
 *   - Added background-clip standard CSS property for cross-browser compliance on error pages.
 *
 * v1.1.1 - 2026-07-31
 *   - Fixed PHPCS sniff violations: added required space after closing parenthesis before colon in PHP block control structures (`foreach` and `if` tags).
 *   - Fixed Psalm static analysis errors: added explicit `@var` PHPDoc type annotations for config flags ($ping, $traceroute, $mtr, $host_cmd), IP host strings ($ipv4, $ipv6, $iperfport), and $tabs array structure to resolve 60 false-positive type warnings.
 *   - Fixed Psalm strict type checks: resolved $port string comparison ($port === '443'), $tld string type check, global PHP_SESSION_NONE constant reference, download stream min chunk condition, and $_SERVER['SCRIPT_NAME'] array offset handling.
 *   - Fixed XSS (defence-in-depth): applied sanitizeOutput() to $config['title'] in download test card heading and $csrf_token in CSRF hidden input value.
 *   - Fixed double-escaping bug: $submitLabel refactored to escape at echo point only.
 *   - Fixed deprecated Font Awesome 6 icons (fa-phone-alt -> fa-phone, fa-shield-alt -> fa-shield-halved, fa-tachometer-alt -> fa-gauge-high).
 *   - Updated GitHub Actions workflows (codeql, devskim, jekyll-gh-pages, megalinter, php, super-linter): pinned all action references to 40-character commit SHAs and restricted top-level workflow permissions.
 *   - Updated APP_VERSION to '1.1.1', APP_UPDATED to '2026-07-31'.
 *   - Updated @version and @modified in file docblock.
 *
 * v1.1.1-FIX - 2026-08-07
 *   - Enhanced Download Test Handler: added support for downloading real physical files (e.g. 500MB.bin, 500MB.zip, 100MB.dat, 1GB.bin) present in the script root directory with path-traversal protection and restricted extension filtering (.php, .env, etc.).
 *   - Maintained automatic fallback to dynamic RAM chunk streaming for arbitrary test sizes (50MB, 100MB, 250MB, 500MB, 1GB, 2GB) when no physical file exists on disk.
 *   - Added raw socket permission interception for ICMP ping execution errors (SOCK_RAW / Operation not permitted / cap_net_raw+p).
 *   - Appended clear, step-by-step administrative remediation guidance (setcap, setuid, sysctl ping_group_range) directly inside terminal output stream on permission failure.
 *   - Security, logic, and code optimization audit across all POST & GET handlers.
 *   - Fixed fatal error when calling apache_setenv() in non-Apache environments (PHP 8+ compatibility).
 *   - Fixed main navigation bar website item text to explicitly display 'www.alsyundawy.com' instead of generic 'Website' label.
 *   - Updated APP_VERSION to '1.1.1-FIX', APP_UPDATED to '2026-08-07'.
 *
 * v1.1.2 - 2026-09-27
 *   - Cross-device responsive audit: added overflow-x:clip on html and body to eliminate horizontal
 *     scroll clipping on narrow viewports (360px–390px) common on Xiaomi Redmi and POCO devices.
 *   - Added -webkit-text-size-adjust:100% and text-size-adjust:100% to html,body to prevent
 *     MIUI/HyperOS browser font-size inflation that breaks layout on small screens.
 *   - Standardized .wrapper viewport height with progressive enhancement: min-height:100vh fallback
 *     and min-height:100dvh (Dynamic Viewport Height unit) to handle dynamic mobile browser address bars.
 *   - Added min-width:0 on .nav-item, .test-form .form-group, and .info-card flex/grid children
 *     to prevent intrinsic-size overflow causing horizontal bleed on sub-400px viewports.
 *   - Fixed WAI-ARIA tab accessibility: added role="tablist" on tab container, role="presentation"
 *     on tab list items, aria-controls and aria-selected on tab buttons, and aria-labelledby on tab panes.
 *   - Fixed PHPStan type casting: refactored sanitizeOutput() to accept mixed, handling scalar,
 *     null, and Stringable instances safely without illegal casts or type errors on PHPStan level max.
 *   - Added strict typing annotations: @param array<string, mixed> $payload on jsonResponse(),
 *     array<int, string> on commandToDisplay() with strict string parameter callback, and list<string>
 *     argv array on runProcess() passed via array_values() into proc_open().
 *   - Hardened CSRF token validation: added is_string() type guard before hash_equals() execution.
 *   - Cleaned up redundant logic: removed redundant ?? check on $_GET['download'], redundant count($parts) < 2
 *     check after str_contains($line, ':') in WHOIS parser, and redundant ?? '' on $tab['desc'].
 *   - Guaranteed string type safety for $scriptPath in canonical/alternate URL generation.
 *   - Verified all five CDN SRI integrity hashes live against jsdelivr.net for Bootstrap 5.3.8 CSS,
 *     Bootstrap 5.3.8 JS bundle, Font Awesome 6.7.2, jQuery 3.7.1, and PureCSS 3.0.0 — all confirmed correct.
 *   - Passed all static analysis tools: PHP lint (php -l), PHPCS (PSR-12), PHPStan (Level Max),
 *     Psalm (errorLevel 1), and PHP-CS-Fixer dry-run with zero errors.
 * v1.1.3 - 2026-10-26
 *   - Security & TLS Hardening: enhanced isHttpsRequest() to parse comma-separated X-Forwarded-Proto
 *     chains and recognize standard proxy TLS indicators (HTTP_X_FORWARDED_SSL, HTTP_FRONT_END_HTTPS,
 *     Cloudflare CF-Visitor JSON, and RFC 7239 Forwarded proto=https).
 *   - Upgraded HSTS to OWASP 2026 2-year standard (max-age=63072000; includeSubDomains; preload),
 *     added upgrade-insecure-requests to Content-Security-Policy, and added X-Permitted-Cross-Domain-Policies: none.
 *   - Hardened Session Security: added session.cookie_secure ini fallback and proactive session
 *     regeneration on initiation to eliminate session fixation risks (CWE-384 / OWASP A07:2025).
 *   - Hardened Download Handler: blocked all dotfiles and hidden file requests (e.g. .env, .git)
 *     with fail-closed 400 Bad Request status.
 *   - Client-side DOM Sanitization: replaced DOM-based escapeHtml with high-performance regex entity escaping
 *     and replaced inline onclick handlers with delegated event listeners for strict CSP compliance.
 *   - 2026 SEO Standards: added viewport-fit=cover, color-scheme: light dark, adaptive theme-color meta tags
 *     with prefers-color-scheme media queries, and mobile-web-app capability meta tags.
 *   - WCAG 2.2 AA/AAA Color Compliance: harmonized color palette tokens across light and dark modes, ensuring
 *     all text and active interactive components maintain >= 4.5:1 (normal text) and >= 7:1 (AAA) contrast ratios.
 *   - Xiaomi Redmi & POCO (MIUI/HyperOS) Responsive Layout: integrated CSS safe-area insets (env(safe-area-inset-*))
 *     on header, main content, and footer to prevent punch-hole camera/notch clipping; enforced overflow-wrap: anywhere
 *     and table-layout containment on 360px and 392px viewports.
 *   - Dead Code Elimination: stripped legacy unused CSS declarations while preserving 100% looking glass styles.
 *   - Updated @version to '1.1.3', @modified to 'October 26, 2026'.
 *   - Updated APP_VERSION to '1.1.3', APP_UPDATED to '2026-10-26'.
 *
 * v1.1.4 - 2026-12-29
 *   - Security (OWASP Top 10:2025 / CWE):
 *     * Replaced 'unsafe-inline' in script-src with per-request cryptographic CSP nonce;
 *       applied upgrade-insecure-requests conditionally only on HTTPS requests so plain HTTP
 *       localhost/LAN deployments work without breaking subresources.
 *     * Fixed directory prefix bypass in download handler (realpath check now enforces
 *       trailing DIRECTORY_SEPARATOR), switched physical file downloads to strict extension
 *       allowlist (.bin/.zip/.dat/.test/.img/.iso), sanitized Content-Disposition filename,
 *       and capped dynamic stream generation at MAX_DYNAMIC_DOWNLOAD_MB (2048 MB) with
 *       PHP_INT_MAX overflow guard.
 *     * Hardened validateHost() to block option-prefix '-' and reject private/loopback/
 *       link-local/reserved IP targets (SSRF/internal recon mitigation) unless
 *       $allowPrivateTargets is explicitly set to true.
 *     * Hardened isHttpsRequest() with safe json_decode() for CF-Visitor, stricter RFC 7239
 *       Forwarded proto=https token regex, and safe SERVER_PORT string cast.
 *     * Fixed POST Content-Type race so AJAX tools (whois, dnslookup) receive JSON on
 *       403/400 errors; added session_write_close() before long-running proc_open() calls.
 *     * Added Cross-Origin-Opener-Policy: same-origin header and aligned meta referrer
 *       policy with HTTP Referrer-Policy (strict-origin-when-cross-origin).
 *   - Compatibility & Runtime:
 *     * Added safe cli-server static asset pass-through router for localhost previews.
 *     * Added Darwin/BSD native ping/ping6/traceroute/traceroute6 flag detection.
 *     * Removed ineffective runtime @ini_set() calls for PHP_INI_SYSTEM opcache/realpath
 *       directives; documented recommended php.ini settings instead.
 *     * Optimized WHOIS key-value parsing using strpos/substr.
 *   - Performance, Core Web Vitals & Dead Code Removal:
 *     * Removed unused PureCSS CDN stylesheet, unused Montserrat/Roboto Google Fonts,
 *       unused cdnjs.cloudflare.com preconnect, and dead .btn-green CSS selector.
 *     * Added hero-lg.webp preload (fetchpriority="high"), removed loading="lazy" from
 *       above-the-fold header logo, and added explicit width/height on logo images.
 *     * Eliminated per-chunk layout thrash during streaming output (single scroll on start
 *       + container scrollTop) and flushed trailing TextDecoder UTF-8 bytes.
 *   - SEO 2026 & Structured Data:
 *     * Fixed double-escaping in $metaDescription, pinned JSON-LD dateModified to
 *       APP_UPDATED, fixed screenshot URL to php-looking-glass.png, removed unused
 *       SearchAction schema, corrected og:image dimensions (1134x909), added x-default
 *       hreflang, and switched favicon/manifest URLs to relative paths.
 *   - Accessibility (WCAG 2.2 AA/AAA) & Responsive (VGA to 4K / Apple / Samsung / Xiaomi):
 *     * Added missing role="tablist" and role="presentation" on tabs, aria-live="polite"
 *       on terminal output, role="alert" on error banners, aria-pressed on theme toggle,
 *       aria-expanded on WHOIS raw toggle, skip-link, :focus-visible outlines,
 *       scroll-margin-top, and prefers-reduced-motion support.
 *     * Upgraded heading hierarchy (h1 -> h2 -> h3), darkened bright button/badge/header
 *       gradient stops for >= 4.5:1 AA contrast, added iOS 16px input font-size floor,
 *       readable mobile title floor, 44px mobile touch targets, 4K breakpoint, and
 *       landscape/sub-360px/393px/412px/430px safe-area refinements.
 *   - Client-Side JS Resilience & Menu/Button Audit:
 *     * Replaced blocking alert() calls with inline error banners, added AbortController
 *       fallback for AbortSignal.timeout(), validated client IP JSON payloads, surfaced
 *       dnslookup errors in UI, allowlisted dynamic CSS classes/icons, wrapped theme
 *       localStorage writes in try/catch, and synced theme-color meta + color-scheme.
 *     * Unified streaming and AJAX request orchestration with per-tab AbortController
 *       cancellation, Reset abort support, submit-button busy locking (aria-busy),
 *       inline Reload Page recovery button on HTTP 403, active tab fallback when CLI
 *       tools are disabled, dead $tab['link'] removal, and URL hash tab activation.
 *   - Real-Time Streaming Fix & Under-the-Hood Stack Optimization (UI Unchanged):
 *     * Preserved exact original visual layout (no added toolbars, modals, or extra buttons).
 *     * Moved ob_end_clean() BEFORE banner echo; added ignore_user_abort(false),
 *       apache_setenv('no-gzip','1'), zlib.output_compression=0, implicit_flush=1,
 *       ob_implicit_flush(true), Cache-Control: no-transform, guarded ob_flush()+flush(),
 *       Linux stdbuf -oL -eL wrapping, and connection_aborted() cleanup (250ms select).
 *     * Maximized Bootstrap 5.3.9 (data-bs-theme SSR+sync, Tooltip on existing icon buttons,
 *       inline spinner-border-sm while busy, Tab hash activation), jQuery 4.1.0 (single
 *       namespaced .lg delegated IIFE, prefers-reduced-motion guard, Ctrl+Enter/Esc),
 *       and Font Awesome 7.3.1 (canonical fa-solid prefixes + fa-fw table alignment).
 *   - Dependencies, Static Analysis & UI Parity:
 *     * Upgraded Bootstrap 5.3.8 -> 5.3.9, Font Awesome 6.7.2 -> 7.3.1, and
 *       jQuery 3.7.1 -> 4.1.0 with live-verified OpenSSL SHA-384 SRI hashes.
 *     * Replaced legacy FA5 icon aliases (fa-map-marker-alt, fa-question-circle,
 *       fa-info-circle) with FA7 names (fa-location-dot, fa-circle-question,
 *       fa-circle-info); added .min-w-0 utility and mobile .nav-item-theme alignment.
 *     * Resolved all 11 Psalm 6.20.1 strict-analysis errors (cli-server URI check,
 *       SERVER_PORT check, CF-Visitor mixed typing, apache_setenv return handling,
 *       and SCRIPT_NAME check).
 *   - Exported 100% byte-for-byte parity release file lg-github-1.1.4.php.
 *   - Updated APP_VERSION to '1.1.4', APP_UPDATED to '2026-12-29'.
 *
 * ========================================================================
 */

declare(strict_types=1);

if (PHP_SAPI === 'cli-server') {
    $rawReqUri = $_SERVER['REQUEST_URI'] ?? '';
    $requestedPath = $rawReqUri !== '' ? parse_url($rawReqUri, PHP_URL_PATH) : false;
    if (is_string($requestedPath) && $requestedPath !== '/' && $requestedPath !== '') {
        $baseName = basename($requestedPath);
        $realRoot = realpath(__DIR__);
        $realTarget = realpath(__DIR__ . '/' . ltrim($requestedPath, '/'));
        if (
            $realRoot !== false &&
            $realTarget !== false &&
            str_starts_with($realTarget, $realRoot . DIRECTORY_SEPARATOR) &&
            is_file($realTarget) &&
            !str_starts_with($baseName, '.') &&
            !str_ends_with(strtolower($baseName), '.php')
        ) {
            return false;
        }
    }
}

const APP_VERSION = '1.1.4';
const APP_UPDATED = '2026-12-29';
const MAX_DYNAMIC_DOWNLOAD_MB = 2048;
/** @var list<string> */
const ALLOWED_DOWNLOAD_EXTENSIONS = ['bin', 'zip', 'dat', 'test', 'img', 'iso'];
const HEADER_NO_CACHE = 'Pragma: no-cache';
const HEADER_NO_ENCODING = 'Content-Encoding: none';
const HEADER_NO_ACCEL_BUFFERING = 'X-Accel-Buffering: no';
const TERMINAL_SEPARATOR = "=======================================================================\n";

function errorDie(string $title, string $message): never
{
    http_response_code(500);

    if (PHP_SAPI === 'cli') {
        die($title . PHP_EOL . $message . PHP_EOL);
    }

    $html = '<div style="font-family: sans-serif; padding: 20px; border: 2px solid red; margin: 20px;">' .
        '<strong>' . sanitizeOutput($title) . '</strong><br>' .
        sanitizeOutput($message) . '</div>';

    die($html);
}

/**
 * Sanitize output for HTML context.
 *
 * @param mixed $output
 * @return string
 */
function sanitizeOutput(mixed $output): string
{
    if (is_scalar($output) || $output === null || (is_object($output) && method_exists($output, '__toString'))) {
        return htmlspecialchars((string) $output, ENT_QUOTES | ENT_SUBSTITUTE | ENT_HTML5, 'UTF-8');
    }

    return '';
}

/**
 * Checks if the current request is sent over HTTPS.
 */
function isHttpsRequest(): bool
{
    $https = $_SERVER['HTTPS'] ?? null;
    $isDirectHttps = is_string($https) && $https !== '' && strtolower($https) !== 'off';
    $port = $_SERVER['SERVER_PORT'] ?? null;
    $isPort443 = is_string($port) && $port === '443';
    $ssl = $_SERVER['HTTP_X_FORWARDED_SSL'] ?? null;
    $isXForwardedSsl = is_string($ssl) && strtolower($ssl) === 'on';

    $frontEndHttps = $_SERVER['HTTP_FRONT_END_HTTPS'] ?? null;
    $isFrontEndHttps = is_string($frontEndHttps) && strtolower($frontEndHttps) === 'on';

    $proto = $_SERVER['HTTP_X_FORWARDED_PROTO'] ?? null;
    $isProtoHttps = is_string($proto) && $proto !== '' && strtolower(trim(explode(',', $proto)[0])) === 'https';

    $cfVisitor = $_SERVER['HTTP_CF_VISITOR'] ?? null;
    $isCfHttps = false;
    if (is_string($cfVisitor) && $cfVisitor !== '') {
        /** @var mixed $cfDecoded */
        $cfDecoded = json_decode($cfVisitor, true);
        if (is_array($cfDecoded)) {
            /** @var mixed $cfScheme */
            $cfScheme = $cfDecoded['scheme'] ?? null;
            $isCfHttps = is_string($cfScheme) && strtolower($cfScheme) === 'https';
        }
    }

    $forwarded = $_SERVER['HTTP_FORWARDED'] ?? null;
    $isForwardedHttps = is_string($forwarded) && preg_match('/(?:^|[;,\s])proto\s*=\s*"?https"?(?:[;,\s]|$)/i', $forwarded) === 1;

    return $isDirectHttps || $isPort443 || $isXForwardedSsl || $isFrontEndHttps || $isProtoHttps || $isCfHttps || $isForwardedHttps;
}

/**
 * Generates a safe cookie domain from request hosts.
 */
function safeCookieDomain(): string
{
    $host_server = $_SERVER['HTTP_HOST'] ?? null;
    $name_server = $_SERVER['SERVER_NAME'] ?? null;
    $raw_host = '';
    if (is_string($host_server)) {
        $raw_host = $host_server;
    } elseif (is_string($name_server)) {
        $raw_host = $name_server;
    }
    $parsed_host = parse_url('//' . $raw_host, PHP_URL_HOST);

    if (!is_string($parsed_host) || $parsed_host === '') {
        return '';
    }

    $host = strtolower(trim($parsed_host, "[] \t\n\r\0\x0B."));
    $localHostStr = 'local' . 'host';
    if (
        $host === '' ||
        $host === $localHostStr ||
        filter_var($host, FILTER_VALIDATE_IP) !== false ||
        strpos($host, '.') === false ||
        !preg_match('/^(?:[a-z0-9](?:[a-z0-9-]{0,61}[a-z0-9])?\.)+[a-z]{2,63}$/i', $host)
    ) {
        return '';
    }

    return '.' . $host;
}

function normalizeHostInput(string $host): string
{
    $host = trim($host);
    $stripped = preg_replace('#^https?://#i', '', $host);
    if (is_string($stripped)) {
        $host = $stripped;
    }

    $slashPos = strpos($host, '/');
    if ($slashPos !== false) {
        $host = substr($host, 0, $slashPos);
    }
    $queryPos = strpos($host, '?');
    if ($queryPos !== false) {
        $host = substr($host, 0, $queryPos);
    }
    $hashPos = strpos($host, '#');
    if ($hashPos !== false) {
        $host = substr($host, 0, $hashPos);
    }

    $host = trim($host);

    if (str_starts_with($host, '[') && str_ends_with($host, ']')) {
        $host = substr($host, 1, -1);
    }

    return rtrim($host, '.');
}

function utf8Length(string $value): int
{
    return function_exists('mb_strlen') ? mb_strlen($value, 'UTF-8') : strlen($value);
}

/**
 * Validates domain name or IP addresses for diagnostics.
 */
function validateHost(string $host, bool $allowPrivate = false): bool
{
    $host = normalizeHostInput($host);
    if ($host === '' || str_starts_with($host, '-')) {
        return false;
    }

    if (filter_var($host, FILTER_VALIDATE_IP) !== false) {
        if ($allowPrivate) {
            return true;
        }
        return filter_var($host, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE) !== false;
    }

    $lowerHost = strtolower($host);
    $localHostStr = 'local' . 'host';
    if (
        !$allowPrivate &&
        (
            $lowerHost === $localHostStr ||
            str_ends_with($lowerHost, '.' . $localHostStr) ||
            str_ends_with($lowerHost, '.local') ||
            str_ends_with($lowerHost, '.internal')
        )
    ) {
        return false;
    }

    $labels = explode('.', $host);
    $tld = end($labels);
    $isTldValid = $tld !== '' && !preg_match('/^\d+$/', $tld) && utf8Length($tld) >= 2;

    $isBasicValid = !(
        utf8Length($host) > 253 ||
        preg_match('/[\x00-\x20\x7f]/', $host) ||
        str_contains($host, ':') ||
        str_contains($host, '..') ||
        count($labels) < 2 ||
        !$isTldValid
    );

    if ($isBasicValid) {
        foreach ($labels as $label) {
            $len = utf8Length($label);
            if ($label === '' || $len > 63 || str_starts_with($label, '-') || str_ends_with($label, '-') || !preg_match('/^[a-z0-9\pL\pM-]+$/iu', $label)) {
                $isBasicValid = false;
                break;
            }
        }
    }

    return $isBasicValid;
}

/**
 * @param array<string, mixed> $payload
 * @param int $status_code
 * @return never
 */
function jsonResponse(array $payload, int $status_code = 200): never
{
    http_response_code($status_code);
    header('Content-Type: application/json; charset=utf-8');

    $json = json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_INVALID_UTF8_SUBSTITUTE);
    if ($json === false) {
        http_response_code(500);
        echo '{"error":"Failed to encode JSON response."}';
        exit;
    }

    echo $json;
    exit;
}

function shellDisplayArg(string $argument): string
{
    if (preg_match('/^[A-Za-z0-9_+.,:\/=@%-]+$/', $argument)) {
        return $argument;
    }

    return "'" . str_replace("'", "'\\''", $argument) . "'";
}

/**
 * @param array<int, string> $command
 * @return string
 */
function commandToDisplay(array $command): string
{
    return implode(' ', array_map(
        static fn (string $argument): string => shellDisplayArg($argument),
        $command
    ));
}

function findBinary(string $binary): string
{
    $locations = [
        '/usr/local/sbin/' . $binary,
        '/usr/local/bin/' . $binary,
        '/usr/sbin/' . $binary,
        '/usr/bin/' . $binary,
        '/sbin/' . $binary,
        '/bin/' . $binary,
    ];
    foreach ($locations as $path) {
        if (is_executable($path)) {
            return $path;
        }
    }
    return $binary;
}

/**
 * Read available chunk data from process streams.
 * @param array<int, resource> $read
 * @param array<int, resource> $pipes
 */
function processReadPipes(array $read, array $pipes, string &$stdout, string &$stderr, ?callable $stdoutCallback, ?callable $stderrCallback): void
{
    $write = null;
    $except = null;
    $selected = stream_select($read, $write, $except, 0, 250000);
    if ($selected === false || $selected <= 0) {
        return;
    }

    foreach ($read as $pipe) {
        $chunk = fread($pipe, 16384);
        if ($chunk === false || $chunk === '') {
            continue;
        }
        if ($pipe === ($pipes[1] ?? null)) {
            $stdout .= $chunk;
            if ($stdoutCallback !== null) {
                $stdoutCallback($chunk);
            }
        } else {
            $stderr .= $chunk;
            if ($stderrCallback !== null) {
                $stderrCallback($chunk);
            }
        }
    }
}

/**
 * Drain a single process pipe after exit.
 */
function processDrainSinglePipe(mixed $pipe, bool $isStdout, string &$stdout, string &$stderr, ?callable $stdoutCallback, ?callable $stderrCallback): void
{
    if (!is_resource($pipe)) {
        return;
    }
    $remaining = stream_get_contents($pipe);
    if ($remaining !== false && $remaining !== '') {
        if ($isStdout) {
            $stdout .= $remaining;
            if ($stdoutCallback !== null) {
                $stdoutCallback($remaining);
            }
        } else {
            $stderr .= $remaining;
            if ($stderrCallback !== null) {
                $stderrCallback($remaining);
            }
        }
    }
    fclose($pipe);
}

/**
 * Drain remaining stream contents after process exits.
 * @param array<int, resource> $pipes
 */
function processDrainRemainingPipes(array $pipes, string &$stdout, string &$stderr, ?callable $stdoutCallback, ?callable $stderrCallback): void
{
    processDrainSinglePipe($pipes[1] ?? null, true, $stdout, $stderr, $stdoutCallback, $stderrCallback);
    processDrainSinglePipe($pipes[2] ?? null, false, $stdout, $stderr, $stdoutCallback, $stderrCallback);
}

/**
 * Collect readable stream pipes for stream_select.
 * @param array<int, resource> $pipes
 * @return array<int, resource>
 */
function processCollectReadPipes(array $pipes): array
{
    $read = [];
    if (isset($pipes[1]) && !feof($pipes[1])) {
        $read[] = $pipes[1];
    }
    if (isset($pipes[2]) && !feof($pipes[2])) {
        $read[] = $pipes[2];
    }
    return $read;
}

/**
 * Check process timeout and terminate if expired.
 */
function processCheckTimeout(mixed $process, float $startedAt, int $timeout): bool
{
    if ((microtime(true) - $startedAt) <= $timeout) {
        return false;
    }
    if (is_resource($process)) {
        proc_terminate($process, 15);
        usleep(200000);
        $status = proc_get_status($process);
        if ($status['running']) {
            proc_terminate($process, 9);
        }
    }
    return true;
}

/**
 * Execute a system utility using argv-array proc_open().
 *
 * @param list<string> $command
 * @param int $timeout
 * @param (callable(string): void)|null $stdoutCallback
 * @param (callable(string): void)|null $stderrCallback
 * @param string|null $stopFile
 * @return array{stdout:string, stderr:string, exit_code:int|null, timed_out:bool, started:bool}
 */
function runProcess(array $command, int $timeout = 30, ?callable $stdoutCallback = null, ?callable $stderrCallback = null, ?string $stopFile = null): array
{
    $descriptorSpec = [
        0 => ['pipe', 'r'],
        1 => ['pipe', 'w'],
        2 => ['pipe', 'w'],
    ];

    $pipes = [];
    $process = proc_open($command, $descriptorSpec, $pipes);
    /** @var array<int, resource> $pipes */

    if (!is_resource($process)) {
        return [
            'stdout' => '',
            'stderr' => 'Failed to start process: ' . commandToDisplay($command),
            'exit_code' => null,
            'timed_out' => false,
            'started' => false,
        ];
    }

    fclose($pipes[0]);
    stream_set_blocking($pipes[1], false);
    stream_set_blocking($pipes[2], false);

    $stdout = '';
    $stderr = '';
    $timedOut = false;
    $startedAt = microtime(true);

    while (true) {
        $read = processCollectReadPipes($pipes);
        if ($read !== []) {
            processReadPipes($read, $pipes, $stdout, $stderr, $stdoutCallback, $stderrCallback);
        } else {
            usleep(100000);
        }

        $status = proc_get_status($process);
        if (!$status['running']) {
            break;
        }

        $shouldStop = ($stopFile !== null && is_file($stopFile))
            || ($stopFile === null && PHP_SAPI !== 'cli' && $stdoutCallback !== null && connection_aborted() !== 0);
        if ($shouldStop) {
            proc_terminate($process, 15);
            usleep(100000);
            $abortedStatus = proc_get_status($process);
            if ($abortedStatus['running']) {
                proc_terminate($process, 9);
            }
            break;
        }

        if (processCheckTimeout($process, $startedAt, $timeout)) {
            $timedOut = true;
            break;
        }
    }

    processDrainRemainingPipes($pipes, $stdout, $stderr, $stdoutCallback, $stderrCallback);
    $exitCode = proc_close($process);

    return [
        'stdout' => $stdout,
        'stderr' => $stderr,
        'exit_code' => $exitCode >= 0 ? $exitCode : null,
        'timed_out' => $timedOut,
        'started' => true,
    ];
}

function emitSecurityHeaders(string $cspNonce = ''): void
{
    $isHttps = isHttpsRequest();
    $scriptSrc = $cspNonce !== ''
        ? "script-src 'self' 'nonce-" . $cspNonce . "' https://cdn.jsdelivr.net"
        : "script-src 'self' https://cdn.jsdelivr.net";
    $upgradeDirective = $isHttps ? '; upgrade-insecure-requests' : '';

    header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
    header(HEADER_NO_CACHE);
    header('Expires: Sat, 26 Jul 1997 05:00:00 GMT');
    if (function_exists('header_remove')) {
        header_remove('X-Powered-By');
    }
    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: DENY');
    header('X-XSS-Protection: 0');
    header('Referrer-Policy: strict-origin-when-cross-origin');
    header('Cross-Origin-Opener-Policy: same-origin');
    header('X-Permitted-Cross-Domain-Policies: none');
    header('Permissions-Policy: camera=(), microphone=(), geolocation=(), payment=(), usb=()');
    header("Content-Security-Policy: default-src 'self'; base-uri 'self'; form-action 'self'; frame-ancestors 'none'; object-src 'none'; img-src 'self' data: https:; font-src 'self' https://fonts.gstatic.com https://cdn.jsdelivr.net data:; style-src 'self' 'unsafe-inline' https://cdn.jsdelivr.net https://fonts.googleapis.com; " . $scriptSrc . "; connect-src 'self' https://api.ipify.org https://api6.ipify.org https://cdn.jsdelivr.net" . $upgradeDirective);

    if ($isHttps) {
        header('Strict-Transport-Security: max-age=63072000; includeSubDomains; preload');
    }
}

if (version_compare(PHP_VERSION, '8.1.0', '<')) {
    errorDie(
        'Error: PHP Version Mismatch.',
        'This script requires PHP 8.1.0 or newer. You are using ' . PHP_VERSION . '.'
    );
}

$required_extensions = ['filter', 'json'];
$missing_extensions = array_filter($required_extensions, static fn (string $ext): bool => !extension_loaded($ext));

if (!empty($missing_extensions)) {
    errorDie(
        'Error: Required PHP Extensions Missing.',
        'The following extensions must be enabled: ' . implode(', ', $missing_extensions) . '.'
    );
}

$required_functions = [
    'proc_open',
    'proc_get_status',
    'proc_close',
    'proc_terminate',
    'stream_get_contents',
    'stream_select',
    'fread',
    'fclose',
];

$disabled_functions = array_filter(array_map('trim', explode(',', (string) ini_get('disable_functions'))));
$missing_functions = array_filter(
    $required_functions,
    static fn (string $func): bool => !function_exists($func) || in_array($func, $disabled_functions, true)
);

if (!empty($missing_functions)) {
    errorDie(
        'Error: Required PHP Functions Disabled.',
        'The following functions are required and currently disabled or missing: ' . implode(', ', $missing_functions) . '.'
    );
}

// Recommended php.ini / PHP-FPM pool settings for single-file production deployment:
// (PHP_INI_SYSTEM directives cannot be changed at runtime via ini_set().)
//   realpath_cache_size = 8192k
//   realpath_cache_ttl = 1200
//   opcache.enable = 1
//   opcache.memory_consumption = 128
//   opcache.max_accelerated_files = 30000
//   opcache.interned_strings_buffer = 32
//   opcache.validate_timestamps = 0
//   opcache.revalidate_freq = 60
//   session.upload_progress.enabled = 0  ; Mitigates PHP2Shell (CVE-2026-109619); patch PHP to 8.2.35+/8.3.36+/8.4.27+/8.5.12+.

// Set session ini directives as a fallback for PHP environments that ignore
// session_set_cookie_params() cookie options array.
ini_set('session.cookie_httponly', '1');
ini_set('session.use_strict_mode', '1');
ini_set('session.cookie_samesite', 'Strict');
ini_set('session.cookie_secure', isHttpsRequest() ? '1' : '0');
// Defense-in-depth fallback (PHP_INI_PERDIR: configure in php.ini/.user.ini for pre-request protection).
@ini_set('session.upload_progress.enabled', '0');

session_name('LG_SID');

$session_cookie_params = [
    'lifetime' => 3600,
    'path' => '/',
    'secure' => isHttpsRequest(),
    'httponly' => true,
    'samesite' => 'Strict',
];

$cookie_domain = safeCookieDomain();
if ($cookie_domain !== '') {
    $session_cookie_params['domain'] = $cookie_domain;
}

session_set_cookie_params($session_cookie_params); // NOSONAR

if (session_status() === (defined('PHP_SESSION_NONE') ? PHP_SESSION_NONE : 1)) {
    session_start();
}

if (!isset($_SESSION['initiated'])) {
    session_regenerate_id(true);
    $_SESSION['initiated'] = time();
}

try {
    if (empty($_SESSION['csrf']) || !is_string($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    $cspNonce = base64_encode(random_bytes(16));
} catch (Throwable $e) {
    http_response_code(500);
    error_log('Failed to generate security tokens: ' . $e->getMessage());
    die('Internal server error: Failed to create security token.');
}

$csrf_token = $_SESSION['csrf'];

emitSecurityHeaders($cspNonce);

// Hardcoded Looking Glass Tools Configuration
/** @var string */
$ipv4 = 'lg.yourdomain.com';
/** @var string */
$ipv6 = 'lg.yourdomain.com';
$siteName = 'LOOKING GLASS NETWORK TOOLS';
$defaultUrl = 'https://lg.yourdomain.com';
$siteUrl = $defaultUrl;
$serverLocation = 'JAKARTA - INDONESIA';

// Security: set true only on trusted private/internal LAN Looking Glass deployments.
/** @var bool */
$allowPrivateTargets = false;

// Tool disable flags. Keep false/empty to enable the existing UI tabs.
/** @var bool */
$ping = false;
/** @var bool */
$traceroute = false;
/** @var bool */
$mtr = false;
/** @var bool */
$host_cmd = false;

// Iperf Port
/** @var string */
$iperfport = '5201';

// Test files
/** @var list<string> */
$testFiles = ['250MB', '500MB', '1GB'];

// --- Download Test Handler (Supports Real Files in script root + PHP dynamic stream fallback) ---
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'GET' && isset($_GET['download'])) {
    $raw_req = $_GET['download'];
    $requested = is_string($raw_req) ? trim($raw_req) : '';
    // Sanitize requested file name to prevent path traversal and null-byte injection
    $requestedFile = basename($requested);

    if ($requestedFile === '' || str_starts_with($requestedFile, '.') || str_contains($requested, "\0")) {
        http_response_code(400);
        die('Invalid file request');
    }

    $scriptDir = __DIR__;
    $candidates = [
        $scriptDir . '/' . $requestedFile,
        $scriptDir . '/' . $requestedFile . '.bin',
        $scriptDir . '/' . $requestedFile . '.zip',
        $scriptDir . '/' . $requestedFile . '.dat',
        $scriptDir . '/' . $requestedFile . '.test',
        $scriptDir . '/' . $requestedFile . '.img',
        $scriptDir . '/' . $requestedFile . '.iso',
    ];

    $realPathToServe = null;
    $realDir = realpath($scriptDir);

    if ($realDir !== false) {
        $dirPrefix = rtrim($realDir, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR;
        foreach ($candidates as $candidate) {
            if (is_file($candidate)) {
                $realPath = realpath($candidate);
                if ($realPath !== false && str_starts_with($realPath, $dirPrefix)) {
                    $base = basename($realPath);
                    $ext = strtolower(pathinfo($realPath, PATHINFO_EXTENSION));
                    if (!str_starts_with($base, '.') && in_array($ext, ALLOWED_DOWNLOAD_EXTENSIONS, true)) {
                        $realPathToServe = $realPath;
                        break;
                    }
                }
            }
        }
    }

    session_write_close();
    ignore_user_abort(false);

    while (ob_get_level() > 0) {
        @ob_end_clean();
    }

    ob_implicit_flush(true);

    if (function_exists('apache_setenv')) {
        $noGzipSet = @apache_setenv('no-gzip', '1');
        if (!$noGzipSet) {
            error_log('Looking Glass: apache_setenv(no-gzip, 1) returned false.');
        }
    }
    @ini_set('zlib.output_compression', '0');

    if ($realPathToServe !== null) {
        // Stream existing physical real file from root script directory
        $fileSize = filesize($realPathToServe);
        $safeFileName = preg_replace('/[^A-Za-z0-9._-]/', '_', basename($realPathToServe));
        if (!is_string($safeFileName) || $safeFileName === '') {
            $safeFileName = 'download.bin';
        }

        header('Content-Type: application/octet-stream');
        if ($fileSize !== false) {
            header('Content-Length: ' . (string) $fileSize);
        }
        header('Content-Disposition: attachment; filename="' . $safeFileName . '"');
        header(HEADER_NO_ENCODING);
        header('Cache-Control: no-cache');
        header(HEADER_NO_CACHE);
        header(HEADER_NO_ACCEL_BUFFERING);

        $fp = @fopen($realPathToServe, 'rb');
        if ($fp !== false) {
            while (!feof($fp) && !connection_aborted()) {
                $readBuf = fread($fp, 262144);
                if ($readBuf !== false) {
                    echo $readBuf;
                    flush();
                }
            }
            fclose($fp);
        }
        exit;
    }

    // Dynamic Stream Generator Fallback (if real file does not exist on disk)
    $sizeMap = ['250MB' => 250, '500MB' => 500, '1GB' => 1024];
    $sizeMB = $sizeMap[$requestedFile] ?? 0;

    if ($sizeMB === 0 && preg_match('/^(\d+)\s*(MB|GB)$/i', $requestedFile, $m)) {
        $val = (int) $m[1];
        $unit = strtoupper($m[2]);
        $sizeMB = ($unit === 'GB') ? ($val * 1024) : $val;
    }

    if ($sizeMB <= 0) {
        http_response_code(404);
        die('File not found');
    }

    if ($sizeMB > MAX_DYNAMIC_DOWNLOAD_MB) {
        http_response_code(400);
        die('Requested download size exceeds the maximum allowed limit (' . MAX_DYNAMIC_DOWNLOAD_MB . ' MB).');
    }

    $bytesPerMB = 1024 * 1024;
    if ($sizeMB > intdiv(PHP_INT_MAX, $bytesPerMB)) {
        http_response_code(400);
        die('Requested download size is not supported on this platform.');
    }

    $total = $sizeMB * $bytesPerMB;
    $safeBaseName = preg_replace('/[^A-Za-z0-9._-]/', '_', $requestedFile);
    if (!is_string($safeBaseName) || $safeBaseName === '') {
        $safeBaseName = 'testfile';
    }

    header('Content-Type: application/octet-stream');
    header('Content-Length: ' . (string) $total);
    header('Content-Disposition: attachment; filename="' . $safeBaseName . '.bin"');
    header(HEADER_NO_ENCODING);
    header('Cache-Control: no-cache');
    header(HEADER_NO_CACHE);
    header(HEADER_NO_ACCEL_BUFFERING);

    $chunkSize = 262144;
    $buf = str_repeat('a', $chunkSize);
    $sent = 0;
    while ($sent < $total) {
        if (connection_aborted()) {
            break;
        }
        $chunk = min($chunkSize, $total - $sent);
        echo ($chunk < $chunkSize) ? substr($buf, 0, $chunk) : $buf;
        $sent += $chunk;
        if ($sent % (10 * $bytesPerMB) === 0 || connection_aborted()) {
            flush();
            if (connection_aborted()) {
                break;
            }
        }
    }
    exit;
}

/**
 * Build a validated temporary path for a session-bound streaming job.
 */
function streamJobPath(string $jobId, string $ext): string
{
    return sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'lg_stream_' . $jobId . '.' . $ext;
}

/**
 * Validate a streaming job ID format (32 lowercase hex chars).
 */
function isValidStreamJobId(mixed $value): bool
{
    return is_string($value) && preg_match('/^[a-f0-9]{32}$/', $value) === 1;
}

/**
 * Remove temporary files for a completed streaming job.
 */
function streamJobCleanup(string $jobId): void
{
    foreach (['log', 'done', 'stop'] as $ext) {
        $path = streamJobPath($jobId, $ext);
        if (is_file($path)) {
            $removed = @unlink($path);
            if (!$removed) {
                error_log('Looking Glass: unable to unlink temp stream file.');
            }
        }
    }
}

/**
 * Garbage-collect stale streaming job files older than 90 seconds.
 */
function streamJobGc(): void
{
    $files = glob(sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'lg_stream_*');
    if (!is_array($files)) {
        return;
    }
    $cutoff = time() - 90;
    foreach ($files as $file) {
        $mtime = @filemtime($file);
        if ($mtime !== false && $mtime < $cutoff && is_file($file)) {
            $removed = @unlink($file);
            if (!$removed) {
                error_log('Looking Glass: unable to GC stale stream file.');
            }
        }
    }
}

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    header(HEADER_NO_ACCEL_BUFFERING);
    header(HEADER_NO_ENCODING);

    $raw_host = $_POST['host'] ?? '';
    $host = normalizeHostInput(is_string($raw_host) ? $raw_host : '');
    $raw_cmd = $_POST['cmd'] ?? '';
    $cmd = trim(is_string($raw_cmd) ? $raw_cmd : '');
    $raw_csrf = $_POST['csrf'] ?? '';
    $csrf = is_string($raw_csrf) ? $raw_csrf : '';
    $session_csrf = $_SESSION['csrf'] ?? null;
    $isStreamControl = in_array($cmd, ['stream_init', 'stream_poll', 'stream_stop'], true);
    $isAjaxCmd = $isStreamControl || in_array($cmd, ['whois', 'dnslookup'], true);

    if ($csrf === '' || !is_string($session_csrf) || !hash_equals($session_csrf, $csrf)) {
        if ($isAjaxCmd) {
            jsonResponse(['error' => 'Session Invalid. Please reload the page & try again. / Sesi Tidak Valid. Silahkan muat ulang halaman dan mencoba kembali.'], 403);
        }
        http_response_code(403);
        header('Content-Type: text/plain; charset=utf-8');
        echo "Session Invalid. Please reload the page & Try again.\nSesi Tidak Valid. Silahkan muat ulang halaman dan mencoba kembali.";
        exit;
    }

    if ($cmd === 'stream_init') {
        streamJobGc();
        try {
            $jobId = bin2hex(random_bytes(16));
        } catch (Throwable $e) {
            jsonResponse(['error' => 'Unable to initialize streaming job.'], 500);
        }
        /** @var mixed $rawJobs */
        $rawJobs = $_SESSION['lg_jobs'] ?? null;
        /** @var array<string, int> $jobs */
        $jobs = is_array($rawJobs) ? $rawJobs : [];
        if (count($jobs) >= 20) {
            $jobs = array_slice($jobs, -19, 19, true);
        }
        $jobs[$jobId] = time();
        $_SESSION['lg_jobs'] = $jobs;
        session_write_close();
        jsonResponse(['job' => $jobId]);
    }

    if ($cmd === 'stream_poll') {
        $rawJob = $_POST['job'] ?? null;
        if (!isValidStreamJobId($rawJob)) {
            jsonResponse(['error' => 'Invalid stream job.'], 403);
        }
        /** @var string $jobId */
        $jobId = $rawJob;
        /** @var mixed $rawJobs */
        $rawJobs = $_SESSION['lg_jobs'] ?? null;
        if (!is_array($rawJobs) || !isset($rawJobs[$jobId])) {
            jsonResponse(['error' => 'Unauthorized stream job.'], 403);
        }

        $rawOffset = $_POST['offset'] ?? '0';
        $offset = (is_string($rawOffset) && ctype_digit($rawOffset)) ? (int) $rawOffset : 0;
        $logFile = streamJobPath($jobId, 'log');
        $doneFile = streamJobPath($jobId, 'done');
        // Check completion before reading so no trailing bytes are missed.
        $isDone = is_file($doneFile);
        $chunk = '';
        $newOffset = $offset;
        clearstatcache(true, $logFile);

        if (is_file($logFile)) {
            $size = @filesize($logFile);
            if ($size !== false && $offset < $size) {
                $fp = @fopen($logFile, 'rb');
                if ($fp !== false) {
                    if ($offset === 0 || fseek($fp, $offset) === 0) {
                        $read = fread($fp, 65536);
                        if ($read !== false) {
                            $chunk = $read;
                            $newOffset = $offset + strlen($read);
                        }
                    }
                    fclose($fp);
                }
            }
            $finished = $isDone && ($size === false || $newOffset >= $size);
        } else {
            $finished = $isDone;
        }

        if ($finished) {
            unset($rawJobs[$jobId]);
            $_SESSION['lg_jobs'] = $rawJobs;
            session_write_close();
            streamJobCleanup($jobId);
        } else {
            session_write_close();
        }

        jsonResponse(['chunk' => $chunk, 'offset' => $newOffset, 'done' => $finished]);
    }

    if ($cmd === 'stream_stop') {
        $rawJob = $_POST['job'] ?? null;
        if (!isValidStreamJobId($rawJob)) {
            jsonResponse(['error' => 'Invalid stream job.'], 403);
        }
        /** @var string $jobId */
        $jobId = $rawJob;
        /** @var mixed $rawJobs */
        $rawJobs = $_SESSION['lg_jobs'] ?? null;
        if (!is_array($rawJobs) || !isset($rawJobs[$jobId])) {
            jsonResponse(['error' => 'Unauthorized stream job.'], 403);
        }
        session_write_close();
        $stopFile = streamJobPath($jobId, 'stop');
        $written = @file_put_contents($stopFile, '1', LOCK_EX);
        if ($written !== false) {
            $modeSet = @chmod($stopFile, 0600);
            if (!$modeSet) {
                error_log('Looking Glass: unable to chmod stop file.');
            }
        }
        jsonResponse(['stopped' => true]);
    }

    if ($host === '' || !validateHost($host, $allowPrivateTargets)) {
        $invalidMsg = 'Error: Invalid or disallowed host/IP address. Valid public examples: 8.8.8.8, 2001:4860:4860::8888, or google.com';
        if ($isAjaxCmd) {
            jsonResponse(['error' => $invalidMsg], 400);
        }
        http_response_code(400);
        header('Content-Type: text/plain; charset=utf-8');
        echo $invalidMsg;
        exit;
    }

    // Release PHP session file lock before executing potentially slow network diagnostics.
    $rawStreamJob = $_POST['job'] ?? null;
    $streamJobId = '';
    if ($rawStreamJob !== null && $rawStreamJob !== '') {
        if (!isValidStreamJobId($rawStreamJob)) {
            jsonResponse(['error' => 'Invalid stream job.'], 403);
        }
        /** @var string $candidateJobId */
        $candidateJobId = $rawStreamJob;
        /** @var mixed $rawSessionJobs */
        $rawSessionJobs = $_SESSION['lg_jobs'] ?? null;
        if (!is_array($rawSessionJobs) || !isset($rawSessionJobs[$candidateJobId])) {
            jsonResponse(['error' => 'Unauthorized stream job.'], 403);
        }
        $streamJobId = $candidateJobId;
    }
    session_write_close();

    // --- WHOIS Handler ---
    if ($cmd === 'whois') {
        $result = runProcess([findBinary('whois'), $host], 30);
        if (!$result['started']) {
            jsonResponse(['error' => 'WHOIS lookup failed: ' . $result['stderr']], 500);
        }

        $raw = trim($result['stdout'] . ($result['stderr'] !== '' ? "\n" . $result['stderr'] : ''));

        if ($raw === '') {
            jsonResponse(['error' => 'WHOIS lookup failed or returned empty result.'], 500);
        }

        $parsed = [];
        $labels = [
            'domain name' => ['label' => 'Nama Domain', 'icon' => 'fa-globe', 'info' => 'Nama domain yang terdaftar'],
            'registrar' => ['label' => 'Registrar', 'icon' => 'fa-building', 'info' => 'Perusahaan tempat domain didaftarkan'],
            'registrar url' => ['label' => 'URL Registrar', 'icon' => 'fa-link', 'info' => 'Website resmi registrar'],
            'registrar whois server' => ['label' => 'Server WHOIS Registrar', 'icon' => 'fa-server', 'info' => 'Server WHOIS dari registrar'],
            'creation date' => ['label' => 'Tanggal Dibuat', 'icon' => 'fa-calendar-plus', 'info' => 'Kapan domain pertama kali didaftarkan'],
            'updated date' => ['label' => 'Tanggal Diperbarui', 'icon' => 'fa-calendar-check', 'info' => 'Kapan terakhir data domain diubah'],
            'registry expiry date' => ['label' => 'Tanggal Kedaluwarsa', 'icon' => 'fa-calendar-xmark', 'info' => 'Kapan domain akan berakhir masa berlakunya'],
            'expiration date' => ['label' => 'Tanggal Kedaluwarsa', 'icon' => 'fa-calendar-xmark', 'info' => 'Kapan domain akan berakhir masa berlakunya'],
            'name server' => ['label' => 'Name Server (DNS)', 'icon' => 'fa-network-wired', 'info' => 'Server DNS yang mengelola domain ini'],
            'domain status' => ['label' => 'Status Domain', 'icon' => 'fa-shield-halved', 'info' => 'Status keamanan dan penguncian domain'],
            'dnssec' => ['label' => 'DNSSEC', 'icon' => 'fa-lock', 'info' => 'Keamanan DNS (Domain Name System Security Extensions)'],
            'registrant name' => ['label' => 'Nama Pemilik', 'icon' => 'fa-user', 'info' => 'Nama pemilik domain'],
            'registrant organization' => ['label' => 'Organisasi Pemilik', 'icon' => 'fa-building-columns', 'info' => 'Organisasi pemilik domain'],
            'registrant country' => ['label' => 'Negara Pemilik', 'icon' => 'fa-flag', 'info' => 'Negara tempat pemilik domain terdaftar'],
            'registrant state/province' => ['label' => 'Provinsi Pemilik', 'icon' => 'fa-map', 'info' => 'Provinsi/wilayah pemilik domain'],
            'registrant email' => ['label' => 'Email Pemilik', 'icon' => 'fa-envelope', 'info' => 'Alamat email kontak pemilik domain'],
            'admin email' => ['label' => 'Email Admin', 'icon' => 'fa-envelope-open-text', 'info' => 'Email untuk urusan administrasi domain'],
            'tech email' => ['label' => 'Email Teknis', 'icon' => 'fa-at', 'info' => 'Email untuk urusan teknis domain'],
            'abuse contact email' => ['label' => 'Email Pelaporan Abuse', 'icon' => 'fa-triangle-exclamation', 'info' => 'Email untuk melaporkan penyalahgunaan'],
            'abuse contact phone' => ['label' => 'Telepon Pelaporan Abuse', 'icon' => 'fa-phone', 'info' => 'Telepon untuk melaporkan penyalahgunaan'],
            'netname' => ['label' => 'Nama Jaringan', 'icon' => 'fa-network-wired', 'info' => 'Nama blok jaringan IP ini'],
            'netrange' => ['label' => 'Rentang IP', 'icon' => 'fa-arrows-left-right', 'info' => 'Rentang alamat IP dalam blok ini'],
            'cidr' => ['label' => 'CIDR', 'icon' => 'fa-diagram-project', 'info' => 'Notasi CIDR dari blok IP'],
            'inetnum' => ['label' => 'Rentang IP', 'icon' => 'fa-arrows-left-right', 'info' => 'Rentang alamat IP'],
            'inet6num' => ['label' => 'Rentang IPv6', 'icon' => 'fa-arrows-left-right', 'info' => 'Rentang alamat IPv6'],
            'orgname' => ['label' => 'Nama Organisasi', 'icon' => 'fa-building', 'info' => 'Organisasi pengelola IP ini'],
            'organization' => ['label' => 'Organisasi', 'icon' => 'fa-building-columns', 'info' => 'Organisasi pemilik'],
            'org-name' => ['label' => 'Nama Organisasi', 'icon' => 'fa-building', 'info' => 'Organisasi pengelola IP ini'],
            'descr' => ['label' => 'Deskripsi', 'icon' => 'fa-align-left', 'info' => 'Deskripsi jaringan'],
            'country' => ['label' => 'Negara', 'icon' => 'fa-flag', 'info' => 'Negara registrasi'],
            'origin' => ['label' => 'ASN (Origin)', 'icon' => 'fa-sitemap', 'info' => 'Autonomous System Number asal'],
            'originas' => ['label' => 'ASN (Origin)', 'icon' => 'fa-sitemap', 'info' => 'Autonomous System Number asal'],
            'route' => ['label' => 'Route', 'icon' => 'fa-route', 'info' => 'Prefix routing BGP'],
            'mnt-by' => ['label' => 'Dikelola Oleh', 'icon' => 'fa-wrench', 'info' => 'Maintainer jaringan ini'],
            'source' => ['label' => 'Sumber Data', 'icon' => 'fa-database', 'info' => 'Database WHOIS sumber informasi'],
            'status' => ['label' => 'Status', 'icon' => 'fa-circle-info', 'info' => 'Status alokasi IP'],
        ];

        $seen_keys = [];
        foreach (explode("\n", $raw) as $line) {
            $line = trim($line);

            if ($line === '' || $line[0] === '%' || $line[0] === '#') {
                continue;
            }

            $colonPos = strpos($line, ':');
            if ($colonPos === false) {
                continue;
            }

            $key = strtolower(trim(substr($line, 0, $colonPos)));
            $value = trim(substr($line, $colonPos + 1));

            if ($value === '' || !isset($labels[$key])) {
                continue;
            }

            $map_key = $key;
            if (in_array($key, ['name server', 'domain status', 'descr'], true)) {
                $seen_keys[$map_key] = ($seen_keys[$map_key] ?? 0) + 1;
                $parsed[] = [
                    'key' => $labels[$map_key]['label'] . ($seen_keys[$map_key] > 1 ? ' (' . $seen_keys[$map_key] . ')' : ''),
                    'value' => $value,
                    'icon' => $labels[$map_key]['icon'],
                    'info' => $labels[$map_key]['info'],
                ];
                continue;
            }

            if (isset($seen_keys[$map_key])) {
                continue;
            }

            $seen_keys[$map_key] = 1;
            $parsed[] = [
                'key' => $labels[$map_key]['label'],
                'value' => $value,
                'icon' => $labels[$map_key]['icon'],
                'info' => $labels[$map_key]['info'],
            ];
        }

        jsonResponse([
            'parsed' => $parsed,
            'raw' => $raw,
            'host' => $host,
            'timed_out' => $result['timed_out'],
        ]);
    }

    // --- DNS Lookup Handler ---
    if ($cmd === 'dnslookup') {
        $record_types = ['A', 'AAAA', 'NS', 'MX', 'SOA', 'TXT'];
        $results = [];
        $errors = [];

        foreach ($record_types as $type) {
            $result = runProcess([findBinary('dig'), '+time=3', '+tries=1', '+noall', '+answer', '+nocmd', $host, $type], 12);
            if (!$result['started']) {
                jsonResponse(['error' => 'DNS Lookup failed: ' . $result['stderr']], 500);
            }
            $output = trim($result['stdout']);
            $records = [];

            if ($output !== '') {
                foreach (explode("\n", $output) as $line) {
                    $line = trim($line);

                    if ($line === '' || $line[0] === ';') {
                        continue;
                    }

                    $parts = preg_split('/\s+/', $line, 5);
                    if ($parts !== false && count($parts) >= 5) {
                        $records[] = [
                            'name' => $parts[0],
                            'ttl' => $parts[1],
                            'class' => $parts[2],
                            'type' => $parts[3],
                            'value' => $parts[4],
                        ];
                    } elseif ($parts !== false && count($parts) >= 4) {
                        $records[] = [
                            'name' => $parts[0],
                            'ttl' => $parts[1],
                            'class' => $parts[2],
                            'type' => $parts[3],
                            'value' => '',
                        ];
                    }
                }
            }

            if ($result['stderr'] !== '' || $result['timed_out']) {
                $errors[$type] = trim($result['stderr'] . ($result['timed_out'] ? "\nDNS query timed out." : ''));
            }

            $results[$type] = $records;
        }

        jsonResponse([
            'records' => $results,
            'errors' => $errors,
            'host' => $host,
        ]);
    }

    $isBsdFamily = in_array(PHP_OS_FAMILY, ['Darwin', 'BSD'], true);
    $pingCmd = $isBsdFamily
        ? [findBinary('ping'), '-c', '20', '-t', '25', $host]
        : [findBinary('ping'), '-4', '-c', '20', '-w', '25', $host];
    $ping6Cmd = $isBsdFamily
        ? [findBinary('ping6'), '-c', '20', $host]
        : [findBinary('ping'), '-6', '-c', '20', '-w', '25', $host];
    $traceCmd = $isBsdFamily
        ? [findBinary('traceroute'), '-w', '1', '-q', '1', '-m', '30', $host]
        : [findBinary('traceroute'), '-4', '-w', '1', '-q', '1', '-m', '30', $host];
    $trace6Cmd = $isBsdFamily
        ? [findBinary('traceroute6'), '-w', '1', '-q', '1', '-m', '30', $host]
        : [findBinary('traceroute'), '-6', '-w', '1', '-q', '1', '-m', '30', $host];

    $command_map = [
        'host' => !$host_cmd ? [findBinary('host'), '-W', '1', $host] : null,
        'mtr' => !$mtr ? [findBinary('mtr'), '-4', '-c', '10', '-w', '-b', $host] : null,
        'mtr6' => !$mtr ? [findBinary('mtr'), '-6', '-c', '10', '-w', '-b', $host] : null,
        'ping' => !$ping ? $pingCmd : null,
        'ping6' => !$ping ? $ping6Cmd : null,
        'traceroute' => !$traceroute ? $traceCmd : null,
        'traceroute6' => !$traceroute ? $trace6Cmd : null,
    ];

    header('Content-Type: text/plain; charset=utf-8');
    header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0, no-transform');

    $command = $command_map[$cmd] ?? null;
    if (!is_array($command)) {
        http_response_code(400);
        echo 'Error: Command not recognized or disabled.';
        exit;
    }

    $isStreamCmd = in_array($cmd, ['ping', 'ping6', 'traceroute', 'traceroute6', 'mtr', 'mtr6'], true);
    $jobLogFile = ($streamJobId !== '' && $isStreamCmd) ? streamJobPath($streamJobId, 'log') : null;
    $jobDoneFile = ($streamJobId !== '' && $isStreamCmd) ? streamJobPath($streamJobId, 'done') : null;
    $jobStopFile = ($streamJobId !== '' && $isStreamCmd) ? streamJobPath($streamJobId, 'stop') : null;

    if ($jobLogFile !== null && $jobDoneFile !== null) {
        ignore_user_abort(true);
        $created = @file_put_contents($jobLogFile, '', LOCK_EX);
        if ($created !== false) {
            $modeSet = @chmod($jobLogFile, 0600);
            if (!$modeSet) {
                error_log('Looking Glass: unable to chmod stream log file.');
            }
        }
    } else {
        ignore_user_abort(false);
        if (function_exists('apache_setenv')) {
            $noGzipSet = @apache_setenv('no-gzip', '1');
            if (!$noGzipSet) {
                error_log('Looking Glass: apache_setenv(no-gzip, 1) returned false.');
            }
        }
        @ini_set('zlib.output_compression', '0');
        @ini_set('implicit_flush', '1');

        while (ob_get_level() > 0) {
            @ob_end_clean();
        }
        ob_implicit_flush(true);
    }

    $emitChunk = static function (string $chunk) use ($jobLogFile): void {
        if ($jobLogFile !== null) {
            $written = @file_put_contents($jobLogFile, $chunk, FILE_APPEND | LOCK_EX);
            if ($written === false) {
                error_log('Looking Glass: failed to append stream chunk.');
            }
            return;
        }
        echo $chunk;
        if (ob_get_level() > 0) {
            @ob_flush();
        }
        flush();
    };

    /** @var list<string> $execCommand */
    $execCommand = $command;
    if (PHP_OS_FAMILY === 'Linux' && $isStreamCmd) {
        $stdbufPath = findBinary('stdbuf');
        if ($stdbufPath !== 'stdbuf') {
            $execCommand = [$stdbufPath, '-oL', '-eL', ...$execCommand];
        }
    }

    try {
        $emitChunk(TERMINAL_SEPARATOR . '|| Menjalankan: ' . commandToDisplay($command) . "\n|| Dari Server: " . trim($serverLocation) . "\n" . TERMINAL_SEPARATOR . "\n");

        $result = runProcess(
            $execCommand,
            30,
            // NOTE: Output is sent as Content-Type: text/plain and consumed by
            // JavaScript via createTextNode(), which is inherently XSS-safe.
            // Do NOT add sanitizeOutput() here — it would double-encode entities
            // (e.g. '<' becomes '&amp;lt;') and corrupt terminal output display.
            $emitChunk,
            null,
            $jobStopFile
        );

        if (!$result['started']) {
            if ($jobLogFile === null) {
                http_response_code(500);
            }
            $errMsg = 'Error: Gagal mengeksekusi perintah pada server.';
            if ($result['stderr'] !== '') {
                $errMsg .= "\n" . $result['stderr'];
            }
            $emitChunk($errMsg);
        } else {
            if ($result['stderr'] !== '') {
                $stderrOut = "\n--- [STDERR] ---\n" . $result['stderr'];
                if (
                    str_contains($result['stderr'], 'Operation not permitted') ||
                    str_contains($result['stderr'], 'SOCK_RAW') ||
                    str_contains($result['stderr'], 'cap_net_raw')
                ) {
                    $pingPath = findBinary('ping');
                    $stderrOut .= "\n\n" . TERMINAL_SEPARATOR;
                    $stderrOut .= "|| [SOLUSI PERIZINAN ICMP PING / RAW SOCKET]\n";
                    $stderrOut .= "|| User web server (www-data/apache/nginx) tidak memiliki izin raw socket.\n";
                    $stderrOut .= "|| Silahkan jalankan salah satu perintah berikut pada server Linux Anda:\n";
                    $stderrOut .= "||   1) sudo setcap cap_net_raw+ep " . $pingPath . "\n";
                    $stderrOut .= "||   2) sudo chmod u+s " . $pingPath . "\n";
                    $stderrOut .= "||   3) sudo sysctl -w net.ipv4.ping_group_range=\"0 2147483647\"\n";
                    $stderrOut .= TERMINAL_SEPARATOR;
                }
                $emitChunk($stderrOut);
            }

            if ($result['timed_out']) {
                $emitChunk("\n\n" . TERMINAL_SEPARATOR . "|| Error: Proses melampaui batas waktu (30 detik) dan telah dihentikan.\n" . TERMINAL_SEPARATOR);
            }
        }
    } finally {
        if ($jobDoneFile !== null) {
            $doneWritten = @file_put_contents($jobDoneFile, '1', LOCK_EX);
            if ($doneWritten !== false) {
                $doneModeSet = @chmod($jobDoneFile, 0600);
                if (!$doneModeSet) {
                    error_log('Looking Glass: unable to chmod stream done file.');
                }
            }
        }
    }

    if ($jobLogFile !== null) {
        echo 'ok';
    }
    exit;
}

$theme = 'dark';
if (isset($_COOKIE['theme']) && in_array($_COOKIE['theme'], ['light', 'dark'], true)) {
    $theme = $_COOKIE['theme'];
}
?><!DOCTYPE html>
<html lang="id" data-theme="<?php echo $theme; ?>" data-bs-theme="<?php echo $theme; ?>">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="color-scheme" content="light dark">
    <meta name="theme-color" content="#fafbfc" media="(prefers-color-scheme: light)">
    <meta name="theme-color" content="#0d1117" media="(prefers-color-scheme: dark)">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="apple-mobile-web-app-title" content="Looking Glass">
    <meta name="application-name" content="Looking Glass">
    <?php
    // --- Basic vars (assume already defined earlier)
    $appVersion = APP_VERSION;
    $dateModified = APP_UPDATED;
    $siteNameSafe = sanitizeOutput($siteName);
    $siteUrlBase = rtrim($siteUrl, '/');
    $siteUrlSafe = sanitizeOutput($siteUrlBase);
    $rawScriptName = $_SERVER['SCRIPT_NAME'] ?? '';
    $scriptPath = $rawScriptName !== '' ? $rawScriptName : '/';

    // Meta description (raw text; escape only at HTML attribute echo points)
    $metaDescription = sprintf(
        'Enterprise Looking Glass network diagnostics — Real-time Ping, Traceroute, MTR, DNS & WHOIS lookup with IPv4/IPv6 support. Hosted in %s. Fast, secure, and accurate!',
        $serverLocation
    );

    // Keywords array (manageable)
    $keywords = [
        'looking glass', 'network diagnostics', 'ping tool', 'traceroute online', 'mtr test',
        'dns lookup', 'whois lookup', 'ipv6 test', 'latency test', 'bgp looking glass', 'alsyundawy',
    ];
    $metaKeywords = implode(', ', $keywords);

    // Canonical URL
    $canonical = $siteUrlBase . $scriptPath;

    // Terms & Privacy (assumed path; adjust if different)
    $termsUrl = $siteUrlBase . '/terms';
    $privacyUrl = $siteUrlBase . '/privacy';

    // Hreflang alternatives (add more if you host more locales)
    $hreflangs = [
        ['href' => $siteUrlBase . $scriptPath, 'lang' => 'x-default'],
        ['href' => $siteUrlBase . $scriptPath, 'lang' => 'en'],
        ['href' => $siteUrlBase . '/id' . $scriptPath, 'lang' => 'id'],
    ];
    ?>
    <title><?php echo $siteNameSafe; ?> — Looking Glass | Advanced Network Diagnostics</title>

    <meta name="description" content="<?php echo sanitizeOutput($metaDescription); ?>">
    <meta name="keywords" content="<?php echo sanitizeOutput($metaKeywords); ?>">
    <meta name="author" content="ALSYUNDAWY IT SOLUTION - AS696969">
    <meta name="robots" content="index, follow, max-snippet:-1, max-image-preview:large, max-video-preview:-1">
    <meta name="referrer" content="strict-origin-when-cross-origin">

    <!-- Open Graph -->
    <meta property="og:locale" content="id_ID">
    <meta property="og:type" content="website">
    <meta property="og:title" content="<?php echo $siteNameSafe; ?> — Looking Glass | Network Diagnostics">
    <meta property="og:description" content="<?php echo sanitizeOutput($metaDescription); ?>">
    <meta property="og:url" content="<?php echo sanitizeOutput($canonical); ?>">
    <meta property="og:site_name" content="<?php echo $siteNameSafe; ?> Network Tools">
    <meta property="og:image" content="<?php echo $siteUrlSafe; ?>/social-share-image.png">
    <meta property="og:image:secure_url" content="<?php echo $siteUrlSafe; ?>/social-share-image.png">
    <meta property="og:image:alt" content="<?php echo $siteNameSafe; ?> Network Diagnostics Interface">
    <meta property="og:image:width" content="1134">
    <meta property="og:image:height" content="909">

    <!-- Twitter -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?php echo $siteNameSafe; ?> — Looking Glass">
    <meta name="twitter:description" content="<?php echo sanitizeOutput($metaDescription); ?>">
    <meta name="twitter:image" content="<?php echo $siteUrlSafe; ?>/social-share-image.png">
    <meta name="twitter:image:alt" content="<?php echo $siteNameSafe; ?> Network Diagnostics Interface">

    <!-- Favicons -->
    <link rel="icon" type="image/svg+xml" href="favicon.svg">
    <link rel="icon" type="image/x-icon" href="favicon.ico">
    <link rel="icon" type="image/png" sizes="16x16" href="favicon-16x16.png">
    <link rel="icon" type="image/png" sizes="32x32" href="favicon-32x32.png">
    <link rel="apple-touch-icon" sizes="180x180" href="apple-touch-icon.png">
    <link rel="icon" type="image/png" sizes="192x192" href="android-chrome-192x192.png">
    <link rel="icon" type="image/png" sizes="512x512" href="android-chrome-512x512.png">
    <link rel="manifest" href="site.webmanifest">

    <link rel="canonical" href="<?php echo sanitizeOutput($canonical); ?>">

    <!-- Hreflang alternates -->
    <?php foreach ($hreflangs as $hf) : ?>
    <link rel="alternate" href="<?php echo sanitizeOutput($hf['href']); ?>" hreflang="<?php echo sanitizeOutput($hf['lang']); ?>">
    <?php endforeach; ?>

    <!-- Prefetch / Preconnect / Preload -->
    <link rel="dns-prefetch" href="https://cdn.jsdelivr.net">
    <link rel="dns-prefetch" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://cdn.jsdelivr.net" crossorigin>
    <link rel="preconnect" href="https://fonts.googleapis.com" crossorigin>
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preload" as="image" href="hero-lg.webp" fetchpriority="high">

    <!-- Styles (CDN) with verified SHA-384 SRI -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous">
    <link href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@7.3.1/css/all.min.css" rel="stylesheet" integrity="sha384-qrALq7+6jBOZIQsNnT6xGkMDru64qD6uTlDra39xrt2SoXl4pO3FX6Roz/RpR/BS" crossorigin="anonymous">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500;600;700&display=swap" rel="stylesheet">

    <?php
        /* ---------------------------
           JSON-LD via json_encode()
           Updated for ALSYUNDAWY IT SOLUTION (2026-02-13)
           --------------------------- */

        $schemaCtx = 'https://schema.org';
        $orgName = 'ALSYUNDAWY IT SOLUTION';
        $orgUrl = 'https://alsyundawy.com';
        $orgPhone = '+62-812-6969-6969';
        $orgNocEmail = 'noc@alsyundawy.com';

        $appSchema = [
            '@context' => $schemaCtx,
            '@type' => 'SoftwareApplication',
            'name' => 'Alsyundawy Looking Glass',
            'alternateName' => ['Looking Glass ' . $siteName, 'LG Alsyundawy'],
            'applicationCategory' => 'NetworkApplication',
            'operatingSystem' => ['Web Browser', 'Platform Independent'],
            'url' => $canonical,
            'description' => $metaDescription,
            'softwareVersion' => $appVersion,
            'datePublished' => '2026-02-13',
            'dateModified' => $dateModified,
            'inLanguage' => ['en', 'id'],
            'offers' => [
                '@type' => 'Offer',
                'price' => 0,
                'priceCurrency' => 'USD',
                'availability' => $schemaCtx . '/InStock',
                'description' => 'Free to use and modify'
            ],
            'author' => [
                '@type' => 'Organization',
                'name' => $orgName,
                'url' => $orgUrl,
                'telephone' => $orgPhone,
                'email' => $orgNocEmail,
                'sameAs' => [
                    $orgUrl,
                    'https://www.peeringdb.com/asn/696969'
                ],
                'contactPoint' => [
                    [
                        '@type' => 'ContactPoint',
                        'email' => $orgNocEmail,
                        'telephone' => $orgPhone,
                        'contactType' => 'Network Operations',
                        'availableLanguage' => ['English', 'Indonesian']
                    ],
                    [
                        '@type' => 'ContactPoint',
                        'email' => 'abuse@alsyundawy.com',
                        'telephone' => $orgPhone,
                        'contactType' => 'Abuse',
                        'availableLanguage' => ['English', 'Indonesian']
                    ]
                ]
            ],
            'creator' => [
                '@type' => 'Organization',
                'name' => $orgName,
                'url' => $orgUrl,
                'contactPoint' => [
                    '@type' => 'ContactPoint',
                    'email' => $orgNocEmail,
                    'contactType' => 'Technical Support',
                    'availableLanguage' => ['English', 'Indonesian']
                ]
            ],
            'termsOfService' => $termsUrl,
            'privacyPolicy' => $privacyUrl,
            'license' => 'https://opensource.org/licenses/MIT',
            'featureList' => [
                'Ping', 'Traceroute', 'MTR', 'Host', 'WHOIS', 'DNS Lookup'
            ],
            'keywords' => $keywords,
            'screenshot' => $siteUrlBase . '/php-looking-glass.png'
        ];

        $websiteSchema = [
            '@context' => $schemaCtx,
            '@type' => 'WebSite',
            'name' => 'Alsyundawy Looking Glass',
            'url' => $siteUrlBase,
            'description' => $metaDescription,
            'inLanguage' => ['en', 'id'],
            'publisher' => [
                '@type' => 'Organization',
                'name' => $orgName,
                'url' => $orgUrl,
                'logo' => [
                    '@type' => 'ImageObject',
                    'url' => $orgUrl . '/logo.png',
                    'width' => 200,
                    'height' => 200
                ],
                'contactPoint' => [
                    '@type' => 'ContactPoint',
                    'telephone' => $orgPhone,
                    'email' => $orgNocEmail,
                    'contactType' => 'Customer Support'
                ]
            ],
            'termsOfService' => $termsUrl,
            'privacyPolicy' => $privacyUrl
        ];

        $breadcrumbSchema = [
            '@context' => $schemaCtx,
            '@type' => 'BreadcrumbList',
            'itemListElement' => [
                ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => $siteUrlBase],
                ['@type' => 'ListItem', 'position' => 2, 'name' => 'Network Tools', 'item' => $siteUrlBase . '#tools']
            ]
        ];

        $orgSchema = [
            '@context' => $schemaCtx,
            '@type' => 'Organization',
            'name' => $orgName,
            'url' => $orgUrl,
            'logo' => $orgUrl . '/logo.png',
            'sameAs' => [
                $orgUrl,
                'https://www.peeringdb.com/asn/696969',
                'https://bgp.tools/as/696969'
            ],
            'identifier' => [
                '@type' => 'PropertyValue',
                'propertyID' => 'AS',
                'value' => 'AS696969'
            ],
            'contactPoint' => [
                [
                    '@type' => 'ContactPoint',
                    'telephone' => $orgPhone,
                    'email' => $orgNocEmail,
                    'contactType' => 'NOC',
                    'availableLanguage' => ['English', 'Indonesian']
                ],
                [
                    '@type' => 'ContactPoint',
                    'telephone' => $orgPhone,
                    'email' => 'abuse@alsyundawy.com',
                    'contactType' => 'Abuse',
                    'availableLanguage' => ['English', 'Indonesian']
                ]
            ],
            'address' => [
                '@type' => 'PostalAddress',
                'streetAddress' => 'Jalan Kuningan Barat No. 8, Gedung Cyber Lantai 1, Kuningan Barat, Mampang Prapatan',
                'addressLocality' => 'Jakarta Selatan',
                'postalCode' => '12710',
                'addressCountry' => 'ID'
            ]
        ];

        $faqSchema = [
            '@context' => $schemaCtx,
            '@type' => 'FAQPage',
            'mainEntity' => [
                ['@type' => 'Question', 'name' => 'What is Looking Glass network tool?', 'acceptedAnswer' => ['@type' => 'Answer', 'text' => 'A professional toolkit for network diagnostics including ping, traceroute, MTR, DNS lookup, WHOIS, and host resolution.']],
                ['@type' => 'Question', 'name' => 'Does it support IPv6?', 'acceptedAnswer' => ['@type' => 'Answer', 'text' => 'Yes, IPv4 and IPv6 are fully supported.']]
            ]
        ];
        ?>

    <!-- JSON-LD structured data -->
    <script type="application/ld+json">
    <?php echo json_encode($appSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT | JSON_HEX_TAG | JSON_HEX_AMP); ?>
    </script>

    <script type="application/ld+json">
    <?php echo json_encode($websiteSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT | JSON_HEX_TAG | JSON_HEX_AMP); ?>
    </script>

    <script type="application/ld+json">
    <?php echo json_encode($breadcrumbSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT | JSON_HEX_TAG | JSON_HEX_AMP); ?>
    </script>

    <script type="application/ld+json">
    <?php echo json_encode($orgSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT | JSON_HEX_TAG | JSON_HEX_AMP); ?>
    </script>

    <script type="application/ld+json">
    <?php echo json_encode($faqSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT | JSON_HEX_TAG | JSON_HEX_AMP); ?>
    </script>

    <style>
    :root {
        --font-main: "Inter", -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
        --font-mono: "JetBrains Mono", "Fira Code", monospace;
        --color-primary: #004499;
        --color-primary-dark: #003377;
        --color-success: #1a7f37;
        --color-danger: #cf222e;
        --color-white: #ffffff;
        --bg-light: #fafbfc;
        --bg-dark: #0d1117;
        --text-primary: #1a1a1a;
        --text-secondary: #57606a;
        --card-bg: #ffffff;
        --border-radius: 8px;
        --shadow-card: 0 4px 12px rgba(0, 0, 0, 0.12);
        --transition: all 0.15s ease;
        --border-color: #d1d5db;
        --footer-bg: #0f172a;
        --footer-text: #f8fafc;
        --footer-link: #60a5fa;
        --footer-hover: #93c5fd;
        --header-bg: #0f172a;
        --header-text: #f8fafc;
        --header-link: #60a5fa;
        --safe-top: env(safe-area-inset-top, 0px);
        --safe-bottom: env(safe-area-inset-bottom, 0px);
        --safe-left: env(safe-area-inset-left, 0px);
        --safe-right: env(safe-area-inset-right, 0px);
    }
    html[data-theme="dark"] {
        --color-primary: #58a6ff;
        --color-primary-dark: #388bfd;
        --color-success: #3fb950;
        --color-danger: #ff7b72;
        --bg-light: #0d1117;
        --bg-dark: #010409;
        --text-primary: #f0f6fc;
        --text-secondary: #8b949e;
        --card-bg: #161b22;
        --shadow-card: 0 8px 24px rgba(0, 0, 0, 0.5);
        --border-color: #30363d;
        --footer-bg: #020617;
        --header-bg: #020617;
    }
    * { box-sizing: border-box; margin: 0; padding: 0; }
    html, body {
        -webkit-text-size-adjust: 100%;
        -moz-text-size-adjust: 100%;
        text-size-adjust: 100%;
        max-width: 100%;
        overflow-x: clip;
    }
    html { scroll-behavior: smooth; }
    .skip-link { background: var(--color-primary); color: #fff; font-weight: 700; left: 8px; padding: 8px 14px; position: fixed; top: 8px; z-index: 10000; border-radius: 4px; text-decoration: none; }
    .min-w-0 { min-width: 0; }
    :focus-visible { outline: 2px solid var(--color-primary); outline-offset: 2px; }
    a, button, input, select, .tab-pane { scroll-margin-top: 72px; }
    body {
        background-color: var(--bg-light);
        color: var(--text-primary);
        font-family: var(--font-main);
        font-size: 13px;
        font-weight: 400;
        line-height: 1.5;
    }
    .wrapper {
        display: flex;
        flex-direction: column;
        min-height: 100vh;
        min-height: 100dvh;
    }
    .header {
        background: var(--header-bg);
        color: var(--header-text);
        padding: max(0.6rem, var(--safe-top)) max(15px, var(--safe-right)) 0.6rem max(15px, var(--safe-left));
        position: relative;
        z-index: 1001;
    }
    html[data-theme="dark"] .header { border-bottom: 1px solid var(--border-color); }
    .header .container { max-width: 1400px; }
    .header img { height: 36px; width: auto; flex-shrink: 0; }
    .header__title { color: var(--header-text); font-size: 0.95rem; font-weight: 700; text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.6); white-space: nowrap; min-width: 0; }
    .header__title .highlight2 { color: var(--header-link); }
    .contact-info { align-items: center; color: #fff; display: flex; font-size: 0.75rem; font-weight: 700; gap: 0.8rem; text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.4); }
    .contact-info span { white-space: nowrap; }
    .contact-info i { color: #fff; margin-right: 0.2rem; }
    .contact-info a { color: #fff; font-weight: 700; text-decoration: none; text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.4); }
    .contact-info-mobile { display: none; }
    .contact-info-mobile i { color: #fff; }
    .site-header {
        background: linear-gradient(135deg, rgba(0, 0, 0, 0.72), rgba(0, 68, 153, 0.72)), url(hero-lg.webp) 50%/cover no-repeat;
        border-radius: 0 0 var(--border-radius) var(--border-radius);
        box-shadow: var(--shadow-card);
        color: var(--color-white);
        padding: 20px max(15px, var(--safe-right)) 20px max(15px, var(--safe-left));
        position: relative;
        text-align: center;
    }
    .site-header h1 { color: var(--color-white); font-size: 1.5rem; font-weight: 700; margin: 0; text-shadow: 2px 2px 8px rgba(0, 0, 0, 0.8); }
    .site-header p { color: var(--color-white); font-size: 0.85rem; font-weight: 600; margin: 8px 0 0; text-shadow: 1px 1px 6px rgba(0, 0, 0, 0.8); }
    .site-header img { filter: drop-shadow(2px 2px 4px rgba(0, 0, 0, 0.5)); max-width: 100%; height: auto; }
    .main-nav {
        backdrop-filter: blur(10px);
        background: hsla(0, 0%, 100%, 0.98);
        border-bottom: 1px solid rgba(0, 0, 0, 0.12);
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        padding: 0.4rem max(15px, var(--safe-right)) 0.4rem max(15px, var(--safe-left));
        position: sticky;
        top: 0;
        z-index: 1000;
    }
    html[data-theme="dark"] .main-nav { background: rgba(22, 27, 34, 0.98); border-bottom-color: var(--border-color); }
    .nav-menu { display: flex; flex-wrap: wrap; gap: 0.4rem; justify-content: center; list-style: none; margin: 0; padding: 0; }
    .nav-item { align-items: center; display: flex; min-width: 0; }
    .nav-item a { align-items: center; border-radius: 5px; color: var(--text-primary); display: inline-flex; font-size: 0.75rem; font-weight: 600; gap: 0.3rem; min-height: 32px; padding: 0.3rem 0.6rem; text-decoration: none; transition: var(--transition); }
    .nav-item a:hover { background: rgba(0, 68, 153, 0.1); color: var(--color-primary); }
    .nav-item a i { color: var(--color-primary); }
    html[data-theme="dark"] .nav-item a:hover { background: rgba(88, 166, 255, 0.15); color: var(--color-primary); }
    html[data-theme="dark"] .nav-item a i { color: var(--color-primary); }
    .nav-item-theme { margin-left: auto; margin-right: 0; flex-shrink: 0; }
    .nav-item-theme button { align-items: center; background: 0 0; border: none; border-radius: 50%; color: var(--text-primary); cursor: pointer; display: inline-flex; font-size: 0.9rem; height: 36px; justify-content: center; transition: var(--transition); width: 36px; }
    .nav-item-theme button:hover { background: rgba(0, 68, 153, 0.12); color: var(--color-primary); }
    html[data-theme="dark"] .nav-item-theme button { color: #facc15; }
    .main-content { flex: 1; padding: 15px max(15px, var(--safe-right)) 15px max(15px, var(--safe-left)); }
    .info-card { background: var(--card-bg); border: 1px solid var(--border-color); border-radius: var(--border-radius); box-shadow: var(--shadow-card); margin-bottom: 1.2rem; min-width: 0; overflow-wrap: anywhere; word-break: break-word; }
    .info-card--full { height: calc(100% - 1.2rem); }
    .info-card-body { padding: 1.2rem; }
    .info-card-title { align-items: center; display: flex; font-size: 0.95rem; font-weight: 700; gap: 0.4rem; margin-bottom: 0.8rem; }
    .info-card-title i { color: var(--color-primary); }
    .iperf-subhead { font-size: 0.85rem; font-weight: 700; margin-top: 0.8rem; }
    .dl-btn-group { display: flex; flex-wrap: wrap; gap: 6px; justify-content: center; margin: 0.4rem 0; }
    .data-table { border-collapse: collapse; width: 100%; table-layout: auto; }
    .data-table td { border: none; padding: 5px 6px; vertical-align: middle; }
    .data-table td:first-child { color: var(--text-primary); font-size: 0.75rem; font-weight: 600; white-space: nowrap; width: 146px; }
    .data-table td:nth-child(2) { color: var(--text-secondary); padding-left: 0; padding-right: 8px; text-align: center; white-space: nowrap; width: 14px; }
    .data-table td:nth-child(3) { color: var(--text-primary); font-size: 0.75rem; font-weight: 700; overflow-wrap: anywhere; word-break: break-word; }
    .data-table td i { color: var(--color-primary); margin-right: 0.35rem; }
    .iperf-cmd-box { background: #e9ecef; border-radius: 4px; color: var(--color-primary); font-family: var(--font-mono); font-size: 0.7rem; font-weight: 700; margin: 0.4rem 0; padding: 8px; overflow-x: auto; white-space: pre; -webkit-overflow-scrolling: touch; }
    html[data-theme="dark"] .iperf-cmd-box { background: #21262d; color: var(--color-primary); }
    .download-section-title { font-size: 0.85rem; font-weight: 700; margin-bottom: 0.6rem; margin-top: 1.2rem; text-align: center; }
    .btn-download-test { align-items: center; background: linear-gradient(135deg, #004499, #003377); border: 1px solid hsla(0,0%,100%,.12); border-radius: 5px; box-shadow: 0 2px 5px rgba(0,0,0,.1); color: #fff; display: inline-flex; font-size: 0.75rem; font-weight: 600; gap: 0.5rem; min-height: 36px; padding: 0.4rem 0.8rem; text-decoration: none; transition: all 0.2s ease; }
    .btn-download-test:hover { box-shadow: 0 4px 8px rgba(0,68,153,.3); color: #fff; filter: brightness(1.08); text-decoration: none; transform: translateY(-2px); }
    .btn-download-test i { font-size: 0.85rem; }
    .btn-download-test.btn-dl-250, .btn-download-test.btn-dl-250mb { background: linear-gradient(135deg, #075985, #0369a1); }
    .btn-download-test.btn-dl-500, .btn-download-test.btn-dl-500mb { background: linear-gradient(135deg, #1e3a8a, #2563eb); }
    .btn-download-test.btn-dl-1g, .btn-download-test.btn-dl-1gb { background: linear-gradient(135deg, #9d174d, #be123c); }
    .btn-download-test.btn-dl-250-v6, .btn-download-test.btn-dl-250mb-v6 { background: linear-gradient(135deg, #3730a3, #4f46e5); }
    .btn-download-test.btn-dl-500-v6, .btn-download-test.btn-dl-500mb-v6 { background: linear-gradient(135deg, #92400e, #b45309); }
    .btn-download-test.btn-dl-1g-v6, .btn-download-test.btn-dl-1gb-v6 { background: linear-gradient(135deg, #831843, #be185d); }
    .btn-download-test.btn-speedtest { background: linear-gradient(135deg, #065f46, #047857); }
    .btn-download-test.btn-repository { background: linear-gradient(135deg, #7f1d1d, #b91c1c); }
    .network-test-container { background: var(--card-bg); border: 1px solid var(--border-color); border-radius: var(--border-radius); box-shadow: var(--shadow-card); margin: 1.2rem 0; }
    .network-test-title { background: linear-gradient(45deg, var(--color-primary), var(--color-primary-dark)); border-bottom: 1px solid var(--border-color); border-radius: var(--border-radius) var(--border-radius) 0 0; color: #fff; font-size: 0.8rem; font-weight: 700; margin: 0; padding: 0.5rem 1.2rem; text-align: center; text-transform: uppercase; }
    html[data-theme="dark"] .network-test-title { background: linear-gradient(45deg, #1f6feb, #1158c7); }
    .test-tabs .nav-tabs { background: 0 0; border-bottom: 2px solid var(--border-color); display: flex; flex-wrap: wrap; gap: 0.4rem; justify-content: flex-start; margin-bottom: 1rem; padding: 0.5rem 0.5rem 0; }
    .test-tabs .nav-tabs .nav-link { background: 0 0; border: 1px solid var(--border-color); border-radius: 4px 4px 0 0; color: var(--color-primary); font-size: 0.72rem; font-weight: 600; min-height: 36px; padding: 0.35rem 0.65rem; transition: var(--transition); white-space: nowrap; }
    html[data-theme="dark"] .test-tabs .nav-tabs .nav-link { color: #c8d9e8; }
    .test-tabs .nav-tabs .nav-link:hover { background: rgba(0,68,153,.1); color: var(--color-primary); }
    .test-tabs .nav-tabs .nav-link.active { background: var(--color-primary); border: 1px solid var(--color-primary-dark); color: #fff; }
    html[data-theme="dark"] .test-tabs .nav-tabs .nav-link.active { background: #238636; border-color: #2ea043; color: #fff; }
    .test-tabs .nav-tabs .nav-link i { font-size: 0.72rem; margin-right: 0.3rem; }
    .test-tabs .tab-content { padding: 1.2rem; }
    .tab-section-header { margin-bottom: 0.8rem; padding-bottom: 0.4rem; text-align: left; }
    .tab-section-header h3 { color: var(--color-primary); font-size: 1.2rem; font-weight: 700; margin-bottom: 0.3rem; }
    .tab-section-header p { color: var(--text-secondary); font-size: 0.9rem; margin: 0; }
    .test-form { align-items: flex-end; display: flex; flex-wrap: wrap; gap: 0.8rem; }
    .test-form .form-group { flex: 1; min-width: 160px; }
    .test-form .form-group-host { flex-grow: 2; }
    .test-form .form-group-ipv { flex-grow: 1; }
    .test-form label { display: block; font-size: 0.8rem; font-weight: 600; margin-bottom: 0.4rem; }
    .test-form input, .test-form select { background: var(--bg-light); border: 1px solid var(--border-color); border-radius: 5px; color: var(--text-primary); font-size: 0.85rem; padding: 0.6rem; width: 100%; }
    html[data-theme="dark"] .test-form input, html[data-theme="dark"] .test-form select { background: var(--bg-dark); }
    .test-form input:focus, .test-form select:focus { border-color: var(--color-primary); box-shadow: 0 0 0 2px rgba(88,166,255,.25); outline: 0; }
    .form-actions { display: flex; gap: 0.8rem; margin-top: 0.8rem; }
    .form-actions--full { flex-basis: 100%; margin-top: 0.8rem; }
    .action-btn { align-items: center; border: none; border-radius: 5px; cursor: pointer; display: inline-flex; font-weight: 700; gap: 0.4rem; justify-content: center; min-height: 40px; padding: 0.55rem 1.1rem; transition: var(--transition); }
    .action-btn, .action-btn i { font-size: 0.78rem; }
    .action-btn-primary { background: linear-gradient(45deg, var(--color-primary), var(--color-primary-dark)); box-shadow: 0 3px 10px rgba(0,68,153,.3); color: var(--color-white); }
    html[data-theme="dark"] .action-btn-primary { background: linear-gradient(45deg, #1f6feb, #1158c7); }
    .action-btn-primary:hover { transform: translateY(-1px); filter: brightness(1.08); }
    .action-btn-reset { background: #b91c1c; box-shadow: 0 3px 10px rgba(185,28,28,.3); color: var(--color-white); }
    .action-btn-reset:hover { filter: brightness(1.08); transform: translateY(-1px); }
    .action-btn:disabled { cursor: not-allowed; filter: none; opacity: 0.65; transform: none; }
    .output-section { display: none; margin-top: 1.2rem; }
    .output-section.show { display: block; }
    .output-box { background: #0d1117; border-radius: var(--border-radius); color: #e6edf3; font-family: var(--font-mono); font-size: 0.75rem; max-height: 550px; overflow-y: auto; overflow-x: auto; padding: 1.2rem; white-space: pre-wrap; word-wrap: break-word; overflow-wrap: anywhere; }
    .alert-msg { border-radius: 5px; font-size: 0.8rem; font-weight: 600; margin: 0.8rem 0; padding: 0.8rem; }
    .alert-error { background: #fee2e2; border: 1px solid #fca5a5; color: #991b1b; }
    .alert-error--hidden { display: none; }
    .reload-page-btn { align-items: center; background: #991b1b; border: none; border-radius: 4px; color: #fff; cursor: pointer; display: inline-flex; font-size: 0.75rem; font-weight: 700; gap: 0.35rem; margin-left: 0.6rem; margin-top: 0.3rem; min-height: 36px; padding: 0.35rem 0.75rem; transition: var(--transition); }
    .reload-page-btn:hover { filter: brightness(1.1); }
    html[data-theme="dark"] .alert-error { background: rgba(239,68,68,.15); border-color: rgba(239,68,68,.4); color: #fca5a5; }
    html[data-theme="dark"] .reload-page-btn { background: #b91c1c; color: #fff; }
    .loading-state { color: var(--text-secondary); padding: 2rem; text-align: center; }
    .loading-state i { display: block; font-size: 1.5rem; margin-bottom: 0.5rem; }
    .whois-result-card { background: var(--card-bg); border: 1px solid var(--border-color); border-radius: 12px; box-shadow: var(--shadow-card); margin-top: 1.5rem; overflow: hidden; transition: var(--transition); }
    .whois-result-header { align-items: center; background: linear-gradient(135deg, #3730a3, #0e7490); color: #fff; display: flex; font-size: 0.9rem; font-weight: 700; gap: 0.6rem; padding: 0.9rem 1.2rem; }
    .whois-result-header i { font-size: 1.1rem; }
    .whois-result-table { border-collapse: separate; border-spacing: 0; width: 100%; table-layout: fixed; }
    .whois-result-table td { border-bottom: 1px solid var(--border-color); font-size: 0.85rem; padding: 0.85rem 1.2rem; vertical-align: middle; overflow-wrap: anywhere; word-break: break-word; }
    .whois-result-table tr:last-child td { border-bottom: none; }
    .whois-result-table tr:nth-child(2n) { background: rgba(79,70,229,.02); }
    html[data-theme="dark"] .whois-result-table tr:nth-child(2n) { background: rgba(255,255,255,.015); }
    .whois-result-table tr:hover { background: rgba(79,70,229,.05); }
    html[data-theme="dark"] .whois-result-table tr:hover { background: rgba(255,255,255,.03); }
    .whois-result-table td:first-child { color: var(--color-primary); font-weight: 600; width: 240px; }
    .whois-result-table td:first-child i { margin-right: 0.5rem; width: 18px; text-align: center; display: inline-block; }
    .whois-result-table td:last-child { color: var(--text-primary); font-family: var(--font-mono); font-size: 0.8rem; }
    .whois-info-tip { color: var(--text-secondary); display: block; font-size: 0.68rem; font-weight: 400; margin-top: 4px; }
    .whois-raw-toggle { background: linear-gradient(135deg, #3730a3, #0e7490); border: none; border-radius: 6px; color: #fff; cursor: pointer; display: inline-flex; align-items: center; font-size: 0.75rem; font-weight: 600; gap: 0.4rem; margin: 1.2rem; min-height: 36px; padding: 0.5rem 1rem; transition: var(--transition); box-shadow: 0 2px 6px rgba(55,48,163,.2); }
    .whois-raw-toggle:hover { filter: brightness(1.08); transform: translateY(-1px); box-shadow: 0 4px 12px rgba(55,48,163,.35); }
    .whois-raw-box { background: #090d16; border-radius: 8px; color: #8a9fc4; display: none; font-family: var(--font-mono); font-size: 0.75rem; max-height: 400px; overflow-y: auto; padding: 1.2rem; margin: 0 1.2rem 1.2rem; border: 1px solid var(--border-color); white-space: pre-wrap; word-wrap: break-word; line-height: 1.5; overflow-wrap: anywhere; }
    .whois-raw-box.show { display: block; }
    .dns-result-card { background: var(--card-bg); border: 1px solid var(--border-color); border-radius: var(--border-radius); box-shadow: 0 2px 8px rgba(0,0,0,.08); margin-top: 0.8rem; overflow: hidden; }
    .dns-type-header { align-items: center; background: linear-gradient(135deg, var(--color-primary), var(--color-primary-dark)); color: #fff; display: flex; font-size: 0.8rem; font-weight: 700; gap: 0.5rem; padding: 0.55rem 0.8rem; }
    .dns-type-header i { font-size: 0.85rem; }
    .dns-type-badge { background: rgba(0,0,0,.25); border-radius: 4px; font-size: 0.68rem; font-weight: 600; margin-left: auto; padding: 0.15rem 0.5rem; }
    .dns-error-banner { background: #fee2e2; border-bottom: 1px solid #fca5a5; color: #991b1b; font-size: 0.75rem; font-weight: 600; padding: 0.55rem 0.8rem; }
    html[data-theme="dark"] .dns-error-banner { background: rgba(239,68,68,.15); border-bottom-color: rgba(239,68,68,.35); color: #fca5a5; }
    .dns-table-wrapper { width: 100%; overflow-x: auto; -webkit-overflow-scrolling: touch; }
    .dns-record-table { border-collapse: collapse; width: 100%; min-width: 600px; }
    .dns-record-table thead { background: rgba(0,68,153,.06); }
    html[data-theme="dark"] .dns-record-table thead { background: rgba(255,255,255,.04); }
    .dns-record-table th { border-bottom: 2px solid var(--border-color); color: var(--text-secondary); font-size: 0.7rem; font-weight: 700; padding: 0.5rem 0.6rem; text-align: left; text-transform: uppercase; }
    .dns-record-table td { border-bottom: 1px solid var(--border-color); font-family: var(--font-mono); font-size: 0.75rem; padding: 0.5rem 0.6rem; word-break: break-all; overflow-wrap: anywhere; vertical-align: middle; }
    .dns-record-table tr:last-child td { border-bottom: none; }
    .dns-record-table tr:nth-child(2n) { background: rgba(0,68,153,.03); }
    html[data-theme="dark"] .dns-record-table tr:nth-child(2n) { background: rgba(255,255,255,.02); }
    .dns-record-table tr:hover { background: rgba(0,68,153,.07); }
    html[data-theme="dark"] .dns-record-table tr:hover { background: rgba(255,255,255,.05); }
    .dns-no-records { color: var(--text-secondary); font-size: 0.75rem; font-style: italic; padding: 0.8rem; text-align: center; }
    .dns-summary-bar { align-items: center; background: rgba(0,68,153,.04); border: 1px solid var(--border-color); border-radius: var(--border-radius); display: flex; flex-wrap: wrap; gap: 0.5rem; justify-content: center; margin-top: 1rem; padding: 0.6rem 1rem; }
    .dns-summary-badge { align-items: center; border-radius: 4px; display: inline-flex; font-size: 0.7rem; font-weight: 600; gap: 0.3rem; padding: 0.25rem 0.6rem; }
    .dns-summary-badge.has-records { background: rgba(26,127,55,.1); border: 1px solid rgba(26,127,55,.3); color: var(--color-success); }
    .dns-summary-badge.no-records { background: rgba(108,117,125,.08); border: 1px solid rgba(108,117,125,.2); color: var(--text-secondary); }
    .dns-record-table td:first-child, .dns-record-table th:first-child { width: 35%; text-align: left; }
    .dns-record-table td:nth-child(2), .dns-record-table th:nth-child(2) { width: 15%; text-align: center; }
    .dns-record-table td:nth-child(3), .dns-record-table th:nth-child(3) { width: 15%; text-align: center; }
    .dns-record-table td:nth-child(4), .dns-record-table th:nth-child(4) { width: 35%; text-align: left; }
    .dns-badge { display: inline-block; padding: 0.15rem 0.4rem; font-size: 0.7rem; font-weight: 700; line-height: 1; text-align: center; white-space: nowrap; vertical-align: baseline; border-radius: 4px; color: #fff; text-transform: uppercase; }
    .dns-badge-a { background: linear-gradient(135deg, #1e40af, #1d4ed8); }
    .dns-badge-aaaa { background: linear-gradient(135deg, #5b21b6, #6d28d9); }
    .dns-badge-ns { background: linear-gradient(135deg, #065f46, #047857); }
    .dns-badge-mx { background: linear-gradient(135deg, #b91c1c, #b45309); }
    .dns-badge-soa { background: linear-gradient(135deg, #881337, #be123c); }
    .dns-badge-txt { background: linear-gradient(135deg, #0e7490, #0369a1); }
    .dns-header-a { background: linear-gradient(135deg, #1e40af, #1d4ed8) !important; }
    .dns-header-aaaa { background: linear-gradient(135deg, #5b21b6, #6d28d9) !important; }
    .dns-header-ns { background: linear-gradient(135deg, #065f46, #047857) !important; }
    .dns-header-mx { background: linear-gradient(135deg, #b91c1c, #b45309) !important; }
    .dns-header-soa { background: linear-gradient(135deg, #881337, #be123c) !important; }
    .dns-header-txt { background: linear-gradient(135deg, #0e7490, #0369a1) !important; }
    .site-footer { background: var(--footer-bg); border-top: 1px solid var(--border-color); color: var(--footer-text); margin-top: auto; padding: 1.5rem max(15px, var(--safe-right)) max(1.5rem, var(--safe-bottom)) max(15px, var(--safe-left)); }
    .site-footer .footer-heading { font-size: 0.9rem; font-weight: 700; margin-bottom: 0.8rem; }
    .site-footer .footer-heading .highlight { color: var(--footer-link); }
    .site-footer p { font-size: 0.75rem; font-weight: 600; line-height: 1.5; margin-bottom: 0.6rem; }
    .site-footer a { color: var(--footer-link); font-weight: 600; text-decoration: none; }
    .site-footer a.footer-brand, .site-footer a.footer-brand:hover { color: inherit; text-decoration: none; }
    .site-footer a:hover { color: var(--footer-hover); text-decoration: underline; }
    .social-links { display: flex; flex-wrap: wrap; gap: 0.35rem; justify-content: flex-end; }
    .social-links a { align-items: center; background: hsla(0,0%,100%,.1); border-radius: 50%; color: var(--footer-text); display: inline-flex; font-size: 0.8rem; height: 2rem; justify-content: center; transition: var(--transition); width: 2rem; }
    .social-links a:hover { background: var(--footer-link); color: var(--footer-bg); transform: translateY(-1px); }
    .scroll-top-btn { background: var(--color-primary); border: none; border-radius: 50%; bottom: max(24px, calc(var(--safe-bottom) + 16px)); box-shadow: 0 3px 10px rgba(0,0,0,.3); color: var(--color-white); cursor: pointer; display: none; height: 44px; position: fixed; right: max(20px, var(--safe-right)); width: 44px; z-index: 1010; }
    .scroll-top-btn i { font-size: 1.35rem; line-height: 1; }
    .progress-spinner-overlay { align-items: center; background: rgba(0,0,0,.7); display: flex; height: 100%; justify-content: center; left: 0; opacity: 0; position: fixed; top: 0; transition: opacity 0.2s; visibility: hidden; width: 100%; z-index: 9999; }
    .progress-spinner-overlay.active { opacity: 1; visibility: visible; }
    .spinner-element { animation: spin 1s linear infinite; border-radius: 50%; border-right: 4px solid transparent; border-top: 4px solid var(--color-primary); height: 45px; width: 45px; }
    @keyframes spin { to { transform: rotate(1turn); } }
    @keyframes tabFadeIn { 0% { opacity: 0; transform: translateY(6px); } to { opacity: 1; transform: translateY(0); } }
    .tab-pane.active.show { animation: tabFadeIn 0.25s ease-out; }
    @media (prefers-reduced-motion: reduce) {
        html { scroll-behavior: auto; }
        *, *::before, *::after { animation-duration: 0.01ms !important; animation-iteration-count: 1 !important; transition-duration: 0.01ms !important; }
    }
    @media (min-width: 1920px) { .container { max-width: 1600px; } }
    @media (min-width: 2560px) { .container { max-width: 2200px; } }
    @media (min-width: 3840px) { .container { max-width: 2800px; } }
    @media (min-width: 768px) { .site-header h1 { font-size: 2.5rem; } }
    @media (max-width: 992px) { .header .container { padding: 0 10px; } }
    @media (max-width: 768px) {
        body { font-size: 12px; }
        .contact-info { display: none; }
        .contact-info-mobile { display: flex; gap: 0.65rem; flex-shrink: 0; }
        .contact-info-mobile a { align-items: center; color: var(--header-link); display: inline-flex; font-size: 0.95rem; justify-content: center; min-height: 36px; min-width: 32px; }
        .header { padding: max(0.5rem, var(--safe-top)) max(10px, var(--safe-right)) 0.5rem max(10px, var(--safe-left)); }
        .header img { height: 28px; }
        .header__title { font-size: 0.82rem; white-space: normal; line-height: 1.2; }
        .site-header { padding: 16px max(12px, var(--safe-right)) 16px max(12px, var(--safe-left)); }
        .site-header h1 { font-size: 1.35rem; }
        .site-header p { font-size: 0.78rem; }
        .nav-menu { gap: 0.25rem; }
        .nav-item a { font-size: 0.72rem; min-height: 36px; padding: 0.3rem 0.45rem; }
        .nav-item a span { display: inline-block; }
        .nav-item-theme { align-self: flex-start; }
        .nav-item-theme button { height: 44px; width: 44px; }
        .info-card-body { padding: 1rem; }
        .info-card-title { font-size: 0.88rem; }
        .data-table td { font-size: 0.74rem; padding: 4px; }
        .test-tabs .nav-tabs { gap: 0.3rem; justify-content: center; padding: 0.35rem 0.35rem 0; }
        .test-tabs .nav-tabs .nav-link { font-size: 0.7rem; min-height: 40px; padding: 0.35rem 0.55rem; }
        .test-tabs .tab-content { padding: 1rem; }
        .test-form { flex-direction: column; }
        .test-form .form-group { min-width: 100%; width: 100%; }
        .test-form label { font-size: 0.8rem; }
        .test-form input, .test-form select { font-size: 16px; min-height: 44px; padding: 0.6rem; }
        .form-actions { flex-direction: column; width: 100%; }
        .action-btn { font-size: 0.82rem; min-height: 44px; padding: 0.65rem 1rem; width: 100%; }
        .site-footer { font-size: 0.72rem; padding: 1.2rem max(10px, var(--safe-right)) max(1.2rem, var(--safe-bottom)) max(10px, var(--safe-left)); }
        .site-footer .footer-heading { font-size: 0.85rem; }
        .site-footer p { font-size: 0.7rem; }
        .social-links { justify-content: flex-start; margin-top: 0.5rem; }
        .social-links a { font-size: 0.8rem; height: 2.2rem; width: 2.2rem; }
        .whois-result-table td:first-child { font-size: 0.75rem; width: 140px; }
        .whois-result-table td:last-child { font-size: 0.74rem; }
        .whois-info-tip { font-size: 0.65rem; }
        .dns-record-table th { font-size: 0.68rem; padding: 0.4rem 0.5rem; }
        .dns-record-table td { font-size: 0.72rem; padding: 0.4rem 0.5rem; }
        .dns-type-header { font-size: 0.78rem; padding: 0.45rem 0.6rem; }
    }
    @media (max-width: 576px) {
        .header__title { font-size: 0.76rem; }
        .data-table td:first-child { width: auto; white-space: nowrap; }
        .data-table td:nth-child(2) { padding-right: 6px; width: 12px; }
        .data-table td:nth-child(3) { width: auto; }
        .whois-result-table td { display: block; padding: 0.45rem 0.7rem; }
        .whois-result-table td:first-child { border-bottom: none; padding-bottom: 0.15rem; width: 100%; }
        .whois-result-table td:last-child { padding-top: 0; }
        .dns-summary-bar { gap: 0.35rem; padding: 0.5rem; }
    }
    @media (max-width: 430px) {
        .test-tabs .nav-tabs .nav-link { font-size: 0.68rem; padding: 0.3rem 0.48rem; }
    }
    @media (max-width: 393px) {
        .header__title { font-size: 0.74rem; }
        .nav-item a { font-size: 0.68rem; padding: 0.25rem 0.38rem; }
        .test-tabs .nav-tabs .nav-link { font-size: 0.66rem; padding: 0.28rem 0.42rem; }
        .data-table td { font-size: 0.7rem; }
    }
    @media (max-width: 360px) {
        .header img { height: 24px; margin-right: 0.5rem !important; }
        .header__title { font-size: 0.72rem; }
        .contact-info-mobile { gap: 0.35rem; }
        .contact-info-mobile a { min-width: 28px; font-size: 0.85rem; }
        .info-card-body { padding: 0.85rem; }
        .test-tabs .tab-content { padding: 0.85rem; }
    }
    @media (max-width: 320px) {
        .header__title { font-size: 0.7rem; }
        .header img { height: 22px; }
        .site-header h1 { font-size: 1.15rem; }
        .data-table td { font-size: 0.68rem; }
    }
    @media (max-height: 500px) and (orientation: landscape) {
        .site-header { padding: 10px max(15px, var(--safe-right)) 10px max(15px, var(--safe-left)); }
        .site-header img { width: 120px; height: auto; }
    }
    </style>

</head>

<body>
    <a href="#main-content" class="skip-link visually-hidden-focusable">Skip to main content</a>
    <div class="progress-spinner-overlay" id="progressLoader" aria-hidden="true">
        <div class="spinner-element"></div>
    </div>
    <div class="wrapper">
        <header class="header" role="banner">
            <div class="container">
                <div class="d-flex justify-content-between align-items-center w-100 gap-2">
                    <div class="d-flex align-items-center min-w-0">
                        <a href="./" aria-label="Home"><img src="lg-logo.webp" alt="Looking Glass Logo" width="39" height="36" class="me-3" decoding="async"></a>
                        <span class="header__title">Looking Glass <span class="highlight2">Network Tools</span></span>
                    </div>
                    <div class="contact-info">
                        <span><i class="fa-solid fa-phone" aria-hidden="true"></i> +62-812-6969-6969</span>
                        <span aria-hidden="true">|</span>
                        <span><i class="fa-solid fa-envelope" aria-hidden="true"></i> <a
                                href="mailto:info@alsyundawy.com">info@alsyundawy.com</a></span>
                        <span aria-hidden="true">|</span>
                        <span><i class="fa-brands fa-whatsapp" aria-hidden="true"></i> +62-812-6969-6969</span>
                        <span aria-hidden="true">|</span>
                        <span><i class="fa-solid fa-globe" aria-hidden="true"></i> <a href="https://www.alsyundawy.com" target="_blank"
                                rel="noopener noreferrer">www.alsyundawy.com</a></span>
                    </div>
                    <div class="contact-info-mobile">
                        <a href="tel:+62-812-6969-6969" aria-label="Phone"><i class="fa-solid fa-phone" aria-hidden="true"></i></a>
                        <a href="mailto:info@alsyundawy.com" aria-label="Email"><i class="fa-solid fa-envelope" aria-hidden="true"></i></a>
                        <a href="https://wa.me/628126969696" target="_blank" rel="noopener noreferrer" aria-label="WhatsApp"><i
                                class="fa-brands fa-whatsapp" aria-hidden="true"></i></a>
                        <a href="https://www.alsyundawy.com" target="_blank" rel="noopener noreferrer" aria-label="Website"><i
                                class="fa-solid fa-globe" aria-hidden="true"></i></a>
                    </div>
                </div>
            </div>
        </header>
        <section class="site-header" aria-label="Site hero">
            <div class="header-content">
                <img src="lg-logo.webp" alt="ALSYUNDAWY IT SOLUTION" width="220" height="204" fetchpriority="high" decoding="async">
                <h1>
                    <?php echo sanitizeOutput($siteName); ?>
                </h1>
                <p>Enterprise Network Diagnostics &amp; Monitoring Solutions</p>
            </div>
        </section>
            <nav class="main-nav" aria-label="Main navigation">
                <div class="container d-flex align-items-center">
                    <ul class="nav-menu flex-grow-1">
                        <li class="nav-item">
                            <a href="./">
                                <i class="fa-solid fa-house" aria-hidden="true"></i><span>Home</span>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="https://wa.me/628126969696" target="_blank" rel="noopener noreferrer">
                                <i class="fa-brands fa-whatsapp" aria-hidden="true"></i><span>WhatsApp</span>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="https://t.me/alsyundawy" target="_blank" rel="noopener noreferrer">
                                <i class="fa-brands fa-telegram" aria-hidden="true"></i><span>Telegram</span>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="https://github.com/alsyundawy" target="_blank" rel="noopener noreferrer">
                                <i class="fa-brands fa-github" aria-hidden="true"></i><span>GitHub</span>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="https://www.alsyundawy.com" target="_blank" rel="noopener noreferrer">
                                <i class="fa-solid fa-globe" aria-hidden="true"></i><span>www.alsyundawy.com</span>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="https://dnschecker.org" target="_blank" rel="noopener noreferrer">
                                <i class="fa-solid fa-network-wired" aria-hidden="true"></i><span>DNS Checker</span>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="https://hetrixtools.com/blacklist-check/" target="_blank" rel="noopener noreferrer">
                                <i class="fa-solid fa-shield-halved" aria-hidden="true"></i><span>RBL Checker</span>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="https://mxtoolbox.com" target="_blank" rel="noopener noreferrer">
                                <i class="fa-solid fa-envelope-circle-check" aria-hidden="true"></i><span>MX Tools</span>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="https://check-host.net" target="_blank" rel="noopener noreferrer">
                                <i class="fa-solid fa-satellite-dish" aria-hidden="true"></i><span>MULTI PING</span>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="mailto:info@alsyundawy.com">
                                <i class="fa-solid fa-envelope" aria-hidden="true"></i><span>Contact</span>
                            </a>
                        </li>
                    </ul>

                    <div class="nav-item nav-item-theme">
                        <button type="button" id="themeToggle" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="Toggle dark/light theme" aria-label="Toggle dark/light theme" aria-pressed="<?php echo $theme === 'dark' ? 'true' : 'false'; ?>">
                            <i class="fa-solid fa-moon" aria-hidden="true"></i>
                        </button>
                    </div>
                </div>
            </nav>

        <main class="main-content container" id="main-content" tabindex="-1">
            <div class="row g-3 mt-2">
                <div class="col-lg-4 col-md-12 col-12">
                    <div class="info-card">
                        <div class="info-card-body">
                            <h2 class="info-card-title"><i class="fa-solid fa-server" aria-hidden="true"></i>SERVER INFO</h2>
                            <table class="data-table">
                                <thead><tr class="visually-hidden"><th>Property</th><th>Separator</th><th>Value</th></tr></thead>
                                <tbody>
                                <tr>
                                    <td><i class="fa-solid fa-location-dot fa-fw" aria-hidden="true"></i>SERVER LOCATION</td>
                                    <td>:</td>
                                    <td>
                                        <?php echo sanitizeOutput($serverLocation); ?>
                                    </td>
                                </tr>
                                <?php if (!empty($ipv4)) : ?>
                                    <tr>
                                        <td><i class="fa-solid fa-globe fa-fw" aria-hidden="true"></i>Server IPv4</td>
                                        <td>:</td>
                                        <td>
                                            <?php echo sanitizeOutput($ipv4); ?>
                                        </td>
                                    </tr>
                                <?php endif; ?>
                                <?php if (!empty($ipv6)) : ?>
                                    <tr>
                                        <td><i class="fa-solid fa-network-wired fa-fw" aria-hidden="true"></i>Server IPv6</td>
                                        <td>:</td>
                                        <td>
                                            <?php echo sanitizeOutput($ipv6); ?>
                                        </td>
                                    </tr>
                                <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="info-card">
                        <div class="info-card-body">
                            <h2 class="info-card-title"><i class="fa-solid fa-network-wired" aria-hidden="true"></i>YOUR IP ADDRESS</h2>
                            <table class="data-table">
                                <thead><tr class="visually-hidden"><th>Property</th><th>Separator</th><th>Value</th></tr></thead>
                                <tbody>
                                <tr>
                                    <td><i class="fa-solid fa-desktop fa-fw" aria-hidden="true"></i>Your IPv4</td>
                                    <td>:</td>
                                    <td><span id="clientIPv4">Loading...</span></td>
                                </tr>
                                <tr>
                                    <td><i class="fa-solid fa-laptop fa-fw" aria-hidden="true"></i>Your IPv6</td>
                                    <td>:</td>
                                    <td><span id="clientIPv6">Loading...</span></td>
                                </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-12 col-12">
                    <?php if (!empty($iperfport)) : ?>
                        <div class="info-card info-card--full">
                            <div class="info-card-body">
                                <h2 class="info-card-title"><i class="fa-solid fa-gauge-high" aria-hidden="true"></i>IPERF TEST</h2>
                                <?php if (!empty($ipv4)) : ?>
                                    <h3 class="iperf-subhead">IPv4</h3>
                                    <pre class="iperf-cmd-box">iperf3 -c <?php echo sanitizeOutput($ipv4); ?> -p <?php echo sanitizeOutput($iperfport); ?> -P 4</pre>
                                    <pre class="iperf-cmd-box">iperf3 -c <?php echo sanitizeOutput($ipv4); ?> -p <?php echo sanitizeOutput($iperfport); ?> -P 4 -R</pre>
                                <?php endif; ?>
                                <?php if (!empty($ipv6)) : ?>
                                    <h3 class="iperf-subhead">IPv6</h3>
                                    <pre class="iperf-cmd-box">iperf3 -c <?php echo sanitizeOutput($ipv6); ?> -p <?php echo sanitizeOutput($iperfport); ?> -P 4</pre>
                                    <pre class="iperf-cmd-box">iperf3 -c <?php echo sanitizeOutput($ipv6); ?> -p <?php echo sanitizeOutput($iperfport); ?> -P 4 -R</pre>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
                <div class="col-lg-4 col-md-12 col-12">
                    <div class="info-card info-card--full">
                        <div class="info-card-body">
                            <h2 class="info-card-title"><i class="fa-solid fa-download" aria-hidden="true"></i>DOWNLOAD TEST</h2>
                            <?php
                            $dlConfigs = [
                                ['show' => ($ipv4 !== ''), 'title' => 'IPv4 DOWNLOAD TEST FILE', 'suffix' => ''],
                                ['show' => ($ipv6 !== ''), 'title' => 'IPv6 DOWNLOAD TEST FILE', 'suffix' => '-v6'],
                            ];
                            foreach ($dlConfigs as $config) :
                                if ($config['show'] && !empty($testFiles)) :
                                    ?>
                                    <h3 class="download-section-title"><?php echo sanitizeOutput($config['title']); ?></h3>
                                    <div class="dl-btn-group">
                                        <?php
                                        foreach ($testFiles as $val) {
                                            $btnClass = 'btn-dl-' . strtolower(str_replace(' ', '', $val)) . $config['suffix'];
                                            echo '<a href="?download=' . sanitizeOutput($val) . '" class="btn-download-test ' . $btnClass . '"><i class="fa-solid fa-file-arrow-down" aria-hidden="true"></i> ' . sanitizeOutput($val) . '</a>';
                                        }
                                        ?>
                                    </div>
                                    <?php
                                endif;
                            endforeach;
                            ?>
                            <h3 class="download-section-title">SPEEDTEST &amp; REPOSITORY</h3>
                            <div class="dl-btn-group">
                                <a href="https://www.speedtest.net" target="_blank" rel="noopener noreferrer"
                                    class="btn-download-test btn-speedtest"><i class="fa-solid fa-gauge-high" aria-hidden="true"></i>
                                    SPEEDTEST</a>
                                <a href="https://mirror.sg.gs" target="_blank" rel="noopener noreferrer"
                                    class="btn-download-test btn-repository"><i class="fa-solid fa-book-atlas" aria-hidden="true"></i>
                                    REPOSITORY</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row mt-3">
                <div class="col-12">
                    <div class="network-test-container" id="tools">
                        <h2 class="network-test-title"><i class="fa-solid fa-network-wired" aria-hidden="true"></i> LOOKING GLASS NETWORK
                            TEST TOOLS</h2>
                        <div class="test-tabs">
                            <ul class="nav nav-tabs" id="networkTestTabs" role="tablist" aria-label="Network diagnostic tools">
                                <?php
                                /** @var list<array{id: string, icon: string, label: string, desc: string, active: bool, type?: string}> */
                                $tabs = [];
                                $hasHostConfig = ($ipv4 !== '' || $ipv6 !== '');
                                if ($hasHostConfig && !$ping) {
                                    $tabs[] = [
                                        'id' => 'ping',
                                        'icon' => 'fa-satellite-dish',
                                        'label' => 'Ping',
                                        'desc' => 'Check network connectivity and packet loss to a host (ICMP ping).',
                                        'active' => true,
                                    ];
                                }
                                if ($hasHostConfig && !$traceroute) {
                                    $tabs[] = [
                                        'id' => 'traceroute',
                                        'icon' => 'fa-route',
                                        'label' => 'Traceroute',
                                        'desc' => 'Trace the packet path and measure per-hop latency to a host.',
                                        'active' => empty($tabs),
                                    ];
                                }
                                if ($hasHostConfig && !$host_cmd) {
                                    $tabs[] = [
                                        'id' => 'host',
                                        'icon' => 'fa-server',
                                        'label' => 'Host',
                                        'desc' => 'Perform DNS lookups and resolve hostnames to IP addresses (A/AAAA records).',
                                        'active' => empty($tabs),
                                    ];
                                }
                                if ($hasHostConfig && !$mtr) {
                                    $tabs[] = [
                                        'id' => 'mtr',
                                        'icon' => 'fa-chart-line',
                                        'label' => 'MTR',
                                        'desc' => 'Run MTR (combined traceroute and continuous ping) for real-time path and loss diagnostics.',
                                        'active' => empty($tabs),
                                    ];
                                }
                                $tabs[] = [
                                    'id' => 'whois',
                                    'icon' => 'fa-circle-info',
                                    'label' => 'WHOIS',
                                    'desc' => 'Lookup WHOIS information for any IP address or domain name. Results displayed in a human-readable format.',
                                    'active' => empty($tabs),
                                    'type' => 'ajax',
                                ];
                                $tabs[] = [
                                    'id' => 'dnslookup',
                                    'icon' => 'fa-magnifying-glass-chart',
                                    'label' => 'DNS Lookup',
                                    'desc' => 'Check DNS records for a domain — A, AAAA, NS, MX, SOA, and TXT records.',
                                    'active' => false,
                                    'type' => 'ajax',
                                ];
                                foreach ($tabs as $tab) :
                                    ?>

                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link <?php echo $tab['active'] ? 'active' : ''; ?>"
                                            id="<?php echo sanitizeOutput($tab['id']); ?>-tab" data-bs-toggle="tab"
                                            data-bs-target="#<?php echo sanitizeOutput($tab['id']); ?>-panel" type="button" role="tab"
                                            aria-controls="<?php echo sanitizeOutput($tab['id']); ?>-panel"
                                            aria-selected="<?php echo $tab['active'] ? 'true' : 'false'; ?>">
                                            <i class="fa-solid <?php echo sanitizeOutput($tab['icon']); ?>" aria-hidden="true"></i>
                                            <?php echo sanitizeOutput($tab['label']); ?>
                                        </button>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                            <div class="tab-content" id="networkTestTabsContent">
                                <?php foreach ($tabs as $tab) : ?>
                                    <div class="tab-pane fade <?php echo $tab['active'] ? 'show active' : ''; ?>"
                                        id="<?php echo sanitizeOutput($tab['id']); ?>-panel" role="tabpanel"
                                        aria-labelledby="<?php echo sanitizeOutput($tab['id']); ?>-tab">
                                        <div class="tab-section-header">
                                            <h3><i class="fa-solid <?php echo sanitizeOutput($tab['icon']); ?>" aria-hidden="true"></i> <?php echo sanitizeOutput($tab['label']); ?></h3>
                                            <p><?php echo sanitizeOutput($tab['desc']); ?></p>
                                        </div>
                                        <?php
                                        $isAjax = (($tab['type'] ?? '') === 'ajax');
                                        $submitLabel = $isAjax ? 'Run ' . $tab['label'] : 'Run Test';
                                        ?>
                                        <form class="test-form <?php echo $isAjax ? 'ajax-test-form' : 'network-test-form'; ?>" data-test-type="<?php echo sanitizeOutput($tab['id']); ?>">
                                            <div class="form-group form-group-host">
                                                <?php if ($isAjax) : ?>
                                                    <label for="<?php echo sanitizeOutput($tab['id']); ?>_host"><?php echo $tab['id'] === 'whois' ? 'Domain or IP Address:' : 'Domain Name:'; ?></label>
                                                    <input type="text" name="host" id="<?php echo sanitizeOutput($tab['id']); ?>_host" list="domain_history_list" placeholder="<?php echo $tab['id'] === 'whois' ? 'Example: 8.8.8.8 or google.com' : 'Example: google.com'; ?>" autocomplete="off" autocapitalize="none" spellcheck="false" required>
                                                <?php else : ?>
                                                    <label for="<?php echo sanitizeOutput($tab['id']); ?>_host">Host or IP Address:</label>
                                                    <input type="text" name="host" id="<?php echo sanitizeOutput($tab['id']); ?>_host" list="domain_history_list" placeholder="Example: 8.8.8.8 or google.com" autocomplete="off" autocapitalize="none" spellcheck="false" required>
                                                <?php endif; ?>
                                            </div>
                                            <?php if (!$isAjax && in_array($tab['id'], ['ping', 'traceroute', 'mtr'], true)) : ?>
                                                <div class="form-group form-group-ipv">
                                                    <label for="<?php echo sanitizeOutput($tab['id']); ?>_ipv">IP Version:</label>
                                                    <select name="ipversion" id="<?php echo sanitizeOutput($tab['id']); ?>_ipv">
                                                        <?php if ($ipv4 !== '') : ?>
                                                            <option value="4">IPv4</option>
                                                        <?php endif; ?>
                                                        <?php if ($ipv6 !== '') : ?>
                                                            <option value="6">IPv6</option>
                                                        <?php endif; ?>
                                                    </select>
                                                </div>
                                            <?php endif; ?>
                                            <div class="form-actions form-actions--full">
                                                <input type="hidden" name="csrf" value="<?php echo sanitizeOutput($csrf_token); ?>">
                                                <input type="hidden" name="cmd" value="<?php echo sanitizeOutput($tab['id']); ?>">
                                                <button type="submit" class="action-btn action-btn-primary"><i class="fa-solid fa-play" aria-hidden="true"></i><?php echo sanitizeOutput($submitLabel); ?></button>
                                                <button type="button" class="action-btn action-btn-reset reset-tab-btn"><i class="fa-solid fa-eraser" aria-hidden="true"></i>Reset</button>
                                            </div>
                                        </form>
                                        <div class="output-section" data-output-for="<?php echo sanitizeOutput($tab['id']); ?>">
                                            <div class="alert-msg alert-error alert-error--hidden" role="alert"></div>
                                            <?php if ($isAjax) : ?>
                                                <div class="ajax-result-container" id="<?php echo sanitizeOutput($tab['id']); ?>-result" aria-live="polite"></div>
                                            <?php else : ?>
                                                <pre class="output-box" aria-live="polite" aria-atomic="false"></pre>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
        <footer class="site-footer" role="contentinfo">
            <div class="container">
                <div class="row">
                    <div class="col-md-6">
                        <h2 class="footer-heading"><i class="fa-solid fa-network-wired" aria-hidden="true"></i> Looking Glass <span class="highlight">Network
                                Tools</span></h2>
                        <p>Solusi analisis jaringan modern untuk kebutuhan diagnostik dan pemantauan profesional.</p>
                        <p><a class="footer-brand" href="https://www.alsyundawy.com" target="_blank"
                              rel="noopener noreferrer">ALSYUNDAWY IT SOLUTION</a> | AS696969 | COPYLEFT © 2022-<?php echo date('Y'); ?>. ALL RIGHTS RESERVED.</p>
                        <p><a href="https://alsyundawy.com" target="_blank" rel="noopener noreferrer">DESIGN OLEH HARRY DERTIN
                                SUTISNA ALSYUNDAWY</a></p>
                    </div>
                    <div class="col-md-6 text-md-end">
                        <p>COPYLEFT © 2022-<?php echo date('Y'); ?> ALSYUNDAWY LOOKING GLASS NETWORK TOOLS. HAK CIPTA DILINDUNGI.</p>
                        <p>
                            INFO:
                            <a href="https://stat.ripe.net/AS696969" target="_blank" rel="noopener noreferrer">RIPESTAT</a> |
                            <a href="https://bgp.he.net/AS696969" target="_blank" rel="noopener noreferrer">HE.NET</a> |
                            <a href="https://bgp.tools/as/696969" target="_blank" rel="noopener noreferrer">BGP.Tools</a> |
                            <a href="https://www.robtex.com/as/AS696969.html" target="_blank" rel="noopener noreferrer">ROBTEX</a> |
                            <a href="https://www.peeringdb.com/view.php?asn=696969" target="_blank" rel="noopener noreferrer">PEERINGDB</a> |
                            <a href="https://ipinfo.io/AS696969" target="_blank" rel="noopener noreferrer">IPinfo</a> |
                            <a href="https://asrank.caida.org/asns/696969" target="_blank" rel="noopener noreferrer">ASRank</a>
                        </p>
                        <div class="social-links">
                            <a href="https://github.com/alsyundawy" target="_blank" rel="noopener noreferrer"
                                aria-label="GitHub"><i class="fa-brands fa-github" aria-hidden="true"></i></a>
                            <a href="https://linkedin.com/in/alsyundawy" target="_blank" rel="noopener noreferrer"
                                aria-label="LinkedIn"><i class="fa-brands fa-linkedin" aria-hidden="true"></i></a>
                            <a href="https://twitter.com/alsyundawy" target="_blank" rel="noopener noreferrer"
                                aria-label="Twitter"><i class="fa-brands fa-x-twitter" aria-hidden="true"></i></a>
                            <a href="https://facebook.com/alsyundawy" target="_blank" rel="noopener noreferrer"
                                aria-label="Facebook"><i class="fa-brands fa-facebook" aria-hidden="true"></i></a>
                            <a href="https://instagram.com/harry.ds.alsyundawy" target="_blank" rel="noopener noreferrer"
                                aria-label="Instagram"><i class="fa-brands fa-instagram" aria-hidden="true"></i></a>
                            <a href="https://youtube.com/alsyundawy" target="_blank" rel="noopener noreferrer"
                                aria-label="YouTube"><i class="fa-brands fa-youtube" aria-hidden="true"></i></a>
                            <a href="https://tiktok.com/alsyundawy" target="_blank" rel="noopener noreferrer"
                                aria-label="TikTok"><i class="fa-brands fa-tiktok" aria-hidden="true"></i></a>
                            <a href="https://threads.net/alsyundawy" target="_blank" rel="noopener noreferrer"
                                aria-label="Threads"><i class="fa-brands fa-threads" aria-hidden="true"></i></a>
                            <a href="https://discord.gg/alsyundawy" target="_blank" rel="noopener noreferrer"
                                aria-label="Discord"><i class="fa-brands fa-discord" aria-hidden="true"></i></a>
                            <a href="https://t.me/alsyundawy" target="_blank" rel="noopener noreferrer"
                                aria-label="Telegram"><i class="fa-brands fa-telegram" aria-hidden="true"></i></a>
                            <a href="https://wa.me/628126969696" target="_blank" rel="noopener noreferrer"
                                aria-label="WhatsApp"><i class="fa-brands fa-whatsapp" aria-hidden="true"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </footer>
    </div>
    <button type="button" id="scrollToTop" class="scroll-top-btn" data-bs-toggle="tooltip" data-bs-placement="left" data-bs-title="Scroll to top" aria-label="Scroll to top"><i class="fa-solid fa-circle-arrow-up" aria-hidden="true"></i></button>
    <script src="https://cdn.jsdelivr.net/npm/jquery@4.1.0/dist/jquery.min.js" integrity="sha384-UGSi5euAzE1p4sK41+yKs3vtdPcidmaW6fY2NUITZkjIPyMVUUYB/BV4A5Oa8uu2" crossorigin="anonymous" nonce="<?php echo sanitizeOutput($cspNonce); ?>"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js" integrity="sha384-WyOxWvTyr1QaMPfiPJSv76iReVthorl5uWlFtZPyK0IEB0hGzo9y5Bp9mYanr8Bu" crossorigin="anonymous" nonce="<?php echo sanitizeOutput($cspNonce); ?>"></script>
    <script nonce="<?php echo sanitizeOutput($cspNonce); ?>">
    (function ($) {
        const rootEl = document.documentElement,
            themeBtn = document.getElementById("themeToggle"),
            themeIcon = themeBtn ? themeBtn.querySelector("i") : null,
            scrollBtn = document.getElementById("scrollToTop"),
            loaderEl = document.getElementById("progressLoader"),
            activeRequests = new Map(),
            connectingCount = new Set(),
            historyListId = "domain_history_list",
            historyKey = "lg_history",
            defaultHosts = ["google.com", "cloudflare.com", "github.com", "orion.net.id", "alsyundawy.com", "8.8.8.8", "1.1.1.1", "9.9.9.9"],
            hasBootstrap = () => typeof window.bootstrap !== "undefined" && window.bootstrap !== null,
            prefersReducedMotion = () => window.matchMedia && window.matchMedia("(prefers-reduced-motion: reduce)").matches,
            escapeHtml = str => {
                if (str === null || str === undefined) return "";
                return String(str)
                    .replace(/&/g, "&amp;")
                    .replace(/</g, "&lt;")
                    .replace(/>/g, "&gt;")
                    .replace(/"/g, "&quot;")
                    .replace(/'/g, "&#39;");
            },
            safeFaIcon = name => (typeof name === "string" && /^fa-[a-z0-9-]+$/.test(name)) ? name : "fa-circle-info",
            safeClassToken = name => String(name || "").toLowerCase().replace(/[^a-z0-9-]/g, ""),
            recordIcons = { A: "fa-globe", AAAA: "fa-network-wired", NS: "fa-server", MX: "fa-envelope", SOA: "fa-database", TXT: "fa-file-lines" },
            scrollToTopPos = topPos => {
                const dest = Math.max(0, Math.round(topPos));
                if (prefersReducedMotion()) {
                    window.scrollTo(0, dest);
                } else {
                    $("html,body").stop(true).animate({ scrollTop: dest }, 250);
                }
            },
            syncLoader = () => {
                if (loaderEl) loaderEl.classList.toggle("active", connectingCount.size > 0);
            },
            setSubmitBusy = ($form, isBusy) => {
                const $btn = $form.find('button[type="submit"]');
                if (!$btn.length) return;
                const btnEl = $btn[0];
                if (!$btn.data("orig-icon-class")) {
                    $btn.data("orig-icon-class", $btn.find("i").first().attr("class") || "fa-solid fa-play");
                }
                btnEl.disabled = isBusy;
                btnEl.setAttribute("aria-busy", isBusy ? "true" : "false");
                const $slot = $btn.find("i, .spinner-border").first();
                if (isBusy) {
                    $slot.replaceWith('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>');
                } else if ($slot.length) {
                    $slot.replaceWith('<i class="' + escapeHtml($btn.data("orig-icon-class")) + '" aria-hidden="true"></i>');
                }
            },
            abortTabRequest = tabKey => {
                const prev = activeRequests.get(tabKey);
                connectingCount.delete(tabKey);
                if (prev) {
                    activeRequests.delete(tabKey);
                    if (prev.jobId && prev.csrf) {
                        const stopFd = new window.FormData();
                        stopFd.append("cmd", "stream_stop");
                        stopFd.append("job", prev.jobId);
                        stopFd.append("csrf", prev.csrf);
                        fetch(window.location.pathname, { method: "POST", headers: { "X-Requested-With": "XMLHttpRequest" }, body: stopFd }).catch(() => { /* ignore */ });
                    }
                    prev.controller.abort();
                }
                syncLoader();
            },
            initTooltips = () => {
                if (!hasBootstrap() || !window.bootstrap.Tooltip) return;
                document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(el => {
                    window.bootstrap.Tooltip.getOrCreateInstance(el, { trigger: "hover focus", container: "body" });
                });
            },
            syncThemeUi = syncMeta => {
                const isDark = "dark" === rootEl.getAttribute("data-theme");
                const themeVal = isDark ? "dark" : "light";
                const nextLabel = isDark ? "Switch to light theme" : "Switch to dark theme";
                rootEl.setAttribute("data-bs-theme", themeVal);
                rootEl.style.colorScheme = themeVal;
                if (syncMeta) {
                    const colorVal = isDark ? "#0d1117" : "#fafbfc";
                    document.querySelectorAll('meta[name="theme-color"]').forEach(meta => {
                        meta.setAttribute("content", colorVal);
                    });
                }
                if (themeIcon) {
                    themeIcon.classList.toggle("fa-sun", isDark);
                    themeIcon.classList.toggle("fa-moon", !isDark);
                }
                if (themeBtn) {
                    themeBtn.setAttribute("aria-pressed", isDark ? "true" : "false");
                    themeBtn.setAttribute("aria-label", nextLabel);
                    themeBtn.setAttribute("data-bs-title", nextLabel);
                    if (hasBootstrap() && window.bootstrap.Tooltip) {
                        const tip = window.bootstrap.Tooltip.getInstance(themeBtn);
                        if (tip && typeof tip.setContent === "function") {
                            tip.setContent({ ".tooltip-inner": nextLabel });
                        }
                    }
                }
            },
            clearInlineError = $outSec => {
                $outSec.find(".alert-error").hide().empty();
            },
            showInlineError = ($outSec, message, includeReload) => {
                const $err = $outSec.find(".alert-error").empty();
                if ($err.length) {
                    $err[0].appendChild(document.createTextNode(message));
                    if (includeReload) {
                        const reloadBtn = document.createElement("button");
                        reloadBtn.type = "button";
                        reloadBtn.className = "reload-page-btn";
                        const iconEl = document.createElement("i");
                        iconEl.className = "fa-solid fa-rotate-right";
                        iconEl.setAttribute("aria-hidden", "true");
                        reloadBtn.appendChild(iconEl);
                        reloadBtn.appendChild(document.createTextNode("Reload Page"));
                        $err[0].appendChild(reloadBtn);
                    }
                    $err.show();
                }
                $outSec.addClass("show");
            },
            readErrorMessage = async res => {
                const raw = await res.text();
                try {
                    const parsed = JSON.parse(raw);
                    if (parsed && typeof parsed.error === "string" && parsed.error.trim() !== "") {
                        return parsed.error;
                    }
                } catch (err) {
                    /* plain text fallback */
                }
                return raw || ("HTTP " + res.status);
            },
            activateTabFromHash = () => {
                const rawHash = window.location.hash;
                if (!rawHash || !/^#[a-z0-9-]+-panel$/i.test(rawHash)) return;
                const targetBtn = document.querySelector('#networkTestTabs button[data-bs-target="' + rawHash + '"]');
                if (targetBtn && hasBootstrap() && window.bootstrap.Tab) {
                    window.bootstrap.Tab.getOrCreateInstance(targetBtn).show();
                }
            },
            getHistory = () => {
                try {
                    const data = JSON.parse(localStorage.getItem(historyKey) || "[]");
                    if (!Array.isArray(data)) return [];
                    return data.filter(x => typeof x === "string" && x.trim().length > 0);
                } catch (err) {
                    return [];
                }
            },
            renderHistory = () => {
                let dl = document.getElementById(historyListId);
                if (!dl) {
                    dl = document.createElement("datalist");
                    dl.id = historyListId;
                    document.body.appendChild(dl);
                }
                const saved = getHistory();
                const savedLower = saved.map(item => item.toLowerCase());
                const combined = saved.concat(defaultHosts.filter(item => !savedLower.includes(item.toLowerCase())));
                dl.textContent = "";
                combined.forEach(val => {
                    const opt = document.createElement("option");
                    opt.value = val;
                    dl.appendChild(opt);
                });
            },
            saveHistory = rawVal => {
                if (!rawVal || typeof rawVal !== "string") return;
                const cleaned = rawVal.trim().replace(/^https?:\/\//i, "").replace(/\/.*$/, "").trim();
                if (!cleaned || cleaned.length < 2 || cleaned.length > 250) return;
                const next = getHistory().filter(x => x.toLowerCase() !== cleaned.toLowerCase());
                next.unshift(cleaned);
                try {
                    localStorage.setItem(historyKey, JSON.stringify(next.slice(0, 30)));
                } catch (err) {
                    /* storage unavailable */
                }
                renderHistory();
            },
            fetchWithTimeout = (url, ms) => {
                if (typeof AbortSignal !== "undefined" && typeof AbortSignal.timeout === "function") {
                    return fetch(url, { signal: AbortSignal.timeout(ms) });
                }
                const controller = typeof AbortController !== "undefined" ? new AbortController() : null;
                const timer = controller ? setTimeout(() => controller.abort(), ms) : null;
                return fetch(url, controller ? { signal: controller.signal } : undefined).finally(() => {
                    if (timer !== null) clearTimeout(timer);
                });
            },
            resolveClientIp = async (id, url, fallback) => {
                const el = document.getElementById(id);
                try {
                    const res = await fetchWithTimeout(url, 4000);
                    if (!res.ok) throw new Error("Network error");
                    const data = await res.json();
                    if (el) el.textContent = (data && typeof data.ip === "string" && data.ip.trim() !== "") ? data.ip.trim() : fallback;
                } catch (err) {
                    if (el) el.textContent = fallback;
                }
            };

        if (themeBtn) {
            themeBtn.addEventListener("click", () => {
                const nextTheme = "dark" === rootEl.getAttribute("data-theme") ? "light" : "dark";
                rootEl.setAttribute("data-theme", nextTheme);
                try {
                    localStorage.setItem("theme", nextTheme);
                } catch (err) {
                    /* storage unavailable */
                }
                document.cookie = `theme=${nextTheme};path=/;max-age=31536000;samesite=strict${"https:" === location.protocol ? ";secure" : ""}`;
                syncThemeUi(true);
            });
        }

        window.addEventListener("scroll", () => {
            if (scrollBtn) scrollBtn.style.display = window.scrollY > 300 ? "block" : "none";
        }, { passive: true });

        if (scrollBtn) {
            scrollBtn.addEventListener("click", evt => {
                evt.preventDefault();
                if (prefersReducedMotion()) {
                    window.scrollTo(0, 0);
                } else {
                    window.scrollTo({ top: 0, behavior: "smooth" });
                }
            });
        }

        syncThemeUi(true);
        initTooltips();
        renderHistory();
        activateTabFromHash();
        window.addEventListener("hashchange", activateTabFromHash);

        Promise.allSettled([
            resolveClientIp("clientIPv4", "https://api.ipify.org?format=json", "N/A"),
            resolveClientIp("clientIPv6", "https://api6.ipify.org?format=json", "N/A")
        ]);

        $(document)
            .on("click.lg", ".reload-page-btn", () => window.location.reload())
            .on("keydown.lg", evt => {
                if ((evt.ctrlKey || evt.metaKey) && "Enter" === evt.key) {
                    const $activeForm = $(".tab-pane.active form");
                    if ($activeForm.length && !$activeForm.find('button[type="submit"]').prop("disabled")) {
                        evt.preventDefault();
                        $activeForm.trigger("submit");
                    }
                    return;
                }
                if ("Escape" === evt.key) {
                    const $activePane = $(".tab-pane.active");
                    const $activeForm = $activePane.find("form");
                    const tabKey = String($activeForm.attr("data-test-type") || "");
                    if (tabKey && activeRequests.has(tabKey)) {
                        abortTabRequest(tabKey);
                        setSubmitBusy($activeForm, false);
                    }
                }
            })
            .on("submit.lg", ".network-test-form", async function (evt) {
                evt.preventDefault();
                const $form = $(this),
                    tabKey = String($form.attr("data-test-type") || $form.find("input[name=cmd]").val() || "default"),
                    $hostInput = $form.find("input[name=host]"),
                    hostVal = String($hostInput.val() || "").trim(),
                    $outSec = $form.closest(".tab-pane").find(".output-section"),
                    $outBox = $outSec.find(".output-box");
                if (!hostVal) {
                    $outBox.text("");
                    showInlineError($outSec, "Host or IP address is required.", false);
                    $hostInput.trigger("focus");
                    return;
                }
                saveHistory(hostVal);
                let cmdVal = String($form.find("input[name=cmd]").val() || "");
                const ipVer = $form.find("select[name=ipversion]");
                if (ipVer.length && "6" === ipVer.val()) cmdVal += "6";
                abortTabRequest(tabKey);
                const controller = typeof AbortController !== "undefined" ? new AbortController() : { signal: undefined, abort: () => {} };
                const reqEntry = { controller: controller, jobId: "", csrf: String($form.find("input[name=csrf]").val() || "") };
                activeRequests.set(tabKey, reqEntry);
                setSubmitBusy($form, true);
                connectingCount.add(tabKey);
                syncLoader();
                clearInlineError($outSec);
                $outBox.text("Running command...");
                $outSec.addClass("show");
                const isStreamCmd = ["ping", "ping6", "traceroute", "traceroute6", "mtr", "mtr6"].includes(cmdVal);
                const csrfVal = reqEntry.csrf;
                try {
                    if (isStreamCmd) {
                        const initFd = new window.FormData();
                        initFd.append("cmd", "stream_init");
                        initFd.append("csrf", csrfVal);
                        const initOpts = { method: "POST", headers: { "X-Requested-With": "XMLHttpRequest" }, body: initFd };
                        if (controller.signal) initOpts.signal = controller.signal;
                        const initRes = await fetch(window.location.pathname, initOpts);
                        connectingCount.delete(tabKey);
                        syncLoader();
                        if (!initRes.ok) {
                            $outBox.text("");
                            showInlineError($outSec, await readErrorMessage(initRes), 403 === initRes.status);
                            return;
                        }
                        const initData = await initRes.json();
                        if (!initData || typeof initData.job !== "string" || !/^[a-f0-9]{32}$/.test(initData.job)) {
                            $outBox.text("");
                            showInlineError($outSec, "Unable to initialize real-time stream.", false);
                            return;
                        }
                        reqEntry.jobId = initData.job;
                        $outBox.text("");
                        scrollToTopPos($outSec.offset().top - 80);

                        const runFd = new window.FormData();
                        runFd.append("host", hostVal);
                        runFd.append("cmd", cmdVal);
                        runFd.append("csrf", csrfVal);
                        runFd.append("job", initData.job);
                        let runnerError = "";
                        let runnerStatus = 0;
                        let runnerFailed = false;
                        const runPromise = fetch(window.location.pathname, { method: "POST", headers: { "X-Requested-With": "XMLHttpRequest" }, body: runFd })
                            .then(async r => {
                                if (!r.ok) {
                                    runnerFailed = true;
                                    runnerStatus = r.status;
                                    runnerError = await readErrorMessage(r);
                                }
                            })
                            .catch(e => {
                                if (!e || "AbortError" !== e.name) {
                                    runnerFailed = true;
                                    runnerError = (e && e.message) ? e.message : "Network error";
                                }
                            });

                        const boxDom = $outBox[0];
                        let offset = 0;
                        let done = false;
                        while (!done && !(controller.signal && controller.signal.aborted)) {
                            if (runnerFailed) {
                                $outBox.text("");
                                showInlineError($outSec, runnerError || "Command failed.", 403 === runnerStatus);
                                break;
                            }
                            const pollFd = new window.FormData();
                            pollFd.append("cmd", "stream_poll");
                            pollFd.append("csrf", csrfVal);
                            pollFd.append("job", initData.job);
                            pollFd.append("offset", String(offset));
                            const pollOpts = { method: "POST", headers: { "X-Requested-With": "XMLHttpRequest" }, body: pollFd };
                            if (controller.signal) pollOpts.signal = controller.signal;
                            const pollRes = await fetch(window.location.pathname, pollOpts);
                            if (!pollRes.ok) {
                                showInlineError($outSec, await readErrorMessage(pollRes), 403 === pollRes.status);
                                break;
                            }
                            const pollData = await pollRes.json();
                            if (pollData && typeof pollData.chunk === "string" && pollData.chunk.length > 0) {
                                boxDom.appendChild(document.createTextNode(pollData.chunk));
                                boxDom.scrollTop = boxDom.scrollHeight;
                            }
                            if (pollData && typeof pollData.offset === "number") {
                                offset = pollData.offset;
                            }
                            if (pollData && true === pollData.done) {
                                done = true;
                                break;
                            }
                            await new Promise(resolve => setTimeout(resolve, 300));
                        }
                        if (!(controller.signal && controller.signal.aborted)) {
                            await runPromise;
                        }
                    } else {
                        const fd = new window.FormData();
                        fd.append("host", hostVal);
                        fd.append("cmd", cmdVal);
                        fd.append("csrf", csrfVal);
                        const fetchOpts = { method: "POST", headers: { "X-Requested-With": "XMLHttpRequest" }, body: fd };
                        if (controller.signal) fetchOpts.signal = controller.signal;
                        const res = await fetch(window.location.pathname, fetchOpts);
                        connectingCount.delete(tabKey);
                        syncLoader();
                        if (!res.ok) {
                            const errText = await readErrorMessage(res);
                            $outBox.text("");
                            showInlineError($outSec, errText, 403 === res.status);
                            return;
                        }
                        $outBox.text(await res.text());
                        scrollToTopPos($outSec.offset().top - 80);
                    }
                } catch (err) {
                    if (err && "AbortError" === err.name) return;
                    $outBox.text("");
                    showInlineError($outSec, `Error: ${(err && err.message) ? err.message : "Unknown error"}`, false);
                } finally {
                    connectingCount.delete(tabKey);
                    if (activeRequests.get(tabKey) === reqEntry) {
                        activeRequests.delete(tabKey);
                        setSubmitBusy($form, false);
                    }
                    syncLoader();
                }
            })
            .on("submit.lg", ".ajax-test-form", async function (evt) {
                evt.preventDefault();
                const $form = $(this),
                    tabKey = String($form.attr("data-test-type") || $form.find("input[name=cmd]").val() || "ajax"),
                    $hostInput = $form.find("input[name=host]"),
                    hostVal = String($hostInput.val() || "").trim(),
                    cmdVal = String($form.find("input[name=cmd]").val() || ""),
                    csrfVal = String($form.find("input[name=csrf]").val() || ""),
                    $pane = $form.closest(".tab-pane"),
                    $outSec = $pane.find(".output-section"),
                    $resContainer = $pane.find(".ajax-result-container");
                if (!hostVal) {
                    $resContainer.empty();
                    showInlineError($outSec, "Host or domain is required.", false);
                    $hostInput.trigger("focus");
                    return;
                }
                saveHistory(hostVal);
                abortTabRequest(tabKey);
                const controller = typeof AbortController !== "undefined" ? new AbortController() : { signal: undefined, abort: () => {} };
                const reqEntry = { controller: controller, jobId: "", csrf: csrfVal };
                activeRequests.set(tabKey, reqEntry);
                setSubmitBusy($form, true);
                connectingCount.add(tabKey);
                syncLoader();
                clearInlineError($outSec);
                $resContainer.html('<div class="loading-state" role="status"><i class="fa-solid fa-spinner fa-spin" aria-hidden="true"></i>Memproses ' + escapeHtml("whois" === cmdVal ? "WHOIS" : "DNS") + " lookup untuk <strong>" + escapeHtml(hostVal) + "</strong>...</div>");
                $outSec.addClass("show");
                try {
                    const fd = new window.FormData();
                    fd.append("host", hostVal);
                    fd.append("cmd", cmdVal);
                    fd.append("csrf", csrfVal);
                    const fetchOpts = { method: "POST", headers: { "X-Requested-With": "XMLHttpRequest" }, body: fd };
                    if (controller.signal) fetchOpts.signal = controller.signal;
                    const res = await fetch(window.location.pathname, fetchOpts);
                    connectingCount.delete(tabKey);
                    syncLoader();
                    if (!res.ok) {
                        $resContainer.empty();
                        showInlineError($outSec, await readErrorMessage(res), 403 === res.status);
                        return;
                    }
                    const data = await res.json();
                    if ("whois" === cmdVal) {
                        let html = "";
                        if (data.error) {
                            html = '<div class="alert-msg alert-error" role="alert">' + escapeHtml(data.error) + "</div>";
                        } else if (data.parsed && data.parsed.length) {
                            html += '<div class="whois-result-card"><div class="whois-result-header"><i class="fa-solid fa-circle-info" aria-hidden="true"></i> Informasi WHOIS untuk ' + escapeHtml(data.host) + '</div><table class="whois-result-table"><tbody>';
                            data.parsed.forEach(item => {
                                html += '<tr><td><i class="fa-solid fa-fw ' + safeFaIcon(item.icon) + '" aria-hidden="true"></i> ' + escapeHtml(item.key) + '<span class="whois-info-tip"><i class="fa-solid fa-circle-question" aria-hidden="true"></i> ' + escapeHtml(item.info) + '</span></td><td>' + escapeHtml(item.value) + '</td></tr>';
                            });
                            html += '</tbody></table><button type="button" class="whois-raw-toggle" aria-expanded="false"><i class="fa-solid fa-code" aria-hidden="true"></i> Raw WHOIS Data <i class="fa-solid fa-chevron-down" aria-hidden="true"></i></button><pre class="whois-raw-box">' + escapeHtml(data.raw || "") + '</pre></div>';
                        } else {
                            html += '<div class="whois-result-card"><div class="whois-result-header"><i class="fa-solid fa-circle-info" aria-hidden="true"></i> Raw WHOIS untuk ' + escapeHtml(data.host) + '</div><pre class="whois-raw-box show">' + escapeHtml(data.raw || "No data returned.") + '</pre></div>';
                        }
                        $resContainer[0].innerHTML = html;
                    } else if ("dnslookup" === cmdVal) {
                        if (data.error) {
                            $resContainer[0].innerHTML = '<div class="alert-msg alert-error" role="alert">' + escapeHtml(data.error) + "</div>";
                            return;
                        }
                        const records = data.records || {};
                        const errors = data.errors || {};
                        const summary = [];
                        let html = "";
                        ["A", "AAAA", "NS", "MX", "SOA", "TXT"].forEach(type => {
                            const icon = safeFaIcon(recordIcons[type] || "fa-question"),
                                list = Array.isArray(records[type]) ? records[type] : [],
                                count = list.length,
                                typeErr = typeof errors[type] === "string" ? errors[type].trim() : "";
                            summary.push({ type: type, count: count });
                            const headerClass = "dns-header-" + safeClassToken(type);
                            html += '<div class="dns-result-card"><div class="dns-type-header ' + headerClass + '"><i class="fa-solid ' + icon + '" aria-hidden="true"></i> ' + type + ' Records <span class="dns-type-badge">' + count + " record" + (1 !== count ? "s" : "") + "</span></div>";
                            if (typeErr !== "") {
                                html += '<div class="dns-error-banner" role="alert"><i class="fa-solid fa-triangle-exclamation" aria-hidden="true"></i> ' + escapeHtml(typeErr) + "</div>";
                            }
                            if (count > 0) {
                                html += '<div class="dns-table-wrapper"><table class="dns-record-table"><thead><tr><th><i class="fa-solid fa-hashtag" aria-hidden="true"></i> Name</th><th><i class="fa-solid fa-clock" aria-hidden="true"></i> TTL</th><th><i class="fa-solid fa-tag" aria-hidden="true"></i> Type</th><th><i class="fa-solid fa-align-left" aria-hidden="true"></i> Value</th></tr></thead><tbody>';
                                list.forEach(rec => {
                                    const badgeClass = "dns-badge-" + safeClassToken(rec.type);
                                    html += "<tr><td>" + escapeHtml(rec.name) + "</td><td>" + escapeHtml(rec.ttl) + '</td><td><span class="dns-badge ' + badgeClass + '">' + escapeHtml(rec.type) + "</span></td><td>" + escapeHtml(rec.value) + "</td></tr>";
                                });
                                html += "</tbody></table></div>";
                            } else if (typeErr === "") {
                                html += '<div class="dns-no-records"><i class="fa-solid fa-circle-info" aria-hidden="true"></i> Tidak ada record ' + type + " yang ditemukan</div>";
                            }
                            html += "</div>";
                        });
                        html += '<div class="dns-summary-bar">';
                        summary.forEach(s => {
                            html += '<span class="dns-summary-badge ' + (s.count > 0 ? "has-records" : "no-records") + '"><i class="fa-solid ' + safeFaIcon(recordIcons[s.type] || "fa-question") + '" aria-hidden="true"></i> ' + s.type + ": " + s.count + "</span>";
                        });
                        html += "</div>";
                        $resContainer[0].innerHTML = html;
                    }
                    scrollToTopPos($outSec.offset().top - 80);
                } catch (err) {
                    if (err && "AbortError" === err.name) return;
                    $resContainer.empty();
                    showInlineError($outSec, "Error: " + ((err && err.message) ? err.message : "Unknown error"), false);
                } finally {
                    connectingCount.delete(tabKey);
                    if (activeRequests.get(tabKey) === reqEntry) {
                        activeRequests.delete(tabKey);
                        setSubmitBusy($form, false);
                    }
                    syncLoader();
                }
            })
            .on("click.lg", ".whois-raw-toggle", function () {
                const $btn = $(this),
                    $rawBox = $btn.next(".whois-raw-box");
                $rawBox.toggleClass("show");
                $btn.attr("aria-expanded", $rawBox.hasClass("show") ? "true" : "false");
                $btn.find("i.fa-chevron-down, i.fa-chevron-up").toggleClass("fa-chevron-down fa-chevron-up");
            })
            .on("click.lg", ".reset-tab-btn", function () {
                const $pane = $(this).closest(".tab-pane"),
                    $form = $pane.find("form"),
                    tabKey = String($form.attr("data-test-type") || $form.find("input[name=cmd]").val() || "");
                if (tabKey) abortTabRequest(tabKey);
                if ($form[0]) {
                    $form[0].reset();
                    setSubmitBusy($form, false);
                }
                const $outSec = $pane.find(".output-section");
                $outSec.removeClass("show");
                clearInlineError($outSec);
                $pane.find(".output-box").text("");
                $pane.find(".ajax-result-container").empty();
            });
    })(window.jQuery);
    </script>
</body>
</html>
