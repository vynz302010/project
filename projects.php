<?php 
$pageTitle = "Projects";
include 'config/database.php';
include 'includes/header.php';

$database = new Database();
$db = $database->getConnection();

// Get all projects
$query = "SELECT * FROM projects ORDER BY created_at DESC";
$stmt = $db->prepare($query);
$stmt->execute();
$projects = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<main>
    <section class="page-header">
        <div class="container">
            <h1>Our Projects</h1>
            <p>Explore the innovative solutions created by our talented students</p>
        </div>
    </section>

    <section class="projects-section">
        <div class="container">
            <?php if (empty($projects)): ?>
                <div class="empty-state">
                    <i class="fas fa-project-diagram"></i>
                    <h3>No Projects Yet</h3>
                    <p>Stay tuned for amazing projects from our students!</p>
                </div>
            <?php else: ?>
                <div class="projects-grid">
                    <?php foreach ($projects as $project): ?>
                    <div class="project-card">
                        <div class="project-image">
                            <img src="<?php echo htmlspecialchars($project['project_image']); ?>" alt="<?php echo htmlspecialchars($project['project_name']); ?>">
                            <div class="project-overlay">
                                <a href="<?php echo htmlspecialchars($project['github_url']); ?>" target="_blank" class="view-project-btn">
                                    <i class="fab fa-github"></i>
                                    View on GitHub
                                </a>
                            </div>
                        </div>
                        <div class="project-content">
                            <h3><?php echo htmlspecialchars($project['project_name']); ?></h3>
                            <p><?php echo htmlspecialchars($project['description']); ?></p>
                            <a href="<?php echo htmlspecialchars($project['github_url']); ?>" target="_blank" class="project-link">
                                <i class="fab fa-github"></i>
                                View Repository
                            </a>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </section>
</main>

<?php include 'includes/footer.php'; ?>