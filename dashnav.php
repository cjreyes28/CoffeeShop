<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" />
  <script src="https://kit.fontawesome.com/f4fd743038.js" crossorigin="anonymous"></script>
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <title>Document</title>
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }
    h1, h2, h3 {
    font-family: Georgia, 'Times New Roman', Times, serif;
    }
    header {
      background-color: #5d4a37;
      color: #f8f3e9;
      padding: 0.1rem;
      display: flex;
      justify-content: space-between;
      align-items: center;
      box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    }

    .logo img {
      width: 40px;
      height: 40px;
    }

    .top_menu ul {
      display: flex;
      list-style: none;
    }

    .top_menu ul li {
      position: relative;
    }

    .top_menu ul li a {
      display: block;
      margin: 5px;
      width: 35px;
      height: 35px;
      line-height: 35px;
      text-align: center;
      border: 1px solid rgb(173, 122, 46);
      border-radius: 50%;
      color: rgb(226, 191, 146);
      text-decoration: none;
    }

    .top_menu ul li a:hover {
      background: white;
      color: #533910;
    }

    .top_menu ul li a:hover i {
      color: #633f13;
    }

    .dropdown-menu {
      position: absolute;
      top: 45px;
      right: 0;
      background-color: #fff;
      color: #333;
      border-radius: 5px;
      display: none;
      flex-direction: column;
      min-width: 150px;
      box-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
      z-index: 100;
    }

    .dropdown-menu button {
      padding: 10px;
      border: none;
      background: none;
      text-align: left;
      width: 100%;
      cursor: pointer;
      font-size: 0.9rem;
      color: #333;
    }

    .dropdown-menu button:hover {
      background-color: #eee;
    }
  </style>
</head>
<body>
  <div id="homepage">
    <header>
      <div class="logo">
        <a href="dashboard.php">
          <img
                src="images/Logo1.png"
                alt="logo"
                style="width: 180px; height: 70px; position: 0px 50px"
            />
        </a>
      </div>
      <div class="top_menu">
        <ul>
          <li><a href="dashboard.php"><i class='fas'>&#xf290;</i></a></li>
          <li><a href="cart.php"><i class="fa fa-shopping-cart"></i></a></li>
          <li><a href="history.php"><i class="fa fa-history"></i></a></li>
          <li class="profile-dropdown">
            <a href="#" id="profile-toggle"><i class="fa fa-user"></i></a>
            <div class="dropdown-menu" id="profile-dropdown-menu">
              <button onclick="location.href='profile.php'"><i class="fa fa-user-circle"></i> See Profile</button>
              <button onclick="location.href='editprofile.php'"><i class="fa fa-edit"></i> Edit Profile</button>
              <button onclick="confirmLogout()"><i class="fa fa-sign-out-alt"></i> Log Out</button>
            </div>
          </li>
        </ul>
      </div>
    </header>
  </div>

  <script>
    $(document).ready(function () {
      $('#profile-toggle').on('click', function (e) {
        e.preventDefault();
        $('#profile-dropdown-menu').toggle();
        $('.dropdown-menu').not('#profile-dropdown-menu').hide(); // hide others
      });

      // Hide dropdown when clicking outside
      $(document).on('click', function (e) {
        if (!$(e.target).closest('.profile-dropdown').length) {
          $('#profile-dropdown-menu').hide();
        }
      });
    });
     // 👇 This is the new logout confirmation script
    function confirmLogout() {
      if (confirm("Are you sure you want to log out?")) {
        window.location.href = 'logout.php';
      }
    }
  </script>
</body>
</html>

