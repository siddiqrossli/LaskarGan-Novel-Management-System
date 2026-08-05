<?php
require_once 'database.php';
session_start();
$user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : '';
$wishlist = [];
$message = '';

// Handle remove from wishlist
if (isset($_POST['remove_wishlist']) && $user_id && isset($_POST['novel_id'])) {
    $novel_id = $_POST['novel_id'];
    $stmt = $conn->prepare("DELETE FROM bookmarks WHERE user_id = ? AND novel_id = ?");
    $stmt->bind_param('ss', $user_id, $novel_id);
    if ($stmt->execute()) {
        header('Location: wishlist.php');
        exit;
    } else {
        $message = '<span style="color:#d32f2f;font-weight:600;font-size:1.1em;">❌ Failed to remove novel from wishlist.</span>';
    }
    $stmt->close();
}

if ($user_id) {
    $sql = "SELECT n.novel_id, n.title, n.genre, n.description, n.cover_image FROM bookmarks w JOIN novel n ON w.novel_id = n.novel_id WHERE w.user_id = ? ORDER BY w.added_at DESC";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('s', $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $wishlist[] = $row;
        }
    }
    $stmt->close();
} else {
    $message = 'You must be logged in to view your wishlist.';
}
$selected_genre = '';
$genres = ["Romance", "Fantasy", "Action", "Drama", "Comedy", "Horror", "Mystery", "Sci-Fi", "Adventure"];
?>
<style>
.novel-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
    gap: 32px;
    margin: 48px 0 0 0;
    padding: 0 24px 48px 24px;
    width: 100%;
    max-width: 900px;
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
    min-height: 320px;
    transition: box-shadow 0.2s, border 0.2s;
    position: relative;
}
.novel-card:hover {
    box-shadow: 0 6px 24px rgba(173, 20, 87, 0.13);
    border: 2px solid #ad1457;
}
.novel-image {
    width: 120px;
    height: 160px;
    object-fit: cover;
    border-radius: 12px;
    margin-bottom: 15px;
    box-shadow: 0 4px 12px rgba(173, 20, 87, 0.15);
    border: 2px solid #f8bbd0;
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

.novel-actions {
    display: flex;
    flex-direction: column;
    gap: 6px;
    margin-top: auto;
    width: 100%;
    align-items: center;
    justify-content: center;
}
.centered-container {
    width: 100vw;
    display: flex;
    flex-direction: column;
    align-items: center;
    margin: 0;
    padding: 0;
}
</style>
<link rel="stylesheet" href="style.css">
<?php include 'topbar.php'; ?>
<div class="centered-container">
    <div class="page-container" style="margin-top: 32px; width: 100%; max-width: 900px; box-sizing: border-box;">
        <h2 style="text-align:center;">My Bookmarks</h2>
        <?php if ($message): ?>
            <div style="text-align:center; margin-bottom:18px;"> <?php echo $message; ?> </div>
        <?php elseif (empty($wishlist)): ?>
            <p style="color:#ad1457; text-align:center; font-size:1.1em; font-weight:500;">Your wishlist is empty.</p>
        <?php else: ?>
            <div class="novel-grid">
                <?php foreach ($wishlist as $novel): ?>
                    <div class="novel-card">
                        <form method="post" style="position:absolute;top:10px;left:10px;z-index:2;">
                            <input type="hidden" name="remove_wishlist" value="1">
                            <input type="hidden" name="novel_id" value="<?php echo htmlspecialchars($novel['novel_id']); ?>">
                            <button type="submit" class="remove-btn" onclick="return confirm('Remove this novel from wishlist?')" title="Remove from wishlist">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                                <path d="M2 2a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v13.5a.5.5 0 0 1-.74.439L8 13.069l-5.26 2.87A.5.5 0 0 1 2 15.5V2zm2-1a1 1 0 0 0-1 1v12.566l4.76-2.598a.5.5 0 0 1 .48 0L14 14.566V2a1 1 0 0 0-1-1H4z"/>
                            </svg>
                            </button>
                        </form>
                        <?php if (!empty($novel['cover_image'])): ?>
                            <img src="getImage.php?novel_id=<?php echo urlencode($novel['novel_id']); ?>" alt="<?php echo htmlspecialchars($novel['title']); ?> Cover" class="novel-image">
                        <?php else: ?>
                            <div class="novel-image" style="background: linear-gradient(135deg, #f8bbd0 0%, #ffe4ec 100%); display: flex; align-items: center; justify-content: center; color: #ad1457; font-size: 2em; font-weight: bold;">📚</div>
                        <?php endif; ?>
                        <div class="novel-title"><?php echo htmlspecialchars($novel['title']); ?></div>
                        <div class="novel-genre">Genre: <?php echo htmlspecialchars($novel['genre']); ?></div>
                        <div class="novel-desc"><?php echo htmlspecialchars($novel['description']); ?></div>
                        <div class="novel-actions">
                            <a href="addToHistory.php?novel_id=<?php echo urlencode($novel['novel_id']); ?>&source=wishlist" class="btn">Read More</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div> 