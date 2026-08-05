<?php
require_once 'database.php';
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'author') {
    header('Location: user_login.php');
    exit();
}
$user_id = $_SESSION['user_id'];
$message = '';
$genres = ["Romance", "Fantasy", "Action", "Drama", "Comedy", "Horror", "Mystery", "Sci-Fi", "Adventure"];
$status_options = ["published", "draft"];

// Fetch author's novels
$novels = [];
$sql = "SELECT novel_id, title FROM novel WHERE user_id = ? ORDER BY upload_date DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param('s', $user_id);
$stmt->execute();
$result = $stmt->get_result();
while ($row = $result->fetch_assoc()) {
    $novels[] = $row;
}
$stmt->close();

// Get selected novel
$selected_novel_id = isset($_GET['novel_id']) ? $_GET['novel_id'] : (isset($_POST['novel_id']) ? $_POST['novel_id'] : '');
$novel = null;
if ($selected_novel_id) {
    $stmt = $conn->prepare("SELECT * FROM novel WHERE novel_id = ? AND user_id = ?");
    $stmt->bind_param('ss', $selected_novel_id, $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result && $row = $result->fetch_assoc()) {
        $novel = $row;
    }
    $stmt->close();
}

// Handle edit submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit_novel'])) {
    $title = trim($_POST['title']);
    $genre = $_POST['genre'];
    $description = trim($_POST['description']);
    $content = trim($_POST['content']);
    $status = $_POST['status'];
    $imageData = null;
    $imageType = null;
    $updateImage = false;
    if (isset($_FILES['cover_image']) && $_FILES['cover_image']['tmp_name']) {
        $allowedTypes = ['image/jpeg', 'image/png'];
        $imageType = $_FILES['cover_image']['type'];
        if (in_array($imageType, $allowedTypes)) {
            $imageData = file_get_contents($_FILES['cover_image']['tmp_name']);
            $updateImage = true;
        } else {
            $message = '<span style="color:#d32f2f;font-weight:600;font-size:1.1em;">Only JPG and PNG images are allowed.</span>';
        }
    }
    if (!$message) {
        if ($updateImage) {
            $stmt = $conn->prepare("UPDATE novel SET title=?, genre=?, description=?, content=?, status=?, cover_image=?, cover_image_type=?, last_updated=NOW() WHERE novel_id=? AND user_id=?");
            $stmt->bind_param('sssssssss', $title, $genre, $description, $content, $status, $imageData, $imageType, $selected_novel_id, $user_id);
        } else {
            $stmt = $conn->prepare("UPDATE novel SET title=?, genre=?, description=?, content=?, status=?, last_updated=NOW() WHERE novel_id=? AND user_id=?");
            $stmt->bind_param('sssssss', $title, $genre, $description, $content, $status, $selected_novel_id, $user_id);
        }
        if ($stmt->execute()) {
            $message = '<span style="color:#388e3c;font-weight:600;font-size:1.1em;">Novel updated successfully!</span>';
            $novel['title'] = $title;
            $novel['genre'] = $genre;
            $novel['description'] = $description;
            $novel['content'] = $content;
            $novel['status'] = $status;
            if ($updateImage) {
                $novel['cover_image'] = $imageData;
                $novel['cover_image_type'] = $imageType;
            }
        } else {
            $message = '<span style="color:#d32f2f;font-weight:600;font-size:1.1em;">Failed to update novel.</span>';
        }
        $stmt->close();
    }
}
?>
<link rel="stylesheet" href="style.css">
<?php include 'authorTopbar.php'; ?>
<div class="centered-container">
    <div class="page-container" style="margin-top: 32px; width: 100%; max-width: 700px; box-sizing: border-box;">
        <h2 style="text-align:center;">Edit Novel</h2>
        <?php if ($message) echo '<div style="text-align:center; margin-bottom:18px;">' . $message . '</div>'; ?>
        <form method="get" style="margin-bottom: 24px; text-align:center;">
            <label for="novel_id">Select a novel to edit:</label>
            <select id="novel_id" name="novel_id" onchange="this.form.submit()" required>
                <option value="">-- Select Novel --</option>
                <?php foreach ($novels as $n): ?>
                    <option value="<?php echo htmlspecialchars($n['novel_id']); ?>"<?php if ($selected_novel_id === $n['novel_id']) echo ' selected'; ?>><?php echo htmlspecialchars($n['title']); ?></option>
                <?php endforeach; ?>
            </select>
        </form>
        <?php if ($novel): ?>
        <form method="post" enctype="multipart/form-data">
            <input type="hidden" name="novel_id" value="<?php echo htmlspecialchars($novel['novel_id']); ?>">
            <input type="hidden" name="edit_novel" value="1">
            <label for="title">Title:</label>
            <input type="text" id="title" name="title" value="<?php echo htmlspecialchars($novel['title']); ?>" required>
            <label for="genre">Genre:</label>
            <select id="genre" name="genre" required>
                <?php foreach ($genres as $g): ?>
                    <option value="<?php echo htmlspecialchars($g); ?>"<?php if ($novel['genre'] === $g) echo ' selected'; ?>><?php echo htmlspecialchars($g); ?></option>
                <?php endforeach; ?>
            </select>
            <label for="description">Synopsis:</label>
            <textarea id="description" name="description" rows="5" required style="resize:vertical; min-width:100%;"><?php echo htmlspecialchars($novel['description']); ?></textarea>
            <label for="content">Content:</label>
            <textarea id="content" name="content" rows="18" required style="resize:vertical; min-width:100%;"><?php echo htmlspecialchars($novel['content']); ?></textarea>
            <label for="status">Status:</label>
            <select id="status" name="status" required>
                <?php foreach ($status_options as $s): ?>
                    <option value="<?php echo htmlspecialchars($s); ?>"<?php if ($novel['status'] === $s) echo ' selected'; ?>><?php echo htmlspecialchars($s); ?></option>
                <?php endforeach; ?>
            </select>
            <?php if (!empty($novel['cover_image'])): ?>
                <div style="text-align:center; margin-bottom:12px;">
                    <img src="getImage.php?novel_id=<?php echo htmlspecialchars($novel['novel_id']); ?>" alt="Current Cover" style="width:100%;max-width:180px;border-radius:12px;object-fit:cover;aspect-ratio:3/4;">
                </div>
            <?php endif; ?>
            <label for="cover_image">Change Cover Image (JPG/PNG):</label>
            <input type="file" id="cover_image" name="cover_image" accept="image/jpeg,image/png">
            <button type="submit">Submit Edit</button>
        </form>
        <?php endif; ?>
    </div>
</div> 