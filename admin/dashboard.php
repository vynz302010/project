<?php
include '../config/database.php';
include '../config/auth.php';

requireAuth();

$database = new Database();
$db = $database->getConnection();

// Get statistics
$stats = [];
$queries = [
    'students' => "SELECT COUNT(*) FROM students",
    'projects' => "SELECT COUNT(*) FROM projects",
    'assignments' => "SELECT COUNT(*) FROM assignments",
    'gallery' => "SELECT COUNT(*) FROM gallery"
];

foreach ($queries as $key => $query) {
    $stmt = $db->prepare($query);
    $stmt->execute();
    $stats[$key] = $stmt->fetchColumn();
}

// Get recent activities (latest additions)
$recent_students = $db->query("SELECT name, created_at FROM students ORDER BY created_at DESC LIMIT 3")->fetchAll();
$recent_projects = $db->query("SELECT project_name, created_at FROM projects ORDER BY created_at DESC LIMIT 3")->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - X PPLG 1</title>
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
                <a href="dashboard.php" class="nav-item active">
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
                <h1>Dashboard</h1>
                <p>Welcome back, <?php echo htmlspecialchars($_SESSION['admin_username']); ?>!</p>
            </header>

            <!-- Statistics Cards -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon students">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo $stats['students']; ?></h3>
                        <p>Total Students</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon projects">
                        <i class="fas fa-project-diagram"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo $stats['projects']; ?></h3>
                        <p>Projects</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon assignments">
                        <i class="fas fa-tasks"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo $stats['assignments']; ?></h3>
                        <p>Assignments</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon gallery">
                        <i class="fas fa-images"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo $stats['gallery']; ?></h3>
                        <p>Gallery Photos</p>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="dashboard-content">
                <div class="dashboard-section">
                    <h2>Quick Actions</h2>
                    <div class="quick-actions">
                        <a href="manage_students.php" class="action-btn">
                            <i class="fas fa-user-plus"></i>
                            Add New Student
                        </a>
                        <a href="manage_projects.php" class="action-btn">
                            <i class="fas fa-plus"></i>
                            Add New Project
                        </a>
                        <a href="manage_assignments.php" class="action-btn">
                            <i class="fas fa-clipboard-list"></i>
                            Create Assignment
                        </a>
                        <a href="manage_gallery.php" class="action-btn">
                            <i class="fas fa-image"></i>
                            Upload Photos
                        </a>
                    </div>
                </div>

                <!-- Recent Activity -->
                <div class="dashboard-section">
                    <h2>Recent Activity</h2>
                    <div class="recent-activity">
                        <div class="activity-section">
                            <h3>Latest Students</h3>
                            <?php if (empty($recent_students)): ?>
                                <p class="no-data">No students added yet.</p>
                            <?php else: ?>
                                <ul>
                                    <?php foreach ($recent_students as $student): ?>
                                        <li><?php echo htmlspecialchars($student['name']); ?> - <?php echo date('M j, Y', strtotime($student['created_at'])); ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            <?php endif; ?>
                        </div>
                        
                        <div class="activity-section">
                            <h3>Latest Projects</h3>
                            <?php if (empty($recent_projects)): ?>
                                <p class="no-data">No projects added yet.</p>
                            <?php else: ?>
                                <ul>
                                    <?php foreach ($recent_projects as $project): ?>
                                        <li><?php echo htmlspecialchars($project['project_name']); ?> - <?php echo date('M j, Y', strtotime($project['created_at'])); ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script src="../assets/js/admin.js"></script>
</body>
</html>