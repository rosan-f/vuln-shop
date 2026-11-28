# VulnShop User Guide

VulnShop is a sample online store and a guided environment for learning how web applications work. Its security lab deliberately includes vulnerable code for study. Use it only on your own machine or inside an isolated training network.

## 1. Start VulnShop

Install Docker Desktop, open a terminal in the project folder, then run:

```bash
docker compose up -d
```

Open <http://localhost:8000>. Docker Compose mounts the current project into the app container, so changes to Blade templates, CSS, and product photos are available without rebuilding the image. If a page looks stale, refresh the browser with **Ctrl+F5**.

To stop the services while keeping the database, run:

```bash
docker compose down
```

The sample database accounts are:

| Role | Email | Password |
| --- | --- | --- |
| Admin | `admin@vulnshop.test` | `admin123` |
| Customer | `alice@vulnshop.test` | `password` |
| Customer | `bob@vulnshop.test` | `123456` |

## 2. Explore the storefront

- **Home** introduces the collection and highlights products and journal posts.
- **All products** lists the catalog. Use the category links and sort menu to narrow the list.
- Select a product to view its details and the sample order form.
- **Search** finds products by name or description.
- **Journal** contains sample articles and a comment form.
- Create an account or log in to view the profile and order pages.

The catalog photos are local files in `public/images/products/`. The seeder assigns these images to product records, and the Product model supplies a local fallback when an older database row has no image path.

## 3. Use the security learning area

Open **Lab** in the top navigation or visit <http://localhost:8000/lab>. The index groups the training examples and links to the relevant pages. Start by reading the description on each page, then review the matching controller, route, view, or configuration file in the source tree.

Useful learning pages include:

- Product search and login flows
- Profiles, orders, and the admin area
- File upload and page loading
- The ping and URL fetch tools
- The debug, dependency, and log pages
- The comment and greeting pages

For a concise code-oriented index, see [VULNERABILITIES.md](VULNERABILITIES.md). Compare each vulnerable implementation with the mitigation described there, then make and review a local fix.

## 4. Reset or update sample data

To apply the latest sample products without deleting existing users or orders:

```bash
docker compose exec app php artisan db:seed --force
```

The product rows are updated by ID, and their image paths point to local files. A full destructive database reset is not required for ordinary catalog updates.

## 5. Troubleshooting

- Check service status with `docker compose ps`.
- Read app startup output with `docker compose logs --tail 50 app`.
- If the browser shows an old page, confirm you opened `http://localhost:8000`, then use **Ctrl+F5**.
- If a product photo is missing, confirm the matching PNG exists in `public/images/products/` and re-run the sample data command above.
- The database is stored in the `db_data` Docker volume and is retained by `docker compose down`.

## Safety and scope

VulnShop intentionally uses insecure patterns for training. Keep the app isolated, use only its sample accounts and data, and do not put it on a public server. The project is not a production e-commerce application.
