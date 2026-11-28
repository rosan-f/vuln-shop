# VulnShop

VulnShop is a Laravel 10 and MySQL demo storefront for learning web application security in an isolated lab.

> **Training app only.** VulnShop intentionally contains insecure features. Run it locally or in an isolated environment. Never expose it to the public internet or use real accounts, files, or credentials.

## Start with Docker Compose

```bash
docker compose up -d
```

The app service mounts the project folder into the container, so source and asset changes appear without rebuilding the image.

- Storefront: <http://localhost:8000>
- Learning lab index: <http://localhost:8000/lab>
- phpMyAdmin: <http://localhost:8081> (username `root`, password `root`)

Sample accounts:

| Role | Email | Password |
| --- | --- | --- |
| Admin | `admin@vulnshop.test` | `admin123` |
| Customer | `alice@vulnshop.test` | `password` |
| Customer | `bob@vulnshop.test` | `123456` |

## Learn the application

Read the [User Guide](USER_GUIDE.md) or open the in-app guide at <http://localhost:8000/guide>. [VULNERABILITIES.md](VULNERABILITIES.md) provides the vulnerability index and code locations.

## Local PHP setup

```bash
composer install
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Configure `.env` to point to a local MySQL database before migrating.
