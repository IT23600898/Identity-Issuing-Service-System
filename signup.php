<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Identity Issuing Service</title>

    <!--Stylesheet(CSS) link-->
    <link rel="stylesheet" type="text/css" href="content/css/header_footer_style.css">
    <link rel="stylesheet" type="text/css" href="content/css/signup-style.css">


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
				<!--create acc form-->
				<div class="form log_form">
					<div class="form login_form">
						<form action="include/signup.inc.php" method="post">
							<h2>Create Account</h2>

	                        <div class="input_box">
	                            <input type="text" name="name" placeholder="Your name">
								<i class="il uil-users-alt user"></i>
							</div>
	                        
	                        <div class="input_box">
								<input type="email" name="email" placeholder="Email" >
								<i class="il uil-envelope-alt email"></i>
							</div>
	                        <div class="input_box">
								<input type="tel" name="phonenumber" placeholder="Phone Number" >
								<i class="il uil-phone-alt phone"></i>
							</div>
							
							<div class="input_box">
								<input type="username" name="username" placeholder="Username" >
								<i class="il uil-users-alt user"></i>
							</div>

							<div class="input_box">
								<input type="password" name="password" placeholder="password" >
								<i class="uil uil-lock password"></i>
								<i class="uil uil-eye-slash pw_hide"></i>
							</div>

	                        <div class="input_box">
								<input type="password" name="confirmpassword" placeholder="Confirm password" >
								<i class="uil uil-lock password"></i>
								<i class="uil uil-eye-slash pw_hide"></i>
							</div>

							<div class="option_field">
								<span class="checkbox">
									<input type="checkbox">
									<label for="check">Remember Me</label>
								</span>
								<a href="#" class="forgot_pw">Terms and conditions</a>
							</div>
							
							<input type="submit" name="submit" class="button">
							
							<div class="login_signup">
								Already have an account? <a href="signin.php">Login</a>
							</div>

							<?php if (isset($_GET['error'])) {
                            if ($_GET['error'] == 'emptyinputs') {
                                echo '<div class="error"> Fill the all fields!! </div>';
                            }else if ($_GET['error'] == 'passwordcheck') {
                                echo '<div class="error"> Password are not match</div>';
                            }else if ($_GET['error'] == 'usernameexist') {
                                echo '<div class="error">Username already taken, Please choose another username</div>';
                            }else if ($_GET['error'] == 'accountexist') {
                                echo '<div class="error"> This email are already registered.</div>';
                            }
                        }?>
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


<script>
    document.querySelector('form').addEventListener('submit', function(event) {
        // Getting form input values
        const name = document.querySelector('input[name="name"]').value.trim();
        const email = document.querySelector('input[name="email"]').value.trim();
        const phone = document.querySelector('input[name="phonenumber"]').value.trim();
        const username = document.querySelector('input[name="username"]').value.trim();
        const password = document.querySelector('input[name="password"]').value.trim();
        const confirmPassword = document.querySelector('input[name="confirmpassword"]').value.trim();

        // Email validation regex
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        // Phone validation regex (for 10-digit phone numbers)
        const phoneRegex = /^[0-9]{10}$/;

        // Validation checks
        if (!name || !email || !phone || !username || !password || !confirmPassword) {
            alert('Please fill in all fields.');
            event.preventDefault(); // Prevent form submission
            return;
        }

        if (!emailRegex.test(email)) {
            alert('Please enter a valid email address.');
            event.preventDefault();
            return;
        }

        if (!phoneRegex.test(phone)) {
            alert('Please enter a valid 10-digit phone number.');
            event.preventDefault();
            return;
        }

        if (password !== confirmPassword) {
            alert('Passwords do not match.');
            event.preventDefault();
            return;
        }

        // If everything is correct, form will submit
    });
</script>
