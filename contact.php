<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Contact Us | AR Museum Experience</title>
  <style>
    /* Base Styles */
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }
    
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: linear-gradient(135deg, #051c15, #0a3d2f);
      margin: 0;
      padding: 0;
      color: #333;
      min-height: 100vh;
      line-height: 1.5;
      display: flex;
      flex-direction: column;
      align-items: center;
    }

    /* Navigation Styles */
    nav {
      background: linear-gradient(135deg, #051c15, #0a3d2f);
      padding: 0 20px;
      box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
      position: sticky;
      top: 0;
      z-index: 1000;
      width: 100%;
    }
    
    .nav-container {
      max-width: 600px;
      margin: 0 auto;
      display: flex;
      justify-content: space-between;
      align-items: center;
      height: 60px;
    }
    
    .logo {
      color: white;
      font-size: 1.3rem;
      font-weight: 700;
      text-decoration: none;
      display: flex;
      align-items: center;
    }
    
    .logo span {
      color: #4CAF50;
    }
    
    .nav-links {
      display: flex;
      list-style: none;
    }
    
    .nav-links li {
      margin-left: 15px;
    }
    
    .nav-links a {
      color: white;
      text-decoration: none;
      font-weight: 500;
      transition: color 0.3s;
      position: relative;
      font-size: 14px;
    }
    
    .nav-links a:hover {
      color: #a8e6a3;
    }
    
    .nav-links a.active {
      color: #a8e6a3;
    }
    
    .nav-links a.active::after {
      content: '';
      position: absolute;
      bottom: -5px;
      left: 0;
      width: 100%;
      height: 2px;
      background-color: #a8e6a3;
    }

    /* Header Styles */
    header {
      color: white;
      padding: 60px 20px 30px;
      text-align: center;
      width: 100%;
    }

    h1 {
      margin-bottom: 10px;
      font-size: 2rem;
      font-weight: 600;
    }

    .header-subtitle {
      font-size: 0.95rem;
      max-width: 500px;
      margin: 0 auto;
      opacity: 0.9;
    }

    /* Main Content Container */
    .container {
      width: 90%;
      max-width: 500px;
      margin: 0 auto 30px auto;
      padding: 25px;
      background: white;
      border-radius: 12px;
      box-shadow: 0 8px 25px rgba(0,0,0,0.15);
    }

    h2 {
      color: #0a3d2f;
      margin-bottom: 15px;
      font-size: 1.4rem;
      text-align: center;
    }

    .intro-text {
      font-size: 0.9rem;
      margin: 0 auto 20px auto;
      text-align: center;
      line-height: 1.5;
      color: #555;
    }

    /* Contact Grid Layout */
    .contact-grid {
      display: grid;
      grid-template-columns: repeat(2, 1fr);
      gap: 12px;
      margin: 20px auto;
    }

    .contact-item {
      padding: 15px 12px;
      border-radius: 8px;
      transition: all 0.3s ease;
      background: #f9f9f9;
      border: 1px solid #eaeaea;
      display: flex;
      flex-direction: column;
      align-items: center;
      text-align: center;
      min-height: 100px;
      justify-content: center;
    }

    .contact-item:hover {
      background: #f0f0f0;
      transform: translateY(-2px);
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }

    .contact-icon {
      font-size: 1.5rem;
      margin-bottom: 8px;
      width: 40px;
      height: 40px;
      display: flex;
      align-items: center;
      justify-content: center;
      background: rgba(10, 61, 47, 0.1);
      border-radius: 50%;
    }

    .contact-details {
      flex: 1;
      display: flex;
      flex-direction: column;
      justify-content: center;
    }

    .contact-item a {
      color: #0a3d2f;
      text-decoration: none;
      font-weight: bold;
      transition: color 0.3s;
      word-break: break-all;
      font-size: 0.9rem;
    }

    .contact-item a:hover {
      color: #051c15;
      text-decoration: underline;
    }

    .contact-label {
      display: block;
      font-size: 0.75rem;
      color: #666;
      margin-bottom: 4px;
      text-transform: uppercase;
      letter-spacing: 0.5px;
      font-weight: 600;
    }

    .contact-value {
      font-weight: 600;
      word-break: break-word;
      font-size: 0.9rem;
    }

    /* Additional Info Section */
    .additional-info {
      margin-top: 20px;
      padding: 15px;
      background: #f5f5f5;
      border-radius: 8px;
      text-align: center;
      border-left: 4px solid #0a3d2f;
    }

    .additional-info h3 {
      color: #0a3d2f;
      margin-bottom: 12px;
      font-size: 1.1rem;
    }

    .business-hours {
      display: inline-block;
      text-align: center;
    }

    .business-hours p {
      margin-bottom: 6px;
      font-size: 0.85rem;
      color: #555;
    }

    /* Button Design */
    .button-container {
      text-align: center;
      margin-top: 20px;
    }
    
    a.button {
      display: inline-block;
      padding: 10px 20px;
      background: linear-gradient(135deg, #0a3d2f, #1b725a);
      color: #ffffff;
      text-decoration: none;
      border-radius: 6px;
      font-weight: bold;
      transition: 0.3s;
      box-shadow: 0 4px 12px rgba(0,0,0,0.15);
      font-size: 0.9rem;
      border: none;
      cursor: pointer;
    }

    a.button:hover {
      background: linear-gradient(135deg, #1b725a, #0a3d2f);
      transform: translateY(-2px);
      box-shadow: 0 6px 15px rgba(0,0,0,0.2);
    }

    /* Footer */
    footer {
      background-color: #051c15;
      color: white;
      text-align: center;
      padding: 25px 20px;
      width: 100%;
    }
    
    .footer-content {
      max-width: 500px;
      margin: 0 auto;
    }

    .footer-content p {
      font-size: 0.85rem;
    }
    
    .footer-links {
      display: flex;
      justify-content: center;
      gap: 15px;
      margin-top: 12px;
      flex-wrap: wrap;
    }
    
    .footer-links a {
      color: white;
      text-decoration: none;
      transition: opacity 0.3s;
      font-size: 0.8rem;
    }
    
    .footer-links a:hover {
      opacity: 0.8;
    }

    /* Login Form Styles */
    .form-popup {
      display: none;
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: rgba(0, 0, 0, 0.8);
      z-index: 9999;
    }

    .form-popup.active {
      display: flex;
      justify-content: center;
      align-items: center;
    }

    .form-popup form {
      background: #fff;
      color: #222;
      padding: 20px;
      border-radius: 8px;
      width: 90%;
      max-width: 300px;
      box-shadow: 0 10px 25px rgba(0,0,0,0.2);
      text-align: center;
    }

    .form-popup h2 {
      text-align: center;
      margin-bottom: 15px;
      color: #133125;
      font-size: 1.3rem;
    }

    .form-popup input {
      width: 100%;
      padding: 8px 10px;
      margin: 6px 0;
      border: 1px solid #e0e0e0;
      border-radius: 6px;
      font-size: 14px;
      transition: border-color 0.3s;
    }

    .form-popup input:focus {
      border-color: #0a3d2f;
      outline: none;
    }

    .form-popup button {
      margin-top: 8px;
      padding: 8px;
      background: linear-gradient(135deg, #0a3d2f, #1b725a);
      color: white;
      border: none;
      cursor: pointer;
      width: 100%;
      font-weight: bold;
      border-radius: 6px;
      font-size: 14px;
      transition: all 0.3s;
    }

    .form-popup button:hover {
      background: linear-gradient(135deg, #1b725a, #0a3d2f);
    }

    .close-btn {
      margin-top: 8px;
      color: #ff4444;
      cursor: pointer;
      text-align: center;
      font-weight: bold;
      font-size: 0.85rem;
      transition: color 0.3s;
    }

    .close-btn:hover {
      color: #cc0000;
    }

    .error-message {
      color: #ff4444;
      text-align: center;
      margin-bottom: 8px;
      padding: 6px;
      background-color: #ffe6e6;
      border-radius: 4px;
      font-size: 0.8rem;
    }

    /* Responsive Design */
    @media (max-width: 768px) {
      .contact-grid {
        grid-template-columns: 1fr;
        gap: 10px;
      }
      
      .container {
        padding: 20px 15px;
        margin: 15px auto 20px auto;
      }
      
      header {
        padding: 50px 15px 25px;
      }
      
      h1 {
        font-size: 1.6rem;
      }

      .header-subtitle {
        font-size: 0.85rem;
      }

      h2 {
        font-size: 1.3rem;
      }

      .nav-links {
        display: flex;
      }
    }
    
    @media (max-width: 480px) {
      .container {
        margin: 10px auto 15px auto;
        padding: 18px 12px;
      }
      
      h1 {
        font-size: 1.4rem;
      }
      
      header {
        padding: 40px 12px 20px;
      }
      
      .contact-item {
        padding: 12px 10px;
        min-height: 90px;
      }
      
      .contact-icon {
        font-size: 1.3rem;
        width: 35px;
        height: 35px;
        margin-bottom: 6px;
      }
      
      .footer-links {
        flex-direction: column;
        gap: 6px;
      }

      .business-hours p {
        font-size: 0.8rem;
      }

      .nav-container {
        height: 55px;
      }

      .nav-links {
        display: none;
      }
    }
  </style>
</head>
<body>
  <!-- Navigation -->
  <nav>
    <div class="nav-container">
      <a href="home.php" class="logo">AR<span>Museum</span></a>
      
      <ul class="nav-links" id="navLinks">
        <li><a href="home.php">Home</a></li>
        <li><a href="content.php">Exhibit Events</a></li>
        <li><a href="about.php">About</a></li>
        <li><a href="contact.php" class="active">Contact Us</a></li>
        <li><a href="javascript:void(0)" onclick="openLogin()">Login</a></li>
      </ul>
    </div>
  </nav>

  <!-- ADMIN LOGIN POPUP -->
  <div class="form-popup" id="loginPopup">
    <form method="POST" action="admin_login_process.php">
      <h2>Login</h2>
      <?php if (isset($_GET['error'])): ?>
        <div class="error-message"><?php echo htmlspecialchars($_GET['error']); ?></div>
      <?php endif; ?>
      <input type="text" name="username" placeholder="Username" required>
      <input type="password" name="password" placeholder="Password" required>
      <button type="submit">Log In</button>
      <div class="close-btn" onclick="closeLogin()">Cancel</div>
    </form>
  </div>
  
  <header>
    <h1>Contact Us</h1>
    <p class="header-subtitle">Get in touch with the AR Museum Experience team</p>
  </header>

  <div class="container">
    <h2>Get in Touch</h2>
    <p class="intro-text">We'd love to hear from you! Reach out to us using the details below:</p>

    <div class="contact-grid">
      <div class="contact-item">
        <div class="contact-icon">📧</div>
        <div class="contact-details">
          <span class="contact-label">Email</span>
          <span class="contact-value"><a href="mailto:armuseumexperience@gmail.com">armuseumexperience@gmail.com</a></span>
        </div>
      </div>
      
      <div class="contact-item">
        <div class="contact-icon">📞</div>
        <div class="contact-details">
          <span class="contact-label">Phone</span>
          <span class="contact-value"><a href="tel:+1234567890">+1 234-567-890</a></span>
        </div>
      </div>
      
      <div class="contact-item">
        <div class="contact-icon">🌐</div>
        <div class="contact-details">
          <span class="contact-label">Website</span>
          <span class="contact-value"><a href="https://ar_museum.com" target="_blank">ar_museum.com</a></span>
        </div>
      </div>
      
      <div class="contact-item">
        <div class="contact-icon">📍</div>
        <div class="contact-details">
          <span class="contact-label">Address</span>
          <span class="contact-value">123 Museum Avenue<br>Cultural District</span>
        </div>
      </div>
    </div>

    <div class="additional-info">
      <h3>Business Hours</h3>
      <div class="business-hours">
        <p><strong>Monday - Friday:</strong> 9:00 AM - 6:00 PM</p>
        <p><strong>Saturday:</strong> 10:00 AM - 4:00 PM</p>
        <p><strong>Sunday:</strong> Closed</p>
      </div>
    </div>

    <div class="button-container">
      <a href="mailto:armuseumexperience@gmail.com" class="button">Send Us an Email</a>
    </div>
  </div>

  <footer>
    <div class="footer-content">
      <p>&copy; 2023 AR Museum Experience. All rights reserved.</p>
      <div class="footer-links">
        <a href="#">Privacy Policy</a>
        <a href="#">Terms of Service</a>
        <a href="#">Sitemap</a>
      </div>
    </div>
  </footer>

  <script>
    // Admin Login Functions
    function openLogin() {
      document.getElementById("loginPopup").classList.add("active");
    }

    function closeLogin() {
      document.getElementById("loginPopup").classList.remove("active");
    }

    // Close login form when clicking outside of it
    document.getElementById('loginPopup').addEventListener('click', function(e) {
      if (e.target === this) {
        closeLogin();
      }
    });

    // Close with Escape key
    document.addEventListener('keydown', function(e) {
      if (e.key === 'Escape') {
        closeLogin();
      }
    });
  </script>
</body>
</html>