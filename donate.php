<?php
// Simple donation form handler
$success_message = '';
$error_message = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get form data
    $donor_name = isset($_POST['donor_name']) ? htmlspecialchars($_POST['donor_name']) : '';
    $donor_email = isset($_POST['donor_email']) ? htmlspecialchars($_POST['donor_email']) : '';
    $donor_phone = isset($_POST['donor_phone']) ? htmlspecialchars($_POST['donor_phone']) : '';
    $donation_amount = isset($_POST['donation_amount']) ? htmlspecialchars($_POST['donation_amount']) : '';
    $donation_type = isset($_POST['donation_type']) ? htmlspecialchars($_POST['donation_type']) : '';
    $message = isset($_POST['message']) ? htmlspecialchars($_POST['message']) : '';
    
    // Validate form
    if (empty($donor_name) || empty($donor_email) || empty($donation_amount) || empty($donation_type)) {
        $error_message = "Please fill in all required fields!";
    } elseif (!filter_var($donor_email, FILTER_VALIDATE_EMAIL)) {
        $error_message = "Please enter a valid email address!";
    } elseif (!is_numeric($donation_amount) || $donation_amount <= 0) {
        $error_message = "Please enter a valid donation amount!";
    } else {
        // Save to file
        $timestamp = date('Y-m-d H:i:s');
        $log_entry = "[$timestamp] Name: $donor_name | Email: $donor_email | Phone: $donor_phone | Amount: ₹$donation_amount | Type: $donation_type | Message: $message\n\n";
        
        if (!is_dir('logs')) {
            mkdir('logs', 0755, true);
        }
        
        file_put_contents('logs/donations.txt', $log_entry, FILE_APPEND);
        
        $success_message = "Thank you for your generous donation! Your contribution will help us make a real difference.";
        
        // Clear form
        $donor_name = $donor_email = $donor_phone = $donation_amount = $donation_type = $message = '';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Donate - Sita Sarveshwari Welfare Society</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@300;400;600;700&family=Poppins:wght@500;600;700&family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="styles.css">
    <style>
        .donate-page-section {
            padding: 80px 0;
            min-height: calc(100vh - 300px);
            background: #f8f9fa;
        }
        
        .donate-page-container {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 50px;
            margin-top: 40px;
        }
        
        .donate-page-form {
            background: white;
            padding: 40px;
            border-radius: 5px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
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
        .form-group textarea,
        .form-group select {
            width: 100%;
            padding: 12px;
            border: 1px solid #e0e0e0;
            border-radius: 5px;
            font-family: 'Open Sans', sans-serif;
            font-size: 1rem;
        }
        
        .form-group textarea {
            resize: vertical;
            min-height: 100px;
        }
        
        .form-group input:focus,
        .form-group textarea:focus,
        .form-group select:focus {
            outline: none;
            border-color: #ff7a00;
            box-shadow: 0 0 0 3px rgba(255,122,0,0.1);
        }
        
        .amount-options {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 10px;
            margin-bottom: 15px;
        }
        
        .amount-btn {
            padding: 10px;
            border: 2px solid #e0e0e0;
            background: white;
            color: #333;
            border-radius: 5px;
            cursor: pointer;
            transition: all 0.3s ease;
            font-weight: 600;
        }
        
        .amount-btn:hover {
            border-color: #ff7a00;
            color: #ff7a00;
        }
        
        .amount-btn.active {
            background: #ff7a00;
            color: white;
            border-color: #ff7a00;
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
            box-shadow: 0 5px 15px rgba(30,80,187,0.3);
        }
        
        .donation-impacts {
            background: white;
            padding: 40px;
            border-radius: 5px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        
        .impact-item {
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 1px solid #e0e0e0;
        }
        
        .impact-item:last-child {
            border-bottom: none;
            margin-bottom: 0;
            padding-bottom: 0;
        }
        
        .impact-item h4 {
            color: #1e50bb;
            margin-bottom: 10px;
            font-size: 1.1rem;
        }
        
        .impact-amount {
            color: #ff7a00;
            font-weight: 700;
            font-size: 1.2rem;
            margin-bottom: 8px;
        }
        
        .impact-item p {
            color: #666;
            margin: 0;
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
            .donate-page-container {
                grid-template-columns: 1fr;
            }
            
            .amount-options {
                grid-template-columns: repeat(2, 1fr);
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
                <a href="#" class="news-text">"Help us make a difference - Donate Today!"</a>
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
                    <a href="contact.php" class="btn-header login-btn">Contact</a>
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
                    <li><a href="donate.php" class="nav-link donate-link">Donate Us</a></li>
                    <li><a href="contact.php" class="nav-link">Contact Us</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <!-- DONATION SECTION -->
    <section class="donate-page-section">
        <div class="container">
            <h2>Make a Donation</h2>
            <p style="text-align: center; color: #666; margin-bottom: 30px;">Your generous contribution helps us empower communities and transform lives.</p>
            
            <div class="donate-page-container">
                <div class="donate-page-form">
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
                    
                    <h3>Donation Details</h3>
                    <form method="POST" action="">
                        <div class="form-group">
                            <label>Select Donation Type *</label>
                            <select name="donation_type" required>
                                <option value="">-- Choose Type --</option>
                                <option value="women">Support a Woman's Future</option>
                                <option value="rural">Empower Rural Lives</option>
                                <option value="education">Educate a Child</option>
                                <option value="health">Give the Gift of Good Health</option>
                                <option value="general">General Donation</option>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label>Quick Amount Selection</label>
                            <div class="amount-options">
                                <button type="button" class="amount-btn" onclick="setAmount(100)">₹100</button>
                                <button type="button" class="amount-btn" onclick="setAmount(500)">₹500</button>
                                <button type="button" class="amount-btn" onclick="setAmount(1000)">₹1,000</button>
                                <button type="button" class="amount-btn" onclick="setAmount(5000)">₹5,000</button>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label for="donation_amount">Donation Amount (₹) *</label>
                            <input type="number" id="donation_amount" name="donation_amount"  placeholder="Enter amount in rupees" min="1" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="donor_name">Full Name *</label>
                            <input type="text" id="donor_name" name="donor_name" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="donor_email">Email Address *</label>
                            <input type="email" id="donor_email" name="donor_email"  required>
                        </div>
                        
                        <div class="form-group">
                            <label for="donor_phone">Phone Number</label>
                            <input type="tel" id="donor_phone" name="donor_phone" >
                        </div>
                        
                        <div class="form-group">
                            <label for="message">Additional Message</label>
                            <textarea id="message" name="message"></textarea>
                        </div>
                        
                        <button type="submit" class="submit-btn"><i class="fas fa-heart"></i> Donate Now</button>
                    </form>
                </div>
                
                <div class="donation-impacts">
                    <h3 style="color: #1e50bb; margin-bottom: 30px;">Your Donation Impact</h3>
                    
                    <div class="impact-item">
                        <h4>💖 Support a Woman's Future</h4>
                        <div class="impact-amount">₹500</div>
                        <p>Can provide vocational training to a woman for one month, helping her gain independence and build a dignified life.</p>
                    </div>
                    
                    <div class="impact-item">
                        <h4>🌱 Empower Rural Lives</h4>
                        <div class="impact-amount">₹1,000</div>
                        <p>Can provide educational materials and resources to 5 rural children for one year, bringing hope and opportunity.</p>
                    </div>
                    
                    <div class="impact-item">
                        <h4>🎓 Educate a Child</h4>
                        <div class="impact-amount">₹2,000</div>
                        <p>Can sponsor a child's complete education for one year, including books, uniforms, and supplies.</p>
                    </div>
                    
                    <div class="impact-item">
                        <h4>❤️ Give the Gift of Health</h4>
                        <div class="impact-amount">₹5,000</div>
                        <p>Can provide health checkups and medical care to 20 people in our rural health camps.</p>
                    </div>
                    
                    <div class="impact-item">
                        <h4>🤝 Custom Amount</h4>
                        <p>Every rupee you donate makes a difference. Choose any amount that suits your capacity - your generosity will help transform lives.</p>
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
                    <h4>Quick Links</h4>
                    <ul>
                        <li><a href="index.php">Home</a></li>
                        <li><a href="#">About Us</a></li>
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
    <script>
        function setAmount(amount) {
            document.getElementById('donation_amount').value = amount;
            
            // Update button styling
            document.querySelectorAll('.amount-btn').forEach(btn => {
                btn.classList.remove('active');
            });
            event.target.classList.add('active');
        }
    </script>
</body>
</html>
