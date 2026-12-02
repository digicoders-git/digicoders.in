<!--====================  Page Transition Preloader & Progress Bar ====================-->
<div id="dg-page-preloader" class="dg-preloader" aria-hidden="true">
    <div class="dg-preloader-spinner-wrap">
        <div class="dg-preloader-logo">
            <img src="<?= base_url('public/assets/images/favicon-icon.png') ?>" alt="Loading..." width="42" height="42">
        </div>
        <div class="dg-preloader-spinner"></div>
    </div>
    <div class="dg-preloader-bar"></div>
</div>
<style>
/* Modern Page Transition Preloader */
.dg-preloader {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(255, 255, 255, 0.96);
    backdrop-filter: blur(4px);
    -webkit-backdrop-filter: blur(4px);
    z-index: 9999999;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    opacity: 0;
    visibility: hidden;
    pointer-events: none;
    transition: opacity 0.25s ease, visibility 0.25s ease;
}
.dg-preloader.active {
    opacity: 1;
    visibility: visible;
    pointer-events: all;
}
.dg-preloader-spinner-wrap {
    position: relative;
    width: 76px;
    height: 76px;
    display: flex;
    align-items: center;
    justify-content: center;
}
.dg-preloader-logo {
    position: absolute;
    width: 44px;
    height: 44px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #ffffff;
    box-shadow: 0 4px 12px rgba(0, 108, 216, 0.18);
}
.dg-preloader-logo img {
    border-radius: 50%;
}
.dg-preloader-spinner {
    width: 72px;
    height: 72px;
    border: 3.5px solid #e2e8f0;
    border-top-color: #006cd8;
    border-radius: 50%;
    animation: dgSpin 0.75s linear infinite;
}
.dg-preloader-bar {
    position: fixed;
    top: 0;
    left: 0;
    height: 3.5px;
    width: 0%;
    background: linear-gradient(90deg, #006cd8, #00d2ff);
    z-index: 10000000;
}
.dg-preloader.active .dg-preloader-bar {
    animation: dgBar 1.5s ease-in-out infinite;
}
@keyframes dgSpin {
    to { transform: rotate(360deg); }
}
@keyframes dgBar {
    0% { width: 0%; left: 0; }
    50% { width: 65%; left: 25%; }
    100% { width: 100%; left: 100%; }
}
/* Smooth Lazy Image Fade on Scroll */
img.lazy, img[loading="lazy"] {
    transition: opacity 0.35s ease-in;
}
</style>
<script>
(function() {
    var preloader = document.getElementById("dg-page-preloader");
    function hidePreloader() {
        if (preloader) {
            preloader.classList.remove("active");
        }
    }
    if (document.readyState === "complete") {
        hidePreloader();
    } else {
        window.addEventListener("load", hidePreloader);
        setTimeout(hidePreloader, 2500);
    }
    window.addEventListener("pageshow", function(event) {
        if (event.persisted) hidePreloader();
    });
    document.addEventListener("click", function(e) {
        var a = e.target.closest("a");
        if (!a || !a.href) return;
        var href = a.getAttribute("href");
        var target = a.getAttribute("target");
        if (!href || href.startsWith("#") || href.startsWith("javascript:") || href.startsWith("tel:") || href.startsWith("mailto:")) return;
        if (target === "_blank") return;
        if (a.hasAttribute("download")) return;
        try {
            var url = new URL(a.href, window.location.origin);
            if (url.origin === window.location.origin && (url.pathname !== window.location.pathname || url.search !== window.location.search)) {
                if (preloader) {
                    preloader.classList.add("active");
                    setTimeout(hidePreloader, 4000);
                }
            }
        } catch (err) {}
    });
})();
</script>
<!---floating button  -->
<a class="whats-app"
    href="https://api.whatsapp.com/send?phone=91<?= $this->data['mobile_no'] ?>&text=Hello DigiCoders Technologies, I want to discuss about my project"
    target="_blank" rel="noopener" aria-label="Chat with DigiCoders on WhatsApp">
    <i class="fab fa-whatsapp my-float"></i>
</a>
<a class="mobile" href="tel:<?= $this->data['mobile_no'] ?>" aria-label="Call DigiCoders Technologies" rel="noopener">
    <i class="fa fa-phone my-float1"></i>
</a>
<script src="https://www.google.com/recaptcha/api.js" async defer></script>

<!--====================  Top Announcement Bar (Fixed Banner) ====================-->
<?php $hiring_status = get_hiring_status(); ?>
<div class="hiring-ticker-wrapper">
    <div class="hiring-ticker-container">
        <span class="hiring-ticker-text">
            <?php if ($hiring_status == 'open'): ?>
                <i class="fas fa-briefcase hiring-icon" style="color: #00ff88;"></i>
                <strong class="hiring-title" style="color: #00ff88;">We Are Hiring!</strong> Join our innovative team! Check
                available job positions on our Career Page:
                <a href="<?= base_url('Home/career') ?>" class="hiring-linkedin-btn"
                    style="background: #ffffff !important; color: #01964A !important; font-weight: 800 !important;">
                    <i class="fas fa-user-plus"></i> View Openings <i class="fas fa-arrow-right"
                        style="font-size: 11px;"></i>
                </a>
            <?php else: ?>
                <i class="fas fa-bullhorn hiring-icon"></i>
                <strong class="hiring-title">Currently we are not hiring!</strong> For future job updates & opportunities,
                follow us on our LinkedIn page:
                <a href="https://www.linkedin.com/company/digicoders/" target="_blank" rel="noopener noreferrer"
                    class="hiring-linkedin-btn">
                    <i class="fab fa-linkedin"></i> Follow on LinkedIn <i class="fas fa-arrow-right"
                        style="font-size: 11px;"></i>
                </a>
            <?php endif; ?>
        </span>
    </div>
</div>

<!--====================  Top Bar Area ====================-->
<div class="topbar-wrapper">
    <div class="topbar-container">
        <!-- Left Item: Training Segment Link Button -->
        <div class="topbar-left-item">
            <i class="fas fa-graduation-cap text-primary"></i>
            <span class="d-none d-xl-inline" style="font-size: 12.5px;">Our Official Training Site | </span>
            <a href="https://thedigicoders.com/" target="_blank" class="topbar-training-btn"
                style="color: #086AD8 !important; font-size: 12.5px; font-weight: 800; text-decoration: none !important; display: inline-flex; align-items: center; gap: 4px;">
                Visit Now <i class="fas fa-arrow-right" style="font-size: 10px;"></i>
            </a>
        </div>

        <!-- Center Group: Contact & Locations (Swiper Continuous Auto-Slider) -->
        <div class="topbar-center-group">
            <div class="swiper-container topbar-swiper">
                <div class="swiper-wrapper">
                    <!-- Slide 1: Primary Call Us -->
                    <div class="swiper-slide">
                        <div class="topbar-info-box">
                            <div class="info-icon-wrap call">
                                <i class="fas fa-phone-alt"></i>
                            </div>
                            <div class="info-text-wrap">
                                <span class="info-label">Call Us</span>
                                <a href="tel:+919198483820" class="info-val">
                                    +91 9198483820
                                </a>
                            </div>
                        </div>
                        <div class="topbar-divider"></div>
                    </div>

                    <!-- Slide 2: Aliganj Location Box -->
                    <div class="swiper-slide">
                        <div class="topbar-info-box">
                            <div class="info-icon-wrap loc-green">
                                <i class="fas fa-map-marker-alt"></i>
                            </div>
                            <div class="info-text-wrap">
                                <span class="info-label dark">Lucknow</span>
                                <span class="info-val sub">Aliganj, UP, India</span>
                            </div>
                        </div>
                        <div class="topbar-divider"></div>
                    </div>

                    <!-- Slide 3: Yashoda Nagar Location Box -->
                    <div class="swiper-slide">
                        <div class="topbar-info-box">
                            <div class="info-icon-wrap loc-blue">
                                <i class="fas fa-map-marker-alt"></i>
                            </div>
                            <div class="info-text-wrap">
                                <span class="info-label dark">Kanpur</span>
                                <span class="info-val sub">Yashoda Nagar, UP, India</span>
                            </div>
                        </div>
                        <div class="topbar-divider"></div>
                    </div>
                    <!-- Slide 3: Gorakhpur Location Box -->
                    <div class="swiper-slide">
                        <div class="topbar-info-box">
                            <div class="info-icon-wrap loc-blue">
                                <i class="fas fa-map-marker-alt"></i>
                            </div>
                            <div class="info-text-wrap">
                                <span class="info-label dark">Gorakhpur</span>
                                <span class="info-val sub">Gida, UP, India</span>
                            </div>
                        </div>
                        <div class="topbar-divider"></div>
                    </div>

                    <!-- Slide: Qatar Branch Location Box -->
                    <div class="swiper-slide">
                        <a href="<?= base_url() ?>Home/QatarBranch" class="topbar-info-box" style="text-decoration: none;">
                            <div class="info-icon-wrap loc-green">
                                <i class="fas fa-globe"></i>
                            </div>
                            <div class="info-text-wrap">
                                <span class="info-label dark">Qatar</span>
                                <span class="info-val sub">International Branch</span>
                            </div>
                        </a>
                        <div class="topbar-divider"></div>
                    </div>

                    <!-- Slide 4: Secondary Call Us -->
                    <div class="swiper-slide">
                        <div class="topbar-info-box">
                            <div class="info-icon-wrap call">
                                <i class="fas fa-phone-alt"></i>
                            </div>
                            <div class="info-text-wrap">
                                <span class="info-label">Call Us</span>
                                <a href="tel:+916394296293" class="info-val">
                                    +91 6394296293
                                </a>
                            </div>
                        </div>
                        <div class="topbar-divider"></div>
                    </div>

                    <!-- Slide 5: Third Call Us -->
                    <div class="swiper-slide">
                        <div class="topbar-info-box">
                            <div class="info-icon-wrap call">
                                <i class="fas fa-phone-alt"></i>
                            </div>
                            <div class="info-text-wrap">
                                <span class="info-label">Call Us</span>
                                <a href="tel:+919140967607" class="info-val">
                                    +91 9140967607
                                </a>
                            </div>
                        </div>
                        <div class="topbar-divider"></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Group: Social Media Circles -->
        <div class="topbar-social-group">
            <a href="https://www.whatsapp.com/channel/0029VaDTIxW5EjxzOyubYT3l" target="_blank" class="social-circle wa"
                title="WhatsApp Channel">
                <i class="fab fa-whatsapp"></i>
            </a>
            <a href="https://www.facebook.com/DigiCodersTech/" target="_blank" class="social-circle fb"
                title="Facebook">
                <i class="fab fa-facebook-f"></i>
            </a>
            <a href="https://www.instagram.com/digicoderstech" target="_blank" class="social-circle insta"
                title="Instagram">
                <i class="fab fa-instagram"></i>
            </a>
            <a href="https://www.linkedin.com/company/digicoders/" target="_blank" class="social-circle in"
                title="LinkedIn">
                <i class="fab fa-linkedin-in"></i>
            </a>
            <a href="https://www.youtube.com/@digicoders" target="_blank" class="social-circle yt" title="YouTube">
                <i class="fab fa-youtube"></i>
            </a>
        </div>
    </div>
</div>

<!--====================  Main Modern Sticky Header Card ====================-->
<header class="modern-header-area header-sticky">
    <div class="modern-header-card-container">
        <div class="modern-header-card">
            <!-- Brand Logo -->
            <div class="modern-logo-wrap">
                <a href="<?= base_url() ?>">
                    <img src="<?= base_url('public/assets/images/DigiCoders Technologies Logo.jpg') ?>"
                        class="img-fluid header-logo-img" width="200" height="67" title="Digicoders Technologies"
                        alt="Digicoders Technologies" />
                </a>
            </div>

            <!-- Navigation Menu (Desktop) -->
            <nav class="navigation-menu d-none d-lg-block">
                <ul>
                    <li class="active">
                        <a href="<?= base_url() ?>">
                            <span>Home</span>
                        </a>
                    </li>

                    <li class="has-children">
                        <a href="<?= base_url() ?>Home/AboutDigiCoders">
                            <span>About Company</span>
                        </a>
                        <ul class="submenu">
                            <li class="has-children">
                                <a href="<?= base_url() ?>Home/AboutDigiCoders"><span>About Us</span></a>
                                <ul class="submenu">
                                    <li><a href="<?= base_url() ?>Home/AboutDigiCoders"><span>About
                                                DigiCoders</span></a></li>
                                    <li><a href="<?= base_url() ?>Home/AboutTheDigiCoders"><span>About The
                                                DigiCoders</span></a></li>
                                    <li><a href="<?= base_url() ?>Home/AboutDigiCodersTechnologies"><span>About
                                                DigiCoders Technologies</span></a></li>
                                    <li><a href="<?= base_url() ?>Home/AboutCodersAdda"><span>About
                                                CodersAdda</span></a></li>
                                    <li><a href="<?= base_url() ?>Home/AboutDigitalCoders"><span>About
                                                DigitalCoders</span></a></li>
                                </ul>
                            </li>
                            <li><a href="<?= base_url() ?>Home/Leadership"><span>Leadership</span></a></li>
                            <li><a href="<?= base_url() ?>Home/OurExperts"><span>Our Experts</span></a></li>
                            <li><a href="<?= base_url() ?>Home/WhyChooseUs"><span>Why Choose Us</span></a></li>
                            <li><a href="<?= base_url() ?>Home/OurHistory"><span>Our History</span></a></li>
                            <li><a href="<?= base_url() ?>Home/FAQs"><span>FAQs</span></a></li>
                            <li><a href="<?= base_url() ?>Home/career"><span>Career</span></a></li>
                            <li><a href="<?= base_url() ?>Home/DigiCodersInNews"><span>Media &amp; News</span></a></li>
                        </ul>
                    </li>

                    <li class="has-children">
                        <a href="<?= base_url() ?>Home/ITServices">
                            <span>Our Services</span>
                        </a>
                        <ul class="submenu">
                            <li><a href="<?= base_url() ?>Home/ITServices"><span>All Services</span></a></li>
                            <li><a href="<?= base_url() ?>Home/SoftwareDevelopment"><span>Software
                                        Development</span></a></li>
                            <li class="has-children">
                                <a href="<?= base_url() ?>Home/Our_Products"><span>Our Products</span></a>
                                <ul class="submenu">
                                    <li><a
                                            href="<?= base_url() ?>Home/School_management_system_in_digicoder_in_lucknow"><span>School
                                                Management Software</span></a></li>
                                    <li><a href="<?= base_url() ?>Home/HRMS_in_digicoder_in_lucknow"><span>HRMS
                                                Software</span></a></li>
                                    <li><a href="<?= base_url() ?>Home/CRM_in_digicoder_in_lucknow"><span>CRM
                                                Software</span></a></li>
                                    <li><a href="<?= base_url() ?>Home/ERP_in_digicoder_in_lucknow"><span>ERP
                                                Software</span></a></li>
                                    <li><a href="<?= base_url() ?>Home/lead_management_digicoder_in_lucknow"><span>Lead
                                                Management Software</span></a></li>
                                    <li><a href="<?= base_url() ?>Home/fee_management_digicoder_in_lucknow"><span>Fee
                                                Management Software</span></a></li>
                                    <li><a href="<?= base_url() ?>Home/Food_delivery_App_in_digicoder_in_lucknow"><span>Food
                                                Delivery Apps</span></a></li>
                                    <li><a href="<?= base_url() ?>Home/Taxi_booking_app_in_digicoder_in_lucknow"><span>Taxi
                                                - Cab Booking App</span></a></li>
                                    <li><a href="<?= base_url() ?>Home/Grocery_delivery_app_in_digicoder_in_lucknow"><span>Grocery
                                                Delivery App</span></a></li>
                                    <li><a href="<?= base_url() ?>Home/Ecommerce_website_in_digicoder_in_lucknow"><span>Ecommerce
                                                Website</span></a></li>
                                    <li><a href="<?= base_url() ?>Home/Online_courses_app_in_digicoder_in_lucknow"><span>Online
                                                Courses & Tests App</span></a></li>
                                </ul>
                            </li>
                            <li><a href="<?= base_url() ?>Home/WebsiteDevelopment"><span>Website Development</span></a>
                            </li>
                            <li><a href="<?= base_url('pharmacy-website-development-uttar-pradesh') ?>"><span>Pharmacy &amp; Medical Store Website</span></a>
                            </li>
                            <li><a href="<?= base_url() ?>Home/MobileApplicationDevelopment"><span>Mobile App
                                        Development</span></a></li>
                            <li><a href="<?= base_url() ?>Home/DigitalMarketing"><span>Digital Marketing</span></a></li>
                            <li><a href="<?= base_url() ?>Home/GraphicsDesigning"><span>Graphics Designing</span></a>
                            </li>
                            <li><a href="<?= base_url() ?>Home/DomainAndHosting"><span>Domain &amp; Hosting</span></a>
                            </li>
                            <li><a href="<?= base_url() ?>Home/ERPandCRMDevelopment"><span>ERP &amp; CRM
                                        Development</span></a></li>
                            <li><a href="<?= base_url() ?>Home/MaintenanceServices"><span>Maintenance
                                        Services</span></a></li>
                            <li><a href="<?= base_url() ?>Home/ITServices"><span>Other IT Services</span></a></li>
                        </ul>
                    </li>

                    <li class="has-children">
                        <a href="<?= base_url() ?>Home/OurProjects">
                            <span>Our Portfolio</span>
                        </a>
                        <ul class="submenu">
                            <li><a href="<?= base_url() ?>Home/OurProjects"><span>Our Projects</span></a></li>
                            <li><a href="<?= base_url() ?>Home/OurClient"><span>Our Clients</span></a></li>
                        </ul>
                    </li>

                    <li class="has-children">
                        <a href="<?= base_url() ?>Home/LucknowBranch">
                            <span>Branches</span>
                        </a>
                        <ul class="submenu">
                            <li><a href="<?= base_url() ?>Home/LucknowBranch"><span>Lucknow (Head Office)</span></a>
                            </li>
                            <li><a href="<?= base_url() ?>Home/KanpurBranch"><span>Kanpur Office</span></a></li>
                            <li><a href="<?= base_url() ?>Home/GorakhpurBranch"><span>Gorakhpur Office</span></a></li>
                            <li><a href="<?= base_url() ?>Home/QatarBranch"><span>Qatar Branch</span></a></li>
                        </ul>
                    </li>
                    <li><a href="<?= base_url() ?>Home/Products"><span>Products</span></a></li>
                    <li><a href="<?= base_url() ?>Home/Packages"><span>Packages</span></a></li>
                    <li><a href="<?= base_url('blogs') ?>"><span>Blogs</span></a></li>
                    <li><a href="<?= base_url() ?>Home/ContactUs"><span>Contact us</span></a></li>
                </ul>
            </nav>

            <!-- Right Side Header Action (CTA Button & Mobile Trigger) -->
            <div class="header-right-action">
                <button data-toggle="modal" data-target="#exampleModal" class="header-cta-btn">
                    <span class="btn-full-text d-none d-sm-inline">Request Call back</span>
                    <span class="btn-short-text d-inline d-sm-none">Call Back</span>
                    <i class="fas fa-arrow-right"></i>
                </button>

                <!-- Mobile Menu Trigger Icon -->
                <div class="mobile-menu-trigger-btn d-block d-lg-none" id="mobile-menu-trigger"
                    title="Toggle Navigation">
                    <i class="fas fa-bars"></i>
                </div>
            </div>
        </div>
    </div>
</header>