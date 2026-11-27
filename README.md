# Library Management System

A web-based Library Management System developed using native PHP and MySQL.

This project is a collaborative development practice project covering application development, containerization, automated testing, and CI/CD pipelines with GitHub Actions.

## Project Objectives

- Develop a Library Management System with Book CRUD functionality.
- Implement a web application using native PHP.
- Use MySQL as the relational database.
- Standardize the development environment using Docker and Docker Compose.
- Practice collaborative development using Git and GitHub.
- Implement CI/CD automation using GitHub Actions.
- Understand GitHub-hosted runners and pipeline execution.

## Technology Stack

| Technology | Purpose |
|---|---|
| PHP 8.4 | Backend development |
| Native PHP | Application development without a framework |
| HTML5 | Page markup |
| CSS3 | User interface styling |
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

## Project Scope

### In Scope

- Dashboard with book, category, and copy totals plus recently added books
- Book listing with pagination
- Add, view, update, and delete books
- Search books by title, author, or ISBN
- Book category management
- Input validation and ISBN uniqueness
- Database integration with prepared statements
- Docker environment
- Automated unit and integration testing
- CI/CD pipeline

### Out of Scope

- Book borrowing and returning
- Member management
- Fine calculation
- Book reservation system
- Barcode scanning
- Book recommendation system

These features may be considered for future development.

## Quick Start

Requirements: Docker and Docker Compose.

```bash
cp .env.example .env
docker compose up -d --build
```

Open <http://localhost:8080>.

The database container creates the schema and demo data automatically the first time its volume is created. To reset the database:

```bash
docker compose down -v
docker compose up -d
```

Useful commands:

```bash
docker compose logs -f          # follow logs
docker compose down             # stop containers (data is kept)
docker compose exec db sh -c 'mysql -uroot -p"$MYSQL_ROOT_PASSWORD" library'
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
│   ├── Controllers/        # Book, Category, Dashboard controllers
│   ├── Core/               # Database, Router, Validator, helpers
│   ├── Models/             # Book, Category
│   └── views/              # PHP templates and layout
├── config/config.php       # Configuration from environment variables
├── database/               # schema.sql and seed.sql
├── docker/                 # Apache virtual host
├── public/                 # Document root (index.php, assets)
├── tests/                  # PHPUnit unit and integration tests
├── .github/workflows/      # CI and CD pipelines
├── Dockerfile
├── compose.yaml
├── composer.json
└── phpunit.xml
```

All requests enter through `public/index.php`; `App\Core\Router` maps the path to a controller, controllers use models, and views render the HTML.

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
| `APP_IMAGE` | Prebuilt image used by CD | local build |

`.env` is ignored by Git. Commit only `.env.example`.

## Testing

Install dependencies and run the suite:

```bash
composer install
vendor/bin/phpunit
```

- `tests/Unit` tests validation and runs without a database.
- `tests/Integration` tests book CRUD, search, pagination, and category rules against MySQL. These tests skip automatically when MySQL is unreachable.

To run integration tests against the Docker database, create a separate test database first (the tests truncate only this database):

```bash
docker compose exec db mysql -uroot -prootsecret -e "CREATE DATABASE IF NOT EXISTS library_test"
DB_HOST=127.0.0.1 DB_PORT=3307 DB_NAME=library_test DB_USER=root DB_PASSWORD=rootsecret \
  vendor/bin/phpunit
```

On Windows PowerShell, set the variables with `$env:DB_HOST="127.0.0.1"` (and so on) before running PHPUnit.

## Database Across Environments

The short answer: **the schema and database engine can be identical in every environment, but the data should not be shared.**

- **Same schema everywhere: yes.** `database/schema.sql` is the single source of truth and runs against the same `mysql:8.4` image in development, CI, and production. `database/seed.sql` provides the same starting data.
- **Same live data everywhere: technically possible, not recommended.** You could point `DB_HOST`, `DB_NAME`, `DB_USER`, and `DB_PASSWORD` of every environment at one MySQL server. That makes local experiments and integration tests able to corrupt production data, exposes the database to more networks, and removes the ability to test destructive changes safely.
- **Recommended setup:** one schema, one seed, one MySQL version, but a separate database instance per environment. Development uses the `db` service in `compose.yaml`, CI uses an ephemeral MySQL service container, and production uses its own MySQL container or managed database. All three apply the same `schema.sql`.

If the assignment requires a single shared database, set the same `DB_*` values in every environment and do not run the integration tests against it (they delete rows). CI would also need network access to that server.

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

To enable the deploy job, create the repository variable `DEPLOY_HOST` and the secrets `DEPLOY_USER` and `DEPLOY_SSH_KEY`. Optional variables: `DEPLOY_PATH` (default `/opt/library-ims`) and `DEPLOY_PORT` (default `8080`). The server needs a copy of `compose.yaml` and `.env` with `APP_IMAGE=ghcr.io/<owner>/<repo>:latest`; if the package is private, run `docker login ghcr.io` on the server first.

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
| [Project Brief](docs/1-PROJECT-BRIEF.md) | Project overview, objectives, scope, constraints, and success criteria |
| [Requirement Analysis](docs/2-REQUIREMENTS.md) | Functional requirements, non-functional requirements, priorities, and acceptance criteria |
| [System Design](docs/3-SYSTEM-DESIGN.md) | Technology stack, architecture, database design, directory structure, and CI/CD design |

## Team

- Brian Zakariya
- [Team Member Name]

## Project Status

**Current Stage:** Application implemented; Docker, tests, and CI/CD configured.

Book CRUD, search, pagination, categories, dashboard, validation, Docker Compose, PHPUnit tests, and GitHub Actions workflows are in place.
