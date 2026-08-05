<?php
require_once 'database.php';
session_start();
// Genre filter
$selected_genre = isset($_GET['genre']) ? $_GET['genre'] : '';
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$novels = [];
$params = [];
$where = ["status = 'published'"];
$sql = "SELECT novel_id, title, genre, description, cover_image FROM novel";

$user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : '';
$novel_id = isset($_POST['novel_id']) ? $_POST['novel_id'] : (isset($_GET['novel_id']) ? $_GET['novel_id'] : '');

if ($selected_genre) {
    $where[] = "genre = ?";
    $params[] = $selected_genre;
}
if ($search) {
    $where[] = "title LIKE ?";
    $params[] = "%$search%";
}
if ($where) {
    $sql .= " WHERE " . implode(" AND ", $where);
}
$sql .= " ORDER BY upload_date DESC";

if ($params) {
    $stmt = $conn->prepare($sql);
    $types = str_repeat('s', count($params));
    $stmt->bind_param($types, ...$params);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $novels[] = $row;
        }
    }
    $stmt->close();
} else {
    $result = $conn->query($sql);
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $novels[] = $row;
        }
    }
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
$genres = ["Romance", "Fantasy", "Action", "Drama", "Comedy", "Horror", "Mystery", "Sci-Fi", "Adventure"];
?>
<link rel="stylesheet" href="style.css">
<style>
.search-bar-header {
    width: 100%;
    max-width: 1200px;
    margin: 36px auto 0 auto;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 10px;
}
.laskar-gan-title {
    font-size: 2.6em;
    font-weight: 900;
    color: #fff;
    letter-spacing: 3px;
    font-family: 'Segoe UI', Arial, sans-serif;
    text-shadow: 0 4px 18px rgba(173, 20, 87, 0.25), 0 1.5px 0 #ad1457;
    margin: 0;
    line-height: 1.1;
    text-align: center;
}
.search-bar-wrapper {
    width: 100%;
    max-width: 1200px;
    margin: 18px auto 0 auto;
    display: flex;
    justify-content: flex-end;
}
.search-bar {
    display: flex;
    align-items: stretch;
    gap: 8px;
}
.search-bar input[type="text"],
.search-bar button {
    height: 44px;
    box-sizing: border-box;
    font-size: 1em;
    border-radius: 16px;
    border: 1.5px solid #f8bbd0;
    margin: 0;
    outline: none;
}
.search-bar input[type="text"] {
    background: #fff0f6;
    border-right: none;
}
.search-bar button {
    background: #ad1457;
    color: #fff0f6;
    border-left: none;
    font-weight: 600;
    cursor: pointer;
    transition: background 0.2s;
    padding: 0 24px;
    display: flex;
    align-items: center;
}
.search-bar button:hover {
    background: #880e4f;
}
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
    position: relative; /* Added for positioning the form */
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
</style>
<?php include 'topbar.php'; ?>
<div class="search-bar-header">
    <div class="laskar-gan-title">Laskar Gan Novel System</div>
    <div class="search-bar-wrapper" style="margin:0;max-width:none;width:100%;display:flex;justify-content:center;">
        <form class="search-bar" action="readerDashboard.php" method="GET">
            <?php if ($selected_genre): ?>
                <input type="hidden" name="genre" value="<?php echo htmlspecialchars($selected_genre); ?>">
            <?php endif; ?>
            <input type="text" name="search" placeholder="Search novel..." value="<?php echo htmlspecialchars($search); ?>">
            <button type="submit">Search</button>
        </form>
    </div>
</div>
<div class="centered-container">
    <div class="page-container" style="margin-top: 32px; width: 100%; max-width: 1200px; box-sizing: border-box;">
        <h2>Welcome, <?php echo isset($_SESSION['username']) ? htmlspecialchars($_SESSION['username']) : 'Reader'; ?>!</h2>
        <?php if ($selected_genre): ?>
            <p>Showing novels in <b><?php echo htmlspecialchars($selected_genre); ?></b> genre. <a href="readerDashboard.php" style="color:#ad1457; text-decoration:underline;">Show all</a></p>
        <?php elseif ($search): ?>
            <p>Search results for <b><?php echo htmlspecialchars($search); ?></b>.</p>
        <?php else: ?>
            <p>Browse the latest novels below or use the search bar above.</p>
        <?php endif; ?>
        <div class="novel-grid">
            <?php foreach ($novels as $novel): ?>
                <div class="novel-card">
                    <?php if (!empty($novel['cover_image'])): ?>
                        <img src="getImage.php?novel_id=<?php echo urlencode($novel['novel_id']); ?>" alt="Cover" class="novel-cover" style="width:100%;max-width:180px;border-radius:12px;margin-bottom:12px;object-fit:cover;aspect-ratio:3/4;">
                    <?php endif; ?>
                    <form method="post" style="position:absolute;top:10px;left:10px;z-index:2;">
                        <input type="hidden" name="novel_id" value="<?php echo htmlspecialchars($novel['novel_id']); ?>">
                        <input type="hidden" name="add_wishlist" value="1">
                        <button type="submit" class="remove-btn" title="Add to Bookmarks">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                                <path d="M2 2a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v13.5a.5.5 0 0 1-.74.439L8 13.069l-5.26 2.87A.5.5 0 0 1 2 15.5V2zm2-1a1 1 0 0 0-1 1v12.566l4.76-2.598a.5.5 0 0 1 .48 0L14 14.566V2a1 1 0 0 0-1-1H4z"/>
                            </svg>
                        </button>
                    </form>
                    <div class="novel-title"><?php echo htmlspecialchars($novel['title']); ?></div>
                    <div class="novel-genre">Genre: <?php echo htmlspecialchars($novel['genre']); ?></div>
                    <a href="addToHistory.php?novel_id=<?php echo urlencode($novel['novel_id']); ?>" class="btn">Read More</a>
                </div>
            <?php endforeach; ?>
            <?php if (empty($novels)): ?>
                <div style="grid-column: 1 / -1; text-align: center; color: #ad1457; font-size: 1.2em;">No novels found.</div>
            <?php endif; ?>
        </div>
    </div>
</div> 