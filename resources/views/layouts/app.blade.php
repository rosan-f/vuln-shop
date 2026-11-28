<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#fbfaf9">
    <meta name="application-name" content="VulnShop">
    <title>@yield('title', 'VulnShop') — VulnShop</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/vulnshop-mark.svg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    @yield('styles')
    <link href="{{ asset('css/app.css') }}?v=4" rel="stylesheet">
</head>
<body>
    <nav class="site-nav">
        <div class="container site-nav-inner">
            <a class="brand-lockup" href="/" aria-label="VulnShop home">
                <img src="{{ asset('images/vulnshop-mark.svg') }}" alt="" width="34" height="34">
                <span class="wordmark">VulnShop</span>
            </a>
            <div class="main-nav">
                <a href="/products">All products</a>
                <a href="/products?category=Accessories">Accessories</a>
                <a href="/posts">Journal</a>
                <a href="/lab">Lab</a>
                <a href="/guide">Guide</a>
            </div>
            <div class="nav-actions">
                <form action="/search" method="GET" class="nav-search">
                    <input type="search" name="q" value="{{ request('q') }}" placeholder="Search products" aria-label="Search products">
                </form>
                @if(session('user'))
                    <a class="nav-text" href="/profile/{{ session('user.id') }}">{{ session('user.name') }}</a>
                    <a class="nav-text" href="/transfer">Transfer</a>
                    <a class="nav-text" href="/logout">Log out</a>
                @else
                    <a class="nav-text" href="/login">Log in</a>
                    <a class="nav-cta" href="/register">Create account</a>
                @endif
            </div>
        </div>
    </nav>
    <main>
        <div class="container flash-wrap">
            @if(session('success'))<div class="alert alert-success" role="alert">{{ session('success') }}</div>@endif
            @if(session('error'))<div class="alert alert-danger" role="alert">{{ session('error') }}</div>@endif
        </div>
        @yield('content')
    </main>
    <footer class="site-footer">
        <div class="container">
            <div class="footer-top">
                <div class="footer-brand">
                    <a class="brand-lockup" href="/">
                        <img src="{{ asset('images/vulnshop-mark.svg') }}" alt="" width="30" height="30">
                        <span class="wordmark">VulnShop</span>
                    </a>
                    <p>Considered essentials for everyday life.<br>A hands-on web security learning environment.</p>
                </div>
                <div><h2>Shop</h2><a href="/products">All products</a><a href="/search">Search</a><a href="/posts">Journal</a></div>
                <div><h2>Information</h2><a href="/guide">User guide</a><a href="/about">About</a><a href="/pages?file=contact">Contact</a><a href="/pages?file=faq">FAQ</a></div>
                <div><h2>Learning lab</h2><a href="/lab">Vulnerability index</a><a href="/tools/ping">Tools</a><a href="/admin">Admin panel</a></div>
            </div>
            <div class="footer-bottom"><span>VulnShop {{ date('Y') }}</span><span>For web security education</span></div>
        </div>
    </footer>
    <div id="hash-output" hidden></div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        if (location.hash) {
            const output = document.getElementById('hash-output');
            output.hidden = false;
            output.innerHTML = decodeURIComponent(location.hash.substring(1));
        }
    </script>
    @yield('scripts')
</body>
</html>
