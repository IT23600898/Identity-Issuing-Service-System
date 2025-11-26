<?php
require 'db/db.php';

if (isset($_GET['id'])) {
    $id = intval($_GET['id']); // Use intval for security to prevent SQL injection.
} else {
    // Handle the case when no ID is provided.
    echo "Invalid ID.";
    exit;
}

$sql = mysqli_query($conn, "SELECT * FROM packages WHERE status = 1 AND id = '$id';");
$row = mysqli_fetch_assoc($sql);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Identity Issuing Service</title>

    <!-- Stylesheet (CSS) links -->
    <link rel="stylesheet" type="text/css" href="content/css/header_footer_style.css">
    <link rel="stylesheet" type="text/css" href="content/css/services.css">

    <!-- Scripts (JS) link -->
    <script src="content/js/script.js"></script>

    <!-- Font Awesome & Google Fonts -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:ital,wght@0,200..1000;1,200..1000&display=swap" rel="stylesheet">
</head>
<body>
    <header>
        <nav>
            <div class="logo">
                <a href="index.html"><img src="content/images/logo (4).png" class="logo-img" alt="IIS Logo"></a>
            </div>
            <div class="nav-link">
                <ul class="nav-bar left">
                    <li class="nav-bar-item"><a href="index.php">Home</a></li>
                    <li class="nav-bar-item"><a href="abouts.php">About</a></li>
                    <li class="nav-bar-item"><a href="services.php">Services</a></li>
                    <li class="nav-bar-item"><a href="contacts.php">Contacts</a></li>
                </ul>

                <ul class="nav-bar right">
                    <li class="nav-bar-item nav-button"><i class="fa fa-sign-in"></i> <a href="signin.php">Login</a></li>
                    <li class="nav-bar-item nav-button"><i class="fa fa-user-plus"></i> <a href="signup.php">Register</a></li>
                </ul>
            </div>
        </nav>
    </header>

    <main>
        <section class="sub_hero">
            <div class="sub_hero_container">
                <h1 style="font-size: 48px"><?php echo htmlspecialchars($row['name']); ?></h1>
            </div>
        </section>

        <div class="packages">
            <div class="single-package-details">
                <img src="content/uploads/<?php echo htmlspecialchars($row['image']); ?>" class="single-package-img" alt="<?php echo htmlspecialchars($row['name']); ?>">
                <h4 class="desc-title">Description</h4>
                <p class="single-package-desc"><?php echo htmlspecialchars($row['description']); ?></p>
                <h4 class="feature-title">Feature</h4>
                <p class="single-package-feature"><?php echo htmlspecialchars($row['feature']); ?></p>
                <p class="single-package-price">LKR <?php echo htmlspecialchars($row['price']); ?>.00</p>
            </div>
        </div>
    </main>

    <footer>
        <div class="footer-content">
            <div class="footer-left">
                <p>&copy; 2024 Identity Issuing Service. All rights reserved.</p>
            </div>
            <div class="footer-center">
                <p><a href="contact.html">Contact Us</a> | <a href="privacy.html">Privacy Policy</a> | <a href="terms.html">Terms of Service</a></p>
            </div>
            <div class="footer-right">
                <a href="https://facebook.com" class="social-icon" target="_blank"><i class="fa fa-facebook"></i></a>
                <a href="https://twitter.com" class="social-icon" target="_blank"><i class="fa fa-twitter"></i></a>
                <a href="https://linkedin.com" class="social-icon" target="_blank"><i class="fa fa-linkedin"></i></a>
                <a href="https://instagram.com" class="social-icon" target="_blank"><i class="fa fa-instagram"></i></a>
            </div>
        </div>
    </footer>
</body>
</html>
