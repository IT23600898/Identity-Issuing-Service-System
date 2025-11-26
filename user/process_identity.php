<?php
require 'header_session.php'; // Ensures user is logged in
require '../db/db.php'; // Database connection
// Check if the `id` parameter is passed
if (isset($_GET['id'])) {
    $application_id = intval($_GET['id']); // Sanitize the application ID

    // Check if this is a delete request
    if (isset($_GET['delete']) && $_GET['delete'] == 'true') {
        // Delete query
        $delete_query = "DELETE FROM applications WHERE id = '$application_id'";
        
        if (mysqli_query($conn, $delete_query)) {
            echo "Application deleted successfully!";
            header("Location: apply.php"); // Redirect back to apply page after deletion
            exit();
        } else {
            echo "Error deleting application: " . mysqli_error($conn);
        }
    }

    // If the form is submitted to update details
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        // Sanitize input fields
        $full_name = mysqli_real_escape_string($conn, $_POST['full_name']);
        $dob = mysqli_real_escape_string($conn, $_POST['dob']);
        $address = mysqli_real_escape_string($conn, $_POST['address']);
        $phone_number = mysqli_real_escape_string($conn, $_POST['phone_number']);

        // Update the application's personal details (not the approval status)
        $update_query = "UPDATE applications SET 
                            full_name = '$full_name', 
                            dob = '$dob', 
                            address = '$address', 
                            phone_number = '$phone_number' 
                         WHERE id = '$application_id'";

        if (mysqli_query($conn, $update_query)) {
            echo "Application details updated successfully!";
            header("Location: apply.php"); // Redirect back after updating
            exit();
        } else {
            echo "Error updating application: " . mysqli_error($conn);
        }
    }

    // Fetch the application details to pre-populate the form
    $application_query = "SELECT * FROM applications WHERE id = '$application_id'";
    $application_result = mysqli_query($conn, $application_query);
    $application_data = mysqli_fetch_assoc($application_result);

    if (!$application_data) {
        echo "Application not found!";
        exit();
    }
} else {
    echo "Invalid request!";
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>User Dashboard - Identity Issuing Service</title>

	<link rel="stylesheet" type="text/css" href="css/apply_style.css">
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
                    <a href="apply.php" class="side-nav-link"><li class="side-nav-item sub-active">Identity Apply</li></a>
                    <a href="feedback.php" class="side-nav-link"><li class="side-nav-item">Feedbacks</li></a>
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
                            <h2> Welcome <?php echo $row['name']; ?> &nbsp Welcome <?php echo $row['name']; ?> &nbsp Welcome <?php echo $row['name']; ?></h2>
                        </marquee>
                    </div>
                </div>

                <div class="bottom">
                    <div class="Identities">
                        <h2>Update Your Application</h2>

                        <form action="process_identity.php?id=<?php echo $application_id; ?>" method="POST">
                            <div class="row_details">
                                <div class="form-group">
                                    <label for="full_name"><i class="fa fa-user"></i> Full Name</label>
                                    <input type="text" id="full_name" name="full_name" value="<?php echo $application_data['full_name']; ?>">
                                </div>
                                <div class="form-group">
                                    <label for="dob"><i class="fa fa-calendar"></i> Date of Birth</label>
                                    <input type="date" id="dob" name="dob" value="<?php echo $application_data['dob']; ?>">
                                </div>
                            </div>

                            <div class="row_details">
                                <div class="form-group">
                                    <label for="address"><i class="fa fa-home"></i> Address</label>
                                    <input type="text" id="address" name="address" value="<?php echo $application_data['address']; ?>">
                                </div>
                                <div class="form-group">
                                    <label for="phone_number"><i class="fa fa-phone"></i> Phone Number</label>
                                    <input type="text" id="phone_number" name="phone_number" value="<?php echo $application_data['phone_number']; ?>">
                                </div>
                            </div>

                            <input type="submit" value="Update Details" class="apply-btn">
                            <a href="apply.php" class="apply-btn">Back to Dashboard</a>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <footer></footer>
</body>
</html>
