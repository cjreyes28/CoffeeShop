<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php"); // redirect if not logged in
    exit();
}
$user_id = $_SESSION['user_id']; // Make sure user is logged in
include 'connection.php';
include 'dashnav.php';
// ==== FETCH ORDER HISTORY ====
$query = "
    SELECT 
        oh.id AS order_id,
        oh.order_date,
        i.name AS item_name,
        isz.size AS item_size,
        isz.price AS item_price,
        od.quantity
    FROM order_history oh
    JOIN order_details od ON oh.id = od.order_id
    JOIN item_sizes isz ON od.item_size_id = isz.id
    JOIN items i ON isz.item_id = i.id
    WHERE oh.user_id = $user_id
    ORDER BY oh.order_date DESC
";
$result = mysqli_query($connection, $query);

// Group orders by order_id
$orders = [];
while ($row = mysqli_fetch_assoc($result)) {
    $orders[$row['order_id']]['order_date'] = $row['order_date'];
    $orders[$row['order_id']]['items'][] = $row;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order History</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;700&display=swap" rel="stylesheet">
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Poppins', sans-serif;
        }

        body {
            background-color: #8d6e63;
            color: #4b2e2e;
        }

        h1 {
            text-align: center;
            margin-bottom: 30px;
            color: black;
        }

        .cart-container {
            max-width: 1000px;
            margin: 50px auto;
            background-color: #fff;
            padding: 20px;
            border-radius: 16px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        .order-block {
            margin-bottom: 40px;
        }

        .order-header {
            font-weight: bold;
            margin-bottom: 10px;
            font-size: 1.1rem;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 10px;
        }

        th, td {
            padding: 12px;
            text-align: center;
            border-bottom: 1px solid #eee;
        }

        th {
            background-color: #f5e1d3;
        }

        .total {
            font-size: 1rem;
            text-align: right;
            margin-top: 10px;
        }

        @media screen and (max-width: 768px) {
            .cart-container {
                margin: 10px;
            }
            thead {
                display: none;
            }

            table, tbody, th, td, tr {
                display: block;
                width: 100%;
            }

            tr {
                margin-bottom: 20px;
                border-bottom: 2px solid #eee;
            }

            td {
                text-align: right;
                position: relative;
                padding-left: 50%;
            }

            td::before {
                content: attr(data-label);
                position: absolute;
                left: 20px;
                width: 45%;
                padding-left: 15px;
                font-weight: bold;
                text-align: left;
            }

        }
    </style>
</head>
<body>
    <div class="cart-container">
        <h1>Order History</h1>

        <?php if (!empty($orders)): ?>
            <?php foreach ($orders as $order_id => $order): 
                $order_total = 0;
            ?>
                <div class="order-block">
                    <div class="order-header">Order #<?php echo $order_id; ?> — <?php echo date("F j, Y g:i A", strtotime($order['order_date'])); ?></div>
                    <table>
                        <thead>
                            <tr>
                                <th>Item</th>
                                <th>Size</th>
                                <th>Price</th>
                                <th>Quantity</th>
                                <th>Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($order['items'] as $item): 
                                $subtotal = $item['item_price'] * $item['quantity'];
                                $order_total += $subtotal;
                            ?>
                                <tr>
                                    <td data-label="Item"><?php echo htmlspecialchars($item['item_name']); ?></td>
                                    <td data-label="Size"><?php echo htmlspecialchars($item['item_size']); ?></td>
                                    <td data-label="Price">₱<?php echo number_format($item['item_price'], 2); ?></td>
                                    <td data-label="Quantity"><?php echo $item['quantity']; ?></td>
                                    <td data-label="Subtotal">₱<?php echo number_format($subtotal, 2); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                    <div class="total"><strong>Order Total:</strong> ₱<?php echo number_format($order_total, 2); ?></div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p style="text-align:center">You have no past orders.</p>
        <?php endif; ?>
    </div>
</body>
</html>
