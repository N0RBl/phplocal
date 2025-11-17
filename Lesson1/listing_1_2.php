<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Библиотека - Список книг</title>
</head>
<body>
    <h1>Список книг в библиотеке</h1>
    
    <?php
    $data_file = 'library_data.json';
    
    if (file_exists($data_file)) {
        $json_data = file_get_contents($data_file);
        $library_data = json_decode($json_data, true);
        
        if ($library_data) {
            echo "<table border='1' style='border-collapse: collapse; width: 100%;'>";
            echo "<tr style='background-color: #f2f2f2;'>
                    <th>Шифр</th>
                    <th>Название</th>
                    <th>Автор</th>
                    <th>Год</th>
                    <th>Цена</th>
                    <th>Доступно</th>
                    <th>Издательство</th>
                    <th>Город</th>
                  </tr>";
            
            foreach ($library_data['books'] as $book) {
                // Находим издательство
                $publisher = null;
                foreach ($library_data['publishers'] as $pub) {
                    if ($pub['publisher_id'] == $book['publisher_id']) {
                        $publisher = $pub;
                        break;
                    }
                }
                
                echo "<tr>";
                echo "<td>" . $book['book_id'] . "</td>";
                echo "<td>" . $book['title'] . "</td>";
                echo "<td>" . $book['main_author'] . "</td>";
                echo "<td>" . $book['publication_year'] . "</td>";
                echo "<td>" . $book['price'] . " руб.</td>";
                echo "<td>" . $book['copies_available'] . " шт.</td>";
                echo "<td>" . $publisher['name'] . "</td>";
                echo "<td>" . $publisher['city'] . "</td>";
                echo "</tr>";
            }
            echo "</table>";
        } else {
            echo "Ошибка чтения данных из файла.";
        }
    } else {
        echo "Файл с данными не найден.";
    }
    ?>
    
    <br>
    <a href="listing_1_1.php">На главную</a>
</body>
</html>