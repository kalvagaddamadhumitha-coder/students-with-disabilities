<?php
require_once 'db.php';
include 'navbar.php';

$message_sent = false;
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = filter_var($_POST['name'], FILTER_SANITIZE_STRING);
    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
    $subject = filter_var($_POST['subject'], FILTER_SANITIZE_STRING);
    $message = filter_var($_POST['message'], FILTER_SANITIZE_STRING);
    $accessibility_format = isset($_POST['accessibility_format']) ? 1 : 0;
    
    if (empty($name) || empty($email) || empty($message)) {
        $error = 'All fields are required';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Invalid email format';
    } else {
        try {
            $stmt = $pdo->prepare("INSERT INTO contact_messages (name, email, subject, message, accessibility_format) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$name, $email, $subject, $message, $accessibility_format]);
            $message_sent = true;
        } catch(PDOException $e) {
            $error = 'Failed to send message. Please try again.';
        }
    }
}
?>

<div class="contact-section">
    <div class="container">
        <h1>Contact Us</h1>
        <p>We're here to help! Reach out with any questions or support needs.</p>
        
        <div class="contact-grid">
            <div class="contact-info">
                <div class="info-card">
                    <i class="fas fa-envelope"></i>
                    <h3>Email Us</h3>
                    <p>support@inclusivelearn.com</p>
                    <small>Response within 24 hours</small>
                </div>
                <div class="info-card">
                    <i class="fas fa-phone"></i>
                    <h3>Call Us</h3>
                    <p>+1 (555) 123-4567</p>
                    <small>TTY relay services available</small>
                </div>
                <div class="info-card">
                    <i class="fas fa-comments"></i>
                    <h3>Video Relay</h3>
                    <p>Available for ASL users</p>
                    <small>Schedule a video call</small>
                </div>
                <div class="info-card">
                    <i class="fas fa-clock"></i>
                    <h3>Support Hours</h3>
                    <p>Monday-Friday: 9AM-6PM EST</p>
                    <small>24/7 emergency support</small>
                </div>
            </div>
            
            <div class="contact-form-container">
                <?php if ($message_sent): ?>
                    <div class="alert alert-success">
                        Thank you for your message! We'll get back to you soon.
                    </div>
                <?php endif; ?>
                
                <?php if ($error): ?>
                    <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
                <?php endif; ?>
                
                <form method="POST" class="contact-form">
                    <div class="form-group">
                        <label for="name">Your Name</label>
                        <input type="text" id="name" name="name" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="email">Email Address</label>
                        <input type="email" id="email" name="email" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="subject">Subject (Optional)</label>
                        <input type="text" id="subject" name="subject">
                    </div>
                    
                    <div class="form-group">
                        <label for="message">Message</label>
                        <textarea id="message" name="message" rows="5" required></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label class="checkbox-label">
                            <input type="checkbox" name="accessibility_format" value="1">
                            I need this communication in an accessible format
                        </label>
                    </div>
                    
                    <button type="submit" class="btn btn-primary">Send Message</button>
                </form>
            </div>
        </div>
        
        <!-- Map Section -->
        <div class="map-section">
            <h2>Visit Our Office</h2>
            <div class="map-container">
                <iframe 
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3024.2219901290355!2d-74.00369368400567!3d40.71312937933027!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x89c25a316bb4d2b5%3A0xb89d1fe6bc499443!2sDowntown%20Conference%20Center!5e0!3m2!1sen!2sus!4v1647898765432!5m2!1sen!2sus" 
                    width="100%" 
                    height="300" 
                    style="border:0;" 
                    allowfullscreen="" 
                    loading="lazy"
                    title="Office Location Map">
                </iframe>
            </div>
            <p>123 Education Lane, Suite 100, New York, NY 10001</p>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>