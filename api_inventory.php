<?php
require 'db_connect.php'; // Connect to myloveri database

header('Content-Type: application/json');

try {
    // Get inventory information from the database
    $stmt = $pdo->query("SELECT product_name, price, stock FROM products");
    $inventory = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode($inventory);
    
} catch (PDOException $e) {
    echo json_encode(["error" => $e->getMessage()]);
}
?>