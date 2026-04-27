<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php"); // redirect if not logged in
    exit();
}
$user_id = $_SESSION['user_id']; // Make sure user is logged in
include 'connection.php';

// ==== HANDLE QUANTITY UPDATE ====
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_quantity'])) {
    $cart_id = (int)$_POST['cart_id'];
    $quantity = max(1, (int)$_POST['quantity']);

    // Get item_size_id from cart
    $stmt = $connection->prepare("SELECT item_size_id FROM cart WHERE id = ?");
    $stmt->bind_param("i", $cart_id);
    $stmt->execute();
    $stmt->bind_result($item_size_id);
    $stmt->fetch();
    $stmt->close();

    // Get available stock for that item_size_id
    $stmt = $connection->prepare("SELECT stock FROM item_sizes WHERE id = ?");
    $stmt->bind_param("i", $item_size_id);
    $stmt->execute();
    $stmt->bind_result($stock);
    $stmt->fetch();
    $stmt->close();

    // Check if requested quantity is within stock
    if ($quantity > $stock) {
        echo "<script>alert('Requested quantity ($quantity) exceeds available stock ($stock).'); window.location.href='cart.php';</script>";
        exit();
    }

    // Update the quantity if stock is sufficient
    $stmt = $connection->prepare("UPDATE cart SET quantity = ? WHERE id = ?");
    $stmt->bind_param("ii", $quantity, $cart_id);
    $stmt->execute();
    $stmt->close();

    // Redirect back to cart with success message
    echo "<script>alert('Quantity updated successfully.'); window.location.href='cart.php';</script>";
    exit();
}

// ==== HANDLE ITEM REMOVAL ====
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['remove_item'])) {
    $cart_id = (int)$_POST['cart_id'];

    $query = "DELETE FROM cart WHERE id = $cart_id";
    mysqli_query($connection, $query);
    header("Location: cart.php");
    exit();
}

// ==== HANDLE ORDER PLACEMENT ====
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['place_order'])) {
    $cart_query = "SELECT * FROM cart WHERE user_id = $user_id";
    $cart_result = mysqli_query($connection, $cart_query);

    if (mysqli_num_rows($cart_result) == 0) {
        header("Location: cart.php");
        exit();
    }

    // Create order
    $order_query = "INSERT INTO order_history (user_id, order_date) VALUES ($user_id, NOW())";
    mysqli_query($connection, $order_query);
    $order_id = mysqli_insert_id($connection);

    // Add order details
    while ($row = mysqli_fetch_assoc($cart_result)) {
        $item_size_id = $row['item_size_id'];
        $quantity = $row['quantity'];
        $detail_query = "INSERT INTO order_details (order_id, item_size_id, quantity) VALUES ($order_id, $item_size_id, $quantity)";
        mysqli_query($connection, $detail_query);
    }

    // Clear cart
    mysqli_query($connection, "DELETE FROM cart WHERE user_id = $user_id");

    header("Location: cart.php?success=1");
    exit();
}

// ==== FETCH CART ITEMS ====
$query = "
    SELECT 
        cart.id AS cart_id,
        items.name AS item_name,
        item_sizes.size AS item_size,
        item_sizes.price AS item_price,
        cart.quantity
    FROM cart
    JOIN item_sizes ON cart.item_size_id = item_sizes.id
    JOIN items ON item_sizes.item_id = items.id
    WHERE cart.user_id = $user_id
";
$result = mysqli_query($connection, $query);
$total = 0;

include 'dashnav.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Cart</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;700&display=swap" rel="stylesheet">
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Poppins', sans-serif;
        }

        body {
            background-color: #8d6e63;;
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

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        th, td {
            padding: 12px;
            text-align: center;
            border-bottom: 1px solid #eee;
        }

        th {
            background-color: #f5e1d3;
        }

        input[type="number"] {
            width: 60px;
            padding: 6px;
            border: 1px solid #ccc;
            border-radius: 8px;
        }

        input[type="submit"] {
            padding: 8px 16px;
            background-color: #6f4e37;
            color: #fff;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        input[type="submit"]:hover {
            background-color: #553c2a;
        }

        .total {
            font-size: 1.2rem;
            text-align: right;
            margin-bottom: 20px;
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
        <h1>Your Cart</h1>

        <?php if (mysqli_num_rows($result) > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th>Item</th>
                        <th>Size</th>
                        <th>Price</th>
                        <th>Quantity</th>
                        <th>Subtotal</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php while ($row = mysqli_fetch_assoc($result)): 
                    $subtotal = $row['item_price'] * $row['quantity'];
                    $total += $subtotal;
                ?>
                    <tr>
                        <td data-label="Item"><?php echo htmlspecialchars($row['item_name']); ?></td>
                        <td data-label="Size"><?php echo htmlspecialchars($row['item_size']); ?></td>
                        <td data-label="Price">₱<?php echo number_format($row['item_price'], 2); ?></td>
                        <td data-label="Quantity">
                            <form action="cart.php" method="post">
                                <input type="hidden" name="cart_id" value="<?php echo $row['cart_id']; ?>">
                                <input type="number" name="quantity" value="<?php echo $row['quantity']; ?>" min="1">
                                <input type="submit" name="update_quantity" value="Update">
                            </form>
                        </td>
                        <td data-label="Subtotal">₱<?php echo number_format($subtotal, 2); ?></td>
                        <td data-label="Actions">
                            <form action="cart.php" method="post">
                                <input type="hidden" name="cart_id" value="<?php echo $row['cart_id']; ?>">
                                <input type="submit" name="remove_item" value="Remove">
                            </form>
                        </td>
                    </tr>
                <?php endwhile; ?>
                </tbody>
            </table>

            <div class="total">
                <strong>Total:</strong> ₱<?php echo number_format($total, 2); ?>
            </div>

            <form action="cart.php" method="post" style="text-align:right">
                <input type="submit" name="place_order" value="Place Order">
            </form>
        <?php else: ?>
            <p style="text-align:center">Your cart is empty.</p>
        <?php endif; ?>
    </div>
</body>
</html>
