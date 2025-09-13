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
                $name = trim($_POST['name'] ?? '');
                $github_url = trim($_POST['github_url'] ?? '');
                $portfolio_url = trim($_POST['portfolio_url'] ?? '');
                $profile_image = '';
                
                // Handle file upload
                if (isset($_FILES['profile_image']) && $_FILES['profile_image']['error'] === UPLOAD_ERR_OK) {
                    $upload_dir = '../uploads/students/';
                    if (!file_exists($upload_dir)) {
                        mkdir($upload_dir, 0777, true);
                    }
                    
                    $file_extension = strtolower(pathinfo($_FILES['profile_image']['name'], PATHINFO_EXTENSION));
                    $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif'];
                    
                    if (in_array($file_extension, $allowed_extensions)) {
                        $filename = uniqid() . '.' . $file_extension;
                        $upload_path = $upload_dir . $filename;
                        
                        if (move_uploaded_file($_FILES['profile_image']['tmp_name'], $upload_path)) {
                            $profile_image = 'uploads/students/' . $filename;
                        }
                    }
                }
                
                if (!empty($name)) {
                    $query = "INSERT INTO students (name, profile_image, github_url, portfolio_url) VALUES (:name, :profile_image, :github_url, :portfolio_url)";
                    $stmt = $db->prepare($query);
                    $stmt->bindParam(':name', $name);
                    $stmt->bindParam(':profile_image', $profile_image);
                    $stmt->bindParam(':github_url', $github_url);
                    $stmt->bindParam(':portfolio_url', $portfolio_url);
                    
                    if ($stmt->execute()) {
                        $success_message = 'Student added successfully!';
                    } else {
                        $error_message = 'Failed to add student.';
                    }
                } else {
                    $error_message = 'Student name is required.';
                }
                break;
                
            case 'delete':
                $id = (int)($_POST['id'] ?? 0);
                if ($id > 0) {
                    // Get the image path before deleting
                    $query = "SELECT profile_image FROM students WHERE id = :id";
                    $stmt = $db->prepare($query);
                    $stmt->bindParam(':id', $id);
                    $stmt->execute();
                    $student = $stmt->fetch(PDO::FETCH_ASSOC);
                    
                    $query = "DELETE FROM students WHERE id = :id";
                    $stmt = $db->prepare($query);
                    $stmt->bindParam(':id', $id);
                    
                    if ($stmt->execute()) {
                        // Delete the image file if it exists
                        if ($student && !empty($student['profile_image']) && file_exists('../' . $student['profile_image'])) {
                            unlink('../' . $student['profile_image']);
                        }
                        $success_message = 'Student deleted successfully!';
                    } else {
                        $error_message = 'Failed to delete student.';
                    }
                }
                break;
        }
    }
}

// Get all students
$query = "SELECT * FROM students ORDER BY name ASC";
$stmt = $db->prepare($query);
$stmt->execute();
$students = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Students - X PPLG 1 Admin</title>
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
                <a href="manage_students.php" class="nav-item active">
                    <i class="fas fa-users"></i>
                    Students
                </a>
                <a href="manage_gallery.php" class="nav-item">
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
                <h1>Manage Students</h1>
                <p>Add, edit, or remove students from the website</p>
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
                    <h2>Add New Student</h2>
                    <form method="POST" enctype="multipart/form-data" class="admin-form">
                        <input type="hidden" name="action" value="add">
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="name">Student Name *</label>
                                <input type="text" id="name" name="name" required>
                            </div>
                            
                            <div class="form-group">
                                <label for="profile_image">Profile Image</label>
                                <input type="file" id="profile_image" name="profile_image" accept="image/*">
                                <small>Supported formats: JPG, PNG, GIF</small>
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="github_url">GitHub URL</label>
                                <input type="url" id="github_url" name="github_url" placeholder="https://github.com/username">
                            </div>
                            
                            <div class="form-group">
                                <label for="portfolio_url">Portfolio URL</label>
                                <input type="url" id="portfolio_url" name="portfolio_url" placeholder="https://portfolio.com">
                            </div>
                        </div>
                        
                        <div class="form-actions">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-plus"></i>
                                Add Student
                            </button>
                        </div>
                    </form>
                </div>

                <div class="table-container">
                    <h2>Current Students (<?php echo count($students); ?>)</h2>
                    <?php if (empty($students)): ?>
                        <div class="empty-state">
                            <i class="fas fa-users"></i>
                            <p>No students added yet.</p>
                        </div>
                    <?php else: ?>
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>Photo</th>
                                    <th>Name</th>
                                    <th>GitHub</th>
                                    <th>Portfolio</th>
                                    <th>Added</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($students as $student): ?>
                                <tr>
                                    <td>
                                        <?php if (!empty($student['profile_image']) && file_exists('../' . $student['profile_image'])): ?>
                                            <img src="../<?php echo htmlspecialchars($student['profile_image']); ?>" alt="<?php echo htmlspecialchars($student['name']); ?>" class="table-image">
                                        <?php else: ?>
                                            <div class="table-avatar">
                                                <?php echo strtoupper(substr($student['name'], 0, 1)); ?>
                                            </div>
                                        <?php endif; ?>
                                    </td>
                                    <td><?php echo htmlspecialchars($student['name']); ?></td>
                                    <td>
                                        <?php if (!empty($student['github_url'])): ?>
                                            <a href="<?php echo htmlspecialchars($student['github_url']); ?>" target="_blank" class="link-external">
                                                <i class="fab fa-github"></i>
                                            </a>
                                        <?php else: ?>
                                            <span class="text-muted">-</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if (!empty($student['portfolio_url'])): ?>
                                            <a href="<?php echo htmlspecialchars($student['portfolio_url']); ?>" target="_blank" class="link-external">
                                                <i class="fas fa-globe"></i>
                                            </a>
                                        <?php else: ?>
                                            <span class="text-muted">-</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?php echo date('M j, Y', strtotime($student['created_at'])); ?></td>
                                    <td>
                                        <form method="POST" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this student?');">
                                            <input type="hidden" name="action" value="delete">
                                            <input type="hidden" name="id" value="<?php echo $student['id']; ?>">
                                            <button type="submit" class="btn btn-danger btn-sm">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    <?php endif; ?>
                </div>
            </div>
        </main>
    </div>

    <script src="../assets/js/admin.js"></script>
</body>
</html>