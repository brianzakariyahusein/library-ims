# Requirement Analysis

## 1. Functional Requirements

### FR-01: Dashboard

The system shall provide a dashboard displaying a summary of library book collections.

- Display the total number of registered books.
- Display the total number of book categories.
- Display the total number of book copies.
- Display recently added books.

### FR-02: Book Listing

The system shall provide a page displaying all registered books.

- Display book information in a structured table.
- Provide access to book details.
- Provide actions to add, edit, and delete books.
- Support pagination when the number of records exceeds the display limit.

### FR-03: Add Book

The system shall allow users to add new book records.

Each book shall contain:

- ISBN
- Title
- Author
- Category
- Publisher
- Publication Year
- Total Copies
- Description

The system shall validate the submitted information before saving it to the database.

### FR-04: View Book Details

The system shall allow users to view detailed information about a registered book.

The displayed information shall include all available book attributes.

### FR-05: Update Book

The system shall allow users to modify existing book information.

The system shall validate the submitted information before updating the database.

### FR-06: Delete Book

The system shall allow users to delete book records.

The system shall require confirmation before executing the deletion.

### FR-07: Book Search

The system shall allow users to search for books using:

- Book title
- Author
- ISBN

The system shall display matching records based on the search query.

### FR-08: Category Management

The system shall allow users to manage book categories.

- Add new categories.
- View available categories.
- Update category names.
- Delete categories when they are not associated with existing books.

### FR-09: Input Validation

The system shall validate book and category data.

- Required fields must not be empty.
- ISBN must follow an accepted format and must be unique.
- Publication year must be valid.
- Total copies must be a non-negative integer.
- Category must reference an existing category.
- Input data must be validated before database operations.

---

## 2. Non-Functional Requirements

### NFR-01: Usability

The application shall provide a simple, consistent, and understandable user interface.

Users shall be able to perform book management operations without unnecessary steps.

### NFR-02: Performance

The system shall respond to normal user interactions within a reasonable time under normal operating conditions.

Book searches and database queries shall be optimized to avoid unnecessary delays.

### NFR-03: Security

The system shall protect application data against unauthorized access and common web vulnerabilities.

- Validate and sanitize user input.
- Use prepared statements to prevent SQL injection.
- Protect against Cross-Site Scripting (XSS).
- Protect sensitive configuration and credentials.
- Restrict access to administrative operations when authentication is implemented.

### NFR-04: Reliability

The system shall maintain data consistency during database operations.

Failed operations shall not result in incomplete or corrupted data.

### NFR-05: Maintainability

The application shall use a structured and modular codebase.

The source code shall be readable, maintainable, and suitable for collaborative development.

### NFR-06: Testability

The application shall support automated testing of its core functionality.

Automated tests shall be executable through the CI pipeline.

### NFR-07: Portability

The application shall be capable of running in a standardized development environment.

Environment-specific configurations shall be separated from the application source code.

### NFR-08: CI/CD Automation

The development workflow shall implement automated validation through GitHub Actions.

The pipeline shall execute required checks before code is merged into the designated branch.

### NFR-09: Deployment

The application shall support a repeatable deployment process.

Deployment shall be triggered according to the defined workflow and branch strategy.

### NFR-10: Containerization

The application shall use Docker to provide a consistent development and execution environment.

Docker Compose shall be used to manage the application and database containers.

### NFR-11: CI Runner

The CI pipeline shall execute automated jobs using GitHub-hosted runners.

The runner shall provide the required environment for application validation, testing, security scanning, and build processes.

---

## 3. Requirement Prioritization

The requirements shall be prioritized using the MoSCoW prioritization method.

| Priority | Requirement | Status |
|---|---|---|
| Must Have | Book CRUD (Create, Read, Update, Delete) | Required |
| Must Have | Database Integration | Required |
| Must Have | Input Validation | Required |
| Must Have | Book Listing | Required |
| Must Have | Book Search | Required |
| Must Have | Native PHP Development | Required |
| Must Have | Docker Containerization | Required |
| Must Have | Docker Compose Environment | Required |
| Must Have | Automated Testing | Required |
| Must Have | GitHub Actions CI | Required |
| Must Have | GitHub-hosted Runner | Required |
| Must Have | Build Artifact Generation | Required |
| Should Have | Dashboard | Recommended |
| Should Have | Category Management (CRUD) | Recommended |
| Should Have | Security Scanning | Recommended |
| Should Have | Deployment Automation | Recommended |
| Could Have | Pagination | Optional |
| Could Have | Book Sorting | Optional |
| Could Have | Book Cover Images | Optional |
| Could Have | Data Export | Optional |
| Won't Have | Book Borrowing | Excluded from Current Scope |
| Won't Have | Book Returns | Excluded from Current Scope |
| Won't Have | Fine Management | Excluded from Current Scope |
| Won't Have | Book Reservations | Excluded from Current Scope |

---

## 4. Acceptance Criteria

| ID | Acceptance Criteria |
|---|---|
| AC-01 | Users can add books with valid information. |
| AC-02 | Successfully added books are stored in the database. |
| AC-03 | Registered books are displayed on the Book List page. |
| AC-04 | Users can view detailed information about a book. |
| AC-05 | Users can update existing book information. |
| AC-06 | Updated book information is saved correctly in the database. |
| AC-07 | Users can delete books after confirming the deletion. |
| AC-08 | Deleted books are no longer displayed in the book list. |
| AC-09 | The system rejects duplicate ISBNs. |
| AC-10 | The system rejects invalid inputs and displays appropriate error messages. |
| AC-11 | Users can search for books by title, author, or ISBN. |
| AC-12 | Automated tests cover book CRUD operations and input validation. |
| AC-13 | The application can be started using Docker Compose. |
| AC-14 | The application can connect to the MySQL database running in Docker. |
| AC-15 | GitHub Actions can automatically execute the CI workflow. |
| AC-16 | CI jobs are executed using GitHub-hosted runners. |
| AC-17 | The CI pipeline can validate the application and execute automated tests. |
| AC-18 | The CI pipeline can generate and upload a build artifact. |
| AC-19 | The application can be packaged into a Docker image successfully. |
| AC-20 | The deployment process can be automated through the defined CD workflow. |

---

## 5. Requirement Analysis Summary

The project focuses on developing a web-based Library Management System using native PHP and MySQL.

The primary application feature is Book Management, including CRUD operations, book listing, search, and input validation.

Docker and Docker Compose shall be used to standardize the development environment.

Git and GitHub shall be used for collaborative development and version control.

GitHub Actions and GitHub-hosted runners shall be used to implement the CI/CD pipeline.

The pipeline shall include automated validation, testing, security scanning, Docker build validation, artifact generation, and deployment automation.

Book borrowing, returning, fine calculation, and reservation features are excluded from the current project scope.

The development priority is to complete the core application and successfully implement the CI/CD pipeline within the available development time.