<?php
require 'connection.php';
session_start();

$user_id = $_SESSION['user_id'];
$item_size_id = $_POST['item_size_id'];
$quantity = $_POST['quantity'];

// Check current stock
$stockCheck = $connection->prepare("SELECT stock FROM item_sizes WHERE id = ?");
$stockCheck->bind_param("i", $item_size_id);
$stockCheck->execute();
$stockResult = $stockCheck->get_result();
$row = $stockResult->fetch_assoc();

if (!$row || $row['stock'] < $quantity) {
    echo "Insufficient stock.";
    exit;
}

// Insert into cart
$insert = $connection->prepare("INSERT INTO cart (user_id, item_size_id, quantity) VALUES (?, ?, ?) ON DUPLICATE KEY UPDATE quantity = quantity + VALUES(quantity)");
$insert->bind_param("iii", $user_id, $item_size_id, $quantity);

if ($insert->execute()) {
    // Deduct stock
    $updateStock = $connection->prepare("UPDATE item_sizes SET stock = stock - ? WHERE id = ?");
    $updateStock->bind_param("ii", $quantity, $item_size_id);
    $updateStock->execute();

    echo "Added to cart successfully!";
} else {
    echo "Error: " . $insert->error;
}
?>
