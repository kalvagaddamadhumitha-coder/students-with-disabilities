<?php
require_once 'db.php';
include 'navbar.php';

// Get learning paths
$stmt = $pdo->query("
    SELECT lp.*, COUNT(lpr.resource_id) as resource_count 
    FROM learning_paths lp
    LEFT JOIN learning_path_resources lpr ON lp.id = lpr.learning_path_id
    WHERE lp.is_published = 1
    GROUP BY lp.id
    ORDER BY lp.difficulty_level
");
$paths = $stmt->fetchAll();
?>

<div class="learning-paths-page">
    <div class="paths-header">
        <div class="container">
            <h1><i class="fas fa-road"></i> Learning Paths</h1>
            <p>Structured learning journeys designed for your success</p>
        </div>
    </div>
    
    <div class="container">
        <div class="paths-grid">
            <?php foreach ($paths as $path): ?>
                <div class="path-card">
                    <div class="path-header">
                        <h3><?php echo htmlspecialchars($path['title']); ?></h3>
                        <span class="difficulty-badge <?php echo $path['difficulty_level']; ?>">
                            <?php echo ucfirst($path['difficulty_level']); ?>
                        </span>
                    </div>
                    <p><?php echo htmlspecialchars(substr($path['description'], 0, 150)); ?>...</p>
                    <div class="path-meta">
                        <span><i class="fas fa-book"></i> <?php echo $path['resource_count']; ?> resources</span>
                        <span><i class="fas fa-clock"></i> <?php echo $path['estimated_duration']; ?> hours</span>
                    </div>
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <button onclick="enrollInPath(<?php echo $path['id']; ?>)" class="btn btn-primary">
                            Start Learning
                        </button>
                    <?php else: ?>
                        <a href="login.php" class="btn btn-primary">Login to Enroll</a>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<script>
function enrollInPath(pathId) {
    fetch('enroll.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: 'path_id=' + pathId
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            window.location.href = 'dashboard.php';
        } else {
            alert('Error enrolling in learning path');
        }
    });
}
</script>

<style>
.learning-paths-page {
    min-height: calc(100vh - 200px);
    background: #f5f5f5;
}

.paths-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 60px 0;
    text-align: center;
}

.paths-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
    gap: 30px;
    margin: 40px 0;
}

.path-card {
    background: white;
    border-radius: 10px;
    padding: 25px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    transition: transform 0.3s ease;
}

.path-card:hover {
    transform: translateY(-5px);
}

.path-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 15px;
}

.difficulty-badge {
    padding: 3px 10px;
    border-radius: 20px;
    font-size: 0.8rem;
    font-weight: bold;
}

.difficulty-badge.beginner {
    background: #4caf50;
    color: white;
}

.difficulty-badge.intermediate {
    background: #ff9800;
    color: white;
}

.difficulty-badge.advanced {
    background: #f44336;
    color: white;
}

.path-meta {
    display: flex;
    gap: 15px;
    margin: 15px 0;
    color: #666;
    font-size: 0.9rem;
}
</style>

<?php include 'footer.php'; ?>