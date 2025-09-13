<?php 
$pageTitle = "Assignments";
include 'config/database.php';
include 'includes/header.php';

$database = new Database();
$db = $database->getConnection();

// Get all assignments
$query = "SELECT * FROM assignments ORDER BY deadline ASC";
$stmt = $db->prepare($query);
$stmt->execute();
$assignments = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<main>
    <section class="page-header">
        <div class="container">
            <h1>Current Assignments</h1>
            <p>Stay updated with our latest assignments and deadlines</p>
        </div>
    </section>

    <section class="assignments-section">
        <div class="container">
            <?php if (empty($assignments)): ?>
                <div class="empty-state">
                    <i class="fas fa-tasks"></i>
                    <h3>No Assignments</h3>
                    <p>No active assignments at the moment. Check back later!</p>
                </div>
            <?php else: ?>
                <div class="assignments-list">
                    <?php foreach ($assignments as $assignment): ?>
                    <div class="assignment-card">
                        <div class="assignment-header">
                            <h3><?php echo htmlspecialchars($assignment['title']); ?></h3>
                            <div class="assignment-status">
                                <?php
                                $deadline = new DateTime($assignment['deadline']);
                                $now = new DateTime();
                                if ($deadline > $now): ?>
                                    <span class="status-active">Active</span>
                                <?php else: ?>
                                    <span class="status-expired">Deadline Passed</span>
                                <?php endif; ?>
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
                            <div class="countdown" data-deadline="<?php echo $assignment['deadline']; ?>">
                                <div class="countdown-timer" id="countdown-<?php echo $assignment['id']; ?>">
                                    Loading countdown...
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </section>
</main>

<script>
// Countdown functionality
function updateCountdowns() {
    const countdownElements = document.querySelectorAll('[data-deadline]');
    
    countdownElements.forEach(element => {
        const deadline = new Date(element.dataset.deadline);
        const now = new Date();
        const timeDiff = deadline - now;
        
        const countdownId = element.querySelector('.countdown-timer').id;
        const countdownElement = document.getElementById(countdownId);
        
        if (timeDiff <= 0) {
            countdownElement.innerHTML = '<span class="deadline-passed">Deadline Passed</span>';
            countdownElement.parentElement.parentElement.querySelector('.status-active')?.classList.replace('status-active', 'status-expired');
            return;
        }
        
        const days = Math.floor(timeDiff / (1000 * 60 * 60 * 24));
        const hours = Math.floor((timeDiff % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
        const minutes = Math.floor((timeDiff % (1000 * 60 * 60)) / (1000 * 60));
        const seconds = Math.floor((timeDiff % (1000 * 60)) / 1000);
        
        let countdownHTML = '<span class="countdown-active">Time remaining: ';
        
        if (days > 0) countdownHTML += `${days} day${days !== 1 ? 's' : ''}, `;
        if (hours > 0) countdownHTML += `${hours} hour${hours !== 1 ? 's' : ''}, `;
        if (minutes > 0) countdownHTML += `${minutes} minute${minutes !== 1 ? 's' : ''}, `;
        countdownHTML += `${seconds} second${seconds !== 1 ? 's' : ''}`;
        
        countdownHTML += '</span>';
        countdownElement.innerHTML = countdownHTML;
    });
}

// Update countdowns every second
setInterval(updateCountdowns, 1000);
updateCountdowns(); // Initial call
</script>

<?php include 'includes/footer.php'; ?>