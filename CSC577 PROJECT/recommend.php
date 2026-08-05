<?php
require_once 'database.php';
session_start();

// Recommendations logic
$recommendations = [];
$top_genre = null;
$message = '';

if (isset($_SESSION['user_id'])) {
    // 1. Find the most popular genre in the wishlist system-wide
    $sql = "SELECT n.genre, COUNT(*) as genre_count FROM bookmarks w JOIN novel n ON w.novel_id = n.novel_id GROUP BY n.genre ORDER BY genre_count DESC LIMIT 1";
    $result = $conn->query($sql);
    if ($result && $row = $result->fetch_assoc()) {
        $top_genre = $row['genre'];
    }
    
    // 2. Get all novel_ids in the user's wishlist
    $user_id = $_SESSION['user_id'];
    $user_wishlist_ids = [];
    $stmt = $conn->prepare("SELECT novel_id FROM bookmarks WHERE user_id = ?");
    $stmt->bind_param('s', $user_id);
    $stmt->execute();
    $res = $stmt->get_result();
    while ($r = $res->fetch_assoc()) {
        $user_wishlist_ids[] = $r['novel_id'];
    }
    $stmt->close();
    
    // 3. Recommend novels in the top genre that are not in the user's wishlist
    if ($top_genre) {
        $placeholders = '';
        if (count($user_wishlist_ids) > 0) {
            $placeholders = implode(',', array_fill(0, count($user_wishlist_ids), '?'));
            $sql = "SELECT novel_id, title, genre, description, cover_image FROM novel WHERE genre = ? AND status = 'published' AND novel_id NOT IN ($placeholders) ORDER BY upload_date DESC LIMIT 8";
            $types = str_repeat('s', 1 + count($user_wishlist_ids));
            $params = array_merge([$top_genre], $user_wishlist_ids);
            $stmt = $conn->prepare($sql);
            $stmt->bind_param($types, ...$params);
        } else {
            $sql = "SELECT novel_id, title, genre, description, cover_image FROM novel WHERE genre = ? AND status = 'published' ORDER BY upload_date DESC LIMIT 8";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param('s', $top_genre);
        }
        $stmt->execute();
        $res = $stmt->get_result();
        while ($row = $res->fetch_assoc()) {
            $recommendations[] = $row;
        }
        $stmt->close();
    }
} else {
    $message = 'You must be logged in to view recommendations.';
}

$genres = ["Romance", "Fantasy", "Action", "Drama", "Comedy", "Horror", "Mystery", "Sci-Fi", "Adventure"];
?>
<link rel="stylesheet" href="style.css">
<style>
.novel-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
    gap: 32px;
    margin: 48px 0 0 0;
    padding: 0 24px 48px 24px;
    width: 100%;
    max-width: 1200px;
    box-sizing: border-box;
}
.novel-card {
    background: #fff0f6;
    border: 1.5px solid #f8bbd0;
    border-radius: 18px;
    box-shadow: 0 2px 12px rgba(248, 187, 208, 0.10);
    padding: 24px 18px 18px 18px;
    display: flex;
    flex-direction: column;
    align-items: center;
    min-height: 220px;
    transition: box-shadow 0.2s, border 0.2s;
}
.novel-card:hover {
    box-shadow: 0 6px 24px rgba(173, 20, 87, 0.13);
    border: 2px solid #ad1457;
}
.novel-title {
    font-size: 1.15em;
    font-weight: 700;
    color: #ad1457;
    margin-bottom: 10px;
    text-align: center;
}
.novel-genre {
    font-size: 0.98em;
    color: #ad1457;
    margin-bottom: 8px;
    font-weight: 500;
}
.novel-desc {
    color: #6d214f;
    font-size: 0.98em;
    text-align: center;
    margin-bottom: 12px;
}
.centered-container {
    width: 100vw;
    display: flex;
    flex-direction: column;
    align-items: center;
    margin: 0;
    padding: 0;
}
.recommendation-info {
    background: #fff0f6;
    border: 1.5px solid #f8bbd0;
    border-radius: 18px;
    padding: 20px;
    margin-bottom: 24px;
    text-align: center;
    color: #ad1457;
    font-weight: 500;
}
</style>
<?php include 'topbar.php'; ?>
<div class="centered-container">
    <div class="page-container" style="margin-top: 32px; width: 100%; max-width: 1200px; box-sizing: border-box;">
        <h2 style="text-align:center;color:#ad1457;">Recommended For You</h2>
        
        <?php if ($message): ?>
            <p style="color:#d32f2f; text-align:center; font-size:1.1em; font-weight:500;"><?php echo $message; ?></p>
        <?php elseif ($top_genre): ?>
            <div class="recommendation-info">
                <p>Based on the most popular genre in our community: <strong><?php echo htmlspecialchars($top_genre); ?></strong></p>
                <p>You may like these novels.</p>
            </div>
        <?php endif; ?>
        
        <?php if (empty($recommendations) && !$message): ?>
            <p style="color:#ad1457; text-align:center; font-size:1.1em; font-weight:500;">No recommendations available at the moment.</p>
        <?php elseif (!empty($recommendations)): ?>
            <div class="novel-grid">
                <?php foreach ($recommendations as $novel): ?>
                    <div class="novel-card">
                        <?php if (!empty($novel['cover_image'])): ?>
                            <img src="getImage.php?novel_id=<?php echo urlencode($novel['novel_id']); ?>" alt="Cover" class="novel-cover" style="width:100%;max-width:180px;border-radius:12px;margin-bottom:12px;object-fit:cover;aspect-ratio:3/4;">
                        <?php endif; ?>
                        <div class="novel-title"><?php echo htmlspecialchars($novel['title']); ?></div>
                        <div class="novel-genre">Genre: <?php echo htmlspecialchars($novel['genre']); ?></div>
                        <div class="novel-desc"><?php echo htmlspecialchars($novel['description']); ?></div>
                        <a href="readNovel.php?novel_id=<?php echo urlencode($novel['novel_id']); ?>" class="btn">Read More</a>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div> 