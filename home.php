<?php include 'nav.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>AR Museum | Home</title>
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Segoe UI', sans-serif;
    }

    body {
      background-color: #000000ff;
      color: white;
      background-image: url('assets/green.jpg');
      background-size: cover;
      background-position: center;
      background-repeat: repeat;
      padding-top: 60px;
    }

    /* Header Styles */
    header {
      text-align: center;
      padding: 100px 20px 80px;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      min-height: 80vh;
    }

    header h1 {
      font-size: 4rem;
      margin-bottom: 20px;
      color: white;
      text-shadow: 0 4px 15px rgba(0,0,0,0.5);
      background: linear-gradient(135deg, #ffffff, #fefefeff);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
    }

    header p {
      font-size: 1.8rem;
      background: linear-gradient(90deg, #ffffffff, #00ff0dff);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      margin-bottom: 40px;
      max-width: 800px;
      line-height: 1.4;
    }

    .register-btn {
      display: inline-block;
      margin-top: 30px;
      background: linear-gradient(135deg, #0a3d2f, #1b725a);
      color: white;
      padding: 20px 40px;
      border-radius: 35px;
      font-weight: bold;
      text-decoration: none;
      outline: none;
      border: none;
      font-size: 1.2rem;
      transition: all 0.3s ease;
      cursor: pointer;
      box-shadow: 0 8px 25px rgba(0,0,0,0.3);
    }

    .register-btn:hover {
      background: linear-gradient(135deg, #1b725a, #0a3d2f);
      transform: translateY(-5px);
      box-shadow: 0 12px 30px rgba(0,0,0,0.4);
    }

    /* Manuel L. Quezon Section */
    .quezon-section {
      padding: 120px 20px;
      background: linear-gradient(135deg, rgba(10, 61, 47, 0.95), rgba(5, 28, 21, 0.95));
      position: relative;
      overflow: hidden;
    }

    .quezon-container {
      max-width: 1200px;
      margin: 0 auto;
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 80px;
      align-items: center;
    }

    .quezon-image {
      position: relative;
      border-radius: 25px;
      overflow: hidden;
      box-shadow: 0 25px 50px rgba(0,0,0,0.5);
      transform: translateX(-100px);
      opacity: 0;
      transition: all 1s ease;
    }

    .quezon-image.visible {
      transform: translateX(0);
      opacity: 1;
    }

    .quezon-image img {
      width: 100%;
      height: 600px;
      object-fit: cover;
      display: block;
      transition: transform 0.8s ease;
    }

    .quezon-image:hover img {
      transform: scale(1.05);
    }

    .quezon-content {
      transform: translateX(100px);
      opacity: 0;
      transition: all 1s ease 0.3s;
    }

    .quezon-content.visible {
      transform: translateX(0);
      opacity: 1;
    }

    .section-tag {
      display: inline-block;
      background: linear-gradient(135deg, #4CAF50, #2E7D32);
      color: white;
      padding: 8px 20px;
      border-radius: 20px;
      font-size: 0.9rem;
      font-weight: 600;
      margin-bottom: 20px;
      text-transform: uppercase;
      letter-spacing: 1px;
    }

    .quezon-title {
      font-size: 3.2rem;
      margin-bottom: 25px;
      color: #ffffff;
      line-height: 1.1;
      text-shadow: 0 2px 10px rgba(0,0,0,0.5);
      background: linear-gradient(135deg, #ffffff, #4CAF50);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
    }

    .quezon-subtitle {
      font-size: 1.4rem;
      color: #4CAF50;
      margin-bottom: 35px;
      font-weight: 500;
      line-height: 1.4;
    }

    .quezon-description {
      font-size: 1.15rem;
      line-height: 1.8;
      color: #e0e0e0;
      margin-bottom: 40px;
      text-align: justify;
    }

    .quezon-highlights {
      display: flex;
      flex-direction: column;
      gap: 25px;
    }

    .highlight-item {
      display: flex;
      align-items: flex-start;
      gap: 20px;
      padding: 25px;
      background: rgba(255, 255, 255, 0.08);
      border-radius: 15px;
      border-left: 5px solid #4CAF50;
      backdrop-filter: blur(15px);
      transition: all 0.4s ease;
      transform: translateY(20px);
      opacity: 0;
    }

    .highlight-item.visible {
      transform: translateY(0);
      opacity: 1;
    }

    .highlight-item:hover {
      transform: translateX(10px);
      background: rgba(255, 255, 255, 0.12);
    }

    .highlight-icon {
      font-size: 2rem;
      color: #4CAF50;
      margin-top: 5px;
      min-width: 50px;
      text-align: center;
    }

    .highlight-content h4 {
      color: #4CAF50;
      margin-bottom: 10px;
      font-size: 1.3rem;
      font-weight: 600;
    }

    .highlight-content p {
      color: #cccccc;
      line-height: 1.6;
      font-size: 1rem;
    }

    /* AR Technology Section */
    .ar-section {
      padding: 120px 20px;
      background: linear-gradient(135deg, rgba(5, 28, 21, 0.95), rgba(10, 61, 47, 0.95));
      position: relative;
      overflow: hidden;
    }

    .ar-container {
      max-width: 1200px;
      margin: 0 auto;
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 80px;
      align-items: center;
    }

    .ar-content {
      transform: translateX(-100px);
      opacity: 0;
      transition: all 1s ease;
    }

    .ar-content.visible {
      transform: translateX(0);
      opacity: 1;
    }

    .ar-title {
      font-size: 3.2rem;
      margin-bottom: 25px;
      color: #ffffff;
      line-height: 1.1;
      text-shadow: 0 2px 10px rgba(0,0,0,0.5);
      background: linear-gradient(135deg, #ffffff, #4CAF50);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
    }

    .ar-subtitle {
      font-size: 1.4rem;
      color: #4CAF50;
      margin-bottom: 35px;
      font-weight: 500;
      line-height: 1.4;
    }

    .ar-description {
      font-size: 1.15rem;
      line-height: 1.8;
      color: #e0e0e0;
      margin-bottom: 40px;
      text-align: justify;
    }

    .ar-features {
      display: flex;
      flex-direction: column;
      gap: 25px;
    }

    .feature-item {
      display: flex;
      align-items: flex-start;
      gap: 20px;
      padding: 25px;
      background: rgba(255, 255, 255, 0.08);
      border-radius: 15px;
      border-left: 5px solid #4CAF50;
      backdrop-filter: blur(15px);
      transition: all 0.4s ease;
      transform: translateY(20px);
      opacity: 0;
    }

    .feature-item.visible {
      transform: translateY(0);
      opacity: 1;
    }

    .feature-item:hover {
      transform: translateX(10px);
      background: rgba(255, 255, 255, 0.12);
    }

    .feature-icon {
      font-size: 2rem;
      color: #4CAF50;
      margin-top: 5px;
      min-width: 50px;
      text-align: center;
    }

    .feature-content h4 {
      color: #4CAF50;
      margin-bottom: 10px;
      font-size: 1.3rem;
      font-weight: 600;
    }

    .feature-content p {
      color: #cccccc;
      line-height: 1.6;
      font-size: 1rem;
    }

    .ar-image {
      position: relative;
      border-radius: 25px;
      overflow: hidden;
      box-shadow: 0 25px 50px rgba(0,0,0,0.5);
      transform: translateX(100px);
      opacity: 0;
      transition: all 1s ease 0.3s;
    }

    .ar-image.visible {
      transform: translateX(0);
      opacity: 1;
    }

    .ar-image img {
      width: 100%;
      height: 600px;
      object-fit: cover;
      display: block;
      transition: transform 0.8s ease;
    }

    .ar-image:hover img {
      transform: scale(1.05);
    }

    /* Form Popups */
    .form-popup {
      display: none;
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: rgba(0, 0, 0, 0.9);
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
      padding: 40px;
      border-radius: 20px;
      width: 90%;
      max-width: 450px;
      box-shadow: 0 20px 60px rgba(0,0,0,0.3);
    }

    .form-popup h2 {
      text-align: center;
      margin-bottom: 25px;
      color: #133125;
      font-size: 2rem;
    }

    .form-popup h5 {
      text-align: left;
      color: #4b5250ff;
      margin-bottom: 10px;
    }

    .form-popup input,
    .form-popup textarea {
      width: 100%;
      padding: 15px;
      margin: 12px 0;
      border: 2px solid #e0e0e0;
      border-radius: 10px;
      font-size: 16px;
      transition: border-color 0.3s ease;
    }

    .form-popup input:focus,
    .form-popup textarea:focus {
      border-color: #4CAF50;
      outline: none;
    }

    .form-popup button {
      margin-top: 15px;
      padding: 15px;
      background: linear-gradient(135deg, #0a3d2f, #1b725a);
      color: white;
      border: none;
      cursor: pointer;
      width: 100%;
      font-weight: bold;
      border-radius: 10px;
      transition: all 0.3s ease;
      font-size: 1.1rem;
    }

    .form-popup button:hover {
      background: linear-gradient(135deg, #1b725a, #0a3d2f);
      transform: translateY(-2px);
    }

    .close-btn {
      margin-top: 15px;
      color: #ff4444;
      cursor: pointer;
      text-align: center;
      font-weight: bold;
      transition: color 0.3s ease;
    }

    .close-btn:hover {
      color: #cc0000;
    }

    .privacy-text {
      font-size: 14px;
      text-align: justify;
      line-height: 1.6;
      max-height: 350px;
      overflow-y: auto;
      padding-right: 15px;
      color: #333;
    }

    .error-message {
      color: #ff4444;
      text-align: center;
      margin-bottom: 15px;
      font-size: 14px;
      padding: 10px;
      background: #ffe6e6;
      border-radius: 5px;
    }

    /* Footer */
    footer {
      background: linear-gradient(135deg, #051c15, #0a3d2f);
      color: white;
      text-align: center;
      padding: 50px 20px;
    }

    .footer-content {
      max-width: 600px;
      margin: 0 auto;
    }

    .footer-content p {
      font-size: 1.1rem;
      margin-bottom: 20px;
    }

    .footer-links {
      display: flex;
      justify-content: center;
      gap: 25px;
      margin-top: 25px;
      flex-wrap: wrap;
    }

    .footer-links a {
      color: #4CAF50;
      text-decoration: none;
      transition: color 0.3s ease;
      font-weight: 500;
    }

    .footer-links a:hover {
      color: #ffffff;
    }

    /* Responsive Design */
    @media (max-width: 968px) {
      .quezon-container,
      .ar-container {
        grid-template-columns: 1fr;
        gap: 50px;
      }

      .quezon-image,
      .ar-image {
        order: 2;
        transform: translateY(100px);
      }

      .quezon-content,
      .ar-content {
        order: 1;
        transform: translateY(-100px);
      }

      .quezon-image.visible,
      .ar-image.visible,
      .quezon-content.visible,
      .ar-content.visible {
        transform: translateY(0);
      }

      .quezon-image img,
      .ar-image img {
        height: 450px;
      }
    }

    @media (max-width: 768px) {
      header h1 {
        font-size: 3rem;
      }
      
      header p {
        font-size: 1.4rem;
      }

      .quezon-title,
      .ar-title {
        font-size: 2.5rem;
      }

      .quezon-image img,
      .ar-image img {
        height: 400px;
      }
    }

    @media (max-width: 480px) {
      header {
        padding: 80px 15px 60px;
      }
      
      header h1 {
        font-size: 2.2rem;
      }
      
      header p {
        font-size: 1.2rem;
      }

      .quezon-section,
      .ar-section {
        padding: 80px 15px;
      }

      .quezon-title,
      .ar-title {
        font-size: 2rem;
      }

      .quezon-image img,
      .ar-image img {
        height: 300px;
      }

      .highlight-item,
      .feature-item {
        padding: 20px;
      }

      .register-btn {
        padding: 18px 35px;
        font-size: 1.1rem;
      }
    }
  </style>
</head>
<body>
  <!-- Header Section -->
  <header>
    <h1>Welcome to the AR Museum</h1>
    <p>Experience History Through Immersive Augmented Reality Technology</p>
    <button class="register-btn" onclick="openForm()">Register Your Visit</button>
  </header>

  <!-- Manuel L. Quezon Section -->
  <section class="quezon-section" id="quezon-section">
    <div class="quezon-container">
      <div class="quezon-image">
        <img src="Content/manuel2.png" alt="Manuel L. Quezon - Philippine President">
      </div>
      
      <div class="quezon-content">
        <span class="section-tag">Historical Figure</span>
        <h2 class="quezon-title">Manuel L. Quezon</h2>
        <p class="quezon-subtitle">The Visionary Leader Who Shaped Modern Philippines</p>
        
        <p class="quezon-description">
          Manuel L. Quezon, the second President of the Philippines and the first President of the Commonwealth, 
          was a transformative statesman who laid the foundation for the nation's independence. His leadership 
          during the Commonwealth era marked a pivotal period in Philippine history, bridging the gap between 
          American colonial rule and full sovereignty. Quezon's legacy continues to influence Philippine politics 
          and governance to this day.
        </p>
        
        <div class="quezon-highlights">
          <div class="highlight-item">
            <div class="highlight-icon">🏛️</div>
            <div class="highlight-content">
              <h4>Political Pioneer</h4>
              <p>First Filipino Senate President and principal advocate for Philippine independence from American rule</p>
            </div>
          </div>
          
          <div class="highlight-item">
            <div class="highlight-icon">🇵🇭</div>
            <div class="highlight-content">
              <h4>Commonwealth Architect</h4>
              <p>Led the transition government that prepared the Philippines for full independence and self-governance</p>
            </div>
          </div>
          
          <div class="highlight-item">
            <div class="highlight-icon">🗣️</div>
            <div class="highlight-content">
              <h4>Cultural Champion</h4>
              <p>Promoted national identity through the adoption of Filipino as the national language and cultural preservation</p>
            </div>
          </div>
          
          <div class="highlight-item">
            <div class="highlight-icon">⚖️</div>
            <div class="highlight-content">
              <h4>Social Reformer</h4>
              <p>Implemented progressive policies including labor rights, women's suffrage, and social justice programs</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- AR Technology Section -->
  <section class="ar-section" id="ar-section">
    <div class="ar-container">
      <div class="ar-content">
        <span class="section-tag">Technology</span>
        <h2 class="ar-title">Augmented Reality Experience</h2>
        <p class="ar-subtitle">Bringing History to Life Through Cutting-Edge Technology</p>
        
        <p class="ar-description">
          Our Augmented Reality system transforms traditional museum visits into immersive educational experiences. 
          By overlaying digital information onto real-world exhibits, we create interactive learning environments 
          that engage visitors of all ages. Experience historical events, explore artifacts in 3D, and interact with 
          historical figures through our state-of-the-art AR technology.
        </p>
        
        <div class="ar-features">
          <div class="feature-item">
            <div class="feature-icon">📱</div>
            <div class="feature-content">
              <h4>Interactive Exhibits</h4>
              <p>Touch, rotate, and explore historical artifacts in 3D with detailed information overlays</p>
            </div>
          </div>
          
          <div class="feature-item">
            <div class="feature-icon">🎭</div>
            <div class="feature-content">
              <h4>Historical Reenactments</h4>
              <p>Witness key historical moments through immersive AR reenactments and simulations</p>
            </div>
          </div>
          
          <div class="feature-item">
            <div class="feature-icon">🔍</div>
            <div class="feature-content">
              <h4>Detailed Analysis</h4>
              <p>Examine artifacts with microscopic precision and access comprehensive historical context</p>
            </div>
          </div>
          
          <div class="feature-item">
            <div class="feature-icon">🌐</div>
            <div class="feature-content">
              <h4>Multi-language Support</h4>
              <p>Access content in multiple languages with real-time translation and cultural context</p>
            </div>
          </div>
        </div>
      </div>

      <div class="ar-image">
        <img src="Content/vr.png" alt="Augmented Reality Museum Experience">
      </div>
    </div>
  </section>

  <!-- Privacy Popup -->
  <div class="form-popup" id="privacyPopup">
    <form>
      <h2>Data Privacy Agreement</h2>
      <div class="privacy-text">
        <p>
          The <strong>Data Privacy Act of 2012</strong> is a comprehensive law designed to protect
          the privacy rights of individuals by regulating the collection,
          processing, storage, and disposal of personal data. It ensures that
          organizations and individuals handling personal information comply with
          strict security measures while promoting the responsible use of data to
          support innovation and economic growth.
        </p>
        <p>
          Additionally, the law aligns the Philippines with international data
          protection standards through the National Privacy Commission, which
          oversees compliance, investigates data breaches, and enforces penalties
          for violations to uphold the integrity and confidentiality of personal
          information.
        </p>
        <p>
          I have read and fully understood this consent form and I agree to
          participate in this study. I also understand that I will be receiving a
          copy of this consent form. I voluntarily choose to participate, but I
          understand that my consent does not take away any legal rights in the
          case of negligence or other legal faults of anyone involved in this
          research study. I further understand that nothing in this consent form
          is intended to replace any applicable laws.
        </p>
        <p>
          By checking the<strong>"I Agree"</strong>, button, you confirm that (1) you have reviewed
          the information above, and (2) you voluntarily consent to engage in this
          study.
        </p>
      </div>
      <button type="button" onclick="agreePrivacy()">I Agree</button>
      <div class="close-btn" onclick="closePrivacy()">Cancel</div>
    </form>
  </div>

  <!-- Registration Form -->
  <div class="form-popup" id="formPopup">
    <form action="submit.php" method="POST">
      <h2>Register Your Visit</h2>
      <input type="text" name="fullname" placeholder="Full Name" required>
      <input type="text" name="contact" placeholder="Contact Number" required>
      <h5>Optional:</h5>
      <input type="text" name="school" placeholder="School">
      <div style="display: flex; gap: 10px; margin: 10px 0;">
        <input type="date" name="visit_date" required style="flex: 1;">
        <input type="time" name="visit_time" required style="flex: 1;">
      </div>
      <textarea name="purpose" rows="3" placeholder="Purpose of Visit" required></textarea>
      <button type="submit">Submit</button>
      <div class="close-btn" onclick="closeForm()">Cancel</div>
    </form>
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
    // Form handling functions
    function openForm() {
      document.getElementById("privacyPopup").classList.add("active");
    }

    function closePrivacy() {
      document.getElementById("privacyPopup").classList.remove("active");
    }

    function agreePrivacy() {
      document.getElementById("privacyPopup").classList.remove("active");
      document.getElementById("formPopup").classList.add("active");
    }

    function closeForm() {
      document.getElementById("formPopup").classList.remove("active");
    }

    // Admin Login Functions
    function openLogin() {
      document.getElementById("loginPopup").classList.add("active");
    }

    function closeLogin() {
      document.getElementById("loginPopup").classList.remove("active");
    }

    // Close forms when clicking outside
    document.querySelectorAll('.form-popup').forEach(popup => {
      popup.addEventListener('click', function(e) {
        if (e.target === this) {
          this.classList.remove('active');
        }
      });
    });

    // Close with Escape key
    document.addEventListener('keydown', function(e) {
      if (e.key === 'Escape') {
        document.querySelectorAll('.form-popup').forEach(popup => {
          popup.classList.remove('active');
        });
      }
    });

    // Scroll animation function
    function checkScroll() {
      const quezonSection = document.getElementById('quezon-section');
      const arSection = document.getElementById('ar-section');
      
      const quezonImage = document.querySelector('.quezon-image');
      const quezonContent = document.querySelector('.quezon-content');
      const highlights = document.querySelectorAll('.highlight-item');
      
      const arContent = document.querySelector('.ar-content');
      const arImage = document.querySelector('.ar-image');
      const features = document.querySelectorAll('.feature-item');
      
      // Quezon section animations
      if (quezonSection.getBoundingClientRect().top < window.innerHeight * 0.75) {
        quezonImage.classList.add('visible');
        quezonContent.classList.add('visible');
        
        highlights.forEach((item, index) => {
          setTimeout(() => {
            item.classList.add('visible');
          }, index * 200);
        });
      }
      
      // AR section animations
      if (arSection.getBoundingClientRect().top < window.innerHeight * 0.75) {
        arContent.classList.add('visible');
        arImage.classList.add('visible');
        
        features.forEach((item, index) => {
          setTimeout(() => {
            item.classList.add('visible');
          }, index * 200);
        });
      }
    }

    // Check scroll position on load and scroll
    window.addEventListener('load', checkScroll);
    window.addEventListener('scroll', checkScroll);
  </script>
</body>
</html>