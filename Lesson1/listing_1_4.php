<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Библиотека - Текущие выдачи</title>
</head>
<body>
    <h1>Текущие выдачи книг</h1>
    
    <?php
    $data_file = 'library_data.json';
    
    if (file_exists($data_file)) {
        $json_data = file_get_contents($data_file);
        $library_data = json_decode($json_data, true);
        
        if ($library_data) {
            $active_issues = [];
            foreach ($library_data['issues'] as $issue) {
                if ($issue['return_date'] === null) {
                    $active_issues[] = $issue;
                }
            }
            
            if (count($active_issues) > 0) {
                echo "<table border='1' style='border-collapse: collapse; width: 100%;'>";
                echo "<tr style='background-color: #f2f2f2;'>
                        <th>Читатель</th>
                        <th>Книга</th>
                        <th>Шифр книги</th>
                        <th>Дата выдачи</th>
                        <th>Дней на руках</th>
                        <th>Статус</th>
                        <th>Роспись</th>
                      </tr>";
                
                foreach ($active_issues as $issue) {
                    // Находим читателя
                    $reader = null;
                    foreach ($library_data['readers'] as $r) {
                        if ($r['reader_id'] == $issue['reader_id']) {
                            $reader = $r;
                            break;
                        }
                    }
                    
                    // Находим книгу
                    $book = null;
                    foreach ($library_data['books'] as $b) {
                        if ($b['book_id'] == $issue['book_id']) {
                            $book = $b;
                            break;
                        }
                    }
                    
                    // Расчет дней
                    $issue_date = new DateTime($issue['issue_date']);
                    $today = new DateTime();
                    $days_passed = $today->diff($issue_date)->days;
                    
                    $status = ($days_passed > 20) ? "Просрочено" : "В норме";
                    $row_color = ($days_passed > 20) ? " style='background-color: #ffcccc;'" : "";
                    
                    echo "<tr" . $row_color . ">";
                    echo "<td>" . $reader['full_name'] . "</td>";
                    echo "<td>" . $book['title'] . "</td>";
                    echo "<td>" . $issue['book_id'] . "</td>";
                    echo "<td>" . $issue['issue_date'] . "</td>";
                    echo "<td>" . $days_passed . "</td>";
                    echo "<td>" . $status . "</td>";
                    echo "<td>" . $issue['signature'] . "</td>";
                    echo "</tr>";
                }
                echo "</table>";
            } else {
                echo "<p>Нет активных выдач</p>";
            }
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