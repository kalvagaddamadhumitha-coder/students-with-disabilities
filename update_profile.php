<?php
require_once 'db.php';

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

$user_id = $_SESSION['user_id'];
$response = ['success' => false, 'message' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullname = filter_var($_POST['fullname'] ?? '', FILTER_SANITIZE_STRING);
    $email = filter_var($_POST['email'] ?? '', FILTER_SANITIZE_EMAIL);
    $disability_type = $_POST['disability_type'] ?? 'none';
    $accessibility_needs = filter_var($_POST['accessibility_needs'] ?? '', FILTER_SANITIZE_STRING);
    $new_password = $_POST['new_password'] ?? '';
    
    // Validate email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $response['message'] = 'Invalid email format';
        echo json_encode($response);
        exit();
    }
    
    try {
        // Check if email is taken by another user
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ? AND id != ?");
        $stmt->execute([$email, $user_id]);
        if ($stmt->fetch()) {
            $response['message'] = 'Email already in use';
            echo json_encode($response);
            exit();
        }
        
        // Update user information
        if (!empty($new_password)) {
            $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("UPDATE users SET fullname = ?, email = ?, password = ?, disability_type = ?, accessibility_needs = ? WHERE id = ?");
            $stmt->execute([$fullname, $email, $hashed_password, $disability_type, $accessibility_needs, $user_id]);
        } else {
            $stmt = $pdo->prepare("UPDATE users SET fullname = ?, email = ?, disability_type = ?, accessibility_needs = ? WHERE id = ?");
            $stmt->execute([$fullname, $email, $disability_type, $accessibility_needs, $user_id]);
        }
        
        // Update session
        $_SESSION['user_name'] = $fullname;
        $_SESSION['disability_type'] = $disability_type;
        
        $response['success'] = true;
        $response['message'] = 'Profile updated successfully';
    } catch (PDOException $e) {
        $response['message'] = 'Database error: ' . $e->getMessage();
    }
}

header('Content-Type: application/json');
echo json_encode($response);
?>