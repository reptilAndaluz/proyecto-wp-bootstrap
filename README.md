# WordPress + Bootstrap Docker Environment

Containerized local WordPress development environment using Docker Compose, integrating two custom Bootstrap themes (`BarRacuda` and `mi-tema-bootstrap`) and the `Burgos-Recipes` custom post type plugin.

[![GitHub Stars](https://img.shields.io/github/stars/reptilAndaluz/proyecto-wp-bootstrap?style=for-the-badge&logo=github&label=Stars)](https://github.com/reptilAndaluz/proyecto-wp-bootstrap/stargazers) [![WordPress](https://img.shields.io/badge/WordPress-6-21759B?style=for-the-badge&logo=wordpress&logoColor=white)](https://wordpress.org/) [![Docker](https://img.shields.io/badge/Docker-Compose-2496ED?style=for-the-badge&logo=docker&logoColor=white)](https://www.docker.com/) [![PHP](https://img.shields.io/badge/PHP-8.3-777BB4?style=for-the-badge&logo=php&logoColor=white)](https://www.php.net/) [![MariaDB](https://img.shields.io/badge/MariaDB-10.11-003545?style=for-the-badge&logo=mariadb&logoColor=white)](https://mariadb.org/)

## Features

- Multi-container stack defined in [`docker-compose.yml`](docker-compose.yml) combining `wordpress:6-php8.3-apache` (`wp_bootstrap_app`) and `mariadb:10.11` (`wp_bootstrap_db`) with persistent database storage (`db_data`).
- Primary custom theme (`BarRacuda/`) adapting a Bootstrap layout to WordPress with dedicated templates (`front-page.php`, `single.php`, `archive.php`, `archives.php`, `contact.php`, `recipes.php`, `search.php`), a sidebar widget area, tag list helper, and post visit counter.
- Secondary Bootstrap starter theme (`mi-tema-bootstrap/`) mounted alongside the primary theme for testing and comparison.
- Custom WordPress plugin ([`burgos-recipes/burgos-recipes.php`](burgos-recipes/burgos-recipes.php)) registering the `burgo-recipe` Custom Post Type (Gutenberg-enabled) and the **Bar Racuda Recipes** metadata box (`Pax`, `Time`, `Course`, `Origin`, `Difficulty`, `Calories`, `Rating`).
- SELinux-ready bind mounts (`:z`) allowing live editing of theme and plugin files from the host without rebuilding containers.

## Installation

### Method 1: Docker Compose Setup (Recommended)

#### 1. Clone the repository

```bash
git clone https://github.com/reptilAndaluz/proyecto-wp-bootstrap.git
cd proyecto-wp-bootstrap
```

#### 2. Configure environment variables

Copy [`.env.example`](.env.example) to `.env` and populate the database credentials:

```bash
cp .env.example .env
```

Edit `.env` with your chosen values:

```env
DB_NAME=wordpress
DB_USER=wp_user
DB_PASSWORD=strong_user_password
DB_ROOT_PASSWORD=strong_root_password
```

#### 3. Start the containers

Launch the database and WordPress services in detached mode:

```bash
docker compose up -d
```

Verify that both containers (`wp_bootstrap_db` and `wp_bootstrap_app`) are running:

```bash
docker compose ps
```

#### 4. Complete the WordPress installation wizard

1. Open `http://localhost:8080` in your browser.
2. Select your language and complete the initial site title, admin username, password, and email.
3. Sign in to the administration panel at `http://localhost:8080/wp-admin`.

#### 5. Activate the theme and plugin

1. Navigate to **Appearance** > **Themes** and activate **BarRacuda** (or **mi-tema-bootstrap** if testing the secondary theme).
2. Navigate to **Plugins** > **Installed Plugins** and activate **Burgos-Recipes**.

#### 6. Configure required pages, reading settings, and permalinks

The navigation bar in [`BarRacuda/nav.php`](BarRacuda/nav.php) resolves page links by exact title via `get_page_object()`. To avoid broken navigation links and ensure Custom Post Type URLs work properly:

1. Navigate to **Pages** > **Add New Page** and publish the following pages with their corresponding page templates:
   - `RECIPES` — Template: **RECIPES**
   - `NEWS` — Default template (used as the blog posts page)
   - `ARCHIVES` — Template: **ARCHIVES**
   - `CONTACT` — Template: **CONTACT**
   - *(Optional)* `HOME` — Default template (used as the static front page)
2. Navigate to **Settings** > **Reading**, select **A static page**, and assign **Homepage** to `HOME` and **Posts page** to `NEWS`.
3. Navigate to **Settings** > **Permalinks**, select **Post name**, and click **Save Changes** to flush rewrite rules for the `burgo-recipe` Custom Post Type.

---

### Method 2: Manual Installation on an Existing WordPress Instance

Use this method if you already run WordPress locally (XAMPP, LAMP, LocalWP, or a remote server) without Docker.

1. Clone or download this repository.
2. Copy the theme directory `BarRacuda/` (and optionally `mi-tema-bootstrap/`) into your WordPress `wp-content/themes/` directory.
3. Copy the plugin directory `burgos-recipes/` into your WordPress `wp-content/plugins/` directory.
4. Sign in to `wp-admin`, activate **BarRacuda** under **Appearance** > **Themes**, and activate **Burgos-Recipes** under **Plugins** > **Installed Plugins**.
5. Follow **Step 6** of Method 1 to create the required navigation pages (`RECIPES`, `NEWS`, `ARCHIVES`, `CONTACT`), configure Reading settings, and flush permalinks.

## Configuration

### Environment Variables (`.env`)

All required variables are listed in [`.env.example`](.env.example). The `.env` file is excluded from Git via [`.gitignore`](.gitignore).

| Variable | Required | Description |
| :--- | :--- | :--- |
| `DB_NAME` | Yes | Name of the MariaDB database created for WordPress. |
| `DB_USER` | Yes | Database user granted access to `DB_NAME`. |
| `DB_PASSWORD` | Yes | Password for `DB_USER`. |
| `DB_ROOT_PASSWORD` | Yes | Root password for the MariaDB container (`wp_bootstrap_db`). |

### Mounted Volumes

[`docker-compose.yml`](docker-compose.yml) maps local directories directly into the WordPress container using the `:z` SELinux relabeling flag:

| Host Path | Container Path | Purpose |
| :--- | :--- | :--- |
| `./BarRacuda` | `/var/www/html/wp-content/themes/BarRacuda` | Primary Bootstrap WordPress theme. |
| `./mi-tema-bootstrap` | `/var/www/html/wp-content/themes/mi-tema-bootstrap` | Secondary Bootstrap starter theme. |
| `./burgos-recipes` | `/var/www/html/wp-content/plugins/burgos-recipes` | Custom Recipes CPT plugin. |
| `db_data` *(named volume)* | `/var/lib/mysql` | Persistent MariaDB database storage. |

### Enabling WordPress Debug Mode

To log PHP errors to `wp-content/debug.log` without displaying them on screen, uncomment the debug lines in [`docker-compose.yml`](docker-compose.yml) under `services.wordpress.environment`:

```yaml
WORDPRESS_DEBUG: "1"
WORDPRESS_CONFIG_EXTRA: |
  define('WP_DEBUG_LOG', true);
  define('WP_DEBUG_DISPLAY', false);
```

Then recreate the WordPress container to apply the changes:

```bash
docker compose up -d
```

## Usage

### Common Docker Commands

- `docker compose up -d`: Start or recreate containers in the background.
- `docker compose ps`: Check the running state of `wp_bootstrap_db` and `wp_bootstrap_app`.
- `docker logs -f wp_bootstrap_app`: Stream Apache and PHP logs in real time.
- `docker compose stop` / `docker compose start`: Stop or resume containers while preserving database data.
- `docker compose down`: Stop and remove containers while keeping the `db_data` volume.
- `docker compose down -v`: Stop and remove containers **and** delete the `db_data` volume (full database reset).

### Verifying PHP Syntax Inside the Container

```bash
docker exec wp_bootstrap_app php -l /var/www/html/wp-content/plugins/burgos-recipes/burgos-recipes.php
```

## Requirements

- **Docker**: Docker Engine with the **Docker Compose v2** (`docker compose`) plugin installed (for Method 1).
- **WordPress**: Version `6.0` or later with **PHP 7.4+** (`PHP 8.3` included in the Docker image) and **MariaDB 10.11** or compatible MySQL server (for Method 2).
- **Host Port**: Port `8080` available on `127.0.0.1` (configurable in [`docker-compose.yml`](docker-compose.yml)).
- **Git**: Required to clone and manage the repository.
