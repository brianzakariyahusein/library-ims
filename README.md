# Library Management System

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
| Staff | Everything except creating, editing, or deleting staff accounts |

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

## Project Scope

### Implemented

- Dashboard with book, category, and copy totals plus recently added books
- Book listing with pagination and search (title, author, ISBN)
- Add, view, update, and delete books
- Book category management
- Input validation and ISBN uniqueness
- Database integration with prepared statements
- CSRF protection on all state-changing requests
- Docker environment
- Automated unit and integration tests
- CI/CD pipeline

### Planned

- Login and logout, with role-based access (Admin, Staff)
- Staff management (Admin only)
- Member management
- Shelf management
- Borrowing, returns, and fines
- Sidebar navigation grouped by section
- Book sorting
- Book cover images
- CSV export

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
│   ├── Controllers/        # Book, Category, Dashboard (Planned: Auth, Staff, Shelf, Member, Loan, Return, Fine)
│   ├── Core/               # Database, Router, Validator, helpers (Planned: Auth, Middleware)
│   ├── Models/             # Book, Category (Planned: User, Shelf, Member, Loan, Fine)
│   ├── Services/           # Planned: LoanService, FineService
│   └── views/              # PHP templates and layouts
├── config/config.php       # Configuration from environment variables
├── database/               # schema.sql and seed.sql (Planned: migrations/)
├── docker/                 # Apache virtual host
├── docs/                   # Project brief, requirements, system design
├── public/                 # Document root (index.php, assets)
│   └── assets/css/         # base, layout, components, and pages/ (Planned split)
├── tests/                  # PHPUnit unit and integration tests
├── .github/workflows/      # CI, CD, and scheduled integration
├── Dockerfile
├── compose.yaml
├── composer.json
└── phpunit.xml
```

All requests enter through `public/index.php`. `App\Core\Router` maps the method and path to a controller, controllers use models, and views render the HTML.

### Stylesheets (Planned)

The current `public/assets/css/style.css` is a single file. It will be split:

- `base.css`, `layout.css`, and `components.css` load on every page.
- `pages/*.css` (for example `pages/books.css`) load only on their own page. Each controller lists the page stylesheets it needs.

See `docs/3-SYSTEM-DESIGN.md`, section 7.2.

### Sidebar (Planned)

The sidebar groups links under labeled sections: Overview, Catalog, Circulation, Members, and Administration. Items the current role cannot access are hidden. See `docs/2-REQUIREMENTS.md`, FR-17.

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
| `FINE_PER_DAY` | Daily fine rate (Planned) | to be decided |
| `LOAN_DAYS` | Loan period in days (Planned) | `14` |
| `MAX_ACTIVE_LOANS` | Loan limit per member (Planned) | `3` |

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

`.github/workflows/scheduled-integration.yml` runs daily at 06:00 UTC and can be started manually. This workflow is under review: it currently uses a self-hosted runner and does not run the test suite. See `docs/3-SYSTEM-DESIGN.md`, section 11.3.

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
| [Requirement Analysis](docs/2-REQUIREMENTS.md) | Functional and non-functional requirements, priorities, acceptance criteria, and open questions |
| [System Design](docs/3-SYSTEM-DESIGN.md) | Architecture, routes, database, authentication, directory structure, frontend, Docker, Git, and CI/CD design |

## Team

- Brian Zakariya
- [Team Member Name]

## Project Status

**Current Stage:** Book management, categories, dashboard, validation, Docker Compose, tests, and CI/CD are implemented. Authentication and the circulation features (members, shelves, borrowing, returns, fines) are planned and in progress on `feature/login-register`.