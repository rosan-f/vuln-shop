# VulnShop

> ⚠️ **INTENTIONALLY VULNERABLE — LAB USE ONLY**
>
> Aplikasi ini sengaja dibuat rentan terhadap OWASP Top 10 (2021) dan kerentanan web umum lainnya untuk keperluan praktikum laboratorium keamanan siber yang **terisolasi** (misalnya VMware host-only). **Jangan pernah men-deploy aplikasi ini ke internet publik.**

## Deskripsi

**VulnShop** adalah aplikasi e-commerce berbasis Laravel 10.x + MySQL 8.0 yang dirancang sebagai target latihan pengujian keamanan aplikasi web (pentesting / secure code review).

## Cara Menjalankan

### Menggunakan Docker Compose

```bash
docker compose up -d
```

Setelah container berjalan:
- **Aplikasi VulnShop**: `http://localhost:8000`
- **Indeks Lab**: `http://localhost:8000/lab`
- **phpMyAdmin**: `http://localhost:8081` (user: `root`, password: `root`)

### Verifikasi Cepat

```bash
curl -I http://localhost:8000/
bash verify.sh
```

## Kredensial Default

| Role | Email | Password |
|------|-------|----------|
| Admin | `admin@vulnshop.test` | `admin123` |
| User | `alice@vulnshop.test` | `password` |
| User | `bob@vulnshop.test` | `123456` |

## Ringkasan Kerentanan

| Kategori OWASP | Endpoint | Contoh Payload | Hasil yang Diharapkan |
|---|---|---|---|
| A01 Broken Access Control | `GET /profile/{id}` | `/profile/1` | Menampilkan profil, saldo, dan `api_token` milik user lain tanpa cek kepemilikan (IDOR) |
| A01 Broken Access Control | `GET /orders/{id}` | `/orders/1` | Menampilkan detail pesanan milik user lain (IDOR) |
| A01 Broken Access Control | `GET /admin`, `/admin/users` | Akses langsung tanpa login | Panel admin dan daftar user (beserta hash MD5) terbuka tanpa autentikasi |
| A01 Broken Access Control | `GET /pages?file=` | `/pages?file=../../../../etc/passwd` | Membaca berkas lokal melalui `include()` / traversal |
| A02 Cryptographic Failures | `GET /debug` | `/debug` | Menampilkan isi `.env` (`APP_KEY`, `DB_PASSWORD`, `SECRET_API_KEY`) |
| A02 Cryptographic Failures | `POST /forgot-password` | `email=alice@vulnshop.test` | Menghasilkan token reset yang dapat ditebak (`md5(email)`) |
| A02 Cryptographic Failures | Session cookie | Inspeksi `Set-Cookie` | Cookie sesi dibuat tanpa flag `HttpOnly` dan `Secure` |
| A03 Injection | `GET /search?q=` | `/search?q=' OR '1'='1` | Mengembalikan seluruh produk melalui raw SQL concatenation |
| A03 Injection | `POST /login` | `email=' OR '1'='1' -- ` | Bypass autentikasi melalui query SQL mentah |
| A03 Injection | `POST /posts/{id}/comment` | `<script>alert('XSS')</script>` | Stored XSS dirender dengan `{!! $comment->body !!}` |
| A03 Injection | `GET /greet?name=` | `/greet?name=<script>alert(1)</script>` | Reflected XSS dirender tanpa escaping |
| A03 Injection | `/#<payload>` | `/#<img src=x onerror=alert(1)>` | DOM XSS melalui `innerHTML` dari `location.hash` |
| A03 Injection | `POST /tools/ping` | `host=127.0.0.1;id` | Command injection melalui `shell_exec()` |
| A04 Insecure Design | `POST /login` | Percobaan berulang | Tidak ada rate limit atau account lockout |
| A04 Insecure Design | `POST /orders` | `qty=-5&coupon=HEMAT50` | Total negatif diterima dan kupon dapat dipakai berulang kali |
| A05 Security Misconfiguration | `GET /phpinfo` | `/phpinfo` | Menampilkan output `phpinfo()` dan `APP_DEBUG=true` stack trace |
| A05 Security Misconfiguration | Header HTTP | `curl -I http://localhost:8000/` | `Access-Control-Allow-Origin: *` dan tanpa header keamanan (CSP/HSTS/X-Frame-Options) |
| A06 Vulnerable Components | `GET /about` | `/about` | Menampilkan komponen usang (`guzzle 7.4.0`, `phpmailer 6.5.0`, `jQuery 1.12.4`, `Bootstrap 3.3.7`) |
| A07 Auth Failures | `POST /login` | Email salah vs password salah | Pesan error berbeda membocorkan email terdaftar (user enumeration) & session fixation |
| A07 Auth Failures | `POST /register` | Password 1 karakter | Kebijakan password lemah (`min:1`) |
| A08 Integrity Failures | `GET /api/prefs` | Cookie `prefs` base64 serialized | Insecure deserialization (`unserialize()`) dengan gadget `App\Helpers\FileWriter` |
| A09 Logging Failures | `GET /logs` | `/logs` | Log aplikasi dapat diakses publik tanpa autentikasi |
| A10 SSRF | `POST /tools/fetch` | `url=http://169.254.169.254/` | Mengambil resource internal/metadata melalui `file_get_contents()` |
| A10 SSRF | `POST /webhook` | `url=http://127.0.0.1:8000/` | Mengirim HTTP POST ke URL arbitrer |
| Tambahan | `POST /upload` | Unggah `test.php` | Unrestricted file upload ke `public/uploads/` |
| Tambahan | `POST /register` | Tambah `is_admin=1` | Mass assignment karena `$guarded = []` |
| Tambahan | `POST /transfer` | POST tanpa token CSRF | Transfer saldo berhasil karena CSRF dinonaktifkan |
| Tambahan | `GET /redirect?url=` | `/redirect?url=https://example.com` | Open redirect ke domain eksternal |
| Tambahan | `POST /api/import` | XML dengan `<!ENTITY>` | XXE dengan `LIBXML_NOENT | LIBXML_DTDLOAD` |
| Tambahan | `POST /forgot-password` | Header `Host: evil.test` | Host header injection pada URL reset password |
