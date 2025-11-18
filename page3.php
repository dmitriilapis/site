<?php
// Запускаем сессию
session_start();

// Обработка сброса счетчика
if (isset($_GET['reset']) && $_GET['reset'] == '1') {
    $_SESSION['page3_visit_count'] = 0;
    header('Location: page3.php');
    exit;
}

// Инициализируем счетчик посещений в сессии
if (!isset($_SESSION['page3_visit_count'])) {
    $_SESSION['page3_visit_count'] = 0;
}

// Увеличиваем счетчик при каждом открытии страницы
$_SESSION['page3_visit_count']++;

// Получаем текущее значение счетчика
$visitCount = $_SESSION['page3_visit_count'];

// Проверяем, кратно ли трем текущее количество открытий
if ($visitCount % 3 === 0) {
    // Выполняем редирект на четвертую страницу
    header('Location: page4.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Третья страница</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
        }
        .counter {
            background: #f5f5f5;
            padding: 20px;
            border-radius: 8px;
            margin: 20px 0;
            text-align: center;
        }
        .count-number {
            font-size: 2em;
            color: #2c3e50;
            font-weight: bold;
        }
        .next-redirect {
            background: #e8f4fd;
            padding: 15px;
            border-radius: 5px;
            margin: 15px 0;
        }
        .links {
            margin-top: 20px;
        }
        .links a {
            display: inline-block;
            margin: 5px 10px 5px 0;
            padding: 8px 15px;
            background: #3498db;
            color: white;
            text-decoration: none;
            border-radius: 4px;
        }
        .links a:hover {
            background: #2980b9;
        }
    </style>
</head>
<body>
    <h1>Третья страница</h1>
    
    <div class="counter">
        <h2>Счетчик посещений</h2>
        <div class="count-number"><?php echo $visitCount; ?></div>
        <p>Количество открытий этой страницы в текущей сессии</p>
    </div>
    
    <div class="next-redirect">
        <h3>Информация о редиректе</h3>
        <p>Редирект на четвертую страницу произойдет, когда счетчик будет кратным 3.</p>
        <p><strong>Следующий редирект через: <?php echo 3 - ($visitCount % 3); ?> открытие(ий)</strong></p>
    </div>
    
    <div class="session-info">
        <h3>Информация о сессии</h3>
        <p>ID сессии: <code><?php echo session_id(); ?></code></p>
        <p>Имя сессии: <code><?php echo session_name(); ?></code></p>
    </div>
    
    <div class="links">
        <a href="page3.php">Обновить страницу (увеличит счетчик)</a>
        <a href="page3.php?reset=1">Сбросить счетчик</a>
        <a href="index.php">На главную</a>
        <a href="page4.php">Перейти на 4-ю страницу</a>
    </div>
</body>
</html>