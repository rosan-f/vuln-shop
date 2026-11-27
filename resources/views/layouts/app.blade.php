<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'VulnShop') — VulnShop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-1.12.4.min.js"></script>
    <style>
        :root {
            --vs-primary: #111;
            --vs-accent: #d946ef;
            --vs-muted: #6b7280;
            --vs-border: #e5e7eb;
            --vs-bg: #fff;
            --vs-bg-soft: #f9fafb;
        }
        * { font-family: 'Inter', system-ui, -apple-system, sans-serif; }
        body { background: var(--vs-bg); color: var(--vs-primary); }

        /* Warning Banner */
        .vuln-banner {
            background: linear-gradient(90deg, #dc2626, #ef4444);
            color: #fff;
            text-align: center;
            padding: 8px 16px;
            font-weight: 600;
            font-size: 13px;
            letter-spacing: 1px;
            position: sticky;
            top: 0;
            z-index: 9999;
        }
        .vuln-banner a { color: #fecaca; text-decoration: underline; }

        /* Navbar */
        .vs-navbar {
            background: var(--vs-bg);
            border-bottom: 1px solid var(--vs-border);
            padding: 12px 0;
        }
        .vs-navbar .navbar-brand {
            font-weight: 700;
            font-size: 20px;
            color: var(--vs-primary);
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .vs-navbar .navbar-brand .brand-icon {
            width: 28px;
            height: 28px;
            background: var(--vs-primary);
            border-radius: 6px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-size: 14px;
            font-weight: 700;
        }
        .vs-navbar .nav-link {
            color: var(--vs-muted);
            font-size: 14px;
            font-weight: 500;
            padding: 8px 16px !important;
            transition: color 0.2s;
        }
        .vs-navbar .nav-link:hover { color: var(--vs-primary); }
        .vs-search {
            background: var(--vs-bg-soft);
            border: 1px solid var(--vs-border);
            border-radius: 8px;
            padding: 6px 12px 6px 36px;
            font-size: 14px;
            outline: none;
            width: 200px;
            transition: border-color 0.2s;
        }
        .vs-search:focus { border-color: var(--vs-primary); }
        .search-wrapper { position: relative; }
        .search-wrapper::before {
            content: "🔍";
            position: absolute;
            left: 10px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 13px;
        }

        /* Product Cards */
        .product-card {
            border: none;
            border-radius: 12px;
            overflow: hidden;
            transition: transform 0.2s, box-shadow 0.2s;
            background: var(--vs-bg);
        }
        .product-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 40px rgba(0,0,0,0.08);
        }
        .product-img {
            height: 240px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 48px;
            color: rgba(255,255,255,0.7);
        }
        .product-card .card-body { padding: 16px 4px; }
        .product-name {
            font-size: 14px;
            font-weight: 500;
            color: var(--vs-primary);
            text-decoration: none;
            display: block;
            margin-bottom: 4px;
        }
        .product-name:hover { color: var(--vs-accent); }
        .product-price {
            font-size: 14px;
            font-weight: 600;
            color: var(--vs-primary);
        }

        /* Cards & Sections */
        .section-label {
            text-transform: uppercase;
            font-size: 12px;
            font-weight: 600;
            letter-spacing: 2px;
            color: var(--vs-muted);
            margin-bottom: 8px;
        }
        .section-title {
            font-size: 28px;
            font-weight: 600;
            color: var(--vs-primary);
            margin-bottom: 24px;
        }
        .btn-vs-primary {
            background: var(--vs-primary);
            color: #fff;
            border: none;
            border-radius: 999px;
            padding: 10px 24px;
            font-size: 14px;
            font-weight: 500;
            transition: background 0.2s;
        }
        .btn-vs-primary:hover { background: #333; color: #fff; }
        .btn-vs-outline {
            background: transparent;
            color: var(--vs-primary);
            border: 1px solid var(--vs-border);
            border-radius: 999px;
            padding: 10px 24px;
            font-size: 14px;
            font-weight: 500;
        }
        .btn-vs-outline:hover { border-color: var(--vs-primary); }

        /* Footer */
        .vs-footer {
            background: var(--vs-bg-soft);
            border-top: 1px solid var(--vs-border);
            padding: 40px 0;
            margin-top: 60px;
            font-size: 13px;
            color: var(--vs-muted);
        }

        /* Badges */
        .badge-vuln {
            font-size: 11px;
            padding: 4px 8px;
            border-radius: 4px;
            font-weight: 600;
        }
        .badge-critical { background: #fef2f2; color: #dc2626; }
        .badge-high { background: #fff7ed; color: #ea580c; }
        .badge-medium { background: #fefce8; color: #ca8a04; }

        /* Gradient backgrounds for product images */
        .gradient-1 { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
        .gradient-2 { background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); }
        .gradient-3 { background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); }
        .gradient-4 { background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%); }
        .gradient-5 { background: linear-gradient(135deg, #fa709a 0%, #fee140 100%); }
        .gradient-6 { background: linear-gradient(135deg, #a18cd1 0%, #fbc2eb 100%); }
        .gradient-7 { background: linear-gradient(135deg, #fccb90 0%, #d57eeb 100%); }
        .gradient-8 { background: linear-gradient(135deg, #e0c3fc 0%, #8ec5fc 100%); }
        .gradient-9 { background: linear-gradient(135deg, #f5576c 0%, #ff9a9e 100%); }
        .gradient-10 { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }

        /* Misc */
        a { color: var(--vs-primary); text-decoration: none; }
        a:hover { color: var(--vs-accent); }
        .text-accent { color: var(--vs-accent) !important; }
        .bg-accent { background: var(--vs-accent) !important; }
        pre { background: #1f2937; color: #e5e7eb; padding: 16px; border-radius: 8px; overflow-x: auto; }
        code { background: #f3f4f6; padding: 2px 6px; border-radius: 4px; font-size: 13px; }
        .table th { font-size: 12px; text-transform: uppercase; letter-spacing: 1px; color: var(--vs-muted); font-weight: 600; }
    </style>
    @yield('styles')
</head>
<body>
    <!-- Vulnerability Warning Banner -->
    <div class="vuln-banner">
        ⚠️ INTENTIONALLY VULNERABLE — LAB USE ONLY ⚠️ &nbsp;|&nbsp;
        <a href="/lab">View All Vulnerabilities</a>
    </div>

    <!-- Navbar -->
    <nav class="vs-navbar sticky-top" style="top: 37px;">
        <div class="container">
            <div class="d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center gap-4">
                    <a class="navbar-brand" href="/">
                        <span class="brand-icon">V</span>
                        VulnShop
                    </a>
                    <ul class="nav d-none d-md-flex">
                        <li><a class="nav-link" href="/products">All Products</a></li>
                        <li><a class="nav-link" href="/posts">Blog</a></li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">Tools</a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="/tools/ping">Ping</a></li>
                                <li><a class="dropdown-item" href="/tools/fetch">Fetch URL</a></li>
                                <li><a class="dropdown-item" href="/upload">Upload</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item" href="/admin">Admin Panel</a></li>
                                <li><a class="dropdown-item" href="/lab">🔬 Vuln Lab</a></li>
                            </ul>
                        </li>
                    </ul>
                </div>
                <div class="d-flex align-items-center gap-3">
                    <form action="/search" method="GET" class="search-wrapper d-none d-lg-block">
                        <input type="text" name="q" class="vs-search" placeholder="Search products">
                    </form>
                    @if(session('user'))
                        <a href="/profile/{{ session('user.id') }}" class="nav-link" style="font-size:14px;">
                            👤 {{ session('user.name') }}
                        </a>
                        <a href="/transfer" class="nav-link" style="font-size:14px;">💰</a>
                        <a href="/logout" class="nav-link" style="font-size:14px;">Logout</a>
                    @else
                        <a href="/login" class="nav-link" style="font-size:14px;">Login</a>
                        <a href="/register" class="btn btn-vs-primary btn-sm">Register</a>
                    @endif
                </div>
            </div>
        </div>
    </nav>

    <!-- Flash Messages -->
    <div class="container mt-3">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert" style="border-radius:8px;">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert" style="border-radius:8px;">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
    </div>

    <!-- Page Content -->
    @yield('content')

    <!-- DOM XSS vulnerability -->
    <div id="hash-output" style="display:none;"></div>

    <!-- Footer -->
    <footer class="vs-footer">
        <div class="container">
            <div class="row">
                <div class="col-md-4">
                    <h6 class="fw-bold mb-3">VulnShop</h6>
                    <p>Intentionally vulnerable e-commerce application for cybersecurity education and training.</p>
                </div>
                <div class="col-md-2">
                    <h6 class="fw-bold mb-3">Shop</h6>
                    <ul class="list-unstyled">
                        <li><a href="/products">Products</a></li>
                        <li><a href="/search">Search</a></li>
                        <li><a href="/posts">Blog</a></li>
                    </ul>
                </div>
                <div class="col-md-2">
                    <h6 class="fw-bold mb-3">Lab</h6>
                    <ul class="list-unstyled">
                        <li><a href="/lab">Vulnerabilities</a></li>
                        <li><a href="/debug">.env Debug</a></li>
                        <li><a href="/phpinfo">PHP Info</a></li>
                        <li><a href="/logs">Logs</a></li>
                    </ul>
                </div>
                <div class="col-md-4">
                    <h6 class="fw-bold mb-3">Quick Links</h6>
                    <ul class="list-unstyled">
                        <li><a href="/admin">Admin Panel</a></li>
                        <li><a href="/about">Dependencies</a></li>
                        <li><a href="/tools/ping">Ping Tool</a></li>
                        <li><a href="/tools/fetch">Fetch URL</a></li>
                    </ul>
                </div>
            </div>
            <hr style="border-color: var(--vs-border);">
            <p class="text-center mb-0">🔒 VulnShop Lab — For Educational Purposes Only — Never Deploy to Production</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // DOM XSS vulnerability - innerHTML from location.hash
        if (location.hash) {
            document.getElementById('hash-output').style.display = 'block';
            document.getElementById('hash-output').innerHTML = decodeURIComponent(location.hash.substring(1));
        }
    </script>
    @yield('scripts')
</body>
</html>
