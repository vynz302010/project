<?php
include '../config/database.php';
include '../config/auth.php';

requireAuth();

$database = new Database();
$db = $database->getConnection();

$success_message = '';
$error_message = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $welcome_message = trim($_POST['welcome_message'] ?? '');
    
    if (empty($welcome_message)) {
        $error_message = 'Welcome message cannot be empty.';
    } else {
        $query = "UPDATE site_settings SET setting_value = :message WHERE setting_name = 'welcome_message'";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':message', $welcome_message);
        
        if ($stmt->execute()) {
            $success_message = 'Welcome message updated successfully!';
        } else {
            $error_message = 'Failed to update welcome message.';
        }
    }
}

// Get current welcome message
$query = "SELECT setting_value FROM site_settings WHERE setting_name = 'welcome_message'";
$stmt = $db->prepare($query);
$stmt->execute();
$current_message = $stmt->fetchColumn() ?: '';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Home Page - X PPLG 1 Admin</title>
    <link rel="stylesheet" href="../assets/css/admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="admin-body">
    <div class="admin-container">
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="sidebar-header">
                <h2>X PPLG 1 Admin</h2>
            </div>
            <nav class="sidebar-nav">
                <a href="dashboard.php" class="nav-item">
                    <i class="fas fa-tachometer-alt"></i>
                    Dashboard
                </a>
                <a href="manage_home.php" class="nav-item active">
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

        <!-- Main Content -->
        <main class="main-content">
            <header class="content-header">
                <h1>Manage Home Page</h1>
                <p>Edit the welcome message displayed on the homepage</p>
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
                    <form method="POST" class="admin-form">
                        <div class="form-group">
                            <label for="welcome_message">Welcome Message</label>
                            <textarea id="welcome_message" name="welcome_message" rows="8" required><?php echo htmlspecialchars($current_message); ?></textarea>
                            <small>This message will be displayed on the homepage hero section.</small>
                        </div>

                        <div class="form-actions">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i>
                                Update Message
                            </button>
                            <a href="../index.php" target="_blank" class="btn btn-secondary">
                                <i class="fas fa-eye"></i>
                                Preview Homepage
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </main>
    </div>

    <script src="../assets/js/admin.js"></script>
</body>
</html>