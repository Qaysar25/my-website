    <!-- Footer -->
    <footer class="bg-light py-5 mt-5">
        <div class="container">
            <div class="row g-4">
                <!-- About Section -->
                <div class="col-lg-4 col-md-6">
                    <div class="d-flex align-items-center mb-3">
                        <i class="fas fa-users-between-lines text-primary fs-3 me-2"></i>
                        <span class="fw-bold fs-5">SUAN</span>
                    </div>
                    <p class="text-muted">
                        The Somali Unity and Awareness Network (SUAN) is a youth-led civic organization dedicated to fostering a unified and prosperous future for the next generation.
                    </p>
                    <!-- Social Media Icons -->
                    <div class="d-flex gap-3 mt-3">
                        <a href="#" class="text-dark fs-5" aria-label="Facebook"><i class="fab fa-facebook"></i></a>
                        <a href="#" class="text-dark fs-5" aria-label="Twitter"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="text-dark fs-5" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="text-dark fs-5" aria-label="LinkedIn"><i class="fab fa-linkedin"></i></a>
                        <a href="#" class="text-dark fs-5" aria-label="Share"><i class="fas fa-share-nodes"></i></a>
                    </div>
                </div>
                
                <!-- Quick Links -->
                <div class="col-lg-2 col-md-6">
                    <h5 class="fw-bold mb-3">Quick Links</h5>
                    <ul class="list-unstyled footer-links">
                        <li><a href="about.php" class="text-muted text-decoration-none">Our Story</a></li>
                        <li><a href="vision-mission.php" class="text-muted text-decoration-none">Vision</a></li>
                        <li><a href="programs.php" class="text-muted text-decoration-none">Programs</a></li>
                        <li><a href="climate.php" class="text-muted text-decoration-none">Climate</a></li>
                        <li><a href="research.php" class="text-muted text-decoration-none">Research</a></li>
                        <li><a href="contact.php" class="text-muted text-decoration-none">Contact</a></li>
                    </ul>
                </div>
                
                <!-- Programs -->
                <div class="col-lg-2 col-md-6">
                    <h5 class="fw-bold mb-3">Programs</h5>
                    <ul class="list-unstyled footer-links">
                        <li><a href="programs.php#community" class="text-muted text-decoration-none">Community Awareness</a></li>
                        <li><a href="programs.php#youth" class="text-muted text-decoration-none">Youth Empowerment</a></li>
                        <li><a href="programs.php#anticorruption" class="text-muted text-decoration-none">Anti-Corruption</a></li>
                        <li><a href="programs.php#climate" class="text-muted text-decoration-none">Climate Action</a></li>
                    </ul>
                </div>
                
                <!-- Resources -->
                <div class="col-lg-2 col-md-6">
                    <h5 class="fw-bold mb-3">Resources</h5>
                    <ul class="list-unstyled footer-links">
                        <li><a href="#" class="text-muted text-decoration-none">News</a></li>
                        <li><a href="#" class="text-muted text-decoration-none">Volunteer</a></li>
                        <li><a href="#" class="text-muted text-decoration-none">Privacy Policy</a></li>
                        <li><a href="#" class="text-muted text-decoration-none">Resources</a></li>
                        <li><a href="contact.php" class="text-muted text-decoration-none">Impact Report</a></li>
                    </ul>
                </div>
                
                <!-- Newsletter -->
                <div class="col-lg-2 col-md-6">
                    <h5 class="fw-bold mb-3">Newsletter</h5>
                    <p class="text-muted small">Stay updated with our latest news and updates.</p>
                    <form id="newsletterForm" class="mt-3">
                        <div class="input-group">
                            <input type="email" class="form-control" placeholder="Your email" id="newsletter_email" required>
                            <button class="btn btn-primary" type="submit">
                                <i class="fas fa-arrow-right"></i>
                            </button>
                        </div>
                        <div id="newsletter-message" class="mt-2 small"></div>
                    </form>
                </div>
            </div>
            
            <!-- Copyright -->
            <hr class="my-4">
            <div class="row">
                <div class="col-md-6 text-center text-md-start">
                    <p class="text-muted small mb-0">
                        © <?php echo date('Y'); ?> Somali Unity and Awareness Network (SUAN). All Rights Reserved.
                    </p>
                </div>
                <div class="col-md-6 text-center text-md-end">
                    <a href="#" class="text-muted small text-decoration-none me-3">Privacy Policy</a>
                    <a href="#" class="text-muted small text-decoration-none">Terms of Service</a>
                </div>
            </div>
        </div>
    </footer>
    
    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Custom JavaScript -->
    <script src="assets/js/main.js"></script>
</body>
</html>
