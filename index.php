<?php 
$pageTitle = "Home";
include 'config/database.php';
include 'includes/header.php';

// Get welcome message from database
$database = new Database();
$db = $database->getConnection();

$query = "SELECT setting_value FROM site_settings WHERE setting_name = 'welcome_message'";
$stmt = $db->prepare($query);
$stmt->execute();
$welcome_message = $stmt->fetchColumn() ?: "Welcome to X PPLG 1!";
?>

<main>
    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-container">
            <div class="hero-content">
                <h1 class="hero-title">Welcome to X PPLG 1</h1>
                <p class="hero-subtitle">Software Engineering Excellence</p>
                <div class="hero-description">
                    <?php echo nl2br(htmlspecialchars($welcome_message)); ?>
                </div>
                <div class="hero-buttons">
                    <a href="students.php" class="btn btn-primary">Meet Our Students</a>
                    <a href="projects.php" class="btn btn-secondary">View Projects</a>
                </div>
            </div>
            <div class="hero-visual">
                <div class="hero-graphic">
                    <div class="code-window">
                        <div class="window-header">
                            <span class="dot red"></span>
                            <span class="dot yellow"></span>
                            <span class="dot green"></span>
                        </div>
                        <div class="code-content">
                            <div class="code-line"><span class="keyword">class</span> <span class="class-name">XPPLG1</span> {</div>
                            <div class="code-line">  <span class="property">passion</span> = <span class="string">'coding'</span>;</div>
                            <div class="code-line">  <span class="property">goal</span> = <span class="string">'innovation'</span>;</div>
                            <div class="code-line">}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="stats-section">
        <div class="container">
            <div class="stats-grid">
                <?php
                // Get statistics
                $queries = [
                    'students' => "SELECT COUNT(*) FROM students",
                    'projects' => "SELECT COUNT(*) FROM projects",
                    'assignments' => "SELECT COUNT(*) FROM assignments"
                ];
                
                $stats = [];
                foreach ($queries as $key => $query) {
                    $stmt = $db->prepare($query);
                    $stmt->execute();
                    $stats[$key] = $stmt->fetchColumn();
                }
                ?>
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="stat-number"><?php echo $stats['students']; ?></div>
                    <div class="stat-label">Students</div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-project-diagram"></i>
                    </div>
                    <div class="stat-number"><?php echo $stats['projects']; ?></div>
                    <div class="stat-label">Projects</div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-tasks"></i>
                    </div>
                    <div class="stat-number"><?php echo $stats['assignments']; ?></div>
                    <div class="stat-label">Active Assignments</div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-code"></i>
                    </div>
                    <div class="stat-number">∞</div>
                    <div class="stat-label">Lines of Code</div>
                </div>
            </div>
        </div>
    </section>
</main>

<?php include 'includes/footer.php'; ?>