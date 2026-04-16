<?php
// Simple contact form handler
$success_message = '';
$error_message = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get form data
    $name = isset($_POST['name']) ? htmlspecialchars($_POST['name']) : '';
    $email = isset($_POST['email']) ? htmlspecialchars($_POST['email']) : '';
    $phone = isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : '';
    $subject = isset($_POST['subject']) ? htmlspecialchars($_POST['subject']) : '';
    $message = isset($_POST['message']) ? htmlspecialchars($_POST['message']) : '';

    // Validate form
    if (empty($name) || empty($email) || empty($subject) || empty($message)) {
        $error_message = "Please fill in all required fields!";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error_message = "Please enter a valid email address!";
    } else {
        // Save to file (in production, this would be a database)
        date_default_timezone_set('Asia/Kolkata');
        $timestamp = date('Y-m-d H:i:s');
        $log_entry = "[$timestamp] Name: $name | Email: $email | Phone: $phone | Subject: $subject | Message: $message\n\n";

        // Create log file if it doesn't exist
        if (!is_dir('logs')) {
            mkdir('logs', 0755, true);
        }

        file_put_contents('logs/contact_messages.txt', $log_entry, FILE_APPEND);

        // Here you would send an email
         mail('admin@ngosoftware.in', $subject, $message, "From: $email");

        $success_message = "Thank you for contacting us! We will get back to you soon.";

        // Clear form
         $name = $email = $phone = $subject = $message = '';
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - Sita Sarveshwari Welfare Society</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@300;400;600;700&family=Poppins:wght@500;600;700&family=Roboto:wght@300;400;500;700&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="styles.css">
    <style>
        .contact-section {
            padding: 80px 0;
            min-height: calc(100vh - 300px);
        }

        .contact-container {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 50px;
            margin-top: 40px;
        }

        .contact-form {
            background: white;
            padding: 40px;
            border-radius: 5px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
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
        .form-group textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #e0e0e0;
            border-radius: 5px;
            font-family: 'Open Sans', sans-serif;
            font-size: 1rem;
        }

        .form-group textarea {
            resize: vertical;
            min-height: 150px;
        }

        .form-group input:focus,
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

        .contact-info {
            background: white;
            padding: 40px;
            border-radius: 5px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }

        .info-box {
            margin-bottom: 30px;
        }

        .info-box h3 {
            color: #1e50bb;
            margin-bottom: 15px;
            font-size: 1.2rem;
        }

        .info-box p {
            color: #666;
            line-height: 1.8;
        }

        .info-box a {
            color: #ff7a00;
            text-decoration: none;
        }

        .info-box a:hover {
            text-decoration: underline;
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

        @media (max-width: 768px) {
            .contact-container {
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
                <span class="news-label">News & Updates</span>
                <a href="#" class="news-text">"Stay Connected and Informed: Empowering Lives, Transforming
                    Communities!"</a>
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
                    <a href="donate.php" class="btn-header login-btn">Donate</a>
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
                    <li class="dropdown">
                        <a href="#" class="nav-link">About Organization <i class="fas fa-chevron-down"></i></a>
                        <ul class="submenu">
                            <li><a href="#">About Us</a></li>
                            <li><a href="#">Mission & Vision</a></li>
                        </ul>
                    </li>
                    <li><a href="contact.php" class="nav-link">Contact Us</a></li>
                    <li><a href="donate.php" class="nav-link donate-link">Donate Us</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <!-- CONTACT SECTION -->
    <section class="contact-section">
        <div class="container">
            <h2>Contact Us</h2>
            <p style="text-align: center; color: #666; margin-bottom: 30px;">Get in touch with us. We'd love to hear
                from you.</p>

            <div class="contact-container">
                <div class="contact-form">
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

                    <h3>Send us a Message</h3>
                    <form method="POST" action="">
                        <div class="form-group">
                            <label for="name">Full Name *</label>
                            <input type="text" id="name" name="name" required>
                        </div>

                        <div class="form-group">
                            <label for="email">Email Address *</label>
                            <input type="email" id="email" name="email" required>
                        </div>

                        <div class="form-group">
                            <label for="phone">Phone Number</label>
                            <input type="tel" id="phone" name="phone">
                        </div>

                        <div class="form-group">
                            <label for="subject">Subject *</label>
                            <input type="text" id="subject" name="subject" required>
                        </div>

                        <div class="form-group">
                            <label for="message">Message *</label>
                            <textarea id="message" name="message" required></textarea>
                        </div>

                        <button type="submit" class="submit-btn">Send Message</button>
                    </form>
                </div>

                <div class="contact-info">
                    <h3 style="color: #1e50bb; margin-bottom: 30px;">Contact Information</h3>

                    <div class="info-box">
                        <h3><i class="fas fa-phone"></i> Phone Numbers</h3>
                        <p>
                            <a href="tel:+910000000000">+91 00000 00000</a><br>
                            <a href="tel:+910000000000">+91 0000000000</a>
                        </p>
                    </div>

                    <div class="info-box">
                        <h3><i class="fas fa-envelope"></i> Email</h3>
                        <p>
                            <a href="mailto:sitasarveshwariwelfaresociety@gmail.com">sitasarveshwariwelfaresociety@gmail.com</a>
                        </p>
                    </div>

                    <div class="info-box">
                        <h3><i class="fas fa-map-marker-alt"></i> Address</h3>
                        <p>
                            Sita Sarveshwari Welfare Society<br>
                            Indore<br>
                            Madhya Pradesh, India
                        </p>
                    </div>

                    <div class="info-box">
                        <h3><i class="fas fa-clock"></i> Business Hours</h3>
                        <p>
                            Monday - Friday: 10:00 AM - 6:00 PM<br>
                            Saturday: 10:00 AM - 4:00 PM<br>
                            Sunday: Closed
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FOOTER -->
    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h4>About</h4>
                    <ul>
                        <li><a href="index.php">Home</a></li>
                        <li><a href="#">About Us</a></li>
                        <li><a href="#">Mission & Vision</a></li>
                    </ul>
                </div>

                <div class="footer-section">
                    <h4>Quick Links</h4>
                    <ul>
                        <li><a href="#">Our Projects</a></li>
                        <li><a href="#">Gallery</a></li>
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
                <p> &copy 2024 Sita Sarveshwari Welfare Society. All Rights Reserved | <a href="#">Privacy Policy</a> | <a
                        href="#">Terms & Conditions</a></p>
            </div>
        </div>
    </footer>

    <script src="script.js"></script>
</body>

</html>