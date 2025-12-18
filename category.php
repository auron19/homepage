<!DOCTYPE html>
<html lang="tl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background-color: #091a0cff;
            color: #333333;
            line-height: 1.6;
            padding: 20px;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
        }
        
        .category-title {
            text-align: center;
            margin-bottom: 30px;
            color: #ffffffff;
            font-size: 1.8rem;
        }
        
        .cards-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
            margin-top: 20px;
        }
        
        .card {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            border: 2px solid #20cc5cff;
        }
        
        .card:hover {
            transform: translateY(-10px);
            box-shadow: 0 12px 20px rgba(0,0,0,0.15);
        }
        
        .card-img {
            height: 200px;
            width: 100%;
            background-color: #0c140cff;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            border-bottom: 2px solid #1a472a;
        }
        
        .card-img img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }
        
        .card:hover .card-img img {
            transform: scale(1.05);
        }
        
        .card-content {
            padding: 20px;
        }
        
        .card-title {
            font-size: 1.5rem;
            margin-bottom: 10px;
            color: #1a472a;
        }
        
        .card-description {
            color: #555;
            margin-bottom: 15px;
        }
        
        .card-link {
            display: inline-block;
            color: #2e8b57;
            text-decoration: none;
            font-weight: bold;
            transition: color 0.3s;
            padding: 5px 0;
        }
        
        .card-link:hover {
            color: #1a472a;
            text-decoration: underline;
        }
        
        .footer {
            text-align: center;
            margin-top: 50px;
            padding: 20px;
            color: #f3f5f3ff;
            border-top: 1px solid #e0e0e0;
        }
        
        @media (max-width: 768px) {
            .cards-container {
                grid-template-columns: 1fr;
            }
            
            .page-title {
                font-size: 2rem;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <h1 class="category-title">Museo ni Manuel L. Quezon</h1>
        
        <div class="cards-container">
            <div class="card">
                <div class="card-img">
                    <img src="assets/gamit.jpg" alt="Manuel L. Quezon Portrait">
                </div>
                <div class="card-content">
                    <h3 class="card-title">Personal na Gamit</h3>
                    <p class="card-description">Ang mga personal na kagamitan ni Pangulong Quezon kabilang ang kanyang mga paboritong aklat, panulat, at iba pang bagay na nagpapakita ng kanyang pang-araw-araw na buhay at personal na interes.</p>
                    <a href="home.php" class="card-link">Alamin pa →</a>
                </div>
            </div>
            
            <div class="card">
                <div class="card-img">
                    <img src="assets/docu.jpg" alt="Quezon signing the 1935 Constitution">
                </div>
                <div class="card-content">
                    <h3 class="card-title">Mga Makasaysayang Dokumento</h3>
                    <p class="card-description">Koleksyon ng mga orihinal na dokumento, liham, at proklamasyon na may kinalaman sa kanyang pamumuno at pagbuo ng Komonwelt ng Pilipinas. Kasama rito ang kanyang mga talumpati at mahahalagang desisyon.</p>
                    <a href="home.php" class="card-link">Alamin pa →</a>
                </div>
            </div>
            
            <div class="card">
                <div class="card-img">
                    <img src="assets/family.jpg" alt="Quezon with his family">
                </div>
                <div class="card-content">
                    <h3 class="card-title">Pamilya at Buhay Pampubliko</h3>
                    <p class="card-description">Mga retrato at memorabilia na nagpapakita ng buhay pampamilya ni Quezon at ang kanyang mga mahahalagang sandali bilang pangulo ng Komonwelt ng Pilipinas.</p>
                    <a href="home.php" class="card-link">Alamin pa →</a>
                </div>
            </div>
        </div>
        
        <div class="footer">
            <p>© 2023 Museo ni Manuel L. Quezon. Lahat ng karapatan ay nakalaan.</p>
        </div>
    </div>
</body>
<?php include 'nav.php'; ?>
</html>