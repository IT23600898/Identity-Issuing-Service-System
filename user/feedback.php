<?php
require 'header_session.php';
?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>User Dashboard - Identity Issuing Service</title>

	<link rel="stylesheet" type="text/css" href="css/feedback_style.css">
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
                    <a href="index.php" class="side-nav-link"><li class="side-nav-item ">Dashboard</li></a>
                    <a href="apply.php" class="side-nav-link"><li class="side-nav-item">Identity Apply</li></a>
                    <a href="#" class="side-nav-link"><li class="side-nav-item sub-active">Feedbacks</li></a>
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
                        <?php if ($row['feedback'] == 0) { ?>
                            <div class="new-feedback">
                                <form action="feedback.inc.php" method="POST">
                                    <div class="form-group">
                                        <label for="id"><i class="fa fa-user"></i> User ID</label><br>
                                        <input type="text" name="id" class="form-item" value="<?php echo $row['id'] ?>" readonly>
                                    </div>
                                    <div class="form-group">
                                        <label for="email"><i class="fa fa-envelope"></i> Email</label><br>
                                        <input type="email" name="email" class="form-item" value="<?php echo $row['email'] ?>" readonly>
                                    </div>
                                    <div class="form-group">
                                        <label for="email"><i class="fa fa-bars"></i> Message</label><br>
                                        <textarea name="feedback" class="form-item-fb" placeholder="Enter your feedback here...." ></textarea>
                                    </div>
                                    <input type="submit" name="submit" class="form-submit-btn">
                                </form>
                            </div>
                        <?php } else{ ?>
                            <div class="old-feedback">
                                <table class="feedback_table" border="1" width="100%">
                                    <tr>
                                        <th>No.</th>
                                        <th>Feedback</th>
                                        <th>Date</th>
                                        <th>Action</th>
                                    </tr>
                                    <tr>
                                        <td>1</td>
                                        <td id="content"><?php echo $result['feedback']; ?></td>
                                        <td><?php echo $result['date']; ?></td>
                                        <td id="action_btn">
                                            <a href="edit_feedback.php" id="edit"><i class="fa fa-edit"></i></a>
                                            <a href="delete_feedback.php?delete=true&feedbackid=<?php echo $result['id']; ?>" id="delete"><i class="fa fa-trash"></i></a>
                                        </td>
                                    </tr>
                                </table>
                            </div>
                        <?php }?>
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
    // Validation for the feedback form
    document.querySelector('form[action="feedback.inc.php"]').addEventListener('submit', function(event) {
        const feedback = document.querySelector('textarea[name="feedback"]').value.trim();

        // Check if feedback is empty
        if (!feedback) {
            alert('Please enter your feedback before submitting.');
            event.preventDefault();
            return;
        }

        // Optional: Check if feedback exceeds 500 characters
        if (feedback.length > 500) {
            alert('Your feedback must not exceed 500 characters.');
            event.preventDefault();
            return;
        }
    });
</script>
