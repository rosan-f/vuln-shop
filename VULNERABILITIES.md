# Indeks Kerentanan VulnShop

Dokumen ini merinci seluruh kerentanan yang diimplementasikan di **VulnShop** untuk keperluan praktikum lab keamanan siber.

---

## A01 — Broken Access Control

1. **IDOR Profil Pengguna** — `GET /profile/{id}`, `POST /profile/{id}`
   - **Lokasi**: `ProfileController::show`, `ProfileController::update`
   - **Penyebab**: Mengambil dan mengubah model `User` berdasarkan parameter URL tanpa memverifikasi sesi pengguna.
   - **Mitigasi**: Terapkan otorisasi (policy/middleware) untuk memastikan `session('user.id') === $id`.

2. **IDOR Pesanan** — `GET /orders/{id}`
   - **Lokasi**: `OrderController::show`
   - **Penyebab**: Menampilkan detail pesanan milik siapa saja tanpa memeriksa `user_id`.
   - **Mitigasi**: Filter query berdasarkan user yang sedang login.

3. **Panel Admin Tanpa Autentikasi** — `GET /admin`, `GET /admin/users`, `POST /admin/users/{id}/delete`
   - **Lokasi**: `AdminController`, `routes/web.php`
   - **Penyebab**: Route admin tidak dilindungi middleware autentikasi maupun pengecekan `is_admin`.
   - **Mitigasi**: Tambahkan middleware `auth` dan pengecekan role admin.

4. **Local File Inclusion (LFI)** — `GET /pages?file=`
   - **Lokasi**: `PageController::loadPage`
   - **Penyebab**: Parameter `file` langsung diteruskan ke `include()` / `file_get_contents()` tanpa whitelist.
   - **Mitigasi**: Gunakan daftar halaman yang diizinkan (allowlist) dan hindari `include` dinamis dari input user.

---

## A02 — Cryptographic Failures

5. **Hashing Password Lemah (MD5)**
   - **Lokasi**: `User::setPasswordAttribute`, `DatabaseSeeder`, `AuthController::login`
   - **Penyebab**: Password di-hash menggunakan `md5()` tanpa salt.
   - **Mitigasi**: Gunakan `Hash::make()` (bcrypt/argon2).

6. **Kebocoran Berkas `.env`** — `GET /debug`
   - **Lokasi**: `DebugController::env`
   - **Penyebab**: Membaca dan menampilkan isi `.env` secara langsung.
   - **Mitigasi**: Hapus endpoint debug dan jangan pernah mengekspos variabel lingkungan.

7. **Cookie Sesi Tidak Aman**
   - **Lokasi**: `config/session.php`
   - **Penyebab**: `'secure' => false` dan `'http_only' => false`.
   - **Mitigasi**: Aktifkan `http_only => true`, `secure => true`, dan `same_site => 'lax'`.

8. **Token Reset Password Predictable** — `POST /forgot-password`
   - **Lokasi**: `AuthController::forgot`
   - **Penyebab**: Token dihasilkan dari `md5($email)`.
   - **Mitigasi**: Gunakan `Str::random(64)` yang disimpan dengan waktu kedaluwarsa.

---

## A03 — Injection

9. **SQL Injection (Pencarian)** — `GET /search?q=`
   - **Lokasi**: `ProductController::search`
   - **Penyebab**: Interpolasi variabel `$q` langsung ke string `DB::select(...)`.
   - **Mitigasi**: Gunakan Eloquent atau parameter binding (`DB::select("... LIKE ?", ["%$q%"])`).

10. **SQL Injection (Login Bypass)** — `POST /login`
    - **Lokasi**: `AuthController::login`
    - **Penyebab**: Query login dibangun dengan concatenation string `$email`.
    - **Mitigasi**: Gunakan `Auth::attempt()` atau parameterized queries.

11. **Stored XSS** — `POST /posts/{id}/comment`, `GET /posts/{id}`
    - **Lokasi**: `PostController::comment`, `resources/views/posts/show.blade.php`
    - **Penyebab**: Komentar disimpan mentah dan dirender menggunakan `{!! $comment->body !!}`.
    - **Mitigasi**: Gunakan `{{ $comment->body }}` untuk auto-escaping Blade.

12. **Reflected XSS** — `GET /greet?name=`
    - **Lokasi**: `PageController::greet`, `resources/views/greet.blade.php`
    - **Penyebab**: Parameter `name` dirender dengan `{!! $name !!}`.
    - **Mitigasi**: Gunakan `{{ $name }}`.

13. **DOM XSS** — `/#<payload>`
    - **Lokasi**: `resources/views/layouts/app.blade.php`
    - **Penyebab**: `location.hash` dimasukkan langsung ke `innerHTML`.
    - **Mitigasi**: Gunakan `textContent` alih-alih `innerHTML`.

14. **Command Injection** — `POST /tools/ping`
    - **Lokasi**: `ToolController::ping`
    - **Penyebab**: Input `host` langsung digabung ke `shell_exec("ping -c 1 " . $host)`.
    - **Mitigasi**: Validasi input sebagai IP/hostname valid dan gunakan `escapeshellarg()` atau library jaringan.

---

## A04 — Insecure Design

15. **Tanpa Rate Limiting pada Login** — `POST /login`
    - **Lokasi**: `routes/web.php`, `app/Http/Kernel.php`
    - **Mitigasi**: Terapkan middleware `throttle:5,1`.

16. **Kuantitas Negatif & Kupon Berulang** — `POST /orders`
    - **Lokasi**: `OrderController::store`
    - **Penyebab**: `qty` tidak divalidasi `>= 1` dan kolom `used` pada kupon tidak diperiksa batasnya.
    - **Mitigasi**: Validasi `qty >= 1` dan periksa batas pemakaian kupon.

---

## A05 — Security Misconfiguration

17. **Debug Mode Aktif (`APP_DEBUG=true`)** — `.env`
18. **`phpinfo()` Terbuka** — `GET /phpinfo` (`DebugController::phpinfo`)
19. **CORS Wildcard (`*`)** — `config/cors.php`
20. **Kredensial Default** — `admin@vulnshop.test / admin123`
21. **Tanpa Security Headers** — Tidak ada CSP, `X-Frame-Options`, atau HSTS.

---

## A06 — Vulnerable and Outdated Components

22. **Dependency Backend & Frontend Usang** — `composer.json`, `layouts/app.blade.php`, `debug/about.blade.php`
    - `guzzlehttp/guzzle:7.4.0`
    - `phpmailer/phpmailer:6.5.0`
    - `jQuery 1.12.4`
    - `Bootstrap 3.3.7` (pada `/about`)

---

## A07 — Identification and Authentication Failures

23. **User Enumeration** — `AuthController::login` membedakan pesan "Email tidak ditemukan" dan "Password salah".
24. **Session Fixation** — `AuthController::login` tidak memanggil `session()->regenerate()`.
25. **Kebijakan Password Lemah** — `AuthController::register` hanya mensyaratkan `min:1`.

---

## A08 — Software and Data Integrity Failures

26. **Insecure Deserialization** — `GET /api/prefs`
    - **Lokasi**: `ApiController::getPrefs`, `app/Helpers/FileWriter.php`
    - **Penyebab**: Memanggil `unserialize(base64_decode($_COOKIE['prefs']))` dengan gadget class `FileWriter::__destruct()`.
    - **Mitigasi**: Gunakan JSON (`json_decode`) dan verifikasi integritas (HMAC) jika diperlukan.

---

## A09 — Security Logging and Monitoring Failures

27. **Log Terbuka Tanpa Autentikasi** — `GET /logs` (`DebugController::logs`)
28. **Gagal Login Tidak Dicatat & Tanpa Alerting** — `AuthController::login`

---

## A10 — Server-Side Request Forgery (SSRF)

29. **SSRF Fetch URL** — `POST /tools/fetch` (`ToolController::fetch`)
    - **Penyebab**: Memanggil `file_get_contents($url)` tanpa validasi skema atau IP tujuan.
30. **SSRF Webhook** — `POST /webhook` (`ToolController::webhook`)
    - **Penyebab**: Mengirim request POST ke URL arbitrer.

---

## Kerentanan Tambahan

31. **Unrestricted File Upload** — `POST /upload` (`UploadController::upload`)
    - Menerima semua ekstensi dan menyimpan langsung ke `public/uploads/`.
32. **Mass Assignment** — `POST /register` (`User::$guarded = []`)
    - Parameter `is_admin=1` dapat disisipkan saat registrasi.
33. **CSRF Dinonaktifkan** — `POST /transfer` (`VerifyCsrfToken::$except`)
34. **Open Redirect** — `GET /redirect?url=` (`RedirectController::go`)
35. **XXE (XML External Entity)** — `POST /api/import` (`ApiController::import`)
    - Menggunakan `LIBXML_NOENT | LIBXML_DTDLOAD`.
36. **Host Header Injection** — `POST /forgot-password` (`AuthController::forgot`)
    - Menggunakan `$request->header('Host')` untuk menyusun tautan reset password.
