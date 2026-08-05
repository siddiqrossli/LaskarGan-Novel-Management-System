<?php
require_once 'database.php';
session_start();
// Only allow authors
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'author') {
    header('Location: user_login.php');
    exit();
}
$user_id = $_SESSION['user_id'];
$message = '';
$genres = ["Romance", "Fantasy", "Action", "Drama", "Comedy", "Horror", "Mystery", "Sci-Fi", "Adventure"];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title']);
    $genre = $_POST['genre'];
    $description = trim($_POST['description']);
    $content = trim($_POST['content']);
    $imageData = null;
    $imageType = null;
    if (isset($_FILES['cover_image']) && $_FILES['cover_image']['tmp_name']) {
        $allowedTypes = ['image/jpeg', 'image/png'];
        $imageType = $_FILES['cover_image']['type'];
        if (in_array($imageType, $allowedTypes)) {
            $imageData = file_get_contents($_FILES['cover_image']['tmp_name']);
        } else {
            $message = '<span style="color:#d32f2f;font-weight:600;font-size:1.1em;">Only JPG and PNG images are allowed.</span>';
        }
    }
    if (!$message) {
        // Generate novel_id (NV001, NV002, ...)
        $prefix = 'NV';
        $max_attempts = 10000;
        $new_id_num = 1;
        do {
            $novel_id = $prefix . str_pad($new_id_num, 3, '0', STR_PAD_LEFT);
            $stmt_check = $conn->prepare("SELECT novel_id FROM novel WHERE novel_id = ?");
            $stmt_check->bind_param('s', $novel_id);
            $stmt_check->execute();
            $stmt_check->store_result();
            $exists = $stmt_check->num_rows > 0;
            $stmt_check->close();
            if (!$exists) break;
            $new_id_num++;
        } while ($new_id_num < $max_attempts);
        // Insert novel
        $stmt = $conn->prepare("INSERT INTO novel (novel_id, user_id, title, genre, description, content, status, cover_image, cover_image_type, novel_reads) VALUES (?, ?, ?, ?, ?, ?, 'published', ?, ?, 0)");
        $stmt->bind_param('ssssssss', $novel_id, $user_id, $title, $genre, $description, $content, $imageData, $imageType);
        if ($stmt->execute()) {
            $message = '<span style="color:#388e3c;font-weight:600;font-size:1.1em;">Novel added successfully!</span>';
        } else {
            $message = '<span style="color:#d32f2f;font-weight:600;font-size:1.1em;">Failed to add novel.</span>';
        }
        $stmt->close();
    }
}
?>
<link rel="stylesheet" href="style.css">
<?php include 'authorTopbar.php'; ?>
<div class="centered-container">
    <div class="page-container" style="margin-top: 32px; width: 100%; max-width: 700px; box-sizing: border-box;">
        <h2 style="text-align:center;">Add New Novel</h2>
        <h3 style="text-align:center; color: #ad1457;">What do you have in mind?</h3>
        <?php if ($message) echo '<div style="text-align:center; margin-bottom:18px;">' . $message . '</div>'; ?>
        <form method="post" enctype="multipart/form-data">
            <label for="title">Title:</label>
            <input type="text" id="title" name="title" required>
            <label for="genre">Genre:</label>
            <select id="genre" name="genre" required>
                <?php foreach ($genres as $g): ?>
                    <option value="<?php echo htmlspecialchars($g); ?>"><?php echo htmlspecialchars($g); ?></option>
                <?php endforeach; ?>
            </select>
            <label for="description">Synopsis:</label>
            <textarea id="description" name="description" rows="5" required style="resize:vertical; min-width:100%;"></textarea>
            <label for="content">Content:</label>
            <textarea id="content" name="content" rows="18" required style="resize:vertical; min-width:100%;"></textarea>
            <label for="cover_image">Cover Image (JPG/PNG):</label>
            <input type="file" id="cover_image" name="cover_image" accept="image/jpeg,image/png">
            <button type="submit">Add Novel</button>
        </form>
    </div>
</div> 