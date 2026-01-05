<?php
require_once '../config.php';

// Check if user is logged in and is admin
if (!is_logged_in() || !is_admin()) {
    http_response_code(403);
    exit('Unauthorized');
}

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = sanitize($_POST['title'] ?? '');
    $content = sanitize($_POST['content'] ?? '');
    $image = sanitize($_POST['image'] ?? '');
    $id = isset($_POST['id']) ? (int)$_POST['id'] : null;

    if (empty($title) || empty($content)) {
        echo json_encode(['success' => false, 'message' => 'Title and content are required']);
        exit;
    }

    if ($id) {
        // Update existing news
        $stmt = $conn->prepare("UPDATE news SET title = ?, content = ?, image = ?, updated_at = NOW() WHERE id = ?");
        $stmt->bind_param("sssi", $title, $content, $image, $id);
        $success = $stmt->execute();
        $message = $success ? 'News updated successfully' : 'Failed to update news';
    } else {
        // Insert new news
        $author_id = $_SESSION['user_id'];
        $stmt = $conn->prepare("INSERT INTO news (title, content, image, author_id) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("sssi", $title, $content, $image, $author_id);
        $success = $stmt->execute();
        $message = $success ? 'News added successfully' : 'Failed to add news';
    }

    echo json_encode(['success' => $success, 'message' => $message]);
} else {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
}
?>
