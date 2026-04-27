<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php"); // redirect if not logged in
    exit();
}
$user_id = $_SESSION['user_id']; // Make sure user is logged in
include 'connection.php';
include 'dashnav.php';

$query = "SELECT name, email, phone, address FROM users WHERE id = $user_id";
$result = mysqli_query($connection, $query);
$user = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Your Profile</title>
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

    .profile-container {
      max-width: 600px;
      margin: 50px auto;
      background-color: #fff;
      padding: 30px;
      border-radius: 16px;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }

    h1 {
      text-align: center;
      margin-bottom: 20px;
    }

    .greeting {
      text-align: center;
      font-size: 1.2rem;
      margin-bottom: 30px;
    }

    .profile-info label {
      font-weight: 600;
      display: block;
      margin-top: 10px;
      color: #4b2e2e;
    }

    .profile-info p {
      margin-top: 5px;
      padding: 10px;
      background-color: #f5e1d3;
      border-radius: 8px;
    }

    @media screen and (max-width: 768px) {
      .profile-container {
        margin: 30px 20px;
        padding: 20px;
      }
    }
  </style>
</head>
<body>
  <div class="profile-container">
    <h1>Your Profile</h1>
    <p class="greeting">Hi, <?php echo htmlspecialchars($user['name']); ?>!</p>

    <div class="profile-info">
      <label>Email:</label>
      <p><?php echo htmlspecialchars($user['email']); ?></p>

      <label>Phone:</label>
      <p><?php echo htmlspecialchars($user['phone']); ?></p>

      <label>Address:</label>
      <p><?php echo nl2br(htmlspecialchars($user['address'])); ?></p>
    </div>
  </div>
</body>
</html>
