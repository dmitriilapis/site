<?php
// Устанавливаем код ответа 404
http_response_code(404);

// Устанавливаем заголовки для браузера
header("HTTP/1.0 404 Not Found");
header("Status: 404 Not Found");

// Можно также добавить другие заголовки для предотвращения кэширования
header("Cache-Control: no-cache, must-revalidate");
header("Expires: Sat, 26 Jul 1997 05:00:00 GMT");

// Завершаем выполнение скрипта
exit('<!DOCTYPE html>
<html>
<head>
    <title>404 Not Found</title>
</head>
<body>
    <h1>Not Found</h1>
    <p>Страница недоступна, вернитесь обратно <a href="../">Вернуться</a></p>
</body>
</html>');