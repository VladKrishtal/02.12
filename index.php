<?php require_once __DIR__ . '/header.php'; ?>

<section class="hero">
    <h1>Ласкаво просимо до ElectroMax!</h1>
    <p>Сучасна техніка та гаджети за найкращими цінами. Оберіть потрібний товар або пройдіть опитування для отримання знижки.</p>
    <a href="survey.php" class="btn">Пройти анкету</a>
</section>

<h2>Популярні товари</h2>
<div class="products-grid">
    <?php
    $products = [
        ['name' => 'Ноутбук ProBook 15', 'price' => '28 500 грн', 'desc' => 'Потужний ноутбук для роботи та навчання.'],
        ['name' => 'Смартфон Galaxy X', 'price' => '19 999 грн', 'desc' => 'Яскравий AMOLED-екран та чудова камера.'],
        ['name' => 'Навушники SoundMax', 'price' => '3 200 грн', 'desc' => 'Активне шумозаглушення та 30 годин роботи.']
    ];

    foreach ($products as $item): ?>
        <div class="card">
            <h3><?= htmlspecialchars($item['name'], ENT_QUOTES, 'UTF-8') ?></h3>
            <p><?= htmlspecialchars($item['desc'], ENT_QUOTES, 'UTF-8') ?></p>
            <div class="price"><?= htmlspecialchars($item['price'], ENT_QUOTES, 'UTF-8') ?></div>
        </div>
    <?php endforeach; ?>
</div>

    </main>
    <footer>
        <div class="container">
            <p>&copy; <?= date('Y') ?> ElectroMax. Усі права захищено.</p>
        </div>
    </footer>
</body>
</html>