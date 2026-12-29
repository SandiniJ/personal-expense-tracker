# Personal Expense Tracker

A web-based personal expense management application developed as a portfolio project demonstrating software quality assurance, business analysis and software development.

## Project Overview

The application allows users to record income and expenses, categorize transactions, monitor available balances and maintain personal transaction history.

The project emphasizes requirements analysis, functional testing, automation, defect investigation and regression testing.

## Features

- User registration and authentication
- Income and expense management
- Predefined transaction categories
- Transaction editing and deletion
- Transaction history and filtering
- Financial dashboard
- Server-side input validation
- Password hashing and session management
- CSRF protection and user-specific data access

## Technology Stack

| Area | Technology |
|---|---|
| Frontend | HTML, CSS, JavaScript |
| Backend | Core PHP 8.2 |
| Database | Neon PostgreSQL |
| Automation | Selenium WebDriver |
| Programming Language | Python |
| Test Framework | Pytest |
| Test Reporting | Pytest HTML and JUnit XML |
| Version Control | Git and GitHub |

## Quality Assurance Results

| Test Cycle | Executed | Passed | Failed |
|---|---:|---:|---:|
| Manual functional testing | 3 | 3 | 0 |
| Initial core automation | 11 | 11 | 0 |
| Initial advanced automation | 10 | 6 | 4 |
| Advanced automation retest | 10 | 10 | 0 |
| Final automated regression | 21 | 21 | 0 |

Final regression pass rate: 100% (21/21).

The four initial advanced automation failures were investigated and
resolved as Selenium synchronization issues.

## Testing Techniques

- Manual functional testing
- Automated browser testing
- Positive and negative testing
- Boundary value analysis
- Equivalence partitioning
- Basic security testing
- Authorization testing
- Retesting and regression testing

## Project Documentation

### Business Analysis

- [Business Requirements Document](docs/BA/BRD.md)
- [Requirements Traceability Matrix](docs/QA/REQUIREMENTS_TRACEABILITY_MATRIX.md)

### Quality Assurance

- [Manual Test Execution Report](tests/manual/TEST_EXECUTION.md)
- [Automation Test Plan](docs/QA/AUTOMATION_TEST_PLAN.md)
- [Core Automation Execution Report](docs/QA/AUTOMATION_EXECUTION_REPORT.md)
- [Database Connection Defect](docs/QA/BUG-001_DATABASE_TIMEOUT.md)
- [Automation Synchronization Issue](docs/QA/AUTO-001_SELENIUM_SYNCHRONIZATION.md)
- [Final QA Summary](docs/QA/FINAL_QA_SUMMARY.md)

### Automated Test Evidence

- [Core Selenium Tests](tests/automated/test_expense_tracker.py)
- [Advanced Selenium Tests](tests/automated/test_advanced.py)
- [Initial Automation Results](evidence/automation/results.xml)
- [Initial Advanced Results](evidence/automation/advanced-results.xml)
- [Advanced Retest Results](evidence/automation/advanced-retest-results.xml)
- [Final Regression Results](evidence/automation/final-regression-results.xml)
- [Screenshot Evidence](evidence/automation/screenshots)

HTML test reports are available in the evidence/automation directory.
Download and open them locally to view the interactive reports.

## Local Setup

1. Clone this repository.
2. Install PHP with PDO PostgreSQL support.
3. Create a Neon PostgreSQL development database.
4. Run database/schema.sql in the Neon SQL Editor.
5. Set the DATABASE_URL environment variable to your private database
   connection URL before starting the application.
6. Run start.ps1 from PowerShell.
7. Open http://127.0.0.1:8000.

The startup script dynamically resolves an IPv4 address to support the
tested local PHP/PostgreSQL configuration.

Never commit database credentials to the repository.

## Running Automated Tests

Install Python, Microsoft Edge and the testing dependencies:

    py -m pip install -r tests/automated/requirements.txt

Start the PHP application and execute:

    py -m pytest tests/automated -v

Tests create dummy accounts and transactions. Use only a development
database when executing the automation suite.

## Known Limitations

- Intended for local development and portfolio demonstration.
- Comprehensive production security has not been established.
- Cross-browser, mobile and load testing remain outstanding.
- The IPv4 connection workaround depends on the network environment.
- A dedicated REST API and Postman collection have not been implemented.

## Author

Sandini Jayawardhana

Information Systems Undergraduate

- [GitHub](https://github.com/SandiniJ)
- [LinkedIn](https://www.linkedin.com/in/sandini-jayawardhana-72301527b/)
