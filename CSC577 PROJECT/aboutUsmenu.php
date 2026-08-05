<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Laskar Gan Novel - Welcome New Readers</title>
    <link rel="stylesheet" href="style.css">
    <style>
        /* Hero Section for New Users */
        .hero-section {
            background: linear-gradient(135deg, #f8bbd0 0%, #ffe4ec 100%);
            color: #ad1457;
            padding: 80px 40px;
            text-align: center;
            position: relative;
            overflow: hidden;
            border-radius: 22px;
            margin: 20px;
            box-shadow: 0 8px 32px rgba(248, 187, 208, 0.25);
        }
        
        .hero-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grain" width="100" height="100" patternUnits="userSpaceOnUse"><circle cx="25" cy="25" r="1" fill="%23ad1457" opacity="0.1"/><circle cx="75" cy="75" r="1" fill="%23ad1457" opacity="0.1"/><circle cx="50" cy="10" r="0.5" fill="%23ad1457" opacity="0.1"/><circle cx="10" cy="60" r="0.5" fill="%23ad1457" opacity="0.1"/><circle cx="90" cy="40" r="0.5" fill="%23ad1457" opacity="0.1"/></pattern></defs><rect width="100" height="100" fill="url(%23grain)"/></svg>');
            opacity: 0.3;
        }
        
        .hero-section h1 {
            font-size: 3.5em;
            font-weight: 700;
            margin-bottom: 20px;
            position: relative;
            z-index: 1;
            text-shadow: 2px 2px 4px rgba(173, 20, 87, 0.2);
        }
        
        .hero-section .subtitle {
            font-size: 1.6em;
            opacity: 0.9;
            margin-bottom: 30px;
            position: relative;
            z-index: 1;
            font-weight: 300;
        }
        
        .hero-section .tagline {
            font-size: 1.2em;
            opacity: 0.8;
            position: relative;
            z-index: 1;
            font-style: italic;
            margin-bottom: 40px;
        }
        
        .cta-buttons {
            position: relative;
            z-index: 1;
            display: flex;
            gap: 20px;
            justify-content: center;
            flex-wrap: wrap;
        }
        
        .cta-btn {
            background: linear-gradient(90deg, #ad1457 0%, #f8bbd0 100%);
            color: #fff0f6;
            padding: 15px 35px;
            border-radius: 28px;
            text-decoration: none;
            font-weight: 600;
            font-size: 1.1em;
            box-shadow: 0 4px 18px rgba(173, 20, 87, 0.2);
            border: 2px solid #ad1457;
            transition: all 0.3s ease;
        }
        
        .cta-btn:hover {
            background: linear-gradient(90deg, #880e4f 0%, #ad1457 100%);
            transform: translateY(-2px);
            box-shadow: 0 6px 25px rgba(173, 20, 87, 0.3);
        }
        
        .cta-btn.secondary {
            background: linear-gradient(90deg, #f8bbd0 0%, #ffe4ec 100%);
            color: #ad1457;
            border-color: #f8bbd0;
        }
        
        .cta-btn.secondary:hover {
            background: linear-gradient(90deg, #ad1457 0%, #f8bbd0 100%);
            color: #fff0f6;
        }
        
        /* Main Content Container */
        .main-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }
        
        /* About Content Sections */
        .about-section {
            background: #fff0f6;
            border-radius: 22px;
            padding: 40px;
            margin: 30px 0;
            box-shadow: 0 4px 24px rgba(248, 187, 208, 0.18);
            border: 2px solid #f8bbd0;
        }
        
        .section-title {
            color: #ad1457;
            font-size: 2.2em;
            font-weight: 700;
            text-align: center;
            margin-bottom: 20px;
        }
        
        .section-subtitle {
            color: #6d214f;
            font-size: 1.3em;
            text-align: center;
            margin-bottom: 30px;
            font-weight: 500;
        }
        
        .content-text {
            color: #6d214f;
            font-size: 1.1em;
            line-height: 1.7;
            margin-bottom: 25px;
            text-align: center;
        }
        
        /* Feature Grid */
        .feature-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 25px;
            margin: 40px 0;
        }
        
        .feature-card {
            background: #ffe4ec;
            border-radius: 18px;
            padding: 30px 25px;
            border: 2px solid #f8bbd0;
            transition: all 0.3s ease;
            text-align: center;
            box-shadow: 0 4px 24px rgba(248, 187, 208, 0.18);
        }
        
        .feature-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(248, 187, 208, 0.3);
            border-color: #ad1457;
        }
        
        .feature-card .icon {
            font-size: 3.5em;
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
        }
        
        /* Mission Section */
        .mission-section {
            background: linear-gradient(135deg, #ffe4ec 0%, #fff0f6 100%);
            border-radius: 22px;
            padding: 40px;
            margin: 30px 0;
            border: 2px solid #f8bbd0;
            box-shadow: 0 4px 24px rgba(248, 187, 208, 0.18);
        }
        
        .mission-list {
            list-style: none;
            padding: 0;
            margin: 30px 0;
        }
        
        .mission-list li {
            background: #fff0f6;
            margin: 15px 0;
            padding: 20px 25px;
            border-radius: 15px;
            color: #6d214f;
            font-size: 1.1em;
            border-left: 4px solid #ad1457;
            box-shadow: 0 2px 12px rgba(248, 187, 208, 0.13);
        }
        
        /* Statistics Section */
        .stats-section {
            background: #fff0f6;
            padding: 40px;
            margin: 30px 0;
            border-radius: 22px;
            border: 2px solid #f8bbd0;
            box-shadow: 0 4px 24px rgba(248, 187, 208, 0.18);
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 25px;
            margin-top: 30px;
        }
        
        .stat-item {
            text-align: center;
            padding: 25px;
            background: #ffe4ec;
            border-radius: 18px;
            box-shadow: 0 4px 24px rgba(248, 187, 208, 0.18);
            border: 2px solid #f8bbd0;
            transition: all 0.3s ease;
        }
        
        .stat-item:hover {
            transform: scale(1.05);
            box-shadow: 0 8px 32px rgba(248, 187, 208, 0.25);
        }
        
        .stat-number {
            font-size: 2.8em;
            font-weight: 700;
            color: #ad1457;
            margin-bottom: 10px;
        }
        
        .stat-label {
            color: #6d214f;
            font-weight: 600;
            font-size: 1.1em;
        }
        /* Navigation */
        .nav-section {
            background: #fff0f6;
            padding: 25px;
            border-radius: 22px;
            margin: 30px 0;
            box-shadow: 0 4px 24px rgba(248, 187, 208, 0.18);
            border: 2px solid #f8bbd0;
        }
        
        .nav-section .nav-menu {
            background: transparent;
            box-shadow: none;
            padding: 0;
            gap: 20px;
            flex-wrap: wrap;
            justify-content: center;
        }
        
        .nav-section .nav-btn {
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
        
        .nav-section .nav-btn:hover {
            background: linear-gradient(90deg, #ad1457 0%, #f8bbd0 100%);
            color: #fff0f6;
            transform: translateY(-2px);
            box-shadow: 0 4px 18px rgba(173, 20, 87, 0.2);
        }
        
        /* Responsive Design */
        @media (max-width: 768px) {
            .hero-section h1 {
                font-size: 2.5em;
            }
            
            .hero-section .subtitle {
                font-size: 1.3em;
            }
            
            .cta-buttons {
                flex-direction: column;
                align-items: center;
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
    </style>
</head>
<body>
    <div class="main-container">
        <!-- Hero Section for New Users -->
        <div class="hero-section">
            <h1>📚 Welcome to Laskar Gan Novel</h1>
            <div class="subtitle">Your Gateway to Amazing Stories</div>
            <div class="tagline">"Join thousands of readers discovering new worlds every day"</div>
            <div class="cta-buttons">
                <a href="user_register.php" class="cta-btn">🚀 Get Started - Join Now</a>
                <a href="user_login.php" class="cta-btn secondary">🔑 Already a Member? Login</a>
            </div>
        </div>
        
        <!-- Navigation -->
        <div class="nav-section">
            <div class="nav-menu">
                <a href="menu.php" class="nav-btn">🏠 Back to Home</a>
            </div>
        </div>
        
        <!-- About Section -->
        <div class="about-section">
            <div class="section-title">About Laskar Gan Novel Management System</div>
            <div class="section-subtitle">Revolutionizing Novel Creation and Discovery</div>
            <div class="content-text">
                Laskar Gan Novel Management System is a comprehensive digital platform designed to transform how modern novels are developed, managed, and enjoyed. Built for authors, publishers, and avid readers, our system bridges the gap between creative workflows and efficient content distribution in the literary world.
            </div>
        </div>
        
        <!-- Features Grid -->
        <div class="feature-grid">
            <div class="feature-card">
                <span class="icon">📖</span>
                <h3>Read Amazing Novels</h3>
                <p>Access a vast library of novels across multiple genres. From romance to fantasy, action to mystery - find your next favorite story.</p>
            </div>
            
            <div class="feature-card">
                <span class="icon">👥</span>
                <h3>Join the Community</h3>
                <p>Connect with fellow readers, share your thoughts, and discover new recommendations from our growing community of book lovers.</p>
            </div>
            
            <div class="feature-card">
                <span class="icon">⭐</span>
                <h3>Personalized Experience</h3>
                <p>Get personalized recommendations based on your reading preferences. Track your progress and never lose your place in a story.</p>
            </div>
            
            <div class="feature-card">
                <span class="icon">❤️</span>
                <h3>Save Your Favorites</h3>
                <p>Create wishlists, bookmark your favorite chapters, and organize your reading collection exactly how you like it.</p>
            </div>
            
            <div class="feature-card">
                <span class="icon">💬</span>
                <h3>Share Your Thoughts</h3>
                <p>Leave reviews, share feedback, and help authors improve their stories. Your voice matters in our community.</p>
            </div>
            
            <div class="feature-card">
                <span class="icon">🚀</span>
                <h3>Always Available</h3>
                <p>Read anywhere, anytime. Our platform works on all devices, so your stories are always just a click away.</p>
            </div>
        </div>
        
        <!-- Mission Section -->
        <div class="mission-section">
            <h2 style="color: #ad1457; font-size: 2em; margin-bottom: 30px; text-align: center;">Our Mission</h2>
            <ul class="mission-list">
                <li>🌟 <strong>Simplify novel management</strong> with centralized tools for uploading, organizing, and updating content</li>
                <li>🤝 <strong>Enhance collaboration</strong> between writers, editors, and publishers through streamlined workflows</li>
                <li>📚 <strong>Elevate reading experiences</strong> with intelligent discovery features and personalized engagement</li>
                <li>🌍 <strong>Build a global community</strong> of readers and authors sharing the love of storytelling</li>
            </ul>
        </div>
        
        <!-- Statistics Section -->
        <div class="stats-section">
            <h2 style="color: #ad1457; font-size: 2em; margin-bottom: 30px; text-align: center;">Join Our Growing Community</h2>
            <div class="stats-grid">
                <div class="stat-item">
                    <div class="stat-number">100+</div>
                    <div class="stat-label">Amazing Novels</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number">500+</div>
                    <div class="stat-label">Chapters Available</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number">50+</div>
                    <div class="stat-label">Talented Authors</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number">1000+</div>
                    <div class="stat-label">Happy Readers</div>
                </div>
            </div>
        </div>
              
        <!-- Footer Note -->
        <div style="text-align: center; margin: 40px 0; padding: 20px; color: #6d214f; font-style: italic; background: #fff0f6; border-radius: 15px; border: 1px solid #f8bbd0;">
            <p>🌟 Your next favorite story is waiting for you! 🌟</p>
        </div>
    </div>
    
    <script>
        // Add some interactive effects
        document.addEventListener('DOMContentLoaded', function() {
            // Animate cards on load
            const cards = document.querySelectorAll('.feature-card, .stat-item');
            cards.forEach((card, index) => {
                card.style.opacity = '0';
                card.style.transform = 'translateY(20px)';
                setTimeout(() => {
                    card.style.transition = 'all 0.5s ease';
                    card.style.opacity = '1';
                    card.style.transform = 'translateY(0)';
                }, index * 100);
            });
            
            // Add hover effects for mission list items
            const missionItems = document.querySelectorAll('.mission-list li');
            missionItems.forEach(item => {
                item.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateX(10px)';
                    this.style.transition = 'transform 0.3s ease';
                });
                
                item.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateX(0)';
                });
            });
        });
    </script>
</body>
</html> 