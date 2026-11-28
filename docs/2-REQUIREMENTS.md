# Requirement Analysis

Status values:

- **Implemented**: present in the current codebase.
- **Planned**: agreed in scope, not yet in the codebase.

## 1. Actors and Roles

| Role | Description | Permissions |
|---|---|---|
| Admin | Library administrator | All features, including staff management |
| Staff | Library staff | All features except creating, editing, or deleting staff accounts |

Members are not actors. They are records managed by Admin and Staff.

---

## 2. Functional Requirements

### FR-01: Dashboard

Status: Implemented (book, category, and copy totals; recently added books). Planned additions: active loans, overdue loans, and unpaid fines.

The system shall provide a dashboard displaying a summary of library activity.

- Display the total number of registered books.
- Display the total number of book categories.
- Display the total number of book copies.
- Display recently added books.
- Display the number of active loans, overdue loans, and unpaid fines (Planned).

### FR-02: Book Listing

Status: Implemented (table, pagination, search). Planned: sorting.

The system shall provide a page displaying all registered books.

- Display book information in a structured table.
- Provide access to book details.
- Provide actions to add, edit, and delete books.
- Support pagination when the number of records exceeds the display limit (10 per page).
- Support sorting by title, author, and publication year (Planned).

### FR-03: Add Book

Status: Implemented.

The system shall allow users to add new book records.

Each book shall contain:

- ISBN
- Title
- Author
- Category
- Shelf (optional)
- Publisher
- Publication Year
- Total Copies
- Description

The system shall validate the submitted information before saving it to the database.

### FR-04: View Book Details

Status: Implemented. Planned: show current availability and loan history for the book.

The system shall allow users to view detailed information about a registered book.

The displayed information shall include all available book attributes.

### FR-05: Update Book

Status: Implemented.

The system shall allow users to modify existing book information.

The system shall validate the submitted information before updating the database.

### FR-06: Delete Book

Status: Implemented. Planned: block deletion while the book has active loans.

The system shall allow users to delete book records.

The system shall require confirmation before executing the deletion.

The system shall not delete a book that has active loans.

### FR-07: Book Search

Status: Implemented (title, author, ISBN).

The system shall allow users to search for books using:

- Book title
- Author
- ISBN

The system shall display matching records based on the search query.

### FR-08: Category Management

Status: Implemented.

The system shall allow users to manage book categories.

- Add new categories.
- View available categories with the number of books in each.
- Update category names.
- Delete categories when they are not associated with existing books.

### FR-09: Input Validation

Status: Implemented.

The system shall validate book, category, shelf, member, staff, loan, and fine data.

- Required fields must not be empty.
- ISBN must follow an accepted format and must be unique.
- Publication year must be valid.
- Total copies must be a non-negative integer.
- Category must reference an existing category.
- Input data must be validated before database operations.

### FR-10: Authentication

Status: Planned.

The system shall require users to log in before accessing any page except the login page.

- Users log in with username and password.
- Passwords shall be stored as hashes, never in plain text.
- Users can log out.
- The session shall be regenerated after a successful login.
- Users who are deactivated cannot log in.
- Unauthenticated requests shall redirect to the login page.

### FR-11: Staff Management

Status: Planned. Admin only.

The system shall allow Admin to manage staff accounts.

- Add a staff account with name, username, password, and role.
- View the list of staff accounts.
- Update staff details and reset a staff password.
- Activate or deactivate a staff account.
- Staff users shall not be able to access these pages.
- Admin shall not deactivate or demote their own account.

### FR-12: Member Management

Status: Planned.

The system shall allow Admin and Staff to manage members (people who borrow books).

- Register a new member with member code, full name, phone, email, and address.
- View and search members.
- Update member details.
- Set member status to active or suspended. Suspended members cannot borrow.
- Delete a member only when the member has no loan history (Planned rule, see open questions).

### FR-13: Shelf Management

Status: Planned.

The system shall allow Admin and Staff to manage shelves, which record where books are physically stored.

- Add, view, update, and delete shelves.
- Each shelf has a unique code and a name or location description.
- Assign a book to one shelf. A book without a shelf is allowed.
- A shelf cannot be deleted while books are assigned to it.

### FR-14: Borrowing

Status: Planned.

The system shall allow Admin and Staff to record a loan of a book to a member.

- Select an active member and a book with at least one available copy.
- Available copies equal total copies minus active loans for that book.
- The system shall set a due date based on the configured loan period.
- A member cannot borrow the same book twice while the loan is active.
- A member cannot exceed the configured maximum number of active loans.
- The check for available copies and the insert of the loan shall run in one transaction.

### FR-15: Returns

Status: Planned.

The system shall allow Admin and Staff to record the return of a borrowed book.

- Show active loans and allow staff to mark one as returned.
- Record the return date and the staff member who processed it.
- Returning a book that is already returned shall be rejected.
- If the return is late, the system shall create a fine (FR-16).

### FR-16: Fines

Status: Planned.

The system shall calculate and track fines for late returns.

- Fine amount equals the number of overdue days multiplied by the configured daily rate.
- Each fine belongs to one loan.
- Fine status is unpaid, paid, or waived.
- Staff can mark a fine as paid or waived. Only Admin can waive a fine (Planned rule, see open questions).
- Suspend a member automatically while they have unpaid fines (Planned rule, see open questions).
- Display the list of fines with filter by status.

### FR-17: Navigation

Status: Planned.

The sidebar shall group pages under labeled sections.

- Each section has a label in uppercase, followed by its links.
- Links that the current role cannot access are hidden.
- The current page is highlighted.

Example structure:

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

---

## 3. Non-Functional Requirements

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
- Protect against Cross-Site Scripting (XSS) by escaping all output.
- Protect against Cross-Site Request Forgery (CSRF) on all state-changing requests. Implemented.
- Require authentication for all pages except login (Planned).
- Enforce role-based access on every controller action (Planned).
- Hash passwords with `password_hash()` (Planned).
- Protect sensitive configuration and credentials.

### NFR-04: Reliability

The system shall maintain data consistency during database operations.

Failed operations shall not result in incomplete or corrupted data.

Borrowing and returns shall run inside database transactions so that copy counts and fines stay consistent (Planned).

### NFR-05: Maintainability

The application shall use a structured and modular codebase.

The source code shall be readable, maintainable, and suitable for collaborative development.

Stylesheets are split per page or section (Planned). See the System Design document.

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

Note: `scheduled-integration.yml` currently uses a self-hosted runner. This conflicts with NFR-11 and needs a decision (see System Design, section 7.3).

---

## 4. Requirement Prioritization

The requirements are prioritized using the MoSCoW method.

| Priority | Requirement | Status |
|---|---|---|
| Must Have | Book CRUD (Create, Read, Update, Delete) | Implemented |
| Must Have | Database Integration | Implemented |
| Must Have | Input Validation | Implemented |
| Must Have | Book Listing | Implemented |
| Must Have | Book Search | Implemented |
| Must Have | Authentication and Roles | Planned |
| Must Have | Staff Management | Planned |
| Must Have | Member Management | Planned |
| Must Have | Borrowing and Returns | Planned |
| Must Have | Fines | Planned |
| Must Have | Native PHP Development | Implemented |
| Must Have | Docker Containerization | Implemented |
| Must Have | Docker Compose Environment | Implemented |
| Must Have | Automated Testing | Implemented |
| Must Have | GitHub Actions CI | Implemented |
| Must Have | GitHub-hosted Runner | Implemented for CI and CD. Scheduled integration pending (see NFR-11) |
| Must Have | Build Artifact Generation | Implemented |
| Should Have | Dashboard | Implemented (loan statistics planned) |
| Should Have | Category Management (CRUD) | Implemented |
| Should Have | Shelf Management (CRUD) | Planned |
| Should Have | Navigation Sections in Sidebar | Planned |
| Should Have | Security Scanning | Implemented (`composer audit`) |
| Should Have | Deployment Automation | Implemented (CD workflow, deploy job optional) |
| Could Have | Pagination | Implemented |
| Could Have | Book Sorting | Planned |
| Could Have | Book Cover Images | Planned |
| Could Have | Data Export (CSV) | Planned |
| Won't Have | Public catalog for members or visitors | Excluded |
| Won't Have | Member login or self-service | Excluded |
| Won't Have | Book Reservations | Excluded |
| Won't Have | Barcode Scanning | Excluded |
| Won't Have | Email or SMS notifications | Excluded |

---

## 5. Acceptance Criteria

| ID | Acceptance Criteria | Status |
|---|---|---|
| AC-01 | Users can add books with valid information. | Implemented |
| AC-02 | Successfully added books are stored in the database. | Implemented |
| AC-03 | Registered books are displayed on the Book List page. | Implemented |
| AC-04 | Users can view detailed information about a book. | Implemented |
| AC-05 | Users can update existing book information. | Implemented |
| AC-06 | Updated book information is saved correctly in the database. | Implemented |
| AC-07 | Users can delete books after confirming the deletion. | Implemented |
| AC-08 | Deleted books are no longer displayed in the book list. | Implemented |
| AC-09 | The system rejects duplicate ISBNs. | Implemented |
| AC-10 | The system rejects invalid inputs and displays appropriate error messages. | Implemented |
| AC-11 | Users can search for books by title, author, or ISBN. | Implemented |
| AC-12 | Automated tests cover book CRUD operations and input validation. | Implemented |
| AC-13 | The application can be started using Docker Compose. | Implemented |
| AC-14 | The application can connect to the MySQL database running in Docker. | Implemented |
| AC-15 | GitHub Actions can automatically execute the CI workflow. | Implemented |
| AC-16 | CI jobs are executed using GitHub-hosted runners. | Implemented for CI and CD |
| AC-17 | The CI pipeline can validate the application and execute automated tests. | Implemented |
| AC-18 | The CI pipeline can generate and upload a build artifact. | Implemented |
| AC-19 | The application can be packaged into a Docker image successfully. | Implemented |
| AC-20 | The deployment process can be automated through the defined CD workflow. | Implemented |
| AC-21 | Only authenticated users can access application pages. | Planned |
| AC-22 | Staff users cannot access staff management pages. | Planned |
| AC-23 | Admin can create, deactivate, and reset passwords for staff. | Planned |
| AC-24 | A book cannot be borrowed when no copy is available. | Planned |
| AC-25 | A member cannot borrow while suspended or at the loan limit. | Planned |
| AC-26 | A late return creates a fine with the correct amount. | Planned |
| AC-27 | A book with active loans cannot be deleted. | Planned |
| AC-28 | A shelf with books cannot be deleted. | Planned |
| AC-29 | Automated tests cover authentication, roles, borrowing, returns, and fines. | Planned |

---

## 6. Open Questions

These items need a decision. The default in the design document is shown in parentheses.

1. Loan period in days, and maximum active loans per member (14 days, 3 loans).
2. Daily fine rate and currency (Indonesian rupiah, rate to be decided).
3. Whether a fine blocks new loans until it is paid (yes).
4. Whether Staff can waive fines or only mark them as paid (Admin only can waive).
5. Whether a member with loan history can be deleted or only deactivated (deactivate only).
6. Whether the first admin account is created by the seed file or by a CLI command (CLI command, to avoid a default password in the repository).
7. Whether borrowing requires a member to be active in the system for a fixed period (no expiry in the first version).