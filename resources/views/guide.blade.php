@extends('layouts.app')
@section('title', 'User Guide')

@section('content')
<div class="container content-shell">
    <header class="page-intro">
        <div class="section-label">VULNSHOP SUPPORT</div>
        <h1>A simple guide to getting started.</h1>
        <p>Learn your way around the storefront and the web security training lab.</p>
    </header>

    <div class="lab-note mb-4">
        <strong>Training environment only.</strong>
        VulnShop intentionally contains insecure features. Run it locally or in an isolated lab, and never expose it to the public internet.
    </div>

    <div class="guide-grid">
        <section class="guide-card">
            <div class="section-label">01 · START</div>
            <h2>Open the application</h2>
            <p>Start Docker Desktop, open a terminal in the project folder, and run:</p>
            <pre class="text-dark  p-2 mb-3"><code>docker compose up -d</code></pre>
            <p>Then visit <a href="/">localhost:8000</a>. Source files and product images are mounted from the project, so edits appear without rebuilding the image.</p>
        </section>

        <section class="guide-card">
            <div class="section-label">02 · SAMPLE ACCOUNTS</div>
            <h2>Log in or create an account</h2>
            <p>Use one of these sample accounts to explore profile and order pages:</p>
            <ul>
                <li><strong>Admin:</strong> admin@vulnshop.test / admin123</li>
                <li><strong>Customer:</strong> alice@vulnshop.test / password</li>
                <li><strong>Customer:</strong> bob@vulnshop.test / 123456</li>
            </ul>
        </section>

        <section class="guide-card">
            <div class="section-label">03 · SHOP</div>
            <h2>Browse the collection</h2>
            <ol>
                <li>Open <a href="/products">All products</a> to browse the catalog.</li>
                <li>Filter by category or choose a sort order.</li>
                <li>Open a product for its description and sample order form.</li>
                <li>Use <a href="/search">Search</a> to find products by name or description.</li>
            </ol>
        </section>

        <section class="guide-card">
            <div class="section-label">04 · LEARN</div>
            <h2>Explore the security lab</h2>
            <p>Visit the <a href="/lab">vulnerability index</a> to see the training topics and related pages. Read the page notes, then trace the route to its controller, view, or configuration file.</p>
            <p>For a guided code reference, open <code>VULNERABILITIES.md</code> in the project folder.</p>
        </section>

        <section class="guide-card">
            <div class="section-label">05 · JOURNAL</div>
            <h2>Read and comment</h2>
            <p>The <a href="/posts">Journal</a> contains sample articles. Open a post to read it and use the comment form to explore how user-submitted content is handled.</p>
        </section>

        <section class="guide-card">
            <div class="section-label">06 · RESET</div>
            <h2>Refresh sample product data</h2>
            <p>To update the catalog while keeping existing users and orders, run:</p>
            <pre class="text-dark  p-2 mb-3"><code>docker compose exec app php artisan db:seed --force</code></pre>
        </section>
    </div>
</div>
@endsection
