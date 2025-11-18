<?php
// Запускаем сессию чтобы получить данные о счетчике
session_start();

// Получаем количество посещений третьей страницы
$visitCount = isset($_SESSION['page3_visit_count']) ? $_SESSION['page3_visit_count'] : 0;
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Четвертая страница</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
            text-align: center;
        }
        .success {
            background: #d4edda;
            color: #155724;
            padding: 20px;
            border-radius: 8px;
            margin: 20px 0;
        }
        .links a {
            display: inline-block;
            margin: 10px;
            padding: 10px 20px;
            background: #27ae60;
            color: white;
            text-decoration: none;
            border-radius: 4px;
        }
    </style>
</head>
<body>
    <h1>Четвертая страница</h1>
    
    <div class="success">
        <h2>🎉 Успешный редирект! 🎉</h2>
        <p>Вы были автоматически перенаправлены на эту страницу после <strong><?php echo $visitCount; ?></strong> посещений третьей страницы.</p>
        <p>Это произошло потому, что счетчик посещений стал кратным 3.</p>
    </div>
    
    <div class="info">
        <h3>Статистика</h3>
        <p>Третья страница была открыта: <?php echo $visitCount; ?> раз(а)</p>
        <p>Редирект сработал при значении: <?php echo $visitCount; ?></p>
    </div>
    
    <div class="links">
        <a href="page3.php">Вернуться на третью страницу</a>
        <a href="index.php">На главную</a>
    </div>
</body>
</html>