<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Identity Issuing Service</title>

    <!--Stylesheet (CSS) link-->
    <link rel="stylesheet" type="text/css" href="content/css/header_footer_style.css">
    <link rel="stylesheet" type="text/css" href="content/css/home_style.css">

    <!--Scripts (JS) link-->
    <script src="content/js/script.js"></script>

    <!--Font Awesome Link & Google Fonts-->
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
        <div class="hero">
            <div class="hero-content">
                <h1 class="hero-title">Identity Issuing Service</h1>
                <div class="hero-buttons">
                    <button class="hero-button" id="hero-button-1">NIC</button>
                    <button class="hero-button" id="hero-button-2">Driving License</button>
                    <button class="hero-button" id="hero-button-3">Passport</button>

                    <p id="info">
                        The National Identity Card (NIC) is a vital document that serves as a proof of identity for citizens. Apply for your NIC through our secure and efficient service.
                    </p>
                    <a class="identity-btn" id="identity" href="#">Apply For NIC</a>
                </div>
            </div>
        </div>

        <div class="icon-box">
            <div class="icon-box-content">
                <div class="icon-box-item">
                    <i class="fa fa-id-card icon"></i>
                    <h3>National Identity Card</h3>
                    <p>Secure and essential proof of identity for citizens.</p>
                </div>
                <div class="icon-box-item">
                    <i class="fa fa-car icon"></i>
                    <h3>Driving License</h3>
                    <p>Official document for driving and vehicle identification.</p>
                </div>
                <div class="icon-box-item">
                    <i class="fa fa-globe icon"></i>
                    <h3>Passport</h3>
                    <p>Internationally recognized document for travel.</p>
                </div>
            </div>
        </div>

        <div class="abouts">
            <div class="abouts-content">
                <h2>About Us</h2>
                <p>
                    Welcome to IIS, where we simplify the process of obtaining essential identity documents. Our services include National Identity Cards, Driving Licenses, and Passports. With a focus on security, efficiency, and customer satisfaction, we use cutting-edge technology to provide a seamless experience. Discover how we can assist you in obtaining your vital documents with ease.
                </p>
                <a href="abouts.html" class="learn-more">Learn More</a>
            </div>
        </div>

        <!-- Feedback Section -->
        <div class="feedback-section">
            <h2>User Feedback</h2>
            <div class="feedback-list">
                <?php
                    require 'db/db.php';

                    // Query to fetch up to 4 random feedback entries
                    $sql = "SELECT email, feedback, date FROM feedback ORDER BY RAND() LIMIT 4";
                    $result = $conn->query($sql);

                    // Check if there are feedbacks to display
                    if ($result->num_rows > 0) {
                        // Loop through the results and display them
                        while ($row = $result->fetch_assoc()) {
                            echo "<div class='feedback-item'>";
                            echo "<p><strong>Email:</strong> " . htmlspecialchars($row['email']) . "</p>";
                            echo "<p><strong>Feedback:</strong> " . htmlspecialchars($row['feedback']) . "</p>";
                            echo "<p><small><strong>Date:</strong> " . htmlspecialchars($row['date']) . "</small></p>";
                            echo "</div>";
                        }
                    } else {
                        echo "<p class='no-feedback'>No feedback available at the moment.</p>";
                    }

                    // Close the database connection
                    $conn->close();
                ?>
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
