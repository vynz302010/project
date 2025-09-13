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
                $title = trim($_POST['title'] ?? '');
                $description = trim($_POST['description'] ?? '');
                $deadline = $_POST['deadline'] ?? '';
                
                if (!empty($title) && !empty($description) && !empty($deadline)) {
                    $query = "INSERT INTO assignments (title, description, deadline) VALUES (:title, :description, :deadline)";
                    $stmt = $db->prepare($query);
                    $stmt->bindParam(':title', $title);
                    $stmt->bindParam(':description', $description);
                    $stmt->bindParam(':deadline', $deadline);
                    
                    if ($stmt->execute()) {
                        $success_message = 'Assignment added successfully!';
                    } else {
                        $error_message = 'Failed to add assignment.';
                    }
                } else {
                    $error_message = 'Please fill in all required fields.';
                }
                break;
                
            case 'delete':
                $id = (int)($_POST['id'] ?? 0);
                if ($id > 0) {
                    $query = "DELETE FROM assignments WHERE id = :id";
                    $stmt = $db->prepare($query);
                    $stmt->bindParam(':id', $id);
                    
                    if ($stmt->execute()) {
                        $success_message = 'Assignment deleted successfully!';
                    } else {
                        $error_message = 'Failed to delete assignment.';
                    }
                }
                break;
        }
    }
}

// Get all assignments
$query = "SELECT * FROM assignments ORDER BY deadline ASC";
$stmt = $db->prepare($query);
$stmt->execute();
$assignments = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Assignments - X PPLG 1 Admin</title>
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
                <a href="manage_projects.php" class="nav-item">
                    <i class="fas fa-project-diagram"></i>
                    Projects
                </a>
                <a href="manage_assignments.php" class="nav-item active">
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
                <h1>Manage Assignments</h1>
                <p>Create and manage class assignments with deadlines</p>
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

                <!-- Add Assignment Form -->
                <div class="form-container">
                    <h2>Create New Assignment</h2>
                    <form method="POST" class="admin-form">
                        <input type="hidden" name="action" value="add">
                        
                        <div class="form-group">
                            <label for="title">Assignment Title *</label>
                            <input type="text" id="title" name="title" required placeholder="Enter assignment title">
                        </div>
                        
                        <div class="form-group">
                            <label for="description">Assignment Description *</label>
                            <textarea id="description" name="description" rows="6" required placeholder="Provide detailed instructions for the assignment..."></textarea>
                        </div>
                        
                        <div class="form-group">
                            <label for="deadline">Deadline *</label>
                            <input type="datetime-local" id="deadline" name="deadline" required>
                            <small>Students will see a live countdown to this deadline</small>
                        </div>
                        
                        <div class="form-actions">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-plus"></i>
                                Create Assignment
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Assignments List -->
                <div class="assignments-container">
                    <h2>Current Assignments (<?php echo count($assignments); ?>)</h2>
                    <?php if (empty($assignments)): ?>
                        <div class="empty-state">
                            <i class="fas fa-tasks"></i>
                            <p>No assignments created yet.</p>
                        </div>
                    <?php else: ?>
                        <div class="assignments-list">
                            <?php foreach ($assignments as $assignment): ?>
                            <?php
                            $deadline = new DateTime($assignment['deadline']);
                            $now = new DateTime();
                            $is_expired = $deadline <= $now;
                            ?>
                            <div class="assignment-item <?php echo $is_expired ? 'expired' : 'active'; ?>">
                                <div class="assignment-header">
                                    <h3><?php echo htmlspecialchars($assignment['title']); ?></h3>
                                    <div class="assignment-actions">
                                        <span class="status-badge <?php echo $is_expired ? 'expired' : 'active'; ?>">
                                            <?php echo $is_expired ? 'Expired' : 'Active'; ?>
                                        </span>
                                        <form method="POST" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this assignment?');">
                                            <input type="hidden" name="action" value="delete">
                                            <input type="hidden" name="id" value="<?php echo $assignment['id']; ?>">
                                            <button type="submit" class="btn btn-danger btn-sm">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                                
                                <div class="assignment-content">
                                    <p><?php echo nl2br(htmlspecialchars($assignment['description'])); ?></p>
                                </div>
                                
                                <div class="assignment-footer">
                                    <div class="deadline-info">
                                        <i class="fas fa-calendar-alt"></i>
                                        <span>Due: <?php echo $deadline->format('F j, Y \a\t g:i A'); ?></span>
                                    </div>
                                    <div class="time-remaining">
                                        <?php if ($is_expired): ?>
                                            <span class="expired-text">Deadline has passed</span>
                                        <?php else: ?>
                                            <?php
                                            $diff = $now->diff($deadline);
                                            $days = $diff->days;
                                            $hours = $diff->h;
                                            ?>
                                            <span class="time-text">
                                                <?php if ($days > 0): ?>
                                                    <?php echo $days; ?> day<?php echo $days != 1 ? 's' : ''; ?>, 
                                                <?php endif; ?>
                                                <?php echo $hours; ?> hour<?php echo $hours != 1 ? 's' : ''; ?> remaining
                                            </span>
                                        <?php endif; ?>
                                    </div>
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