<?php
require_once 'db.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$user_id = $_SESSION['user_id'];

// Get user data - CLOSE CURSOR after fetching
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();
$stmt->closeCursor(); // IMPORTANT: Close cursor

// Get user preferences
$stmt = $pdo->prepare("SELECT * FROM user_preferences WHERE user_id = ?");
$stmt->execute([$user_id]);
$preferences = $stmt->fetch();
$stmt->closeCursor(); // IMPORTANT: Close cursor

if (!$preferences) {
    $stmt = $pdo->prepare("INSERT INTO user_preferences (user_id) VALUES (?)");
    $stmt->execute([$user_id]);
    $stmt->closeCursor();
    $preferences = ['font_size' => 'medium', 'high_contrast' => 0, 'dyslexic_font' => 0, 'auto_captions' => 1];
}

// Get learning statistics - Separate queries with closeCursor
$stmt = $pdo->prepare("SELECT COUNT(*) as count FROM user_progress WHERE user_id = ? AND status = 'completed'");
$stmt->execute([$user_id]);
$completed = $stmt->fetch();
$stmt->closeCursor();
$completed_count = $completed['count'] ?? 0;

$stmt = $pdo->prepare("SELECT COUNT(*) as count FROM user_progress WHERE user_id = ? AND status = 'in_progress'");
$stmt->execute([$user_id]);
$in_progress = $stmt->fetch();
$stmt->closeCursor();
$in_progress_count = $in_progress['count'] ?? 0;

$stmt = $pdo->prepare("SELECT SUM(time_spent) as total FROM user_progress WHERE user_id = ?");
$stmt->execute([$user_id]);
$total_time = $stmt->fetch();
$stmt->closeCursor();
$total_hours = floor(($total_time['total'] ?? 0) / 60);

// Get achievements count
$stmt = $pdo->prepare("SELECT COUNT(*) as count FROM user_achievements WHERE user_id = ?");
$stmt->execute([$user_id]);
$achievements = $stmt->fetch();
$stmt->closeCursor();
$achievements_count = $achievements['count'] ?? 0;

// Get recent activity
$stmt = $pdo->prepare("SELECT * FROM activity_logs WHERE user_id = ? ORDER BY created_at DESC LIMIT 5");
$stmt->execute([$user_id]);
$activities = $stmt->fetchAll();
$stmt->closeCursor();

// Get recommended resources
$stmt = $pdo->prepare("SELECT * FROM resources WHERE is_published = 1 ORDER BY is_featured DESC, created_at DESC LIMIT 4");
$stmt->execute();
$recommendations = $stmt->fetchAll();
$stmt->closeCursor();

include 'navbar.php';
?>

<div class="dashboard-container">
    <div class="dashboard-header">
        <div class="container">
            <h1><i class="fas fa-tachometer-alt"></i> Welcome back, <?php echo htmlspecialchars($user['fullname']); ?>!</h1>
            <p>Your personalized inclusive learning dashboard</p>
        </div>
    </div>

    <div class="container">
        <!-- Quick Stats -->
        <div class="stats-grid-dashboard">
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-book-open"></i>
                </div>
                <div class="stat-info">
                    <h3><?php echo $completed_count; ?></h3>
                    <p>Courses Completed</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-spinner"></i>
                </div>
                <div class="stat-info">
                    <h3><?php echo $in_progress_count; ?></h3>
                    <p>In Progress</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-clock"></i>
                </div>
                <div class="stat-info">
                    <h3><?php echo $total_hours; ?></h3>
                    <p>Learning Hours</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-trophy"></i>
                </div>
                <div class="stat-info">
                    <h3><?php echo $achievements_count; ?></h3>
                    <p>Achievements</p>
                </div>
            </div>
        </div>

        <!-- Profile Card -->
        <div class="profile-card">
            <div class="profile-header">
                <div class="profile-icon">
                    <i class="fas fa-user-circle"></i>
                </div>
                <div class="profile-info">
                    <h2><?php echo htmlspecialchars($user['fullname']); ?></h2>
                    <p><i class="fas fa-envelope"></i> <?php echo htmlspecialchars($user['email']); ?></p>
                    <?php if ($user['disability_type'] && $user['disability_type'] != 'none'): ?>
                        <p><i class="fas fa-universal-access"></i> Disability Type: 
                            <span class="badge"><?php echo ucfirst(htmlspecialchars($user['disability_type'])); ?></span>
                        </p>
                    <?php endif; ?>
                </div>
                <div class="profile-actions">
                    <button onclick="openProfileSettings()" class="btn btn-secondary">
                        <i class="fas fa-edit"></i> Update Profile
                    </button>
                </div>
            </div>
            
            <?php if ($user['accessibility_needs']): ?>
                <div class="accessibility-needs">
                    <h3><i class="fas fa-hands-helping"></i> Your Accessibility Needs:</h3>
                    <p><?php echo htmlspecialchars($user['accessibility_needs']); ?></p>
                </div>
            <?php endif; ?>
        </div>

        <!-- Recommended Resources -->
        <div class="resources-section">
            <div class="section-header">
                <h2><i class="fas fa-star"></i> Recommended for You</h2>
                <a href="resources.php" class="view-all">View All Resources →</a>
            </div>
            
            <div class="resources-grid">
                <?php if (!empty($recommendations)): ?>
                    <?php foreach ($recommendations as $resource): ?>
                        <div class="resource-card">
                            <div class="resource-icon">
                                <i class="fas <?php 
                                    echo $resource['resource_type'] == 'video' ? 'fa-video' : 
                                        ($resource['resource_type'] == 'audio' ? 'fa-headphones' : 
                                        ($resource['resource_type'] == 'document' ? 'fa-file-alt' : 'fa-gamepad')); 
                                ?>"></i>
                            </div>
                            <div class="resource-content">
                                <h3><?php echo htmlspecialchars($resource['title']); ?></h3>
                                <p><?php echo htmlspecialchars(substr($resource['description'], 0, 100)); ?>...</p>
                                <div class="resource-meta">
                                    <span><i class="fas fa-eye"></i> <?php echo $resource['views_count']; ?> views</span>
                                </div>
                                <a href="view_resource.php?id=<?php echo $resource['id']; ?>" class="btn-resource">
                                    Start Learning →
                                </a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="no-resources">
                        <p>No recommendations yet. Explore our <a href="resources.php">resources page</a>!</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Recent Activity -->
        <div class="recent-activity">
            <div class="section-header">
                <h2><i class="fas fa-history"></i> Recent Activity</h2>
            </div>
            <div class="activity-list">
                <?php if (!empty($activities)): ?>
                    <?php foreach ($activities as $activity): ?>
                        <div class="activity-item">
                            <div class="activity-icon">
                                <i class="fas fa-<?php echo $activity['action'] == 'login' ? 'sign-in-alt' : 'play-circle'; ?>"></i>
                            </div>
                            <div class="activity-details">
                                <h4><?php echo ucfirst($activity['action']); ?></h4>
                                <p><?php echo htmlspecialchars($activity['details']); ?></p>
                                <small><?php echo date('M j, Y g:i A', strtotime($activity['created_at'])); ?></small>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="activity-item">
                        <p>No recent activity</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="quick-actions">
            <div class="section-header">
                <h2><i class="fas fa-bolt"></i> Quick Actions</h2>
            </div>
            <div class="actions-grid">
                <div class="action-card" onclick="location.href='resources.php'">
                    <i class="fas fa-search"></i>
                    <h3>Browse Resources</h3>
                    <p>Find learning materials</p>
                </div>
                <div class="action-card" onclick="openAccessibilityMenu()">
                    <i class="fas fa-universal-access"></i>
                    <h3>Accessibility</h3>
                    <p>Customize your experience</p>
                </div>
                <div class="action-card" onclick="location.href='community.php'">
                    <i class="fas fa-users"></i>
                    <h3>Community</h3>
                    <p>Connect with others</p>
                </div>
                <div class="action-card" onclick="location.href='contact.php'">
                    <i class="fas fa-headset"></i>
                    <h3>Get Support</h3>
                    <p>24/7 assistance</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Profile Settings Modal -->
<div id="profileModal" class="modal" style="display: none;">
    <div class="modal-content">
        <div class="modal-header">
            <h2>Update Profile</h2>
            <span class="close" onclick="closeProfileSettings()">&times;</span>
        </div>
        <div class="modal-body">
            <form id="profileForm">
                <div class="form-group">
                    <label for="fullname">Full Name</label>
                    <input type="text" id="fullname" name="fullname" value="<?php echo htmlspecialchars($user['fullname']); ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="disability_type">Disability Type</label>
                    <select id="disability_type" name="disability_type">
                        <option value="none" <?php echo $user['disability_type'] == 'none' ? 'selected' : ''; ?>>Prefer not to say</option>
                        <option value="visual" <?php echo $user['disability_type'] == 'visual' ? 'selected' : ''; ?>>Visual Impairment</option>
                        <option value="hearing" <?php echo $user['disability_type'] == 'hearing' ? 'selected' : ''; ?>>Hearing Impairment</option>
                        <option value="learning" <?php echo $user['disability_type'] == 'learning' ? 'selected' : ''; ?>>Learning Disability</option>
                        <option value="physical" <?php echo $user['disability_type'] == 'physical' ? 'selected' : ''; ?>>Physical Disability</option>
                        <option value="cognitive" <?php echo $user['disability_type'] == 'cognitive' ? 'selected' : ''; ?>>Cognitive Disability</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="accessibility_needs">Accessibility Needs</label>
                    <textarea id="accessibility_needs" name="accessibility_needs" rows="4"><?php echo htmlspecialchars($user['accessibility_needs']); ?></textarea>
                </div>
                
                <div class="form-group">
                    <label for="new_password">New Password (leave blank to keep current)</label>
                    <input type="password" id="new_password" name="new_password">
                </div>
                
                <button type="submit" class="btn btn-primary">Save Changes</button>
            </form>
        </div>
    </div>
</div>

<!-- Accessibility Menu Modal -->
<div id="accessibilityModal" class="modal" style="display: none;">
    <div class="modal-content">
        <div class="modal-header">
            <h2>Accessibility Settings</h2>
            <span class="close" onclick="closeAccessibilityModal()">&times;</span>
        </div>
        <div class="modal-body">
            <form id="accessibilityForm">
                <div class="form-group">
                    <label>Font Size</label>
                    <select name="font_size" id="font_size">
                        <option value="small" <?php echo ($preferences['font_size'] ?? 'medium') == 'small' ? 'selected' : ''; ?>>Small</option>
                        <option value="medium" <?php echo ($preferences['font_size'] ?? 'medium') == 'medium' ? 'selected' : ''; ?>>Medium</option>
                        <option value="large" <?php echo ($preferences['font_size'] ?? 'medium') == 'large' ? 'selected' : ''; ?>>Large</option>
                        <option value="x-large" <?php echo ($preferences['font_size'] ?? 'medium') == 'x-large' ? 'selected' : ''; ?>>Extra Large</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="checkbox-label">
                        <input type="checkbox" name="high_contrast" id="high_contrast" <?php echo ($preferences['high_contrast'] ?? 0) ? 'checked' : ''; ?>>
                        High Contrast Mode
                    </label>
                </div>
                <div class="form-group">
                    <label class="checkbox-label">
                        <input type="checkbox" name="dyslexic_font" id="dyslexic_font" <?php echo ($preferences['dyslexic_font'] ?? 0) ? 'checked' : ''; ?>>
                        Dyslexic Friendly Font
                    </label>
                </div>
                <div class="form-group">
                    <label class="checkbox-label">
                        <input type="checkbox" name="auto_captions" id="auto_captions" <?php echo ($preferences['auto_captions'] ?? 1) ? 'checked' : ''; ?>>
                        Auto-Captions for Videos
                    </label>
                </div>
                <button type="submit" class="btn btn-primary">Save Preferences</button>
            </form>
        </div>
    </div>
</div>

<style>
/* Dashboard specific styles */
.dashboard-container {
    background: #f5f5f5;
    min-height: calc(100vh - 200px);
}

.dashboard-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 40px 0;
    margin-bottom: 40px;
}

.dashboard-header h1 {
    font-size: 2rem;
    margin-bottom: 10px;
}

.stats-grid-dashboard {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 20px;
    margin-bottom: 30px;
}

.stat-card {
    background: white;
    padding: 20px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    gap: 15px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    transition: transform 0.3s ease;
}

.stat-card:hover {
    transform: translateY(-5px);
}

.stat-icon i {
    font-size: 2.5rem;
    color: var(--primary-color, #4a90e2);
}

.stat-info h3 {
    font-size: 1.8rem;
    margin-bottom: 5px;
}

.stat-info p {
    color: #666;
}

.profile-card {
    background: white;
    border-radius: 10px;
    padding: 25px;
    margin-bottom: 30px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

.profile-header {
    display: flex;
    align-items: center;
    gap: 20px;
    flex-wrap: wrap;
}

.profile-icon i {
    font-size: 4rem;
    color: var(--primary-color, #4a90e2);
}

.profile-info {
    flex: 1;
}

.badge {
    display: inline-block;
    padding: 5px 10px;
    background: var(--primary-color, #4a90e2);
    color: white;
    border-radius: 5px;
    font-size: 0.85rem;
}

.accessibility-needs {
    margin-top: 20px;
    padding: 15px;
    background: #f0f0f0;
    border-radius: 5px;
}

.resources-section,
.recent-activity,
.quick-actions {
    margin-bottom: 40px;
}

.section-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
}

.view-all {
    color: var(--primary-color, #4a90e2);
    text-decoration: none;
}

.resources-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 20px;
}

.resource-card {
    background: white;
    border-radius: 10px;
    overflow: hidden;
    display: flex;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    transition: transform 0.3s ease;
}

.resource-card:hover {
    transform: translateY(-5px);
}

.resource-icon {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    padding: 20px;
    display: flex;
    align-items: center;
}

.resource-icon i {
    font-size: 2rem;
    color: white;
}

.resource-content {
    padding: 20px;
    flex: 1;
}

.resource-meta {
    margin: 10px 0;
    color: #666;
    font-size: 0.85rem;
}

.btn-resource {
    display: inline-block;
    background: none;
    border: none;
    color: var(--primary-color, #4a90e2);
    cursor: pointer;
    font-weight: bold;
    text-decoration: none;
    margin-top: 10px;
}

.activity-list {
    background: white;
    border-radius: 10px;
    overflow: hidden;
}

.activity-item {
    display: flex;
    align-items: center;
    gap: 15px;
    padding: 15px 20px;
    border-bottom: 1px solid #e0e0e0;
}

.activity-item:last-child {
    border-bottom: none;
}

.activity-icon i {
    font-size: 1.5rem;
    color: var(--primary-color, #4a90e2);
}

.activity-details h4 {
    margin-bottom: 5px;
}

.activity-details small {
    color: #999;
}

.actions-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 20px;
}

.action-card {
    background: white;
    padding: 30px;
    text-align: center;
    border-radius: 10px;
    cursor: pointer;
    transition: all 0.3s ease;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

.action-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 5px 20px rgba(0,0,0,0.15);
}

.action-card i {
    font-size: 2.5rem;
    color: var(--primary-color, #4a90e2);
    margin-bottom: 15px;
}

.action-card h3 {
    margin-bottom: 10px;
}

/* Modal styles */
.modal {
    position: fixed;
    z-index: 1000;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0,0,0,0.5);
}

.modal-content {
    background-color: white;
    margin: 5% auto;
    padding: 0;
    width: 90%;
    max-width: 600px;
    border-radius: 10px;
    animation: slideDown 0.3s ease;
}

@keyframes slideDown {
    from {
        transform: translateY(-50px);
        opacity: 0;
    }
    to {
        transform: translateY(0);
        opacity: 1;
    }
}

.modal-header {
    padding: 20px;
    border-bottom: 1px solid #e0e0e0;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.modal-header .close {
    font-size: 28px;
    cursor: pointer;
}

.modal-body {
    padding: 20px;
}

.form-group {
    margin-bottom: 20px;
}

.form-group label {
    display: block;
    margin-bottom: 8px;
    font-weight: bold;
}

.form-group input,
.form-group select,
.form-group textarea {
    width: 100%;
    padding: 10px;
    border: 1px solid #ddd;
    border-radius: 5px;
    font-size: 1rem;
}

.checkbox-label {
    display: flex;
    align-items: center;
    gap: 10px;
    cursor: pointer;
}

.checkbox-label input {
    width: auto;
}

.btn {
    display: inline-block;
    padding: 10px 20px;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    text-decoration: none;
    font-size: 1rem;
}

.btn-primary {
    background: var(--primary-color, #4a90e2);
    color: white;
}

.btn-secondary {
    background: #6c757d;
    color: white;
}

.btn-block {
    width: 100%;
}

/* Responsive */
@media (max-width: 768px) {
    .profile-header {
        flex-direction: column;
        text-align: center;
    }
    
    .resource-card {
        flex-direction: column;
    }
    
    .resource-icon {
        justify-content: center;
    }
    
    .stats-grid-dashboard {
        grid-template-columns: 1fr;
    }
    
    .actions-grid {
        grid-template-columns: 1fr;
    }
}
</style>

<script>
function openProfileSettings() {
    document.getElementById('profileModal').style.display = 'block';
}

function closeProfileSettings() {
    document.getElementById('profileModal').style.display = 'none';
}

function openAccessibilityMenu() {
    document.getElementById('accessibilityModal').style.display = 'block';
}

function closeAccessibilityModal() {
    document.getElementById('accessibilityModal').style.display = 'none';
}

// Profile form submission
document.getElementById('profileForm')?.addEventListener('submit', async function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    const response = await fetch('update_profile.php', {
        method: 'POST',
        body: formData
    });
    
    const result = await response.json();
    
    if (result.success) {
        alert('Profile updated successfully!');
        location.reload();
    } else {
        alert('Error: ' + result.message);
    }
});

// Accessibility form submission
document.getElementById('accessibilityForm')?.addEventListener('submit', async function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    const response = await fetch('update_preferences.php', {
        method: 'POST',
        body: formData
    });
    
    const result = await response.json();
    
    if (result.success) {
        alert('Preferences saved!');
        location.reload();
    } else {
        alert('Error saving preferences');
    }
});

// Close modals when clicking outside
window.onclick = function(event) {
    const profileModal = document.getElementById('profileModal');
    const accessModal = document.getElementById('accessibilityModal');
    
    if (event.target == profileModal) {
        profileModal.style.display = 'none';
    }
    if (event.target == accessModal) {
        accessModal.style.display = 'none';
    }
}
</script>

<?php include 'footer.php'; ?>