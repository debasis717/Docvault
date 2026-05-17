<?php 
// Use full path to avoid issues
require_once __DIR__ . '/auth.php'; 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DocVault - Document Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="dashboard.php">📚 DocVault</a>
            
            <?php if(isLoggedIn()): ?>
            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="dashboard.php">Dashboard</a>
                <a class="nav-link" href="upload.php">Upload</a>
                <a class="nav-link" href="search.php">Search</a>
                <a class="nav-link text-danger" href="logout.php">Logout</a>
            </div>
            <?php endif; ?>
        </div>
    </nav>
    <div class="container mt-4">