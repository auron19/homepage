<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>AR Museum</title>
  <style>
    /* Your existing CSS styles remain the same */
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Segoe UI', sans-serif;
    }

    nav {
      background: linear-gradient(135deg, #051c15, #0a3d2f);
      padding: 0 15px;
      box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      z-index: 1000;
    }
    
    .nav-container {
      max-width: 1200px;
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
      white-space: nowrap;
    }
    
    .logo span {
      color: #4CAF50;
    }
    
    .nav-links {
      display: flex;
      list-style: none;
      align-items: center;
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
      white-space: nowrap;
      padding: 8px 5px;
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

    .mobile-menu-btn {
      display: none;
      background: none;
      border: none;
      color: white;
      font-size: 1.5rem;
      cursor: pointer;
      padding: 5px;
    }

    .form-popup {
      display: none;
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: rgba(0, 0, 0, 0.8);
      z-index: 9999;
      padding: 20px;
    }

    .form-popup.active {
      display: flex;
      justify-content: center;
      align-items: center;
    }

    .form-popup form {
      background: #fff;
      color: #222;
      padding: 25px;
      border-radius: 12px;
      width: 100%;
      max-width: 350px;
      box-shadow: 0 10px 25px rgba(0,0,0,0.3);
    }

    .form-popup h2 {
      text-align: center;
      margin-bottom: 20px;
      color: #133125;
      font-size: 1.4rem;
    }

    .form-popup input {
      width: 100%;
      padding: 12px;
      margin: 8px 0;
      border: 1px solid #ddd;
      border-radius: 6px;
      font-size: 16px;
      box-sizing: border-box;
    }

    .form-popup button {
      margin-top: 15px;
      padding: 12px;
      background: linear-gradient(135deg, #0a3d2f, #1b725a);
      color: white;
      border: none;
      cursor: pointer;
      width: 100%;
      font-weight: bold;
      border-radius: 6px;
      font-size: 16px;
      transition: all 0.3s;
    }

    .form-popup button:hover {
      background: linear-gradient(135deg, #1b725a, #0a3d2f);
    }

    .close-btn {
      margin-top: 10px;
      color: #ff4444;
      cursor: pointer;
      text-align: center;
      font-weight: bold;
      font-size: 14px;
      padding: 8px;
    }

    .error-message {
      color: #ff4444;
      text-align: center;
      margin-bottom: 15px;
      padding: 10px;
      background-color: #ffe6e6;
      border-radius: 6px;
      font-size: 14px;
    }

    /* MOBILE RESPONSIVE STYLES */
    @media (max-width: 768px) {
      .nav-container {
        height: 55px;
        padding: 0 10px;
      }
      
      .logo {
        font-size: 1.2rem;
      }
      
      .mobile-menu-btn {
        display: block;
      }
      
      .nav-links {
        position: fixed;
        top: 55px;
        left: 0;
        width: 100%;
        background: linear-gradient(135deg, #051c15, #0a3d2f);
        flex-direction: column;
        align-items: center;
        padding: 20px 0;
        box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        transform: translateY(-100%);
        opacity: 0;
        transition: all 0.3s ease;
        z-index: 999;
      }
      
      .nav-links.active {
        transform: translateY(0);
        opacity: 1;
      }
      
      .nav-links li {
        margin: 10px 0;
        width: 100%;
        text-align: center;
      }
      
      .nav-links a {
        display: block;
        padding: 12px 20px;
        font-size: 16px;
        border-bottom: 1px solid rgba(255,255,255,0.1);
      }
      
      .nav-links a:last-child {
        border-bottom: none;
      }
      
      .nav-links a.active::after {
        display: none;
      }
      
      .nav-links a.active {
        background-color: rgba(168, 230, 163, 0.1);
        border-radius: 6px;
        margin: 0 20px;
      }
    }

    body {
      padding-top: 60px;
    }

    @media (max-width: 768px) {
      body {
        padding-top: 55px;
      }
    }
  </style>
</head>
<body>
  <!-- Navigation -->
  <nav>
    <div class="nav-container">
      <a href="home.php" class="logo">AR<span>Museum</span></a>
      
      <button class="mobile-menu-btn" id="mobileMenuBtn">☰</button>
      
      <ul class="nav-links" id="navLinks">
        <li><a href="category.php">Exhibit Events</a></li>
        <li><a href="about.php">About</a></li>
        <li><a href="contact.php">Contact Us</a></li>
        <li><a href="javascript:void(0)" onclick="openLogin()">Login</a></li>
      </ul>
    </div>
  </nav>

  <!-- ADMIN LOGIN POPUP - UPDATED WITH AUTOFILL PREVENTION -->
  <div class="form-popup" id="loginPopup">
    <form method="POST" action="admin_login_process.php" autocomplete="off">
      <h2>Login</h2>
      <?php if (isset($_GET['error'])): ?>
        <div class="error-message"><?php echo htmlspecialchars($_GET['error']); ?></div>
      <?php endif; ?>
      
      <!-- Username field with autocomplete prevention -->
      <input 
        type="text" 
        name="username" 
        placeholder="Username" 
        required 
        autocomplete="new-username"
        id="login-username"
      >
      
      <!-- Password field with autocomplete prevention -->
      <input 
        type="password" 
        name="password" 
        placeholder="Password" 
        required 
        autocomplete="new-password"
        id="login-password"
      >
      
      <button type="submit">Log In</button>
      <div class="close-btn" onclick="closeLogin()">Cancel</div>
    </form>
  </div>

  <script>
    // Mobile Menu Toggle - FIXED VERSION
    const mobileMenuBtn = document.getElementById('mobileMenuBtn');
    const navLinks = document.getElementById('navLinks');

    if (mobileMenuBtn && navLinks) {
      mobileMenuBtn.addEventListener('click', function(e) {
        e.stopPropagation(); // Prevent event bubbling
        navLinks.classList.toggle('active');
      });

      // Close mobile menu when clicking on a link
      document.querySelectorAll('.nav-links a').forEach(link => {
        link.addEventListener('click', function(e) {
          // Only close menu if it's NOT the login link
          if (!this.onclick || this.onclick.toString().indexOf('openLogin') === -1) {
            navLinks.classList.remove('active');
          }
        });
      });

      // Close mobile menu when clicking outside
      document.addEventListener('click', function(e) {
        if (navLinks.classList.contains('active') && 
            !navLinks.contains(e.target) && 
            !mobileMenuBtn.contains(e.target)) {
          navLinks.classList.remove('active');
        }
      });

      // Prevent menu from closing when clicking inside it
      navLinks.addEventListener('click', function(e) {
        e.stopPropagation();
      });
    }

    // Navigation Functions
    function openLogin() {
      document.getElementById("loginPopup").classList.add("active");
      // Close mobile menu if open
      if (navLinks) {
        navLinks.classList.remove('active');
      }
      
      // Clear any autofilled values when opening login
      setTimeout(() => {
        const usernameField = document.getElementById('login-username');
        const passwordField = document.getElementById('login-password');
        
        if (usernameField) usernameField.value = '';
        if (passwordField) passwordField.value = '';
      }, 100);
    }

    function closeLogin() {
      document.getElementById("loginPopup").classList.remove("active");
    }

    // Clear form fields when popup is closed
    document.getElementById('loginPopup').addEventListener('click', function(e) {
      if (e.target === this) {
        const usernameField = document.getElementById('login-username');
        const passwordField = document.getElementById('login-password');
        
        if (usernameField) usernameField.value = '';
        if (passwordField) passwordField.value = '';
        
        closeLogin();
      }
    });

    // Close with Escape key
    document.addEventListener('keydown', function(e) {
      if (e.key === 'Escape') {
        const loginPopup = document.getElementById('loginPopup');
        if (loginPopup && loginPopup.classList.contains('active')) {
          const usernameField = document.getElementById('login-username');
          const passwordField = document.getElementById('login-password');
          
          if (usernameField) usernameField.value = '';
          if (passwordField) passwordField.value = '';
          
          closeLogin();
        }
        // Also close mobile menu
        if (navLinks) {
          navLinks.classList.remove('active');
        }
      }
    });

    // Additional prevention: Clear fields on page load
    document.addEventListener('DOMContentLoaded', function() {
      const usernameField = document.getElementById('login-username');
      const passwordField = document.getElementById('login-password');
      
      if (usernameField) usernameField.value = '';
      if (passwordField) passwordField.value = '';
    });
  </script>
</body>
</html>