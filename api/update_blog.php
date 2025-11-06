<?php
session_start();
require_once '../config/database.php';
require_once '../includes/auth.php';
require_once '../includes/functions.php';

header('Content-Type: application/json');

// Check if user is logged in
if (!isLoggedIn()) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $blog_id = intval($_POST['blog_id'] ?? 0);
    $title = sanitize($_POST['title'] ?? '');
    $content = $_POST['content'] ?? '';
    $user_id = getUserId();
    
    // Validation
    if (empty($title) || empty($content) || $blog_id === 0) {
        echo json_encode(['success' => false, 'message' => 'Invalid data']);
        exit();
    }
    
    // Check if blog belongs to user
    $stmt = $conn->prepare("SELECT user_id FROM blogPost WHERE id = ?");
    $stmt->bind_param("i", $blog_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 0) {
        echo json_encode(['success' => false, 'message' => 'Blog not found']);
        exit();
    }
    
    $blog = $result->fetch_assoc();
    if ($blog['user_id'] !== $user_id) {
        echo json_encode(['success' => false, 'message' => 'You can only edit your own blogs']);
        exit();
    }
    
    // Update blog post
    $stmt = $conn->prepare("UPDATE blogPost SET title = ?, content = ? WHERE id = ?");
    $stmt->bind_param("ssi", $title, $content, $blog_id);
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Blog updated successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to update blog']);
    }
    
    $stmt->close();
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}

$conn->close();
?>