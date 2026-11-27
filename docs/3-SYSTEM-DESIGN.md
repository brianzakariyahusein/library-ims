# System Design

## 1. Technology Stack

The project will use the following technologies:

| Technology | Purpose |
|---|---|
| PHP 8.4 | Backend application development |
| Native PHP | Application logic without a framework |
| HTML5 | Page markup rendered through PHP |
| CSS3 | User interface styling |
| JavaScript | Frontend interactions |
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

The application will use a simple modular architecture with separated responsibilities.

### 2.1 Architecture Components

| Component | Responsibility |
|---|---|
| Browser | Displays the application and sends HTTP requests |
| Apache | Handles HTTP requests and executes PHP |
| Entry Point | Receives incoming requests |
| Router | Determines which controller handles a request |
| Controller | Processes requests, validation, and responses |
| Model | Handles database operations |
| View | Renders the user interface using PHP and HTML |
| Database | Stores application data |

### 2.2 Application Request Flow

1. The user accesses the application through a browser.
2. Apache receives the HTTP request.
3. The request is processed through the application entry point.
4. The router determines the appropriate controller.
5. The controller processes the request.
6. The model performs database operations when required.
7. The controller passes data to the appropriate view.
8. The view generates the HTML response.
9. The response is returned to the browser.

---

## 3. Database Design

The application will use MySQL as its relational database.

### 3.1 Categories Table

| Column | Data Type | Description |
|---|---|---|
| id | INT | Primary key |
| name | VARCHAR(100) | Category name |
| created_at | DATETIME | Creation timestamp |
| updated_at | DATETIME | Last update timestamp |

### 3.2 Books Table

| Column | Data Type | Description |
|---|---|---|
| id | INT | Primary key |
| isbn | VARCHAR(20) | Unique ISBN |
| title | VARCHAR(255) | Book title |
| author | VARCHAR(255) | Author name |
| category_id | INT | Category foreign key |
| publisher | VARCHAR(255) | Publisher name |
| publication_year | YEAR | Publication year |
| total_copies | INT | Total book copies |
| description | TEXT | Book description |
| created_at | DATETIME | Creation timestamp |
| updated_at | DATETIME | Last update timestamp |

### 3.3 Entity Relationship

Categories have a one-to-many relationship with books.

One category may contain multiple books, while each book belongs to one category.

### 3.4 Database Rules

- ISBN must be unique.
- Book title and author are required.
- Category must reference an existing category.
- Total copies must be a non-negative integer.
- Database constraints shall be used to maintain data integrity.
- Database operations shall use prepared statements.

---

## 4. Application Directory Structure

The project will use a modular PHP directory structure.

```text
library-management-system/
├── app/
│   ├── Controllers/
│   │   ├── BookController.php
│   │   ├── CategoryController.php
│   │   └── DashboardController.php
│   ├── Models/
│   │   ├── Book.php
│   │   └── Category.php
│   ├── views/
│   │   ├── layouts/
│   │   │   ├── header.php
│   │   │   ├── sidebar.php
│   │   │   └── footer.php
│   │   ├── dashboard/
│   │   │   └── index.php
│   │   ├── books/
│   │   │   ├── index.php
│   │   │   ├── create.php
│   │   │   ├── detail.php
│   │   │   └── edit.php
│   │   └── categories/
│   │       └── index.php
│   └── Core/
│       ├── Database.php
│       ├── Router.php
│       └── Validator.php
├── config/
│   └── config.php
├── database/
│   ├── schema.sql
│   └── seed.sql
├── public/
│   ├── index.php
│   ├── .htaccess
│   └── assets/
│       ├── css/
│       │   └── style.css
│       ├── js/
│       │   └── app.js
│       └── images/
├── tests/
│   ├── Unit/
│   │   └── ValidatorTest.php
│   └── Integration/
│       └── BookTest.php
├── docs/
│   ├── PROJECT_BRIEF.md
│   ├── REQUIREMENTS.md
│   └── SYSTEM_DESIGN.md
├── .github/
│   └── workflows/
│       ├── ci.yml
│       └── cd.yml
├── Dockerfile
├── compose.yaml
├── composer.json
├── composer.lock
├── .env
├── .env.example
├── .gitignore
└── README.md
```

### 4.1 Application Components

| File | Responsibility |
|---|---|
| `public/index.php` | Application entry point |
| `BookController.php` | Handles book CRUD requests |
| `CategoryController.php` | Handles category management requests |
| `Book.php` | Handles book database operations |
| `Category.php` | Handles category database operations |
| `Database.php` | Manages database connections |
| `Router.php` | Handles application routing |
| `Validator.php` | Handles input validation |
| `views/books/index.php` | Displays the book listing |
| `views/books/create.php` | Displays the add book form |
| `views/books/detail.php` | Displays book details |
| `views/books/edit.php` | Displays the edit book form |

All application pages shall use PHP files containing HTML markup and PHP logic where required. Separate HTML files shall not be used for application views.

---

## 5. Docker Design

Docker will be used to provide a consistent development and execution environment.

### 5.1 Containers

| Container | Technology | Responsibility |
|---|---|---|
| app | PHP 8.4 + Apache | Runs the web application |
| db | MySQL 8.4 | Stores application data |

### 5.2 Docker Responsibilities

- Provide the PHP runtime.
- Provide the Apache web server.
- Provide the MySQL database.
- Configure communication between containers.
- Manage environment variables.
- Provide persistent database storage.
- Standardize the development environment.

### 5.3 Docker Compose

Docker Compose will manage the application and database containers.

The application shall be accessible through a local browser.

Developers shall be able to start the environment using:

```bash
docker compose up -d
```

Stop the environment:

```bash
docker compose down
```

View container logs:

```bash
docker compose logs -f
```

The MySQL database shall use persistent storage through Docker volumes.

---

## 6. Git and GitHub Workflow

The project will use Git and GitHub for version control and collaboration.

### 6.1 Branch Strategy

| Branch | Purpose |
|---|---|
| main | Stable release branch |
| develop | Integration branch |
| feature/* | Feature development |
| fix/* | Bug fixes |

### 6.2 Branch Examples

```text
feature/book-crud
feature/book-search
feature/category-management
feature/dashboard
fix/isbn-validation
```

### 6.3 Development Workflow

1. Clone the repository.
2. Checkout the develop branch.
3. Create a feature branch.
4. Develop the feature.
5. Commit the changes.
6. Push the feature branch.
7. Create a Pull Request to develop.
8. GitHub Actions executes CI checks.
9. Merge the Pull Request after required checks pass.
10. Create a release Pull Request from develop to main.
11. Execute CI checks before merging the release.

Direct commits to main shall be avoided.

---

## 7. GitHub Actions and Runner Design

GitHub Actions will automate the project's CI/CD processes.

### 7.1 Runner

The project will use GitHub-hosted runners.

The initial runner configuration will be:

```yaml
runs-on: ubuntu-latest
```

GitHub will provision a virtual machine to execute the workflow jobs.

The project will not require a self-hosted runner for the initial implementation.

### 7.2 Runner Responsibilities

The runner shall execute the following tasks:

- Checkout repository.
- Setup PHP environment.
- Install project dependencies.
- Perform code validation.
- Execute automated tests.
- Perform security scanning.
- Build the application.
- Generate build artifacts.

### 7.3 Runner Workflow

1. GitHub receives a workflow trigger.
2. GitHub Actions reads the workflow configuration.
3. GitHub provisions an available runner.
4. The runner checks out the repository.
5. The runner executes the configured jobs.
6. The runner reports job results.
7. The workflow completes successfully or fails.

---

## 8. CI Pipeline Design

Continuous Integration shall automatically validate application changes.

### 8.1 Triggers

The CI pipeline shall run when:

- A Pull Request is created targeting develop.
- A Pull Request is created targeting main.
- Code is pushed to designated branches.

### 8.2 CI Stages

| Stage | Description |
|---|---|
| Checkout | Retrieve repository source code |
| Setup | Prepare the PHP runtime |
| Install | Install project dependencies |
| Validation | Check source code validity |
| Testing | Execute automated tests |
| Security Scanning | Inspect dependencies and source code |
| Build | Build the application or Docker image |
| Artifact Generation | Generate deployable application package |

### 8.3 CI Workflow

1. Trigger the workflow.
2. Provision a GitHub-hosted runner.
3. Checkout repository.
4. Setup PHP.
5. Install dependencies.
6. Validate PHP source code.
7. Execute automated tests.
8. Perform security scanning.
9. Build Docker image.
10. Generate application artifact.
11. Upload the artifact.
12. Report workflow results.

The pipeline shall fail when a required stage fails.

---

## 9. Automated Testing

PHPUnit shall be used to implement automated testing.

### 9.1 Testing Scope

- Book creation.
- Book retrieval.
- Book updates.
- Book deletion.
- ISBN uniqueness.
- Input validation.
- Book search.
- Database operations.

### 9.2 Testing Types

| Test Type | Purpose |
|---|---|
| Unit Testing | Tests individual application components |
| Integration Testing | Tests interactions between application components and database |

Automated tests shall be executed through the CI pipeline.

---

## 10. Security Scanning

The pipeline shall include security checks to identify potential vulnerabilities.

Security checks may include:

- Dependency vulnerability scanning.
- Source code security analysis.
- Secret detection.
- PHP code validation.

Sensitive credentials shall not be committed to the repository.

Security scanning shall be integrated into the CI workflow.

---

## 11. Artifact Generation

The CI pipeline shall generate a distributable application artifact.

### 11.1 Initial Artifact

```text
library-management-system.zip
```

The artifact shall contain the required application files for deployment.

The artifact shall exclude:

- Environment secrets.
- Git history.
- Local configuration containing credentials.
- Unnecessary development files.
- Temporary files.
- Test-only files when not required for deployment.

The generated artifact shall be uploaded to GitHub Actions and made available for download.

Docker images may also be generated as additional build artifacts.

---

## 12. Continuous Deployment

CD shall automate the release and deployment process.

### 12.1 Deployment Trigger

Deployment shall be triggered after code is merged into main and the required CI stages pass.

### 12.2 Deployment Workflow

1. Code is merged into main.
2. CI pipeline executes.
3. CI must pass.
4. Release artifact is generated.
5. Artifact is deployed to the designated environment.
6. Smoke tests verify deployment.
7. Deployment status is reported.

### 12.3 Deployment Environment

The deployment target will be determined during implementation.

Possible deployment environments include:

- VPS using Docker.
- Cloud hosting supporting Docker.
- Container-based deployment platforms.

---

## 13. Environment Configuration

Application configuration shall be separated from source code.

Environment variables shall be used to configure:

- Application environment.
- Database hostname.
- Database port.
- Database name.
- Database username.
- Database password.

The `.env` file shall not be committed to Git.

The repository shall provide an `.env.example` file containing the required configuration keys without actual secrets.

Production credentials shall be stored using appropriate secrets management mechanisms.

---

## 14. Development Environment

The application shall be developed using a standardized Docker environment.

### 14.1 Development Requirements

- Git
- Docker
- Docker Compose
- Code editor
- GitHub account
- Web browser

Developers shall be able to run the application locally without manually installing PHP or MySQL on their host machine.

---

## 15. Project Constraints

- The application shall use native PHP without a framework.
- The application shall use MySQL as its database.
- Docker shall be used for local development.
- GitHub Actions shall be used for CI/CD automation.
- GitHub-hosted runners shall be used for workflow execution.
- The application scope shall remain manageable.
- Book CRUD shall be the primary application feature.
- Book borrowing and returning shall remain outside the current scope.
- CI/CD implementation shall be a major focus of the project.

---

## 16. Success Criteria

The system design shall be considered successfully implemented when:

- The application structure is established.
- The application can run using Docker Compose.
- PHP can communicate with MySQL.
- Book data can be stored and retrieved.
- The Git workflow is established.
- GitHub Actions workflows can be executed.
- CI jobs execute using GitHub-hosted runners.
- Automated tests can run through the pipeline.
- Docker image builds can be validated.
- Build artifacts can be generated.
- Deployment can be automated.