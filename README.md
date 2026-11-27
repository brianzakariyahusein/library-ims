# Library Management System

A web-based Library Management System developed using native PHP and MySQL.

This project is designed as a collaborative development practice project to implement application development, containerization, automated testing, and CI/CD pipelines using GitHub Actions.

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

- Dashboard
- Book listing
- Add books
- View book details
- Update books
- Delete books
- Search books
- Book category management
- Input validation
- Database integration
- Docker environment
- Automated testing
- CI/CD pipeline

### Out of Scope

- Book borrowing and returning
- Member management
- Fine calculation
- Book reservation system
- Barcode scanning
- Book recommendation system

These features may be considered for future development.

## Project Documentation

| Document | Description |
|---|---|
| [Project Brief](docs/PROJECT_BRIEF.md) | Project overview, objectives, scope, constraints, and success criteria |
| [Requirement Analysis](docs/REQUIREMENTS.md) | Functional requirements, non-functional requirements, priorities, and acceptance criteria |
| [System Design](docs/SYSTEM_DESIGN.md) | Technology stack, architecture, database design, directory structure, and CI/CD design |

## Development Environment

The project will use Docker and Docker Compose to provide a consistent development environment.

Developers will be able to run the application without manually installing PHP, Apache, or MySQL on their local machines.

## Development Workflow

The project uses Git and GitHub for version control and collaborative development.

| Branch | Purpose |
|---|---|
| `main` | Stable release branch |
| `develop` | Integration branch |
| `feature/*` | Feature development |
| `fix/*` | Bug fixes |

Changes will be developed through feature branches and integrated into `develop` using Pull Requests.

## CI/CD Pipeline

The project uses GitHub Actions with GitHub-hosted runners to automate the development workflow.

The planned pipeline includes:

1. Source code checkout
2. Environment setup
3. Dependency installation
4. Code validation
5. Automated testing
6. Security scanning
7. Docker image build
8. Build artifact generation
9. Deployment automation

## Team

- Brian Zakariya
- [Team Member Name]

## Project Status

**Current Stage:** Repository & Environment Setup

The project is currently preparing its repository, development environment, Docker configuration, and CI/CD infrastructure.