<?php
// Простой роутер
$request = $_SERVER['REQUEST_URI'];

// Убираем начальный слеш
$path = ltrim($request, '/');

// Если пустой путь или главная страница
if ($path === '' || $path === 'listing_1_1.php') {
    include 'listing_1_1.php';
} 
// Список книг
else if ($path === 'listing_1_2.php') {
    include 'listing_1_2.php';
}
// Список читателей
else if ($path === 'listing_1_3.php') {
    include 'listing_1_3.php';
}
// Выдачи книг
else if ($path === 'listing_1_4.php') {
    include 'listing_1_4.php';
}
// Другие файлы
else if (file_exists($path)) {
    include $path;
}
// Страница не найдена
else {
    echo "Страница не найдена: " . $path;
    http_response_code(404);
}
?>