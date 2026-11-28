# VulnShop

VulnShop is a sample e-commerce application and hands-on web security lab. It combines a small storefront with intentionally vulnerable features that learners can inspect in the source code and study in an isolated environment.

> **Security notice:** This application is deliberately insecure. Run it only on your own machine or inside an isolated training network. Do not deploy it to the public internet, use real credentials, or store real personal or payment data.

## Contents

- [Project overview](#project-overview)
- [Technology stack](#technology-stack)
- [Requirements](#requirements)
- [Installation with Docker Compose](#installation-with-docker-compose)
- [Using VulnShop](#using-vulnshop)
- [Demo accounts](#demo-accounts)
- [Vulnerability index](#vulnerability-index)
- [Useful Docker commands](#useful-docker-commands)
- [Project documentation](#project-documentation)

## Project overview

The project is designed for learning how common web application weaknesses appear in routes, controllers, views, configuration, and dependencies. It includes a seeded product catalog with local product images, sample accounts, example posts, and a learning lab that links application features to their source files.

VulnShop is a training project, not a production-ready store. Some controls are intentionally missing or implemented insecurely so they can be reviewed and remediated as exercises.

## Technology stack

| Area | Technology |
| --- | --- |
| Application framework | Laravel 10 |
| Language and runtime | PHP 8.2 |
| Database | MySQL 8.0 |
| Local environment | Docker Compose |
| Templates | Laravel Blade |
| UI framework | Bootstrap 5.3, with project-specific CSS |
| Typography | Inter, loaded from Google Fonts |
| Database administration | phpMyAdmin |
| Product media | Local PNG files under `public/images/products/` |

The project does not require a separate Node.js or frontend asset build step for the default Docker setup.

## Requirements

- Docker Desktop with Docker Compose v2, or Docker Engine and the Compose plugin
- Git, if you are cloning the project repository
- Available local ports: `8000` (web app), `8081` (phpMyAdmin), and `3307` (MySQL host port)

## Installation with Docker Compose

Run these commands from the project root, where `docker-compose.yml` is located.

### 1. Start the services

```bash
docker compose up -d --build
```

On startup, the app container waits for MySQL, runs the Laravel migrations, seeds the sample data, and starts the development server. The database is stored in the `db_data` Docker volume. The project directory is mounted into the app container so changes to source files and local images are available without rebuilding the image.

### 2. Check service status

```bash
docker compose ps
docker compose logs --tail 50 app
```

Wait until the app and database services are running, then open the application URLs:

| Service | URL | Notes |
| --- | --- | --- |
| VulnShop storefront | <http://localhost:8000> | Main application |
| Security learning lab | <http://localhost:8000/lab> | Vulnerability topics and related pages |
| User guide | <http://localhost:8000/guide> | In-app walkthrough |
| phpMyAdmin | <http://localhost:8081> | Database administration; use `root` / `root` |

The MySQL container is available to host tools on port `3307`; application containers connect to it internally as `db:3306`.

### 3. Refresh sample catalog data

To update the sample products and their local image paths without resetting the database, run:

```bash
docker compose exec app php artisan db:seed --force
```

The seeder updates the product rows by ID and keeps existing users and orders. It is intended for refreshing catalog data, not for restoring every seeded record in an existing database.

## Using VulnShop

1. Open the [storefront](http://localhost:8000) and browse the featured products.
2. Select **All products** to browse the catalog, filter by category, or sort the results.
3. Open a product to view its details and sample order form. Product images are served from `public/images/products/`.
4. Use **Search** to find products by name or description.
5. Create an account or sign in with a demo account to explore profile and order pages.
6. Open **Journal** to read the sample posts and explore the comment form.
7. Open **Lab** to review the training topics and follow the links to the related application pages.
8. Use the [User Guide](USER_GUIDE.md) for a guided tour of the storefront and learning lab.

For code review, follow each lab topic to its route, controller, Blade template, or configuration file. The vulnerability index below summarizes the covered areas; [VULNERABILITIES.md](VULNERABILITIES.md) lists each example with its primary code location and a suggested mitigation.

## Demo accounts

These accounts are seeded for local practice. Their credentials are intentionally weak and must not be reused elsewhere.

| Role | Email | Password |
| --- | --- | --- |
| Administrator | `admin@vulnshop.test` | `admin123` |
| Customer | `alice@vulnshop.test` | `password` |
| Customer | `bob@vulnshop.test` | `123456` |

## Vulnerability index

The lab covers the following intentionally vulnerable patterns. Use the [in-app lab index](http://localhost:8000/lab) to explore examples, and see [VULNERABILITIES.md](VULNERABILITIES.md) for routes, code locations, causes, and remediation notes.

| OWASP category | Examples included in VulnShop |
| --- | --- |
| **A01 — Broken Access Control** | Profile and order IDOR, unprotected admin routes, local file inclusion |
| **A02 — Cryptographic Failures** | MD5 password hashing, exposed environment file, insecure session cookie settings, predictable password reset token |
| **A03 — Injection** | SQL injection in search and login, stored/reflected/DOM-based XSS, command injection |
| **A04 — Insecure Design** | Missing login rate limiting, negative order quantities, reusable coupons |
| **A05 — Security Misconfiguration** | Debug mode, public `phpinfo()` and logs, wildcard CORS, default credentials, missing security headers |
| **A06 — Vulnerable and Outdated Components** | Intentionally outdated backend and frontend dependencies |
| **A07 — Identification and Authentication Failures** | User enumeration, session fixation, weak password policy |
| **A08 — Software and Data Integrity Failures** | Insecure PHP deserialization |
| **A09 — Security Logging and Monitoring Failures** | Public logs and missing failed-login monitoring |
| **A10 — Server-Side Request Forgery (SSRF)** | URL fetch and webhook requests to user-supplied destinations |
| **Additional examples** | Unrestricted file upload, mass assignment, disabled CSRF protection on transfer, open redirect, XML external entity (XXE), host header injection |

These examples are provided for controlled study. Keep the lab isolated and follow the remediation notes when adapting the application for any real use.

## Useful Docker commands

Run commands from the project root:

```bash
# Stop the services; keep the database volume
docker compose down

# Start existing services again
docker compose up -d

# Follow app logs
docker compose logs -f app

# Open a shell in the app container
docker compose exec app sh

# Run Laravel Artisan commands
docker compose exec app php artisan route:list
```

`docker compose down` preserves the database volume. Removing volumes with `docker compose down -v` permanently deletes the local database data.

## Project documentation

- [User Guide](USER_GUIDE.md) — installation, storefront walkthrough, lab usage, and troubleshooting
- [Vulnerability Index](VULNERABILITIES.md) — vulnerability descriptions, code locations, and remediation suggestions
