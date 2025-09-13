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
                $project_name = trim($_POST['project_name'] ?? '');
                $description = trim($_POST['description'] ?? '');
                $github_url = trim($_POST['github_url'] ?? '');
                $project_image = '';
                
                // Handle file upload
                if (isset($_FILES['project_image']) && $_FILES['project_image']['error'] === UPLOAD_ERR_OK) {
                    $upload_dir = '../uploads/projects/';
                    if (!file_exists($upload_dir)) {
                        mkdir($upload_dir, 0777, true);
                    }
                    
                    $file_extension = strtolower(pathinfo($_FILES['project_image']['name'], PATHINFO_EXTENSION));
                    $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif'];
                    
                    if (in_array($file_extension, $allowed_extensions)) {
                        $filename = uniqid() . '.' . $file_extension;
                        $upload_path = $upload_dir . $filename;
                        
                        if (move_uploaded_file($_FILES['project_image']['tmp_name'], $upload_path)) {
                            $project_image = 'uploads/projects/' . $filename;
                        }
                    }
                }
                
                if (!empty($project_name) && !empty($description) && !empty($github_url) && !empty($project_image)) {
                    $query = "INSERT INTO projects (project_name, project_image, description, github_url) VALUES (:project_name, :project_image, :description, :github_url)";
                    $stmt = $db->prepare($query);
                    $stmt->bindParam(':project_name', $project_name);
                    $stmt->bindParam(':project_image', $project_image);
                    $stmt->bindParam(':description', $description);
                    $stmt->bindParam(':github_url', $github_url);
                    
                    if ($stmt->execute()) {
                        $success_message = 'Project added successfully!';
                    } else {
                        $error_message = 'Failed to add project.';
                    }
                } else {
                    $error_message = 'Please fill in all fields and upload a project image.';
                }
                break;
                
            case 'delete':
                $id = (int)($_POST['id'] ?? 0);
                if ($id > 0) {
                    // Get the image path before deleting
                    $query = "SELECT project_image FROM projects WHERE id = :id";
                    $stmt = $db->prepare($query);
                    $stmt->bindParam(':id', $id);
                    $stmt->execute();
                    $project = $stmt->fetch(PDO::FETCH_ASSOC);
                    
                    $query = "DELETE FROM projects WHERE id = :id";
                    $stmt = $db->prepare($query);
                    $stmt->bindParam(':id', $id);
                    
                    if ($stmt->execute()) {
                        // Delete the image file
                        if ($project && file_exists('../' . $project['project_image'])) {
                            unlink('../' . $project['project_image']);
                        }
                        $success_message = 'Project deleted successfully!';
                    } else {
                        $error_message = 'Failed to delete project.';
                    }
                }
                break;
        }
    }
}

// Get all projects
$query = "SELECT * FROM projects ORDER BY created_at DESC";
$stmt = $db->prepare($query);
$stmt->execute();
$projects = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Projects - X PPLG 1 Admin</title>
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
                <a href="manage_gallery.php" class="nav-item">
                    <i class="fas fa-images"></i>
                    Gallery
                </a>
                <a href="manage_projects.php" class="nav-item active">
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
                <h1>Manage Projects</h1>
                <p>Add and manage student projects</p>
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
                    <h2>Add New Project</h2>
                    <form method="POST" enctype="multipart/form-data" class="admin-form">
                        <input type="hidden" name="action" value="add">
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="project_name">Project Name *</label>
                                <input type="text" id="project_name" name="project_name" required>
                            </div>
                            
                            <div class="form-group">
                                <label for="github_url">GitHub URL *</label>
                                <input type="url" id="github_url" name="github_url" required placeholder="https://github.com/user/repository">
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label for="description">Project Description *</label>
                            <textarea id="description" name="description" rows="4" required placeholder="Describe what this project does, technologies used, and key features..."></textarea>
                        </div>
                        
                        <div class="form-group">
                            <label for="project_image">Project Image *</label>
                            <input type="file" id="project_image" name="project_image" accept="image/*" required>
                            <small>Upload a screenshot or preview image of the project</small>
                        </div>
                        
                        <div class="form-actions">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-plus"></i>
                                Add Project
                            </button>
                        </div>
                    </form>
                </div>

                <div class="projects-container">
                    <h2>Current Projects (<?php echo count($projects); ?>)</h2>
                    <?php if (empty($projects)): ?>
                        <div class="empty-state">
                            <i class="fas fa-project-diagram"></i>
                            <p>No projects added yet.</p>
                        </div>
                    <?php else: ?>
                        <div class="admin-projects-grid">
                            <?php foreach ($projects as $project): ?>
                            <div class="project-card">
                                <div class="project-image">
                                    <img src="../<?php echo htmlspecialchars($project['project_image']); ?>" alt="<?php echo htmlspecialchars($project['project_name']); ?>">
                                    <div class="project-overlay">
                                        <a href="<?php echo htmlspecialchars($project['github_url']); ?>" target="_blank" class="btn btn-secondary btn-sm">
                                            <i class="fab fa-github"></i>
                                        </a>
                                        <form method="POST" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this project?');">
                                            <input type="hidden" name="action" value="delete">
                                            <input type="hidden" name="id" value="<?php echo $project['id']; ?>">
                                            <button type="submit" class="btn btn-danger btn-sm">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                                <div class="project-info">
                                    <h3><?php echo htmlspecialchars($project['project_name']); ?></h3>
                                    <p><?php echo htmlspecialchars($project['description']); ?></p>
                                    <small class="created-date">Created: <?php echo date('M j, Y', strtotime($project['created_at'])); ?></small>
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