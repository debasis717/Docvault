<?php
require_once 'includes/auth.php';
requireLogin();
require_once 'config/database.php';

if (!isset($_GET['id'])) {
    header("Location: dashboard.php");
    exit();
}

$id = (int)$_GET['id'];
$user_id = $_SESSION['user_id'];

$stmt = $pdo->prepare("SELECT filename FROM documents WHERE id = ? AND user_id = ?");
$stmt->execute([$id, $user_id]);
$doc = $stmt->fetch();

if ($doc) {
    $file_path = 'uploads/' . $doc['filename'];
    if (file_exists($file_path)) {
        unlink($file_path);
    }
    
    $stmt = $pdo->prepare("DELETE FROM documents WHERE id = ? AND user_id = ?");
    $stmt->execute([$id, $user_id]);
}

header("Location: dashboard.php?success=deleted");
exit();
?>