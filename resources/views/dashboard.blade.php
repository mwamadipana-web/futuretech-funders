<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FutureTech Funders - Dashboard</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #000;
            color: white;
            overflow-x: hidden;
        }

        .hero-section {
            position: relative;
            height: 100vh;
            background: linear-gradient(rgba(0,0,0,0.3), rgba(0,0,0,0.3)),
                        url('https://images.unsplash.com/photo-1552519507-da3b142c6e3d?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2070&q=80');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
        }

        .nav-bar {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            background: rgba(0,0,0,0.8);
            backdrop-filter: blur(10px);
            padding: 20px 40px;
            z-index: 1000;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            font-size: 24px;
            font-weight: bold;
            color: white;
        }

        .nav-links {
            display: flex;
            gap: 40px;
            list-style: none;
        }

        .nav-links a {
            color: white;
            text-decoration: none;
            font-weight: 500;
            transition: color 0.3s ease;
        }

        .nav-links a:hover {
            color: #e31e24;
        }

        .nav-links a.active {
            color: #e31e24;
            border-bottom: 2px solid #e31e24;
            padding-bottom: 5px;
        }

        .right-nav {
            display: flex;
            gap: 30px;
        }

        .content-panel {
            position: absolute;
            right: 0;
            top: 50%;
            transform: translateY(-50%);
            background: rgba(0,0,0,0.7);
            backdrop-filter: blur(10px);
            padding: 60px;
            width: 500px;
            height: 600px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .title-section h3 {
            font-size: 16px;
            color: #999;
            margin-bottom: 10px;
        }

        .title-section h1 {
            font-size: 48px;
            font-weight: bold;
            margin-bottom: 20px;
        }

        .title-divider {
            width: 60px;
            height: 3px;
            background: #e31e24;
            margin-bottom: 30px;
        }

        .description {
            color: #ccc;
            line-height: 1.6;
            margin-bottom: 40px;
        }

        .cta-section {
            display: flex;
            align-items: center;
            gap: 30px;
            margin-bottom: 40px;
        }

        .order-btn {
            background: white;
            color: black;
            padding: 15px 30px;
            border: 1px solid #333;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .order-btn:hover {
            background: #f0f0f0;
            transform: translateY(-2px);
        }

        .learn-more {
            color: white;
            text-decoration: none;
            font-weight: 500;
        }

        .interior-gallery {
            display: flex;
            gap: 20px;
            margin-bottom: 20px;
        }

        .interior-img {
            width: 120px;
            height: 80px;
            background: #333;
            border-radius: 8px;
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #999;
            font-size: 12px;
        }

        .play-btn {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            color: #e31e24;
            font-size: 20px;
        }

        .gallery-nav {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .gallery-nav span {
            color: #999;
        }

        .gallery-nav i {
            cursor: pointer;
            color: #999;
            transition: color 0.3s ease;
        }

        .gallery-nav i:hover {
            color: #e31e24;
        }

        .performance-stats {
            position: absolute;
            bottom: 60px;
            left: 60px;
            display: flex;
            gap: 40px;
        }

        .stat-item {
            text-align: center;
        }

        .stat-value {
            font-size: 36px;
            font-weight: bold;
            margin-bottom: 5px;
        }

        .stat-label {
            font-size: 14px;
            color: #999;
        }

        .stat-divider {
            width: 1px;
            background: rgba(255,255,255,0.3);
        }

        @media (max-width: 768px) {
            .nav-bar {
                padding: 15px 20px;
            }
            
            .nav-links {
                display: none;
            }
            
            .content-panel {
                width: 100%;
                right: 0;
                padding: 40px;
            }
            
            .performance-stats {
                left: 20px;
                bottom: 20px;
                gap: 20px;
            }
            
            .stat-value {
                font-size: 24px;
            }
        }
    </style>
</head>
<body>
    <div class="hero-section">
        <!-- Navigation Bar -->
        <nav class="nav-bar">
            <div class="logo">FUTURETECH</div>
            <ul class="nav-links">
                <li><a href="#" class="active">DASHBOARD</a></li>
                <li><a href="#">PROJECTS</a></li>
                <li><a href="#">INVESTORS</a></li>
                <li><a href="#">MENTORS</a></li>
                <li><a href="#">STUDENTS</a></li>
                <li><a href="#">NETWORKING</a></li>
            </ul>
            <div class="right-nav">
                <a href="#" style="color: white; text-decoration: none;">SETTINGS</a>
                <a href="#" style="color: white; text-decoration: none;">PROFILE</a>
            </div>
        </nav>

        <!-- Content Panel -->
        <div class="content-panel">
            <div class="title-section">
                <h3>FUTURETECH FUNDERS</h3>
                <h1>DASHBOARD</h1>
                <div class="title-divider"></div>
            </div>

            <div class="description">
                Welcome to the FutureTech Funders platform. Connect with innovative projects, 
                experienced mentors, and potential investors. Discover opportunities that shape 
                the future of technology and entrepreneurship.
            </div>

            <div class="cta-section">
                <a href="#" class="order-btn">EXPLORE PROJECTS</a>
                <a href="#" class="learn-more">Learn More</a>
            </div>

            <div class="interior-gallery">
                <div class="interior-img">
                    <i class="fas fa-play play-btn"></i>
                    <span>Platform Overview</span>
                </div>
                <div class="interior-img">
                    <span>User Analytics</span>
                </div>
            </div>

            <div class="gallery-nav">
                <i class="fas fa-chevron-left"></i>
                <span>01 / 16</span>
                <i class="fas fa-chevron-right"></i>
            </div>
        </div>

        <!-- Performance Statistics -->
        <div class="performance-stats">
            <div class="stat-item">
                <div class="stat-value">150+</div>
                <div class="stat-label">ACTIVE PROJECTS</div>
            </div>
            <div class="stat-divider"></div>
            <div class="stat-item">
                <div class="stat-value">89%</div>
                <div class="stat-label">SUCCESS RATE</div>
            </div>
            <div class="stat-divider"></div>
            <div class="stat-item">
                <div class="stat-value">24hr</div>
                <div class="stat-label">RESPONSE TIME</div>
            </div>
        </div>
    </div>

    <script>
        // Add some interactivity
        document.addEventListener('DOMContentLoaded', function() {
            // Gallery navigation
            const prevBtn = document.querySelector('.fa-chevron-left');
            const nextBtn = document.querySelector('.fa-chevron-right');
            const counter = document.querySelector('.gallery-nav span');
            let currentSlide = 1;
            const totalSlides = 16;

            prevBtn.addEventListener('click', function() {
                currentSlide = currentSlide > 1 ? currentSlide - 1 : totalSlides;
                counter.textContent = String(currentSlide).padStart(2, '0') + ' / ' + String(totalSlides).padStart(2, '0');
            });

            nextBtn.addEventListener('click', function() {
                currentSlide = currentSlide < totalSlides ? currentSlide + 1 : 1;
                counter.textContent = String(currentSlide).padStart(2, '0') + ' / ' + String(totalSlides).padStart(2, '0');
            });

            // Smooth scroll for navigation links
            document.querySelectorAll('.nav-links a').forEach(link => {
                link.addEventListener('click', function(e) {
                    e.preventDefault();
                    document.querySelectorAll('.nav-links a').forEach(l => l.classList.remove('active'));
                    this.classList.add('active');
                });
            });
        });
    </script>
</body>
</html>
