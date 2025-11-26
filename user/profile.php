<?php
require 'header_session.php';
?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>User Dashboard - Identity Issuing Service</title>

	<link rel="stylesheet" type="text/css" href="css/profile_style.css">
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<link href="https://fonts.googleapis.com/css2?family=Nunito:ital,wght@0,200..1000;1,200..1000&display=swap" rel="stylesheet">
</head>
<body>
    <main>
        <div class="container">
        <div class="side-nav">
                <h2>User Dashboard</h2>
                <ul class="side-nav-bar">
                    <a href="index.php" class="side-nav-link"><li class="side-nav-item">Dashboard</li></a>
                    <a href="apply.php" class="side-nav-link"><li class="side-nav-item">Identity Apply</li></a>
                    <a href="feedback.php" class="side-nav-link"><li class="side-nav-item">Feedbacks</li></a>
                    <a href="profile.php" class="side-nav-link"><li class="side-nav-item sub-active">My Account</li></a>
                    <a href="delete.php" class="side-nav-link"><li class="side-nav-item">Delete Account</li></a>
                    <a href="logout.php" class="side-nav-link"><li class="side-nav-item side-nav-logout">Logout &nbsp<i class="fa fa-sign-out"></i></li></a>
                </ul>
            </div>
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
                            <h2> Welcome <?php echo $row['name']; ?>  &nbsp Welcome <?php echo $row['name']; ?> &nbsp Welcome <?php echo $row['name']; ?></h2> 
                        </marquee>
                    </div>
                </div>
                <div class="bottom">
                    <div class="account_details">
                        <form action="update.php" method="POST">
                            <h2 style="text-align: center;padding: 20px 0px;">Your Account Informations</h2>
                            <div class="row_details">
                                <div class="form-group">
                                    <label for="name"><i class="fa fa-user"></i> Name</label><br>
                                    <input type="text" id="name" name="name" value="<?php echo $row['name']; ?>" >
                                </div>
                                <div class="form-group">
                                    <label for="email"><i class="fa fa-envelope"></i> Email</label><br>
                                    <input type="email" id="email" name="email" value="<?php echo $row['email']; ?>" >
                                </div>
                            </div>
                            <div class="row_details">
                                <div class="form-group">
                                    <label for="phonenumber"><i class="fa fa-phone"></i> Phone Number</label><br>
                                    <input type="text"  name="phonenumber" value="<?php echo $row['phoneNumber']; ?>" >
                                </div>
                                <div class="form-group">
                                    <label for="username"><i class="fa fa-user"></i> Username</label><br>
                                    <input type="text"  name="username" value="<?php echo $row['username']; ?>" >
                                </div>
                            </div>
                            <br><br>
                            <input type="text" id="id" name="id" value="<?php echo $row['id']; ?>" hidden>
                            <input type="submit" name="acc_submit" class="update-btn" value="Update">
                        </form>
                        <form action="update.php" method="POST">
                            <h2 style="text-align: center;padding: 20px 0px;">Your Account Login Informations</h2>
                            <div class="form-group-login">
                                <label for="username"><i class="fa fa-user"></i> Username</label><br>
                                <input type="text" id="username" name="username" value="<?php echo $row['username']; ?>" >
                            </div>
                            <div class="form-group-login">
                                <label for="password"><i class="fa fa-lock"></i> New Password</label><br>
                                <input type="password" id="password" name="password" >
                            </div>
                            <div class="form-group-login">
                                <label for="repassword"><i class="fa fa-lock"></i> Re Enter New Password</label><br>
                                <input type="password" id="repassword" name="repassword"  >
                            </div>
                            <br><br>
                            <input type="text" id="id" name="id" value="<?php echo $row['id']; ?>" hidden>
                            <input type="submit" name="login_update" class="login_update-btn">
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </main>
    <footer>

    </footer>
</body>
</html>

<script>
    // Form validation for account details update
    document.querySelector('form[action="update.php"]').addEventListener('submit', function(event) {
        const name = document.querySelector('input[name="name"]').value.trim();
        const email = document.querySelector('input[name="email"]').value.trim();
        const phone = document.querySelector('input[name="phonenumber"]').value.trim();
        const username = document.querySelector('input[name="username"]').value.trim();

        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        const phoneRegex = /^[0-9]{10}$/;

        if (!name || !email || !phone || !username) {
            alert('Please fill in all fields.');
            event.preventDefault();
            return;
        }

        if (!emailRegex.test(email)) {
            alert('Please enter a valid email address.');
            event.preventDefault();
            return;
        }

        if (!phoneRegex.test(phone)) {
            alert('Please enter a valid 10-digit phone number.');
            event.preventDefault();
            return;
        }
    });

    // Form validation for account login information update
    document.querySelector('form[action="update.php"][method="POST"]:nth-of-type(2)').addEventListener('submit', function(event) {
        const password = document.querySelector('input[name="password"]').value.trim();
        const repassword = document.querySelector('input[name="repassword"]').value.trim();

        if (password && password.length < 6) {
            alert('Password must be at least 6 characters long.');
            event.preventDefault();
            return;
        }

        if (password && password !== repassword) {
            alert('Passwords do not match.');
            event.preventDefault();
            return;
        }
    });
</script>
