# System Design

Status values follow the requirements document: **Implemented** or **Planned**.

## 1. Technology Stack

| Technology | Purpose |
|---|---|
| PHP 8.4 | Backend application development |
| Native PHP | Application logic without a framework |
| HTML5 | Page markup rendered through PHP |
| CSS3 | User interface styling, split per page or section |
| JavaScript | Frontend interactions (confirmation dialogs) |
| MySQL 8.4 | Relational database |
| Apache | Web server |
| Docker | Application containerization |
| Docker Compose | Container orchestration for local development |
| Git | Version control |
| GitHub | Repository hosting and collaboration |
| GitHub Actions | CI/CD automation |
| GitHub-hosted Runners | Workflow job execution environment |
| Composer | Dependency management |
| PHPUnit | Automated testing |

---

## 2. Application Architecture

The application uses a simple modular architecture with separated responsibilities.

### 2.1 Architecture Components

| Component | Responsibility | Status |
|---|---|---|
| Browser | Displays the application and sends HTTP requests | Implemented |
| Apache | Handles HTTP requests and executes PHP | Implemented |
| Entry Point (`public/index.php`) | Receives incoming requests, boots the router | Implemented |
| Router | Determines which controller handles a request | Implemented |
| Middleware | Checks login and role before a controller runs | Implemented |
| Controller | Processes requests, validation, and responses | Implemented |
| Model | Handles database operations | Implemented |
| View | Renders the user interface using PHP and HTML | Implemented |
| Database | Stores application data | Implemented |

### 2.2 Application Request Flow

1. The user accesses the application through a browser.
2. Apache receives the HTTP request.
3. The request is processed through the application entry point.
4. The router matches the method and path to a handler.
5. The middleware checks the route's access level (`guest`, `auth`, or `admin`). Unauthenticated requests redirect to `/login`, and Staff requesting an admin route receive HTTP 403.
6. The controller processes the request.
7. The model performs database operations when required.
8. The controller passes data to the appropriate view.
9. The view generates the HTML response.
10. The response is returned to the browser.

Business rules that span several models, such as borrowing (check availability, check member status, insert loan), belong in a service class so that controllers stay thin. `LoanService` and `FineService` hold these rules (see section 6.3).

---

## 3. Routes

### 3.1 Routes Used by the Application

| Method | Path | Controller Action |
|---|---|---|
| GET | `/` | `DashboardController::index` |
| GET | `/books` | `BookController::index` |
| GET | `/books/export` | `BookController::export` |
| GET | `/books/create` | `BookController::create` |
| POST | `/books` | `BookController::store` |
| GET | `/books/{id}` | `BookController::show` |
| GET | `/books/{id}/edit` | `BookController::edit` |
| POST | `/books/{id}` | `BookController::update` |
| POST | `/books/{id}/delete` | `BookController::destroy` |
| GET | `/categories` | `CategoryController::index` |
| POST | `/categories` | `CategoryController::store` |
| POST | `/categories/{id}` | `CategoryController::update` |
| POST | `/categories/{id}/delete` | `CategoryController::destroy` |

### 3.2 Routes for Authentication, Staff, and Circulation

| Method | Path | Role | Controller Action |
|---|---|---|---|
| GET, POST | `/login` | Guest | `AuthController::login` |
| POST | `/logout` | Any | `AuthController::logout` |
| GET | `/shelves` | Admin, Staff | `ShelfController::index` |
| POST | `/shelves` | Admin, Staff | `ShelfController::store` |
| POST | `/shelves/{id}` | Admin, Staff | `ShelfController::update` |
| POST | `/shelves/{id}/delete` | Admin, Staff | `ShelfController::destroy` |
| GET | `/members` | Admin, Staff | `MemberController::index` |
| GET | `/members/create` | Admin, Staff | `MemberController::create` |
| POST | `/members` | Admin, Staff | `MemberController::store` |
| GET | `/members/{id}` | Admin, Staff | `MemberController::show` |
| GET | `/members/{id}/edit` | Admin, Staff | `MemberController::edit` |
| POST | `/members/{id}` | Admin, Staff | `MemberController::update` |
| GET | `/borrow` | Admin, Staff | `LoanController::create` |
| POST | `/borrow` | Admin, Staff | `LoanController::store` |
| GET | `/returns` | Admin, Staff | `ReturnController::index` |
| POST | `/returns/{id}` | Admin, Staff | `ReturnController::store` |
| GET | `/fines` | Admin, Staff | `FineController::index` |
| POST | `/fines/{id}/pay` | Admin, Staff | `FineController::pay` |
| POST | `/fines/{id}/waive` | Admin | `FineController::waive` |
| GET | `/staff` | Admin | `StaffController::index` |
| GET | `/staff/create` | Admin | `StaffController::create` |
| POST | `/staff` | Admin | `StaffController::store` |
| GET | `/staff/{id}/edit` | Admin | `StaffController::edit` |
| POST | `/staff/{id}` | Admin | `StaffController::update` |
| POST | `/staff/{id}/status` | Admin | `StaffController::toggleStatus` |
| POST | `/staff/{id}/password` | Admin | `StaffController::resetPassword` |

The access level of each route is set in `public/index.php`: `guest` for the login page, `auth` for Admin and Staff, and `admin` for Admin only. Members are not deleted, so there is no member delete route (see requirements, section 6, decision 5).

---

## 4. Database Design

The application uses MySQL as its relational database. `database/schema.sql` is the single source of truth and runs against the same `mysql:8.4` image in development, CI, and production.

### 4.1 Tables Created in the First Release

#### Categories Table

| Column | Data Type | Description |
|---|---|---|
| id | INT UNSIGNED | Primary key |
| name | VARCHAR(100) | Category name, unique |
| created_at | DATETIME | Creation timestamp |
| updated_at | DATETIME | Last update timestamp |

#### Books Table

| Column | Data Type | Description |
|---|---|---|
| id | INT UNSIGNED | Primary key |
| isbn | VARCHAR(20) | Unique ISBN |
| title | VARCHAR(255) | Book title, indexed |
| author | VARCHAR(255) | Author name, indexed |
| category_id | INT UNSIGNED | Category foreign key |
| shelf_id | INT UNSIGNED NULL | Shelf foreign key, NULL when the book is not shelved |
| publisher | VARCHAR(255) | Publisher name |
| publication_year | YEAR | Publication year |
| total_copies | INT UNSIGNED | Total book copies, default 0 |
| description | TEXT NULL | Book description |
| cover_image | VARCHAR(255) NULL | File name of the cover image in `public/assets/images/covers` |
| created_at | DATETIME | Creation timestamp |
| updated_at | DATETIME | Last update timestamp |

### 4.2 Tables Added in the Second Version

#### Users Table

| Column | Data Type | Description |
|---|---|---|
| id | INT UNSIGNED | Primary key |
| name | VARCHAR(100) | Full name |
| username | VARCHAR(50) | Unique login name |
| password_hash | VARCHAR(255) | Output of `password_hash()` |
| role | ENUM('admin','staff') | Access role |
| is_active | TINYINT(1) | Deactivated users cannot log in |
| created_at | DATETIME | Creation timestamp |
| updated_at | DATETIME | Last update timestamp |

#### Shelves Table

| Column | Data Type | Description |
|---|---|---|
| id | INT UNSIGNED | Primary key |
| code | VARCHAR(20) | Unique shelf code, for example `A-01` |
| name | VARCHAR(100) | Name or location description |
| created_at | DATETIME | Creation timestamp |
| updated_at | DATETIME | Last update timestamp |

#### Members Table

| Column | Data Type | Description |
|---|---|---|
| id | INT UNSIGNED | Primary key |
| member_code | VARCHAR(20) | Unique member code |
| full_name | VARCHAR(255) | Full name |
| phone | VARCHAR(30) NULL | Contact number |
| email | VARCHAR(255) NULL | Contact email |
| address | TEXT NULL | Address |
| status | ENUM('active','suspended') | Suspended members cannot borrow |
| created_at | DATETIME | Creation timestamp |
| updated_at | DATETIME | Last update timestamp |

#### Loans Table

| Column | Data Type | Description |
|---|---|---|
| id | INT UNSIGNED | Primary key |
| book_id | INT UNSIGNED | Book foreign key, ON DELETE RESTRICT |
| member_id | INT UNSIGNED | Member foreign key, ON DELETE RESTRICT |
| borrowed_by | INT UNSIGNED | User who recorded the loan |
| borrowed_at | DATETIME | Loan start |
| due_date | DATE | Date the book is due |
| returned_at | DATETIME NULL | NULL while the loan is active |
| returned_by | INT UNSIGNED NULL | User who recorded the return |
| created_at | DATETIME | Creation timestamp |
| updated_at | DATETIME | Last update timestamp |

#### Fines Table

| Column | Data Type | Description |
|---|---|---|
| id | INT UNSIGNED | Primary key |
| loan_id | INT UNSIGNED | Loan foreign key, unique (one fine per loan) |
| days_overdue | INT UNSIGNED | Overdue days at the time of return |
| amount | DECIMAL(12,2) | Fine amount, calculated at return |
| status | ENUM('unpaid','paid','waived') | Fine status |
| paid_at | DATETIME NULL | Payment timestamp |
| created_at | DATETIME | Creation timestamp |
| updated_at | DATETIME | Last update timestamp |

#### Changes to Books Table

Adds `shelf_id INT UNSIGNED NULL`, a foreign key to `shelves (id)` with `ON DELETE RESTRICT`, and `cover_image VARCHAR(255) NULL`.

### 4.3 Entity Relationship

- A category has many books. Each book belongs to one category.
- A shelf has many books. Each book belongs to zero or one shelf.
- A book has many loans. A member has many loans. Each loan belongs to one book and one member.
- A loan has at most one fine.
- A user records many loans and returns.

### 4.4 Availability and Loan Rules

Books do not track individual copies. Available copies are calculated as:

```
available = total_copies - COUNT(loans WHERE book_id = ? AND returned_at IS NULL)
```

Borrowing runs in one transaction (`LoanService::borrow`). The member row is locked with `SELECT ... FOR UPDATE`, then the book row. Inside the lock the service checks the member's status, unpaid fines, active loan count, duplicate loans, and available copies, and only then inserts the loan. Locking both rows stops two staff members from lending the last copy, or one member from exceeding the loan limit, at the same time.

Fine calculation at return (`LoanService::returnLoan`, `FineService::calculate`):

```
days_overdue = max(0, days between due_date and returned_at date)
amount = days_overdue * fine_per_day
```

Both values are stored on the fine row so that changing the configured rate later does not change past fines.

### 4.5 Database Rules

- ISBN must be unique.
- Book title and author are required.
- Category must reference an existing category.
- Total copies must be a non-negative integer.
- Database constraints shall be used to maintain data integrity.
- Database operations shall use prepared statements.
- A book that is on loan or has any loan record cannot be deleted (the foreign key blocks it, and the controller shows a message).
- A shelf with books cannot be deleted.

---

## 5. Authentication and Authorization

### 5.1 Login

- Username and password are checked with `password_verify()`.
- After a successful login, call `session_regenerate_id(true)` and store `user_id` and `role` in the session.
- Failed logins show a generic message ("Invalid username or password") so that usernames cannot be guessed from the message.
- Unknown usernames still run `password_verify()` against a dummy hash, so the response time does not reveal which usernames exist.
- Logout clears the session data and regenerates the session ID. Logout uses POST with a CSRF token.
- Inactive accounts are logged out on their next request, so deactivating a user takes effect immediately.

### 5.2 Route Protection

Routes are declared with a required role in the router, for example:

- `guest`: `/login`
- `auth`: any logged-in active user
- `admin`: only users with role `admin`

The router checks the requirement before calling the controller. Staff requesting an admin route receive HTTP 403.

### 5.3 Staff Account Rules

- Only Admin can create, edit, deactivate, or reset the password of a staff account.
- Admin cannot deactivate or change the role of their own account.
- The first admin account is created with `php bin/create-admin.php <username> "<Full Name>"`, with the password read from standard input. It is not created by the seed file (see requirements, section 6, decision 6).

---

## 6. Application Directory Structure

### 6.1 Application Structure

```text
library-ims/
├── app/
│   ├── Controllers/
│   │   ├── AuthController.php
│   │   ├── BookController.php
│   │   ├── CategoryController.php
│   │   ├── DashboardController.php
│   │   ├── FineController.php
│   │   ├── LoanController.php
│   │   ├── MemberController.php
│   │   ├── ReturnController.php
│   │   ├── ShelfController.php
│   │   └── StaffController.php
│   ├── Models/
│   │   ├── Book.php
│   │   ├── Category.php
│   │   ├── Fine.php
│   │   ├── Loan.php
│   │   ├── Member.php
│   │   ├── Shelf.php
│   │   └── User.php
│   ├── Services/
│   │   ├── CoverStorage.php
│   │   ├── FineService.php
│   │   └── LoanService.php
│   ├── Core/
│   │   ├── Auth.php
│   │   ├── Database.php
│   │   ├── Middleware.php
│   │   ├── Router.php
│   │   ├── Validator.php
│   │   └── helpers.php
│   └── views/
│       ├── auth/
│       │   └── login.php
│       ├── books/
│       │   ├── _form.php
│       │   ├── create.php
│       │   ├── detail.php
│       │   ├── edit.php
│       │   └── index.php
│       ├── categories/
│       │   └── index.php
│       ├── dashboard/
│       │   └── index.php
│       ├── errors/
│       │   └── error.php
│       ├── fines/
│       │   └── index.php
│       ├── layouts/
│       │   ├── footer.php
│       │   ├── header.php
│       │   ├── pagination.php
│       │   └── sidebar.php
│       ├── loans/
│       │   └── create.php
│       ├── members/
│       │   ├── _form.php
│       │   ├── create.php
│       │   ├── detail.php
│       │   ├── edit.php
│       │   └── index.php
│       ├── returns/
│       │   └── index.php
│       ├── shelves/
│       │   └── index.php
│       └── staff/
│           ├── _form.php
│           ├── create.php
│           ├── edit.php
│           └── index.php
├── bin/
│   └── create-admin.php
├── config/
│   └── config.php
├── database/
│   ├── migrations/
│   │   └── 002_auth_and_circulation.sql
│   ├── schema.sql
│   └── seed.sql
├── docker/
│   └── apache-vhost.conf
├── docs/
│   ├── 1-PROJECT-BRIEF.md
│   ├── 2-REQUIREMENTS.md
│   └── 3-SYSTEM-DESIGN.md
├── public/
│   ├── index.php
│   ├── .htaccess
│   └── assets/
│       ├── css/
│       │   ├── base.css
│       │   ├── layout.css
│       │   ├── components.css
│       │   └── pages/
│       │       ├── auth.css
│       │       ├── books.css
│       │       ├── categories.css
│       │       ├── dashboard.css
│       │       ├── fines.css
│       │       ├── loans.css
│       │       ├── members.css
│       │       ├── returns.css
│       │       ├── shelves.css
│       │       └── staff.css
│       ├── images/
│       │   └── covers/          (uploaded book covers, not committed)
│       └── js/
│           └── app.js
├── tests/
│   ├── Unit/
│   │   ├── CirculationValidatorTest.php
│   │   ├── CoverStorageTest.php
│   │   └── ValidatorTest.php
│   └── Integration/
│       ├── IntegrationTestCase.php
│       ├── AuthTest.php
│       ├── BookTest.php
│       ├── FineTest.php
│       ├── LoanTest.php
│       ├── MemberTest.php
│       ├── ShelfTest.php
│       └── StaffTest.php
├── .github/
│   └── workflows/
│       ├── ci.yml
│       ├── cd.yml
│       └── scheduled-integration.yml
├── Dockerfile
├── compose.yaml
├── composer.json
├── composer.lock
├── phpunit.xml
├── .dockerignore
├── .env
├── .env.example
├── .gitignore
└── README.md
```

Each controller handles one area of the application. Models contain the SQL for one table or related tables. Services hold rules that change several tables at once: borrowing and returns (`LoanService`), paying and waiving fines (`FineService`), and storing cover images (`CoverStorage`). Schema changes after the first release go into `database/migrations/` as numbered SQL files. `schema.sql` always describes the full current schema, so a fresh database can be created from it alone.

### 6.2 Application Components

| File | Responsibility | Status |
|---|---|---|
| `public/index.php` | Application entry point | Implemented |
| `Router.php` | Routing by method and path | Implemented |
| `BookController.php` | Handles book CRUD requests | Implemented |
| `CategoryController.php` | Handles category management requests | Implemented |
| `DashboardController.php` | Dashboard summary | Implemented |
| `Book.php` | Handles book database operations | Implemented |
| `Category.php` | Handles category database operations | Implemented |
| `Database.php` | Manages database connections | Implemented |
| `Validator.php` | Handles input validation | Implemented |
| `AuthController.php` | Login and logout | Implemented |
| `StaffController.php` | Staff account management | Implemented |
| `ShelfController.php` | Shelf management | Implemented |
| `MemberController.php` | Member management | Implemented |
| `LoanController.php` | Borrowing | Implemented |
| `ReturnController.php` | Returns | Implemented |
| `FineController.php` | Fine list, payment, waiver | Implemented |
| `LoanService.php` | Borrowing rules and transaction | Implemented |
| `FineService.php` | Fine calculation | Implemented |
| `Auth.php` | Session login state and current user | Implemented |
| `Middleware.php` | Role checks used by the router | Implemented |
| `CoverStorage.php` | Validates and stores book cover images | Implemented |
| `bin/create-admin.php` | Creates the first admin account from the command line | Implemented |

All application pages use PHP files containing HTML markup and PHP logic. Separate HTML files shall not be used for application views.

---

## 7. Frontend Design

### 7.1 Sidebar Navigation

The sidebar groups links under labeled sections. Items are hidden when the current role cannot access them.

```
OVERVIEW
- Dashboard

CATALOG
- Books
- Categories
- Shelves

CIRCULATION
- Borrow
- Returns
- Fines

MEMBERS
- Members

ADMINISTRATION
- Staff
```

The `ADMINISTRATION` section is visible only to Admin. The sidebar is built in `layouts/sidebar.php` from a list of sections, and the current page is highlighted. The logged-in user's name, role, and a logout button appear at the bottom of the sidebar.

### 7.2 Stylesheet Split

The former single `public/assets/css/style.css` has been split by page or section, so each page loads only what it needs. Badges (`.badge-*`) are shared, so they live in `components.css`. The tab strip used on the Fines page lives in `pages/fines.css`.

| File | Contents (from current style.css) |
|---|---|
| `base.css` | Root variables, body, links, typography |
| `layout.css` | Layout, sidebar, sidebar groups and links, content area, topbar |
| `components.css` | Panels, tables, buttons, alerts, forms, fields, errors, search, toolbar, pagination, details list, muted text, responsive rules |
| `pages/auth.css` | Login page |
| `pages/dashboard.css` | Stat cards |
| `pages/books.css` | Book listing and book form specifics |
| `pages/categories.css` | Category list and inline form |
| `pages/shelves.css` | Shelf list |
| `pages/members.css` | Member list and detail |
| `pages/loans.css` | Borrow form |
| `pages/returns.css` | Active loans list |
| `pages/fines.css` | Fine list and status badges |
| `pages/staff.css` | Staff list and form |

The layout loads `base.css`, `layout.css`, and `components.css` on every page. `header.php` accepts an optional list of page stylesheets, so each controller can request only its own file:

```php
render('books/index', [
    'title' => 'Books',
    'styles' => ['pages/books.css'],
    // ...
]);
```

The header turns this list into `<link>` tags after the shared files. Shared styles are never duplicated in page files.

### 7.3 Role-Based UI

The sidebar and action buttons depend on the role. Hidden links are not a security control. Every route still checks the role on the server (see section 5.2).

---

## 8. Docker Design

Docker is used to provide a consistent development and execution environment.

### 8.1 Containers

| Container | Technology | Responsibility |
|---|---|---|
| app | PHP 8.4 + Apache | Runs the web application |
| db | MySQL 8.4 | Stores application data |
| phpmyadmin | phpMyAdmin (optional, `tools` profile) | Database browsing during development |

### 8.2 Docker Responsibilities

- Provide the PHP runtime.
- Provide the Apache web server.
- Provide the MySQL database.
- Configure communication between containers.
- Manage environment variables.
- Provide persistent database storage.
- Standardize the development environment.

### 8.3 Docker Compose

Docker Compose manages the application and database containers.

The application is accessible through a local browser at `http://localhost:8080`. MySQL is exposed on host port `3307`. Both can be changed in `.env`.

Start the environment:

```bash
cp .env.example .env
docker compose up -d --build
```

Stop the environment (data is kept):

```bash
docker compose down
```

Reset the database (deletes all data):

```bash
docker compose down -v
docker compose up -d
```

View container logs:

```bash
docker compose logs -f
```

Start phpMyAdmin (optional):

```bash
docker compose --profile tools up -d phpmyadmin
```

The MySQL database uses persistent storage through Docker volumes. `schema.sql` and `seed.sql` run automatically the first time the volume is created.

### 8.4 Environment Variables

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
| `FINE_PER_DAY` | Daily fine rate in rupiah | `1000` |
| `LOAN_DAYS` | Loan period in days | `14` |
| `MAX_ACTIVE_LOANS` | Maximum active loans per member | `3` |

`.env` is ignored by Git. Commit only `.env.example`.

---

## 9. Database Across Environments

- **Same schema everywhere: yes.** `database/schema.sql` runs against the same `mysql:8.4` image in development, CI, and production.
- **Same live data everywhere: not recommended.** Sharing one database lets local experiments and integration tests corrupt production data.
- **Recommended setup:** one schema, one seed, one MySQL version, and a separate database instance per environment. Development uses the `db` service in `compose.yaml`, CI uses an ephemeral MySQL service container, and production uses its own MySQL container or managed database.

---

## 10. Git and GitHub Workflow

The project uses Git and GitHub for version control and collaboration.

### 10.1 Branch Strategy

| Branch | Purpose |
|---|---|
| `main` | Stable release branch |
| `development` | Integration branch |
| `feature/*` | Feature development |
| `fix/*` | Bug fixes |

The branch name for integration is `development`. Earlier documents used `develop`; the current repository uses `development`.

### 10.2 Branch Examples

```text
feature/login-register
feature/book-crud
feature/circulation
feature/member-management
feature/shelf-management
fix/isbn-validation
```

The `feature/login-register` branch holds the work for this version: authentication, staff management, members, shelves, circulation, and fines. Commit that work to the branch and open a Pull Request to `development`.

### 10.3 Development Workflow

1. Clone the repository.
2. Checkout the `development` branch.
3. Create a feature branch.
4. Develop the feature.
5. Commit the changes.
6. Push the feature branch.
7. Create a Pull Request to `development`.
8. GitHub Actions executes CI checks.
9. Merge the Pull Request after required checks pass.
10. Create a release Pull Request from `development` to `main`.
11. Execute CI checks before merging the release.

Direct commits to `main` and `development` shall be avoided.

---

## 11. GitHub Actions and Runner Design

GitHub Actions automates the project's CI/CD processes.

### 11.1 CI Workflow (`ci.yml`) (Implemented)

Triggers on push and pull request to `main` and `development`. Runs on `ubuntu-latest`.

1. Checkout the repository.
2. Set up PHP 8.4 with `pdo_mysql` and `mbstring`.
3. Install Composer dependencies.
4. Validate PHP syntax.
5. Apply `database/schema.sql` to a MySQL 8.4 service container.
6. Run PHPUnit.
7. Run `composer audit` for dependency vulnerabilities.
8. Build the Docker image.
9. Package `library-management-system.zip` and upload it as a workflow artifact.

### 11.2 CD Workflow (`cd.yml`) (Implemented)

Runs after the CI workflow succeeds on `main`. Runs on `ubuntu-latest`.

1. Build the image and push it to GitHub Container Registry (`ghcr.io/<owner>/<repo>`), tagged `latest` and with the commit SHA.
2. If the repository variable `DEPLOY_HOST` is set, connect over SSH and run `docker compose pull app && docker compose up -d`. The job uses the `production` environment.

To enable the deploy job, create the repository variable `DEPLOY_HOST` and the secrets `DEPLOY_USER` and `DEPLOY_SSH_KEY`. Optional variables: `DEPLOY_PATH` (default `/opt/library-ims`) and `DEPLOY_PORT` (default `8080`).

### 11.3 Scheduled Integration Workflow (`scheduled-integration.yml`) (Implemented)

Runs every day at 06:00 UTC and can be started manually. It runs on `ubuntu-latest` with a MySQL 8.4 service container, and it never pushes to a branch:

1. Checks out the repository with full history and fetches all branches.
2. Creates a temporary local branch from `origin/development` and merges `origin/feature/login-register` into it. A conflict fails the run.
3. Installs dependencies, applies `database/schema.sql` to `library_test`, and runs the full PHPUnit suite.
4. Builds the Docker image.

The job has `contents: read` permission. Because it does not push, a broken merge or a failing test only fails the run. It cannot change `development`. A run that stays green means the combined code passes its tests.

### 11.4 Runner Design

The project uses GitHub-hosted runners (`ubuntu-latest`) for CI and CD. No self-hosted runner is needed for the current implementation.

---

## 12. Testing Design

| Test Type | Location | Requires Database | Status |
|---|---|---|---|
| Unit: book, category, staff, member, and shelf validation | `tests/Unit/ValidatorTest.php`, `tests/Unit/CirculationValidatorTest.php` | No | Implemented |
| Unit: cover image storage rules | `tests/Unit/CoverStorageTest.php` | No | Implemented |
| Integration: book CRUD, search, sorting, shelves, pagination, category rules | `tests/Integration/BookTest.php` | Yes | Implemented |
| Integration: authentication, deactivated accounts, role checks | `tests/Integration/AuthTest.php` | Yes | Implemented |
| Integration: staff account management | `tests/Integration/StaffTest.php` | Yes | Implemented |
| Integration: members | `tests/Integration/MemberTest.php` | Yes | Implemented |
| Integration: shelves | `tests/Integration/ShelfTest.php` | Yes | Implemented |
| Integration: borrowing, returns, limits, suspension | `tests/Integration/LoanTest.php` | Yes | Implemented |
| Integration: fines, payment, waiver, reactivation | `tests/Integration/FineTest.php` | Yes | Implemented |

Integration tests use a separate database (`library_test`). Before the first test, `IntegrationTestCase` drops and recreates every table from `database/schema.sql`, and it truncates the tables before each test. The test database is created in CI automatically. Locally, run:

```bash
docker compose exec db mysql -uroot -prootsecret -e "CREATE DATABASE IF NOT EXISTS library_test"
DB_HOST=127.0.0.1 DB_PORT=3307 DB_NAME=library_test DB_USER=root DB_PASSWORD=rootsecret vendor/bin/phpunit
```

Integration tests skip when MySQL cannot be reached. CI always starts a MySQL service, so the tests run there; a skip on CI would point to a configuration problem.