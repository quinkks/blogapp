<?php
session_start();
require_once '../config/database.php';
require_once '../includes/auth.php';

header('Content-Type: application/json');

// Check if user is logged in
if (!isLoggedIn()) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $blog_id = intval($_POST['blog_id'] ?? 0);
    $user_id = getUserId();
    
    if ($blog_id === 0) {
        echo json_encode(['success' => false, 'message' => 'Invalid blog ID']);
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
        echo json_encode(['success' => false, 'message' => 'You can only delete your own blogs']);
        exit();
    }
    
    // Delete blog post
    $stmt = $conn->prepare("DELETE FROM blogPost WHERE id = ?");
    $stmt->bind_param("i", $blog_id);
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Blog deleted successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to delete blog']);
    }
    
    $stmt->close();
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}

$conn->close();
?>