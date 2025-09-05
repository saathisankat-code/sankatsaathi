// footer.js - JavaScript to dynamically load footer content
document.addEventListener('DOMContentLoaded', function() {
    // Check if there's a footer placeholder
    const footerPlaceholder = document.getElementById('footer-placeholder');
    if (footerPlaceholder) {
        // Create the footer HTML
        const footerHTML = `
        <footer class="footer py-5 bg-dark text-light">
            <div class="container">
                <div class="row">
                    <div class="col-lg-4 col-md-6 mb-4">
                        <h5 class="fw-bold mb-4">Sankat Saathi Seva Foundation</h5>
                        <p>Eliminating classroom hunger and supporting the Right to Education of children from socio-economically challenging backgrounds.</p>
                        <div class="social-links">
                            <a href="https://www.facebook.com/sumitranandanswamiji" class="text-light me-3"><i class="fab fa-facebook-f"></i></a>
                            <a href="#" class="text-light me-3"><i class="fab fa-twitter"></i></a>
                            <a href="https://www.instagram.com/sankatsaathi/" class="text-light me-3"><i class="fab fa-instagram"></i></a>
                            <a href="#" class="text-light me-3"><i class="fab fa-linkedin-in"></i></a>
                            <a href="#" class="text-light"><i class="fab fa-youtube"></i></a>
                        </div>
                    </div>
                    
                    <div class="col-lg-2 col-md-6 mb-4">
                        <h6 class="fw-bold mb-3">Quick Links</h6>
                        <ul class="list-unstyled">
                            <li><a href="about.html" class="text-light text-decoration-none">About</a></li>
                            <li><a href="get-involved.html" class="text-light text-decoration-none">Get Involved</a></li>
                            <li><a href="impact-reports.html" class="text-light text-decoration-none">Impact Reports</a></li>
                            <li><a href="blogs.php" class="text-light text-decoration-none">Blogs</a></li>
                        </ul>
                    </div>
                    
                    <div class="col-lg-3 col-md-6 mb-4">
                        <h6 class="fw-bold mb-3">Get Involved</h6>
                        <ul class="list-unstyled">
                            <li><a href="get-involved.html" class="text-light text-decoration-none">How To Help</a></li>
                            <li><a href="get-involved.html#partnership-contact" class="text-light text-decoration-none">Volunteer</a></li>
                            <li><a href="donate.html" class="text-light text-decoration-none">Donate</a></li>
                            <li><a href="get-involved.html#partnership-contact" class="text-light text-decoration-none">Partner With Us</a></li>
                        </ul>
                    </div>
                    
                    <div class="col-lg-3 col-md-6 mb-4">
                        <h6 class="fw-bold mb-3">Contact Info</h6>
                        <div class="contact-info">
                            <p><i class="fas fa-map-marker-alt me-2"></i>Purnia,Bihar, India</p>
                            <p><i class="fas fa-envelope me-2"></i>help@sankatsaathi.org</p>
                            <p><i class="fas fa-phone me-2"></i>+91 8235811320</p>
                        </div>
                    </div>
                </div>
                
                <hr class="my-4">
                
                <div class="row align-items-center">
                    <div class="col-md-6">
                        <p class="mb-0">&copy; 2025 Sankat Saathi Seva Foundation. All rights reserved.</p>
                    </div>
                    <div class="col-md-6 text-md-end">
                        <a href="#" class="text-light text-decoration-none me-3">Privacy Policy</a>
                        <a href="#" class="text-light text-decoration-none">Terms of Service</a>
                    </div>
                </div>
            </div>
        </footer>
        `;
        
        // Insert the footer HTML
        footerPlaceholder.innerHTML = footerHTML;
    }
});
