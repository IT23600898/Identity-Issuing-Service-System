<?php
require 'header_session.php';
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
                        <img src="images/avatar.png" alt="User Avatar">
                        <h3><?php echo htmlspecialchars($row['username']); ?></h3>
                    </div>
                    <div class="icons">
                        <i class="fa fa-bell"></i>
                        <i class="fa fa-cogs"></i>
                    </div>
                </div>
                <div class="middle">
                    <div class="box">
                        <marquee>
                            <h2>Welcome <?php echo htmlspecialchars($row['name']); ?> &nbsp Welcome <?php echo htmlspecialchars($row['name']); ?> &nbsp Welcome <?php echo htmlspecialchars($row['name']); ?></h2>
                        </marquee>
                    </div>
                </div>
                <div class="bottom">
                    <div class="Identities">
                        <?php if ($datarow > 0): ?>
                            <table class="Identity_table" border="1" width="100%">
                                <tr>
                                    <th>No.</th>
                                    <th>Identity</th>
                                    <th>Type</th>
                                    <th>Date</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                                <?php while ($applied = mysqli_fetch_assoc($identity)): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($applied['id']); ?></td>
                                        <td><?php echo htmlspecialchars($applied['full_name']); ?></td>
                                        <td><?php echo htmlspecialchars($applied['type']); ?></td>
                                        <td><?php echo htmlspecialchars($applied['date']); ?></td>
                                        <td><?php echo htmlspecialchars($applied['approve']); ?></td>
                                        <td>
                                            <a href="process_identity.php?id=<?php echo urlencode($applied['id']); ?>" id="edit"><i class="fa fa-edit"></i></a>
                                            <a href="process_identity.php?delete=true&id=<?php echo urlencode($applied['id']); ?>" id="delete"><i class="fa fa-trash"></i></a>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            </table>
                        <?php endif; ?>
                    </div>
                    <div class="account_details">
                        <form action="submit_application.php" method="POST">
                            <h2 style="text-align: center; padding: 20px 0;">New Identity Application Form</h2>
                            <div class="row_details">
                                <div class="form-group">
                                    <label for="full_name"><i class="fa fa-user"></i> Full Name</label><br>
                                    <input type="text" id="full_name" name="full_name">
                                </div>
                                <div class="form-group">
                                    <label for="dob"><i class="fa fa-calendar"></i> Date of Birth</label><br>
                                    <input type="date" id="dob" name="dob">
                                </div>
                            </div>
                            <div class="row_details">
                                <div class="form-group">
                                    <label for="address"><i class="fa fa-home"></i> Address</label><br>
                                    <input type="text" id="address" name="address">
                                </div>
                                <div class="form-group">
                                    <label for="phone_number"><i class="fa fa-phone"></i> Phone Number</label><br>
                                    <input type="text" id="phone_number" name="phone_number">
                                </div>
                            </div>
                            <div class="row_details">
                                <div class="form-group">
                                    <label for="identity_type"><i class="fa fa-id-card"></i> Choose Identity Type</label><br>
                                    <select id="identity_type" class="identity_type_select" name="identity_type">
                                        <option value="" selected disabled>Select Identity</option>
                                        <option value="NIC">National Identity Card</option>
                                        <option value="LICENSE">Driver's License</option>
                                        <option value="Passport">Passport</option>
                                    </select>
                                </div>
                            </div>
                            <br><br>
                            <input type="submit" name="apply_submit" class="apply-btn" value="Apply">
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </main>
    <footer>
        <!-- Footer content -->
    </footer>
</body>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const form = document.querySelector('form[action="submit_application.php"]');
        const fullName = document.getElementById('full_name');
        const dob = document.getElementById('dob');
        const address = document.getElementById('address');
        const phoneNumber = document.getElementById('phone_number');
        const identityType = document.getElementById('identity_type');

        form.addEventListener('submit', function (e) {
            let isValid = true;
            let errorMessage = '';

            // Validate Full Name
            if (fullName.value.trim() === '') {
                isValid = false;
                errorMessage += 'Full Name is required.\n';
            }

            // Validate Date of Birth
            if (dob.value === '') {
                isValid = false;
                errorMessage += 'Date of Birth is required.\n';
            } else {
                const dobDate = new Date(dob.value);
                const today = new Date();
                if (dobDate >= today) {
                    isValid = false;
                    errorMessage += 'Date of Birth must be in the past.\n';
                }
            }

            // Validate Address
            if (address.value.trim() === '') {
                isValid = false;
                errorMessage += 'Address is required.\n';
            }

            // Validate Phone Number
            const phonePattern = /^[0-9]{10}$/; // Assuming a 10-digit phone number format
            if (phoneNumber.value.trim() === '') {
                isValid = false;
                errorMessage += 'Phone Number is required.\n';
            } else if (!phonePattern.test(phoneNumber.value.trim())) {
                isValid = false;
                errorMessage += 'Phone Number must be 10 digits.\n';
            }

            // Validate Identity Type
            if (identityType.value === '') {
                isValid = false;
                errorMessage += 'You must select an Identity Type.\n';
            }

            // If the form is not valid, prevent submission and show errors
            if (!isValid) {
                e.preventDefault();
                alert(errorMessage);
            }
        });
    });
</script>

</html>
