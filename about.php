<?php include 'nav.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>About - AR Museum</title>
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    body {
      background-color: #163019ff;
      color: #2c5530;
      line-height: 1.6;
    }

   

    /* Main Content */
    .main-content {
      max-width: 1000px;
      margin: 80px auto;
      padding: 0 30px;
    }

    header {
      text-align: center;
      margin-bottom: 70px;
    }

    header h1 {
      font-size: 3.5rem;
      color: #f8f8f8ff;
      margin-bottom: 15px;
      font-weight: 700;
    }

    .header-line {
      width: 80px;
      height: 4px;
      background: #4a7c59;
      margin: 0 auto;
      border-radius: 2px;
    }

    .content-grid {
      display: grid;
      gap: 40px;
    }

    .content-card {
      background: #f8f9fa;
      padding: 50px;
      border-radius: 15px;
      box-shadow: 0 5px 20px rgba(0,0,0,0.08);
      border: 1px solid #e9ecef;
      transition: transform 0.3s ease;
    }

    .content-card:hover {
      transform: translateY(-5px);
    }

    h2 {
      color: #2c5530;
      font-size: 2.2rem;
      margin-bottom: 25px;
      font-weight: 600;
    }

    p {
      font-size: 1.2rem;
      line-height: 1.8;
      color: #495057;
    }

    /* Footer */
    footer {
      background-color: #040c05ff;
      padding: 40px 0;
      margin-top: 100px;
    }

    .footer-content {
      max-width: 1000px;
      margin: 0 auto;
      text-align: center;
      padding: 0 30px;
    }

    .footer-links {
      display: flex;
      justify-content: center;
      gap: 50px;
      margin: 25px 0;
    }

    .footer-links a {
      color: #ffffff;
      text-decoration: none;
      font-size: 1.1rem;
      transition: color 0.3s ease;
    }

    .footer-links a:hover {
      color: #a8d5ba;
    }

    .copyright {
      color: #e9ecef;
      font-size: 1rem;
      margin-top: 10px;
    }

    /* Responsive */
    @media (max-width: 768px) {
      .nav-container {
        flex-direction: column;
        gap: 20px;
      }
      
      .nav-links {
        gap: 20px;
      }
      
      header h1 {
        font-size: 2.5rem;
      }
      
      .content-card {
        padding: 30px 25px;
      }
      
      .footer-links {
        flex-direction: column;
        gap: 15px;
      }
    }
  </style>
</head>
<body>
  

  <div class="main-content">
    <header>
      <h1>About Us</h1>
      <div class="header-line"></div>
    </header>

    <div class="content-grid">
      <div class="content-card">
        <h2>Our AR Museum Experience</h2>
        <p>
          Welcome to AR Museum - a new kind of museum experience, where art, history, and culture come alive through the power of Augmented Reality.
          We're here to make exploration easy, fun, and totally accessible. No long lines, no dusty displays - just a world of fascinating exhibits right at your fingertips. Whether you're viewing ancient artifacts, modern masterpieces, or immersive scenes from the past, our AR technology helps bring every piece to life in a whole new way.
        </p>
      </div>

      <div class="content-card">
        <h2>Our Vision</h2>
        <p>
          Our mission is simple: to make learning and discovery engaging for everyone, everywhere. Whether you're a student, an educator, or just curious, you can explore our museum anytime, from anywhere in the world.
          So go ahead - step into the story, get inspired, and discover something new. We're so glad you're here.
        </p>
      </div>
    </div>
  </div>

  <footer>
    <div class="footer-content">
      <div class="copyright">© 2023 AR Museum Experience. All rights reserved.</div>
      <div class="footer-links">
        <a href="#">Privacy Policy</a>
        <a href="#">Terms of Service</a>
        <a href="#">Sitemap</a>
      </div>
    </div>
  </footer>
</body>
</html>