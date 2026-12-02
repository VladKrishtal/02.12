<?php
// Визначаємо поточну сторінку для підсвічування активного пункту меню
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ElectroMax — Магазин електроніки</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <div class="container header-content">
            <a href="index.php" class="logo">⚡ ElectroMax</a>
            <nav>
                <a href="index.php" class="<?= $current_page == 'index.php' ? 'active' : '' ?>">Головна</a>
                <a href="survey.php" class="<?= $current_page == 'survey.php' ? 'active' : '' ?>">Анкета покупця</a>
                <a href="admin.php" class="<?= $current_page == 'admin.php' ? 'active' : '' ?>">Адмін-панель</a>
            </nav>
        </div>
    </header>
    <main class="container">