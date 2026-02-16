<?php

declare(strict_types=1);

session_start();

// Очищаем только имя пользователя
unset($_SESSION['username']);

header('Location: index.php');
exit;