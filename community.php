<?php
require_once 'db.php';
include 'navbar.php';

// Get forum topics
$stmt = $pdo->query("
    SELECT ft.*, u.fullname, COUNT(fr.id) as reply_count 
    FROM forum_topics ft
    JOIN users u ON ft.user_id = u.id
    LEFT JOIN forum_replies fr ON ft.id = fr.topic_id
    WHERE ft.is_published = 1
    GROUP BY ft.id
    ORDER BY ft.is_pinned DESC, ft.created_at DESC
    LIMIT 20
");
$topics = $stmt->fetchAll();
?>

<div class="community-page">
    <div class="community-header">
        <div class="container">
            <h1><i class="fas fa-users"></i> Community Forum</h1>
            <p>Connect with other learners, share experiences, and get support</p>
            <?php if (isset($_SESSION['user_id'])): ?>
                <button onclick="location.href='new_topic.php'" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Create New Topic
                </button>
            <?php endif; ?>
        </div>
    </div>
    
    <div class="container">
        <div class="forum-stats">
            <div class="stat-box">
                <i class="fas fa-comments"></i>
                <h3><?php echo count($topics); ?></h3>
                <p>Topics</p>
            </div>
            <div class="stat-box">
                <i class="fas fa-reply-all"></i>
                <h3>247</h3>
                <p>Replies</p>
            </div>
            <div class="stat-box">
                <i class="fas fa-users"></i>
                <h3>156</h3>
                <p>Members</p>
            </div>
        </div>
        
        <div class="topics-list">
            <div class="topics-header">
                <div class="topic-title">Topics</div>
                <div class="topic-replies">Replies</div>
                <div class="topic-last">Last Activity</div>
            </div>
            
            <?php foreach ($topics as $topic): ?>
                <div class="topic-item <?php echo $topic['is_pinned'] ? 'pinned' : ''; ?>">
                    <div class="topic-info">
                        <?php if ($topic['is_pinned']): ?>
                            <span class="pinned-badge"><i class="fas fa-thumbtack"></i> Pinned</span>
                        <?php endif; ?>
                        <h3>
                            <a href="topic.php?id=<?php echo $topic['id']; ?>">
                                <?php echo htmlspecialchars($topic['title']); ?>
                            </a>
                        </h3>
                        <div class="topic-meta">
                            Started by <?php echo htmlspecialchars($topic['fullname']); ?> 
                            <?php echo date('M j', strtotime($topic['created_at'])); ?>
                        </div>
                    </div>
                    <div class="topic-replies-count">
                        <?php echo $topic['reply_count']; ?>
                    </div>
                    <div class="topic-last-activity">
                        <?php echo date('M j, g:i A', strtotime($topic['updated_at'])); ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<style>
.community-page {
    min-height: calc(100vh - 200px);
    background: #f5f5f5;
}

.community-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 60px 0;
    text-align: center;
}

.forum-stats {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 20px;
    margin: -30px 0 40px;
}

.stat-box {
    background: white;
    padding: 20px;
    text-align: center;
    border-radius: 10px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

.stat-box i {
    font-size: 2rem;
    color: var(--primary-color);
    margin-bottom: 10px;
}

.topics-list {
    background: white;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

.topics-header {
    display: grid;
    grid-template-columns: 3fr 1fr 2fr;
    background: #f0f0f0;
    padding: 15px 20px;
    font-weight: bold;
    border-bottom: 1px solid #ddd;
}

.topic-item {
    display: grid;
    grid-template-columns: 3fr 1fr 2fr;
    padding: 20px;
    border-bottom: 1px solid #e0e0e0;
    transition: background 0.3s ease;
}

.topic-item:hover {
    background: #f9f9f9;
}

.topic-item.pinned {
    background: #fff9e6;
}

.pinned-badge {
    display: inline-block;
    background: #ff9800;
    color: white;
    padding: 2px 8px;
    border-radius: 3px;
    font-size: 0.75rem;
    margin-bottom: 5px;
}

.topic-meta {
    font-size: 0.85rem;
    color: #666;
    margin-top: 5px;
}

@media (max-width: 768px) {
    .topics-header,
    .topic-item {
        grid-template-columns: 1fr;
        gap: 10px;
    }
    
    .topics-header {
        display: none;
    }
    
    .topic-replies-count,
    .topic-last-activity {
        font-size: 0.85rem;
        color: #666;
    }
}
</style>

<?php include 'footer.php'; ?>