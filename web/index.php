<?php

declare(strict_types=1);

session_start();

$username = $_SESSION['username'] ?? '';

// Если имя уже сохранено — приветствуем и не показываем форму
if ($username !== '') {
    ?>
    <!doctype html>
    <html lang="ru">
    <head>
        <meta charset="UTF-8">
        <title>Простое приложение с сессией</title>
    </head>
    <body>
        <h1>Здравствуйте, <?= htmlspecialchars($username, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>!</h1>
        <p>Рады вас видеть на сайте.</p>
        <p><a href="exit.php">Выйти</a></p>
    </body>
    </html>
    <?php
    exit;
}

// Иначе подключаем форму
include __DIR__ . '/form.php';