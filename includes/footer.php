        <footer>
            <div class="footer-info">
            <div id="nmlogo">
                <img src="img/nmlogowhite.png" alt="Netmatters Logo">
            </div>
            <div class="socials">
                <h4>FOLLOW US ON:</h4>
                <div class="social-btn">
                    <a id="facebook" href="#" aria-label="Facebook">
                        <svg aria-hidden="true" viewBox="0 0 32 32"><use href="SVG/symbol-defs.svg#icon-facebook"></use></svg>
                    </a>
                    <a id="in" href="#" aria-label="LinkedIn">
                        <svg aria-hidden="true" viewBox="0 0 32 32"><use href="SVG/symbol-defs.svg#icon-linkedin2"></use></svg>
                    </a>
                    <a id="x" href="#" aria-label="X">
                        <svg aria-hidden="true" viewBox="0 0 32 32"><use href="SVG/symbol-defs.svg#icon-x"></use></svg>
                    </a>
                    <a id="instagram" href="#" aria-label="Instagram">
                        <svg aria-hidden="true" viewBox="0 0 32 32"><use href="SVG/symbol-defs.svg#icon-instagram"></use></svg>
                    </a>
                </div>
            </div>
            </div>
            <div class="container">
                <div class="footer-row">
                    <div class="footer-menu">
                        <h4>About Netmatters</h4>
                        <div class="about-links">
                            <ul>
                                <li id="news"><a href="#">News</a></li>
                                <li id="careers"><a href="#">Our Careers</a></li>
                                <li id="team"><a href="#">Our Team</a></li>
                                <li id="footer-contact"><a href="#">Contact Us</a></li>
                                <li id="privacy"><a href="#">Privacy Policy</a></li>
                                <li id="cookie"><a href="#">Cookie Policy</a></li>
                                <li id="data"><a href="#">Data Retention</a></li>
                                <li id="cctv"><a href="#">CCTV Policy</a></li>
                                <li id="environmental"><a href="#">Environmental Policy</a></li>
                                <li id="harass"><a href="#">Sexual Harassment Policy</a></li>
                                <li id="slavery"><a href="#">Modern Slavery Statement</a></li>
                                <li id="tandc"><a href="#">Terms & Conditions</a></li>
                            </ul>
                        </div>
                    </div>

                    <div class="footer-menu">
                        <h4>Our Services</h4>
                        <div class="about-links">
                            <ul>
                                <li id="software"><a href="#">Bespoke Software</a></li>
                                <li id="footer-support"><a href="#">IT Support</a></li>
                                <li id="footer-marketing"><a href="#">Digital Marketing</a></li>
                                <li id="telecom"><a href="#">Telecom Services</a></li>
                                <li id="footer-design"><a href="#">Web Design</a></li>
                                <li id="Cyber"><a href="#">Cyber Security</a></li>
                                <li id="develop"><a href="#">Development Training</a></li>
                            </ul>
                        </div>
                    </div>

                    <div class="footer-menu">
                        <h4>Our Industries</h4>
                        <div class="about-links">
                            <ul>
                                <li id="financial"><a href="#">Financial Services</a></li>
                                <li id="construction"><a href="#">Construction</a></li>
                                <li id="retail"><a href="#">Retail & E-Commerce</a></li>
                                <li id="non-profit"><a href="#">Non-Profits</a></li>
                                <li id="sme"><a href="#">SME's</a></li>
                                <li id="health"><a href="#">Healthcare</a></li>
                                <li id="education"><a href="#">Education & Training</a></li>
                                <li id="travel"><a href="#">Travel & Leisure</a></li>
                                <li id="manufacturing"><a href="#">Manufacturing & Offshore</a></li>
                            </ul>
                        </div>
                    </div>

                    <div class="footer-menu">
                        <h4>Locations</h4>
                        <div class="about-links">
                            <ul>
                                <li id="cambridge"><a href="#">Cambridge Office</a></li>
                                <li id="wymondham"><a href="#">Wymondham Office</a></li>
                                <li id="yarmouth"><a href="#">Great Yarmouth Office</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <div class="copyright">
                <p><span>&copy;</span> Copyright Netmatters 2025.<br>
                All rights reserved.<br>
                Sitemap</p>
            </div>
        </footer>
        <?php if (!($contactPage ?? false)): ?>
        <div class="cookie-popup" id="cookie-popup">
            <section class="cookie-box" role="dialog" aria-modal="true" aria-labelledby="cookie-title">
                <div class="cookie-header">
                    <h2 id="cookie-title">Cookies Policy</h2>
                </div>
                <div class="cookie-body">
                    <p>Our website uses cookies. This helps us provide you with a good experience on our website. To see what cookies we use and what they do, and to opt-in on non-essential cookies click "change settings". For a detailed explanation, click on <a href="#">Privacy Policy</a> otherwise click "Accept Cookies" to enter.</p>
                </div>
                <div class="cookie-buttons">
                    <button class="cookie-button settings-button" id="cookie-settings" type="button">Change Settings</button>
                    <button class="cookie-button accept-button" id="accept-cookies" type="button">Accept Cookies</button>
                </div>
            </section>
        </div>
        <?php endif; ?>

        <?php if ($contactPage ?? false): ?>
        <script src="js/side-nav.js"></script>
        <script src="js/header.js"></script>
        <script src="js/form.js"></script>
        <?php else: ?>
        <script src="js/splide.min.js"></script>
        <script src="js/bannerSlider.js"></script>
        <script src="js/side-nav.js"></script>
        <script src="js/header.js"></script>
        <script src="js/clientCards.js"></script>
        <script src="js/cookie.js"></script>
        <?php endif; ?>
    </body>
</html>