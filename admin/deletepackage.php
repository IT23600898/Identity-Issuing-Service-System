<?php
if (isset($_GET['id'])) {

    require '../db/db.php';

$id = $_GET['id'];
$sql = mysqli_query($conn,"SELECT * FROM packages WHERE id = '$id';");
$row = mysqli_fetch_assoc($sql);

?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Admin Dashboard -  Identity Issuing Service</title>

	<link rel="stylesheet" type="text/css" href="css/package_style.css">
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<link href="https://fonts.googleapis.com/css2?family=Nunito:ital,wght@0,200..1000;1,200..1000&display=swap" rel="stylesheet">
</head>
<body>

    <main>
        <div class="container">
            <div class="side-nav">
                <h2>Admin Dashboard</h2>
                <ul class="side-nav-bar">
                    <a href="index.php" class="side-nav-link"><li class="side-nav-item">Dashboard</li></a>
                    <a href="contact.php" class="side-nav-link"><li class="side-nav-item">Manage Contacts</li></a>
                    <a href="applications.php" class="side-nav-link"><li class="side-nav-item">Manage Applications</li></a>
                    <a href="packages.php" class="side-nav-link"><li class="side-nav-item sub-active">Manage Packages</li></a>
                    <a href="logout.php" class="side-nav-link"><li class="side-nav-item side-nav-logout">Logout &nbsp<i class="fa fa-sign-out"></i></li></a>
                </ul>
            </div>
            <div class="content">
                <div class="top">
                    <div class="account">
                        <img src="images/avatar.png" alt="user avatar">
                        <h3>Admin</h3>
                    </div>
                    <div class="icons">
                        <i class="fa fa-bell"></i>
                        <i class="fa fa-cogs"></i>
                    </div>
                </div>
                <div class="middle">
                    <div class="box">
                        <span class="box-title">Ongoing Requests : </span>
                        <span class="box-count">05</span>
                    </div>
                    <div class="box">
                        <span class="box-title">Completed Requests : </span>
                        <span class="box-count">04</span>
                    </div>
                    <div class="box">
                        <span class="box-title">Total Fee : </span>
                        <span class="box-count">LKR 55,000.00</span>
                    </div>
                </div>
                <div class="bottom">
                    <div class="alert-box">
                        <div class="container">
                            <form action="package.inc.php" method="POST">
                                <div class="form-group">
                                    <label for="title"><i class="fa fa-bars"></i> Title</label><br>
                                    <input type="text" id="title" name="title" class="form-item" value="<?php echo $row['name']; ?>" readonly>
                                </div>
                                <div class="form-group">
                                    <label for="feature"><i class="fa fa-cogs"></i> Feature</label><br>
                                    <input type="text" id="feature" name="feature" class="form-item" value="<?php echo $row['feature']; ?>" readonly>
                                </div>
                                <div class="form-group">
                                    <label for="price"><i class="fa fa-money"></i> Price</label><br>
                                    <input type="text" id="price" name="price" class="form-item" value="<?php echo $row['price']; ?>" readonly>
                                </div>
                                <input type="text" id="id" name="id" value="<?php echo $row['id']; ?>" hidden>
                                <h2 style="text-align: center;">Are you sure?</h2>
                                <div class="form-btn">
                                    <input type="submit" name="no" value="No" class="no_btn">
                                    <input type="submit" name="yes" value="Yes" class="yes_btn">
                                </div>
                                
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

<?php 


}
?>