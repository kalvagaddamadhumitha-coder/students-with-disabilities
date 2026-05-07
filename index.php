<?php
require_once 'db.php';
include 'navbar.php';
?>

<div class="hero-section">
    <div class="hero-content">
        <h1>Inclusive Learning for Everyone</h1>
        <p>Empowering students with disabilities through accessible education and resources</p>
        <div class="hero-buttons">
            <a href="register.php" class="btn btn-primary">Get Started</a>
            <a href="resources.php" class="btn btn-secondary">Explore Resources</a>
        </div>
    </div>
</div>

<div class="features-section">
    <div class="container">
        <h2>Why Choose InclusiveLearn?</h2>
        <div class="features-grid">
            <div class="feature-card">
                <i class="fas fa-universal-access"></i>
                <h3>Fully Accessible</h3>
                <p>Screen reader compatible, keyboard navigation, and customizable display options</p>
            </div>
            <div class="feature-card">
                <i class="fas fa-chalkboard-teacher"></i>
                <h3>Specialized Resources</h3>
                <p>Learning materials designed for various disabilities including visual, hearing, and learning disabilities</p>
            </div>
            <div class="feature-card">
                <i class="fas fa-users"></i>
                <h3>Supportive Community</h3>
                <p>Connect with peers and educators who understand your needs</p>
            </div>
            <div class="feature-card">
                <i class="fas fa-assistive-listening-systems"></i>
                <h3>Assistive Technology</h3>
                <p>Integration with leading assistive technologies and tools</p>
            </div>
        </div>
    </div>
</div>

<div class="stats-section">
    <div class="container">
        <div class="stats-grid">
            <div class="stat">
                <h3>500+</h3>
                <p>Accessible Resources</p>
            </div>
            <div class="stat">
                <h3>1000+</h3>
                <p>Active Students</p>
            </div>
            <div class="stat">
                <h3>50+</h3>
                <p>Partner Institutions</p>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>