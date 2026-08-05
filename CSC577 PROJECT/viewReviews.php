<?php
require_once 'database.php';
session_start();

// Check if user is logged in and is an author
$user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : '';
$user_role = isset($_SESSION['role']) ? $_SESSION['role'] : '';

if (!$user_id || $user_role !== 'author') {
    header('Location: user_login.php');
    exit;
}

$reviews = [];
$message = '';

// Fetch all reviews for novels written by this author
if ($user_id) {
    $sql = "SELECT r.review_id, r.rating, r.comment, r.posted_at, 
                   u.username, n.title as novel_title, n.novel_id, n.cover_image
            FROM reviews r 
            JOIN user u ON r.user_id = u.user_id 
            JOIN novel n ON r.novel_id = n.novel_id 
            WHERE n.user_id = ? 
            ORDER BY r.posted_at DESC";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('s', $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $reviews[] = $row;
        }
    }
    $stmt->close();
}
?>

<?php include 'authorTopbar.php'; ?>
<link rel="stylesheet" href="style.css">

<style>
.reviews-container {
    max-width: 900px;
    margin: 40px auto;
    padding: 0 24px;
}

.page-title {
    color: #ad1457;
    font-size: 2.2em;
    font-weight: 700;
    text-align: center;
    margin-bottom: 32px;
}

.reviews-grid {
    display: grid;
    gap: 24px;
}

.review-card {
    background: #fff0f6;
    border: 1.5px solid #f8bbd0;
    border-radius: 18px;
    padding: 24px;
    box-shadow: 0 2px 12px rgba(248, 187, 208, 0.10);
    transition: box-shadow 0.2s, border 0.2s;
}

.review-card:hover {
    box-shadow: 0 6px 24px rgba(173, 20, 87, 0.13);
    border: 2px solid #ad1457;
}

.novel-title {
    color: #ad1457;
    font-size: 1.3em;
    font-weight: 700;
    margin-bottom: 8px;
}

.review-meta {
    color: #6d214f;
    font-size: 0.95em;
    margin-bottom: 8px;
    font-weight: 500;
}

.review-stars {
    color: #ad1457;
    font-size: 1.2em;
    margin-bottom: 12px;
}

.review-text {
    color: #6d214f;
    font-size: 1.05em;
    line-height: 1.6;
    margin-bottom: 0;
}

.no-reviews {
    text-align: center;
    color: #ad1457;
    font-size: 1.2em;
    font-weight: 500;
    padding: 48px 24px;
    background: #fff0f6;
    border-radius: 18px;
    border: 1.5px solid #f8bbd0;
}

.stats-section {
    background: #ffe4ec;
    border-radius: 18px;
    padding: 24px;
    margin-bottom: 32px;
    text-align: center;
    border: 1.5px solid #f8bbd0;
}

.stats-title {
    color: #ad1457;
    font-size: 1.4em;
    font-weight: 700;
    margin-bottom: 16px;
}

.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
    gap: 16px;
}

.stat-item {
    background: #fff0f6;
    border-radius: 12px;
    padding: 16px;
    border: 1px solid #f8bbd0;
}

.stat-number {
    color: #ad1457;
    font-size: 2em;
    font-weight: 700;
    margin-bottom: 4px;
}

.stat-label {
    color: #6d214f;
    font-size: 0.9em;
    font-weight: 500;
}
</style>

<div class="reviews-container">
            <h1 class="page-title" style="color: white;">Reviews for My Novels</h1>
    
    <?php if (!empty($reviews)): ?>
        <!-- Statistics Section -->
        <div class="stats-section">
            <div class="stats-title">Review Statistics</div>
            <div class="stats-grid">
                <div class="stat-item">
                    <div class="stat-number"><?php echo count($reviews); ?></div>
                    <div class="stat-label">Total Reviews</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number">
                        <?php 
                        $total_rating = 0;
                        foreach ($reviews as $review) {
                            $total_rating += $review['rating'];
                        }
                        echo count($reviews) > 0 ? round($total_rating / count($reviews), 1) : '0';
                        ?>
                    </div>
                    <div class="stat-label">Average Rating</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number">
                        <?php 
                        $five_star = 0;
                        foreach ($reviews as $review) {
                            if ($review['rating'] == 5) $five_star++;
                        }
                        echo $five_star;
                        ?>
                    </div>
                    <div class="stat-label">5-Star Reviews</div>
                </div>
            </div>
        </div>
        
        <!-- Reviews List -->
        <div class="reviews-grid">
            <?php foreach ($reviews as $review): ?>
                <div class="review-card">
                    <?php if (!empty($review['cover_image'])): ?>
                        <img src="getImage.php?novel_id=<?php echo htmlspecialchars($review['novel_id']); ?>" alt="Cover" style="width:80px;height:110px;object-fit:cover;border-radius:8px;box-shadow:0 2px 8px #f8bbd0;margin-bottom:10px;">
                    <?php endif; ?>
                    <div class="novel-title"><?php echo htmlspecialchars($review['novel_title']); ?></div>
                    <div class="review-meta">
                        By: <?php echo htmlspecialchars($review['username']); ?> | 
                        <?php echo date('M d, Y', strtotime($review['posted_at'])); ?>
                    </div>
                    <div class="review-stars">
                        <?php echo str_repeat('★', $review['rating']) . str_repeat('☆', 5 - $review['rating']); ?>
                    </div>
                    <div class="review-text">
                        <?php echo nl2br(htmlspecialchars($review['comment'])); ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="no-reviews">
            <div style="font-size: 3em; margin-bottom: 16px;">📚</div>
            <div>No reviews yet for your novels.</div>
            <div style="font-size: 0.9em; margin-top: 8px; color: #6d214f;">
                Reviews will appear here once readers start reviewing your novels.
            </div>
        </div>
    <?php endif; ?>
</div> 