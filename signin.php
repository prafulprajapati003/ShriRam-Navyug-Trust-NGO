<?php
// Login form handler
session_start();

$error_message = '';
$success_message = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = isset($_POST['email']) ? htmlspecialchars($_POST['email']) : '';
    $password = isset($_POST['password']) ? $_POST['password'] : '';
    
    if (empty($email) || empty($password)) {
        $error_message = "Please fill in all fields!";
    } else {
        // In production, check against database
        // For demo, we'll check against the credentials file created during signup
        $credentials_found = false;
        
        if (is_file('logs/credentials.txt')) {
            $credentials = file_get_contents('logs/credentials.txt');
            $lines = explode("\n", $credentials);
            
            foreach ($lines as $line) {
                if (empty($line)) continue;
                
                $parts = explode(":", $line);
                if (count($parts) >= 3) {
                    $stored_email = $parts[0];
                    $stored_hash = $parts[1];
                    $member_id = $parts[2];
                    
                    if ($stored_email === $email && password_verify($password, $stored_hash)) {
                        $_SESSION['member_id'] = trim($member_id);
                        $_SESSION['member_email'] = $email;
                        $_SESSION['logged_in'] = true;
                        
                        $success_message = "Login successful! Redirecting...";
                        echo '<meta http-equiv="refresh" content="2; url=index.php">';
                        $credentials_found = true;
                        break;
                    }
                }
            }
        }
        
        if (!$credentials_found) {
            $error_message = "Invalid email or password!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sita Sarveshwari Welfare Society</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@300;400;600;700&family=Poppins:wght@500;600;700&family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="styles.css">
    <style>
        .login-section {
            padding: 60px 0;
            background: #f8f9fa;
            min-height: calc(100vh - 300px);
        }
        
        .login-container {
            max-width: 400px;
            background: white;
            padding: 40px;
            border-radius: 5px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            margin: 60px auto;
        }
        
        .login-header {
            text-align: center;
            margin-bottom: 30px;
        }
        
        .login-header .logo {
            display: flex;
            justify-content: center;
            margin-bottom: 20px;
        }
        
        .login-header img {
            width: 80px;
            height: 80px;
            border-radius: 5px;
        }
        
        .login-header h2 {
            color: #1e50bb;
            margin: 0;
            text-align: center;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #1e50bb;
            font-weight: 600;
        }
        
        .form-group input {
            width: 100%;
            padding: 12px;
            border: 1px solid #e0e0e0;
            border-radius: 5px;
            font-family: 'Open Sans', sans-serif;
            font-size: 1rem;
        }
        
        .form-group input:focus {
            outline: none;
            border-color: #ff7a00;
            box-shadow: 0 0 0 3px rgba(255,122,0,0.1);
        }
        
        .remember-forgot {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            font-size: 0.9rem;
        }
        
        .remember-forgot a {
            color: #ff7a00;
            text-decoration: none;
        }
        
        .remember-forgot a:hover {
            text-decoration: underline;
        }
        
        .login-btn {
            width: 100%;
            padding: 12px;
            background: linear-gradient(135deg, #1e50bb, #0d2a6b);
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .login-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(30,80,187,0.3);
        }
        
        .message {
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 5px;
            border-left: 4px solid;
        }
        
        .message.success {
            background: #e8f5e9;
            color: #2e7d32;
            border-left-color: #4caf50;
        }
        
        .message.error {
            background: #ffebee;
            color: #c62828;
            border-left-color: #f44336;
        }
        
        .signup-link {
            text-align: center;
            margin-top: 20px;
            color: #666;
        }
        
        .signup-link a {
            color: #1e50bb;
            text-decoration: none;
            font-weight: 600;
        }
        
        .signup-link a:hover {
            color: #ff7a00;
        }
        
        .divider {
            text-align: center;
            margin: 25px 0;
            color: #999;
            position: relative;
        }
        
        .divider::before {
            content: '';
            position: absolute;
            left: 0;
            right: 0;
            top: 50%;
            height: 1px;
            background: #e0e0e0;
        }
        
        .divider span {
            background: white;
            padding: 0 10px;
            position: relative;
        }
    </style>
</head>
<body>
    <!-- TOP HEADER -->
    <div class="top-header">
        <div class="container">
            <div class="header-left">
                <span class="news-label">Member Login</span>
                <a href="#" class="news-text">"Access your member dashboard"</a>
            </div>
            <div class="header-right">
                <a href="tel:+910000000000" class="contact-phone">
                    <i class="fas fa-phone"></i> +91 00000 00000
                </a>
            </div>
        </div>
    </div>

    <!-- MAIN HEADER -->
    <header class="main-header">
        <div class="container">
            <div class="header-content">
                <div class="logo">
                    <img src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 120 120'%3E%3Crect fill='%231e50bb' width='120' height='120'/%3E%3Ctext x='60' y='70' font-size='50' font-weight='bold' fill='white' text-anchor='middle' dominant-baseline='middle'%3ESRT%3C/text%3E%3C/svg%3E" alt="Logo">
                    <div class="logo-text">
                        <h1>Sita Sarveshwari Welfare Society</h1>
                        <p>🌸जनकसुता जग जननी जानकी ❤️</p>
                    </div>
                </div>

                <div class="header-actions">
                    <a href="index.php" class="btn-header apply-btn">Home</a>
                    <a href="signup.php" class="btn-header login-btn">Sign Up</a>
                    <button class="hamburger" id="hamburger">
                        <span></span>
                        <span></span>
                        <span></span>
                    </button>
                </div>
            </div>

            <nav class="navbar" id="navbar">
                <ul class="nav-list">
                    <li><a href="index.php" class="nav-link">Home</a></li>
                    <li><a href="contact.php" class="nav-link">Contact Us</a></li>
                    <li><a href="donate.php" class="nav-link donate-link">Donate Us</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <!-- LOGIN SECTION -->
    <section class="login-section">
        <div class="container">
            <div class="login-container">
                <div class="login-header">
                    <div class="logo">
                        <img src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 120 120'%3E%3Crect fill='%231e50bb' width='120' height='120'/%3E%3Ctext x='60' y='70' font-size='50' font-weight='bold' fill='white' text-anchor='middle' dominant-baseline='middle'%3ESRT%3C/text%3E%3C/svg%3E" alt="Logo">
                    </div>
                    <h2>Member Login</h2>
                </div>
                
                <?php if (!empty($success_message)): ?>
                    <div class="message success">
                        <i class="fas fa-check-circle"></i> <?php echo $success_message; ?>
                    </div>
                <?php endif; ?>
                
                <?php if (!empty($error_message)): ?>
                    <div class="message error">
                        <i class="fas fa-exclamation-circle"></i> <?php echo $error_message; ?>
                    </div>
                <?php endif; ?>
                
                <form method="POST" action="">
                    <div class="form-group">
                        <label for="email">Email Address</label>
                        <input type="email" id="email" name="email" placeholder="Enter your email" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="password">Password</label>
                        <input type="password" id="password" name="password" placeholder="Enter your password" required>
                    </div>
                    
                    <div class="remember-forgot">
                        <label>
                            <input type="checkbox" name="remember"> Remember me
                        </label>
                        <a href="#">Forgot Password?</a>
                    </div>
                    
                    <button type="submit" class="login-btn"><i class="fas fa-sign-in-alt"></i> Login</button>
                </form>
                
                <div class="divider">
                    <span>OR</span>
                </div>
                
                <div class="signup-link">
                    Don't have an account? <a href="signup.php">Create one now</a>
                </div>
            </div>
        </div>
    </section>

    <!-- FOOTER -->
    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h4>Quick Links</h4>
                    <ul>
                        <li><a href="index.php">Home</a></li>
                        <li><a href="signup.php">Sign Up</a></li>
                        <li><a href="contact.php">Contact</a></li>
                    </ul>
                </div>

                <div class="footer-section">
                    <h4>Contact</h4>
                    <ul>
                        <li><a href="tel:+910000000000">+91 00000 00000</a></li>
                        <li><a href="mailto:sitasarveshwariwelfaresociety@gmail.com">Email</a></li>
                        <li>Indore, Madhya Pradesh, India</li>
                    </ul>
                </div>

                <div class="footer-section">
                    <h4>Follow Us</h4>
                    <div class="social-icons">
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>
            </div>

            <div class="footer-bottom">
                <p>&copy; 2026 Sita Sarveshwari Welfare Society. All Rights Reserved | <a href="#">Privacy Policy</a> | <a href="#">Terms & Conditions</a></p>
            </div>
        </div>
    </footer>

    <script src="script.js"></script>
</body>
</html>
