<?php $current_page = basename($_SERVER['PHP_SELF']); ?>
<style>
.author-topbar {
    width: 100%;
    background: #f8bbd0;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 0 32px;
    box-shadow: 0 2px 8px rgba(248, 187, 208, 0.13);
    height: 60px;
    position: sticky;
    top: 0;
    z-index: 10;
}
.author-topbar-inner {
    width: 100%;
    max-width: 1200px;
    display: flex;
    align-items: center;
    justify-content: center;
    position: relative;
}
.author-topbar .nav {
    display: flex;
    align-items: center;
    gap: 24px;
}
.author-topbar .nav-link {
    color: #ad1457;
    text-decoration: none;
    font-weight: 600;
    font-size: 1.08em;
    padding: 8px 18px;
    border-radius: 18px;
    transition: background 0.2s, color 0.2s;
    position: relative;
}
.author-topbar .nav-link:hover, .author-topbar .nav-link.active {
    background: #fff0f6;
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
    cursor: pointer;
    transition: background 0.2s;
    text-decoration: none;
    display: inline-block;
    position: absolute;
    right: 0;
}
.logout-btn:hover {
    background: #880e4f;
    color: #fff0f6;
}
</style>
<div class="author-topbar">
    <div class="author-topbar-inner">
        <div class="nav">
            <a href="authorDashboard.php" class="logo-link" style="display:flex;align-items:center;margin-right:10px;"><img src="image/logo.png" alt="Logo" style="height:76px;width:auto;border-radius:10px;box-shadow:0 1px 4px rgba(173,20,87,0.08);"></a>
            <a href="authorDashboard.php" class="nav-link<?php if ($current_page == 'authorDashboard.php') echo ' active'; ?>">Home</a>
            <a href="addNovel.php" class="nav-link<?php if ($current_page == 'addNovel.php') echo ' active'; ?>">Add Novel</a>
            <a href="editNovel.php" class="nav-link<?php if ($current_page == 'editNovel.php') echo ' active'; ?>">Edit Novel</a>
            <a href="deleteNovel.php" class="nav-link<?php if ($current_page == 'deleteNovel.php') echo ' active'; ?>">Delete Novel</a>
            <a href="viewReviews.php" class="nav-link<?php if ($current_page == 'viewReviews.php') echo ' active'; ?>">View Reviews</a>
        </div>
        <a href="user_login.php" class="logout-btn">Logout</a>
    </div>
</div> 