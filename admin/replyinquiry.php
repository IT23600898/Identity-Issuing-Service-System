<?php
require '../db/db.php';

if (empty($_GET['id'])) {
	header('location:contact.php');
}
if (isset($_GET['id'])) {
	$id = $_GET['id'];

    $sql = mysqli_query($conn,"SELECT * FROM inquiry WHERE id='$id';");
    $row = mysqli_fetch_assoc($sql);
}
?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Admin Dashboard -  Identity Issuing Service</title>

	<link rel="stylesheet" type="text/css" href="css/contact_styles.css">
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<link href="https://fonts.googleapis.com/css2?family=Nunito:ital,wght@0,200..1000;1,200..1000&display=swap" rel="stylesheet">
</head>
<body>
<header class="header">
		<div class="brand">
			<img src="images/logo_black.png" alt="logo" class="brand-logo">
		</div>
		<nav class="navbar" id="navMenu">
			
			<div class="nav-content">
				<a href="../index.html" class="nav-item">Home</a>
				<a href="../about.html" class="nav-item">About</a>
				<a href="../services.php" class="nav-item">Services</a>
				<a href="../contacts.php" class="nav-item">Contacts</a>
				<a href="logout.php" class="nav-item nav-button">Sign-out &nbsp<i class="fa fa-sign-out"></i></a>
			</div>
		</nav>
	</header>
    <main>
        <div class="container">
            <div class="side-nav">
            <h2>Admin Dashboard</h2>
            <ul class="side-nav-bar">
                <a href="index.php" class="side-nav-link"><li class="side-nav-item">Dashboard</li></a>
                <a href="contact.php" class="side-nav-link"><li class="side-nav-item">Manage Contacts</li></a>
                <a href="applications.php" class="side-nav-link"><li class="side-nav-item sub-active">Manage Applications</li></a>
                <a href="packages.php" class="side-nav-link"><li class="side-nav-item">Manage Packages</li></a>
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
                        <span class="box-title">Ongoing Orders : </span>
                        <span class="box-count">05</span>
                    </div>
                    <div class="box">
                        <span class="box-title">Completed Orders : </span>
                        <span class="box-count">04</span>
                    </div>
                    <div class="box">
                        <span class="box-title">Total Fee : </span>
                        <span class="box-count">LKR 55,000.00</span>
                    </div>
                </div>
                <div class="bottom">
                    <div class="contact-forms">
                        <div class="form-view">
                            <form action="inquiry.inc.php" method="POST">
                            <input type="text" id="id" name="id" value="<?php echo htmlspecialchars($row['id'] ?? ''); ?>" hidden>
                            <div class="form-group">
                                <label for="name">Name</label><br>
                                <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($row['name'] ?? ''); ?>" readonly>
                            </div>
                            <div class="form-group">
                                <label for="email">Email</label><br>
                                <input type="text" id="email" name="email" value="<?php echo htmlspecialchars($row['email'] ?? ''); ?>" readonly>
                            </div>
                            <div class="form-group">
                                <label for="phonenumber">Phone Number</label><br>
                                <input type="text" id="phonenumber" name="phonenumber" value="<?php echo htmlspecialchars($row['phoneNumber'] ?? ''); ?>" readonly>
                            </div>
                            <div class="form-group">
                                <label for="subject">Subject</label><br>
                                <input type="text" id="subject" name="subject" value="<?php echo htmlspecialchars($row['subject'] ?? ''); ?>" readonly>
                            </div>
                            <div class="form-group">
                                <label for="message">Message</label><br>
                                <input type="text" id="message" name="message" value="<?php echo htmlspecialchars($row['message'] ?? ''); ?>" readonly>
                            </div>
                            <div class="form-group">
                                <label for="date">Date</label><br>
                                <input type="text" id="date" name="date" value="<?php echo htmlspecialchars($row['date'] ?? ''); ?>" readonly>
                            </div>
                            <?php
                            if($row['status'] == 0){ ?>
                            <h2 id="reply_title">Type Your Reply Here!!!</h2>
                                <div class="form-group">
                                    <label for="reply">Reply Message</label><br>
                                    <input type="text" id="reply" name="reply_msg" value="<?php echo htmlspecialchars($row['reply'] ?? ''); ?>" required>
                                </div>
                            <?php   } else{
                                echo 'You already replied to this message';
                            } ?>
                            <div class="form-btn">
                                <a href="inquiry.php" id="back-btn">Back</a>
                                <button type="submit" id="reply-btn" name="reply">Reply </button>
                                <a href="inquiry.inc.php?id=<?php echo"$id"; ?>&delete=true" id="delete-btn">Delete</a>                            
                            </div>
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


<script>
    document.addEventListener('DOMContentLoaded', function () {
    const form = document.querySelector('.form-view form');
    const replyField = form.querySelector('input[name="reply_msg"]');
    const status = <?php echo json_encode($row['status'] ?? 1); ?>; // Assuming status is either 0 or 1

    form.addEventListener('submit', function (event) {
        // Validate Reply Message only if status is 0 (i.e., when a reply is required)
        if (status === 0 && replyField.value.trim() === '') {
            alert('Please enter a reply message.');
            replyField.focus();
            event.preventDefault();
            return false;
        }

        // If all validations pass, the form will be submitted
    });
});

<script>
