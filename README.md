# WordPress + Bootstrap Docker Environment

Containerized local WordPress development environment using Docker Compose, integrating two custom Bootstrap themes (`BarRacuda` and `mi-tema-bootstrap`) and the `Burgos-Recipes` custom post type plugin.

[![GitHub Stars](https://img.shields.io/github/stars/reptilAndaluz/proyecto-wp-bootstrap?style=for-the-badge&logo=github&label=Stars)](https://github.com/reptilAndaluz/proyecto-wp-bootstrap/stargazers) [![WordPress](https://img.shields.io/badge/WordPress-6-21759B?style=for-the-badge&logo=wordpress&logoColor=white)](https://wordpress.org/) [![Docker](https://img.shields.io/badge/Docker-Compose-2496ED?style=for-the-badge&logo=docker&logoColor=white)](https://www.docker.com/) [![PHP](https://img.shields.io/badge/PHP-8.3-777BB4?style=for-the-badge&logo=php&logoColor=white)](https://www.php.net/) [![MariaDB](https://img.shields.io/badge/MariaDB-10.11-003545?style=for-the-badge&logo=mariadb&logoColor=white)](https://mariadb.org/)

## Features

- Multi-container stack defined in [`docker-compose.yml`](docker-compose.yml) combining `wordpress:6-php8.3-apache` and `mariadb:10.11` with persistent database storage (`db_data`).
- Primary custom theme (`BarRacuda/`) adapting a Bootstrap 4 layout to WordPress with dedicated templates (`front-page.php`, `contact.php`, `archives.php`, `recipes.php`).
- Secondary Bootstrap theme (`mi-tema-bootstrap/`) and custom WordPress plugin ([`burgos-recipes/burgos-recipes.php`](burgos-recipes/burgos-recipes.php)) registering the `burgo-recipe` Custom Post Type and recipe metadata box.
- SELinux-ready bind mounts (`:z`) for live editing of themes and plugins without rebuilding containers.

## Installation

### Method 1: Docker Compose Setup (Recommended)

1. Clone the repository:
   ```bash
   git clone https://github.com/reptilAndaluz/proyecto-wp-bootstrap.git
   cd proyecto-wp-bootstrap
   ```
2. Create `.env` from [`.env.example`](.env.example) and fill in `DB_NAME`, `DB_USER`, `DB_PASSWORD`, and `DB_ROOT_PASSWORD`:
   ```bash
   cp .env.example .env
   ```
3. Start the containers in detached mode:
   ```bash
   docker compose up -d
   ```
4. Open `http://localhost:8080` to complete the WordPress setup wizard, then activate **BarRacuda** under **Appearance** > **Themes** in `http://localhost:8080/wp-admin`.

### Method 2: Manual Theme & Plugin Installation

1. Copy `BarRacuda/` or `mi-tema-bootstrap/` into `wp-content/themes/` of an existing WordPress instance.
2. Copy `burgos-recipes/` into `wp-content/plugins/` and activate both the theme and plugin from the WordPress admin dashboard.

## Usage

- `docker compose ps`: Check running status of `wp_bootstrap_db` and `wp_bootstrap_app`.
- `docker logs wp_bootstrap_app`: Inspect Apache and PHP logs.
- `docker compose stop` / `docker compose start`: Stop or resume containers while preserving database data.
- `docker compose down`: Remove containers while keeping the `db_data` volume (append `-v` only to reset the database completely).

## Requirements

- **Docker**: Engine with the **Docker Compose v2** (`docker compose`) plugin installed.
- **Host Port**: Port `8080` available on `127.0.0.1`.
- **Git**: Required to clone and manage the repository.
