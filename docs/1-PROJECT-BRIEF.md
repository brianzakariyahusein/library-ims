# Library Management System: Project Brief

## 1. Project Overview

Library Management System (LMS) is an internal web application for library administrators and staff. It manages the library's book collection, shelves, categories, members, borrowing and returns, and overdue fines from one place.

The application is not intended for students or visitors. There is no public catalog and members do not log in. Only authenticated administrators and staff use the system. Members are records managed by staff, not user accounts.

The application is built with native PHP without a framework, uses MySQL as its database, and runs in Docker. Development follows a Git and GitHub workflow with automated CI/CD on GitHub Actions.

## 2. Project Objectives

- Develop a web-based library management application for administrators and staff.
- Implement CRUD operations for books, categories, shelves, members, and staff.
- Implement the borrowing, return, and fine workflow.
- Protect the application with login and role-based access control.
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

- Authentication (login and logout)
- Role-based access: Admin and Staff
- Dashboard
- Book management (CRUD), listing, details, and search
- Book categories (CRUD)
- Shelf management (CRUD), used to record where a book is stored
- Member management (CRUD), for people who borrow books
- Staff management (CRUD), available to Admin only
- Borrowing: record a loan of a book to a member
- Returns: record the return of a borrowed book
- Fines: calculate and track fines for overdue returns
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

- Public book catalog or any page for students and visitors
- Member login or self-service (members cannot reserve or renew online)
- Book reservation system
- Barcode scanning
- Book recommendation system
- Email or SMS notifications

These features may be considered for future development if sufficient time is available.

### 3.3 Scope Changes

The first version of this brief excluded borrowing, returns, and fines. The scope now includes them, because the library staff workflow depends on them. Member management, shelves, and login are also added. The Won't Have list in the requirements document is updated to match.

## 4. Target Users

- **Admin**: manages everything in the system, including staff accounts.
- **Staff**: performs daily library work. Staff can do everything an admin can do, except create, edit, or delete staff accounts.

Members (students, visitors, and other people who borrow books) are not users of the system. Staff register them and record their loans.

## 5. Core Features

1. Login and logout
2. Dashboard
3. Book listing
4. Add book
5. View book details
6. Edit book
7. Delete book
8. Search books
9. Category management
10. Shelf management
11. Member management
12. Staff management (Admin only)
13. Borrow book
14. Return book
15. Fine management
16. Input validation
17. Sidebar navigation grouped by section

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
- Book management shall remain a primary application feature.
- The system is for internal use by administrators and staff only.

## 7. Success Criteria

- Admin and staff can log in, and unauthenticated requests are redirected to the login page.
- Only admins can manage staff accounts.
- Book CRUD operations work and book data is stored in the database.
- Members can be registered and staff can record borrowing, returns, and fines.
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