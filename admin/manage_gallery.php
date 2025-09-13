<?php
include '../config/database.php';
include '../config/auth.php';

requireAuth();

$database = new Database();
$db = $database->getConnection();

$success_message = '';
$error_message = '';

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'add':
                $caption = trim($_POST['caption'] ?? '');
                
                // Handle file upload
                if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
                    $upload_dir = '../uploads/gallery/';
                    if (!file_exists($upload_dir)) {
                        mkdir($upload_dir, 0777, true);
                    }
                    
                    $file_extension = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
                    $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif'];
                    
                    if (in_array($file_extension, $allowed_extensions)) {
                        $filename = uniqid() . '.' . $file_extension;
                        $upload_path = $upload_dir . $filename;
                        
                        if (move_uploaded_file($_FILES['image']['tmp_name'], $upload_path)) {
                            $image_path = 'uploads/gallery/' . $filename;
                            
                            $query = "INSERT INTO gallery (image_path, caption) VALUES (:image_path, :caption)";
                            $stmt = $db->prepare($query);
                            $stmt->bindParam(':image_path', $image_path);
                            $stmt->bindParam(':caption', $caption);
                            
                            if ($stmt->execute()) {
                                $success_message = 'Image uploaded successfully!';
                            } else {
                                $error_message = 'Failed to save image to database.';
                                unlink($upload_path);
                            }
                        } else {
                            $error_message = 'Failed to upload image.';
                        }
                    } else {
                        $error_message = 'Invalid file format. Only JPG, PNG, and GIF are allowed.';
                    }
                } else {
                    $error_message = 'Please select an image to upload.';
                }
                break;
                
            case 'delete':
                $id = (int)($_POST['id'] ?? 0);
                if ($id > 0) {
                    // Get the image path before deleting
                    $query = "SELECT image_path FROM gallery WHERE id = :id";
                    $stmt = $db->prepare($query);
                    $stmt->bindParam(':id', $id);
                    $stmt->execute();
                    $image = $stmt->fetch(PDO::FETCH_ASSOC);
                    
                    $query = "DELETE FROM gallery WHERE id = :id";
                    $stmt = $db->prepare($query);
                    $stmt->bindParam(':id', $id);
                    
                    if ($stmt->execute()) {
                        // Delete the image file
                        if ($image && file_exists('../' . $image['image_path'])) {
                            unlink('../' . $image['image_path']);
                        }
                        $success_message = 'Image deleted successfully!';
                    } else {
                        $error_message = 'Failed to delete image.';
                    }
                }
                break;
        }
    }
}

// Get all gallery images
$query = "SELECT * FROM gallery ORDER BY uploaded_at DESC";
$stmt = $db->prepare($query);
$stmt->execute();
$gallery_items = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Gallery - X PPLG 1 Admin</title>
    <link rel="stylesheet" href="../assets/css/admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="admin-body">
    <div class="admin-container">
        <aside class="sidebar">
            <div class="sidebar-header">
                <h2>X PPLG 1 Admin</h2>
            </div>
            <nav class="sidebar-nav">
                <a href="dashboard.php" class="nav-item">
                    <i class="fas fa-tachometer-alt"></i>
                    Dashboard
                </a>
                <a href="manage_home.php" class="nav-item">
                    <i class="fas fa-home"></i>
                    Home Page
                </a>
                <a href="manage_students.php" class="nav-item">
                    <i class="fas fa-users"></i>
                    Students
                </a>
                <a href="manage_gallery.php" class="nav-item active">
                    <i class="fas fa-images"></i>
                    Gallery
                </a>
                <a href="manage_projects.php" class="nav-item">
                    <i class="fas fa-project-diagram"></i>
                    Projects
                </a>
                <a href="manage_assignments.php" class="nav-item">
                    <i class="fas fa-tasks"></i>
                    Assignments
                </a>
                <a href="logout.php" class="nav-item">
                    <i class="fas fa-sign-out-alt"></i>
                    Logout
                </a>
            </nav>
        </aside>

        <main class="main-content">
            <header class="content-header">
                <h1>Manage Gallery</h1>
                <p>Upload and manage class photos and memories</p>
            </header>

            <div class="content-body">
                <?php if (!empty($success_message)): ?>
                    <div class="alert alert-success">
                        <i class="fas fa-check-circle"></i>
                        <?php echo htmlspecialchars($success_message); ?>
                    </div>
                <?php endif; ?>

                <?php if (!empty($error_message)): ?>
                    <div class="alert alert-error">
                        <i class="fas fa-exclamation-circle"></i>
                        <?php echo htmlspecialchars($error_message); ?>
                    </div>
                <?php endif; ?>

                <div class="form-container">
                    <h2>Upload New Photo</h2>
                    <form method="POST" enctype="multipart/form-data" class="admin-form">
                        <input type="hidden" name="action" value="add">
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="image">Select Image *</label>
                                <input type="file" id="image" name="image" accept="image/*" required>
                                <small>Supported formats: JPG, PNG, GIF. Maximum size: 10MB</small>
                            </div>
                            
                            <div class="form-group">
                                <label for="caption">Caption (Optional)</label>
                                <input type="text" id="caption" name="caption" placeholder="Enter a caption for this photo">
                            </div>
                        </div>
                        
                        <div class="form-actions">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-upload"></i>
                                Upload Photo
                            </button>
                        </div>
                    </form>
                </div>

                <div class="gallery-container">
                    <h2>Gallery Photos (<?php echo count($gallery_items); ?>)</h2>
                    <?php if (empty($gallery_items)): ?>
                        <div class="empty-state">
                            <i class="fas fa-images"></i>
                            <p>No photos uploaded yet.</p>
                        </div>
                    <?php else: ?>
                        <div class="admin-gallery-grid">
                            <?php foreach ($gallery_items as $item): ?>
                            <div class="gallery-card">
                                <div class="gallery-image">
                                    <img src="../<?php echo htmlspecialchars($item['image_path']); ?>" alt="Gallery image">
                                    <div class="gallery-overlay">
                                        <form method="POST" onsubmit="return confirm('Are you sure you want to delete this photo?');">
                                            <input type="hidden" name="action" value="delete">
                                            <input type="hidden" name="id" value="<?php echo $item['id']; ?>">
                                            <button type="submit" class="btn btn-danger btn-sm">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                                <div class="gallery-info">
                                    <?php if (!empty($item['caption'])): ?>
                                        <p class="gallery-caption"><?php echo htmlspecialchars($item['caption']); ?></p>
                                    <?php endif; ?>
                                    <small class="upload-date">Uploaded: <?php echo date('M j, Y', strtotime($item['uploaded_at'])); ?></small>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </main>
    </div>

    <script src="../assets/js/admin.js"></script>
</body>
</html>