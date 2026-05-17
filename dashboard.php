<?php
require_once 'includes/auth.php';
requireLogin();
require_once 'config/database.php';
require_once 'includes/functions.php';

$user_id = $_SESSION['user_id'];

// Fetch user's documents
$stmt = $pdo->prepare("SELECT * FROM documents WHERE user_id = ? ORDER BY uploaded_at DESC");
$stmt->execute([$user_id]);
$documents = $stmt->fetchAll();
?>

<?php include 'includes/header.php'; ?>

<h2>Welcome, <?= htmlspecialchars($_SESSION['username']) ?> 👋</h2>
<p class="lead">Your Digital Documents</p>

<div class="row">
    <div class="col-md-12">
        <a href="upload.php" class="btn btn-success mb-3">
            <i class="fas fa-upload"></i> Upload New Document
        </a>

        <?php if (count($documents) > 0): ?>
            <table class="table table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>Document</th>
                        <th>Category</th>
                        <th>Size</th>
                        <th>Uploaded</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($documents as $doc): ?>
                    <tr>
                        <td>
                            <?= getFileIcon(strtolower(pathinfo($doc['filename'], PATHINFO_EXTENSION))) ?>
                            <strong><?= htmlspecialchars($doc['original_name']) ?></strong>
                            <br><small><?= htmlspecialchars($doc['description'] ?? '') ?></small>
                        </td>
                        <td><?= htmlspecialchars($doc['category'] ?? 'Uncategorized') ?></td>
                        <td><?= number_format($doc['file_size'] / 1024, 2) ?> KB</td>
                        <td><?= date('d M Y', strtotime($doc['uploaded_at'])) ?></td>
                        <td>
                            <a href="download.php?id=<?= $doc['id'] ?>" class="btn btn-sm btn-primary">Download</a>
                            <a href="delete.php?id=<?= $doc['id'] ?>" class="btn btn-sm btn-danger" 
                               onclick="return confirm('Delete this document?')">Delete</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <div class="alert alert-info">No documents yet. Upload your first document!</div>
        <?php endif; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>