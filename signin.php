<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Identity Issuing Service</title>

    <!--Stylesheet(CSS) link-->
    <link rel="stylesheet" type="text/css" href="content/css/header_footer_style.css">
    <link rel="stylesheet" type="text/css" href="content/css/signin-style.css">

     <!--Scripts(JS) link-->
    <!--<script src="content/js/script.js"></script>-->

    <!--Font Awesome Link & Fonts Link-->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://unicons.iconscout.com/release/v4.0.0/css/line.css" />
	<link href="https://fonts.googleapis.com/css2?family=Nunito:ital,wght@0,200..1000;1,200..1000&display=swap" rel="stylesheet">
</head>
<body>
    <header>
        <nav>
            <div class="logo">
                <a href="index.html"><img src="content/images/logo (4).png" class="logo-img"></a>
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
    	<section class="Home">
			<div class="form_container">
				<!--login form-->
				<div class="form log_form">
					<div class="form login_form">
						<form method="POST" action="include/signin.inc.php">
							<h2>Login</h2>
							<div class="input_box">
								<input type="username" name="username" placeholder="Enter username or email" required>
								<i class="il uil-envelope-alt email"></i>
							</div>
							<div class="input_box">
								<input type="password" name="password" placeholder="Enter your password" required>
								<i class="uil uil-lock password"></i>
								<i class="uil uil-eye-slash pw_hide"></i>
							</div>

							<div class="option_field">
								<span class="checkbox">
									<input type="checkbox">
									<label for="check">Remember Me</label>
								</span>
								<a href="verifyemail.php" class="forgot_pw">Forgot Password</a>
							</div>					
							<input type="submit" name="submit" class="button">
							
							<div class="login_signup">
								Don't have an account? <a href="signup.php">signup</a>
							</div>
						</form>
					</div>
				</div>
			</div>
		</section>
    </main>
    <footer>
        <div class="footer-content">
            <div class="footer-left">
                <p>&copy; 2023 Identity Issuing Service. All rights reserved.</p>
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