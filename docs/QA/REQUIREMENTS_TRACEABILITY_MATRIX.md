# Requirements Traceability Matrix

## Functional Requirements

| ID | Requirement | Manual Tests | Automated Tests | Coverage |
|---|---|---|---|---|
| FR-01 | User registration | TC-001 | AT-001, AT-002, AT-012, AT-013 | Verified |
| FR-02 | User authentication | TC-002 | AT-003, AT-004 | Verified |
| FR-03 | User logout | - | AT-011 | Verified |
| FR-04 | Record income | - | AT-006 | Verified |
| FR-05 | Record expenses | - | AT-007 | Verified |
| FR-06 | Categorize transactions | - | AT-006, AT-007, AT-018 | Verified |
| FR-07 | Edit transactions | - | AT-008 | Verified |
| FR-08 | Delete transactions | - | AT-009 | Verified |
| FR-09 | Display total income | TC-003 | AT-005, AT-006, AT-007 | Verified |
| FR-10 | Display total expenses | TC-003 | AT-005, AT-007 | Verified |
| FR-11 | Calculate available balance | TC-003 | AT-005 to AT-009, AT-016 | Verified |
| FR-12 | Filter transactions | - | AT-010 | Partially verified |
| FR-13 | Display transaction history | - | AT-006, AT-009, AT-010 | Verified |
| FR-14 | Validate user inputs | - | AT-002, AT-012 to AT-018 | Partially verified |
| FR-15 | Restrict access to other users' data | - | AT-020 | Partially verified |

## Non-Functional Requirements

| ID | Requirement | Verification | Status |
|---|---|---|---|
| NFR-01 | Responsive user interface | Desktop visual inspection | Partially verified |
| NFR-02 | Secure password hashing | Dedicated verification pending | Pending |
| NFR-03 | Parameterized database queries | Dedicated code and injection testing pending | Pending |
| NFR-04 | Secure database connection | Successful TLS-required connection; certificate verification not assessed | Partially verified |
| NFR-05 | Clear validation messages | Automated validation tests | Partially verified |
| NFR-06 | Maintainable application structure | Formal code review pending | Pending |
| NFR-07 | Protection against unauthorized access | AT-019, AT-020, AT-021 | Partially verified |

## Functional Coverage Summary

- Total functional requirements: 15
- Verified: 12
- Partially verified: 3
- Not verified: 0

## Remaining Coverage Gaps

- Expense and all-transaction filter verification.
- Additional input validation and boundary scenarios.
- Unauthorized transaction update attempts.
- Comprehensive security testing.
- Cross-browser and mobile testing.
- Performance and load testing.

## Final Status

All 21 automated regression scenarios passed.
Remaining coverage limitations are documented above.
