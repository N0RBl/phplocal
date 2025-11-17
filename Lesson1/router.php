<?php
$request_uri = $_SERVER['REQUEST_URI'];
$script_name = $_SERVER['SCRIPT_NAME'];

// Убираем параметры запроса
$path = parse_url($request_uri, PHP_URL_PATH);

// Если запрос к корню, показываем главную страницу
if ($path === '/' || $path === '/listing_1_1.php') {
    include 'listing_1_1.php';
    exit;
}

// Извлекаем имя файла из пути
$filename = basename($path);

// Разрешенные файлы
$allowed_files = array(
    'listing_1_1.php',
    'listing_1_2.php', 
    'listing_1_3.php',
    'listing_1_4.php',
    'test_simple.php',
    'create_data_here.php'
);

if (in_array($filename, $allowed_files)) {
    if (file_exists($filename)) {
        include $filename;
    } else {
        http_response_code(404);
        echo "Файл не найден: " . $filename;
    }
} else {
    http_response_code(404);
    echo "Страница не найдена";
}
?>