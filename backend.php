<?php
header('Content-Type: application/json');
session_start();

include 'connection.php';

$data = json_decode(file_get_contents('php://input'), true);
if (!$data || !isset($data['action'])) {
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
    exit;
}

$action = $data['action'];

switch ($action) {

    case 'signup':
        $name = $connection->real_escape_string(trim($data['name']));
        $email = $connection->real_escape_string(trim($data['email']));
        $phone = $connection->real_escape_string(trim($data['phone']));
        $address = $connection->real_escape_string(trim($data['address']));
        $password = $connection->real_escape_string(trim($data['password']));

        // Basic validation
        if (empty($name) || empty($email) || empty($password)) {
            echo json_encode(['success' => false, 'message' => 'Please fill all required fields']);
            exit;
        }

        // Check if email exists
        $check = $connection->query("SELECT id FROM users WHERE email='$email'");
        if ($check->num_rows > 0) {
            echo json_encode(['success' => false, 'message' => 'Email already registered']);
            exit;
        }

        // For security, password should be hashed; but as per your previous note, if you want plain (NOT recommended) just save as is.
        // $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $hashed_password = $password;

        $sql = "INSERT INTO users (name, email, phone, address, password) VALUES ('$name', '$email', '$phone', '$address', '$hashed_password')";
        if ($connection->query($sql) === TRUE) {
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Database error: ' . $connection->error]);
        }
        break;

    case 'login':
        $email = $connection->real_escape_string(trim($data['email']));
        $password = $connection->real_escape_string(trim($data['password']));

        $sql = "SELECT * FROM users WHERE email='$email' LIMIT 1";
        $result = $connection->query($sql);

        if ($result->num_rows == 1) {
            $user = $result->fetch_assoc();

            // Check password - if hashed, use password_verify()
            // if (password_verify($password, $user['password'])) {
            if ($password === $user['password']) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['name'];

                echo json_encode(['success' => true, 'name' => $user['name']]);
            } else {
                echo json_encode(['success' => false, 'message' => 'Incorrect password']);
            }
        } else {
            echo json_encode(['success' => false, 'message' => 'Email not found']);
        }
        break;

    case 'purchase':
        if (!isset($_SESSION['user_id'])) {
            echo json_encode(['success' => false, 'message' => 'Please login to place orders']);
            exit;
        }

        $user_id = $_SESSION['user_id'];
        $order = $data['order'];
        $total = $order['total'];
        $items = $order['items'];

        // Insert into orders
        $sql_order = "INSERT INTO orders (user_id, total) VALUES ($user_id, $total)";
        if ($connection->query($sql_order) === TRUE) {
            $order_id = $connection->insert_id;

            // Insert order items
            $success = true;
            foreach ($items as $item) {
                $name = $connection->real_escape_string($item['name']);
                $price = $item['price'];
                $quantity = $item['quantity'];

                $sql_item = "INSERT INTO order_items (order_id, product_name, quantity, price) VALUES ($order_id, '$name', $quantity, $price)";
                if (!$connection->query($sql_item)) {
                    $success = false;
                    break;
                }
            }

            if ($success) {
                echo json_encode(['success' => true]);
            } else {
                echo json_encode(['success' => false, 'message' => 'Failed to save order items']);
            }
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to save order: ' . $connection->error]);
        }
        break;

    default:
        echo json_encode(['success' => false, 'message' => 'Unknown action']);
        break;
}

$connection->close();
?>
