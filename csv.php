<?php
include 'db.php';

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="menu.csv"');

$output = fopen('php://output', 'w');

fputcsv($output, array(
    'Dish_name',
    'Category',
    'Food_type',
    'Price',
    'Available-Date',
    'Description'
));

$result = $Conn->query("SELECT Dish_name, Category, Food_type, Price, Available_Date, description FROM menu");

    while ($row = $result->fetch_assoc()) {
        fputcsv($output, $row);
    }


fclose($output);
exit();
?>
