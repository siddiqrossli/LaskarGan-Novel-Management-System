<?php
require_once 'database.php';
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'author') {
    header('Location: user_login.php');
    exit();
}
$user_id = $_SESSION['user_id'];
$message = '';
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
$selected_novel_id = isset($_GET['novel_id']) ? $_GET['novel_id'] : (isset($_POST['novel_id']) ? $_POST['novel_id'] : '');
// Handle delete
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_novel']) && $selected_novel_id) {
    // Double-check ownership
    $stmt = $conn->prepare("DELETE FROM novel WHERE novel_id = ? AND user_id = ?");
    $stmt->bind_param('ss', $selected_novel_id, $user_id);
    if ($stmt->execute() && $stmt->affected_rows > 0) {
        $message = '<span style="color:#388e3c;font-weight:600;font-size:1.1em;">Novel deleted successfully!</span>';
        // Remove from local list
        $novels = array_filter($novels, function($n) use ($selected_novel_id) { return $n['novel_id'] !== $selected_novel_id; });
        $selected_novel_id = '';
    } else {
        $message = '<span style="color:#d32f2f;font-weight:600;font-size:1.1em;">Failed to delete novel or you do not own this novel.</span>';
    }
    $stmt->close();
}
?>
<link rel="stylesheet" href="style.css">
<?php include 'authorTopbar.php'; ?>
<div class="centered-container">
    <div class="page-container" style="margin-top: 32px; width: 100%; max-width: 700px; box-sizing: border-box;">
        <h2 style="text-align:center;">Delete Novel</h2>
        <?php if ($message) echo '<div style="text-align:center; margin-bottom:18px;">' . $message . '</div>'; ?>
        <form method="post" style="margin-bottom: 24px; text-align:center;">
            <label for="novel_id">Select a novel to delete:</label>
            <select id="novel_id" name="novel_id" required>
                <option value="">-- Select Novel --</option>
                <?php foreach ($novels as $n): ?>
                    <option value="<?php echo htmlspecialchars($n['novel_id']); ?>"<?php if ($selected_novel_id === $n['novel_id']) echo ' selected'; ?>><?php echo htmlspecialchars($n['title']); ?></option>
                <?php endforeach; ?>
            </select>
            <button type="submit" name="delete_novel" style="background:#d32f2f; color:#fff; margin-left:12px;">Delete Novel</button>
        </form>
        <?php if ($selected_novel_id): ?>
            <div style="text-align:center; color:#d32f2f; font-weight:500;">Are you sure you want to delete this novel? This action cannot be undone.</div>
        <?php endif; ?>
    </div>
</div> 