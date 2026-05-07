<?php
require_once 'db.php';

if (isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit();
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullname = filter_var($_POST['fullname'], FILTER_SANITIZE_STRING);
    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $disability_type = $_POST['disability_type'];
    $accessibility_needs = $_POST['accessibility_needs'];
    
    // Validation
    if ($password !== $confirm_password) {
        $error = 'Passwords do not match';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters';
    } else {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        
        try {
            $stmt = $pdo->prepare("INSERT INTO users (fullname, email, password, disability_type, accessibility_needs, email_verified) VALUES (?, ?, ?, ?, ?, 0)");
            $stmt->execute([$fullname, $email, $hashed_password, $disability_type, $accessibility_needs]);
            $success = 'Registration successful! Please login.';
        } catch(PDOException $e) {
            if ($e->errorInfo[1] == 1062) {
                $error = 'Email already exists';
            } else {
                $error = 'Registration failed. Please try again.';
            }
        }
    }
}
include 'navbar.php';
?>

<div class="auth-container">
    <div class="auth-box">
        <h2><i class="fas fa-user-plus"></i> Create an Account</h2>
        
        <?php if ($error): ?>
            <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        
        <?php if ($success): ?>
            <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
        <?php endif; ?>
        
        <form method="POST" action="" class="auth-form">
            <div class="form-group">
                <label for="fullname">Full Name</label>
                <input type="text" id="fullname" name="fullname" required>
            </div>
            
            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email" required>
            </div>
            
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
                <small>Minimum 6 characters</small>
            </div>
            
            <div class="form-group">
                <label for="confirm_password">Confirm Password</label>
                <input type="password" id="confirm_password" name="confirm_password" required>
            </div>
            
            <div class="form-group">
                <label for="disability_type">Disability Type (Optional)</label>
                <select id="disability_type" name="disability_type">
                    <option value="none">Prefer not to say</option>
                    <option value="visual">Visual Impairment</option>
                    <option value="hearing">Hearing Impairment</option>
                    <option value="learning">Learning Disability</option>
                    <option value="physical">Physical Disability</option>
                    <option value="cognitive">Cognitive Disability</option>
                </select>
            </div>
            
            <div class="form-group">
                <label for="accessibility_needs">Accessibility Needs (Optional)</label>
                <textarea id="accessibility_needs" name="accessibility_needs" rows="3" 
                          placeholder="Tell us how we can better support your learning..."></textarea>
            </div>
            
            <div class="form-group">
                <label class="checkbox-label">
                    <input type="checkbox" required> I agree to the <a href="terms.php">Terms and Conditions</a>
                </label>
            </div>
            
            <button type="submit" class="btn btn-primary btn-block">Register</button>
        </form>
        
        <div class="auth-links">
            <p>Already have an account? <a href="login.php">Login here</a></p>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>