# Library Management System

example, for git example

An internal web application for library administrators and staff, built with native PHP and MySQL.

It manages books, categories, shelves, members, borrowing, returns, and fines. The system is not for students or visitors. Only Admin and Staff log in to use it.

This is a collaborative development practice project covering application development, containerization, automated testing, and CI/CD pipelines with GitHub Actions.

## Project Objectives

- Develop a Library Management System for administrators and staff.
- Implement a web application using native PHP.
- Use MySQL as the relational database.
- Standardize the development environment using Docker and Docker Compose.
- Practice collaborative development using Git and GitHub.
- Implement CI/CD automation using GitHub Actions.
- Understand GitHub-hosted runners and pipeline execution.

## Roles

| Role | Access |
|---|---|
| Admin | Everything, including staff management |
| Staff | Everything except creating, editing, or deactivating staff accounts |

Members (people who borrow books) are records managed by Admin and Staff. They do not have accounts.

## Technology Stack

| Technology | Purpose |
|---|---|
| PHP 8.4 | Backend development |
| Native PHP | Application development without a framework |
| HTML5 | Page markup |
| CSS3 | User interface styling, split per page |
| JavaScript | Frontend interactions |
| MySQL 8.4 | Relational database |
| Apache | Web server |
| Docker | Application containerization |
| Docker Compose | Container management |
| Git | Version control |
| GitHub | Repository hosting and collaboration |
| GitHub Actions | CI/CD automation |
| GitHub-hosted Runners | Workflow execution environment |
| Composer | Dependency management |
| PHPUnit | Automated testing |

## Features

- Login and logout, with role-based access (Admin, Staff)
- Dashboard with book, copy, active loan, overdue loan, and unpaid fine totals
- Books: add, view, edit, delete, search (title, author, ISBN), sort, pagination, cover image, and CSV export
- Categories: add, rename, delete when empty
- Shelves: record where each book is stored
- Members: register, search, edit, and suspend
- Borrowing with a 14-day loan period and a limit of 3 active loans per member
- Returns, with an automatic fine for late returns and automatic suspension until the fine is paid
- Fines: mark as paid (Staff) or waive (Admin only)
- Staff management: add, edit, activate or deactivate, and reset passwords (Admin only)
- Input validation, CSRF protection, and escaped output on every form

### Out of Scope

- Public catalog or any page for students and visitors
- Member login or self-service
- Book reservations
- Barcode scanning
- Book recommendation system
- Email or SMS notifications

## Quick Start

Requirements: Docker and Docker Compose.

```bash
cp .env.example .env
docker compose up -d --build
```

Open <http://localhost:8080>.

The database container creates the schema and demo data automatically the first time its volume is created. Demo members and books are included; no user accounts are.

### Create the first admin

```bash
docker compose exec -it app php bin/create-admin.php
```

Type the password when prompted. The password is read from standard input, so it is not stored in shell history. Log in at <http://localhost:8080/login>, then create Staff accounts from the Staff page.

### Upgrade an existing database

If you created the database with the first release (categories and books only), apply the migration once:

```bash
docker compose exec -T db sh -c 'mysql -uroot -p"$MYSQL_ROOT_PASSWORD" library' < database/migrations/002_auth_and_circulation.sql
```

Fresh databases do not need this step, because `database/schema.sql` already contains the full schema.

Useful commands:

```bash
docker compose logs -f          # follow logs
docker compose down             # stop containers (data is kept)
docker compose down -v          # stop and delete the database volume (all data is lost)
```

The application runs at `http://localhost:8080` and MySQL is exposed on host port `3307` by default. Both can be changed in `.env`.

### Browse the database with phpMyAdmin

phpMyAdmin is an optional `tools` service, so it is not started by default and is not part of the production deployment:

```bash
docker compose --profile tools up -d phpmyadmin
```

Open <http://localhost:8081> and log in with `library` / your `DB_PASSWORD`, or `root` / `DB_ROOT_PASSWORD`. The server (`db`) is preconfigured. Change the host port with `PMA_PORT` in `.env`.

Stop it with:

```bash
docker compose --profile tools stop phpmyadmin
```

## Project Structure

```text
library-ims/
├── app/
│   ├── Controllers/        # Auth, Book, Category, Dashboard, Fine, Loan, Member, Return, Shelf, Staff
│   ├── Core/               # Auth, Database, Middleware, Router, Validator, helpers
│   ├── Models/             # Book, Category, Fine, Loan, Member, Shelf, User
│   ├── Services/           # LoanService, FineService, CoverStorage
│   └── views/              # PHP templates and layouts
├── bin/create-admin.php    # Creates the first admin account from the command line
├── config/config.php       # Configuration from environment variables
├── database/               # schema.sql, seed.sql, migrations/
├── docker/                 # Apache virtual host
├── docs/                   # Project brief, requirements, system design
├── public/                 # Document root (index.php, assets)
│   └── assets/css/         # base, layout, components, and pages/
├── tests/                  # PHPUnit unit and integration tests
├── .github/workflows/      # CI, CD, and scheduled integration
├── Dockerfile
├── compose.yaml
├── composer.json
└── phpunit.xml
```

All requests enter through `public/index.php`. `App\Core\Router` maps the method and path to a controller and checks the route's access level (`guest`, `auth`, or `admin`) through `App\Core\Middleware`. Controllers use models and services, and views render the HTML.

### Stylesheets

The styles are split by page:

- `base.css`, `layout.css`, and `components.css` load on every page.
- `pages/*.css` (for example `pages/books.css`) load only on their own page. Each controller lists the page stylesheets it needs.

See `docs/3-SYSTEM-DESIGN.md`, section 7.2.

### Sidebar

The sidebar groups links under labeled sections: Overview, Catalog, Circulation, Members, and Administration. The Administration section is visible only to Admin. See `docs/2-REQUIREMENTS.md`, FR-17.

## Configuration

Configuration is read from environment variables (see `.env.example`):

| Variable | Purpose | Default |
|---|---|---|
| `APP_ENV` | `local` or `production` | `local` |
| `APP_PORT` | Host port for the web app | `8080` |
| `DB_NAME` | Database name | `library` |
| `DB_USER` | Database user | `library` |
| `DB_PASSWORD` | Database password | `secret` |
| `DB_ROOT_PASSWORD` | MySQL root password | `rootsecret` |
| `DB_PORT_FORWARD` | Host port for MySQL | `3307` |
| `PMA_PORT` | Host port for phpMyAdmin | `8081` |
| `APP_IMAGE` | Prebuilt image used by CD | local build |
| `FINE_PER_DAY` | Fine per overdue day, in rupiah | `1000` |
| `LOAN_DAYS` | Loan period in days | `14` |
| `MAX_ACTIVE_LOANS` | Loan limit per member | `3` |

`.env` is ignored by Git. Commit only `.env.example`.

Book cover images are stored in `public/assets/images/covers`. The container makes this folder writable for Apache. The folder is not committed to Git.

## Testing

Install dependencies and run the suite:

```bash
composer install
vendor/bin/phpunit
```

- `tests/Unit` tests validation and file handling and runs without a database.
- `tests/Integration` tests books, members, shelves, staff, authentication, borrowing, returns, and fines against MySQL. These tests skip automatically when MySQL is unreachable.

To run integration tests against the Docker database, create a separate test database first. The tests drop and recreate their tables inside this database only:

### Test Database

1. Create the test database

docker compose exec db mysql -uroot -p -e "CREATE DATABASE IF NOT EXISTS library_test"

It will ask for the MySQL root password. Enter the value of DB_ROOT_PASSWORD from your .env.

Or without the prompt:
docker compose exec db sh -c "mysql -uroot -p'$MYSQL_ROOT_PASSWORD' -e 'CREATE DATABASE IF NOT EXISTS library_test'"

2. Set the test environment and run PHPUnit

set "DB_HOST=127.0.0.1"
set "DB_PORT=3307"
set "DB_NAME=library_test"
set "DB_USER=root"
set "DB_PASSWORD=your_DB_ROOT_PASSWORD"

php vendor/bin/phpunit

Only integration tests:
php vendor/bin/phpunit --testsuite Integration --testdox

One-line version
set "DB_HOST=127.0.0.1" && set "DB_PORT=3307" && set "DB_NAME=library_test" && set "DB_USER=root" && set "DB_PASSWORD=your_DB_ROOT_PASSWORD" && php vendor/bin/phpunit

Notes:
- set only applies to the current Command Prompt window.
- Use DB_ROOT_PASSWORD from .env, not the application’s DB_PASSWORD.
- DB_PORT=3307 is the host port from DB_PORT_FORWARD.
- The integration tests reset tables inside library_test; do not point them at library.

On Windows PowerShell, set the variables with `$env:DB_HOST="127.0.0.1"` (and so on) before running PHPUnit.

## Database Across Environments

- **Same schema everywhere: yes.** `database/schema.sql` runs against the same `mysql:8.4` image in development, CI, and production.
- **Same live data everywhere: not recommended.** Sharing one database lets local experiments and integration tests corrupt production data.
- **Recommended setup:** one schema, one seed, one MySQL version, and a separate database instance per environment.

## CI/CD Pipeline

### Continuous Integration

`.github/workflows/ci.yml` runs on pushes and pull requests to `main` and `development`:

1. Checkout the repository.
2. Set up PHP 8.4 with `pdo_mysql`.
3. Install Composer dependencies.
4. Validate PHP syntax.
5. Run PHPUnit against a MySQL 8.4 service container.
6. Run `composer audit` for dependency vulnerabilities.
7. Build the Docker image.
8. Package `library-management-system.zip` and upload it as a workflow artifact.

The pipeline fails if any required step fails. Download the artifact from the Actions run page.

### Continuous Deployment

`.github/workflows/cd.yml` runs after the CI workflow succeeds on `main`:

1. Build the image and push it to GitHub Container Registry (`ghcr.io/<owner>/<repo>`).
2. If deployment is configured, connect over SSH and run `docker compose pull app && docker compose up -d`.

To enable the deploy job, create the repository variable `DEPLOY_HOST` and the secrets `DEPLOY_USER` and `DEPLOY_SSH_KEY`. Optional variables: `DEPLOY_PATH` (default `/opt/library-ims`) and `DEPLOY_PORT` (default `8080`). The server needs a copy of `compose.yaml` and `.env` with `APP_IMAGE=ghcr.io/<owner>/<repo>:latest`. If the package is private, run `docker login ghcr.io` on the server first.

### Scheduled Integration

`.github/workflows/scheduled-integration.yml` runs daily at 06:00 UTC and can be started manually. It runs on a GitHub-hosted runner, merges `feature/login-register` into a temporary branch, runs the full test suite and the Docker build, and never pushes. See `docs/3-SYSTEM-DESIGN.md`, section 11.3.

## Development Workflow

| Branch | Purpose |
|---|---|
| `main` | Stable release branch |
| `development` | Integration branch |
| `feature/*` | Feature development |
| `fix/*` | Bug fixes |

Changes are developed on feature branches and integrated into `development` through Pull Requests. Releases are merged from `development` to `main`, which triggers deployment.

## Project Documentation

| Document | Description |
|---|---|
| [Project Brief](docs/1-PROJECT-BRIEF.md) | Overview, objectives, scope, roles, constraints, and success criteria |
| [Requirement Analysis](docs/2-REQUIREMENTS.md) | Functional and non-functional requirements, priorities, acceptance criteria, and decisions |
| [System Design](docs/3-SYSTEM-DESIGN.md) | Architecture, routes, database, authentication, directory structure, frontend, Docker, Git, and CI/CD design |

## Team

- Brian Zakariya
- Fadlan Adli

## Project Status

**Current stage:** Authentication and roles, staff management, members, shelves, borrowing, returns, fines, sorting, cover images, CSV export, the sidebar, and the stylesheet split are implemented and covered by automated tests. Remaining work is limited to the known limitations listed in `docs/2-REQUIREMENTS.md`, section 6.
