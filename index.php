<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>COVID-19 Test Management System</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar">
        <div class="nav-container">
            <div class="nav-logo">
                <i class="fas fa-virus"></i>
            </div>
            <ul class="nav-menu">
                <li><a href="#home">Home</a></li>
                <li><a href="#about">About</a></li>
                <li><a href="#services">Services</a></li>
                <li><a href="#resources">Resources</a></li>
                <li><a href="#contact">Contact</a></li>
                <?php if(isset($_SESSION['user_id'])): ?>
                    <li><a href="user/dashboard.php">Dashboard</a></li>
                    <li><a href="auth/logout.php">Logout</a></li>
                <?php else: ?>
                    <li><a href="auth/login.php">Login</a></li>
                    <li><a href="auth/register.php">Register</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </nav>

    <main class="hero-section" id="home">
        <div class="hero-content">
            <div class="hero-text">
                <h1>COVID-19 TEST<br>MANAGEMENT SYSTEM</h1>
                <div class="test-search">
                    <form action="test/search.php" method="POST">
                        <input type="text" name="test_id" placeholder="Enter test ID" required>
                        <button type="submit">SUBMIT</button>
                    </form>
                </div>
                <p>Manage your COVID-19 test results efficiently. Book tests, track results, and get connected with nearby hospitals for comprehensive healthcare management.</p>
            </div>
            <div class="hero-image">
                <div style="width: 400px; height: 300px; background: rgba(255,255,255,0.1); border-radius: 20px; display: flex; align-items: center; justify-content: center;">
                    <i class="fas fa-user-md" style="font-size: 8rem; color: rgba(255,255,255,0.8);"></i>
                </div>
            </div>
        </div>
    </main>

    <!-- About Section -->
    <section id="about" style="padding: 4rem 2rem; background: #f8fafc;">
        <div style="max-width: 1200px; margin: 0 auto;">
            <h2 style="text-align: center; font-size: 2.5rem; margin-bottom: 3rem; color: #2c5aa0;">About Our System</h2>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 2rem;">
                <div style="background: white; padding: 2rem; border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.1);">
                    <i class="fas fa-shield-alt" style="font-size: 3rem; color: #2c5aa0; margin-bottom: 1rem;"></i>
                    <h3 style="color: #2c5aa0; margin-bottom: 1rem;">Safe & Secure</h3>
                    <p>Your health data is protected with advanced security measures and encryption.</p>
                </div>
                <div style="background: white; padding: 2rem; border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.1);">
                    <i class="fas fa-clock" style="font-size: 3rem; color: #2c5aa0; margin-bottom: 1rem;"></i>
                    <h3 style="color: #2c5aa0; margin-bottom: 1rem;">Quick Results</h3>
                    <p>Get your test results quickly and efficiently through our streamlined process.</p>
                </div>
                <div style="background: white; padding: 2rem; border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.1);">
                    <i class="fas fa-hospital" style="font-size: 3rem; color: #2c5aa0; margin-bottom: 1rem;"></i>
                    <h3 style="color: #2c5aa0; margin-bottom: 1rem;">Trusted Hospitals</h3>
                    <p>Connected with verified hospitals and medical facilities for reliable testing.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section id="services" style="padding: 4rem 2rem; background: white;">
        <div style="max-width: 1200px; margin: 0 auto;">
            <h2 style="text-align: center; font-size: 2.5rem; margin-bottom: 3rem; color: #2c5aa0;">Our Services</h2>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 2rem;">
                <div style="text-align: center; padding: 2rem;">
                    <i class="fas fa-vial" style="font-size: 4rem; color: #10b981; margin-bottom: 1rem;"></i>
                    <h3 style="color: #2c5aa0; margin-bottom: 1rem;">RT-PCR Test</h3>
                    <p>Most accurate COVID-19 test with results in 24-48 hours.</p>
                </div>
                <div style="text-align: center; padding: 2rem;">
                    <i class="fas fa-tint" style="font-size: 4rem; color: #f59e0b; margin-bottom: 1rem;"></i>
                    <h3 style="color: #2c5aa0; margin-bottom: 1rem;">Rapid Antigen</h3>
                    <p>Quick test results within 15-30 minutes for immediate needs.</p>
                </div>
                <div style="text-align: center; padding: 2rem;">
                    <i class="fas fa-heartbeat" style="font-size: 4rem; color: #ef4444; margin-bottom: 1rem;"></i>
                    <h3 style="color: #2c5aa0; margin-bottom: 1rem;">Antibody Test</h3>
                    <p>Check for past COVID-19 infection and immunity levels.</p>
                </div>
                <div style="text-align: center; padding: 2rem;">
                    <i class="fas fa-home" style="font-size: 4rem; color: #8b5cf6; margin-bottom: 1rem;"></i>
                    <h3 style="color: #2c5aa0; margin-bottom: 1rem;">Home Collection</h3>
                    <p>Safe sample collection from the comfort of your home.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Resources Section -->
    <section id="resources" style="padding: 4rem 2rem; background: #f8fafc;">
        <div style="max-width: 1200px; margin: 0 auto;">
            <h2 style="text-align: center; font-size: 2.5rem; margin-bottom: 3rem; color: #2c5aa0;">Resources & Guidelines</h2>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 2rem;">
                <div style="background: white; padding: 2rem; border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.1);">
                    <h4 style="color: #2c5aa0; margin-bottom: 1rem;">COVID-19 Symptoms</h4>
                    <ul style="color: #6b7280; line-height: 1.8;">
                        <li>Fever or chills</li>
                        <li>Cough</li>
                        <li>Shortness of breath</li>
                        <li>Loss of taste or smell</li>
                        <li>Fatigue</li>
                    </ul>
                </div>
                <div style="background: white; padding: 2rem; border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.1);">
                    <h4 style="color: #2c5aa0; margin-bottom: 1rem;">Safety Guidelines</h4>
                    <ul style="color: #6b7280; line-height: 1.8;">
                        <li>Wear masks in public</li>
                        <li>Maintain social distance</li>
                        <li>Wash hands frequently</li>
                        <li>Avoid crowded places</li>
                        <li>Get vaccinated</li>
                    </ul>
                </div>
                <div style="background: white; padding: 2rem; border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.1);">
                    <h4 style="color: #2c5aa0; margin-bottom: 1rem;">Emergency Contacts</h4>
                    <ul style="color: #6b7280; line-height: 1.8;">
                        <li>Emergency: 108</li>
                        <li>COVID Helpline: 1075</li>
                        <li>Health Ministry: 011-23978046</li>
                        <li>WHO: +41 22 791 21 11</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" style="padding: 4rem 2rem; background: white;">
        <div style="max-width: 800px; margin: 0 auto; text-align: center;">
            <h2 style="font-size: 2.5rem; margin-bottom: 3rem; color: #2c5aa0;">Contact Us</h2>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 2rem; margin-bottom: 3rem;">
                <div>
                    <i class="fas fa-phone" style="font-size: 2rem; color: #2c5aa0; margin-bottom: 1rem;"></i>
                    <h4 style="color: #2c5aa0;">Phone</h4>
                    <p style="color: #6b7280;">+91 1234567890</p>
                </div>
                <div>
                    <i class="fas fa-envelope" style="font-size: 2rem; color: #2c5aa0; margin-bottom: 1rem;"></i>
                    <h4 style="color: #2c5aa0;">Email</h4>
                    <p style="color: #6b7280;">info@covidtest.com</p>
                </div>
                <div>
                    <i class="fas fa-map-marker-alt" style="font-size: 2rem; color: #2c5aa0; margin-bottom: 1rem;"></i>
                    <h4 style="color: #2c5aa0;">Address</h4>
                    <p style="color: #6b7280;">123 Health Street, Medical District</p>
                </div>
            </div>
            <div style="background: #f8fafc; padding: 2rem; border-radius: 10px;">
                <h4 style="color: #2c5aa0; margin-bottom: 1rem;">Need Help?</h4>
                <p style="color: #6b7280; margin-bottom: 1rem;">Our support team is available 24/7 to assist you with any questions.</p>
                <a href="mailto:support@covidtest.com" class="btn" style="display: inline-block; text-decoration: none;">Contact Support</a>
            </div>
        </div>
    </section>

    <script src="assets/js/script.js"></script>
</body>
</html>