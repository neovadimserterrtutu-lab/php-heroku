<!doctype html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Простое приложение с сессией</title>
</head>
<body>
    <h1>Обо мне</h1>
    <p>Автор: Вадим (подставь свои данные).</p>

    <h2>Введите своё имя</h2>

    <form action="post.php" method="post">
        <label for="username">Имя пользователя:</label><br>
        <input type="text" id="username" name="username">
        <br><br>
        <button type="submit">Отправить</button>
    </form>
</body>
</html>