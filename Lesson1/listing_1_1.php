<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Библиотека - Главная</title>
</head>
<body>
    <h1>Добро пожаловать в библиотеку</h1>
    
    <?php
    // Чтение данных из JSON файла в ТЕКУЩЕЙ папке
    $data_file = 'library_data.json';
    
    if (file_exists($data_file)) {
        $json_data = file_get_contents($data_file);
        $library_data = json_decode($json_data, true);
        
        if ($library_data) {
            $total_books = count($library_data['books']);
            $total_readers = count($library_data['readers']);
            
            // Подсчет активных выдач (где return_date is null)
            $active_issues = 0;
            foreach ($library_data['issues'] as $issue) {
                if ($issue['return_date'] === null) {
                    $active_issues++;
                }
            }
            
            echo "<h2>Статистика библиотеки:</h2>";
            echo "<p>Всего книг в фонде: " . $total_books . "</p>";
            echo "<p>Зарегистрированных читателей: " . $total_readers . "</p>";
            echo "<p>Активных выдач: " . $active_issues . "</p>";
        } else {
            echo "Ошибка чтения данных из файла.";
        }
        
    } else {
        echo "Файл с данными не найден. <a href='create_data_here.php'>Создать данные</a>";
    }
    ?>
    
    <nav>
        <ul>
            <li><a href="listing_1_2.php">Список книг</a></li>
            <li><a href="listing_1_3.php">Список читателей</a></li>
            <li><a href="listing_1_4.php">Выдачи книг</a></li>
        </ul>
    </nav>
</body>
</html>