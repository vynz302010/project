<?php 
$pageTitle = "Gallery";
include 'config/database.php';
include 'includes/header.php';

$database = new Database();
$db = $database->getConnection();

// Get all gallery images
$query = "SELECT * FROM gallery ORDER BY uploaded_at DESC";
$stmt = $db->prepare($query);
$stmt->execute();
$gallery_items = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<main>
    <section class="page-header">
        <div class="container">
            <h1>Class Gallery</h1>
            <p>Memories and moments from our learning journey</p>
        </div>
    </section>

    <section class="gallery-section">
        <div class="container">
            <?php if (empty($gallery_items)): ?>
                <div class="empty-state">
                    <i class="fas fa-images"></i>
                    <h3>No Photos Yet</h3>
                    <p>Check back soon for photos from our class activities!</p>
                </div>
            <?php else: ?>
                <div class="gallery-grid">
                    <?php foreach ($gallery_items as $item): ?>
                    <div class="gallery-item" onclick="openLightbox('<?php echo htmlspecialchars($item['image_path']); ?>', '<?php echo htmlspecialchars($item['caption'] ?: ''); ?>')">
                        <img src="<?php echo htmlspecialchars($item['image_path']); ?>" alt="<?php echo htmlspecialchars($item['caption'] ?: 'Gallery image'); ?>">
                        <?php if (!empty($item['caption'])): ?>
                            <div class="gallery-caption">
                                <?php echo htmlspecialchars($item['caption']); ?>
                            </div>
                        <?php endif; ?>
                    </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </section>
</main>

<!-- Lightbox Modal -->
<div id="lightbox" class="lightbox">
    <span class="lightbox-close" onclick="closeLightbox()">&times;</span>
    <img class="lightbox-content" id="lightbox-image">
    <div class="lightbox-caption" id="lightbox-caption"></div>
</div>

<script>
function openLightbox(imageSrc, caption) {
    const lightbox = document.getElementById('lightbox');
    const lightboxImage = document.getElementById('lightbox-image');
    const lightboxCaption = document.getElementById('lightbox-caption');
    
    lightboxImage.src = imageSrc;
    lightboxCaption.textContent = caption;
    lightbox.style.display = 'block';
    document.body.style.overflow = 'hidden';
}

function closeLightbox() {
    const lightbox = document.getElementById('lightbox');
    lightbox.style.display = 'none';
    document.body.style.overflow = 'auto';
}

// Close lightbox when clicking outside the image
document.getElementById('lightbox').addEventListener('click', function(e) {
    if (e.target === this) {
        closeLightbox();
    }
});

// Close lightbox with Escape key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeLightbox();
    }
});
</script>

<?php include 'includes/footer.php'; ?>