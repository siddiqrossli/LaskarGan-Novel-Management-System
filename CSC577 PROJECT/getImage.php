<?php
require_once 'database.php';
$novel_id = isset($_GET['novel_id']) ? $_GET['novel_id'] : '';
if ($novel_id) {
    $stmt = $conn->prepare("SELECT cover_image, cover_image_type FROM novel WHERE novel_id = ?");
    $stmt->bind_param('s', $novel_id);
    $stmt->execute();
    $stmt->store_result();
    if ($stmt->num_rows > 0) {
        $stmt->bind_result($image, $type);
        $stmt->fetch();
        if ($image) {
            header("Content-Type: $type");
            echo $image;
            exit;
        }
    }
    $stmt->close();
}
// If not found, output a 1x1 transparent gif
header('Content-Type: image/gif');
echo base64_decode('R0lGODlhAQABAIAAAAAAAP///ywAAAAAAQABAAACAUwAOw=='); 