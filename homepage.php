<?php
include 'connection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'signup') {
        $name = $_POST['name'] ?? '';
        $email = $_POST['email'] ?? '';
        $phone = $_POST['phone'] ?? '';
        $address = $_POST['address'] ?? '';
        $password = $_POST['password'] ?? '';

        // Email validation: must be valid and end with '@gmail.com'
        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || substr($email, -10) !== '@gmail.com') {
            echo 'invalid_email';
            exit;
        }


        // Phone validation
        if (!preg_match('/^09\d{9}$/', $phone)) {
            echo 'invalid_phone';
            exit;
        }

        // Password length check
        if (strlen($password) < 8 || strlen($password) > 12) {
            echo 'invalid_password';
            exit;
        }

        // Duplicate email
        $stmt = $connection->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        if ($stmt->get_result()->num_rows > 0) {
            echo 'email_exists';
            exit;
        }

        // Duplicate phone
        $stmt = $connection->prepare("SELECT id FROM users WHERE phone = ?");
        $stmt->bind_param("s", $phone);
        $stmt->execute();
        if ($stmt->get_result()->num_rows > 0) {
            echo 'phone_exists';
            exit;
        }

        // Insert new user
        $stmt = $connection->prepare("INSERT INTO users (name, email, phone, address, password) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $name, $email, $phone, $address, $password);
        if ($stmt->execute()) {
            echo 'success';
        } else {
            echo 'error';
        }
        exit;
    }

    if ($action === 'login') {
    session_start(); // start session

    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    $stmt = $connection->prepare("SELECT * FROM users WHERE email = ? AND password = ?");
    $stmt->bind_param("ss", $email, $password);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();
        $_SESSION['user_id'] = $user['id']; // store user ID in session
        echo 'login_success';
    } else {
        echo 'login_failed';
    }
    exit;
}
}
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link rel="stylesheet" href="homepage.css" />
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <!-- Bootstrap Icons CDN -->
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css"
    />
    <title>Just Do Coffee | Coffee Shop</title>
    <style>
        .modal-content{
            background-image: url(images/download.jpg);
            background-size: cover;
            background-position: center;
        }
    </style>

</head>
<body>
    <!--Homepage-->
    <div id="homepage">
        <header>
            <div class="logo">
            <a href="index.php"><img
                src="images/Logo1.png"
                alt="logo"
                style="width: 180px; height: 70px; position: 0px 50px"
            /></a>
            </div>
            <button class="hamburger" onclick="toggleNav()">☰</button>
            <div class="nav-links" id="navLinks">
                <button onclick="window.location.href='menu.php'">MENU</button>
                <button onclick="openModal('loginModal')">LOG IN</button>
                <button onclick="openModal('signupModal')">SIGN UP</button>
            </div>
        </header>
    </div>

    <!--Log In-->
    <div id="loginModal" class="modal">
        <div class="modal-content">
            <h2>Log In</h2>
            <form id="loginForm">
            <div class="form-group">
                <label for="loginEmail">Email</label>
                <input type="email" id="loginEmail" required />
            </div>

            <div class="form-group password-container">
                <label for="loginPassword">Password</label>
                <input type="password" id="loginPassword" required />
            </div>

            <div class="form-buttons">
                <button
                  type="button"
                  class="cta-button close-modal"
                  onclick="closeModal('loginModal')"
                >
                  Cancel
                </button>
                <button type="submit" class="cta-button">Log In</button>
            </div>
            </form>
        </div>
    </div>

    <!--Sign Up-->
    <div id="signupModal" class="modal">
        <div class="modal-content">
            <h2>Sign Up</h2>
            <form id="signupForm">
            <div class="form-group">
                <label for="signupName">Name</label>
                <input type="text" id="signupName" required />
            </div>
            <div class="form-group">
                <label for="signupEmail">Email</label>
                <input type="email" id="signupEmail" required />
            </div>
            <div class="form-group">
                <label for="signupPhone">Phone Number</label>
                <input type="tel" id="signupPhone" required />
            </div>
            <div class="form-group">
                <label for="signupAddress">Address</label>
                <input type="text" id="signupAddress" required />
            </div>

            <div class="form-group password-container">
                <label for="signupPassword">Password</label>
                <input type="password" id="signupPassword" required />
            </div>

            <div class="form-buttons">
                <button
                  type="button"
                  class="cta-button close-modal"
                  onclick="closeModal('signupModal')"
                >
                  Cancel
                </button>
                <button type="submit" class="cta-button">Sign Up</button>
            </div>
            </form>
        </div>
    </div>

    <script>
        function openModal(id) {
            const modal = document.getElementById(id);
            modal.classList.add("active");
            modal.style.display = "flex"; // show flex so justify-content / align-items work
        }

        function closeModal(id) {
            const modal = document.getElementById(id);
            modal.classList.remove("active");
            // Wait for animation to finish before hiding
            setTimeout(() => {
                modal.style.display = "none";
            }, 300); // match CSS transition duration
        }

        // Close modal when clicking outside the modal-content
        window.onclick = function (event) {
            const modals = document.querySelectorAll(".modal");
            modals.forEach((modal) => {
                if (event.target === modal) {
                    modal.classList.remove("active");
                    setTimeout(() => {
                        modal.style.display = "none";
                    }, 300);
                }
            });
        };

        function toggleNav() {
            const nav = document.getElementById("navLinks");
            nav.classList.toggle("show");

            const hamburger = document.querySelector(".hamburger");
            hamburger.classList.toggle("active");
        }

        // Close nav when any nav button is clicked
        const nav = document.getElementById("navLinks");
        const navButtons = nav.querySelectorAll("button");

        navButtons.forEach((button) => {
            button.addEventListener("click", () => {
                nav.classList.remove("show");
                document.querySelector(".hamburger").classList.remove("active");
            });
        });

        function getFriendlyMessage(code) {
            switch(code) {
                case 'invalid_email': return "Email must be 'example@gmail.com' and valid.";
                case 'invalid_phone': return "Phone number must start with '09' and be 11 digits.";
                case 'invalid_password': return "Password must be 8-12 characters.";
                case 'email_exists': return "This email is already registered.";
                case 'phone_exists': return "This phone number is already registered.";
                case 'error': return "Something went wrong. Please try again.";
                default: return "Unknown error: " + code;
            }
        }

        document.getElementById("signupForm").addEventListener("submit", function (e) {
            e.preventDefault();

            const data = new FormData();
            data.append("action", "signup");
            data.append("name", document.getElementById("signupName").value);
            data.append("email", document.getElementById("signupEmail").value);
            data.append("phone", document.getElementById("signupPhone").value);
            data.append("address", document.getElementById("signupAddress").value);
            data.append("password", document.getElementById("signupPassword").value);

            fetch("homepage.php", {
                method: "POST",
                body: data
            })
            .then(res => res.text())
            .then(response => {
                if (response === "success") {
                    Swal.fire({
                    icon: 'success',
                    title: 'Success',
                    text: 'Signup successful!',
                    timer: 2000,
                    showConfirmButton: false,
                    });
                    closeModal("signupModal");
                } else {
                    Swal.fire({
                    icon: 'error',
                    title: 'Oops...',
                    text: getFriendlyMessage(response),
                    });
                }
            });
        });



        document.getElementById('loginForm').addEventListener('submit', function(e) {
            e.preventDefault();

            const email = document.getElementById('loginEmail').value;
            const password = document.getElementById('loginPassword').value;

            const formData = new FormData();
            formData.append('action', 'login');
            formData.append('email', email);
            formData.append('password', password);

            fetch('homepage.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.text())
            .then(data => {
                if (data === 'login_success') {
                    Swal.fire({
                        icon: 'success',
                        title: 'Welcome!',
                        text: 'Login successful.',
                        timer: 1500,
                        showConfirmButton: false
                    });
                    setTimeout(() => {
                        window.location.href = 'dashboard.php';
                    }, 1500);
                } else if (data === 'login_failed') {
                    Swal.fire({
                        icon: 'error',
                        title: 'Login Failed',
                        text: 'Invalid email or password.',
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: getFriendlyMessage(data), // If you have a utility like in signup
                    });
                }
            })
            .catch(error => {
                console.error('Error:', error);
                Swal.fire({
                    icon: 'error',
                    title: 'Network Error',
                    text: 'An error occurred while logging in. Please try again.',
                });
            });
        });

    </script>
</body>
</html>
