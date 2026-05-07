<?php
$isLoggedIn = isset($_SESSION['user_id']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <title>Inclusive Learning Platform</title>
    <link rel="stylesheet" href="css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <!-- Skip to content link for accessibility -->
    <a href="#main-content" class="skip-link">Skip to main content</a>
    
    <!-- Accessibility Toolbar -->
    <div class="accessibility-toolbar" id="accessibilityToolbar">
        <button onclick="increaseFontSize()" aria-label="Increase font size" title="Increase font size (Alt + +)">
            <i class="fas fa-search-plus"></i> A+
        </button>
        <button onclick="decreaseFontSize()" aria-label="Decrease font size" title="Decrease font size (Alt + -)">
            <i class="fas fa-search-minus"></i> A-
        </button>
        <button onclick="toggleHighContrast()" aria-label="Toggle high contrast mode" title="High contrast mode (Alt + C)">
            <i class="fas fa-adjust"></i>
        </button>
        <button onclick="toggleDyslexicFont()" aria-label="Toggle dyslexic font" title="Dyslexic friendly font">
            <i class="fas fa-font"></i> Dys
        </button>
        <button onclick="openAccessibilityMenu()" aria-label="More accessibility options" title="Accessibility menu (Alt + A)">
            <i class="fas fa-cog"></i>
        </button>
    </div>

    <!-- Navigation Bar -->
    <nav class="navbar" role="navigation" aria-label="Main navigation">
        <div class="nav-container">
            <div class="logo">
                <a href="index.php">
                    <i class="fas fa-hands-helping"></i>
                    <span>InclusiveLearn</span>
                </a>
            </div>
            
            <button class="mobile-menu-btn" onclick="toggleMobileMenu()" aria-label="Menu" aria-expanded="false">
                <i class="fas fa-bars"></i>
            </button>
            
            <ul class="nav-menu" id="navMenu" role="menubar">
                <li role="none"><a href="index.php" role="menuitem"><i class="fas fa-home"></i> Home</a></li>
                <li role="none"><a href="about.php" role="menuitem"><i class="fas fa-info-circle"></i> About</a></li>
                <li role="none"><a href="resources.php" role="menuitem"><i class="fas fa-book-open"></i> Resources</a></li>
                <li role="none"><a href="community.php" role="menuitem"><i class="fas fa-users"></i> Community</a></li>
                <li role="none"><a href="contact.php" role="menuitem"><i class="fas fa-envelope"></i> Contact</a></li>
                <?php if ($isLoggedIn): ?>
                    <li role="none"><a href="dashboard.php" role="menuitem"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
                    <li role="none"><a href="logout.php" role="menuitem"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
                <?php else: ?>
                    <li role="none"><a href="login.php" role="menuitem"><i class="fas fa-sign-in-alt"></i> Login</a></li>
                    <li role="none"><a href="register.php" role="menuitem"><i class="fas fa-user-plus"></i> Register</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </nav>
    
    <main id="main-content" role="main">