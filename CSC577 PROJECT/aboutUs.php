<?php
require_once 'database.php';
session_start();
$selected_genre = '';
$genres = ["Romance", "Fantasy", "Action", "Drama", "Comedy", "Horror", "Mystery", "Sci-Fi", "Adventure"];
?>
<link rel="stylesheet" href="style.css">
<?php include 'topbar.php'; ?>
<style>
.about-container {
    max-width: 900px;
    margin: 48px auto;
    background: #fff0f6;
    border-radius: 18px;
    box-shadow: 0 2px 16px rgba(248, 187, 208, 0.13);
    padding: 48px 40px 40px 40px;
    color: #333;
}
.about-title {
    color: #ad1457;
    font-size: 2.2em;
    font-weight: 700;
    text-align: center;
    margin-bottom: 18px;
}
.about-subtitle {
    color: #6d214f;
    font-size: 1.3em;
    text-align: center;
    margin-bottom: 32px;
    font-weight: 500;
}
.about-section-title {
    color: #ad1457;
    font-size: 1.2em;
    font-weight: 600;
    margin-top: 32px;
    margin-bottom: 10px;
}
.about-list {
    margin-left: 24px;
    margin-bottom: 18px;
    color: #6d214f;
    font-size: 1.05em;
}
.about-features {
    display: flex;
    flex-wrap: wrap;
    gap: 32px;
    margin-bottom: 24px;
}
.about-feature-box {
    flex: 1 1 320px;
    background: #ffe4ec;
    border-radius: 12px;
    padding: 24px 18px;
    box-shadow: 0 1px 8px rgba(248, 187, 208, 0.10);
    margin-bottom: 12px;
}
.about-highlight {
    color: #ad1457;
    font-weight: 600;
}
</style>
<div class="about-container">
    <div class="about-title">About Laskar Gan Novel Management System</div>
    <div class="about-subtitle">Revolutionizing Novel Creation and Discovery</div>
    <p>Laskar Gan Novel Management System is a comprehensive digital platform designed to transform how modern novels are developed, managed, and enjoyed. Built for authors, publishers, and avid readers, our system bridges the gap between creative workflows and efficient content distribution in the literary world.</p>
    <div class="about-section-title">Our Mission</div>
    <ul class="about-list">
        <li>Simplify novel management with centralized tools for uploading, organizing, and updating content</li>
        <li>Enhance collaboration between writers, editors, and publishers through streamlined workflows</li>
        <li>Elevate reading experiences with intelligent discovery features and personalized engagement</li>
    </ul>
    <div class="about-section-title">Key Features</div>
    <div class="about-features">
        <div class="about-feature-box">
            <div class="about-highlight">For Authors & Administrators:</div>
            <ul class="about-list">
                <li>Intuitive dashboard for novel lifecycle management</li>
                <li>Real-time editing and version control capabilities</li>
                <li>Advanced analytics on reader engagement</li>
            </ul>
        </div>
        <div class="about-feature-box">
            <div class="about-highlight">For Readers:</div>
            <ul class="about-list">
                <li>Powerful search across genres, authors, and themes</li>
                <li>Reading progress tracking and personalized recommendations</li>
                <li>Community features for reviews and discussions</li>
            </ul>
        </div>
    </div>
    <div class="about-section-title">The Laskar Gan Difference</div>
    <p>Unlike generic publishing tools, our platform is specifically engineered for the unique needs of novel development. We combine robust technical infrastructure with deep understanding of literary workflows to create a system that truly serves all stakeholders in the publishing ecosystem.</p>
    <p style="text-align:center; margin-top:32px; font-size:1.15em; color:#ad1457; font-weight:600;">Join us in shaping the future of digital novel publishing.</p>
</div> 