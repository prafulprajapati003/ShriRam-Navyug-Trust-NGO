<?php
// Signup form handler
$success_message = '';
$error_message = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get form data
    $full_name = isset($_POST['full_name']) ? htmlspecialchars($_POST['full_name']) : '';
    $email = isset($_POST['email']) ? htmlspecialchars($_POST['email']) : '';
    $phone = isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : '';
    $address = isset($_POST['address']) ? htmlspecialchars($_POST['address']) : '';
    $city = isset($_POST['city']) ? htmlspecialchars($_POST['city']) : '';
    $state = isset($_POST['state']) ? htmlspecialchars($_POST['state']) : '';
    $pincode = isset($_POST['pincode']) ? htmlspecialchars($_POST['pincode']) : '';
    $occupation = isset($_POST['occupation']) ? htmlspecialchars($_POST['occupation']) : '';
    $interest = isset($_POST['interest']) ? htmlspecialchars($_POST['interest']) : '';
    $password = isset($_POST['password']) ? $_POST['password'] : '';
    $confirm_password = isset($_POST['confirm_password']) ? $_POST['confirm_password'] : '';

    // Validate form
    if (empty($full_name) || empty($email) || empty($phone) || empty($address) || empty($city) || empty($state) || empty($pincode) || empty($password)) {
        $error_message = "Please fill in all required fields!";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error_message = "Please enter a valid email address!";
    } elseif (strlen($password) < 6) {
        $error_message = "Password must be at least 6 characters!";
    } elseif ($password !== $confirm_password) {
        $error_message = "Passwords do not match!";
    } else {
        // Check if email already exists
        if (is_file('logs/members.txt')) {
            $members = file_get_contents('logs/members.txt');
            if (strpos($members, $email) !== false) {
                $error_message = "This email is already registered!";
            }
        }

        if (empty($error_message)) {
            // Save member data
            $timestamp = date('Y-m-d H:i:s');
            $member_id = 'SRT' . strtoupper(substr(md5($email), 0, 8));
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            $member_data = "ID: $member_id | Timestamp: $timestamp | Name: $full_name | Email: $email | Phone: $phone | Address: $address | City: $city | State: $state | Pincode: $pincode | Occupation: $occupation | Interest: $interest | Status: Active\n";

            if (!is_dir('logs')) {
                mkdir('logs', 0755, true);
            }

            file_put_contents('logs/members.txt', $member_data, FILE_APPEND);

            // Store credentials (in production, use database)
            $cred = "$email:$hashed_password:$member_id\n";
            file_put_contents('logs/credentials.txt', $cred, FILE_APPEND);

            $success_message = "Registration successful! Your Member ID is: <strong>$member_id</strong>. You can now login with your email and password.";

            // Clear form
            $full_name = $email = $phone = $address = $city = $state = $pincode = $occupation = $interest = '';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Apply For Membership - Sita Sarveshwari Welfare Society</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@300;400;600;700&family=Poppins:wght@500;600;700&family=Roboto:wght@300;400;500;700&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="styles.css">
    <style>
        .signup-section {
            padding: 60px 0;
            background: #f8f9fa;
        }

        .signup-container {
            max-width: 600px;
            background: white;
            padding: 40px;
            border-radius: 5px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            margin: 40px auto;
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

        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #e0e0e0;
            border-radius: 5px;
            font-family: 'Open Sans', sans-serif;
            font-size: 1rem;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }

        .form-row .form-group {
            margin-bottom: 0;
        }

        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #ff7a00;
            box-shadow: 0 0 0 3px rgba(255, 122, 0, 0.1);
        }

        .submit-btn {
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

        .submit-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(30, 80, 187, 0.3);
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

        .message strong {
            font-weight: 700;
        }

        .required {
            color: #f44336;
        }

        .login-link {
            text-align: center;
            margin-top: 20px;
            color: #666;
        }

        .login-link a {
            color: #1e50bb;
            text-decoration: none;
            font-weight: 600;
        }

        .login-link a:hover {
            color: #ff7a00;
        }

        @media (max-width: 768px) {
            .form-row {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>
    <!-- TOP HEADER -->
    <div class="top-header">
        <div class="container">
            <div class="header-left">
                <span class="news-label">Membership</span>
                <a href="#" class="news-text">"Join our community and make a difference!"</a>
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
                    <img src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 120 120'%3E%3Crect fill='%231e50bb' width='120' height='120'/%3E%3Ctext x='60' y='70' font-size='50' font-weight='bold' fill='white' text-anchor='middle' dominant-baseline='middle'%3ESRT%3C/text%3E%3C/svg%3E"
                        alt="Logo">
                    <div class="logo-text">
                        <h1>Sita Sarveshwari Welfare Society</h1>
                        <p>🌸जनकसुता जग जननी जानकी ❤️</p>
                    </div>
                </div>

                <div class="header-actions">
                    <a href="index.php" class="btn-header apply-btn">Home</a>
                    <a href="signin.php" class="btn-header login-btn">Login</a>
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

    <!-- SIGNUP SECTION -->
    <section class="signup-section">
        <div class="container">
            <h2>Apply For Membership</h2>
            <p style="text-align: center; color: #666; margin-bottom: 30px;">Join Sita Sarveshwari Welfare Society and be part of
                our mission to empower society.</p>

            <div class="signup-container">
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

                <h3 style="color: #1e50bb; margin-bottom: 20px;">Membership Registration Form</h3>
                <form method="POST" action="">
                    <div class="form-group">
                        <label for="full_name">Full Name <span class="required">*</span></label>
                        <input type="text" id="full_name" name="full_name" required>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="email">Email Address <span class="required">*</span></label>
                            <input type="email" id="email" name="email" required>
                        </div>

                        <div class="form-group">
                            <label for="phone">Phone Number <span class="required">*</span></label>
                            <input type="tel" id="phone" name="phone" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="address">Address <span class="required">*</span></label>
                        <input type="text" id="address" name="address" required>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="city">City <span class="required">*</span></label>
                            <input type="text" id="city" name="city" required>
                        </div>

                        <div class="form-group">
                            <label for="state">State <span class="required">*</span></label>
                            <input type="text" id="state" name="state" required>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="pincode">Pin Code <span class="required">*</span></label>
                            <input type="text" id="pincode" name="pincode" required>
                        </div>

                        <div class="form-group">
                            <label for="occupation">Occupation</label>
                            <input type="text" id="occupation" name="occupation">
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="interest">Area of Interest</label>
                        <select id="interest" name="interest">
                            <option value="">-- Select --</option>
                            <option value="education">
                                Education</option>
                            <option value="health">Health
                            </option>
                            <option value="women">Women
                                Empowerment</option>
                            <option value="rural">Rural
                                Development</option>
                            <option value="environment">
                                Environment</option>
                            <option value="general">General
                            </option>
                        </select>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="password">Password <span class="required">*</span></label>
                            <input type="password" id="password" name="password" minlength="6" required>
                        </div>

                        <div class="form-group">
                            <label for="confirm_password">Confirm Password <span class="required">*</span></label>
                            <input type="password" id="confirm_password" name="confirm_password" minlength="6" required>
                        </div>
                    </div>

                    <button type="submit" class="submit-btn"><i class="fas fa-user-plus"></i> Register Now</button>
                </form>

                <div class="login-link">
                    Already have an account? <a href="signin.php">Login here</a>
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
                        <li><a href="signup.php">Membership</a></li>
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
                <p>&copy; 2026 Sita Sarveshwari Welfare Society. All Rights Reserved | <a href="#">Privacy Policy</a> | <a
                        href="#">Terms & Conditions</a></p>
            </div>
        </div>
    </footer>

    <script src="script.js"></script>
</body>

</html>