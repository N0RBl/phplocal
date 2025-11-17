<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Библиотека - Список читателей</title>
</head>
<body>
    <h1>Список читателей</h1>
    
    <?php
    $data_file = 'library_data.json';
    
    if (file_exists($data_file)) {
        $json_data = file_get_contents($data_file);
        $library_data = json_decode($json_data, true);
        
        if ($library_data) {
            echo "<table border='1' style='border-collapse: collapse; width: 100%;'>";
            echo "<tr style='background-color: #f2f2f2;'>
                    <th>Код</th>
                    <th>Ф.И.О.</th>
                    <th>Адрес</th>
                    <th>Телефон</th>
                    <th>Книг на руках</th>
                  </tr>";
            
            foreach ($library_data['readers'] as $reader) {
                // Подсчет книг на руках
                $books_taken = 0;
                foreach ($library_data['issues'] as $issue) {
                    if ($issue['reader_id'] == $reader['reader_id'] && $issue['return_date'] === null) {
                        $books_taken++;
                    }
                }
                
                $status = ($books_taken >= 5) ? " style='background-color: #ffcccc;'" : "";
                echo "<tr" . $status . ">";
                echo "<td>" . $reader['reader_id'] . "</td>";
                echo "<td>" . $reader['full_name'] . "</td>";
                echo "<td>" . $reader['address'] . "</td>";
                echo "<td>" . $reader['phone'] . "</td>";
                echo "<td>" . $books_taken . "</td>";
                echo "</tr>";
            }
            echo "</table>";
            
            echo "<p><small>Примечание: читатели с 5 и более книгами выделены красным</small></p>";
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