<?php
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $comment = trim($_POST['comment'] ?? '');

    if ($name !== '' && filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $dataDirectory = __DIR__ . '/data';
        $file = $dataDirectory . '/responses.txt';
        $record = [
            'date' => date('Y-m-d H:i:s'),
            'name' => $name,
            'email' => $email,
            'category' => $category,
            'comment' => $comment
        ];
        $json = json_encode($record, JSON_UNESCAPED_UNICODE);
        if ($json === false) {
            $message = 'Не вдалося обробити дані анкети. Перевірте введений текст і спробуйте ще раз.';
        } elseif (!is_dir($dataDirectory) && !mkdir($dataDirectory, 0755, true) && !is_dir($dataDirectory)) {
            $message = 'Не вдалося створити папку для збереження анкет.';
        } elseif (file_put_contents($file, $json . PHP_EOL, FILE_APPEND | LOCK_EX) === false) {
            $message = 'Не вдалося зберегти анкету. Перевірте права доступу до папки data.';
        } else {
            $message = 'Дякуємо! Вашу анкету успішно збережено.';
        }
    } else {
        $message = 'Будь ласка, введіть ім’я та коректну адресу Email.';
    }
}

require_once __DIR__ . '/header.php';
?>

<h1>Анкета покупця</h1>

<?php if ($message): ?>
    <div class="alert"><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></div>
<?php endif; ?>

<form method="POST" action="survey.php" class="form-box">
    <label>Ваше ім'я *
        <input type="text" name="name" required placeholder="Іван Іваненко">
    </label>

    <label>Email *
        <input type="email" name="email" required placeholder="ivan@example.com">
    </label>

    <label>Яка категорія товарів цікавить найбільше?
        <select name="category">
            <option value="Ноутбуки та ПК">Ноутбуки та ПК</option>
            <option value="Смартфони">Смартфони</option>
            <option value="Аксесуари">Аксесуари</option>
        </select>
    </label>

    <label>Побажання щодо асортименту
        <textarea name="comment" rows="4" placeholder="Напишіть ваш відгук..."></textarea>
    </label>

    <button type="submit" class="btn">Надіслати анкету</button>
</form>

    </main>
    <footer>
        <div class="container"><p>&copy; <?= date('Y') ?> ElectroMax</p></div>
    </footer>
</body>
</html>