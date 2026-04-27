<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php"); // redirect if not logged in
    exit();
}
$user_id = $_SESSION['user_id']; // Make sure user is logged in
include 'connection.php';
include 'dashnav.php';
// === Fetch current user data ===
$query = "SELECT name, email, phone, address, password FROM users WHERE id = $user_id";
$result = mysqli_query($connection, $query);
$user = mysqli_fetch_assoc($result);

// === Handle profile update ===
$update_success = false;
$error_message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = mysqli_real_escape_string($connection, $_POST['name']);
    $email = mysqli_real_escape_string($connection, $_POST['email']);
    $phone = mysqli_real_escape_string($connection, $_POST['phone']);
    $address = mysqli_real_escape_string($connection, $_POST['address']);
    $password = $_POST['password'];

    $update_query = "
        UPDATE users 
        SET name = '$name', email = '$email', phone = '$phone', address = '$address'";

    if (!empty($password)) {
        $update_query .= ", password = '$password'";
    }

    $update_query .= " WHERE id = $user_id";

    if (mysqli_query($connection, $update_query)) {
        $update_success = true;
        $user['name'] = $name;
        $user['email'] = $email;
        $user['phone'] = $phone;
        $user['address'] = $address;
        if (!empty($password)) {
            $user['password'] = $password;
        }
    } else {
        $error_message = "Failed to update profile.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Edit Profile</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;700&display=swap" rel="stylesheet"/>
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
    }
    .cart-container {
        max-width: 600px;
        margin: 50px auto;
        background-color: #fff;
        padding: 30px;
        border-radius: 16px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }
    form label {
        display: block;
        margin-bottom: 6px;
        font-weight: 500;
    }
    form input[type="text"],
    form input[type="email"],
    form input[type="tel"],
    form input[type="password"],
    form textarea {
        width: 100%;
        padding: 10px;
        margin-bottom: 20px;
        border: 1px solid #ccc;
        border-radius: 8px;
    }
    input[type="submit"] {
        padding: 10px 20px;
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
    .message {
        text-align: center;
        margin-bottom: 20px;
        font-weight: bold;
    }
    .success {
        color: green;
    }
    .error {
        color: red;
    }
    @media screen and (max-width: 768px) {
        .cart-container {
            margin: 30px 20px;
            padding: 20px;
        }
    }
  </style>
</head>
<body>
  <div class="cart-container">
    <h1>Edit Profile</h1>

    <?php if ($update_success): ?>
        <p class="message success">Profile updated successfully!</p>
    <?php elseif ($error_message): ?>
        <p class="message error"><?php echo $error_message; ?></p>
    <?php endif; ?>

    <form method="post" action="editprofile.php">
      <label for="name">Full Name</label>
      <input type="text" name="name" id="name" value="<?php echo htmlspecialchars($user['name']); ?>" required>

      <label for="email">Email</label>
      <input type="email" name="email" id="email" value="<?php echo htmlspecialchars($user['email']); ?>" required>

      <label for="phone">Phone Number</label>
      <input type="tel" name="phone" id="phone" value="<?php echo htmlspecialchars($user['phone']); ?>" required>

      <label for="address">Address</label>
      <textarea name="address" id="address" rows="4" required><?php echo htmlspecialchars($user['address']); ?></textarea>

      <label for="password">New Password (leave blank to keep current password)</label>
      <input type="password" name="password" id="password" placeholder="Optional">

      <input type="submit" value="Update Profile">
    </form>
  </div>
</body>
</html>
