</main>
    
    <footer class="footer" role="contentinfo">
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h3><i class="fas fa-hands-helping"></i> InclusiveLearn</h3>
                    <p>Making education accessible for everyone, regardless of ability.</p>
                    <div class="social-links">
                        <a href="#" aria-label="Facebook"><i class="fab fa-facebook"></i></a>
                        <a href="#" aria-label="Twitter"><i class="fab fa-twitter"></i></a>
                        <a href="#" aria-label="LinkedIn"><i class="fab fa-linkedin"></i></a>
                        <a href="#" aria-label="YouTube"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>
                
                <div class="footer-section">
                    <h3>Quick Links</h3>
                    <ul>
                        <li><a href="about.php">About Us</a></li>
                        <li><a href="resources.php">Resources</a></li>
                        <li><a href="contact.php">Contact</a></li>
                        <li><a href="privacy.php">Privacy Policy</a></li>
                        <li><a href="terms.php">Terms of Use</a></li>
                    </ul>
                </div>
                
                <div class="footer-section">
                    <h3>Support</h3>
                    <ul>
                        <li><a href="faq.php">FAQ</a></li>
                        <li><a href="accessibility.php">Accessibility Statement</a></li>
                        <li><a href="contact.php">Technical Support</a></li>
                        <li><a href="feedback.php">Send Feedback</a></li>
                    </ul>
                </div>
                
                <div class="footer-section">
                    <h3>Newsletter</h3>
                    <p>Subscribe for updates on new resources</p>
                    <form class="newsletter-form" method="POST" action="subscribe.php">
                        <input type="email" name="email" placeholder="Your email" aria-label="Email for newsletter">
                        <button type="submit">Subscribe</button>
                    </form>
                </div>
            </div>
            
            <div class="footer-bottom">
                <p>&copy; <?php echo date('Y'); ?> Inclusive Learning Platform. All rights reserved.</p>
                <p>Committed to WCAG 2.1 AA compliance</p>
            </div>
        </div>
    </footer>
    
    <script src="js/main.js"></script>
</body>
</html>