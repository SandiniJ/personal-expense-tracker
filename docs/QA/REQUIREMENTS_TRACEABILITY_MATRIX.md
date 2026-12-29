# Requirements Traceability Matrix

## 1. Purpose

This document maps the functional and non-functional requirements of
the Personal Expense Tracker to manual and automated test cases.

## 2. Functional Requirements Traceability

| Requirement ID | Requirement | Manual Test | Automated Test | Coverage Status |
|---|---|---|---|---|
| FR-01 | User registration | TC-001 | AT-001, AT-002 | Verified |
| FR-02 | User authentication | TC-002 | AT-003, AT-004 | Verified |
| FR-03 | User logout | - | AT-011 | Verified |
| FR-04 | Record income | - | AT-006 | Verified |
| FR-05 | Record expenses | - | AT-007 | Verified |
| FR-06 | Categorize transactions | - | AT-006, AT-007 | Partially verified |
| FR-07 | Edit transactions | - | AT-008 | Verified |
| FR-08 | Delete transactions | - | AT-009 | Verified |
| FR-09 | View total income | TC-003 | AT-005, AT-006, AT-007 | Verified |
| FR-10 | View total expenses | TC-003 | AT-005, AT-007 | Verified |
| FR-11 | Calculate available balance | TC-003 | AT-005 to AT-009 | Verified |
| FR-12 | Filter transactions | - | AT-010 | Partially verified |
| FR-13 | View transaction history | - | AT-006, AT-009, AT-010 | Partially verified |
| FR-14 | Validate user inputs | - | AT-002, AT-004 | Partially verified |
| FR-15 | Restrict access to other users' data | - | - | Not verified |

## 3. Non-Functional Requirements Traceability

| Requirement ID | Requirement | Verification Method | Status |
|---|---|---|---|
| NFR-01 | Responsive user interface | Desktop visual inspection | Partially verified |
| NFR-02 | Secure password hashing | Dedicated security verification required | Pending |
| NFR-03 | Parameterized database queries | Code review and injection testing required | Pending |
| NFR-04 | Secure database connection | Connection testing; certificate verification not assessed | Partially verified |
| NFR-05 | Clear validation messages | AT-002, AT-004 | Partially verified |
| NFR-06 | Maintainable application structure | Code review required | Pending |
| NFR-07 | Protection against unauthorized access | Authorization testing required | Pending |

## 4. Functional Requirements Coverage Summary

- Total functional requirements: 15
- Verified requirements: 10
- Partially verified requirements: 4
- Not verified requirements: 1

## 5. Outstanding Testing

- Cross-user data isolation
- Unauthorized access attempts
- Invalid and boundary transaction amounts
- Invalid transaction dates
- Transaction category validation
- SQL injection and XSS testing
- CSRF protection verification
- Mobile responsiveness
- Cross-browser testing

## 6. Conclusion

The core functional workflows have been verified through manual and
automated functional tests. Remaining coverage gaps are documented
for subsequent testing cycles.
