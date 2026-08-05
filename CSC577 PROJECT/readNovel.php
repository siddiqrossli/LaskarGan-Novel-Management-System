<?php
require_once 'database.php';
session_start();
$novel_id = isset($_GET['novel_id']) ? $_GET['novel_id'] : '';
$novel = null;
$message = '';
$already_in_wishlist = false;

// Check if user is logged in
$user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : '';

// Track read count when novel is accessed
if ($novel_id) {
    // Increment read count in the novel table
    $stmt = $conn->prepare("UPDATE novel SET novel_reads = novel_reads + 1 WHERE novel_id = ?");
    $stmt->bind_param('s', $novel_id);
    $stmt->execute();
    $stmt->close();
}

// Handle add to wishlist
if (isset($_POST['add_wishlist']) && $user_id && $novel_id) {
    // Check if already in wishlist
    $stmt = $conn->prepare("SELECT bookmarkid FROM bookmarks WHERE user_id = ? AND novel_id = ?");
    $stmt->bind_param('ss', $user_id, $novel_id);
    $stmt->execute();
    $stmt->store_result();
    if ($stmt->num_rows > 0) {
        $already_in_wishlist = true;
        $message = '<span style="color:#388e3c;font-weight:600;font-size:1.1em;">✅ Already in your wishlist.</span>';
    } else {
        $stmt->close();
        $stmt = $conn->prepare("INSERT INTO bookmarks (bookmarkid, user_id, novel_id) VALUES (NULL, ?, ?)");
        if ($stmt->bind_param('ss', $user_id, $novel_id) && $stmt->execute()) {
            $message = '<span style="color:#388e3c;font-weight:600;font-size:1.1em;">✅ Added to your wishlist!</span>';
            $already_in_wishlist = true;
        } else {
            $message = '<span style="color:#d32f2f;font-weight:600;font-size:1.1em;">Failed to add to wishlist.</span>';
        }
    }
    $stmt->close();
} elseif (isset($_POST['remove_wishlist']) && $user_id && $novel_id) {
    // Handle remove from wishlist
    $stmt = $conn->prepare("DELETE FROM bookmarks WHERE user_id = ? AND novel_id = ?");
    $stmt->bind_param('ss', $user_id, $novel_id);
    if ($stmt->execute()) {
        // Redirect back to wishlist instead of showing message
        header('Location: wishlist.php');
        exit;
    } else {
        $message = '<span style="color:#d32f2f;font-weight:600;font-size:1.1em;">❌ Failed to remove from wishlist.</span>';
    }
    $stmt->close();
} elseif ($user_id && $novel_id) {
    // Check if already in wishlist for button state
    $stmt = $conn->prepare("SELECT bookmarkid FROM bookmarks WHERE user_id = ? AND novel_id = ?");
    $stmt->bind_param('ss', $user_id, $novel_id);
    $stmt->execute();
    $stmt->store_result();
    if ($stmt->num_rows > 0) {
        $already_in_wishlist = true;
    }
    $stmt->close();
}

if ($novel_id) {
    $stmt = $conn->prepare("SELECT title, genre, description, content, cover_image FROM novel WHERE novel_id = ?");
    $stmt->bind_param('s', $novel_id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result && $row = $result->fetch_assoc()) {
        $novel = $row;
    }
    $stmt->close();
}
?>
<?php
$source = isset($_GET['source']) ? $_GET['source'] : '';
$active_section = ($source === 'bookmark') ? 'bookmark' : '';
?>
<?php include 'topbar.php'; ?>
<link rel="stylesheet" href="style.css">
<div class="page-container" style="max-width: 800px; margin-top: 40px;">
    <?php if ($novel): ?>
        <h2 style="margin-bottom: 10px; text-align:center;"><?php echo htmlspecialchars($novel['title']); ?></h2> 
        <?php if (!empty($novel['cover_image'])): ?>
            <div style="text-align:center; margin-bottom:18px;">
                <img src="getImage.php?novel_id=<?php echo htmlspecialchars($novel_id); ?>" alt="Cover" style="width:100%;max-width:220px;border-radius:12px;object-fit:cover;aspect-ratio:3/4;">
            </div>
        <?php endif; ?>
        <div style="color:#ad1457; font-weight:500; text-align:center; margin-bottom: 18px;">Genre: <?php echo htmlspecialchars($novel['genre']); ?></div>
        <div style="color:#6d214f; text-align:center; margin-bottom: 24px;"><i><?php echo htmlspecialchars($novel['description']); ?></i></div>
        <?php if ($message) echo '<div style="text-align:center; margin-bottom:18px;">' . $message . '</div>'; ?>
        <div style="background:#fff0f6; border-radius:14px; padding:28px 24px; color:#333; font-size:1.08em; line-height:1.7; box-shadow:0 2px 12px rgba(248,187,208,0.10);">
            <?php echo nl2br(htmlspecialchars($novel['content'])); ?>
        </div>
        <?php if ($user_id): ?>
            <?php if ($already_in_wishlist): ?>
                <!-- Remove from Bookmarks button -->
                <form method="post" style="display:inline-block;margin-bottom:18px;">
                    <input type="hidden" name="remove_wishlist" value="1">
                    <input type="hidden" name="novel_id" value="<?php echo htmlspecialchars($novel_id); ?>">
                    <button type="submit" class="remove-btn" title="Remove from Bookmarks" onclick="return confirm('Remove this novel from your bookmarks?')">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                            <path d="M2 2a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v13.5a.5.5 0 0 1-.74.439L8 13.069l-5.26 2.87A.5.5 0 0 1 2 15.5V2zm2-1a1 1 0 0 0-1 1v12.566l4.76-2.598a.5.5 0 0 1 .48 0L14 14.566V2a1 1 0 0 0-1-1H4z"/>
                        </svg>
                    </button>
                </form>
            <?php else: ?>
                <!-- Add to Bookmarks button -->
                <form method="post" style="display:inline-block;margin-bottom:18px;">
                    <input type="hidden" name="add_wishlist" value="1">
                    <input type="hidden" name="novel_id" value="<?php echo htmlspecialchars($novel_id); ?>">
                    <button type="submit" class="remove-btn" title="Add to Bookmarks">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                            <path d="M2 2a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v13.5a.5.5 0 0 1-.74.439L8 13.069l-5.26 2.87A.5.5 0 0 1 2 15.5V2zm2-1a1 1 0 0 0-1 1v12.566l4.76-2.598a.5.5 0 0 1 .48 0L14 14.566V2a1 1 0 0 0-1-1H4z"/>
                        </svg>
                    </button>
                </form>
            <?php endif; ?>
        <?php endif; ?>
        <div style="text-align:center; margin-top:32px;">
            <a href="readerDashboard.php" class="btn">&larr; Back to Dashboard</a>
        </div>
    <?php else: ?>
        <h2>Novel Not Found</h2>
        <div style="text-align:center; margin-top:32px;">
            <a href="readerDashboard.php" class="btn">&larr; Back to Dashboard</a>
        </div>
    <?php endif; ?>
</div> 