<?php
require 'connection.php';

if (isset($_GET['item_id'])) {
    $item_id = $_GET['item_id'];

    $stmt = $connection->prepare("SELECT id, size, price, stock FROM item_sizes WHERE item_id = ?");
    $stmt->bind_param("i", $item_id);
    $stmt->execute();
    $result = $stmt->get_result();

    $sizes = [];
    while ($row = $result->fetch_assoc()) {
        $sizes[] = $row;
    }

    echo json_encode($sizes);
}
?>
