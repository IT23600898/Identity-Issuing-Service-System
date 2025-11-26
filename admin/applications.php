<?php
// Display applications for approval
require '../db/db.php'; // Include your database connection file

// Fetch applications from the database
$sql = mysqli_query($conn, "SELECT * FROM applications;");
$rowcount = mysqli_num_rows($sql);

?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Admin Dashboard - Identity Issuing Service</title>

	<link rel="stylesheet" type="text/css" href="css/contact_styles.css">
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
                    <span class="box-title">Pending Applications: </span>
                    <span class="box-count"><?php echo $rowcount; ?></span>
                </div>
            </div>
            <div class="bottom">
                <div class="applications-table">
                    <table class="contact_table">
                        <tr>
                            <th>Id</th>
                            <th>Name</th>
                            <th>Type</th>
                            <th>Date Applied</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                        <?php
                        if ($rowcount > 0) {
                            while($row = mysqli_fetch_assoc($sql)) {
                                echo "<tr>
                                        <td id='id'>".$row["id"]."</td>
                                        <td>".$row["full_name"]."</td>
                                        <td>".$row["type"]."</td>
                                        <td>".$row["date"]."</td>
                                        <td id='status'>";
                                        
                                        if($row['approve'] == 'Pending'){
                                            echo 'Pending';
                                        } elseif ($row['approve'] == 'Approved') {
                                            echo 'Approved';
                                        } else {
                                            echo 'Rejected';
                                        } 

                                    echo"</td>
                                        <td><div class='action_btn'>
                                                <a href='applications.php?id=".$row["id"]."&approve=true'><i class='fa fa-check'></i></a>
                                                <a href='applications.php?id=".$row["id"]."&reject=true'><i class='fa fa-times'></i></a>
                                                <a href='applications.php?id=".$row["id"]."&delete=true' id='delete'><i class='fa fa-trash'></i></a>
                                            </div>
                                        </td>
                                    </tr>";
                            }
                        } else {
                            echo "<tr><td colspan='6' class='notify'>No applications found.</td></tr>";
                        }
                        ?>
                    </table>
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
// Approve, reject, or delete applications
if (isset($_GET['id'])) {
    $application_id = intval($_GET['id']);

    if (isset($_GET['approve']) && $_GET['approve'] == 'true') {
        // Approve the application
        $approve_query = "UPDATE applications SET approve = 'Approved' WHERE id = '$application_id'";
        if (mysqli_query($conn, $approve_query)) {
            echo "<script>alert('Application approved successfully');</script>";
            header("Location: applications.php");
        } else {
            echo "Error: " . mysqli_error($conn);
        }
    }

    if (isset($_GET['reject']) && $_GET['reject'] == 'true') {
        // Reject the application
        $reject_query = "UPDATE applications SET approve = 'Rejected' WHERE id = '$application_id'";
        if (mysqli_query($conn, $reject_query)) {
            echo "<script>alert('Application rejected successfully');</script>";
            header("Location: applications.php");
        } else {
            echo "Error: " . mysqli_error($conn);
        }
    }

    if (isset($_GET['delete']) && $_GET['delete'] == 'true') {
        // Delete the application
        $delete_query = "DELETE FROM applications WHERE id = '$application_id'";
        if (mysqli_query($conn, $delete_query)) {
            echo "<script>alert('Application deleted successfully');</script>";
            header("Location: applications.php");
        } else {
            echo "Error: " . mysqli_error($conn);
        }
    }
}
?>
