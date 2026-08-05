<?php
require_once 'database.php';
session_start();

// Get novel_id from query
$novel_id = isset($_GET['novel_id']) ? $_GET['novel_id'] : '';
$user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : '';
$message = '';
$novel = null;
$user_review = null;
$all_reviews = [];

// Fetch novel info
if ($novel_id) {
    $stmt = $conn->prepare("SELECT title, cover_image FROM novel WHERE novel_id = ?");
    $stmt->bind_param('s', $novel_id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result && $row = $result->fetch_assoc()) {
        $novel = $row;
    }
    $stmt->close();
}

// Handle review submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $user_id && $novel_id) {
    $rating = isset($_POST['rating']) ? intval($_POST['rating']) : 0;
    $review_text = isset($_POST['review_text']) ? trim($_POST['review_text']) : '';
    if ($rating < 1 || $rating > 5) {
        $message = '<span style="color:#d32f2f;">Please select a rating between 1 and 5 stars.</span>';
    } elseif (strlen($review_text) < 5) {
        $message = '<span style="color:#d32f2f;">Review must be at least 5 characters.</span>';
    } else {
        // Check if user already reviewed
        $stmt = $conn->prepare("SELECT review_id FROM reviews WHERE user_id = ? AND novel_id = ?");
        $stmt->bind_param('ss', $user_id, $novel_id);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows > 0) {
            // Update existing review
            $stmt->close();
            $stmt = $conn->prepare("UPDATE reviews SET rating = ?, comment = ?, posted_at = NOW() WHERE user_id = ? AND novel_id = ?");
            $stmt->bind_param('isss', $rating, $review_text, $user_id, $novel_id);
            $stmt->execute();
            $message = '<span style="color:#388e3c;">Your review has been updated!</span>';
        } else {
            // Insert new review
            $stmt->close();
            $stmt = $conn->prepare("INSERT INTO reviews (user_id, novel_id, rating, comment, posted_at) VALUES (?, ?, ?, ?, NOW())");
            $stmt->bind_param('ssis', $user_id, $novel_id, $rating, $review_text);
            $stmt->execute();
            $message = '<span style="color:#388e3c;">Thank you for your review!</span>';
        }
        $stmt->close();
    }
}

// Fetch user's review if exists
if ($user_id && $novel_id) {
    $stmt = $conn->prepare("SELECT rating, comment FROM reviews WHERE user_id = ? AND novel_id = ?");
    $stmt->bind_param('ss', $user_id, $novel_id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result && $row = $result->fetch_assoc()) {
        $user_review = $row;
    }
    $stmt->close();
}

// Fetch all reviews for this novel
if ($novel_id) {
    $stmt = $conn->prepare("SELECT r.rating, r.comment, r.posted_at, u.user_id, u.username FROM reviews r JOIN user u ON r.user_id = u.user_id WHERE r.novel_id = ? ORDER BY r.posted_at DESC");
    $stmt->bind_param('s', $novel_id);
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $all_reviews[] = $row;
    }
    $stmt->close();
}
?>
<?php
$active_section = 'history';
include 'topbar.php'; ?>
<link rel="stylesheet" href="style.css">
<style>
.review-container {
    max-width: 600px;
    margin: 40px auto;
    background: #fff0f6;
    border-radius: 18px;
    box-shadow: 0 2px 16px rgba(248, 187, 208, 0.13);
    padding: 32px 28px 28px 28px;
}
.review-title {
    color: #ad1457;
    font-size: 2em;
    font-weight: 700;
    text-align: center;
    margin-bottom: 10px;
}
.novel-cover {
    display: block;
    margin: 0 auto 18px auto;
    width: 120px;
    height: 160px;
    object-fit: cover;
    border-radius: 12px;
    box-shadow: 0 4px 12px rgba(173, 20, 87, 0.15);
    border: 2px solid #f8bbd0;
}
.stars {
    display: flex;
    flex-direction: row-reverse;
    justify-content: center;
    gap: 2px;
    font-size: 1.6em;
    margin-bottom: 10px;
}
.stars input[type="radio"] {
    display: none;
}
.stars label {
    color: #f8bbd0;
    cursor: pointer;
    transition: color 0.2s;
}
.stars input[type="radio"]:checked ~ label,
.stars label:hover,
.stars label:hover ~ label {
    color: #ad1457;
}
.review-form textarea {
    width: 100%;
    min-height: 80px;
    border-radius: 10px;
    border: 1.5px solid #f8bbd0;
    padding: 12px;
    font-size: 1em;
    margin-bottom: 16px;
    background: #fff;
    color: #6d214f;
    resize: vertical;
}
.review-form button {
    background: linear-gradient(90deg, #f8bbd0 0%, #ffe4ec 100%);
    color: #ad1457;
    border: none;
    padding: 10px 28px;
    border-radius: 18px;
    font-size: 1.1em;
    font-weight: 700;
    cursor: pointer;
    transition: background 0.2s, color 0.2s;
    margin-top: 8px;
    box-shadow: 0 2px 12px rgba(248, 187, 208, 0.13);
    letter-spacing: 0.5px;
    display: block;
    margin-left: auto;
    margin-right: auto;
}
.review-form button:hover {
    background: linear-gradient(90deg, #ad1457 0%, #f8bbd0 100%);
    color: #fff0f6;
}
.all-reviews {
    margin-top: 36px;
}
.single-review {
    background: #ffe4ec;
    border-radius: 12px;
    padding: 18px 16px;
    margin-bottom: 18px;
    box-shadow: 0 1px 8px rgba(248, 187, 208, 0.10);
}
.single-review .review-meta {
    color: #ad1457;
    font-size: 0.98em;
    margin-bottom: 6px;
    font-weight: 600;
}
.single-review .review-stars {
    color: #ad1457;
    font-size: 1.2em;
    margin-bottom: 4px;
}
.single-review .review-text {
    color: #6d214f;
    font-size: 1.05em;
    margin-bottom: 0;
}
</style>
<div class="review-container">
    <?php if ($novel): ?>
        <div class="review-title">Review: <?php echo htmlspecialchars($novel['title']); ?></div>
        <?php if (!empty($novel['cover_image'])): ?>
            <img src="getImage.php?novel_id=<?php echo htmlspecialchars($novel_id); ?>" alt="Cover" class="novel-cover">
        <?php endif; ?>
        <?php if ($user_id): ?>
            <form method="post" class="review-form">
                <div class="stars">
                    <?php for ($i = 5; $i >= 1; $i--): ?>
                        <input type="radio" id="star<?php echo $i; ?>" name="rating" value="<?php echo $i; ?>" <?php if (isset($user_review['rating']) && $user_review['rating'] == $i) echo 'checked'; ?> />
                        <label for="star<?php echo $i; ?>">★</label>
                    <?php endfor; ?>
                </div>
                <textarea name="review_text" placeholder="Share your thoughts..." required><?php echo isset($user_review['comment']) ? htmlspecialchars($user_review['comment']) : ''; ?></textarea>
                <button type="submit"><?php echo $user_review ? 'Update Review' : 'Submit Review'; ?></button>
            </form>
        <?php else: ?>
            <div style="text-align:center; color:#d32f2f; font-weight:500;">Please <a href="user_login.php">login</a> to leave a review.</div>
        <?php endif; ?>
        <?php if ($message) echo '<div style="text-align:center; margin-top:12px;">' . $message . '</div>'; ?>
        <div class="all-reviews">
            <h3 style="color:#ad1457; text-align:center; margin-bottom:18px;">All Reviews</h3>
            <?php if (empty($all_reviews)): ?>
                <div style="text-align:center; color:#ad1457;">No reviews yet. Be the first to review!</div>
            <?php else: ?>
                <?php foreach ($all_reviews as $review): ?>
                    <div class="single-review">
                        <div class="review-meta">User: <?php echo htmlspecialchars($review['username']); ?> | <?php echo date('M d, Y', strtotime($review['posted_at'])); ?></div>
                        <div class="review-stars"><?php echo str_repeat('★', $review['rating']) . str_repeat('☆', 5 - $review['rating']); ?></div>
                        <div class="review-text"><?php echo nl2br(htmlspecialchars($review['comment'])); ?></div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    <?php else: ?>
        <div style="text-align:center; color:#d32f2f; font-weight:500;">Novel not found.</div>
    <?php endif; ?>
</div> 