<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laskar Gan Novel - Welcome</title>
    <link rel="stylesheet" href="style.css">
    <style>
        /* Welcome Hero Section */
        .welcome-hero {
            background: linear-gradient(135deg, #f8bbd0 0%, #ffe4ec 100%);
            color: #ad1457;
            padding: 60px 40px;
            text-align: center;
            position: relative;
            overflow: hidden;
            border-radius: 22px;
            margin: 20px;
            box-shadow: 0 8px 32px rgba(248, 187, 208, 0.25);
        }
        
        .welcome-hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grain" width="100" height="100" patternUnits="userSpaceOnUse"><circle cx="25" cy="25" r="1" fill="%23ad1457" opacity="0.1"/><circle cx="75" cy="75" r="1" fill="%23ad1457" opacity="0.1"/><circle cx="50" cy="10" r="0.5" fill="%23ad1457" opacity="0.1"/><circle cx="10" cy="60" r="0.5" fill="%23ad1457" opacity="0.1"/><circle cx="90" cy="40" r="0.5" fill="%23ad1457" opacity="0.1"/></pattern></defs><rect width="100" height="100" fill="url(%23grain)"/></svg>');
            opacity: 0.3;
        }
        
        .welcome-hero h1 {
            font-size: 3.5em;
            font-weight: 700;
            margin-bottom: 15px;
            position: relative;
            z-index: 1;
            text-shadow: 2px 2px 4px rgba(173, 20, 87, 0.2);
        }
        
        .welcome-hero .subtitle {
            font-size: 1.4em;
            opacity: 0.9;
            margin-bottom: 30px;
            position: relative;
            z-index: 1;
            font-weight: 300;
        }
        
        .welcome-hero .tagline {
            font-size: 1.1em;
            opacity: 0.8;
            position: relative;
            z-index: 1;
            font-style: italic;
        }
        
        /* Main Content Container */
        .main-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }
        
        /* Feature Cards Grid */
        .feature-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 25px;
            margin: 40px 0;
        }
        
        .feature-card {
            background: #fff0f6;
            border-radius: 22px;
            padding: 30px 25px;
            border: 2px solid #f8bbd0;
            transition: all 0.3s ease;
            text-decoration: none;
            color: #ad1457;
            position: relative;
            overflow: hidden;
            box-shadow: 0 4px 24px rgba(248, 187, 208, 0.18);
        }
        
        .feature-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.4), transparent);
            transition: left 0.5s ease;
        }
        
        .feature-card:hover::before {
            left: 100%;
        }
        
        .feature-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(248, 187, 208, 0.3);
            border-color: #ad1457;
        }
        
        .feature-card .icon {
            font-size: 3em;
            margin-bottom: 20px;
            display: block;
        }
        
        .feature-card h3 {
            font-size: 1.4em;
            margin-bottom: 15px;
            color: #ad1457;
            font-weight: 600;
        }
        
        .feature-card p {
            color: #6d214f;
            line-height: 1.6;
            margin-bottom: 0;
            text-align: left;
        }
        
        /* Statistics Section */
        .stats-section {
            background: #fff0f6;
            padding: 30px;
            margin: 40px 0;
            border-radius: 22px;
            border: 2px solid #f8bbd0;
            box-shadow: 0 4px 24px rgba(248, 187, 208, 0.18);
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }
        
        .stat-item {
            text-align: center;
            padding: 20px;
            background: #ffe4ec;
            border-radius: 15px;
            box-shadow: 0 2px 12px rgba(248, 187, 208, 0.13);
            border: 1px solid #f8bbd0;
        }
        
        .stat-number {
            font-size: 2.5em;
            font-weight: 700;
            color: #ad1457;
            margin-bottom: 5px;
        }
        
        .stat-label {
            color: #6d214f;
            font-weight: 500;
        }
        
        /* Section Headers */
        .section-header {
            text-align: center;
            margin: 40px 0 20px 0;
        }
        
        .section-header h2 {
            color: #ad1457;
            font-size: 2.2em;
            margin-bottom: 10px;
            font-weight: 700;
        }
        
        .section-header p {
            color: #6d214f;
            font-size: 1.1em;
            margin-bottom: 0;
        }
        
        /* Footer Note */
        .footer-note {
            text-align: center;
            margin: 40px 0;
            padding: 20px;
            color: #6d214f;
            font-style: italic;
            background: #fff0f6;
            border-radius: 15px;
            border: 1px solid #f8bbd0;
        }
        
        /* Responsive Design */
        @media (max-width: 768px) {
            .welcome-hero h1 {
                font-size: 2.5em;
            }
            
            .welcome-hero .subtitle {
                font-size: 1.2em;
            }
            
            .feature-grid {
                grid-template-columns: 1fr;
            }
            
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            
            .main-container {
                padding: 10px;
            }
        }
        
        /* Enhanced Navigation */
        .enhanced-nav {
            background: #fff0f6;
            padding: 25px;
            border-radius: 22px;
            margin: 30px 0;
            box-shadow: 0 4px 24px rgba(248, 187, 208, 0.18);
            border: 2px solid #f8bbd0;
        }
        
        .enhanced-nav .nav-menu {
            background: transparent;
            box-shadow: none;
            padding: 0;
            gap: 20px;
            flex-wrap: wrap;
        }
        
        .enhanced-nav .nav-btn {
            background: linear-gradient(90deg, #f8bbd0 0%, #ffe4ec 100%);
            color: #ad1457;
            padding: 15px 30px;
            border-radius: 28px;
            font-weight: 600;
            font-size: 1.1em;
            box-shadow: 0 2px 12px rgba(248, 187, 208, 0.13);
            border: 2px solid #f8bbd0;
            transition: all 0.3s ease;
        }
        
        .enhanced-nav .nav-btn:hover {
            background: linear-gradient(90deg, #ad1457 0%, #f8bbd0 100%);
            color: #fff0f6;
            transform: translateY(-2px);
            box-shadow: 0 4px 18px rgba(173, 20, 87, 0.2);
        }
    </style>
</head>
<body>
    <div class="main-container">
        <!-- Welcome Hero Section -->
        <div class="welcome-hero">
            <h1>📚 Laskar Gan Novel</h1>
            <div class="subtitle">Welcome to the World of Adventure</div>
            <div class="tagline">"Where every page turns into a new adventure"</div>
        </div>
        
        <!-- Main Navigation -->
        <div class="enhanced-nav">
            <div class="nav-menu">
                <a href="user_login.php" class="nav-btn">🔑 Login</a>
                <a href="user_register.php" class="nav-btn">📝 Register</a>
                <a href="aboutUsmenu.php" class="nav-btn">ℹ️ About Us</a>
                <a href="menu.php" class="nav-btn">🏠 Home</a>
            </div>
        </div>
        
        <!-- Feature Section -->
        <div class="section-header">
            <h2 style="color: white;">Explore Our Features</h2>
            <p style="color: white;">Discover the magical world of Laskar Gan through our interactive platform</p>
        </div>
        
        <div class="feature-grid">
            <a href="user_login.php" class="feature-card">
                <span class="icon">📖</span>
                <h3>Read Novel</h3>
                <p>Dive into the captivating story of Laskar Gan. Experience the adventure chapter by chapter with our immersive reader. Please login to access this feature.</p>
            </a>
            
            <a href="user_login.php" class="feature-card">
                <span class="icon">📚</span>
                <h3>Novel Management</h3>
                <p>Manage and organize your novel collection. Add new chapters, edit content, and keep track of your literary works.</p>
            </a>
            
            <a href="user_login.php" class="feature-card">
                <span class="icon">❤️</span>
                <h3>Wishlist</h3>
                <p>Save your favorite novels and chapters for later reading. Never lose track of the stories you love.</p>
            </a>
            
            <a href="user_login.php" class="feature-card">
                <span class="icon">⭐</span>
                <h3>Recommendations</h3>
                <p>Discover new novels based on your reading preferences. Get personalized recommendations just for you.</p>
            </a>
            
            <a href="user_login.php" class="feature-card">
                <span class="icon">💬</span>
                <h3>Feedback</h3>
                <p>Share your thoughts and feedback about the novels. Help authors improve their stories.</p>
            </a>
            
        </div>
        
        <!-- Statistics Section -->
        <div class="stats-section">
            <h3 style="color: #ad1457; font-size: 1.8em; margin-bottom: 20px; text-align: center;">Platform Statistics</h3>
            <div class="stats-grid">
                <div class="stat-item">
                    <div class="stat-number">100+</div>
                    <div class="stat-label">Novels</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number">500+</div>
                    <div class="stat-label">Chapters</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number">50+</div>
                    <div class="stat-label">Authors</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number">1000+</div>
                    <div class="stat-label">Readers</div>
                </div>
            </div>
        </div>
        
        <!-- Footer Note -->
        <div class="footer-note">
            <p>🌟 Thank you for choosing Laskar Gan Novel. Your adventure awaits! 🌟</p>
        </div>
    </div>
    
    <script>
        // Add some interactive effects
        document.addEventListener('DOMContentLoaded', function() {
            // Animate cards on load
            const cards = document.querySelectorAll('.feature-card');
            cards.forEach((card, index) => {
                card.style.opacity = '0';
                card.style.transform = 'translateY(20px)';
                setTimeout(() => {
                    card.style.transition = 'all 0.5s ease';
                    card.style.opacity = '1';
                    card.style.transform = 'translateY(0)';
                }, index * 100);
            });
            
            // Add hover effects for statistics
            const statItems = document.querySelectorAll('.stat-item');
            statItems.forEach(item => {
                item.addEventListener('mouseenter', function() {
                    this.style.transform = 'scale(1.05)';
                    this.style.transition = 'transform 0.3s ease';
                });
                
                item.addEventListener('mouseleave', function() {
                    this.style.transform = 'scale(1)';
                });
            });
        });
    </script>
</body>
</html> 