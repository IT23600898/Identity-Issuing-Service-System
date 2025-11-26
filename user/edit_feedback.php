<?php
require 'header_session.php';
?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Dashboard - Awardee</title>

	<link rel="stylesheet" type="text/css" href="css/feedback_style.css">
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<link href="https://fonts.googleapis.com/css2?family=Nunito:ital,wght@0,200..1000;1,200..1000&display=swap" rel="stylesheet">
</head>
<body>
	<header class="header">
		<div class="brand">
			<img src="../content/images/logo_black.png" alt="logo" class="brand-logo">
		</div>
		<nav class="navbar" id="navMenu">
			
			<div class="nav-content">
				<a href="#" class="nav-item">Home</a>
				<a href="../about.html" class="nav-item">About</a>
				<a href="#" class="nav-item">Services</a>
				<a href="#" class="nav-item">Contacts</a>
				<a href="logout.php" class="nav-item nav-button">Sign-out &nbsp<i class="fa fa-sign-out"></i></a>
			</div>
		</nav>
	</header>
    <main>
        <div class="container">
            <div class="side-nav">
                <h2>Nominee Dashboard</h2>
                <ul class="side-nav-bar">
                    <a href="index.php" class="side-nav-link"><li class="side-nav-item sub-active">Dashboard</li></a>
                    <a href="apply.php" class="side-nav-link"><li class="side-nav-item">Identity Apply</li></a>
                    <a href="#" class="side-nav-link"><li class="side-nav-item">Payment Details</li></a>
                    <a href="profile.php" class="side-nav-link"><li class="side-nav-item">My Account</li></a>                    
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
                    <div class="feedback-details">
                       <div class="edit-feedback">
                                <form action="feedback.inc.php" method="POST">
                                    <div class="form-group">
                                        <label for="id"><i class="fa fa-user"></i> User ID</label><br>
                                        <input type="text" name="id" class="form-item" value="<?php echo $result['userID'] ?>" readonly>
                                    </div>
                                    <div class="form-group">
                                        <label for="email"><i class="fa fa-envelope"></i> Email</label><br>
                                        <input type="email" name="email" class="form-item" value="<?php echo $result['email'] ?>" readonly>
                                    </div>
                                    <div class="form-group">
                                        <label for="email"><i class="fa fa-bars"></i> Message</label><br>
                                        <textarea name="feedback" class="form-item-fb" required><?php echo htmlspecialchars($result['feedback']); ?> </textarea>
                                    </div>
                                    <input type="submit" name="update" value="Update" class="form-submit-btn">
                                </form>
                            </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
    <footer>

    </footer>
</body>
</html>

