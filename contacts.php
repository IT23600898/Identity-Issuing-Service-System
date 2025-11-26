<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - Identity Issuing Service</title>

    <!-- Stylesheet (CSS) links -->
    <link rel="stylesheet" type="text/css" href="content/css/header_footer_style.css">
    <link rel="stylesheet" type="text/css" href="content/css/contacts_style.css">

    <!-- Font Awesome & Fonts -->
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
        <section class="info">
            <div class="container">
                <div class="form">
                    <h2>Send a Message Now!</h2>
                    <form id="contactForm" action="include/contacts.inc.php" method="POST" onsubmit="return validateForm()">
                        <div class="form-group">
                            <label for="full_name"><i class="fa fa-user"></i> Full Name</label><br>
                            <input type="text" id="full_name" name="full_name" placeholder="John Doe" class="form-item">
                            <span class="error" id="nameError"></span>
                        </div>
                        <div class="form-group">
                            <label for="email"><i class="fa fa-envelope"></i> E-mail</label><br>
                            <input type="text" id="email" name="email" placeholder="john@example.com" class="form-item">
                            <span class="error" id="emailError"></span>
                        </div>
                        <div class="form-group">
                            <label for="subject"><i class="fa fa-folder"></i> Subject</label><br>
                            <input type="text" id="subject" name="subject" placeholder="Subject of your inquiry" class="form-item">
                            <span class="error" id="subjectError"></span>
                        </div>
                        <div class="form-group">
                            <label for="message"><i class="fa fa-send"></i> Message</label><br>
                            <textarea id="message" name="message" class="form-item textarea" placeholder="Your message..."></textarea>
                            <span class="error" id="messageError"></span>
                        </div>
                        <div class="form-group">
                            <input type="submit" class="form-submit-btn" name="submit" value="Send Message">
                        </div>
                    </form>
                </div>
                <div class="information">
                    <div class="content">
                        <h2>Contact Information</h2>
                        <div class="info-box">
                            <i class="fa fa-map-marker"></i> &nbsp
                            <p>12345 Street Name, City Name, Country Name.</p>
                        </div>
                        <div class="info-box">
                            <i class="fa fa-phone"></i> &nbsp
                            <p>+94 7x xxx xxxx | +94 7x xxx xxxx</p>
                        </div>
                        <div class="info-box">
                            <i class="fa fa-envelope"></i> &nbsp
                            <p>contact@iis.lk | hello@iis.lk</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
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
                <a href="https://facebook.com" class="social-icon" target="_blank" rel="noopener noreferrer"><i class="fa fa-facebook"></i></a>
                <a href="https://twitter.com" class="social-icon" target="_blank" rel="noopener noreferrer"><i class="fa fa-twitter"></i></a>
                <a href="https://linkedin.com" class="social-icon" target="_blank" rel="noopener noreferrer"><i class="fa fa-linkedin"></i></a>
                <a href="https://instagram.com" class="social-icon" target="_blank" rel="noopener noreferrer"><i class="fa fa-instagram"></i></a>
            </div>
        </div>
    </footer>

    <script>
        function validateForm() {
            // Clear any previous error messages
            document.getElementById('nameError').innerHTML = "";
            document.getElementById('emailError').innerHTML = "";
            document.getElementById('subjectError').innerHTML = "";
            document.getElementById('messageError').innerHTML = "";

            // Get form values
            var name = document.getElementById('full_name').value.trim();
            var email = document.getElementById('email').value.trim();
            var subject = document.getElementById('subject').value.trim();
            var message = document.getElementById('message').value.trim();

            // Regular expression for email validation
            var emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

            var isValid = true;

            // Validate name
            if (name === "") {
                document.getElementById('nameError').innerHTML = "Full name is required.";
                isValid = false;
            }

            // Validate email
            if (email === "") {
                document.getElementById('emailError').innerHTML = "Email is required.";
                isValid = false;
            } else if (!emailRegex.test(email)) {
                document.getElementById('emailError').innerHTML = "Invalid email format.";
                isValid = false;
            }

            // Validate subject
            if (subject === "") {
                document.getElementById('subjectError').innerHTML = "Subject is required.";
                isValid = false;
            }

            // Validate message
            if (message === "") {
                document.getElementById('messageError').innerHTML = "Message is required.";
                isValid = false;
            }

            // If any field is invalid, prevent form submission
            return isValid;
        }
    </script>
</body>
</html>
