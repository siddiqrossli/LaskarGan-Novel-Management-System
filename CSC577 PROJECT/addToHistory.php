<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once 'database.php';
session_start();

$user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : '';
$novel_id = isset($_GET['novel_id']) ? $_GET['novel_id'] : '';

if (!$user_id || !$novel_id) {
    die('Missing user_id or novel_id');
}

// Check if already in history
$stmt = $conn->prepare("SELECT history_id FROM history WHERE user_id = ? AND novel_id = ?");
$stmt->bind_param('ss', $user_id, $novel_id);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows == 0) {
    $stmt->close();
    $stmt = $conn->prepare("INSERT INTO history (user_id, novel_id) VALUES (?, ?)");
    $stmt->bind_param('ss', $user_id, $novel_id);
    $stmt->execute();
    if ($stmt->error) {
        die("SQL Insert Error: " . $stmt->error);
    }
}
$stmt->close();

$redirect = "readNovel.php?novel_id=" . urlencode($novel_id);
if (isset($_GET['source'])) {
    $redirect .= "&source=" . urlencode($_GET['source']);
}
header("Location: $redirect");
exit;