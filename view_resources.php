<?php
require_once 'db.php';

if (!isset($_GET['id'])) {
    header('Location: resources.php');
    exit();
}

$resource_id = (int)$_GET['id'];

// Get resource details
$stmt = $pdo->prepare("SELECT * FROM resources WHERE id = ? AND is_published = 1");
$stmt->execute([$resource_id]);
$resource = $stmt->fetch();

if (!$resource) {
    header('Location: resources.php');
    exit();
}

// Increment view count
$stmt = $pdo->prepare("UPDATE resources SET views_count = views_count + 1 WHERE id = ?");
$stmt->execute([$resource_id]);

// If user is logged in, track progress
if (isset($_SESSION['user_id'])) {
    $stmt = $pdo->prepare("INSERT INTO user_progress (user_id, resource_id, status) VALUES (?, ?, 'in_progress') ON DUPLICATE KEY UPDATE updated_at = NOW()");
    $stmt->execute([$_SESSION['user_id'], $resource_id]);
}

include 'navbar.php';
?>

<div class="resource-viewer">
    <div class="container">
        <div class="resource-header">
            <h1><?php echo htmlspecialchars($resource['title']); ?></h1>
            <div class="resource-meta">
                <span><i class="fas fa-calendar"></i> <?php echo date('M j, Y', strtotime($resource['created_at'])); ?></span>
                <span><i class="fas fa-eye"></i> <?php echo $resource['views_count']; ?> views</span>
                <span><i class="fas fa-download"></i> <?php echo $resource['downloads_count']; ?> downloads</span>
            </div>
        </div>
        
        <div class="resource-content">
            <div class="resource-description">
                <h2>Description</h2>
                <p><?php echo nl2br(htmlspecialchars($resource['description'])); ?></p>
            </div>
            
            <?php if ($resource['accessibility_features']): ?>
                <div class="accessibility-info">
                    <h2><i class="fas fa-universal-access"></i> Accessibility Features</h2>
                    <p><?php echo nl2br(htmlspecialchars($resource['accessibility_features'])); ?></p>
                </div>
            <?php endif; ?>
            
            <div class="resource-actions">
                <?php if ($resource['file_path']): ?>
                    <a href="<?php echo $resource['file_path']; ?>" class="btn btn-primary" download>
                        <i class="fas fa-download"></i> Download Resource
                    </a>
                <?php endif; ?>
                
                <?php if ($resource['external_link']): ?>
                    <a href="<?php echo $resource['external_link']; ?>" class="btn btn-secondary" target="_blank">
                        <i class="fas fa-external-link-alt"></i> Open Resource
                    </a>
                <?php endif; ?>
                
                <button onclick="window.print()" class="btn btn-secondary">
                    <i class="fas fa-print"></i> Print
                </button>
            </div>
            
            <?php if ($resource['transcript_text']): ?>
                <div class="transcript-section">
                    <h2>Transcript</h2>
                    <div class="transcript-content">
                        <?php echo nl2br(htmlspecialchars($resource['transcript_text'])); ?>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<style>
.resource-viewer {
    padding: 40px 0;
    min-height: calc(100vh - 200px);
}

.resource-header {
    margin-bottom: 30px;
    padding-bottom: 20px;
    border-bottom: 1px solid #e0e0e0;
}

.resource-meta {
    display: flex;
    gap: 20px;
    margin-top: 10px;
    color: #666;
}

.resource-content {
    background: white;
    padding: 30px;
    border-radius: 10px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

.resource-description,
.accessibility-info {
    margin-bottom: 30px;
}

.resource-description h2,
.accessibility-info h2,
.transcript-section h2 {
    color: var(--primary-color);
    margin-bottom: 15px;
}

.resource-actions {
    display: flex;
    gap: 15px;
    margin: 30px 0;
    flex-wrap: wrap;
}

.transcript-section {
    margin-top: 30px;
    padding-top: 30px;
    border-top: 1px solid #e0e0e0;
}

.transcript-content {
    background: #f9f9f9;
    padding: 20px;
    border-radius: 5px;
    max-height: 400px;
    overflow-y: auto;
}

@media print {
    .navbar,
    .accessibility-toolbar,
    .footer,
    .resource-actions {
        display: none;
    }
}
</style>

<?php include 'footer.php'; ?>