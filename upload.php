<?php
require_once 'includes/auth.php';
requireLogin();
require_once 'config/database.php';
require_once 'includes/functions.php';

$upload_dir = 'uploads/';
if (!is_dir($upload_dir)) {
    mkdir($upload_dir, 0755, true);
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = sanitizeInput($_POST['title']);
    $description = sanitizeInput($_POST['description']);
    $category = sanitizeInput($_POST['category']);
    $tags = sanitizeInput($_POST['tags']);

    if (isset($_FILES['document']) && $_FILES['document']['error'] == 0) {
        $file = $_FILES['document'];
        $allowed_types = ['pdf','doc','docx','jpg','jpeg','png','txt'];
        $file_ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

        if (!in_array($file_ext, $allowed_types)) {
            $error = "File type not allowed!";
        } elseif ($file['size'] > 10 * 1024 * 1024) { // 10MB limit
            $error = "File size too large! Maximum 10MB allowed.";
        } else {
            $new_filename = uniqid() . '.' . $file_ext;
            $target_path = $upload_dir . $new_filename;

            if (move_uploaded_file($file['tmp_name'], $target_path)) {
                $stmt = $pdo->prepare("INSERT INTO documents 
                    (user_id, title, description, filename, original_name, file_type, file_size, category, tags) 
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
                
                $stmt->execute([
                    $_SESSION['user_id'],
                    $title,
                    $description,
                    $new_filename,
                    $file['name'],
                    $file_ext,
                    $file['size'],
                    $category,
                    $tags
                ]);

                header("Location: dashboard.php?success=uploaded");
                exit();
            } else {
                $error = "Failed to upload file.";
            }
        }
    } else {
        $error = "Please select a file.";
    }
}
?>

<?php include 'includes/header.php'; ?>

<h2>Upload Document</h2>

<?php if(isset($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>

<form method="POST" enctype="multipart/form-data">
    <div class="mb-3">
        <label>Document Title</label>
        <input type="text" name="title" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Description</label>
        <textarea name="description" class="form-control" rows="3"></textarea>
    </div>
    <div class="row">
        <div class="col-md-6">
            <label>Category</label>
            <select name="category" class="form-control">
                <option value="">Select Category</option>
                <option value="Personal">Personal</option>
                <option value="Work">Work</option>
                <option value="Education">Education</option>
                <option value="Finance">Finance</option>
                <option value="Medical">Medical</option>
                <option value="Other">Other</option>
            </select>
        </div>
        <div class="col-md-6">
            <label>Tags (comma separated)</label>
            <input type="text" name="tags" class="form-control" placeholder="e.g. important, 2025">
        </div>
    </div>
    <div class="mb-3 mt-3">
        <label>Choose File (Max 10MB)</label>
        <input type="file" name="document" class="form-control" required>
    </div>
    <button type="submit" class="btn btn-primary">Upload Document</button>
</form>

<?php include 'includes/footer.php'; ?>