# Manual Test Execution Report

## Test Environment

- Application: Personal Expense Tracker
- Execution date: 29 December 2026
- Operating system: Windows 11
- Browser: Brave
- Backend: PHP 8.2.12
- Database: Neon PostgreSQL 18.7
- Environment: Local development
- Testing method: Manual functional testing

## Test Execution Results

| Test ID | Requirement | Test Scenario | Expected Result | Actual Result | Status | Evidence |
|---|---|---|---|---|---|---|
| TC-001 | FR-01 | Register with valid details | Account created and redirected to login | Account creation success message displayed and login page loaded | PASS | TC-001-registration-success.png |
| TC-002 | FR-02 | Login with valid credentials | User redirected to dashboard | Dashboard displayed successfully | PASS | TC-002-login-dashboard.png |
| TC-003 | FR-09, FR-10, FR-11 | View dashboard for a new account | Income, expenses and balance equal zero | All three values displayed LKR 0.00 | PASS | TC-002-login-dashboard.png |

## Execution Summary

- Executed: 3
- Passed: 3
- Failed: 0

The remaining test cases have not yet been executed.
