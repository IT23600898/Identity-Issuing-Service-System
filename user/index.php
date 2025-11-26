<?php
require 'header_session.php';
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>User Dashboard - Identity Issuing Service</title>

    <link rel="stylesheet" type="text/css" href="css/dashboard_style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:ital,wght@0,200..1000;1,200..1000&display=swap" rel="stylesheet">
</head>
<body>
<main>
        <div class="container">
            <!-- Side Navigation -->
            <div class="side-nav">
                <h2>User Dashboard</h2>
                <ul class="side-nav-bar">
                    <a href="index.php" class="side-nav-link"><li class="side-nav-item sub-active">Dashboard</li></a>
                    <a href="apply.php" class="side-nav-link"><li class="side-nav-item">Identity</li></a>
                    <a href="feedback.php" class="side-nav-link"><li class="side-nav-item">Feedbacks</li></a>
                    <a href="profile.php" class="side-nav-link"><li class="side-nav-item">My Account</li></a>
                    <a href="delete.php" class="side-nav-link"><li class="side-nav-item">Delete Account</li></a>
                    <a href="logout.php" class="side-nav-link"><li class="side-nav-item side-nav-logout">Logout &nbsp<i class="fa fa-sign-out"></i></li></a>
                </ul>
            </div>
            
            <!-- Main Content Area -->
            <div class="content">
                <div class="top">
                    <div class="account">
                        <img src="images/avatar.png" alt="user avatar">
                        <h3><?php echo $row['username']; ?></h3>
                    </div>
                    <div class="icons">
                        <i class="fa fa-bell"></i>
                        <i class="fa fa-cogs"></i>
                    </div>
                </div>
                <div class="middle">
                    <div class="box">
                        <marquee>
                            <h2> Welcome <?php echo $row['name']; ?> &nbsp Welcome <?php echo $row['name']; ?> &nbsp Welcome <?php echo $row['name']; ?></h2> 
                        </marquee>
                    </div>
                </div>
                <div class="bottom">
                    <div class="account_details">
                        <div class="row_details">
                            <div class="form-group">
                                <label for="name"><i class="fa fa-user"></i> Name</label><br>
                                <input type="text" id="name" name="name" value="<?php echo $row['name']; ?>" readonly>
                            </div>
                            <div class="form-group">
                                <label for="email"><i class="fa fa-envelope"></i> Email</label><br>
                                <input type="email" id="email" name="email" value="<?php echo $row['email']; ?>" readonly>
                            </div>
                        </div>
                        <div class="row_details">
                            <div class="form-group">
                                <label for="phonenumber"><i class="fa fa-phone"></i> Phone Number</label><br>
                                <input type="text"  name="phonenumber" value="<?php echo $row['phoneNumber']; ?>" readonly>
                            </div>
                            <div class="form-group">
                                <label for="username"><i class="fa fa-user"></i> Username</label><br>
                                <input type="text"  name="username" value="<?php echo $row['username']; ?>" readonly>
                            </div>
                        </div>
                        <a href="profile.php" class="profile_btn_link"><button class="profile-btn">Edit Details</button></a>
                    </div>
                </div>
            </div>
        </div>
    </main>
    <footer>

    </footer>
</body>
</html>
