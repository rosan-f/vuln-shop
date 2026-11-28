# VulnShop Vulnerability Index

This document maps the intentionally vulnerable patterns included in VulnShop to their primary code locations and suggested mitigations. Use the examples only in an isolated training environment.

## A01 — Broken Access Control

1. **Profile IDOR** — `GET /profile/{id}`, `POST /profile/{id}`
   - **Location:** `ProfileController::show`, `ProfileController::update`
   - **Cause:** Loads and updates a user from a URL parameter without checking the signed-in user's identity.
   - **Mitigation:** Enforce authorization with policies or middleware and verify the requested user is permitted.

2. **Order IDOR** — `GET /orders/{id}`
   - **Location:** `OrderController::show`
   - **Cause:** Displays any order without checking its `user_id`.
   - **Mitigation:** Scope the order query to the authenticated user.

3. **Unauthenticated admin pages** — `GET /admin`, `GET /admin/users`, `POST /admin/users/{id}/delete`
   - **Location:** `AdminController`, `routes/web.php`
   - **Cause:** Admin routes have no authentication or role check.
   - **Mitigation:** Require authentication and verify an administrator role.

4. **Local file inclusion (LFI)** — `GET /pages?file=`
   - **Location:** `PageController::loadPage`
   - **Cause:** Passes the `file` parameter to `include()` or `file_get_contents()` without an allowlist.
   - **Mitigation:** Select pages from a fixed allowlist; never include a path supplied by a user.

## A02 — Cryptographic Failures

5. **Weak password hashing (MD5)**
   - **Location:** `User::setPasswordAttribute`, `DatabaseSeeder`, `AuthController::login`
   - **Cause:** Passwords are hashed with unsalted MD5.
   - **Mitigation:** Use Laravel's `Hash::make()` with bcrypt or Argon2.

6. **Exposed `.env` file** — `GET /debug`
   - **Location:** `DebugController::env`
   - **Cause:** Reads and displays the environment file.
   - **Mitigation:** Remove the debug endpoint and keep environment values private.

7. **Insecure session cookie settings**
   - **Location:** `config/session.php`
   - **Cause:** `secure` and `http_only` are disabled.
   - **Mitigation:** Enable `http_only`, use `secure` over HTTPS, and set an appropriate `same_site` policy.

8. **Predictable password reset token** — `POST /forgot-password`
   - **Location:** `AuthController::forgot`
   - **Cause:** Derives the token from `md5($email)`.
   - **Mitigation:** Generate a cryptographically random token and store it with an expiration time.

## A03 — Injection

9. **SQL injection in product search** — `GET /search?q=`
   - **Location:** `ProductController::search`
   - **Cause:** Interpolates `$q` into a raw SQL string.
   - **Mitigation:** Use Eloquent or parameter binding.

10. **SQL injection in login** — `POST /login`
    - **Location:** `AuthController::login`
    - **Cause:** Builds the login query by concatenating the email input.
    - **Mitigation:** Use Laravel authentication or parameterized queries.

11. **Stored cross-site scripting (XSS)** — `POST /posts/{id}/comment`, `GET /posts/{id}`
    - **Location:** `PostController::comment`, `resources/views/posts/show.blade.php`
    - **Cause:** Stores comments as raw HTML and renders them with `{!! $comment->body !!}`.
    - **Mitigation:** Render untrusted values with Blade's escaped `{{ $comment->body }}` syntax.

12. **Reflected XSS** — `GET /greet?name=`
    - **Location:** `PageController::greet`, `resources/views/greet.blade.php`
    - **Cause:** Renders the `name` parameter without escaping.
    - **Mitigation:** Use Blade's escaped output syntax.

13. **DOM-based XSS** — URL fragment handling
    - **Location:** `resources/views/layouts/app.blade.php`
    - **Cause:** Writes `location.hash` into `innerHTML`.
    - **Mitigation:** Treat URL fragments as text and use `textContent`.

14. **Command injection** — `POST /tools/ping`
    - **Location:** `ToolController::ping`
    - **Cause:** Concatenates the host input into a `shell_exec()` command.
    - **Mitigation:** Validate input and avoid shell execution; use a safe networking library.

## A04 — Insecure Design

15. **No login rate limiting** — `POST /login`
    - **Location:** `routes/web.php`, `app/Http/Kernel.php`
    - **Mitigation:** Apply Laravel's throttling middleware and add appropriate account protections.

16. **Negative order quantities and reusable coupons** — `POST /orders`
    - **Location:** `OrderController::store`
    - **Cause:** Does not enforce a positive quantity or check coupon usage limits.
    - **Mitigation:** Validate quantities and enforce coupon limits on the server.

## A05 — Security Misconfiguration

17. **Debug mode enabled** (`APP_DEBUG=true`) — `.env`
18. **Public `phpinfo()` output** — `GET /phpinfo`, `DebugController::phpinfo`
19. **Wildcard CORS policy** — `config/cors.php`
20. **Default sample credentials** — `admin@vulnshop.test / admin123`
21. **Missing security headers** — no CSP, `X-Frame-Options`, or HSTS configuration

## A06 — Vulnerable and Outdated Components

22. **Outdated backend and frontend dependencies**
    - **Location:** `composer.json`, `resources/views/layouts/app.blade.php`, `resources/views/debug/about.blade.php`
    - Examples include `guzzlehttp/guzzle 7.4.0`, `phpmailer/phpmailer 6.5.0`, jQuery `1.12.4`, and Bootstrap `3.3.7` on the dependency information page.

## A07 — Identification and Authentication Failures

23. **User enumeration** — `AuthController::login` returns different messages for an unknown email and a wrong password.
24. **Session fixation** — `AuthController::login` does not regenerate the session after login.
25. **Weak password policy** — `AuthController::register` accepts passwords with a minimum length of one character.

## A08 — Software and Data Integrity Failures

26. **Insecure deserialization** — `GET /api/prefs`
    - **Location:** `ApiController::getPrefs`, `app/Helpers/FileWriter.php`
    - **Cause:** Calls `unserialize(base64_decode($_COOKIE['prefs']))` and includes a `FileWriter::__destruct()` gadget.
    - **Mitigation:** Use JSON for data interchange and verify integrity where required.

## A09 — Security Logging and Monitoring Failures

27. **Public logs** — `GET /logs`, `DebugController::logs`
28. **Failed logins are not recorded or alerted** — `AuthController::login`

## A10 — Server-Side Request Forgery (SSRF)

29. **URL fetch SSRF** — `POST /tools/fetch`, `ToolController::fetch`
    - **Cause:** Calls `file_get_contents($url)` without validating the scheme or destination address.
30. **Webhook SSRF** — `POST /webhook`, `ToolController::webhook`
    - **Cause:** Sends a POST request to a user-supplied URL.

## Additional Vulnerabilities

31. **Unrestricted file upload** — `POST /upload`, `UploadController::upload` accepts arbitrary extensions and stores files under `public/uploads/`.
32. **Mass assignment** — `POST /register`, `User::$guarded = []` allows unexpected fields to be submitted.
33. **Disabled CSRF protection** — `POST /transfer`, `VerifyCsrfToken::$except` excludes the route.
34. **Open redirect** — `GET /redirect?url=`, `RedirectController::go` redirects to a user-supplied destination.
35. **XML external entity (XXE)** — `POST /api/import`, `ApiController::import` enables `LIBXML_NOENT | LIBXML_DTDLOAD`.
36. **Host header injection** — `POST /forgot-password`, `AuthController::forgot` uses the request's `Host` header to build a reset URL.
