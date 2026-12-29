# Business Requirements Document

## 1. Project Overview
The Personal Expense Tracker is a web-based application that allows users to record, monitor and manage personal income and expenses.

## 2. Business Objectives
- Simplify personal financial management.
- Provide visibility into income and expenses.
- Reduce manual financial tracking.
- Support informed financial decisions.

## 3. Project Scope
- User registration and authentication.
- Income and expense management.
- Transaction categorization.
- Transaction filtering.
- Financial dashboard.
- Transaction editing and deletion.

## 4. Functional Requirements

| ID | Requirement | Priority |
|---|---|---|
| FR-01 | Register a user account | High |
| FR-02 | Authenticate registered users | High |
| FR-03 | Log out securely | High |
| FR-04 | Record income | High |
| FR-05 | Record expenses | High |
| FR-06 | Categorize transactions | High |
| FR-07 | Edit transactions | High |
| FR-08 | Delete transactions | High |
| FR-09 | View total income | High |
| FR-10 | View total expenses | High |
| FR-11 | Calculate available balance | High |
| FR-12 | Filter transactions | Medium |
| FR-13 | View transaction history | High |
| FR-14 | Validate user inputs | High |
| FR-15 | Restrict access to other users' data | High |

## 5. Non-Functional Requirements

| ID | Requirement |
|---|---|
| NFR-01 | Responsive user interface |
| NFR-02 | Secure password hashing |
| NFR-03 | Parameterized database queries |
| NFR-04 | Secure database connection |
| NFR-05 | Clear validation messages |
| NFR-06 | Maintainable application structure |
| NFR-07 | Protection against unauthorized access |

## 6. Business Rules
- Email addresses must be unique.
- Passwords must contain at least eight characters.
- Transaction amounts must be greater than zero.
- Transactions must be classified as income or expense.
- Each transaction must have a category and date.
- Users can access only their own transactions.
- Balance equals total income minus total expenses.
- Transaction deletion requires confirmation.

## 7. Technology Stack
- Frontend: HTML, CSS, JavaScript
- Backend: Core PHP
- Database: Neon PostgreSQL
- Version Control: Git and GitHub
- Local Environment: XAMPP
- Testing: Manual testing and automated browser testing
