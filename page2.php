<?php
// page2.php - страница для скачивания файла

// Проверяем наличие параметра text
if (isset($_GET['text']) && !empty($_GET['text'])) {
    $text = $_GET['text'];
    
    // Устанавливаем заголовки для скачивания файла
    header('Content-Type: text/plain; charset=utf-8');
    header('Content-Disposition: attachment; filename="downloaded_text.txt"');
    header('Content-Length: ' . strlen($text));
    
    // Выводим текст
    echo $text;
    exit;
    
} else {
    // Если параметр text отсутствует, показываем ошибку
    http_response_code(400);
    echo "Ошибка: параметр 'text' не указан в URL";
}