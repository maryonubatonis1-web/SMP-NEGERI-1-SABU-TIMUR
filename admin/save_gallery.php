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
    $image_path = sanitize($_POST['image_path'] ?? '');
    $description = sanitize($_POST['description'] ?? '');
    $id = isset($_POST['id']) ? (int)$_POST['id'] : null;

    if (empty($title) || empty($image_path)) {
        echo json_encode(['success' => false, 'message' => 'Title and image path are required']);
        exit;
    }

    if ($id) {
        // Update existing gallery item
        $stmt = $conn->prepare("UPDATE gallery SET title = ?, image_path = ?, description = ? WHERE id = ?");
        $stmt->bind_param("sssi", $title, $image_path, $description, $id);
        $success = $stmt->execute();
        $message = $success ? 'Gallery item updated successfully' : 'Failed to update gallery item';
    } else {
        // Insert new gallery item
        $uploaded_by = $_SESSION['user_id'];
        $stmt = $conn->prepare("INSERT INTO gallery (title, image_path, description, uploaded_by) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("sssi", $title, $image_path, $description, $uploaded_by);
        $success = $stmt->execute();
        $message = $success ? 'Gallery item added successfully' : 'Failed to add gallery item';
    }

    echo json_encode(['success' => $success, 'message' => $message]);
} else {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
}
?>
