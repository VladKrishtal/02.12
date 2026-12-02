<?php
// Простий захист паролем (пароль за замовчуванням: admin123)
session_start();
$admin_pass = 'admin123';

if (isset($_POST['password'])) {
    if ($_POST['password'] === $admin_pass) {
        $_SESSION['is_admin'] = true;
    } else {
        $error = 'Невірний пароль!';
    }
}

if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: admin.php');
    exit;
}

require_once __DIR__ . '/header.php';
?>

<h1>Адмін-панель</h1>

<?php if (empty($_SESSION['is_admin'])): ?>
    <?php if (!empty($error)): ?><div class="alert error"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div><?php endif; ?>
    <form method="POST" class="form-box" style="max-width: 400px;">
        <label>Введіть пароль адміністратора (admin123):
            <input type="password" name="password" required>
        </label>
        <button type="submit" class="btn">Увійти</button>
    </form>
<?php else: ?>
    <p><a href="admin.php?logout=1" class="btn secondary">Вийти</a></p>
    <?php
    $file = __DIR__ . '/data/responses.txt';
    if (file_exists($file)) {
        $lines = file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        if ($lines === false) {
            echo '<p class="alert error">Не вдалося прочитати файл з відповідями.</p>';
        } else {
            echo '<table class="admin-table"><thead><tr><th>Дата</th><th>Ім’я</th><th>Email</th><th>Категорія</th><th>Коментар</th></tr></thead><tbody>';
            foreach ($lines as $line) {
                $row = json_decode($line, true);
                if (is_array($row)) {
                    $date = htmlspecialchars((string) ($row['date'] ?? ''), ENT_QUOTES, 'UTF-8');
                    $name = htmlspecialchars((string) ($row['name'] ?? ''), ENT_QUOTES, 'UTF-8');
                    $email = htmlspecialchars((string) ($row['email'] ?? ''), ENT_QUOTES, 'UTF-8');
                    $category = htmlspecialchars((string) ($row['category'] ?? ''), ENT_QUOTES, 'UTF-8');
                    $comment = htmlspecialchars((string) ($row['comment'] ?? ''), ENT_QUOTES, 'UTF-8');
                    echo '<tr>';
                    echo '<td>' . $date . '</td>';
                    echo '<td>' . $name . '</td>';
                    echo '<td>' . $email . '</td>';
                    echo '<td>' . $category . '</td>';
                    echo '<td>' . $comment . '</td>';
                    echo '</tr>';
                }
            }
            echo '</tbody></table>';
        }
    } else {
        echo '<p>Поки що немає жодної заповненої анкети.</p>';
    }
    ?>
<?php endif; ?>

    </main>
    <footer>
        <div class="container"><p>&copy; <?= date('Y') ?> ElectroMax</p></div>
    </footer>
</body>
</html>