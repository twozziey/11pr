<?php
session_start();
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("Location: login.php");
    exit;
}

include 'db_connection.php';

// Получаем тип данных для экспорта
$type = isset($_GET['type']) ? $_GET['type'] : '';

// Проверяем допустимые типы
$allowed_types = ['club_cards', 'sold_cards', 'users'];
if (!in_array($type, $allowed_types)) {
    die("Invalid export type");
}

// Устанавливаем кодировку соединения с БД (если используется MySQLi)
$conn->set_charset("utf8");

// Запрос к базе данных
$sql = "SELECT * FROM $type";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    // Устанавливаем правильные заголовки для Excel с UTF-8
    header('Content-Type: application/vnd.ms-excel; charset=utf-8');
    header('Content-Disposition: attachment; filename="'.$type.'_export_'.date('Y-m-d').'.xls"');
    
    // Добавляем BOM для корректного отображения кириллицы в Excel
    echo "\xEF\xBB\xBF"; // UTF-8 BOM
    
    // Начинаем вывод данных
    echo "<table border='1'>";
    
    // Выводим заголовки столбцов
    echo "<tr>";
    while ($fieldinfo = $result->fetch_field()) {
        echo "<th>".ucfirst(str_replace('_', ' ', $fieldinfo->name))."</th>";
    }
    echo "</tr>";
    
    // Выводим данные
    $result->data_seek(0); // Сбрасываем указатель на начало
    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        foreach ($row as $value) {
            // Проверяем на NULL перед выводом
            echo "<td>".($value !== null ? htmlspecialchars($value, ENT_QUOTES, 'UTF-8') : '')."</td>";
        }
        echo "</tr>";
    }
    
    echo "</table>";
} else {
    echo "No data found for export";
}

$conn->close();
exit;
?>