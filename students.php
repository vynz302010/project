<?php 
$pageTitle = "Students";
include 'config/database.php';
include 'includes/header.php';

$database = new Database();
$db = $database->getConnection();

// Get all students
$query = "SELECT * FROM students ORDER BY name ASC";
$stmt = $db->prepare($query);
$stmt->execute();
$students = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<main>
    <section class="page-header">
        <div class="container">
            <h1>Our Students</h1>
            <p>Meet the talented individuals who make up X PPLG 1</p>
        </div>
    </section>

    <section class="students-section">
        <div class="container">
            <div class="students-grid">
                <?php foreach ($students as $student): ?>
                <div class="student-card">
                    <div class="student-image">
                        <?php if (!empty($student['profile_image']) && file_exists($student['profile_image'])): ?>
                            <img src="<?php echo htmlspecialchars($student['profile_image']); ?>" alt="<?php echo htmlspecialchars($student['name']); ?>">
                        <?php else: ?>
                            <div class="student-avatar">
                                <?php echo strtoupper(substr($student['name'], 0, 1)); ?>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="student-info">
                        <h3><?php echo htmlspecialchars($student['name']); ?></h3>
                        <div class="student-links">
                            <?php if (!empty($student['github_url'])): ?>
                                <a href="<?php echo htmlspecialchars($student['github_url']); ?>" target="_blank" class="social-link github">
                                    <i class="fab fa-github"></i>
                                    <span>GitHub</span>
                                </a>
                            <?php endif; ?>
                            <?php if (!empty($student['portfolio_url'])): ?>
                                <a href="<?php echo htmlspecialchars($student['portfolio_url']); ?>" target="_blank" class="social-link portfolio">
                                    <i class="fas fa-globe"></i>
                                    <span>Portfolio</span>
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
</main>

<?php include 'includes/footer.php'; ?>