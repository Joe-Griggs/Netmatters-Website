<?php
require_once realpath(__DIR__ . "/vendor/autoload.php");
use Dotenv\Dotenv;
$dotenv = Dotenv::createImmutable(__DIR__);
$dotenv->load();

$pdo = require __DIR__ . '/config/database.php';
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="css/splide.min.css">
        <link rel="stylesheet" href="css/styles.css">
        <title>Netmatters Homepage</title>
    </head>
    <body>
        <div class="header">
            <header class="header-top">
                <div id="header-logo">
                    <img src="img/nmlogoblue.png" alt="Netmatters Logo">
                </div> <!--Header hides when scrolling down and appears when coming up-->
                <div id="contact">
                    <a id="head-contact-phone" href="contact.html" aria-label="contact">
                       <svg aria-hidden="true" viewBox="0 0 32 32"><use href="SVG/symbol-defs.svg#icon-paperplane"></use></svg>
                    </a>
                </div>
                <div id="support">
                    <a id="head-support" class="header-action header-action--support" href="contact.html" aria-label="Support">
                        <svg aria-hidden="true" viewBox="0 0 32 32"><use href="SVG/symbol-defs.svg#icon-mouse"></use></svg>SUPPORT
                    </a>
                </div>
                <div id="contact-2">
                    <a id="head-contact" class="header-action header-action--contact" href="contact.html" aria-label="Contact">
                        <svg aria-hidden="true" viewBox="0 0 32 32"><use href="SVG/symbol-defs.svg#icon-paperplane"></use></svg>CONTACT
                    </a>
                </div>
                <div id="search-btn">
                    <button type="button" aria-label="Search"><svg aria-hidden="true" viewBox="0 0 40 32"><use href="SVG/symbol-defs.svg#icon-magnifying-glass"></use></svg></button>
                </div>
                <div id="side-nav">
                    <input type="checkbox" id="nav-toggle">
                    <label for="nav-toggle" class="hamburger"><span></span><span></span><span></span></label>
                </div>
                    <div class="search">
                        <input type="search" id="search-bar" placeholder="Search..."><button type="button" aria-label="Search"><svg aria-hidden="true" viewBox="0 0 40 32"><use href="SVG/symbol-defs.svg#icon-magnifying-glass"></use></svg></button>
                    </div>
            </header>
            <div class="main-nav">
                <div class="nav-item nav-con-dev">
                    <button id="nav-con-dev"><svg aria-hidden="true" viewBox="0 0 32 32"><use href="SVG/symbol-defs.svg#icon-laptop"></use></svg><span class="top-words">CONSULTANCY</span><span class="bottom-words">&amp; DEVELOPMENT</span></button>
                    <div class="dropdown">
                        <h4 class="drop-header">Our Consultancy & Development Services</h4>
                        <div class="dropdown-item"><svg aria-hidden="true"><use href="SVG/symbol-defs.svg#icon-cogs"></use></svg><a href="#">Bespoke CRM</a></div>
                        <div class="dropdown-item"><svg aria-hidden="true"><use href="SVG/symbol-defs.svg#icon-briefcase"></use></svg><a href="#">Business Automation</a></div>
                        <div class="dropdown-item"><svg aria-hidden="true"><use href="SVG/symbol-defs.svg#icon-arrow-shuffle"></use></svg><a href="#">Software Integrations</a></div>
                        <div class="dropdown-item"><svg aria-hidden="true"><use href="SVG/symbol-defs.svg#icon-mobile"></use></svg><a href="#">Mobile App Development</a></div>
                        <div class="dropdown-item"><svg aria-hidden="true"><use href="SVG/symbol-defs.svg#icon-folder"></use></svg><a href="#">Bespoke Databases</a></div>
                        <div class="dropdown-item"><svg aria-hidden="true"><use href="SVG/symbol-defs.svg#icon-tab"></use></svg><a href="#">Sharepoint Development</a></div>
                        <div class="dropdown-item"><svg aria-hidden="true"><use href="SVG/symbol-defs.svg#icon-download"></use></svg><a href="#">Operational Systems</a></div>
                        <div class="dropdown-item"><svg aria-hidden="true"><use href="SVG/symbol-defs.svg#icon-users"></use></svg><a href="#">Business Central Implementation</a></div>
                        <div class="dropdown-item"><svg aria-hidden="true"><use href="SVG/symbol-defs.svg#icon-laptop"></use></svg><a href="#">Internet of Things (IoT) Software</a></div>
                        <div class="dropdown-item"><svg aria-hidden="true"><use href="SVG/symbol-defs.svg#icon-cloud"></use></svg><a href="#">Intranet Development</a></div>
                        <div class="dropdown-item"><svg aria-hidden="true"><use href="SVG/symbol-defs.svg#icon-cloud-download"></use></svg><a href="#">Customer Portal Development</a></div>
                        <div class="dropdown-item"><svg aria-hidden="true"><use href="SVG/symbol-defs.svg#icon-earth"></use></svg><a href="#">Reporting Hub</a></div>
                        <div class="dropdown-item"><svg aria-hidden="true"><use href="SVG/symbol-defs.svg#icon-handshake-o"></use></svg><a href="#">SAP S/4HANA Management</a></div>
                    </div>
                </div>
                <div class="nav-item nav-it-support">
                    <button id="nav-it-support"><svg aria-hidden="true" viewBox="0 0 32 32"><use href="SVG/symbol-defs.svg#icon-display"></use></svg><span class="top-words">IT</span><span class="bottom-words">SUPPORT</span></button>
                    <div class="dropdown">
                        <h4 class="drop-header">Our IT Support Services</h4>
                        <div class="dropdown-item"><svg aria-hidden="true"><use href="SVG/symbol-defs.svg#icon-headphones"></use></svg><a href="#">Managed IT Support</a></div>
                        <div class="dropdown-item"><svg aria-hidden="true"><use href="SVG/symbol-defs.svg#icon-briefcase"></use></svg><a href="#">Business IT Support</a></div>
                        <div class="dropdown-item"><svg aria-hidden="true"><use href="SVG/symbol-defs.svg#icon-laptop"></use></svg><a href="#">Office 365 for Business</a></div>
                        <div class="dropdown-item"><svg aria-hidden="true"><use href="SVG/symbol-defs.svg#icon-school"></use></svg><a href="#">IT Consultancy</a></div>
                        <div class="dropdown-item"><svg aria-hidden="true"><use href="SVG/symbol-defs.svg#icon-cloud"></use></svg><a href="#">Cloud Service Provider</a></div>
                        <div class="dropdown-item"><svg aria-hidden="true"><use href="SVG/symbol-defs.svg#icon-drive"></use></svg><a href="#">Data Backup &amp; Disaster Recovery</a></div>
                    </div>
                </div>
                <div class="nav-item nav-marketing">
                    <button id="nav-marketing"><svg aria-hidden="true" viewBox="0 0 32 32"><use href="SVG/symbol-defs.svg#icon-bar-graph"></use></svg><span class="top-words">DIGITAL</span><span class="bottom-words">MARKETING</span></button>
                    <div class="dropdown">
                        <h4 class="drop-header">Our Digital Marketing Services</h4>
                        <div class="dropdown-item"><svg aria-hidden="true"><use href="SVG/symbol-defs.svg#icon-magnifying-glass"></use></svg><a href="#">Search Engine Optimisation (SEO)</a></div>
                        <div class="dropdown-item"><svg aria-hidden="true"><use href="SVG/symbol-defs.svg#icon-money"></use></svg><a href="#">Pay Per Click Advertising (PPC)</a></div>
                        <div class="dropdown-item"><svg aria-hidden="true"><use href="SVG/symbol-defs.svg#icon-stats-dots"></use></svg><a href="#">Conversion Rate Optimisation (CRO)</a></div>
                        <div class="dropdown-item"><svg aria-hidden="true"><use href="SVG/symbol-defs.svg#icon-envelope"></use></svg><a href="#">Email Marketing</a></div>
                        <div class="dropdown-item"><svg aria-hidden="true"><use href="SVG/symbol-defs.svg#icon-users"></use></svg><a href="#">Social Media Marketing</a></div>
                        <div class="dropdown-item"><svg aria-hidden="true"><use href="SVG/symbol-defs.svg#icon-pencil"></use></svg><a href="#">Content Marketing</a></div>
                    </div>
                </div>
                <div class="nav-item nav-telecoms">
                    <button id="nav-telecoms"><svg aria-hidden="true" viewBox="0 0 32 32"><use href="SVG/symbol-defs.svg#icon-phone_in_talk"></use></svg><span class="top-words">TELECOMS</span><span class="bottom-words">SERVICES</span></button>
                    <div class="dropdown">
                        <h4 class="drop-header">Our Telecoms Services</h4>
                        <div class="dropdown-item"><svg aria-hidden="true"><use href="SVG/symbol-defs.svg#icon-ticket"></use></svg><a href="#">Business Mobile</a></div>
                        <div class="dropdown-item"><svg aria-hidden="true"><use href="SVG/symbol-defs.svg#icon-phone"></use></svg><a href="#">Phone System Health Check</a></div>
                        <div class="dropdown-item"><svg aria-hidden="true"><use href="SVG/symbol-defs.svg#icon-phone-square"></use></svg><a href="#">Business Phone Systems</a></div>
                        <div class="dropdown-item"><svg aria-hidden="true"><use href="SVG/symbol-defs.svg#icon-meter"></use></svg><a href="#">Business Connectivity</a></div>
                        <div class="dropdown-item"><svg aria-hidden="true"><use href="SVG/symbol-defs.svg#icon-handshake-o"></use></svg><a href="#">Telecoms Bill Review</a></div>
                        <div class="dropdown-item"><svg aria-hidden="true"><use href="SVG/symbol-defs.svg#icon-phone_in_talk"></use></svg><a href="#">3CX Systems</a></div>
                    </div>
                </div>
                <div class="nav-item nav-design">
                    <button id="nav-design"><svg aria-hidden="true" viewBox="0 0 40 32"><use href="SVG/symbol-defs.svg#icon-embed2"></use></svg><span class="top-words">WEB</span><span class="bottom-words">DESIGN</span></button>
                    <div class="dropdown">
                        <h4 class="drop-header">Our Web Design Services</h4>
                        <div class="dropdown-item"><svg aria-hidden="true"><use href="SVG/symbol-defs.svg#icon-pencil"></use></svg><a href="#">Bespoke Website Design</a></div>
                        <div class="dropdown-item"><svg aria-hidden="true"><use href="SVG/symbol-defs.svg#icon-cart"></use></svg><a href="#">eCommerce Website Design</a></div>
                        <div class="dropdown-item"><svg aria-hidden="true"><use href="SVG/symbol-defs.svg#icon-display"></use></svg><a href="#">Pay Monthly Websites</a></div>
                        <div class="dropdown-item"><svg aria-hidden="true"><use href="SVG/symbol-defs.svg#icon-bullhorn"></use></svg><a href="#">Branding &amp; Design</a></div>
                        <div class="dropdown-item"><svg aria-hidden="true"><use href="SVG/symbol-defs.svg#icon-mobile"></use></svg><a href="#">Mobile App Development</a></div>
                        <div class="dropdown-item"><svg aria-hidden="true"><use href="SVG/symbol-defs.svg#icon-cloud"></use></svg><a href="#">Web Hosting</a></div>
                    </div>
                </div>
                <div class="nav-item nav-cyber">
                    <button id="nav-cyber"><svg aria-hidden="true" viewBox="0 0 32 32"><use href="SVG/symbol-defs.svg#icon-security"></use></svg><span class="top-words">CYBER</span><span class="bottom-words">SECURITY</span></button>
                    <div class="dropdown">
                        <h4 class="drop-header">Our Cyber Security Services</h4>
                        <div class="dropdown-item"><svg aria-hidden="true"><use href="SVG/symbol-defs.svg#icon-files-empty"></use></svg><a href="#">Cyber Security Assessment</a></div>
                        <div class="dropdown-item"><svg aria-hidden="true"><use href="SVG/symbol-defs.svg#icon-clock"></use></svg><a href="#">Cyber Security Management</a></div>
                        <div class="dropdown-item"><svg aria-hidden="true"><use href="SVG/symbol-defs.svg#icon-lab"></use></svg><a href="#">Cyber Penetration Testing</a></div>
                        <div class="dropdown-item"><svg aria-hidden="true"><use href="SVG/symbol-defs.svg#icon-school"></use></svg><a href="#">Cyber Essentials Certification</a></div>
                        <div class="dropdown-item"><svg aria-hidden="true"><use href="SVG/symbol-defs.svg#icon-security"></use></svg><a href="#">PCI Compliance</a></div>
                        <div class="dropdown-item"><svg aria-hidden="true"><use href="SVG/symbol-defs.svg#icon-lock"></use></svg><a href="#">Hacking Prevention</a></div>
                    </div>
                </div>
                <div class="nav-item nav-developer">
                    <button id="nav-developer"><svg aria-hidden="true" viewBox="0 0 36 32"><use href="SVG/symbol-defs.svg#icon-school"></use></svg><span class="top-words">DEVELOPER</span><span class="bottom-words">COURSE</span></button>
                    <div class="dropdown">
                        <h4 class="drop-header">Our Developer Course Services</h4>
                        <div class="dropdown-item"><svg aria-hidden="true"><use href="SVG/symbol-defs.svg#icon-laptop"></use></svg><a href="#">Train For A Career In Tech</a></div>
                        <div class="dropdown-item"><svg aria-hidden="true"><use href="SVG/symbol-defs.svg#icon-embed2"></use></svg><a href="#">Skills Bootcamp</a></div>
                        <div class="dropdown-item"><svg aria-hidden="true"><use href="SVG/symbol-defs.svg#icon-question"></use></svg><a href="#">Scion Scheme Frequently Asked Questions</a></div>
                        <div class="dropdown-item"><svg aria-hidden="true"><use href="SVG/symbol-defs.svg#icon-handshake-o"></use></svg><a href="#">Scion Collaborators</a></div>
                    </div>
                </div>
            </div>
        </div>
        <nav class="side-nav">
            <div class="side-nav-mobile-services">
                <a class="side-nav-contact" href="contact.html">CONTACT US</a>
                <div class="side-nav-services">
                    <section class="side-nav-card side-nav-consultancy">
                        <div class="side-nav-card-heading"><svg aria-hidden="true" viewBox="0 0 32 32"><use href="SVG/symbol-defs.svg#icon-laptop"></use></svg><h3><span class="side-nav-title-small">Consultancy</span><span class="side-nav-title-large">&amp; Development</span></h3></div>
                        <div class="side-nav-card-links">
                            <a href="#">Bespoke CRM</a><a href="#">Business Automation</a><a href="#">Software Integrations</a><a href="#">Mobile App Development</a><a href="#">Bespoke Databases</a><a href="#">Sharepoint Development</a><a href="#">Operational Systems</a><a href="#">Business Central Implementation</a><a href="#">Internet of Things (IoT) Software</a><a href="#">Intranet Development</a><a href="#">Customer Portal Development</a><a href="#">Reporting Hub</a><a href="#">SAP S/4HANA Management</a>
                        </div>
                    </section>
                    <section class="side-nav-card side-nav-it-support">
                        <div class="side-nav-card-heading"><svg aria-hidden="true" viewBox="0 0 32 32"><use href="SVG/symbol-defs.svg#icon-display"></use></svg><h3><span class="side-nav-title-small">IT</span><span class="side-nav-title-large">Support</span></h3></div>
                        <div class="side-nav-card-links">
                            <a href="#">Managed IT Support</a><a href="#">Business IT Support</a><a href="#">Office 365 for Business</a><a href="#">IT Consultancy</a><a href="#">Cloud Service Provider</a><a href="#">Data Backup &amp; Disaster Recovery</a>
                        </div>
                    </section>
                    <section class="side-nav-card side-nav-marketing">
                        <div class="side-nav-card-heading"><svg aria-hidden="true" viewBox="0 0 32 32"><use href="SVG/symbol-defs.svg#icon-stats-bars"></use></svg><h3><span class="side-nav-title-small">Digital</span><span class="side-nav-title-large">Marketing</span></h3></div>
                        <div class="side-nav-card-links">
                            <a href="#">Search Engine Optimisation (SEO)</a><a href="#">Pay Per Click Advertising (PPC)</a><a href="#">Conversion Rate Optimisation (CRO)</a><a href="#">Email Marketing</a><a href="#">Social Media Marketing</a><a href="#">Content Marketing</a>
                        </div>
                    </section>
                    <section class="side-nav-card side-nav-telecoms">
                        <div class="side-nav-card-heading"><svg aria-hidden="true" viewBox="0 0 32 32"><use href="SVG/symbol-defs.svg#icon-phone"></use></svg><h3><span class="side-nav-title-small">Telecoms</span><span class="side-nav-title-large">Services</span></h3></div>
                        <div class="side-nav-card-links">
                            <a href="#">Business Mobile</a><a href="#">Phone System Health Check</a><a href="#">Business Phone Systems</a><a href="#">Business Connectivity</a><a href="#">Telecoms Bill Review</a><a href="#">3CX Systems</a>
                        </div>
                    </section>
                    <section class="side-nav-card side-nav-web-design">
                        <div class="side-nav-card-heading"><svg aria-hidden="true" viewBox="0 0 40 32"><use href="SVG/symbol-defs.svg#icon-embed2"></use></svg><h3><span class="side-nav-title-small">Web</span><span class="side-nav-title-large">Design</span></h3></div>
                        <div class="side-nav-card-links">
                            <a href="#">Bespoke Website Design</a><a href="#">eCommerce Website Design</a><a href="#">Pay Monthly Websites</a><a href="#">Branding &amp; Design</a><a href="#">Mobile App Development</a><a href="#">Web Hosting</a>
                        </div>
                    </section>
                    <section class="side-nav-card side-nav-cyber">
                        <div class="side-nav-card-heading"><svg aria-hidden="true" viewBox="0 0 32 32"><use href="SVG/symbol-defs.svg#icon-shield"></use></svg><h3><span class="side-nav-title-small">Cyber</span><span class="side-nav-title-large">Security</span></h3></div>
                        <div class="side-nav-card-links">
                            <a href="#">Cyber Security Assessment</a><a href="#">Cyber Security Management</a><a href="#">Cyber Penetration Testing</a><a href="#">Cyber Essentials Certification</a><a href="#">PCI Compliance</a><a href="#">Hacking Prevention</a>
                        </div>
                    </section>
                    <section class="side-nav-card side-nav-developer">
                        <div class="side-nav-card-heading"><svg aria-hidden="true" viewBox="0 0 36 32"><use href="SVG/symbol-defs.svg#icon-books"></use></svg><h3><span class="side-nav-title-small">Developer</span><span class="side-nav-title-large">Course</span></h3></div>
                        <div class="side-nav-card-links">
                            <a href="#">Train For A Career In Tech</a><a href="#">Skills Bootcamp</a><a href="#">Scion Scheme Frequently Asked Questions</a><a href="#">Scion Collaborators</a>
                        </div>
                    </section>
                </div>
            </div>
            <section class="side-nav-group">
                <h3><a class="side-nav-heading-link" href="#">Services</a></h3>
                <a href="#">Bespoke Software</a>
                <a href="#">IT Support</a>
                <a href="#">Digital Marketing</a>
                <a href="#">Telecoms Services</a>
                <a href="#">Web Design</a>
                <a href="#">Cyber Security</a>
            </section>
            <section class="side-nav-group">
                <h3><a class="side-nav-heading-link" href="#">OUR WORK</a></h3>
                <a href="#">Case Studies</a>
                <a href="#">Our Digital Marketing Clients</a>
                <a href="#">Our Website Clients</a>
                <a href="#">Our IT Clients</a>
                <a href="#">Our Bespoke Software Clients</a>
                <a href="#">Our Telecoms Clients</a>
            </section>
            <section class="side-nav-group">
                <h3><a class="side-nav-heading-link" href="#">OUR KNOWLEDGE</a></h3>
                <a href="#">Technologies</a>
                <a href="#">Industries</a>
                <a href="#">News</a>
                <a href="#">Insights</a>
            </section>
            <section class="side-nav-group">
                <h3><a class="side-nav-heading-link" href="#">TRAINING</a></h3>
                <a href="#">Train for a Career in Tech</a>
                <a href="#">Skills Bootcamp</a>
                <a href="#">SCS Frequently Asked Questions</a>
                <a href="#">Scion Collaborators</a>
            </section>
            <section class="side-nav-group">
                <h3><a class="side-nav-heading-link" href="#">OUR COMPANY</a></h3>
                <a href="#">Why Choose Us?</a>
                <a href="#">Our Culture</a>
                <a href="#">Our Team</a>
                <a href="#">Our Careers</a>
                <a href="#">Our Benefits</a>
                <a href="#">Our Accreditations</a>
                <a href="#">Laptops 4 Learning</a>
            </section>
            <section class="side-nav-group">
                <h3><a class="side-nav-heading-link" href="contact.html">CONTACT US</a></h3>
                <a href="#">Cambridge Office</a>
                <a href="#">Wymondham Office</a>
                <a href="#">Great Yarmouth Office</a>
            </section>
        </nav>
        <main>
            <!-- banner slides ordered main, grey, blue, green, red, purple and pink -->
            <section id="hero" class="splide" aria-label="Featured banners">
                <div class="splide__track">
                    <ul class="splide__list">
                        <li class="banner banner--main splide__slide">
                            <div class="container">
                                <h1>The East Of England's Leading Technology Company</h1>
                                <p>Performance-driven digital and technology services with complete transparency.</p>
                                <a class="banner-cta" href="#">WHY CHOOSE US?<svg class="arrow" aria-hidden="true" viewBox="0 0 32 32"><use href="SVG/symbol-defs.svg#icon-arrow-right2"></use></svg></a>
                            </div>
                        </li>
                        <li class="banner banner--grey splide__slide">
                            <div class="container">
                                <h2>Bespoke Software</h2>
                                <p>Delivering expert bespoke software solutions across a range of industries.</p>
                                <a class="banner-cta" href="#">FIND OUT MORE<svg class="arrow" aria-hidden="true" viewBox="0 0 32 32"><use href="SVG/symbol-defs.svg#icon-arrow-right2"></use></svg></a>
                            </div>
                        </li>
                        <li class="banner banner--blue splide__slide">
                            <div class="container">
                                <h2>IT Support</h2>
                                <p>Fast and cost-effective IT support services for your business.</p>
                                <a class="banner-cta" href="#">FIND OUT MORE<svg class="arrow" aria-hidden="true" viewBox="0 0 32 32"><use href="SVG/symbol-defs.svg#icon-arrow-right2"></use></svg></a>
                            </div>
                        </li>
                        <li class="banner banner--green splide__slide">
                            <div class="container">
                                <h2>Digital Marketing</h2>
                                <p>Generating your new business through results-driven marketing activities.</p>
                                <a class="banner-cta" href="#">WHY CHOOSE US?<svg class="arrow" aria-hidden="true" viewBox="0 0 32 32"><use href="SVG/symbol-defs.svg#icon-arrow-right2"></use></svg></a>
                            </div>
                        </li>
                        <li class="banner banner--red splide__slide">
                            <div class="container">
                                <h2>Telecoms Services</h2>
                                <p>A new approach to connectivity, see how we can help your business.</p>
                                <a class="banner-cta" href="#">WHY CHOOSE US?<svg class="arrow" aria-hidden="true" viewBox="0 0 32 32"><use href="SVG/symbol-defs.svg#icon-arrow-right2"></use></svg></a>
                            </div>
                        </li>
                        <li class="banner banner--purple splide__slide">
                            <div class="container">
                                <h2>Web Design</h2>
                                <p>For businesses to make a strong and effective first impression</p>
                                <a class="banner-cta" href="#">WHY CHOOSE US?<svg class="arrow" aria-hidden="true" viewBox="0 0 32 32"><use href="SVG/symbol-defs.svg#icon-arrow-right2"></use></svg></a>
                            </div>
                        </li>
                        <li class="banner banner--pink splide__slide">
                            <div class="container">
                                <h2>Cyber Security</h2>
                                <p>keeping businesses and their customers sensitive information protected.</p>
                                <a class="banner-cta" href="#">WHY CHOOSE US?<svg class="arrow" aria-hidden="true" viewBox="0 0 32 32"><use href="SVG/symbol-defs.svg#icon-arrow-right2"></use></svg></a>
                            </div>
                        </li>
                    </ul>
                </div>
            </section>

            <section class="services">
                <h2>Our Services</h2>
                <a href="#">
                <div id="con-dev">
                    <div class="image-circle image-circle--consult">
                        <svg aria-hidden="true" viewBox="0 0 32 32"><use href="SVG/symbol-defs.svg#icon-laptop"></use></svg>
                    </div>
                    <h3>Consultancy & Development</h3>
                    <p>Bespoke software solutions & consultancy for all your business needs including integrations and reporting.</p>
                    <span class="read-more">READ MORE</span>
                </div>
                </a>
                <a href="#">
                <div id="it-support">
                    <div class="image-circle image-circle--support">
                        <svg aria-hidden="true" viewBox="0 0 32 32"><use href="SVG/symbol-defs.svg#icon-display"></use></svg>
                    </div>
                    <h3>IT Support</h3>
                    <p>Fully managed IT support and consultancy packages tailored to meet your exact business needs.</p>
                    <span class="read-more">READ MORE</span>
                </div>
                </a>
                <a href="#">
                <div id="marketing">
                    <div class="image-circle image-circle--marketing">
                        <svg aria-hidden="true" viewBox="0 0 32 32"><use href="SVG/symbol-defs.svg#icon-stats-bars"></use></svg>
                    </div>
                    <h3>Digital Marketing</h3>
                    <p>Driven brand awareness & ROI through creative digital marketing campaigns.</p>
                    <span class="read-more">READ MORE</span>
                </div>
                </a>
                <a href="#">
                <div id="telecoms">
                    <div class="image-circle image-circle--telecom">
                        <svg aria-hidden="true" viewBox="0 0 32 32"><use href="SVG/symbol-defs.svg#icon-phone"></use></svg>
                    </div>
                    <h3>Telecoms Services</h3>
                    <p>Business telephony solutions including mobile & connectivity solutions.</p>
                    <span class="read-more">READ MORE</span>
                </div>
                </a>
                <a href="#">
                <div id="design">
                    <div class="image-circle image-circle--design">
                        <svg aria-hidden="true" viewBox="0 0 40 32"><use href="SVG/symbol-defs.svg#icon-embed2"></use></svg>
                    </div>
                    <h3>Web Design</h3>
                    <p>User-centric design for businesses looking to make a lasting impression.</p>
                    <span class="read-more">READ MORE</span>
                </div>
                </a>
                <a href="#">
                <div id="cyber">
                    <div class="image-circle image-circle--cyber">
                        <svg aria-hidden="true" viewBox="0 0 32 32"><use href="SVG/symbol-defs.svg#icon-shield"></use></svg>
                    </div>
                    <h3>Cyber Security</h3>
                    <p>Prevention, testing, consultancy & breach management services.</p>
                    <span class="read-more">READ MORE</span>
                </div>
                </a>
                <a href="#">
                <div id="developer">
                    <div class="image-circle image-circle--dev">
                        <svg aria-hidden="true" viewBox="0 0 36 32"><use href="SVG/symbol-defs.svg#icon-books"></use></svg>
                    </div>
                    <h3>Developer Training</h3>
                    <p>Web design & software training courses designed to secure a job in tech.</p>
                    <span class="read-more">READ MORE</span>
                </div>
                </a>
                <a id="view-work" href="#">View Our Work<svg class="arrow" aria-hidden="true" viewBox="0 0 32 32"><use href="SVG/symbol-defs.svg#icon-arrow-right2"></use></svg></a>
            </section>

            <div id="awards">
                    <section class="clients splide" aria-label="Awards and certifications">
                        <div class="splide__track">
                            <ul class="splide__list">
                                <li class="splide__slide"><img src="P&C/google-partner.jpg" alt="Google Partner logo"></li>
                                <li class="splide__slide"><img src="P&C/princess-training.png" alt="Princess Royal Training Award logo"></li>
                                <li class="splide__slide"><img src="P&C/sot.jpg" alt="Skills of Tomorrow logo"></li>
                                <li class="splide__slide"><img src="P&C/cyber-essentials.jpg" alt="Cyber Essentials logo"></li>
                                <li class="splide__slide"><img src="P&C/prohelp.png" alt="ProHelp logo"></li>
                                <li class="splide__slide"><img src="P&C/carbon-charter.jpg" alt="Carbon Charter logo"></li>
                                <li class="splide__slide"><img src="P&C/PPC.jpg" alt="Prompt Payment Code logo"></li>
                                <li class="splide__slide"><img src="P&C/future-50.jpg" alt="Future 50 logo"></li>
                                <li class="splide__slide"><img src="P&C/iso-27001.png" alt="ISO 27001 certification logo"></li>
                                <li class="splide__slide"><img src="P&C/qms.png" alt="Quality management certification logo"></li>
                                <li class="splide__slide"><img src="P&C/GBC.png" alt="GBC logo"></li>
                            </ul>
                        </div>
                    </section>
            </div>

            <section id="info">
                <!--welcome info and review-->
                <div class="about">
                    <div class="container">
                        <h2>Welcome To Netmatters</h2>
                        <p>Netmatters is a leading Bespoke Software, IT Support, and Digital Marketing company based in the East of England with offices in Cambridge, Wymondham, and Great Yarmouth.</p><!-- welcome section -->
                        <p>We aren't tied into contracts with third-party providers, so you know that our recommendations for your business are based purely with one benefit in mind: to help improve your business with the most appropriate solutions.</p>
                        <p>We pride ourselves on being an ethical business and have a unique business offering and cost model that ensures you get the most from our relationship in an upfront manner.</p>
                    <div class="welcome-btn">
                        <a href="#" id="why-btn">WHY CHOOSE US?<svg class="arrow" aria-hidden="true" viewBox="0 0 32 32"><use href="SVG/symbol-defs.svg#icon-arrow-right2"></use></svg></a>
                        <a href="#" id="culture-btn">OUR CULTURE<svg class="arrow" aria-hidden="true" viewBox="0 0 32 32"><use href="SVG/symbol-defs.svg#icon-arrow-right2"></use></svg></a>
                    </div>
                    </div>
                    <div class="what-clients-think">
                        <h2>What Our Clients Think</h2>
                        <div class="stars">
                            <svg aria-hidden="true" viewBox="0 0 32 32"><use href="SVG/symbol-defs.svg#icon-star-full"></use></svg>
                            <svg aria-hidden="true" viewBox="0 0 32 32"><use href="SVG/symbol-defs.svg#icon-star-full"></use></svg>
                            <svg aria-hidden="true" viewBox="0 0 32 32"><use href="SVG/symbol-defs.svg#icon-star-full"></use></svg>
                            <svg aria-hidden="true" viewBox="0 0 32 32"><use href="SVG/symbol-defs.svg#icon-star-full"></use></svg>
                            <svg aria-hidden="true" viewBox="0 0 32 32"><use href="SVG/symbol-defs.svg#icon-star-full"></use></svg>
                        </div>
                        <blockquote>Netmatters stood out from the start. Great guys and very easy to work with. Both the build and digital marketing teams are clearly skilled -they know their stuff! They delivered a website to our (high!) expectations and went over and above to ensure we were satisfied clients - and we are!</blockquote> <!-- Quote -->
                        <cite><span id="quote-name">Eleanor Bishop, Head of Marketing -</span><a href="#" id="quote-comp"> Ashcroft Partnership LLP</a></cite> <!-- Who quoted it -->
                    <div class="buttons">
                        <a href="#" id="google-rev">GOOGLE REVIEWS<svg class="arrow" aria-hidden="true" viewBox="0 0 32 32"><use href="SVG/symbol-defs.svg#icon-arrow-right2"></use></svg></a>
                        <a href="#" id="trust-rev">TRUSTPILOT REVIEWS<svg class="arrow" aria-hidden="true" viewBox="0 0 32 32"><use href="SVG/symbol-defs.svg#icon-arrow-right2"></use></svg></a>
                    </div>
                    </div>
                </div>
            </section>

            <section class="latest-news"><!--2 latest news articles-->
                <h2>Latest News</h2>
                <div class="news-card">
                    <a class="category" href="#">INSIGHTS</a>
                    <a href="#">
                        <div class="news">
                            <img src="img/bespoke-software.jpeg" alt="talking about software">
                            <h3>How Much Could Bespoke Software Add to Your E...</h3>
                            <p>If you’re a Managing Director or Senior Manager preparing your business for exit, you know that incr...</p>
                            <span class="read-more">READ MORE</span>
                            <div class="posts">
                                <img class="avatar" src="img/netmatters-avatar.png" alt="avatar of netmatters">
                                <p class="posted">Posted by Netmatters</p>
                                <p class="date">27th June 2025</p>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="news-card">
                    <a class="category" href="#">INSIGHTS</a>
                    <a href="#">
                        <div class="news">
                            <img src="img/ai-intergration.jpeg" alt="ai ai-integration">
                            <h3>How Can AI Benefit My Business?</h3>
                            <p>The idea of integrating AI into your business operations may seem daunting, but there are undeniable...</p>
                            <span class="read-more">READ MORE</span>
                            <div class="posts">
                                <img class="avatar" src="img/netmatters-avatar.png" alt="avatar of netmatters">
                                <p class="posted">Posted by Netmatters</p>
                                <p class="date">26th June 2025</p>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="news-card">
                    <a class="category category-careers" href="#">CAREERS</a>
                    <a href="#">
                        <div class="career">
                            <img src="img/1stline.png" alt="job offer">
                            <h3>1st Line Technician</h3>
                            <p>Salary Range £25,000 -£29,000 + Pension Hours 40 hours per week, Monday - Friday Location Wymondham,...</p>
                            <span class="read-more">READ MORE</span>
                            <div class="posts">
                                <img class="avatar" src="img/netmatters-avatar.png" alt="avatar of netmatters">
                                <p class="posted">Posted by Bethany Shakespeare</p>
                                <p class="date">20th June 2025</p>
                            </div>
                        </div>
                    </a>
                </div>
                <a id="view-all" href="#">View All<svg class="arrow" aria-hidden="true" viewBox="0 0 32 32"><use href="SVG/symbol-defs.svg#icon-arrow-right2"></use></svg></a>
            </section>

        </main>
        <section id="client-carousel" class="clients splide" aria-label="Client logos">
            <div class="splide__track">
                <ul class="splide__list">
                    <li class="splide__slide"><a class="client" href="#">
                        <img src="P&C/beat.png" alt="Beat logo">
                        <div class="client-info"><h3>Beat</h3><p>The UK's eating disorder charity founded in 1989.</p></div>
                    </a></li>
                    <li class="splide__slide"><a class="client" href="#">
                        <img src="P&C/survey_solutions.png" alt="Survey Solutions logo">
                        <div class="client-info"><h3>Survey Solutions</h3></div>
                    </a></li>
                    <li class="splide__slide"><a class="client" href="#">
                        <img src="P&C/girl_guides.png" alt="Girlguiding logo">
                        <div class="client-info"><h3>Girl Guiding Anglia</h3><p>Girl Guiding Anglia is part of Girlguiding, the UK's leading charity for girls and young women in the UK.</p><span class="case-study case-study--blue">VIEW OUR CASE STUDY <span class="case-study-arrow">➜</span></span></div>
                    </a></li>
                    <li class="splide__slide"><a class="client" href="#">
                        <img src="P&C/sweetzy.png" alt="Sweetzy logo">
                        <div class="client-info"><h3>Sweetzy</h3><p>Sweetzy are an online sweets retailer, based in Wymondham.</p><span class="case-study case-study--green">VIEW OUR CASE STUDY <span class="case-study-arrow">➜</span></span></div>
                    </a></li>
                    <li class="splide__slide"><a class="client" href="#">
                        <img src="P&C/howespercival.png" alt="Howes Percival logo">
                        <div class="client-info"><h3>Howes Percival</h3></div>
                    </a></li>
                    <li class="splide__slide"><a class="client" href="#">
                        <img src="P&C/girls_day.png" alt="GDST logo">
                        <div class="client-info"><h3>GDST</h3><p>The Girls' Day School Trust (GDST) is the UK's leading family of 25 independent girls' schools.</p><span class="case-study case-study--green">VIEW OUR CASE STUDY <span class="case-study-arrow">➜</span></span></div>
                    </a></li>
                    <li class="splide__slide"><a class="client" href="#">
                        <img src="P&C/ashcroft.png" alt="Ashcroft Partnership LLP logo">
                        <div class="client-info"><h3>Ashcroft Partnership LLP</h3><p>Originally founded in 2006 as Ashcroft Anthony, they became Ashcroft Partnership LLP in 2020 and are one of the top chartered accountancy firms in Cambridge, advising entrepreneurs and families.</p><span class="case-study case-study--purple">VIEW OUR CASE STUDY <span class="case-study-arrow">➜</span></span></div>
                    </a></li>
                    <li class="splide__slide"><a class="client" href="#">
                        <img src="P&C/onetraveller.png" alt="One Traveller logo">
                        <div class="client-info"><h3>One Traveller</h3><p>One Traveller, founded in 2007, is a leading provider of solo holidays for over 50s.</p><span class="case-study case-study--purple">VIEW OUR CASE STUDY <span class="case-study-arrow">➜</span></span></div>
                    </a></li>
                    <li class="splide__slide"><a class="client" href="#">
                        <img src="P&C/searles.jpg" alt="Searles Leisure Resort logo">
                        <div class="client-info"><h3>Searles Leisure Resort</h3><p>Searles Leisure Resort, on the beautiful North Norfolk coast, is an award-winning UK holiday resort for families.</p><span class="case-study case-study--green">VIEW OUR CASE STUDY <span class="case-study-arrow">➜</span></span></div>
                    </a></li>
                    <li class="splide__slide"><a class="client" href="#">
                        <img src="P&C/busseys.png" alt="Busseys logo">
                        <div class="client-info"><h3>Busseys</h3><p>One of the UK's leading Ford dealerships.</p></div>
                    </a></li>
                    <li class="splide__slide"><a class="client" href="#">
                        <img src="P&C/crane.png" alt="Crane Garden Buildings logo">
                        <div class="client-info"><h3>Crane Garden Buildings</h3><p>Leading manufacturer and supplier of high-end garden rooms, summerhouses, workshops and sheds in the UK.</p></div>
                    </a></li>
                    <li class="splide__slide"><a class="client" href="#">
                        <img src="P&C/black_swan.png" alt="Black Swan Care Group logo">
                        <div class="client-info"><h3>Black Swan Care Group</h3><p>Black Swan Care Group own and manage 21 high-quality care and residential homes with a focus on putting the needs of their residents first.</p><span class="case-study case-study--orange">VIEW OUR CASE STUDY <span class="case-study-arrow">➜</span></span></div>
                    </a></li>
                    <li class="splide__slide"><a class="client" href="#">
                        <img src="P&C/xupes.png" alt="Xupes logo">
                        <div class="client-info"><h3>Xupes</h3></div>
                    </a></li>
                </ul>
            </div>
        </section>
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

        <script src="js/splide.min.js"></script>
        <script src="js/bannerSlider.js"></script>
        <script src="js/side-nav.js"></script>
        <script src="js/header.js"></script>
        <script src="js/clientCards.js"></script>
        <script src="js/cookie.js"></script>
    </body>
</html>
