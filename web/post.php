<?php

declare(strict_types=1);

session_start();

$username = isset($_POST['username']) ? trim((string) $_POST['username']) : '';

if ($username !== '') {
    $_SESSION['username'] = $username;
}

// Возвращаемся на index.php (в ту же папку web)
header('Location: index.php');
exit;