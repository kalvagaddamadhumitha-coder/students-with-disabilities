<?php
require_once 'db.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$resource_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$message_sent = false;
$error = '';

// Get resource info
if ($resource_id) {
    $stmt = $pdo->prepare("SELECT title FROM resources WHERE id = ?");
    $stmt->execute([$resource_id]);
    $resource = $stmt->fetch();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $format_type = $_POST['format_type'];
    $additional_notes = filter_var($_POST['notes'] ?? '', FILTER_SANITIZE_STRING);
    
    // Here you would typically send an email or save to database
    // For now, just show success message
    
    $message_sent = true;
}

include 'navbar.php';
?>

<div class="request-format-container">
    <div class="container">
        <div class="request-box">
            <h1><i class="fas fa-exchange-alt"></i> Request Accessible Format</h1>
            
            <?php if ($resource_id && isset($resource)): ?>
                <p>Requesting accessible format for: <strong><?php echo htmlspecialchars($resource['title']); ?></strong></p>
            <?php endif; ?>
            
            <?php if ($message_sent): ?>
                <div class="alert alert-success">
                    Your request has been submitted! We'll contact you within 2-3 business days.
                </div>
            <?php else: ?>
                <form method="POST" class="request-form">
                    <div class="form-group">
                        <label for="format_type">Preferred Format</label>
                        <select id="format_type" name="format_type" required>
                            <option value="">Select a format</option>
                            <option value="braille">Braille</option>
                            <option value="large_print">Large Print</option>
                            <option value="audio">Audio Recording</option>
                            <option value="electronic_text">Electronic Text (e-text)</option>
                            <option value="captioned_video">Captioned Video</option>
                            <option value="sign_language">Sign Language Video</option>
                            <option value="other">Other</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="notes">Additional Notes</label>
                        <textarea id="notes" name="notes" rows="4" 
                                  placeholder="Please provide any additional information about your accessibility needs..."></textarea>
                    </div>
                    
                    <button type="submit" class="btn btn-primary">Submit Request</button>
                </form>
            <?php endif; ?>
        </div>
    </div>
</div>

<style>
.request-format-container {
    padding: 60px 0;
    background: #f5f5f5;
    min-height: calc(100vh - 200px);
}

.request-box {
    max-width: 600px;
    margin: 0 auto;
    background: white;
    padding: 40px;
    border-radius: 10px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

.request-box h1 {
    text-align: center;
    margin-bottom: 30px;
    color: var(--primary-color);
}
</style>

<?php include 'footer.php'; ?>