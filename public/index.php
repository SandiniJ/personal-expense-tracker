<?php

session_set_cookie_params([
    'httponly' => true,
    'samesite' => 'Lax'
]);

session_start();

require_once __DIR__ . '/../config/database.php';

date_default_timezone_set('Asia/Colombo');

function e($value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function redirectHome(): void
{
    header('Location: index.php');
    exit;
}

function money($amount): string
{
    return 'LKR ' . number_format((float)$amount, 2);
}

function flash(string $message): void
{
    $_SESSION['flash'] = $message;
}

if (empty($_SESSION['csrf'])) {
    $_SESSION['csrf'] = bin2hex(random_bytes(32));
}

$categories = [
    'Salary', 'Freelance', 'Business', 'Investment',
    'Food', 'Transport', 'Housing', 'Utilities',
    'Shopping', 'Healthcare', 'Education',
    'Entertainment', 'Other'
];

$error = '';
$message = $_SESSION['flash'] ?? '';
unset($_SESSION['flash']);

$page = ($_GET['page'] ?? '') === 'register'
    ? 'register' : 'login';

$userId = $_SESSION['user_id'] ?? null;

try {
    $pdo = getDB();

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        if (!hash_equals(
            $_SESSION['csrf'],
            (string)($_POST['csrf'] ?? '')
        )) {
            throw new RuntimeException('Invalid request.');
        }

        $action = $_POST['action'] ?? '';

        // REGISTER
        if ($action === 'register' && !$userId) {

            $page = 'register';

            $name = trim($_POST['name'] ?? '');
            $email = strtolower(trim($_POST['email'] ?? ''));
            $password = $_POST['password'] ?? '';

            if ($name === '' || strlen($name) > 100) {
                $error = 'Enter a valid name.';
            } elseif (
                strlen($email) > 255 ||
                !filter_var($email, FILTER_VALIDATE_EMAIL)
            ) {
                $error = 'Enter a valid email address.';
            } elseif (
                strlen($password) < 8 ||
                strlen($password) > 72 ||
                str_contains($password, chr(0))
            ) {
                $error = 'Password must contain 8 to 72 bytes.';
            } else {
                try {
                    $stmt = $pdo->prepare(
                        'INSERT INTO users
                        (name, email, password_hash)
                        VALUES (?, ?, ?)'
                    );

                    $stmt->execute([
                        $name,
                        $email,
                        password_hash($password, PASSWORD_DEFAULT)
                    ]);

                    flash('Account created. Please sign in.');
                    redirectHome();

                } catch (PDOException $ex) {
                    if ($ex->getCode() === '23505') {
                        $error = 'This email is already registered.';
                    } else {
                        throw $ex;
                    }
                }
            }
        }

        // LOGIN
        elseif ($action === 'login' && !$userId) {

            $email = strtolower(trim($_POST['email'] ?? ''));
            $password = $_POST['password'] ?? '';

            $stmt = $pdo->prepare(
                'SELECT * FROM users WHERE email = ?'
            );

            $stmt->execute([$email]);
            $user = $stmt->fetch();

            if (
                $user &&
                password_verify($password, $user['password_hash'])
            ) {
                session_regenerate_id(true);

                $_SESSION['user_id'] = $user['id'];
                $_SESSION['name'] = $user['name'];
                $_SESSION['csrf'] = bin2hex(random_bytes(32));

                redirectHome();
            }

            $error = 'Invalid email or password.';
        }

        // LOGOUT
        elseif ($action === 'logout' && $userId) {

            $_SESSION = [];
            session_destroy();

            redirectHome();
        }

        // ADD OR UPDATE TRANSACTION
        elseif (
            in_array($action, ['add', 'update'], true)
            && $userId
        ) {

            $type = $_POST['type'] ?? '';
            $category = $_POST['category'] ?? '';
            $amount = trim($_POST['amount'] ?? '');
            $description = trim($_POST['description'] ?? '');
            $date = $_POST['transaction_date'] ?? '';

            $validDate = DateTime::createFromFormat('!Y-m-d', $date);

            if (!in_array($type, ['income', 'expense'], true)) {
                $error = 'Select a valid transaction type.';
            } elseif (!in_array($category, $categories, true)) {
                $error = 'Select a valid category.';
            } elseif (
                !preg_match('/^\d{1,10}(\.\d{1,2})?$/D', $amount)
                || (float)$amount <= 0
            ) {
                $error = 'Enter a valid positive amount.';
            } elseif (
                !$validDate ||
                $validDate->format('Y-m-d') !== $date
            ) {
                $error = 'Enter a valid transaction date.';
            } elseif (strlen($description) > 500) {
                $error = 'Description is too long.';
            } else {

                if ($action === 'add') {
                    $stmt = $pdo->prepare(
                        'INSERT INTO transactions
                        (user_id, type, category, amount,
                         description, transaction_date)
                        VALUES (?, ?, ?, ?, ?, ?)'
                    );

                    $stmt->execute([
                        $userId,
                        $type,
                        $category,
                        $amount,
                        $description,
                        $date
                    ]);

                    flash('Transaction added successfully.');

                } else {
                    $stmt = $pdo->prepare(
                        'UPDATE transactions
                         SET type = ?, category = ?, amount = ?,
                         description = ?, transaction_date = ?,
                         updated_at = CURRENT_TIMESTAMP
                         WHERE id = ? AND user_id = ?'
                    );

                    $stmt->execute([
                        $type,
                        $category,
                        $amount,
                        $description,
                        $date,
                        $_POST['id'] ?? 0,
                        $userId
                    ]);

                    flash($stmt->rowCount() > 0
                        ? 'Transaction updated successfully.'
                        : 'Transaction not found.');
                }

                redirectHome();
            }
        }

        // DELETE TRANSACTION
        elseif ($action === 'delete' && $userId) {

            $stmt = $pdo->prepare(
                'DELETE FROM transactions
                 WHERE id = ? AND user_id = ?'
            );

            $stmt->execute([
                $_POST['id'] ?? 0,
                $userId
            ]);

            flash($stmt->rowCount() > 0
                ? 'Transaction deleted successfully.'
                : 'Transaction not found.');

            redirectHome();
        }
    }

    $transactions = [];
    $edit = null;

    $summary = [
        'income' => 0,
        'expense' => 0,
        'balance' => 0
    ];

    $filter = $_GET['type'] ?? 'all';

    if (!in_array($filter, ['all', 'income', 'expense'], true)) {
        $filter = 'all';
    }

    if ($userId) {

        $stmt = $pdo->prepare(
            "SELECT
                COALESCE(SUM(amount) FILTER
                    (WHERE type = 'income'), 0) AS income,
                COALESCE(SUM(amount) FILTER
                    (WHERE type = 'expense'), 0) AS expense,
                COALESCE(SUM(CASE WHEN type = 'income'
                    THEN amount ELSE -amount END), 0) AS balance
             FROM transactions WHERE user_id = ?"
        );

        $stmt->execute([$userId]);
        $summary = $stmt->fetch();

        $sql = 'SELECT * FROM transactions WHERE user_id = ?';
        $params = [$userId];

        if ($filter !== 'all') {
            $sql .= ' AND type = ?';
            $params[] = $filter;
        }

        $sql .= ' ORDER BY transaction_date DESC, id DESC';

        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        $transactions = $stmt->fetchAll();

        if (isset($_GET['edit'])) {

            $stmt = $pdo->prepare(
                'SELECT * FROM transactions
                 WHERE id = ? AND user_id = ?'
            );

            $stmt->execute([
                $_GET['edit'],
                $userId
            ]);

            $edit = $stmt->fetch();

            if (!$edit) {
                $error = 'Transaction not found.';
            }
        }
    }

} catch (Throwable $ex) {

    $error = 'Unable to complete the request. Please try again.';

    $transactions = [];
    $edit = null;
    $filter = 'all';

    $summary = [
        'income' => 0,
        'expense' => 0,
        'balance' => 0
    ];
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1">
    <title>Personal Expense Tracker</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<header>
    <div class="nav">
        <strong>Expense Tracker</strong>

        <?php if ($userId): ?>
            <div class="nav-right">
                <span><?= e($_SESSION['name']) ?></span>

                <form method="post">
                    <input type="hidden" name="csrf"
                           value="<?= e($_SESSION['csrf']) ?>">
                    <input type="hidden" name="action" value="logout">
                    <button class="secondary">Log out</button>
                </form>
            </div>
        <?php endif; ?>
    </div>
</header>

<main class="<?= $userId ? 'container' : 'auth-container' ?>">

<?php if ($error): ?>
    <div class="alert error" role="alert"><?= e($error) ?></div>
<?php endif; ?>

<?php if ($message): ?>
    <div class="alert success" role="status"><?= e($message) ?></div>
<?php endif; ?>

<?php if (!$userId): ?>

    <section class="panel">

        <h1><?= $page === 'register'
            ? 'Create your account'
            : 'Welcome back' ?></h1>

        <p class="muted">Manage your income and expenses with ease.</p>

        <form method="post">

            <input type="hidden" name="csrf"
                   value="<?= e($_SESSION['csrf']) ?>">

            <input type="hidden" name="action"
                   value="<?= e($page) ?>">

            <?php if ($page === 'register'): ?>
                <label for="name">Full name</label>
                <input id="name" name="name"
                       maxlength="100" required>
            <?php endif; ?>

            <label for="email">Email address</label>
            <input id="email" type="email" name="email"
                   maxlength="255" required>

            <label for="password">Password</label>
            <input id="password" type="password"
                   name="password" required
                   <?= $page === 'register' ? 'minlength="8" maxlength="72"' : '' ?>>

            <button class="full">
                <?= $page === 'register' ? 'Register' : 'Sign in' ?>
            </button>
        </form>

        <?php if ($page === 'register'): ?>
            <p>Already registered? <a href="index.php">Sign in</a></p>
        <?php else: ?>
            <p>New here? <a href="?page=register">Create an account</a></p>
        <?php endif; ?>

    </section>

<?php else: ?>

    <h1>Dashboard</h1>
    <p class="muted">Overview of your personal finances.</p>

    <section class="summary">

        <article class="panel metric">
            <span>Total income</span>
            <h2 class="green"><?= money($summary['income']) ?></h2>
        </article>

        <article class="panel metric">
            <span>Total expenses</span>
            <h2 class="red"><?= money($summary['expense']) ?></h2>
        </article>

        <article class="panel metric">
            <span>Current balance</span>
            <h2><?= money($summary['balance']) ?></h2>
        </article>

    </section>

    <section class="panel">

        <h2><?= $edit ? 'Edit transaction' : 'Add transaction' ?></h2>

        <form method="post">

            <input type="hidden" name="csrf"
                   value="<?= e($_SESSION['csrf']) ?>">

            <input type="hidden" name="action"
                   value="<?= $edit ? 'update' : 'add' ?>">

            <?php if ($edit): ?>
                <input type="hidden" name="id"
                       value="<?= e($edit['id']) ?>">
            <?php endif; ?>

            <div class="form-grid">

                <div>
                    <label for="type">Type</label>

                    <select id="type" name="type" required>
                        <option value="expense"
                            <?= ($edit['type'] ?? '') === 'expense'
                                ? 'selected' : '' ?>>
                            Expense
                        </option>
                        <option value="income"
                            <?= ($edit['type'] ?? '') === 'income'
                                ? 'selected' : '' ?>>
                            Income
                        </option>
                    </select>
                </div>

                <div>
                    <label for="category">Category</label>

                    <select id="category" name="category" required>
                        <?php foreach ($categories as $category): ?>
                            <option value="<?= e($category) ?>"
                                <?= ($edit['category'] ?? '') === $category
                                    ? 'selected' : '' ?>>
                                <?= e($category) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div>
                    <label for="amount">Amount (LKR)</label>
                    <input id="amount" type="number"
                           name="amount" min="0.01" step="0.01"
                           value="<?= e($edit['amount'] ?? '') ?>"
                           required>
                </div>

                <div>
                    <label for="date">Date</label>
                    <input id="date" type="date"
                           name="transaction_date"
                           value="<?= e($edit['transaction_date']
                               ?? date('Y-m-d')) ?>" required>
                </div>

            </div>

            <label for="description">Description (optional)</label>

            <input id="description" name="description"
                   maxlength="500"
                   value="<?= e($edit['description'] ?? '') ?>">

            <button><?= $edit
                ? 'Save changes'
                : 'Add transaction' ?></button>

            <?php if ($edit): ?>
                <a class="cancel" href="index.php">Cancel</a>
            <?php endif; ?>

        </form>
    </section>

    <section class="panel">

        <div class="section-heading">
            <h2>Transaction history</h2>

            <form method="get">
                <select name="type" aria-label="Filter transactions"
                        onchange="this.form.submit()">
                    <?php foreach (['all', 'income', 'expense'] as $item): ?>
                        <option value="<?= e($item) ?>"
                            <?= $filter === $item ? 'selected' : '' ?>>
                            <?= ucfirst($item) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </form>
        </div>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Category</th>
                        <th>Type</th>
                        <th>Description</th>
                        <th>Amount</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>

                <?php if (!$transactions): ?>
                    <tr>
                        <td colspan="6" class="muted">
                            No transactions found.
                        </td>
                    </tr>
                <?php endif; ?>

                <?php foreach ($transactions as $transaction): ?>
                    <tr>
                        <td><?= e($transaction['transaction_date']) ?></td>
                        <td><?= e($transaction['category']) ?></td>
                        <td>
                            <span class="badge <?= e($transaction['type']) ?>">
                                <?= e(ucfirst($transaction['type'])) ?>
                            </span>
                        </td>
                        <td><?= e($transaction['description']) ?></td>
                        <td><?= money($transaction['amount']) ?></td>
                        <td>
                            <div class="actions">

                                <a href="?edit=<?= e($transaction['id']) ?>">
                                    Edit
                                </a>

                                <form method="post"
                                      onsubmit="return confirm('Delete this transaction?');">

                                    <input type="hidden" name="csrf"
                                           value="<?= e($_SESSION['csrf']) ?>">
                                    <input type="hidden" name="action"
                                           value="delete">
                                    <input type="hidden" name="id"
                                           value="<?= e($transaction['id']) ?>">

                                    <button class="danger">Delete</button>

                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>

                </tbody>
            </table>
        </div>
    </section>

<?php endif; ?>

<footer>Personal Expense Tracker</footer>

</main>
</body>
</html>
