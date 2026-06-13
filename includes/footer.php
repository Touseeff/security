<?php
// Use site config from header
$site_phone = isset($site_phone) ? $site_phone : '+92 321 1234567';
$site_phone_raw = isset($site_phone_raw) ? $site_phone_raw : '+923211234567';
$site_email = isset($site_email) ? $site_email : 'info@ultracam.pk';
$site_address = isset($site_address) ? $site_address : 'Office 12, Block C, Gulberg III, Lahore, Pakistan';
?>
    <!-- Main Footer Start -->
    <footer class="main-footer">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <!-- Main Footer Box Start -->
                    <div class="main-footer-box">
                        <!-- Footer Logo Start -->
                        <div class="footer-logo">
                            <img src="images/footer-logo.svg" alt="UltraCam Logo" loading="lazy">
                        </div>
                        <!-- Footer Logo End -->

                        <!-- Footer Contact Details Start -->
                        <div class="footer-contact-details">
                            <!-- Footer Contact Item Start -->
                            <div class="footer-contact-item">
                                <div class="icon-box">
                                    <img src="images/icon-phone.svg" alt="" loading="lazy">
                                </div>
                                <div class="footer-contact-item-content">
                                    <p>phone number</p>
                                    <h3><a href="tel:<?php echo $site_phone_raw; ?>"><?php echo $site_phone; ?></a></h3>
                                </div>
                            </div>
                            <!-- Footer Contact Item End -->

                            <!-- Footer Contact Item Start -->
                            <div class="footer-contact-item">
                                <div class="icon-box">
                                    <img src="images/icon-mail.svg" alt="" loading="lazy">
                                </div>
                                <div class="footer-contact-item-content">
                                    <p>email address</p>
                                    <h3><a href="mailto:<?php echo $site_email; ?>"><?php echo $site_email; ?></a></h3>
                                </div>
                            </div>
                            <!-- Footer Contact Item End -->

                            <!-- Footer Contact Item Start -->
                            <div class="footer-contact-item">
                                <div class="icon-box">
                                    <img src="images/icon-location.svg" alt="" loading="lazy">
                                </div>
                                <div class="footer-contact-item-content">
                                    <p>location</p>
                                    <h3><?php echo $site_address; ?></h3>
                                </div>
                            </div>
                            <!-- Footer Contact Item End -->
                        </div>
                        <!-- Footer Contact Details End -->
                    </div>
                    <!-- Main Footer Box End -->
                </div>

                <div class="col-lg-4 col-md-6">
                    <!-- About Footer Start -->
                    <div class="about-footer">
                        <!-- Footer Links Start -->
                        <div class="footer-links">
                            <h3>About UltraCam</h3>
                            <p>Pakistan's trusted CCTV security provider. We deliver advanced surveillance solutions ensuring 24/7 protection across Karachi, Lahore, Islamabad and all major cities.</p>
                        </div>
                        <!-- Footer Links End -->

                        <!-- Footer Social Links Start -->
                        <div class="footer-social-links">
                            <ul>
                                <li><a href="javascript:void(0)" aria-label="Facebook"><i class="fa-brands fa-facebook-f"></i></a></li>
                                <li><a href="javascript:void(0)" aria-label="Instagram"><i class="fa-brands fa-instagram"></i></a></li>
                                <li><a href="javascript:void(0)" aria-label="Twitter"><i class="fa-brands fa-x-twitter"></i></a></li>
                                <li><a href="javascript:void(0)" aria-label="LinkedIn"><i class="fa-brands fa-linkedin-in"></i></a></li>
                            </ul>
                        </div>
                        <!-- Footer Social Links End -->
                    </div>
                    <!-- About Footer End -->
                </div>

                <div class="col-lg-2 col-md-6">
                    <!-- Footer Links Start -->
                    <div class="footer-links">
                        <h3>Quick Links</h3>
                        <ul>
                            <li><a href="/">Home</a></li>
                            <li><a href="about">About Us</a></li>
                            <li><a href="services">Services</a></li>
                            <li><a href="projects">Projects</a></li>
                            <li><a href="blog">Blog</a></li>
                            <li><a href="contact">Contact</a></li>
                        </ul>
                    </div>
                    <!-- Footer Links End -->
                </div>

                <div class="col-lg-2 col-md-6">
                    <!-- Footer Links Start -->
                    <div class="footer-links">
                        <h3>Services</h3>
                        <ul>
                            <li><a href="service-single">CCTV Installation</a></li>
                            <li><a href="service-single">Access Control</a></li>
                            <li><a href="service-single">Home Security</a></li>
                            <li><a href="service-single">24/7 Monitoring</a></li>
                            <li><a href="service-single">Alarm Systems</a></li>
                        </ul>
                    </div>
                    <!-- Footer Links End -->
                </div>

                <div class="col-lg-4 col-md-6">
                    <!-- Newsletter Form Start -->
                    <div class="newsletter-form footer-links">
                        <h3>Subscribe</h3>
                        <p>Stay updated with the latest security trends and offers across Pakistan.</p>
                        <form id="newsletterForm" action="javascript:void(0)" method="POST">
                            <div class="form-group">
                                <label for="mail" class="visually-hidden">Email address</label>
                                <input type="email" name="email" class="form-control" id="mail" placeholder="Enter Your Email" required="">
                                <button type="submit" class="newsletter-btn" aria-label="Subscribe"><i class="fa-regular fa-paper-plane"></i></button>
                            </div>
                        </form>
                    </div>
                    <!-- Newsletter Form End -->
                </div>
            </div>
        </div>

        <!-- Footer Copyright Start -->
        <div class="footer-copyright">
            <div class="container">
                <div class="row">
                    <div class="col-md-6">
                        <!-- Footer Copyright Text Start -->
                        <div class="footer-copyright-text">
                            <p>Copyright &copy; <?php echo date('Y'); ?> UltraCam Pakistan. All Rights Reserved.</p>
                        </div>
                        <!-- Footer Copyright Text End -->
                    </div>

                    <div class="col-md-6">
                        <!-- Footer Privacy Policy Start -->
                        <div class="footer-privacy-policy">
                            <ul>
                                <li><a href="javascript:void(0)">Help</a></li>
                                <li><a href="javascript:void(0)">Privacy Policy</a></li>
                                <li><a href="javascript:void(0)">Terms & Conditions</a></li>
                            </ul>
                        </div>
                        <!-- Footer Privacy Policy End -->
                    </div>
                </div>
            </div>
        </div>
        <!-- Footer Copyright End -->
    </footer>
    <!-- Main Footer End -->

    <!-- Jquery Library File -->
    <script src="js/jquery-3.7.1.min.js"></script>
    <!-- Bootstrap js file -->
    <script src="js/bootstrap.min.js"></script>
    <!-- Validator js file -->
    <script src="js/validator.min.js"></script>
    <!-- SlickNav js file -->
    <script src="js/jquery.slicknav.js"></script>
    <!-- Swiper js file -->
    <script src="js/swiper-bundle.min.js"></script>
    <!-- Counter js file -->
    <script src="js/jquery.waypoints.min.js"></script>
    <script src="js/jquery.counterup.min.js"></script>
    <!-- Isotop js file -->
    <script src="js/isotope.min.js"></script>
    <!-- Magnific js file -->
    <script src="js/jquery.magnific-popup.min.js"></script>
    <!-- SmoothScroll -->
    <script src="js/SmoothScroll.js"></script>
    <!-- Parallax js -->
    <script src="js/parallaxie.js"></script>
    <!-- MagicCursor js file -->
    <script src="js/gsap.min.js"></script>
    <script src="js/magiccursor.js"></script>
    <!-- Text Effect js file -->
    <script src="js/SplitText.js"></script>
    <script src="js/ScrollTrigger.min.js"></script>
    <!-- YTPlayer js File -->
    <script src="js/jquery.mb.YTPlayer.min.js"></script>
    <!-- Wow js file -->
    <script src="js/wow.min.js"></script>
    <!-- Main Custom js file -->
    <script src="js/function.js"></script>
</body>
</html>