<?php
require_once 'database.php';
session_start();
$user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : '';
$history = [];

if ($user_id) {
    $sql = "SELECT n.novel_id, n.title, n.genre, n.cover_image, h.read_at FROM history h JOIN novel n ON h.novel_id = n.novel_id WHERE h.user_id = ? ORDER BY h.read_at DESC";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('s', $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $history[] = $row;
    }
    $stmt->close();
}
?>
<link rel="stylesheet" href="style.css">
<style>
.history-container {
    max-width: 900px;
    margin: 48px auto;
    background: #fff0f6;
    border-radius: 18px;
    box-shadow: 0 2px 16px rgba(248, 187, 208, 0.13);
    padding: 48px 40px 40px 40px;
}
.history-title {
    color: #ad1457;
    font-size: 2.2em;
    font-weight: 700;
    text-align: center;
    margin-bottom: 18px;
}
.history-list {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
    gap: 32px;
    margin-top: 32px;
}
.history-card {
    background: #ffe4ec;
    border-radius: 14px;
    box-shadow: 0 1px 8px rgba(248, 187, 208, 0.10);
    padding: 24px 18px 18px 18px;
    display: flex;
    flex-direction: column;
    align-items: center;
    min-height: 220px;
    border: 1.5px solid #f8bbd0;
}
.history-cover {
    width: 100px;
    height: 140px;
    object-fit: cover;
    border-radius: 10px;
    margin-bottom: 12px;
    box-shadow: 0 2px 8px rgba(173, 20, 87, 0.10);
    border: 1.5px solid #f8bbd0;
}
.history-title-novel {
    font-size: 1.1em;
    font-weight: 700;
    color: #ad1457;
    margin-bottom: 8px;
    text-align: center;
}
.history-genre {
    font-size: 0.98em;
    color: #ad1457;
    margin-bottom: 8px;
    font-weight: 500;
}
.history-date {
    color: #6d214f;
    font-size: 0.95em;
    margin-bottom: 0;
    text-align: center;
}
</style>
<?php include 'topbar.php'; ?>
<div class="history-container">
    <div class="history-title">Reading History</div>
    <?php if (!$user_id): ?>
        <div style="text-align:center; color:#d32f2f; font-weight:500;">Please <a href="user_login.php">login</a> to view your reading history.</div>
    <?php elseif (empty($history)): ?>
        <div style="text-align:center; color:#ad1457; font-weight:500;">You haven't read any novels yet.</div>
    <?php else: ?>
        <div class="history-list">
            <?php foreach ($history as $novel): ?>
                <div class="history-card">
                    <?php if (!empty($novel['cover_image'])): ?>
                        <img src="getImage.php?novel_id=<?php echo htmlspecialchars($novel['novel_id']); ?>" alt="<?php echo htmlspecialchars($novel['title']); ?> Cover" class="history-cover">
                    <?php else: ?>
                        <div class="history-cover" style="background: linear-gradient(135deg, #f8bbd0 0%, #ffe4ec 100%); display: flex; align-items: center; justify-content: center; color: #ad1457; font-size: 2em; font-weight: bold;">📚</div>
                    <?php endif; ?>
                    <div class="history-title-novel"><?php echo htmlspecialchars($novel['title']); ?></div>
                    <div class="history-genre">Genre: <?php echo htmlspecialchars($novel['genre']); ?></div>
                    <div class="history-date">Read on: <?php echo date('M d, Y H:i', strtotime($novel['read_at'])); ?></div>
                    <a href="reviewNovel.php?novel_id=<?php echo urlencode($novel['novel_id']); ?>" class="btn" style="margin-top:12px;">Leave a Review</a>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div> 