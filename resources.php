<?php
require_once 'db.php';
include 'navbar.php';

// Get filter parameters
$type_filter = isset($_GET['type']) ? $_GET['type'] : 'all';
$search_query = isset($_GET['search']) ? trim($_GET['search']) : '';
$category = isset($_GET['category']) ? $_GET['category'] : 'all';

// Build query
$sql = "SELECT * FROM resources WHERE is_published = 1";
$params = [];

if ($type_filter !== 'all') {
    $sql .= " AND resource_type = ?";
    $params[] = $type_filter;
}

if ($category !== 'all') {
    $sql .= " AND category = ?";
    $params[] = $category;
}

if ($search_query) {
    $sql .= " AND (title LIKE ? OR description LIKE ? OR accessibility_features LIKE ?)";
    $params[] = "%$search_query%";
    $params[] = "%$search_query%";
    $params[] = "%$search_query%";
}

$sql .= " ORDER BY is_featured DESC, created_at DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$resources = $stmt->fetchAll();

// Get categories for filter
$stmt = $pdo->query("SELECT DISTINCT category FROM resources WHERE category IS NOT NULL");
$categories = $stmt->fetchAll();
?>

<div class="resources-page">
    <div class="resources-header">
        <div class="container">
            <h1><i class="fas fa-book-open"></i> Learning Resources</h1>
            <p>Accessible educational materials designed for diverse learning needs</p>
            
            <div class="search-container">
                <form method="GET" action="" class="search-form">
                    <div class="search-wrapper">
                        <i class="fas fa-search"></i>
                        <input type="text" name="search" placeholder="Search resources..." 
                               value="<?php echo htmlspecialchars($search_query); ?>">
                        <button type="submit" class="search-btn">Search</button>
                    </div>
                </form>
                <button class="voice-search-btn" onclick="startVoiceSearch()">
                    <i class="fas fa-microphone"></i> Voice Search
                </button>
            </div>
        </div>
    </div>

    <div class="container">
        <!-- Filters -->
        <div class="filter-section">
            <div class="filter-tabs">
                <a href="?type=all&category=<?php echo urlencode($category); ?>&search=<?php echo urlencode($search_query); ?>" 
                   class="filter-tab <?php echo $type_filter == 'all' ? 'active' : ''; ?>">
                    All Resources
                </a>
                <a href="?type=video&category=<?php echo urlencode($category); ?>&search=<?php echo urlencode($search_query); ?>" 
                   class="filter-tab <?php echo $type_filter == 'video' ? 'active' : ''; ?>">
                    <i class="fas fa-video"></i> Videos
                </a>
                <a href="?type=audio&category=<?php echo urlencode($category); ?>&search=<?php echo urlencode($search_query); ?>" 
                   class="filter-tab <?php echo $type_filter == 'audio' ? 'active' : ''; ?>">
                    <i class="fas fa-headphones"></i> Audio
                </a>
                <a href="?type=document&category=<?php echo urlencode($category); ?>&search=<?php echo urlencode($search_query); ?>" 
                   class="filter-tab <?php echo $type_filter == 'document' ? 'active' : ''; ?>">
                    <i class="fas fa-file-alt"></i> Documents
                </a>
                <a href="?type=interactive&category=<?php echo urlencode($category); ?>&search=<?php echo urlencode($search_query); ?>" 
                   class="filter-tab <?php echo $type_filter == 'interactive' ? 'active' : ''; ?>">
                    <i class="fas fa-gamepad"></i> Interactive
                </a>
            </div>
            
            <div class="category-filter">
                <label>Category:</label>
                <select onchange="location.href='?type=<?php echo $type_filter; ?>&category=' + this.value + '&search=<?php echo urlencode($search_query); ?>'">
                    <option value="all">All Categories</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?php echo htmlspecialchars($cat['category']); ?>" 
                                <?php echo $category == $cat['category'] ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($cat['category']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <!-- Resources Grid -->
        <div class="resources-grid">
            <?php if (empty($resources)): ?>
                <div class="no-results">
                    <i class="fas fa-search"></i>
                    <h3>No resources found</h3>
                    <p>Try adjusting your search or filter criteria</p>
                    <a href="resources.php" class="btn btn-primary">Clear All Filters</a>
                </div>
            <?php else: ?>
                <?php foreach ($resources as $resource): ?>
                    <div class="resource-card">
                        <?php if ($resource['is_featured']): ?>
                            <div class="featured-badge">Featured</div>
                        <?php endif; ?>
                        <div class="resource-type-badge">
                            <i class="fas <?php 
                                echo $resource['resource_type'] == 'video' ? 'fa-video' : 
                                    ($resource['resource_type'] == 'audio' ? 'fa-headphones' : 
                                    ($resource['resource_type'] == 'document' ? 'fa-file-alt' : 'fa-gamepad')); 
                            ?>"></i>
                            <?php echo ucfirst($resource['resource_type']); ?>
                        </div>
                        <div class="resource-content">
                            <h3><?php echo htmlspecialchars($resource['title']); ?></h3>
                            <p><?php echo htmlspecialchars(substr($resource['description'], 0, 120)); ?>...</p>
                            <?php if ($resource['accessibility_features']): ?>
                                <div class="accessibility-features">
                                    <i class="fas fa-universal-access"></i>
                                    <?php echo htmlspecialchars(substr($resource['accessibility_features'], 0, 60)); ?>
                                </div>
                            <?php endif; ?>
                            <div class="resource-meta">
                                <span><i class="fas fa-eye"></i> <?php echo $resource['views_count']; ?> views</span>
                                <span><i class="fas fa-download"></i> <?php echo $resource['downloads_count']; ?> downloads</span>
                            </div>
                            <div class="resource-actions">
                                <a href="view_resource.php?id=<?php echo $resource['id']; ?>" class="btn-resource btn-view">
                                    View Resource
                                </a>
                                <?php if ($resource['file_path']): ?>
                                    <a href="<?php echo $resource['file_path']; ?>" class="btn-resource" download>
                                        <i class="fas fa-download"></i> Download
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
function startVoiceSearch() {
    if ('webkitSpeechRecognition' in window) {
        const recognition = new webkitSpeechRecognition();
        recognition.lang = 'en-US';
        recognition.onresult = function(event) {
            const searchTerm = event.results[0][0].transcript;
            window.location.href = '?search=' + encodeURIComponent(searchTerm);
        };
        recognition.start();
    } else {
        alert('Voice search is not supported in your browser');
    }
}
</script>

<?php include 'footer.php'; ?>