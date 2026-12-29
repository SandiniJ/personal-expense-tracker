import uuid
from pathlib import Path

import pytest

from selenium import webdriver
from selenium.webdriver.common.by import By
from selenium.webdriver.support.ui import Select, WebDriverWait
from selenium.webdriver.support import expected_conditions as EC


BASE_URL = "http://127.0.0.1:8000"
PASSWORD = "QaTest@12345"

SCREENSHOTS = Path("evidence/automation/screenshots")
SCREENSHOTS.mkdir(parents=True, exist_ok=True)


@pytest.fixture(scope="session")
def driver():
    options = webdriver.EdgeOptions()
    options.add_argument("--headless=new")
    options.add_argument("--window-size=1440,1000")

    browser = webdriver.Edge(options=options)
    browser.set_page_load_timeout(30)

    yield browser

    browser.quit()


@pytest.fixture(autouse=True)
def setup(driver, request):
    driver.get(BASE_URL)
    driver.delete_all_cookies()
    driver.get(BASE_URL)

    yield

    filename = SCREENSHOTS / f"{request.node.name}.png"
    driver.save_screenshot(str(filename))


def wait_for_text(driver, text):
    WebDriverWait(driver, 15).until(
        EC.text_to_be_present_in_element(
            (By.TAG_NAME, "body"),
            text
        )
    )


def click_button(driver, text):
    driver.find_element(
        By.XPATH,
        f"//button[normalize-space()='{text}']"
    ).click()


def unique_email():
    return f"qa.{uuid.uuid4().hex[:10]}@example.com"


def register(driver, email):
    driver.get(BASE_URL + "/?page=register")

    driver.find_element(By.ID, "name").send_keys("QA Automation")
    driver.find_element(By.ID, "email").send_keys(email)
    driver.find_element(By.ID, "password").send_keys(PASSWORD)

    click_button(driver, "Register")


def login(driver, email, password=PASSWORD):
    driver.get(BASE_URL)

    driver.find_element(By.ID, "email").send_keys(email)
    driver.find_element(By.ID, "password").send_keys(password)

    click_button(driver, "Sign in")


def create_logged_in_user(driver):
    email = unique_email()

    register(driver, email)
    wait_for_text(driver, "Account created. Please sign in.")

    login(driver, email)
    wait_for_text(driver, "Dashboard")

    return email


def add_transaction(driver, transaction_type, category, amount, description):
    Select(driver.find_element(By.ID, "type")).select_by_value(
        transaction_type
    )

    Select(driver.find_element(By.ID, "category")).select_by_visible_text(
        category
    )

    amount_field = driver.find_element(By.ID, "amount")
    amount_field.clear()
    amount_field.send_keys(str(amount))

    description_field = driver.find_element(By.ID, "description")
    description_field.clear()
    description_field.send_keys(description)

    click_button(driver, "Add transaction")

    wait_for_text(driver, "Transaction added successfully.")


def dashboard_values(driver):
    return [
        element.text
        for element in driver.find_elements(By.CSS_SELECTOR, ".metric h2")
    ]


# AT-001: Successful registration
def test_001_registration(driver):
    register(driver, unique_email())

    wait_for_text(driver, "Account created. Please sign in.")

    assert "Welcome back" in driver.page_source


# AT-002: Duplicate email validation
def test_002_duplicate_email(driver):
    email = unique_email()

    register(driver, email)
    wait_for_text(driver, "Account created. Please sign in.")

    register(driver, email)

    wait_for_text(driver, "This email is already registered.")


# AT-003: Successful login
def test_003_valid_login(driver):
    create_logged_in_user(driver)

    assert "Dashboard" in driver.page_source
    assert "Log out" in driver.page_source


# AT-004: Invalid password
def test_004_invalid_login(driver):
    email = unique_email()

    register(driver, email)
    wait_for_text(driver, "Account created. Please sign in.")

    login(driver, email, "WrongPassword123")

    wait_for_text(driver, "Invalid email or password.")


# AT-005: Empty dashboard
def test_005_empty_dashboard(driver):
    create_logged_in_user(driver)

    assert dashboard_values(driver) == [
        "LKR 0.00",
        "LKR 0.00",
        "LKR 0.00"
    ]


# AT-006: Add income
def test_006_add_income(driver):
    create_logged_in_user(driver)

    add_transaction(
        driver, "income", "Salary", 50000, "Monthly salary"
    )

    assert "Monthly salary" in driver.page_source

    assert dashboard_values(driver) == [
        "LKR 50,000.00",
        "LKR 0.00",
        "LKR 50,000.00"
    ]


# AT-007: Add expense and calculate balance
def test_007_expense_and_balance(driver):
    create_logged_in_user(driver)

    add_transaction(
        driver, "income", "Salary", 50000, "Salary"
    )

    add_transaction(
        driver, "expense", "Food", 2500, "Groceries"
    )

    assert dashboard_values(driver) == [
        "LKR 50,000.00",
        "LKR 2,500.00",
        "LKR 47,500.00"
    ]


# AT-008: Edit transaction
def test_008_edit_transaction(driver):
    create_logged_in_user(driver)

    add_transaction(
        driver, "expense", "Transport", 1000, "Bus fare"
    )

    driver.find_element(By.LINK_TEXT, "Edit").click()

    wait_for_text(driver, "Edit transaction")

    amount = driver.find_element(By.ID, "amount")
    amount.clear()
    amount.send_keys("1500")

    click_button(driver, "Save changes")

    wait_for_text(driver, "Transaction updated successfully.")

    assert dashboard_values(driver) == [
        "LKR 0.00",
        "LKR 1,500.00",
        "LKR -1,500.00"
    ]


# AT-009: Delete transaction
def test_009_delete_transaction(driver):
    create_logged_in_user(driver)

    add_transaction(
        driver, "expense", "Food", 500, "Lunch"
    )

    click_button(driver, "Delete")

    WebDriverWait(driver, 10).until(
        EC.alert_is_present()
    ).accept()

    wait_for_text(driver, "Transaction deleted successfully.")

    assert "No transactions found." in driver.page_source

    assert dashboard_values(driver) == [
        "LKR 0.00",
        "LKR 0.00",
        "LKR 0.00"
    ]


# AT-010: Filter transactions
def test_010_filter_transactions(driver):
    create_logged_in_user(driver)

    add_transaction(
        driver, "income", "Salary", 20000, "Test income"
    )

    add_transaction(
        driver, "expense", "Food", 500, "Test expense"
    )

    filter_field = driver.find_element(
        By.CSS_SELECTOR,
        "select[aria-label='Filter transactions']"
    )

    Select(filter_field).select_by_value("income")

    WebDriverWait(driver, 15).until(
        EC.url_contains("type=income")
    )

    table = driver.find_element(By.TAG_NAME, "table").text

    assert "Test income" in table
    assert "Test expense" not in table


# AT-011: Logout
def test_011_logout(driver):
    create_logged_in_user(driver)

    click_button(driver, "Log out")

    wait_for_text(driver, "Welcome back")

    assert driver.find_element(By.ID, "email").is_displayed()

