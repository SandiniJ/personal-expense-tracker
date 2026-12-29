# Automation Test Plan

## 1. Objective

Automate the core functional and regression test scenarios of the Personal
Expense Tracker to improve testing efficiency and identify application defects.

## 2. Tools and Technologies

| Tool | Purpose |
|---|---|
| Python 3.14.2 | Automation scripting |
| Selenium WebDriver | Browser automation |
| Pytest 9.2.0 | Test execution and assertions |
| Pytest HTML 4.2.0 | HTML test reporting |
| Microsoft Edge | Test browser |
| Git and GitHub | Version control |

## 3. Automation Scope

- User registration
- Duplicate email validation
- User authentication
- Invalid login validation
- Dashboard initialization
- Income and expense management
- Balance calculation
- Transaction editing and deletion
- Transaction filtering
- Logout

## 4. Automated Test Cases

| Test ID | Requirement | Test Scenario | Expected Result |
|---|---|---|---|
| AT-001 | FR-01 | Register with valid details | Account successfully created |
| AT-002 | FR-01, FR-14 | Register using duplicate email | Duplicate email rejected |
| AT-003 | FR-02 | Login with valid credentials | Dashboard displayed |
| AT-004 | FR-02 | Login with invalid password | Error message displayed |
| AT-005 | FR-09, FR-10, FR-11 | View new user dashboard | All balances equal zero |
| AT-006 | FR-04 | Add income | Income saved and balance updated |
| AT-007 | FR-05, FR-11 | Add expense | Expense saved and balance calculated |
| AT-008 | FR-07 | Edit transaction | Updated transaction and balance displayed |
| AT-009 | FR-08 | Delete transaction | Transaction removed and balance updated |
| AT-010 | FR-12 | Filter transactions | Only matching transactions displayed |
| AT-011 | FR-03 | Logout | User redirected to login page |

## 5. Execution Prerequisites

- PHP application running on localhost port 8000.
- Neon PostgreSQL database accessible.
- Python and required dependencies installed.
- Microsoft Edge and compatible WebDriver available.

## 6. Test Data Strategy

Each test creates an independent dummy user account where required.
Unique email addresses prevent conflicts between test executions.
Tests interact only with the development database.

## 7. Execution Command

py -m pytest tests/automated -v --html=evidence/automation/selenium-report.html --self-contained-html --junitxml=evidence/automation/results.xml

## 8. Evidence

- Selenium test scripts
- HTML execution report
- XML execution results
- Screenshots captured after test execution

## 9. Limitations

The current automation suite covers core functional scenarios.
Cross-browser, accessibility, load and comprehensive security testing
are outside its current scope.

Actual execution results are maintained in the generated test reports.
