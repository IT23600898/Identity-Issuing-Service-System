<?php
require '../db/db.php';

?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Admin Dashboard -  Identity Issuing Service</title>

	<link rel="stylesheet" type="text/css" href="css/dashboard_style.css">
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
                <a href="index.php" class="side-nav-link"><li class="side-nav-item sub-active">Dashboard</li></a>
                <a href="contact.php" class="side-nav-link"><li class="side-nav-item">Manage Contacts</li></a>
                <a href="applications.php" class="side-nav-link"><li class="side-nav-item">Manage Applications</li></a>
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
                        <span class="box-title">Ongoing Request : </span>
                        <span class="box-count">05</span>
                    </div>
                    <div class="box">
                        <span class="box-title">Completed Request : </span>
                        <span class="box-count">04</span>
                    </div>
                    <div class="box">
                        <span class="box-title">Total Fee : </span>
                        <span class="box-count">LKR 55,000.00</span>
                    </div>
                </div>
                <div class="bottom">
                    <div class="table1">
                        <table border="1" style="border-collapse: collapse;">
                            <caption>Order  Information</caption>
                            <tr>
                                <th>No.</th>
                                <th>Customer Name</th>
                                <th>Date</th>
                                <th>Status</th>
                            </tr>
                            <tr>
                                <td>01</td>
                                <td>David Peris</td>
                                <td>01/01/2024</td>
                                <td>Ongoing</td>
                            </tr>
                            <tr>
                                <td>01</td>
                                <td>Jason Sathon</td>
                                <td>01/01/2024</td>
                                <td>Ongoing</td>
                            </tr>
                            <tr>
                                <td>01</td>
                                <td>John Smith</td>
                                <td>01/01/2024</td>
                                <td>Completed</td>
                            </tr>
                            <tr>
                                <td>01</td>
                                <td>Sherlock Holmes</td>
                                <td>01/01/2024</td>
                                <td>Completed</td>
                            </tr>
                        </table>
                        <button class="table-btn camp-inf">View More</button>
                    </div>
                    
                    <div class="table2">
                        <table border="1" style="border-collapse: collapse;">
                            <caption>Payment  Information</caption>
                            <tr>
                                <th>No.</th>
                                <th>Payment Amount</th>
                                <th>Date</th>
                                <th>Status</th>
                            </tr>
                            <tr>
                                <td>01</td>
                                <td>LKR 4000.00</td>
                                <td>01/01/2024</td>
                                <td>Approved</td>
                            </tr>
                            <tr>
                                <td>01</td>
                                <td>LKR 3000.00</td>
                                <td>01/01/2024</td>
                                <td>Approved</td>
                            </tr>
                            <tr>
                                <td>01</td>
                                <td>LKR 1000.00</td>
                                <td>01/01/2024</td>
                                <td>Approved</td>
                            </tr>
                            <tr>
                                <td>01</td>
                                <td>LKR 3000.00</td>
                                <td>01/01/2024</td>
                                <td>Approved</td>
                            </tr>
                        </table>
                        <button class="table-btn pay-inf">View More</button>
                    </div>
                </div>
            </div>
        </div>
    </main>
    <footer>

    </footer>
</body>
</html>