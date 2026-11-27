# Library Management System

## 1. Project Overview

Library Management System (LMS) is a web-based application designed to manage library book collections digitally. The system allows users to store, organize, search, and manage book information through a centralized application.

The application will be developed using native PHP without a framework, with MySQL as the database. Docker will be used to provide a consistent development and execution environment.

The project will be developed collaboratively using Git and GitHub, with an automated CI/CD pipeline implemented using GitHub Actions and GitHub-hosted runners.

## 2. Project Objectives

- Develop a functional web-based library management application.
- Implement CRUD operations for book management.
- Develop the application using native PHP without a framework.
- Use MySQL as the application database.
- Standardize the development environment using Docker and Docker Compose.
- Practice collaborative software development using Git and GitHub.
- Implement automated testing.
- Understand CI/CD pipeline stages and GitHub Actions runners.
- Automate application validation, testing, security scanning, building, artifact generation, and deployment processes.

## 3. Project Scope

### 3.1 In Scope

#### Application Development

- Dashboard
- Book management (CRUD)
- Book listing
- Book details
- Book search
- Book categories
- Input validation
- Database integration

#### Development Environment

- Native PHP development
- MySQL database
- Apache web server
- Docker containerization
- Docker Compose
- Environment configuration

#### Software Development Workflow

- Git version control
- GitHub repository
- Branch management
- Pull Request workflow
- Collaborative development

#### CI/CD Pipeline

- GitHub Actions workflows
- GitHub-hosted runners
- Automated code validation
- Automated testing
- Security scanning
- Docker build validation
- Build artifact generation
- Deployment automation

### 3.2 Out of Scope

- Book borrowing and returning system
- Member management
- Fine calculation
- Book reservation system
- Barcode scanning
- Book recommendation system

These features may be considered for future development if sufficient time is available.

## 4. Target Users

- Library administrators
- Library staff responsible for managing book collections

## 5. Core Features

1. Dashboard
2. Book listing
3. Add book
4. View book details
5. Edit book
6. Delete book
7. Search books
8. Category management
9. Input validation

## 6. Project Constraints

- Limited development time.
- The primary focus is implementing and understanding the CI/CD pipeline.
- Application features must remain manageable.
- The application shall be developed using native PHP without a framework.
- The application shall use MySQL as its database.
- Docker and Docker Compose shall be used for the development environment.
- Development must use Git and GitHub.
- CI/CD automation must be implemented using GitHub Actions.
- CI/CD jobs shall be executed using GitHub-hosted runners.
- Book CRUD shall remain the primary application feature.
- Book borrowing and returning features shall remain outside the current scope.

## 7. Success Criteria

- The application can perform book CRUD operations successfully.
- Book data is stored in a database.
- Input validation works correctly.
- The application can run using Docker Compose.
- The application can communicate with the MySQL database.
- Developers can collaborate using Git and GitHub.
- Automated tests can be executed.
- GitHub Actions can automatically execute the CI pipeline.
- CI jobs can execute successfully using GitHub-hosted runners.
- Pipeline stages can be monitored through GitHub Actions.
- Security scanning can be integrated into the pipeline.
- Docker images can be built successfully.
- Build artifacts can be generated and downloaded.
- Deployment can be automated.
