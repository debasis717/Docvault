<?php
require_once 'includes/auth.php';
requireLogin();
require_once 'config/database.php';
require_once 'includes/functions.php';

$search = isset($_GET['q']) ? sanitizeInput($_GET['q']) : '';
$category = isset($_GET['category']) ? sanitizeInput($_GET['category']) : '';

$user_id = $_SESSION['user_id'];

$sql = "SELECT * FROM documents WHERE user_id = ?";

$params = [$user_id];

if (!empty($search)) {
    $sql .= " AND (title LIKE ? OR description LIKE ? OR tags LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

if (!empty($category)) {
    $sql .= " AND category = ?";
    $params[] = $category;
}

$sql .= " ORDER BY uploaded_at DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$documents = $stmt->fetchAll();
?>

<?php include 'includes/header.php'; ?>

<h2>Search Documents</h2>

<form method="GET" class="mb-4">
    <div class="row">
        <div class="col-md-6">
            <input type="text" name="q" class="form-control" placeholder="Search by title, description or tags..." 
                   value="<?= htmlspecialchars($search) ?>">
        </div>
        <div class="col-md-4">
            <select name="category" class="form-control">
                <option value="">All Categories</option>
                <option value="Personal" <?= $category=='Personal'?'selected':'' ?>>Personal</option>
                <option value="Work" <?= $category=='Work'?'selected':'' ?>>Work</option>
                <option value="Education" <?= $category=='Education'?'selected':'' ?>>Education</option>
                <option value="Finance" <?= $category=='Finance'?'selected':'' ?>>Finance</option>
                <option value="Medical" <?= $category=='Medical'?'selected':'' ?>>Medical</option>
            </select>
        </div>
        <div class="col-md-2">
            <button type="submit" class="btn btn-primary w-100">Search</button>
        </div>
    </div>
</form>

<?php if (!empty($documents)): ?>
    <table class="table table-hover">
        <thead class="table-dark">
            <tr>
                <th>Document</th>
                <th>Category</th>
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
                </td>
                <td><?= htmlspecialchars($doc['category'] ?? '—') ?></td>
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
    <div class="alert alert-info">No documents found.</div>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>