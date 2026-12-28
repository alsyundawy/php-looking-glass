<!-- markdownlint-disable MD013 MD033 MD041 -->

<p align="center">
  <img src="assets/php-looking-glass-banner.jpg" alt="Alsyundawy PHP Looking Glass Banner" width="100%">
</p>

# Alsyundawy PHP Looking Glass

[![Versi](https://img.shields.io/badge/versi-1.1.4-brightgreen.svg)](https://github.com/alsyundawy/php-looking-glass/releases)
![PHP](https://img.shields.io/badge/php-%3E%3D8.1-777bb4.svg)
[![Rilis Terbaru](https://img.shields.io/github/v/release/alsyundawy/php-looking-glass)](https://github.com/alsyundawy/php-looking-glass/releases)
[![Status Pemeliharaan](https://img.shields.io/maintenance/yes/9999)](https://github.com/alsyundawy/php-looking-glass/)
[![Lisensi](https://img.shields.io/github/license/alsyundawy/php-looking-glass)](https://github.com/alsyundawy/php-looking-glass/blob/main/LICENSE)
[![GitHub Issues](https://img.shields.io/github/issues/alsyundawy/php-looking-glass)](https://github.com/alsyundawy/php-looking-glass/issues)
[![GitHub Pull Requests](https://img.shields.io/github/issues-pr/alsyundawy/php-looking-glass)](https://github.com/alsyundawy/php-looking-glass/pulls)
[![Donasi via PayPal](https://img.shields.io/badge/PayPal-donate-orange)](https://www.paypal.me/alsyundawy)
[![Sponsor via GitHub](https://img.shields.io/badge/GitHub-sponsor-orange)](https://github.com/sponsors/alsyundawy)
[![GitHub Stars](https://img.shields.io/github/stars/alsyundawy/php-looking-glass?style=social)](https://github.com/alsyundawy/php-looking-glass/stargazers)
[![GitHub Forks](https://img.shields.io/github/forks/alsyundawy/php-looking-glass?style=social)](https://github.com/alsyundawy/php-looking-glass/network/members)
[![GitHub Contributors](https://img.shields.io/github/contributors/alsyundawy/php-looking-glass?style=social)](https://github.com/alsyundawy/php-looking-glass/graphs/contributors)

## Statistik Bintang

<a href="https://star-history.com/#alsyundawy/php-looking-glass&Date">
 <picture>
   <source media="(prefers-color-scheme: dark)" srcset="https://api.star-history.com/chart?repos=alsyundawy/php-looking-glass&type=Date&theme=dark" />
   <source media="(prefers-color-scheme: light)" srcset="https://api.star-history.com/chart?repos=alsyundawy/php-looking-glass&type=Date" />
   <img alt="Star History Chart" src="https://api.star-history.com/chart?repos=alsyundawy/php-looking-glass&type=Date" />
 </picture>
</a>

**Sebuah alat Looking Glass PHP yang profesional, ringan, dan terdiri dari satu file, dirancang untuk diagnostik jaringan. Sepenuhnya kompatibel dengan IPv4 dan IPv6, dilengkapi antarmuka modern yang responsif (Mode Gelap/Terang) serta memanfaatkan utilitas sistem standar.**

> 📦 **[`GitHub Releases (v1.1.4)`](https://github.com/alsyundawy/php-looking-glass/releases/tag/1.1.4)** &nbsp;|&nbsp;
> 📘 **[`DocNote (Audit 30-Pilar)`](DOCNOTE.md)** &nbsp;|&nbsp;
> 📜 **[`Changelog`](CHANGELOG.md)** &nbsp;|&nbsp;
> 🔒 **[`Kebijakan Keamanan`](SECURITY.md)**

### Tampilan Antarmuka

#### Versi 1.1.4 (Terbaru)

![looking-glass](php-looking-glass-v1.0.9.png)

#### Versi 1.0.8

![looking-glass](php-looking-glass.png)

## Fitur

| Kategori                   | Detail                                                                                            |
| -------------------------- | ------------------------------------------------------------------------------------------------- |
| 🌐 **Diagnostik Jaringan** | Ping (ICMP), Traceroute, MTR, Host, Pencarian WHOIS, DNS Lookup (A/AAAA/NS/MX/SOA/TXT)            |
| ⚡ **Pengujian Performa**  | Iperf3 (TCP/UDP/Reverse), Uji unduhan file biner yang dapat dikustomisasi                         |
| 🎨 **Antarmuka Modern**    | Responsif penuh (Mobile hingga 4K), Toggle mode Gelap/Terang, Deteksi IP klien real-time          |
| 🔒 **Keamanan**            | Perlindungan CSRF, `proc_open()` argv (tanpa interpolasi shell), header CSP, validasi input ketat |
| 🚀 **Mudah Dipasang**      | Satu file PHP · Tanpa database · Tanpa Composer · PHP 8.1+                                        |

## Persyaratan

- **PHP**: Versi 8.1 atau lebih tinggi (sangat disarankan runtime ter-patch **8.2.35+ / 8.3.36+ / 8.4.27+ / 8.5.12+** untuk mitigasi PHP2Shell CVE-2026-109618 & CVE-2026-109619).
- **Ekstensi PHP**: `filter` dan `json` (wajib), `mbstring` (direkomendasikan untuk operasi string multibyte).
- **Fungsi PHP**: Fungsi-fungsi berikut tidak boleh dinonaktifkan pada `disable_functions` di `php.ini`:
  - `proc_open`, `proc_get_status`, `proc_close`, `proc_terminate`
  - `stream_get_contents`, `stream_select`
  - `fread`, `fclose`
- **Web Server**: Nginx, Apache, Caddy, atau web server apa pun yang mendukung PHP.
- **Utilitas Sistem**: Pengguna web server harus dapat menjalankan perintah berikut:
  - `ping` (utilitas ping ICMP)
  - `traceroute` (diagnostik jalur rute)
  - `mtr` (My Traceroute)
  - `iperf3` (utilitas pengujian performa)
  - `whois` (pencarian WHOIS domain/IP)
  - `dig` atau `host` (utilitas pencarian DNS, biasanya bagian dari paket `bind-utils` atau `dnsutils`)

---

## Panduan Instalasi

### 1. Instal Dependensi Sistem melalui Terminal

**Debian/Ubuntu:**

```bash
sudo apt-get update
sudo apt-get install php-cli php-fpm php-json php-common php-mbstring php-xml ping traceroute mtr-tiny iperf3 dnsutils whois -y
```

**CentOS/RHEL/AlmaLinux:**

```bash
sudo dnf install php-cli php-fpm php-json php-common php-mbstring php-xml iputils traceroute mtr iperf3 bind-utils whois -y
```

### 2. Pemasangan

Unduh [`lg-github-1.1.4.php`](lg-github-1.1.4.php) (salinan rilis identik byte-for-byte dari `index.php`), ubah nama menjadi `index.php`, lalu unggah ke direktori publik web server Anda (misalnya `/var/www/html/lg/`) bersama `lg-logo.webp`, `hero-lg.webp`, favicon, `site.webmanifest`, serta halaman error (`400.html`–`504.html`).

Untuk pengembangan lokal (FlyEnv / virtual host), salin `.env.example` menjadi `.env` (di-gitignore) dan arahkan `APP_URL` / `LOCALHOST_URL` ke `https://alsyundawy.test`. Alternatifnya, jalankan pratinjau lokal dengan server bawaan PHP:

```bash
php -S 127.0.0.1:8080 index.php
```

### 3. Konfigurasi Web Server

Untuk memastikan performa, keamanan, dan fungsionalitas yang optimal (terutama untuk unduhan besar dan pengujian yang berjalan lama seperti MTR), silakan gunakan konfigurasi berikut.

#### Opsi A: Nginx + PHP-FPM

Buat server block baru atau ubah yang sudah ada. Konfigurasi ini mencakup **kompresi Gzip**, **Timeout yang Diperpanjang**, **Header Keamanan**, dan **dukungan IPv6**.

```nginx
server {
    # Mendengarkan port 80 untuk IPv4 dan IPv6
    listen 80;
    listen [::]:80;

    server_name lg.yourdomain.com;
    root /var/www/html/lg;
    index index.php;

    # =========================================================================
    # PERFORMA & TIMEOUT
    # =========================================================================
    # Izinkan upload/download file besar (Penting untuk Speedtest/Uji Unduhan)
    client_max_body_size 4096M;

    # Timeout diperpanjang untuk proses yang berjalan lama (MTR, Traceroute)
    client_header_timeout 86400;
    client_body_timeout 86400;
    fastcgi_read_timeout 86400;
    proxy_read_timeout 86400;

    # =========================================================================
    # HEADER & PENGATURAN KEAMANAN
    # =========================================================================
    server_tokens off;      # Sembunyikan versi Nginx
    autoindex off;          # Nonaktifkan daftar direktori
    http2 on;               # Aktifkan HTTP/2 untuk performa lebih baik

    # Header keamanan
    add_header Vary Accept-Encoding;
    proxy_hide_header Vary;

    # =========================================================================
    # HALAMAN ERROR KUSTOM
    # =========================================================================
    error_page 400 /400.html;
    error_page 401 /401.html;
    error_page 403 /403.html;
    error_page 404 /404.html;
    error_page 500 /500.html;
    error_page 502 /502.html;
    error_page 503 /503.html;
    error_page 504 /504.html;

    # =========================================================================
    # KOMPRESI GZIP
    # =========================================================================
    gzip on;
    gzip_static on;
    gzip_disable "MSIE [1-6]\.(?!.*SV1)";
    gzip_http_version 1.1;
    gzip_min_length 1100;
    gzip_vary on;
    gzip_comp_level 7;
    gzip_proxied any;
    gzip_buffers 128 4k;
    gzip_types
        text/css
        text/javascript
        text/plain
        text/xml
        application/x-javascript
        application/javascript
        application/json
        application/vnd.ms-fontobject
        application/x-font-opentype
        application/x-font-truetype
        application/x-font-ttf
        application/xml
        application/font-woff
        application/atom+xml
        application/rss+xml
        application/x-web-app-manifest+json
        application/xhtml+xml
        font/eot
        font/opentype
        font/otf
        image/svg+xml
        image/vnd.microsoft.icon
        image/bmp
        image/png
        image/gif
        image/jpeg
        image/jpg
        image/webp
        image/x-icon
        text/x-component;

    # =========================================================================
    # BLOK LOKASI
    # =========================================================================
    location / {
        try_files $uri $uri/ =404;
    }

    location ~ \.php$ {
        include snippets/fastcgi-php.conf;
        # Sesuaikan path socket dengan versi PHP Anda (misal: php8.4-fpm.sock atau php8.5-fpm.sock)
        fastcgi_pass unix:/run/php/php8.4-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
        include fastcgi_params;
    }

    # Tolak akses ke file tersembunyi (misal: .htaccess, .git)
    location ~ /\.ht {
        deny all;
    }
}
```

#### Opsi B: Apache + PHP

Pastikan `mod_rewrite`, `mod_deflate`, `mod_headers`, dan `mod_http2` sudah diaktifkan.

```apache
<VirtualHost *:80>
    ServerName lg.yourdomain.com
    DocumentRoot /var/www/html/lg

    # =========================================================================
    # PROTOKOL & KEAMANAN
    # =========================================================================
    # Aktifkan HTTP/2 (Memerlukan mod_http2)
    Protocols h2 http/1.1

    # Sembunyikan versi dan tanda tangan Apache
    ServerTokens Prod
    ServerSignature Off

    # =========================================================================
    # PERFORMA & TIMEOUT
    # =========================================================================
    # Izinkan upload/download besar (4096M = 4294967296 bytes)
    LimitRequestBody 4294967296

    # Timeout diperpanjang untuk pengujian yang berjalan lama (MTR/Traceroute)
    # Direktif TimeOut pada Apache (dalam detik)
    TimeOut 86400

    <Directory /var/www/html/lg>
        Options -Indexes +FollowSymLinks
        AllowOverride All
        Require all granted
    </Directory>

    # =========================================================================
    # HALAMAN ERROR KUSTOM
    # =========================================================================
    ErrorDocument 400 /400.html
    ErrorDocument 401 /401.html
    ErrorDocument 403 /403.html
    ErrorDocument 404 /404.html
    ErrorDocument 500 /500.html
    ErrorDocument 502 /502.html
    ErrorDocument 503 /503.html
    ErrorDocument 504 /504.html

    # =========================================================================
    # HEADER
    # =========================================================================
    <IfModule mod_headers.c>
        Header append Vary Accept-Encoding
    </IfModule>

    # =========================================================================
    # KOMPRESI GZIP (mod_deflate)
    # =========================================================================
    <IfModule mod_deflate.c>
        AddOutputFilterByType DEFLATE text/css text/javascript text/plain text/xml
        AddOutputFilterByType DEFLATE application/x-javascript application/javascript application/json
        AddOutputFilterByType DEFLATE application/vnd.ms-fontobject application/x-font-opentype application/x-font-truetype
        AddOutputFilterByType DEFLATE application/x-font-ttf application/xml application/font-woff
        AddOutputFilterByType DEFLATE application/atom+xml application/rss+xml application/x-web-app-manifest+json application/xhtml+xml
        AddOutputFilterByType DEFLATE font/eot font/opentype font/otf
        AddOutputFilterByType DEFLATE image/svg+xml image/vnd.microsoft.icon image/bmp image/x-icon
    </IfModule>
</VirtualHost>
```

### 4. Instalasi SSL (Certbot)

Amankan Looking Glass Anda dengan HTTPS menggunakan Let's Encrypt.

**Instal Certbot:**

_Debian/Ubuntu:_

```bash
sudo apt-get install certbot python3-certbot-nginx python3-certbot-apache -y
```

_CentOS/RHEL:_

```bash
sudo dnf install certbot python3-certbot-nginx python3-certbot-apache -y
```

**Jalankan Certbot:**

_Untuk Nginx:_

```bash
sudo certbot --nginx -d lg.yourdomain.com
```

_Untuk Apache:_

```bash
sudo certbot --apache -d lg.yourdomain.com
```

Ikuti instruksi di layar untuk mengonfigurasi SSL secara otomatis.

### 5. Konfigurasi PHP (`php.ini`)

Pastikan fungsi-fungsi berikut **TIDAK** dinonaktifkan dalam file `php.ini` Anda (direktif `disable_functions`):

- `proc_open`
- `proc_get_status`
- `proc_close`
- `stream_get_contents`

Contoh:

```ini
disable_functions = passthru,shell_exec,system,popen,parse_ini_file,show_source
; hapus proc_open, proc_close, dll. dari daftar
```

### 6. Optimasi Performa PHP

Untuk memastikan kelancaran pengujian jaringan (terutama ukuran unduhan yang ditentukan dan traceroute yang panjang), tambahkan atau ubah baris berikut di konfigurasi `php.ini` atau pool FPM Anda:

```ini
; Tingkatkan waktu eksekusi untuk pengujian yang lama (MTR/Traceroute)
max_execution_time = 300
max_input_time = 300

; Pastikan memori cukup untuk penanganan data besar
memory_limit = 256M

; Nonaktifkan output buffering untuk hasil real-time (opsional tapi disarankan)
output_buffering = Off
zlib.output_compression = Off

; Pengerasan keamanan (OWASP A02:2025 & mitigasi PHP2Shell CVE-2026-109619)
expose_php = Off
session.upload_progress.enabled = 0

; Pengaturan PHP_INI_SYSTEM yang direkomendasikan (tidak dapat diubah lewat ini_set() saat runtime)
realpath_cache_size = 8192k
realpath_cache_ttl = 1200
opcache.enable = 1
opcache.memory_consumption = 128
opcache.max_accelerated_files = 30000
opcache.interned_strings_buffer = 32
opcache.validate_timestamps = 0
opcache.revalidate_freq = 60
```

---

## Konfigurasi Layanan (Iperf3)

Untuk menjaga server Iperf3 tetap berjalan di latar belakang sebagai layanan, buat file unit systemd.

1. **Buat file layanan:**

   ```bash
    sudo nano /etc/systemd/system/iperf3.service
   ```

2. **Tambahkan konten berikut:**

   ```ini
    [Unit]
    Description=Iperf3 Server Service
    After=network.target

    [Service]
    Type=simple
    User=nobody
    ExecStart=/usr/bin/iperf3 -s -p 5201
    Restart=always
    RestartSec=3

    [Install]
    WantedBy=multi-user.target
   ```

3. **Mulai dan aktifkan layanan:**

   ```bash
    sudo systemctl daemon-reload
    sudo systemctl start iperf3
    sudo systemctl enable iperf3
   ```

---

## Konfigurasi Firewall

Anda perlu mengizinkan lalu lintas pada port **80** (HTTP), **443** (HTTPS), dan **5201** (Iperf3).

### Opsi A: UFW (Ubuntu/Debian)

```bash
sudo ufw allow 80/tcp
sudo ufw allow 443/tcp
sudo ufw allow 5201/tcp
sudo ufw reload
```

### Opsi B: Firewalld (CentOS/RHEL/AlmaLinux)

```bash
sudo firewall-cmd --permanent --add-service=http
sudo firewall-cmd --permanent --add-service=https
sudo firewall-cmd --permanent --add-port=5201/tcp
sudo firewall-cmd --reload
```

### Opsi C: Iptables

```bash
sudo iptables -A INPUT -p tcp --dport 80 -j ACCEPT
sudo iptables -A INPUT -p tcp --dport 443 -j ACCEPT
sudo iptables -A INPUT -p tcp --dport 5201 -j ACCEPT
sudo service iptables save
```

---

## Konfigurasi

Buka `index.php` di editor teks dan sesuaikan bagian-bagian berikut agar sesuai dengan detail server dan organisasi Anda.

### 1. Konfigurasi Utama (Wajib)

Temukan bagian `// Hardcoded Looking Glass Tools Configuration` (~baris 910) dan perbarui nilainya:

```php
// Hardcoded Looking Glass Tools Configuration
$ipv4 = 'lg.yourdomain.com';               // Alamat IPv4 server atau hostname Anda
$ipv6 = 'lg.yourdomain.com';               // Alamat IPv6 server atau hostname Anda (kosongkan '' jika tidak tersedia)
$siteName = 'LOOKING GLASS NETWORK TOOLS'; // Nama situs/perusahaan Anda
$defaultUrl = 'https://lg.yourdomain.com';
$siteUrl = $defaultUrl;                    // URL Looking Glass Anda
$serverLocation = 'JAKARTA - INDONESIA';   // Lokasi server Anda

// Keamanan: biarkan false pada node publik untuk memblokir target IP privat/loopback/link-local
$allowPrivateTargets = false;

// Flag penonaktifan tool. Biarkan false untuk mengaktifkan tab UI.
$ping = false;
$traceroute = false;
$mtr = false;
$host_cmd = false;

// Port Iperf
$iperfport = '5201';                       // Port Iperf3 (default: 5201)

// File uji
$testFiles = ['250MB', '500MB', '1GB'];    // Ukuran file uji unduhan (fallback dinamis dibatasi 2048 MB)
```

### 2. Informasi Kontak Header

Temukan bagian `<header class="header">` (~baris 2047) dan perbarui detail kontak:

| Item           | Yang perlu diubah                                         |
| -------------- | --------------------------------------------------------- |
| Nomor telepon  | `+62-812-6969-6969` (muncul di header desktop dan mobile) |
| Alamat email   | `info@alsyundawy.com` (tautan mailto)                     |
| Nomor WhatsApp | `628126969696` di tautan `wa.me/` _(hanya angka)_         |
| URL Website    | `https://www.alsyundawy.com`                              |

### 3. Tautan Navigasi

Temukan bagian `<nav class="main-nav">` (~baris 2085) dan perbarui tautan:

| Item            | Yang perlu diubah                             |
| --------------- | --------------------------------------------- |
| Tautan WhatsApp | `https://wa.me/628126969696` _(hanya angka)_  |
| Tautan Telegram | `https://t.me/alsyundawy`                     |
| Tautan GitHub   | `https://github.com/alsyundawy`               |
| Tautan Website  | `https://www.alsyundawy.com`                  |
| Email Kontak    | `mailto:info@alsyundawy.com`                  |

### 4. Data Terstruktur JSON-LD (SEO)

Temukan bagian `JSON-LD via json_encode()` (~baris 1500) dan perbarui data organisasi:

| Item            | Yang perlu diubah                                                                 |
| --------------- | --------------------------------------------------------------------------------- |
| Nama organisasi | `ALSYUNDAWY IT SOLUTION` (muncul di `$appSchema`, `$websiteSchema`, `$orgSchema`) |
| URL organisasi  | `https://alsyundawy.com`                                                          |
| Nomor telepon   | `+62-812-6969-6969`                                                               |
| Email NOC       | `noc@alsyundawy.com`                                                              |
| Email Abuse     | `abuse@alsyundawy.com`                                                            |
| Nomor AS        | `AS696969` dan `696969` (muncul di URL PeeringDB, BGP.tools dan identifier)       |
| Alamat kantor   | Alamat pos lengkap di `$orgSchema`                                                |
| URL Logo        | `https://alsyundawy.com/logo.png`                                                 |

### 5. Footer

Temukan bagian `<footer class="site-footer">` (~baris 2424) dan perbarui:

| Item            | Yang perlu diubah                                                                                   |
| --------------- | --------------------------------------------------------------------------------------------------- |
| Nama perusahaan | `ALSYUNDAWY IT SOLUTION`                                                                            |
| Nomor AS        | `AS696969` (di teks hak cipta dan tautan info)                                                      |
| Kredit desainer | `HARRY DERTIN SUTISNA ALSYUNDAWY`                                                                   |
| Tautan info     | URL RIPESTAT, HE.NET, BGP.Tools, ROBTEX, PEERINGDB, IPinfo, ASRank (ganti `696969` dengan ASN Anda) |

### 6. Tautan Media Sosial

Temukan bagian `<div class="social-links">` di footer (~baris 2448) dan perbarui semua URL media sosial:

| Platform  | URL yang perlu diubah                                             |
| --------- | ----------------------------------------------------------------- |
| GitHub    | `https://github.com/alsyundawy`                                   |
| LinkedIn  | `https://linkedin.com/in/alsyundawy`                              |
| Twitter/X | `https://twitter.com/alsyundawy`                                  |
| Facebook  | `https://facebook.com/alsyundawy`                                 |
| Instagram | `https://instagram.com/harry.ds.alsyundawy`                       |
| YouTube   | `https://youtube.com/alsyundawy`                                  |
| TikTok    | `https://tiktok.com/alsyundawy`                                   |
| Threads   | `https://threads.net/alsyundawy`                                  |
| Discord   | `https://discord.gg/alsyundawy`                                   |
| Telegram  | `https://t.me/alsyundawy`                                         |
| WhatsApp  | `https://wa.me/628126969696` _(hanya angka — tanpa `+` atau `-`)_ |

## Kustomisasi Gambar dan Logo

Anda dapat menyesuaikan logo dan gambar latar belakang dengan mengganti file berikut di direktori yang sama dengan skrip:

1. **Logo**: `lg-logo.webp` (Tinggi yang disarankan: ~36px)
2. **Latar Belakang**: `hero-lg.webp` (Latar belakang untuk header, disarankan format webp terkompresi)

Pastikan file-file ini dapat diakses oleh pengguna web server.

### Membuat File Dummy untuk Uji Unduhan

Anda dapat membuat file dummy untuk uji kecepatan unduhan menggunakan perintah `dd` di terminal. Navigasi ke direktori web server Anda (misal: `/var/www/html/lg/`) dan jalankan:

**File 250MB:**

```bash
dd if=/dev/zero of=250MB.bin bs=1M count=250 status=progress
```

**File 500MB:**

```bash
dd if=/dev/zero of=500MB.bin bs=1M count=500 status=progress
```

**File 1GB:**

```bash
dd if=/dev/zero of=1GB.bin bs=1M count=1024 status=progress
```

> **Catatan:** Pastikan nama file sesuai dengan nilai pada array konfigurasi `$testFiles` di skrip PHP.

## Pemecahan Masalah

### 1. Error 404 Not Found

- **Nginx**: Pastikan direktif `try_files` ada di blok lokasi Anda.
- **Apache**: Pastikan `mod_rewrite` diaktifkan dan dukungan `.htaccess` aktif (`AllowOverride All`).

### 2. Error 500 Internal Server Error

- Periksa log error web server (`/var/log/nginx/error.log` atau `/var/log/apache2/error.log`).
- Pastikan semua ekstensi PHP yang diperlukan sudah terinstal.
- Periksa izin akses: Pengguna web server (`www-data` atau `apache`) harus memiliki akses baca ke skrip.

### 3. "Command not found" atau Output Kosong

- Verifikasi bahwa `ping`, `traceroute`, `mtr`, `whois`, `dig`, dan lainnya sudah terinstal (`which ping`).
- Periksa `php.ini` untuk memastikan `proc_open` dan `proc_get_status` TIDAK ada di `disable_functions`.

### 4. Iperf3 Connection Refused

- Pastikan layanan Iperf3 berjalan: `sudo systemctl status iperf3`.
- Periksa pengaturan firewall untuk memastikan port 5201 terbuka.
- Verifikasi IP server pada konfigurasi PHP sesuai dengan IP publik Anda yang sebenarnya.

---

## Catatan Perubahan

### v1.1.4 — 2026-12-29 🚀 CSP Nonce, Pengerasan SSRF/Unduhan, Core Web Vitals & WCAG 2.2 AA/AAA

- **[Keamanan]** Mengganti `'unsafe-inline'` pada `script-src` dengan nonce kriptografis CSP per-permintaan; mengaktifkan `upgrade-insecure-requests` secara kondisional khusus HTTPS agar akses HTTP localhost/LAN tidak rusak.
- **[Keamanan]** Memperbaiki celah bypass prefiks direktori `realpath()` pada handler unduhan (`DIRECTORY_SEPARATOR`), menerapkan allowlist ekstensi ketat (`bin`, `zip`, `dat`, `test`, `img`, `iso`), sanitasi nama berkas `Content-Disposition`, serta membatasi stream dinamis maksimum `2048 MB` dengan penjaga overflow `PHP_INT_MAX`.
- **[Keamanan]** Memperkeras `validateHost()` untuk menolak prefiks opsi `-` serta target IP privat/loopback/link-local/reserved kecuali `$allowPrivateTargets = true` (mitigasi SSRF OWASP A01:2025).
- **[Keamanan]** Memperkeras `isHttpsRequest()` dengan `json_decode()` untuk `CF-Visitor` Cloudflare dan regex token RFC 7239 `Forwarded: proto=https`; menambahkan header `Cross-Origin-Opener-Policy: same-origin` dan `header_remove('X-Powered-By')`.
- **[Keamanan]** Memperbaiki race condition `Content-Type` POST untuk respons error AJAX (`whois`, `dnslookup`) dan menambahkan `session_write_close()` sebelum proses `proc_open()` berdurasi lama.
- **[Performa & CWV]** Menghapus stylesheet PureCSS yang tidak terpakai, font Google Montserrat/Roboto yang tidak digunakan, preconnect `cdnjs.cloudflare.com` yang mati, dan aturan CSS `.btn-green` mati; menambahkan preload `hero-lg.webp`, menghapus `loading="lazy"` dari logo header above-the-fold, menambahkan atribut `width`/`height` eksplisit, serta menghentikan layout thrashing per-chunk saat streaming output.
- **[SEO 2026]** Memperbaiki double-escaping `$metaDescription`, menyematkan `APP_UPDATED` ke JSON-LD `dateModified`, memperbaiki URL `screenshot` ke `php-looking-glass.png`, menghapus `SearchAction` yang tidak dipakai, menyesuaikan dimensi `og:image` (`1134×909`), menambahkan `x-default` hreflang, menggunakan path relatif untuk favicon/manifest, dan menyelaraskan `<meta name="referrer">` dengan header HTTP `Referrer-Policy`.
- **[A11y & Responsif]** Menambahkan `role="tablist"` / `role="presentation"`, `aria-live="polite"`, `role="alert"`, `aria-pressed`, `aria-expanded`, skip-link, `:focus-visible`, `scroll-margin-top`, dan `prefers-reduced-motion`; menaikkan hierarki heading (`h1` → `h2` → `h3`), menggelapkan gradasi tombol/badge/header agar kontras ≥ 4.5:1 AA, menetapkan `16px` input mobile anti auto-zoom iOS, target sentuh `44px`, breakpoint 4K, dan pengerasan seluruh 8 halaman error (`400.html`–`504.html`).
- **[Kompatibilitas]** Menambahkan router aset statis `cli-server` yang aman serta deteksi flag native Darwin/BSD untuk `ping`/`ping6`/`traceroute`/`traceroute6`; menghapus panggilan runtime `@ini_set()` yang tidak efektif untuk direktif `PHP_INI_SYSTEM`.
- **[Dokumentasi & Paritas]** Memperbarui `README.md`, `README-ID.md`, `CHANGELOG.md`, `DOCNOTE.md`, `SECURITY.md`, `site.webmanifest`, dan konfigurasi linter; menambahkan `.env.example` (meng-gitignore `.env` untuk `https://alsyundawy.test`); mengekspor rilis identik byte-for-byte `lg-github-1.1.4.php`.
- **[Dependensi, Streaming & CI]** Memperbarui CDN (`bootstrap@5.3.9`, `@fortawesome/fontawesome-free@7.3.1`, `jquery@4.1.0`) dengan hash SRI SHA-384 terverifikasi dan ikon FA7 kanonik (`fa-solid` + `fa-fw`); mengoptimalkan Bootstrap (`data-bs-theme`, Tooltip pada `#themeToggle`/`#scrollToTop`, `spinner-border-sm` saat berjalan, aktivasi tab hash) dan jQuery 4.1.0 (satu IIFE `.lg` terkonsolidasi, `prefers-reduced-motion`, `Ctrl/Cmd+Enter`/`Esc`) tanpa mengubah tampilan asli; menerapkan streaming real-time tahan-proxy (`stream_init`/`stream_poll`/`stream_stop` terikat session, file temp `chmod 0600`, stop instan via `Reset`/`Esc`, tetap kompatibel dengan `POST` langsung); memperbaiki seluruh error Psalm `6.20.1` serta mengganti `devskim.yml` dengan `trivy.yml` (`version: v0.77.0`).

---

### v1.1.3 — 2026-10-26 (Terverifikasi 2026-11-01) 🚀 Pengerasan Produksi, Pertahanan PHP2Shell & TLS 2026

- **[Keamanan]** Deteksi TLS Multi-Proxy Komprehensif pada `isHttpsRequest()` yang mendukung rantai `X-Forwarded-Proto` dipisah koma (`https, http`), `HTTP_X_FORWARDED_SSL`, `HTTP_FRONT_END_HTTPS`, JSON Cloudflare `CF-Visitor`, dan RFC 7239 `Forwarded: proto=https`.
- **[Keamanan]** Peningkatan HSTS ke standar 2 tahun OWASP 2026 (`max-age=63072000; includeSubDomains; preload`), CSP `upgrade-insecure-requests`, dan `X-Permitted-Cross-Domain-Policies: none`.
- **[Keamanan]** Mitigasi proaktif PHP2Shell (CVE-2026-109619): penonaktifan eksplisit `session.upload_progress.enabled` saat booting untuk mengeliminasi celah Use-After-Free pada modul core PHP.
- **[Keamanan]** Pengerasan keamanan sesi dengan regenerasi ID sesi proaktif (`session_regenerate_id(true)`) guna memitigasi risiko fiksasi sesi (CWE-384).
- **[Keamanan]** Pengerasan unduhan berkas benchmark dengan memblokir seluruh permintaan dotfile tersembunyi (`str_starts_with($requestedFile, '.')`).
- **[UI/UX]** Adaptasi tata letak edge-to-edge punch-hole Xiaomi Redmi & POCO menggunakan `viewport-fit=cover` dan CSS safe-area insets 4-arah (`env(safe-area-inset-*)`).
- **[UI/UX]** Pembatasan tabel mobile sub-400px dengan `table-layout: fixed`, `word-break: break-word`, dan `overflow-wrap: anywhere` pada breakpoint mobile (320px–392px).
- **[A11y]** Palet warna global bersertifikasi WCAG 2.2 AA/AAA: Mode Gelap `--color-primary` `#58a6ff` (8.25:1 AAA) dan Mode Terang `#004499` (8.6:1 AAA).
- **[SEO]** Paket metadata SEO 2026: Schema.org JSON-LD dinamis, meta tag `theme-color` sistem adaptif untuk mode terang (`#0f172a`) dan gelap (`#020617`), serta meta tag kapabilitas web app mobile.
- **[Kualitas]** Terverifikasi audit kode 14-Pilar; 100% lolos bersih pada PHP lint (`php -l`), PHP_CodeSniffer (PSR-12), PHPStan (Level Max), Psalm (Level 1, 99.8974% inferensi tipe), dan PHP-CS-Fixer.
- **[Paritas]** Paritas 100% byte-for-byte antara `index.php` dan file distribusi mandiri `lg-github-1.1.3.php`.

---

### v1.1.2 — 2026-09-27 🚀 Optimasi Komprehensif & Pengerasan

- **[UI/UX]** Menambahkan `overflow-x: clip` dan `-webkit-text-size-adjust: 100%` pada `html, body` guna mencegah pergeseran scroll horizontal dan inflasi ukuran font browser mobile pada layar sempit (360px–390px, Redmi/POCO HyperOS).
- **[UI/UX]** Menstandardisasi tinggi viewport dinamis `.wrapper` dengan peningkatan progresif `min-height: 100vh; min-height: 100dvh;` yang mulus menangani transisi bilah alamat mobile.
- **[UI/UX]** Menambahkan `min-width: 0` pada elemen flex (`.nav-item`, `.test-form .form-group`, `.info-card`) untuk menghilangkan terpotongnya konten secara horizontal.
- **[A11y]** Meningkatkan semantik WAI-ARIA tab: `role="tablist"` pada navigasi tab, `role="presentation"` pada pembungkus item, `role="tab"`, `aria-controls`, dan `aria-selected` pada tombol, serta `role="tabpanel"` dan `aria-labelledby` pada panel tab.
- **[Keamanan]** Memperkuat validasi token CSRF dengan type guard ketat `is_string($_SESSION['csrf'])` sebelum `hash_equals()`.
- **[Keamanan]** Pengetikan ketat `runProcess()` dengan array argv `list<string>` yang langsung diteruskan ke `proc_open()`; sanitasi `sanitizeOutput(mixed $output)` yang mendukung `Stringable`, skalar, dan null tanpa konversi tipe ilegal.
- **[Keamanan]** Pemisahan bersih antara kanonikal URL mentah `$siteUrlBase` untuk skema JSON-LD dan `$siteUrlSafe` yang di-escape HTML untuk tag meta.
- **[Kualitas]** 100% lolos bersih pada sintaks PHP 8.1+ (`php -l`), PHP_CodeSniffer (`phpcs` PSR-12), PHPStan (Level Max), Psalm (errorLevel 1), dan PHP-CS-Fixer dry-run.
- **[Dokumentasi]** Menambahkan spanduk visual repositori `assets/php-looking-glass-banner.jpg`, spanduk pengelola `assets/alsyundawy-banner.png`, catatan arsitektur mendalam `DOCNOTE.md`, serta sinkronisasi penuh file rilis mandiri `lg-github-1.1.2.php`.

---

### v1.1.1-FIX — 2026-08-07 🛠️ Penyimpanan & Dukungan Unduhan Berkas Nyata

- **[Fitur]** Menambahkan dukungan streaming berkas fisik benchmark (`.bin`, `.zip`, `.dat`, `.test`, `.img`, `.iso`) langsung dari direktori root skrip jika tersedia, dengan fallback otomatis ke generator stream dinamis on-the-fly.
- **[Keamanan]** Sanitasi ketat nama berkas yang diminta menggunakan `basename()` dan verifikasi pembatasan direktori prefix melalui `realpath()`, secara eksplisit mencegah path traversal dan memblokir ekstensi berkas sensitif (`php`, `env`, `git`, `htaccess`, `yml`, `json`, `sh`).
- **[Fitur]** Integrasi deteksi otomatis dan panduan perbaikan untuk kendala perizinan raw socket / ping (`Operation not permitted`, `SOCK_RAW`, `cap_net_raw`) lengkap dengan perintah siap pakai (`setcap`, `chmod u+s`, `sysctl`).
- **[Refaktorisasi]** Sentralisasi header HTTP berulang dan pembatas terminal ke dalam konstanta terdedikasi (`HEADER_NO_CACHE`, `HEADER_NO_ACCEL_BUFFERING`, `HEADER_NO_ENCODING`, `TERMINAL_SEPARATOR`).

---

### v1.1.1 — 2026-07-31 🔒 Keamanan & Refaktorisasi

- **[Keamanan]** Menerapkan `sanitize_output()` pada `$config['title']` pada judul kartu uji unduhan (mitigasi XSS defence-in-depth).
- **[Keamanan]** Menerapkan `sanitize_output()` pada `$csrf_token` pada input tersembunyi CSRF (mitigasi XSS defence-in-depth).
- **[Perbaikan]** Memperbaiki bug double-escaping pada `$submitLabel`: memindahkan `sanitize_output()` dari penugasan string ke titik echo.
- **[Perbaikan]** Memperbarui ikon Font Awesome 6 yang usang: `fa-phone-alt` → `fa-phone`, `fa-shield-alt` → `fa-shield-halved`, `fa-tachometer-alt` → `fa-gauge-high`.
- **[Perbaikan]** Memperketat tipe `$serverLocation` pada spanduk streaming POST menggunakan `trim((string) $serverLocation)` untuk keamanan tipe eksplisit.
- **[Dokumentasi]** Memperbarui konstanta `APP_VERSION` menjadi `1.1.1`, tanggal rilis `2026-07-31`, serta memperbarui docblock dan berkas dokumentasi.

---

### v1.1.0-FIX — 2026-07-29 🛠️ Pemeliharaan & Kepatuhan Pemindai

- **[Perbaikan]** Memperbaiki izin keamanan tingkat atas workflow Checkov `CKV2_GHA_1` pada `devskim.yml` dan `codeql.yml`.
- **[Perbaikan]** Memperbaiki DevSkim `DS137138` (skema URL HTTP pada `parse_url`) dan `DS162092` (artefak string `localhost`).
- **[Keamanan]** Memperbarui kerentanan Grype Super-Linter GitHub Action ke `@v8.3.1`.
- **[Keamanan]** Menambahkan atribut Subresource Integrity (`integrity="sha384-..."`) dan `crossorigin="anonymous"` pada semua sumber daya CDN CSS dan JS (PureCSS, Bootstrap, FontAwesome, jQuery, Bootstrap JS).
- **[Perbaikan]** Memperbaiki tag meta deskripsi dan kata kunci djlint `H030` & `H031` pada halaman error `400.html` hingga `504.html`.
- **[Perbaikan]** Menambahkan properti CSS standar `background-clip: text;` berdampingan dengan `-webkit-background-clip: text;` pada halaman error.
- **[Perbaikan]** Memperbaiki duplikasi kode JSCPD dengan merefaktur kartu tes unduhan dan formulir tes ke dalam loop terpadu.
- **[Perbaikan]** Memperbaiki resolusi tautan relatif lychee pada halaman error HTML menggunakan `./`.
- **[Perbaikan]** Memperbaiki spasi header PHPCS, spasi titik dua struktur kontrol, dan indentasi pada `index.php`.
- **[Perbaikan]** Memperbaiki tipe asersi Psalm, pemeriksaan boolean `!empty`, verifikasi status sesi, dan penanganan tipe superglobal.
- **[Perbaikan]** Memperbaiki validasi skema `dependabot.yml` pada `v8r` dan `yamllint` serta menghapus tanda kutip tidak perlu pada file workflow.
- **[Perbaikan]** Mengubah nama fungsi utilitas `find_binary()` menjadi camelCase `findBinary()` demi kepatuhan pemindai linter.

---

### v1.1.0 — 2026-07-18 🔧 Perbaikan Bug & Keamanan

- **[Perbaikan]** Memperbaiki tautan WhatsApp di footer: mengembalikan format numerasi ilmiah (`wa.me/6.28126969696e+11`) ke format numerik biasa (`wa.me/628126969696`) sesuai spesifikasi API `wa.me`.
- **[Perbaikan]** Memperbarui tautan PeeringDB di footer dari HTTP ke HTTPS.
- **[Perbaikan]** Memperbaiki handler streaming POST: menghapus pembungkus `sanitize_output()` (`htmlspecialchars`) yang tidak tepat pada keluaran terminal teks biasa; enkoding entitas HTML dalam konteks `text/plain` merusak karakter khusus seperti `&`, `<`, `>` pada string `$serverLocation` dan tampilan perintah.
- **[Perbaikan]** Memperbaiki penanganan buffer keluaran di handler streaming POST: mengubah `ob_end_flush()` menjadi `ob_end_clean()` untuk membuang konten yang tersangkut di buffer sebelum memulai aliran proses langsung, mencegah penggalan HTML tidak sengaja terkirim.
- **[Keamanan]** Menambahkan flag `JSON_HEX_TAG | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE` pada semua pemanggilan `json_encode()` untuk JSON-LD inline guna mencegah injeksi tag `</script>` dan memastikan passthrough Unicode yang benar pada blok data terstruktur.
- **[Perbaikan]** Memperbaiki kolom `alternateName` pada JSON-LD: mengganti `$siteNameSafe` (sudah di-escape HTML) dengan `$siteName` mentah; enkoding entitas HTML tidak tepat dalam konteks JSON.
- **[Optimasi]** Mengoptimalkan `opcache.memory_consumption` dari 1024 MB menjadi 128 MB — alokasi 1 GB sebelumnya berlebihan untuk aplikasi PHP satu file dan berpotensi menyebabkan kekurangan sumber daya pada server berbagi atau kontainerisasi.
- **[Dokumentasi]** Meningkatkan dokumentasi inline: menambahkan komentar penjelas pada pemanggilan `ini_set()` sesi yang menjelaskan perannya sebagai fallback kompatibilitas mundur.

---

### v1.0.9 — 2026-07-06 🎨 Peningkatan Antarmuka & Portabilitas

- **[Fitur]** Menambahkan `cdn.jsdelivr.net` ke arahan Content-Security-Policy font-src dan connect-src untuk mengizinkan pemuatan ikon Font Awesome dan bootstrap source maps tanpa pelanggaran CSP.
- **[Fitur]** Menambahkan fungsi helper `find_binary()` untuk mendeteksi lokasi binary utilitas sistem secara dinamis pada path non-standar (misalnya `/usr/local/sbin` untuk `mtr` pada macOS Homebrew).
- **[Antarmuka]** Meningkatkan UI DNS Lookup: setiap jenis record (A, AAAA, NS, MX, SOA, TXT) kini memiliki header kartu bergradasi lembut (_muted-gradient_) dan badge pil berwarna yang berbeda untuk diferensiasi visual yang lebih baik.
- **[Antarmuka]** Membedakan tombol uji unduhan IPv4 dan IPv6 (250MB, 500MB, 1GB) serta tombol Speedtest/Repositori dengan skema warna gradasi lembut (_muted-gradient_) yang unik untuk masing-masing kategori.
- **[Antarmuka]** Mengoptimalkan responsivitas tata letak untuk semua ukuran layar dari 320px hingga 2K; kartu informasi kini bertumpuk secara vertikal pada perangkat tablet/mobile, dan tabel hasil DNS menggunakan pembungkus horizontal agar kolom tidak terpotong.
- **[Antarmuka]** Mendesain ulang tabel hasil WHOIS: kartu elegan dengan header gradasi indigo-teal, kolom nilai dengan font monospace, baris belang (_zebra-striping_), dan penampil data WHOIS mentah (_raw data_) yang dapat diringkas.
- **[Antarmuka]** Lembutkan semua warna gradasi neon/terang pada badge DNS, header kartu DNS, dan tombol uji unduhan agar tetap terlihat berbeda namun tidak menyebabkan kelelahan mata.
- **[Optimasi]** Melakukan minifikasi pada aset CSS dan JavaScript di sisi klien menggunakan clean-css dan terser untuk lingkungan produksi, serta melakukan verifikasi sintaks PHP sebelum dan sesudah proses minifikasi.

---

### v1.0.8 — 2026-07-05 🔧 Optimasi Skrip & Perbaikan Shadowing

- **[Perbaikan]** Memperbaiki konflik shadowing variabel pada inline JavaScript di sisi klien (menyelesaikan variabel duplikat seperti `t`, `e`, `o` dalam fetch response dan event handler) untuk mencegah kebocoran scope dan mengoptimalkan rendering peramban.
- **[Perbaikan]** Memperkuat alat DNS Lookup dengan memvalidasi status peluncuran proses (`$result['started']`) sebelum menjalankan query record, sehingga langsung mengembalikan status HTTP 500 jika binary `dig` tidak terpasang di sistem.
- **[Perbaikan]** Merapikan peringatan gaya lint Markdown (`MD060/table-column-style`) pada tabel di dokumen panduan dengan menambahkan spasi yang tepat di sekitar karakter pipe (`|`).
- **[Perbaikan]** Menghapus pernyataan debug `console.log()` yang tersisa dari blok skrip inline guna memastikan output konsol produksi yang bersih.
- **[Dokumentasi]** Memperbarui dokumentasi persyaratan sistem untuk mencantumkan ekstensi PHP yang diperlukan (filter, json), ekstensi yang direkomendasikan (mbstring), dan fungsi PHP yang wajib aktif (proc_open, stream_select, dll.) untuk mencegah kendala saat pemasangan.
- **[Dokumentasi]** Mengganti widget grafik bintang `starchart.cc` yang bermasalah dengan alternatif yang andal dari `star-history.com` agar grafik jumlah bintang repositori tetap berfungsi.

---

### v1.0.7 — 2026-07-05 🚀 Rilis Versi 1.0.7 & Fitur Baru (Kontribusi oleh [@galiehneh](https://github.com/galiehneh))

- **[Perbaikan]** Memperbaiki tautan WhatsApp di header mobile (`wa.me/628126969696`) untuk menghapus digit ganda yang salah.
- **[Perbaikan]** Memperbaiki tautan WhatsApp di navigasi/footer (`wa.me/628126969696`) agar menggunakan format angka polos tanpa tanda hubung atau simbol (`+/-`) sesuai dengan kebutuhan API `wa.me`.
- **[Perbaikan]** Memperbaiki tautan LinkedIn dengan menambahkan segmen `/in/` yang hilang (`linkedin.com/in/alsyundawy`).
- **[Perbaikan]** Memperbaiki tautan Telegram dengan menggunakan domain yang benar (`t.me/alsyundawy` alih-alih `telegram.org/alsyundawy`).
- **[Keamanan]** Menambahkan validasi status peluncuran proses (`$result['started']`) pada penangan WHOIS sebelum mengakses stdout/stderr, serta mengembalikan kode status HTTP 500 lebih awal jika binary `whois` gagal dijalankan.
- **[Fitur]** Mengganti file fisik speedtest di disk dengan generator stream chunked secara langsung (_on-the-fly_) melalui handler `?download=X`. Generator ini membuat data uji berukuran 250MB, 500MB, dan 1GB secara dinamis menggunakan `str_repeat` untuk menghemat ruang penyimpanan disk.
- **[Fitur]** Memperbarui tautan unduhan pada antarmuka pengguna (UI) agar menggunakan jalur relatif (`?download=...`) alih-alih URL absolut.

---

### v1.0.6 — 2026-07-05 🔧 Perbaikan Bug & Keamanan

> **Pembaruan dianjurkan** — rilis ini memperbaiki bug fungsional yang menyebabkan tampilan output terminal rusak di semua browser.

- **[Fix]** Dihapus `sanitize_output()` (`htmlspecialchars`) dari callback streaming `proc_open`. Output dikirim sebagai `Content-Type: text/plain` dan dirender oleh JavaScript melalui `createTextNode()` yang secara bawaan aman dari XSS. Sebelumnya, double-encoding menyebabkan karakter seperti `<`, `>`, `&` tampil secara literal sebagai `&lt;`, `&gt;`, `&amp;` pada hasil ping/traceroute/mtr/host.
- **[Fix]** Tampilan perintah Iperf3 kini menggunakan variabel `$iperfport` (sebelumnya hardcoded `5201` di 4 lokasi HTML); ubah port sekali di konfigurasi, langsung berlaku di semua tempat.
- **[Fix]** Tautan WhatsApp `wa.me` di footer diperbaiki ke format numerik (`wa.me/628126969696`); format `+62-812-...` dengan tanda hubung sebelumnya tidak diterima oleh API tautan WhatsApp.
- **[Fix]** Tautan `bgp.he.net` di footer ditingkatkan dari HTTP ke HTTPS.
- **[Fix]** Semantik HTML5: elemen `<header class="site-header">` kedua diubah menjadi `<section aria-label="Site hero">` — spesifikasi HTML5 hanya mengizinkan satu elemen `<header>` landmark per konteks seksi.
- **[Fix]** Dihapus referensi `favicon.png` yang tidak ada dan duplikat `favicon-32x32` dari `<head>`. Dihapus 7 ukuran `apple-touch-icon` (152, 144, 120, 114, 76, 72, 60, 57 px) yang tidak memiliki file di repositori.
- **[Keamanan]** Diterapkan `sanitize_output()` pada semua data array `$tabs` yang di-echo ke atribut dan konten elemen HTML (defence-in-depth; data bersifat statis namun escaping kini konsisten).
- **[Keamanan]** Dihapus banner `console.log()` dari JavaScript production — mencegah kebocoran informasi di DevTools browser.

---

### v1.0.5 — 2026-05-28 🛡️ Penguatan Keamanan

- Memperkuat eksekusi perintah dengan mengganti string perintah berbasis shell menjadi array argv `proc_open()` untuk menghindari shell dan mengurangi risiko injeksi perintah.
- Mengganti penggunaan `shell_exec()` di penangan WHOIS dan DNS Lookup dengan kontrol runner `proc_open()` dan penanganan batas waktu yang sama.
- Menambahkan deteksi domain cookie yang lebih aman yang memotong port/bracket dan menghindari domain cookie sesi yang tidak valid pada localhost, alamat IP, dan pengaturan host:port.
- Menambahkan header Content-Security-Policy dan Permissions-Policy yang kompatibel dengan CDN yang ada, inline CSS/JS, pencarian client-IP ipify, dan aset lokal.
- Meningkatkan validasi host, perilaku batas waktu, penanganan stderr, pengkodean respons JSON, dan streaming output tanpa mengubah tata letak UI yang ada.
- Mengurangi pemeriksaan ekstensi PHP hard-coded menjadi ekstensi yang sebenarnya digunakan oleh file ini.
- Memperbarui `softwareVersion`/`dateModified` JSON-LD dan memperbaiki susunan kata fitur FAQ.

### v1.0.4 — 2026-05-05 ✨ Fitur Baru

- Menambahkan tab **WHOIS** untuk pencarian WHOIS IP & domain dengan output yang mudah dibaca.
- Menambahkan tab **DNS Lookup** (A, AAAA, NS, MX, SOA, TXT) dengan tampilan tabel responsif modern dan ikon Font Awesome per tipe record.
- Hasil WHOIS diparsing dan disajikan dalam format yang ramah pengguna bagi pengguna non-teknis.
- Hasil DNS Lookup dirender sebagai tabel terstruktur per tipe record.
- Kedua tab baru menggunakan AJAX dengan perlindungan CSRF, konsisten dengan tab yang sudah ada.
- Memperbarui persyaratan untuk menyertakan utilitas sistem `whois` dan `dig`.
- Minifikasi CSS dan JavaScript WHOIS & DNS Lookup.

### v1.0.3 — 2026-03-05 🐛 Perbaikan Bug

- Memperbaiki variabel `$script_name` yang tidak terdefinisi; sekarang menggunakan `$_SERVER['SCRIPT_NAME']`.
- Memperbaiki format `date()` yang salah dari `'YY-mm-dd'` menjadi `'Y-m-d'` (ISO 8601).
- Memperbaiki skema `https://` yang hilang pada tag preconnect `cdnjs.cloudflare.com`.
- Memperbaiki kesalahan sintaks JavaScript: selektor jQuery `$((html,body))` yang tidak valid.
- Meningkatkan buffer `fread()` dari 8192 menjadi 16384 untuk output streaming yang lebih cepat.
- Menghapus entri changelog duplikat dan baris kosong di komentar dokumen.
- Tinjauan dan optimasi kode secara menyeluruh.

### v1.0.2 — 2026-02-18 🎨 Polesan Antarmuka

- Memperbarui latar belakang hero di mode terang agar sesuai dengan gaya mode gelap.
- Memperbarui `lg-logo.webp` dan `hero-lg.webp`.
- Optimasi minifikasi CSS dan JS.

### v1.0.1 — 2026-02-17 🔒 Keamanan

- Menerapkan Pemeriksaan Validitas Sesi (Token CSRF) pada permintaan POST.
- Menambahkan penanganan error dwibahasa (ID/EN) untuk sesi yang kedaluwarsa.
- Optimasi gambar WebP.
- Peningkatan keamanan dan optimasi kode.

### v1.0.0 — 2026-02-16 🚀 Rilis Awal

- Rilis awal Alsyundawy PHP Looking Glass.
- Fungsionalitas Looking Glass lengkap dengan tata letak 3-kolom yang dioptimalkan.
- Integrasi fitur Iperf3 dan Uji Unduhan.

---

## Pengelola & Kontak

<p align="center">
  <a href="https://www.alsyundawy.com">
    <img src="assets/alsyundawy-banner.png" alt="Spanduk Alsyundawy IT Solution" width="100%">
  </a>
</p>

### Harry Dertin Sutisna Alsyundawy (@alsyundawy)

- 🌐 Situs Web: [https://www.alsyundawy.com](https://www.alsyundawy.com)
- 💻 GitHub: [@alsyundawy](https://github.com/alsyundawy)
- 🐦 Twitter / X: [@alsyundawy](https://x.com/alsyundawy)
- 🏢 Organisasi: [WWW.ALSYUNDAWY.NET](https://www.alsyundawy.net)
- 📍 Lokasi: DKI Jakarta, Indonesia

---

## Dukungan & Donasi

Jika skrip ini bermanfaat untuk infrastruktur Anda, Anda dapat memberikan dukungan pengembangan di sini:

- **PayPal**: [`https://www.paypal.me/alsyundawy`](https://www.paypal.me/alsyundawy)
- **Ko-fi**: [`https://ko-fi.com/alsyundawy`](https://ko-fi.com/alsyundawy)

### 🇮🇩 QRIS (Quick Response Code Indonesian Standard)

Pindai barcode QRIS di bawah ini menggunakan aplikasi mobile banking Indonesia apa pun (BCA, Mandiri, BRI, BNI, BSI, CIMB Niaga, Permata) atau dompet digital (GoPay, OVO, DANA, LinkAja, ShopeePay):

![Barcode Donasi QRIS - ALSYUNDAWY](https://github.com/user-attachments/assets/a0126f28-6dde-43da-ba14-d7c9a27de0df)

- **Nama Merchant / Akun**: **ALSYUNDAWY IT SOLUTION**
- **NMID**: **`ID1020021153676`**
- **Tautan Aset Barcode Langsung**: [`https://github.com/user-attachments/assets/a0126f28-6dde-43da-ba14-d7c9a27de0df`](https://github.com/user-attachments/assets/a0126f28-6dde-43da-ba14-d7c9a27de0df)
- **Konfirmasi WhatsApp**: [`+62 856-8515-212`](https://wa.me/628568515212)

---

## Lisensi

Proyek ini dilisensikan di bawah **Lisensi MIT** — lihat berkas [`LICENSE`](LICENSE) untuk detail lengkap.

Hak Cipta (c) 2026 **Harry Dertin Sutisna Alsyundawy (alsyundawy)**.

> **Catatan:** Cantumkan kredit kepada penulis asli (**HARRY DS ALSYUNDAWY — ALSYUNDAWY IT SOLUTION**) apabila Anda menggunakan atau mendistribusikan skrip ini. Atribusi sangat dihargai meski tidak diwajibkan secara hukum di bawah Lisensi MIT.

---

![Repobeats analytics](https://repobeats.axiom.co/api/embed/78ddb5f1a231029b742cc467a74bcce400941d0f.svg "Repobeats analytics image")
