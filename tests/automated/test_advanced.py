from selenium.webdriver.common.by import By
from selenium.webdriver.support.ui import Select

from test_expense_tracker import (
    driver,
    setup,
    BASE_URL,
    PASSWORD,
    unique_email,
    register,
    login,
    create_logged_in_user,
    add_transaction,
    click_button,
    wait_for_text,
    dashboard_values
)


def disable_browser_validation(driver, field_id):
    field = driver.find_element(By.ID, field_id)

    driver.execute_script(
        "arguments[0].form.noValidate = true;",
        field
    )


def enter_transaction_amount(driver, amount):
    field = driver.find_element(By.ID, "amount")
    field.clear()
    field.send_keys(str(amount))

    disable_browser_validation(driver, "amount")

    click_button(driver, "Add transaction")


def submit_post(driver, fields):
    driver.execute_script("""
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '/index.php';

        for (const [key, value] of Object.entries(arguments[0])) {
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = key;
            input.value = value;
            form.appendChild(input);
        }

        document.body.appendChild(form);
        form.submit();
    """, fields)


# AT-012: Short password validation
def test_012_short_password(driver):
    driver.get(BASE_URL + "/?page=register")

    driver.find_element(By.ID, "name").send_keys("QA User")
    driver.find_element(By.ID, "email").send_keys(unique_email())
    driver.find_element(By.ID, "password").send_keys("123")

    disable_browser_validation(driver, "password")

    click_button(driver, "Register")

    wait_for_text(driver, "Password must contain 8 to 72 bytes.")


# AT-013: Invalid email validation
def test_013_invalid_email(driver):
    driver.get(BASE_URL + "/?page=register")

    driver.find_element(By.ID, "name").send_keys("QA User")
    driver.find_element(By.ID, "email").send_keys("invalid-email")
    driver.find_element(By.ID, "password").send_keys(PASSWORD)

    disable_browser_validation(driver, "email")

    click_button(driver, "Register")

    wait_for_text(driver, "Enter a valid email address.")


# AT-014: Zero transaction amount
def test_014_zero_amount(driver):
    create_logged_in_user(driver)

    enter_transaction_amount(driver, 0)

    wait_for_text(driver, "Enter a valid positive amount.")

    assert dashboard_values(driver) == [
        "LKR 0.00",
        "LKR 0.00",
        "LKR 0.00"
    ]


# AT-015: Negative transaction amount
def test_015_negative_amount(driver):
    create_logged_in_user(driver)

    enter_transaction_amount(driver, -500)

    wait_for_text(driver, "Enter a valid positive amount.")


# AT-016: Minimum valid amount
def test_016_minimum_amount(driver):
    create_logged_in_user(driver)

    add_transaction(
        driver,
        "expense",
        "Food",
        "0.01",
        "Minimum amount test"
    )

    assert dashboard_values(driver) == [
        "LKR 0.00",
        "LKR 0.01",
        "LKR -0.01"
    ]


# AT-017: Excess decimal precision
def test_017_decimal_precision(driver):
    create_logged_in_user(driver)

    enter_transaction_amount(driver, "10.999")

    wait_for_text(driver, "Enter a valid positive amount.")


# AT-018: Invalid category
def test_018_invalid_category(driver):
    create_logged_in_user(driver)

    category = driver.find_element(By.ID, "category")

    driver.execute_script(
        "arguments[0].options[0].value = 'InvalidCategory';"
        "arguments[0].selectedIndex = 0;",
        category
    )

    driver.find_element(By.ID, "amount").send_keys("500")

    click_button(driver, "Add transaction")

    wait_for_text(driver, "Select a valid category.")


# AT-019: HTML/script injection protection
def test_019_xss_protection(driver):
    create_logged_in_user(driver)

    payload = "<script>window.qaTestMarker = true;</script>"

    add_transaction(
        driver,
        "expense",
        "Other",
        100,
        payload
    )

    table_text = driver.find_element(By.TAG_NAME, "table").text

    assert payload in table_text

    assert driver.execute_script(
        "return window.qaTestMarker === undefined;"
    )


# AT-020: Cross-user transaction authorization
def test_020_user_data_isolation(driver):
    owner_email = create_logged_in_user(driver)

    add_transaction(
        driver,
        "income",
        "Salary",
        5000,
        "Private owner transaction"
    )

    edit_url = driver.find_element(
        By.LINK_TEXT, "Edit"
    ).get_attribute("href")

    transaction_id = edit_url.split("edit=")[1]

    click_button(driver, "Log out")
    wait_for_text(driver, "Welcome back")

    create_logged_in_user(driver)

    assert "Private owner transaction" not in driver.page_source

    driver.get(edit_url)

    wait_for_text(driver, "Transaction not found.")

    csrf = driver.find_element(
        By.NAME, "csrf"
    ).get_attribute("value")

    submit_post(driver, {
        "action": "delete",
        "id": transaction_id,
        "csrf": csrf
    })

    wait_for_text(driver, "Transaction not found.")

    click_button(driver, "Log out")
    wait_for_text(driver, "Welcome back")

    login(driver, owner_email)
    wait_for_text(driver, "Dashboard")

    assert "Private owner transaction" in driver.page_source

    assert dashboard_values(driver) == [
        "LKR 5,000.00",
        "LKR 0.00",
        "LKR 5,000.00"
    ]


# AT-021: Invalid CSRF token
def test_021_csrf_protection(driver):
    create_logged_in_user(driver)

    submit_post(driver, {
        "action": "add",
        "type": "income",
        "category": "Salary",
        "amount": "5000",
        "description": "Invalid CSRF transaction",
        "transaction_date": "2026-12-29",
        "csrf": "invalid-token"
    })

    wait_for_text(
        driver,
        "Unable to complete the request."
    )

    driver.get(BASE_URL)

    assert "Invalid CSRF transaction" not in driver.find_element(
        By.TAG_NAME, "table"
    ).text

    assert dashboard_values(driver) == [
        "LKR 0.00",
        "LKR 0.00",
        "LKR 0.00"
    ]
