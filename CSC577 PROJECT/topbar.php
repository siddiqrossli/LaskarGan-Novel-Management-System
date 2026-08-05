<?php
if (!isset($genres)) {
    $genres = ["Romance", "Fantasy", "Action", "Drama", "Comedy", "Horror", "Mystery", "Sci-Fi", "Adventure"];
}
if (!isset($selected_genre)) {
    $selected_genre = '';
}
?>
<?php 
$current_page = basename($_SERVER['PHP_SELF']); 
$source = isset($_GET['source']) ? $_GET['source'] : '';
$is_bookmarks_active = ($current_page == 'wishlist.php') || ($source == 'wishlist');
$is_history_active = ($current_page == 'history.php') || ($source == 'history');
?>
<style>
.topbar {
    width: 100%;
    background: #f8bbd0;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 0 32px;
    box-shadow: 0 2px 8px rgba(248, 187, 208, 0.13);
    height: 80px;
    position: sticky;
    top: 0;
    z-index: 10;
}
.topbar-inner {
    width: 100%;
    max-width: 1200px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    position: relative;
}
.topbar-logo {
    display: flex;
    align-items: center;
    margin-right: 24px;
}
.topbar-logo img {
    height: 76px;
    width: auto;
    border-radius: 10px;
    box-shadow: 0 1px 4px rgba(173, 20, 87, 0.08);
}
.topbar-center {
    position: absolute;
    left: 40%;
    transform: translateX(-40%);
    display: flex;
    align-items: center;
    gap: 24px;
}
.topbar .nav {
    display: flex;
    align-items: center;
    gap: 24px;
}
.topbar .nav-link {
    color: #ad1457;
    text-decoration: none;
    font-weight: 600;
    font-size: 1.08em;
    padding: 8px 18px;
    border-radius: 18px;
    transition: background 0.2s, color 0.2s;
    position: relative;
}
.topbar .nav-link:hover, .topbar .nav-link.active {
    background: #fff0f6;
    color: #880e4f;
}
.topbar .dropdown {
    position: relative;
}
.topbar .dropdown-content {
    display: none;
    position: absolute;
    left: 0;
    top: 38px;
    background: #fff0f6;
    min-width: 140px;
    box-shadow: 0 2px 8px rgba(248, 187, 208, 0.13);
    border-radius: 10px;
    z-index: 20;
}
.topbar .dropdown:hover .dropdown-content {
    display: block;
}
.topbar .dropdown-content a {
    color: #ad1457;
    padding: 10px 18px;
    display: block;
    text-decoration: none;
    border-radius: 10px;
    transition: background 0.2s;
}
.topbar .dropdown-content a.selected, .topbar .dropdown-content a:hover {
    background: #f8bbd0;
    color: #880e4f;
}
.logout-btn {
    background: #ad1457;
    color: #fff0f6;
    border: none;
    border-radius: 18px;
    padding: 8px 24px;
    font-weight: 600;
    font-size: 1.08em;
    margin-left: auto;
    cursor: pointer;
    transition: background 0.2s;
    text-decoration: none;
    display: inline-block;
}
.logout-btn:hover {
    background: #880e4f;
    color: #fff0f6;
}
</style>
<div class="topbar">
    <div class="topbar-inner">
        <div class="topbar-center">
            <div class="nav">
                <a href="readerDashboard.php" class="logo-link" style="display:flex;align-items:center;margin-right:10px;"><img src="image/logo.png" alt="Logo" style="height:76px;width:auto;border-radius:10px;box-shadow:0 1px 4px rgba(173,20,87,0.08);"></a>
                <a href="readerDashboard.php" class="nav-link<?php if ($current_page == 'readerDashboard.php') echo ' active'; ?>">Home</a>
                <a href="aboutUs.php" class="nav-link<?php if ($current_page == 'aboutUs.php') echo ' active'; ?>">About</a>
                <a href="recommend.php" class="nav-link<?php if ($current_page == 'recommend.php') echo ' active'; ?>">Recommendations</a>
                <a href="wishlist.php" class="nav-link<?php if ($is_bookmarks_active) echo ' active'; ?>">Bookmarks</a>
                <a href="history.php" class="nav-link<?php if ($is_history_active) echo ' active'; ?>">History</a>
                <div class="dropdown nav-link">
                    Genre
                    <div class="dropdown-content">
                        <?php foreach ($genres as $genre): ?>
                            <a href="readerDashboard.php?genre=<?php echo urlencode($genre); ?>"<?php if ($selected_genre === $genre) echo ' class="selected"'; ?>><?php echo htmlspecialchars($genre); ?></a>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
        <a href="user_login.php" class="logout-btn">Logout</a>
    </div>
</div> 