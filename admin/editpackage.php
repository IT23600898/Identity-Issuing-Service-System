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
                    <a href="index.php" class="side-nav-link"><li class="side-nav-item ">Dashboard</li></a>
                    <a href="contact.php" class="side-nav-link"><li class="side-nav-item">Manage Contacts</li></a>
                    <a href="inquiry.php" class="side-nav-link"><li class="side-nav-item">Manage Inquires</li></a>
                    <a href="packages.php" class="side-nav-link"><li class="side-nav-item sub-active">Manage Services</li></a>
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
                    <div class="package-details">
                        <div class="add-package">
                            <h2 style="text-align: center;">Edit Service Details</h2>
                            <form action="package.inc.php" method="post" enctype="multipart/form-data">
                                <div class="form-group">
                                    <label for="title">Title</label><br>
                                    <input type="text" name="title" class="form-item" value="<?php echo $row['name']; ?>" >
                                </div>
                                <div class="form-group">
                                    <img src="../content/uploads/<?php echo $row['image']; ?>" style="width: 300px;height: 300px;"><br>
                                    <input type="file" name="image" class="form-item" accept="image/*" >
                                </div>
                                <div class="form-group">
                                    <label for="description">Description</label><br>
                                    <textarea name="description" class="form-item" required><?php echo $row['description']; ?></textarea >
                                </div>
                                <div class="form-group">
                                    <label for="feature">Feature</label><br>
                                    <input type="text" name="feature" value="<?php echo $row['feature']; ?>" class="form-item" >
                                </div>
                                <div class="form-group">
                                    <label for="price">Price (LKR)</label><br>
                                    <input type="text" name="price" value="<?php echo $row['price']; ?>" class="form-item" >
                                </div>
                                <div class="form-group">
                                    <label for="feature">Status</label><br>
                                    <select name="status" class="form-item" >
                                        <option value="draft" <?php if(isset($row['status']) && $row['status'] === '0') echo 'selected'; ?>>Draft</option>
                                        <option value="publish" <?php if(isset($row['status']) && $row['status'] === '1') echo 'selected'; ?>>Publish</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <input type="text" name="id" value="<?php echo $row['id']; ?>" hidden>
                                    <input type="submit" name="edit" value="Edit" id="edit-btn">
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

<script> 
document.addEventListener('DOMContentLoaded', function () {
    const form = document.querySelector('.add-package form');
    const titleField = form.querySelector('input[name="title"]');
    const imageField = form.querySelector('input[name="image"]');
    const descriptionField = form.querySelector('textarea[name="description"]');
    const featureField = form.querySelector('input[name="feature"]');
    const priceField = form.querySelector('input[name="price"]');
    const statusField = form.querySelector('select[name="status"]');

    form.addEventListener('submit', function (event) {
        // Validate Title
        if (titleField.value.trim() === '') {
            alert('Please enter a title.');
            titleField.focus();
            event.preventDefault();
            return false;
        }

        // Image Field (Optional, only if you want to enforce the file type check)
        if (imageField.value) {
            const allowedExtensions = /(\.jpg|\.jpeg|\.png|\.gif)$/i;
            if (!allowedExtensions.exec(imageField.value)) {
                alert('Please upload a file in .jpeg/.jpg/.png/.gif format.');
                imageField.focus();
                event.preventDefault();
                return false;
            }
        }

        // Validate Description
        if (descriptionField.value.trim() === '') {
            alert('Please enter a description.');
            descriptionField.focus();
            event.preventDefault();
            return false;
        }

        // Validate Feature
        if (featureField.value.trim() === '') {
            alert('Please enter a feature.');
            featureField.focus();
            event.preventDefault();
            return false;
        }

        // Validate Price
        const pricePattern = /^[0-9]+(\.[0-9]{1,2})?$/;
        if (!pricePattern.test(priceField.value)) {
            alert('Please enter a valid price. Only numbers and up to two decimal places are allowed.');
            priceField.focus();
            event.preventDefault();
            return false;
        }

        // Validate Status
        if (statusField.value.trim() === '') {
            alert('Please select a status.');
            statusField.focus();
            event.preventDefault();
            return false;
        }

        // If all validations pass, the form will be submitted
    });
});
</script>