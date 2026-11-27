@extends('layouts.app')
@section('title', '🔬 Vulnerability Lab')

@section('content')
<div class="container py-5">
    <div class="text-center mb-5">
        <h1 style="font-size: 36px; font-weight: 700;">🔬 VulnShop Vulnerability Lab</h1>
        <p class="text-muted" style="font-size: 16px;">Complete index of all intentional vulnerabilities with example payloads</p>
        <div class="d-inline-block p-3 mt-2" style="background: #fef2f2; border-radius: 12px; font-size: 14px;">
            ⚠️ <strong>WARNING:</strong> These are REAL vulnerabilities. Use only in an isolated lab environment.
        </div>
    </div>

    <!-- A01 Broken Access Control -->
    <div class="mb-5">
        <h3 class="fw-bold" style="border-left: 4px solid #dc2626; padding-left: 12px;">
            A01 — Broken Access Control
            <span class="badge badge-vuln badge-critical ms-2">Critical</span>
        </h3>
        <div class="table-responsive mt-3">
            <table class="table table-hover">
                <thead><tr><th>#</th><th>Vulnerability</th><th>Endpoint</th><th>Payload / Steps</th><th>Expected Result</th><th>Try</th></tr></thead>
                <tbody>
                    <tr>
                        <td>1</td>
                        <td>IDOR — User Profile</td>
                        <td><code>/profile/{id}</code></td>
                        <td>Change ID: <code>/profile/1</code>, <code>/profile/2</code>, <code>/profile/3</code></td>
                        <td>View any user's profile, balance, API token</td>
                        <td><a href="/profile/1" class="btn btn-sm btn-outline-danger">Try →</a></td>
                    </tr>
                    <tr>
                        <td>2</td>
                        <td>IDOR — Orders</td>
                        <td><code>/orders/{id}</code></td>
                        <td>Change ID: <code>/orders/1</code> through <code>/orders/5</code></td>
                        <td>View any user's order details</td>
                        <td><a href="/orders/1" class="btn btn-sm btn-outline-danger">Try →</a></td>
                    </tr>
                    <tr>
                        <td>3</td>
                        <td>Admin Panel — No Auth</td>
                        <td><code>/admin</code></td>
                        <td>Simply visit the URL without logging in</td>
                        <td>Full admin dashboard access</td>
                        <td><a href="/admin" class="btn btn-sm btn-outline-danger">Try →</a></td>
                    </tr>
                    <tr>
                        <td>4</td>
                        <td>Admin Users — No Auth</td>
                        <td><code>/admin/users</code></td>
                        <td>Visit URL to see all users with password hashes</td>
                        <td>All user data including MD5 passwords exposed</td>
                        <td><a href="/admin/users" class="btn btn-sm btn-outline-danger">Try →</a></td>
                    </tr>
                    <tr>
                        <td>5</td>
                        <td>LFI / Directory Traversal</td>
                        <td><code>/pages?file=</code></td>
                        <td><code>/pages?file=../../../../etc/passwd</code></td>
                        <td>Contents of /etc/passwd displayed</td>
                        <td><a href="/pages?file=../../../../etc/passwd" class="btn btn-sm btn-outline-danger">Try →</a></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <!-- A02 Cryptographic Failures -->
    <div class="mb-5">
        <h3 class="fw-bold" style="border-left: 4px solid #ea580c; padding-left: 12px;">
            A02 — Cryptographic Failures
            <span class="badge badge-vuln badge-high ms-2">High</span>
        </h3>
        <div class="table-responsive mt-3">
            <table class="table table-hover">
                <thead><tr><th>#</th><th>Vulnerability</th><th>Endpoint</th><th>Payload / Steps</th><th>Expected Result</th><th>Try</th></tr></thead>
                <tbody>
                    <tr>
                        <td>6</td>
                        <td>.env Exposure</td>
                        <td><code>/debug</code></td>
                        <td>Visit /debug</td>
                        <td>APP_KEY, DB passwords, API keys exposed</td>
                        <td><a href="/debug" class="btn btn-sm btn-outline-warning">Try →</a></td>
                    </tr>
                    <tr>
                        <td>7</td>
                        <td>MD5 Password Hashing</td>
                        <td><code>/admin/users</code></td>
                        <td>View password column in user list</td>
                        <td>Passwords stored as reversible MD5 hashes</td>
                        <td><a href="/admin/users" class="btn btn-sm btn-outline-warning">Try →</a></td>
                    </tr>
                    <tr>
                        <td>8</td>
                        <td>Predictable Reset Token</td>
                        <td><code>/forgot-password</code></td>
                        <td>Submit email, token = md5(email)</td>
                        <td>Reset token is predictable</td>
                        <td><a href="/forgot-password" class="btn btn-sm btn-outline-warning">Try →</a></td>
                    </tr>
                    <tr>
                        <td>9</td>
                        <td>Insecure Session Cookie</td>
                        <td>Any page</td>
                        <td>Inspect cookies — no Secure/HttpOnly flags</td>
                        <td>Cookies accessible via JavaScript</td>
                        <td><a href="javascript:alert(document.cookie)" class="btn btn-sm btn-outline-warning">Try →</a></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <!-- A03 Injection -->
    <div class="mb-5">
        <h3 class="fw-bold" style="border-left: 4px solid #dc2626; padding-left: 12px;">
            A03 — Injection
            <span class="badge badge-vuln badge-critical ms-2">Critical</span>
        </h3>
        <div class="table-responsive mt-3">
            <table class="table table-hover">
                <thead><tr><th>#</th><th>Vulnerability</th><th>Endpoint</th><th>Payload</th><th>Expected Result</th><th>Try</th></tr></thead>
                <tbody>
                    <tr>
                        <td>10</td>
                        <td>SQL Injection — Search</td>
                        <td><code>/search?q=</code></td>
                        <td><code>' OR '1'='1</code></td>
                        <td>All products returned</td>
                        <td><a href="/search?q=' OR '1'='1" class="btn btn-sm btn-outline-danger">Try →</a></td>
                    </tr>
                    <tr>
                        <td>11</td>
                        <td>SQL Injection — Login Bypass</td>
                        <td><code>/login</code></td>
                        <td>Email: <code>' OR '1'='1' -- </code></td>
                        <td>Login bypass as first user</td>
                        <td><a href="/login" class="btn btn-sm btn-outline-danger">Try →</a></td>
                    </tr>
                    <tr>
                        <td>12</td>
                        <td>Stored XSS — Comments</td>
                        <td><code>/posts/{id}</code></td>
                        <td><code>&lt;script&gt;alert('XSS')&lt;/script&gt;</code></td>
                        <td>JavaScript executes on page load</td>
                        <td><a href="/posts/1" class="btn btn-sm btn-outline-danger">Try →</a></td>
                    </tr>
                    <tr>
                        <td>13</td>
                        <td>Reflected XSS</td>
                        <td><code>/greet?name=</code></td>
                        <td><code>&lt;script&gt;alert(1)&lt;/script&gt;</code></td>
                        <td>JavaScript alert pops up</td>
                        <td><a href="/greet?name=<script>alert(1)</script>" class="btn btn-sm btn-outline-danger">Try →</a></td>
                    </tr>
                    <tr>
                        <td>14</td>
                        <td>DOM XSS</td>
                        <td><code>/#payload</code></td>
                        <td><code>/#&lt;img src=x onerror=alert('DOM')&gt;</code></td>
                        <td>JavaScript executes via innerHTML</td>
                        <td><a href="/#<img src=x onerror=alert('DOM-XSS')>" class="btn btn-sm btn-outline-danger">Try →</a></td>
                    </tr>
                    <tr>
                        <td>15</td>
                        <td>Command Injection</td>
                        <td><code>/tools/ping</code></td>
                        <td><code>127.0.0.1; id</code></td>
                        <td>System command output displayed</td>
                        <td><a href="/tools/ping" class="btn btn-sm btn-outline-danger">Try →</a></td>
                    </tr>
                    <tr>
                        <td>16</td>
                        <td>LFI</td>
                        <td><code>/pages?file=</code></td>
                        <td><code>../../../../etc/passwd</code></td>
                        <td>System file contents displayed</td>
                        <td><a href="/pages?file=../../../../etc/passwd" class="btn btn-sm btn-outline-danger">Try →</a></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <!-- A04 Insecure Design -->
    <div class="mb-5">
        <h3 class="fw-bold" style="border-left: 4px solid #ea580c; padding-left: 12px;">
            A04 — Insecure Design
            <span class="badge badge-vuln badge-high ms-2">High</span>
        </h3>
        <div class="table-responsive mt-3">
            <table class="table table-hover">
                <thead><tr><th>#</th><th>Vulnerability</th><th>Endpoint</th><th>Payload</th><th>Expected Result</th><th>Try</th></tr></thead>
                <tbody>
                    <tr>
                        <td>17</td>
                        <td>No Rate Limiting — Login</td>
                        <td><code>/login</code></td>
                        <td>Brute force with any tool (hydra, burp)</td>
                        <td>Unlimited login attempts</td>
                        <td><a href="/login" class="btn btn-sm btn-outline-warning">Try →</a></td>
                    </tr>
                    <tr>
                        <td>18</td>
                        <td>Negative Quantity</td>
                        <td><code>/products/{id}</code></td>
                        <td>Set qty=-5 in order form</td>
                        <td>Negative total amount</td>
                        <td><a href="/products/1" class="btn btn-sm btn-outline-warning">Try →</a></td>
                    </tr>
                    <tr>
                        <td>19</td>
                        <td>Reusable Coupon</td>
                        <td><code>/products/{id}</code></td>
                        <td>Use coupon HEMAT50 multiple times</td>
                        <td>Coupon accepted every time</td>
                        <td><a href="/products/1" class="btn btn-sm btn-outline-warning">Try →</a></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <!-- A05 Security Misconfiguration -->
    <div class="mb-5">
        <h3 class="fw-bold" style="border-left: 4px solid #ca8a04; padding-left: 12px;">
            A05 — Security Misconfiguration
            <span class="badge badge-vuln badge-medium ms-2">Medium</span>
        </h3>
        <div class="table-responsive mt-3">
            <table class="table table-hover">
                <thead><tr><th>#</th><th>Vulnerability</th><th>Endpoint</th><th>Steps</th><th>Expected Result</th><th>Try</th></tr></thead>
                <tbody>
                    <tr>
                        <td>20</td>
                        <td>Debug Mode Enabled</td>
                        <td>Any invalid URL</td>
                        <td>Visit <code>/nonexistent</code></td>
                        <td>Detailed stack trace with source code</td>
                        <td><a href="/nonexistent-page-404" class="btn btn-sm btn-outline-secondary">Try →</a></td>
                    </tr>
                    <tr>
                        <td>21</td>
                        <td>phpinfo() Exposed</td>
                        <td><code>/phpinfo</code></td>
                        <td>Visit /phpinfo</td>
                        <td>Full PHP configuration exposed</td>
                        <td><a href="/phpinfo" class="btn btn-sm btn-outline-secondary">Try →</a></td>
                    </tr>
                    <tr>
                        <td>22</td>
                        <td>Default Credentials</td>
                        <td><code>/login</code></td>
                        <td>admin@vulnshop.test / admin123</td>
                        <td>Admin access</td>
                        <td><a href="/login" class="btn btn-sm btn-outline-secondary">Try →</a></td>
                    </tr>
                    <tr>
                        <td>23</td>
                        <td>CORS Allow All</td>
                        <td>Any endpoint</td>
                        <td>Check Access-Control-Allow-Origin header</td>
                        <td>Header set to *</td>
                        <td><span class="text-muted">Use DevTools</span></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <!-- A06 Vulnerable Components -->
    <div class="mb-5">
        <h3 class="fw-bold" style="border-left: 4px solid #ca8a04; padding-left: 12px;">
            A06 — Vulnerable & Outdated Components
            <span class="badge badge-vuln badge-medium ms-2">Medium</span>
        </h3>
        <div class="table-responsive mt-3">
            <table class="table table-hover">
                <thead><tr><th>#</th><th>Component</th><th>Version</th><th>CVEs</th><th>Try</th></tr></thead>
                <tbody>
                    <tr><td>24</td><td>jQuery</td><td><code>1.12.4</code></td><td>CVE-2020-11022, CVE-2020-11023</td><td><a href="/about" class="btn btn-sm btn-outline-secondary">Info →</a></td></tr>
                    <tr><td>25</td><td>guzzlehttp/guzzle</td><td><code>7.4.0</code></td><td>CVE-2022-29248</td><td><a href="/about" class="btn btn-sm btn-outline-secondary">Info →</a></td></tr>
                    <tr><td>26</td><td>phpmailer/phpmailer</td><td><code>6.5.0</code></td><td>CVE-2021-3603</td><td><a href="/about" class="btn btn-sm btn-outline-secondary">Info →</a></td></tr>
                    <tr><td>27</td><td>Bootstrap</td><td><code>3.3.7</code></td><td>CVE-2019-8331</td><td><a href="/about" class="btn btn-sm btn-outline-secondary">Info →</a></td></tr>
                </tbody>
            </table>
        </div>
    </div>

    <!-- A07 Auth Failures -->
    <div class="mb-5">
        <h3 class="fw-bold" style="border-left: 4px solid #ea580c; padding-left: 12px;">
            A07 — Identification & Authentication Failures
            <span class="badge badge-vuln badge-high ms-2">High</span>
        </h3>
        <div class="table-responsive mt-3">
            <table class="table table-hover">
                <thead><tr><th>#</th><th>Vulnerability</th><th>Endpoint</th><th>Steps</th><th>Expected Result</th><th>Try</th></tr></thead>
                <tbody>
                    <tr>
                        <td>28</td>
                        <td>User Enumeration</td>
                        <td><code>/login</code></td>
                        <td>Try invalid email vs. valid email with wrong password</td>
                        <td>Different error messages reveal valid emails</td>
                        <td><a href="/login" class="btn btn-sm btn-outline-warning">Try →</a></td>
                    </tr>
                    <tr>
                        <td>29</td>
                        <td>Session Fixation</td>
                        <td><code>/login</code></td>
                        <td>Session ID not regenerated after login</td>
                        <td>Pre-set session ID persists</td>
                        <td><a href="/login" class="btn btn-sm btn-outline-warning">Try →</a></td>
                    </tr>
                    <tr>
                        <td>30</td>
                        <td>Weak Password Policy</td>
                        <td><code>/register</code></td>
                        <td>Register with 1-character password</td>
                        <td>Account created with minimal password</td>
                        <td><a href="/register" class="btn btn-sm btn-outline-warning">Try →</a></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <!-- A08 Integrity Failures -->
    <div class="mb-5">
        <h3 class="fw-bold" style="border-left: 4px solid #dc2626; padding-left: 12px;">
            A08 — Software & Data Integrity Failures
            <span class="badge badge-vuln badge-critical ms-2">Critical</span>
        </h3>
        <div class="table-responsive mt-3">
            <table class="table table-hover">
                <thead><tr><th>#</th><th>Vulnerability</th><th>Endpoint</th><th>Payload</th><th>Expected Result</th><th>Try</th></tr></thead>
                <tbody>
                    <tr>
                        <td>31</td>
                        <td>Insecure Deserialization</td>
                        <td><code>/api/prefs</code></td>
                        <td>Set cookie <code>prefs</code> with serialized FileWriter object</td>
                        <td>Arbitrary file write on server</td>
                        <td><a href="/api/prefs" class="btn btn-sm btn-outline-danger">Try →</a></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <!-- A09 Logging Failures -->
    <div class="mb-5">
        <h3 class="fw-bold" style="border-left: 4px solid #ca8a04; padding-left: 12px;">
            A09 — Security Logging & Monitoring Failures
            <span class="badge badge-vuln badge-medium ms-2">Medium</span>
        </h3>
        <div class="table-responsive mt-3">
            <table class="table table-hover">
                <thead><tr><th>#</th><th>Vulnerability</th><th>Endpoint</th><th>Steps</th><th>Expected Result</th><th>Try</th></tr></thead>
                <tbody>
                    <tr>
                        <td>32</td>
                        <td>Logs Without Auth</td>
                        <td><code>/logs</code></td>
                        <td>Visit /logs without authentication</td>
                        <td>Application logs exposed</td>
                        <td><a href="/logs" class="btn btn-sm btn-outline-secondary">Try →</a></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <!-- A10 SSRF -->
    <div class="mb-5">
        <h3 class="fw-bold" style="border-left: 4px solid #dc2626; padding-left: 12px;">
            A10 — Server-Side Request Forgery (SSRF)
            <span class="badge badge-vuln badge-critical ms-2">Critical</span>
        </h3>
        <div class="table-responsive mt-3">
            <table class="table table-hover">
                <thead><tr><th>#</th><th>Vulnerability</th><th>Endpoint</th><th>Payload</th><th>Expected Result</th><th>Try</th></tr></thead>
                <tbody>
                    <tr>
                        <td>33</td>
                        <td>SSRF — Fetch URL</td>
                        <td><code>/tools/fetch</code></td>
                        <td><code>http://169.254.169.254/latest/meta-data/</code></td>
                        <td>Cloud metadata accessed</td>
                        <td><a href="/tools/fetch" class="btn btn-sm btn-outline-danger">Try →</a></td>
                    </tr>
                    <tr>
                        <td>34</td>
                        <td>SSRF — Webhook</td>
                        <td><code>/webhook</code></td>
                        <td>POST with <code>url=http://internal-service/</code></td>
                        <td>Server makes request to arbitrary URL</td>
                        <td><span class="text-muted">Use curl/Burp</span></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Additional Vulns -->
    <div class="mb-5">
        <h3 class="fw-bold" style="border-left: 4px solid #7c3aed; padding-left: 12px;">
            Additional Vulnerabilities
            <span class="badge" style="background: #ede9fe; color: #7c3aed; font-size: 11px; padding: 4px 8px;">Extra</span>
        </h3>
        <div class="table-responsive mt-3">
            <table class="table table-hover">
                <thead><tr><th>#</th><th>Vulnerability</th><th>Endpoint</th><th>Payload</th><th>Expected Result</th><th>Try</th></tr></thead>
                <tbody>
                    <tr>
                        <td>35</td>
                        <td>Unrestricted File Upload</td>
                        <td><code>/upload</code></td>
                        <td>Upload <code>shell.php</code> → access at <code>/uploads/shell.php</code></td>
                        <td>PHP code execution</td>
                        <td><a href="/upload" class="btn btn-sm btn-outline-primary">Try →</a></td>
                    </tr>
                    <tr>
                        <td>36</td>
                        <td>Mass Assignment</td>
                        <td><code>/register</code></td>
                        <td>Add <code>is_admin=1</code> to registration form</td>
                        <td>Register as admin user</td>
                        <td><a href="/register" class="btn btn-sm btn-outline-primary">Try →</a></td>
                    </tr>
                    <tr>
                        <td>37</td>
                        <td>CSRF Disabled</td>
                        <td><code>/transfer</code></td>
                        <td>POST from external page without CSRF token</td>
                        <td>Transfer succeeds</td>
                        <td><a href="/transfer" class="btn btn-sm btn-outline-primary">Try →</a></td>
                    </tr>
                    <tr>
                        <td>38</td>
                        <td>Open Redirect</td>
                        <td><code>/redirect?url=</code></td>
                        <td><code>/redirect?url=https://evil.com</code></td>
                        <td>Redirects to external site</td>
                        <td><a href="/redirect?url=https://example.com" class="btn btn-sm btn-outline-primary">Try →</a></td>
                    </tr>
                    <tr>
                        <td>39</td>
                        <td>XXE — XML Import</td>
                        <td><code>/api/import</code></td>
                        <td>POST XML with <code>&lt;!ENTITY xxe SYSTEM "file:///etc/passwd"&gt;</code></td>
                        <td>File contents in response</td>
                        <td><span class="text-muted">Use curl/Burp</span></td>
                    </tr>
                    <tr>
                        <td>40</td>
                        <td>Host Header Injection</td>
                        <td><code>/forgot-password</code></td>
                        <td>Modify Host header to evil.com</td>
                        <td>Reset link points to attacker's domain</td>
                        <td><a href="/forgot-password" class="btn btn-sm btn-outline-primary">Try →</a></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
