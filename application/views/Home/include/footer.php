<!-- Site Page Continer End -->
<!--====================  footer area ====================-->
<!-- FontAwesome loaded in header -->

<div class="footer-area-wrapper bg-gray ftbg" style="overflow-x: hidden;">

    <div class="servic-section">
        <h5 class="city-title">OUR SERVICES</h5>
        <div class="state-row">


            <?php
            $total_services = count($allservice);
            $s_count = 0;
            foreach ($allservice as $service):
                $s_count++;
                ?>

                <?php
                // slug clean: remove -in-city
                $clean_slug = explode('-development-', $service->url_slug)[0];
                ?>

                <span class="city-item">
                    <a href="<?= base_url('services/' . $clean_slug) ?>">
                        <?= $service->service_name ?>
                    </a>

                    <div class="city-tooltip">
                        <div class="tooltip-text-wrapper">
                            <?php
                            $total = count($allservice);
                            foreach ($allservice as $index => $service) {
                                echo $service->service_name . ' development ';
                                if ($index < $total - 1) {
                                    echo ', ';
                                }
                            }
                            ?>
                        </div>

                        <?php if (count($allservice) > 10): ?>
                            <div class="tooltip-more" onclick="this.previousElementSibling.classList.toggle('expand');
             this.innerText = this.innerText === 'More...' ? 'Less...' : 'More...';">
                                More...
                            </div>
                        <?php endif; ?>
                    </div>

                </span>

                <?php if ($s_count < $total_services): ?>
                    <span class="separator">|</span>
                <?php endif; ?>
            <?php endforeach; ?>
        </div>
    </div>

    <div class="cities-section">
        <h6 class="city-title">CITIES WE COVER</h6>

        <?php foreach ($states as $state): ?>
            <div class="state-row">
                <strong class="state-name"><?= $state->state_name ?></strong>

                <?php
                $total_cities = count($state->cities);
                $c_count = 0;
                foreach ($state->cities as $city):
                    $c_count++;
                    $citySlug = url_title($city->city_name, '-', true);
                    ?>
                    <span class="city-item">
                        <a href="<?= base_url('city/' . $citySlug) ?>">
                            <?= $city->city_name ?>
                        </a>

                        <div class="city-tooltip">
                            <div class="tooltip-text-wrapper">
                                <?php
                                $total = count($services);
                                foreach ($services as $index => $service) {
                                    echo $service->service_name . ' development in ' . $city->city_name;
                                    if ($index < $total - 1) {
                                        echo ', ';
                                    }
                                }
                                ?>
                            </div>

                            <?php if (count($services) > 10): ?>
                                <div class="tooltip-more" onclick="this.previousElementSibling.classList.toggle('expand');
             this.innerText = this.innerText === 'More...' ? 'Less...' : 'More...';">
                                    More...
                                </div>
                            <?php endif; ?>
                        </div>

                    </span>

                    <?php if ($c_count < $total_cities): ?>
                        <span class="separator">|</span>
                    <?php endif; ?>
                <?php endforeach; ?>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- reveal-footer -->
    <div class="footer-area pb-2">
        <div class="container">
            <section class="dg-office-section">
                <div class="dg-office-container">
                    <!-- Brand Logo Block -->
                    <div class="dg-office-block text-center">
                        <img src="<?= base_url('public') ?>/assets/images/loader1.jpg"
                            data-src="<?= base_url('public') ?>/assets/images/DigiCoders Technologies Logo.jpg"
                            class="img-fluid footer-logo lazy" title="digicoderslogo" alt="digicoderslogo" />
                    </div>
                    <!-- Lucknow Office -->
                    <div class="dg-office-block">
                        <h3 style="color: #0f172a; text-transform: uppercase;">LUCKNOW HEAD OFFICE</h3>
                        <p>2nd Floor, B-36, Sector O, Near Ram Ram Bank Chauraha, Aliganj, Lucknow, Uttar Pradesh,
                            226021</p>
                        <div class="dg-office-phones">
                            <a href="tel:+919198483820" class="dg-office-phone-link"><i class="fas fa-phone-alt"></i> 9198483820</a>
                            <a href="tel:+919140967607" class="dg-office-phone-link"><i class="fas fa-phone-alt"></i> 9140967607</a>
                        </div>
                    </div>

                    <!-- Kanpur Office -->
                    <div class="dg-office-block">
                        <h3 style="color: #0f172a; text-transform: uppercase;">KANPUR OFFICE</h3>
                        <p>340, S-BLOCK, NEAR ANNAPOORNA HOSPITAL, SHEHNAI CHAURAHA, YASHODA NAGAR, KANPUR, 208011</p>
                        <div class="dg-office-phones">
                            <a href="tel:+919198483820" class="dg-office-phone-link"><i class="fas fa-phone-alt"></i> 9198483820</a>
                            <a href="tel:+916394296293" class="dg-office-phone-link"><i class="fas fa-phone-alt"></i> 6394296293</a>
                        </div>
                    </div>

                    <!-- Gorakhpur Office -->
                    <div class="dg-office-block">
                        <h3 style="color: #0f172a; text-transform: uppercase;">GORAKHPUR OFFICE</h3>
                        <p>INSIDE MAIN BUILDING, BUDDHA INSTITUTE OF TECHNOLOGY, CL-1, SECTOR-7, GIDA, GORAKHPUR, UP,
                            273209</p>
                        <div class="dg-office-phones">
                            <a href="tel:+919198483820" class="dg-office-phone-link"><i class="fas fa-phone-alt"></i> 9198483820</a>
                            <a href="tel:+919801017529" class="dg-office-phone-link"><i class="fas fa-phone-alt"></i> 9801017529</a>
                        </div>
                    </div>
                </div>
            </section>

            <div class="row footer-widget-wrapper pt-4 justify-content-center">
                <div class="col-lg col-md-4 col-sm-6 footer-widget mb-30">
                    <h6 class="footer-widget__title mb-20">Contact US</h6>
                    <ul class="footer-widget__list">
                        <li><a href="tel:<?= $this->data['telephone_no'] ?>"
                                class="hover-style-link text-black font-weight--bold"><i
                                    class="fas fa-phone-alt mr-2 text-success"></i><?= $this->data['telephone_no'] ?></a>
                        </li>
                        <li><a href="tel:+916394296293" class="hover-style-link text-black font-weight--bold"><i
                                    class="fas fa-mobile-alt mr-2 text-success"></i>6394296293</a></li>
                        <li><a href="tel:+919140967607" class="hover-style-link text-black font-weight--bold"><i
                                    class="fas fa-mobile-alt mr-2 text-success"></i>9140967607</a></li>
                        <li><a href="tel:+919198483820" class="hover-style-link text-black font-weight--bold"><i
                                    class="fas fa-mobile-alt mr-2 text-success"></i>9198483820</a></li>
                        <li class="mt-2"><a href="mailto:<?= $this->data['email'] ?>" class="hover-style-link"><i
                                    class="fas fa-envelope mr-2 text-success"></i><?= $this->data['email'] ?></a></li>
                        <li><a href="mailto:digicoderstech@gmail.com" class="hover-style-link"><i
                                    class="fas fa-envelope mr-2 text-success"></i>digicoderstech@gmail.com</a></li>
                    </ul>
                </div>
                <div class="col-lg col-md-4 col-sm-6 footer-widget mb-30">
                    <h6 class="footer-widget__title mb-20">IT Services</h6>
                    <ul class="footer-widget__list">
                        <li><a class="hover-style-link" href="<?= base_url() ?>Home/SoftwareDevelopment">Software
                                Development</a></li>
                        <li><a class="hover-style-link" href="<?= base_url() ?>Home/WebsiteDevelopment">Website
                                Development</a></li>
                        <li><a class="hover-style-link"
                                href="<?= base_url('pharmacy-website-development-uttar-pradesh') ?>">Pharmacy Website
                                Development</a></li>
                        <li><a class="hover-style-link" href="<?= base_url() ?>Home/MobileApplicationDevelopment">Mobile
                                App Development</a></li>
                        <li><a class="hover-style-link" href="<?= base_url() ?>Home/DigitalMarketing">Digital
                                Marketing</a></li>
                        <li><a class="hover-style-link" href="<?= base_url() ?>Home/GraphicsDesigning">Graphics
                                Designing</a></li>
                        <li><a class="hover-style-link" href="<?= base_url() ?>Home/DomainAndHosting">Domain &amp;
                                Hosting</a></li>
                        <li><a class="hover-style-link" href="<?= base_url() ?>Home/ERPandCRMDevelopment">ERP &amp; CRM
                                Development</a></li>
                        <li><a class="hover-style-link" href="<?= base_url() ?>Home/MaintenanceServices">Maintenance
                                Services</a></li>
                    </ul>
                </div>
                <div class="col-lg col-md-4 col-sm-6 footer-widget mb-30">
                    <h6 class="footer-widget__title mb-20">Quick Links</h6>
                    <ul class="footer-widget__list">
                        <li><a href="<?= base_url() ?>Home/OurProjects" class="hover-style-link">Our Projects</a></li>
                        <li><a href="<?= base_url() ?>Home/OurGallery" class="hover-style-link">Photo Gallery</a></li>
                        <li><a href="<?= base_url() ?>Home/OurVideo" class="hover-style-link">Video Gallery</a></li>
                        <li><a href="<?= base_url() ?>Home/Packages" class="hover-style-link">Pricing &amp; Packages</a>
                        </li>
                        <li><a href="<?= base_url('blogs') ?>" class="hover-style-link">Blogs</a></li>
                        <li><a href="<?= base_url() ?>Home/DigiCodersInNews" class="hover-style-link">DigiCoders In
                                News</a></li>
                        <li><a href="<?= base_url() ?>Home/QatarBranch" class="hover-style-link">Qatar Branch</a></li>
                    </ul>
                </div>
                <div class="col-lg col-md-4 col-sm-6 footer-widget mb-30">
                    <h6 class="footer-widget__title mb-20">Support</h6>
                    <ul class="footer-widget__list">
                        <li><a href="https://rzp.io/l/pa3Rlt0qI" target="_blank" rel="noopener noreferrer"
                                class="hover-style-link">Pay Online</a></li>
                        <li><a href="<?= base_url() ?>Home/RequestProposal" class="hover-style-link">Request a
                                Proposal</a></li>
                        <li><a href="tel:+919198483820" class="hover-style-link">Talk to Expert</a></li>
                        <li><a href="<?= base_url() ?>Home/FAQs" class="hover-style-link">Help &amp; FAQ</a></li>
                        <li><a href="<?= base_url() ?>Home/ContactUs" class="hover-style-link">Contact Us</a></li>
                    </ul>
                </div>
                <div class="col-lg col-md-4 col-sm-6 footer-widget mb-30">
                    <h6 class="footer-widget__title mb-20">Policies</h6>
                    <ul class="footer-widget__list">
                        <li><a href="<?= base_url() ?>Home/TermOfPayment" class="hover-style-link">Terms of Payment</a>
                        </li>
                        <li><a href="<?= base_url() ?>Home/TermsAndConditions" class="hover-style-link">Terms &amp;
                                Conditions</a></li>
                        <li><a href="<?= base_url() ?>Home/PrivacyPolicies" class="hover-style-link">Privacy Policy</a>
                        </li>
                        <li><a href="<?= base_url() ?>Home/RefundAndCancellation" class="hover-style-link">Refund &amp;
                                Cancellation</a></li>
                        <li><a href="<?= base_url() ?>Home/ReturnPolicy" class="hover-style-link">Return Policy</a></li>
                        <li><a href="<?= base_url() ?>Home/ShippingPolicy" class="hover-style-link">Shipping &amp;
                                Delivery Policy</a></li>
                    </ul>
                </div>
            </div>

            <div class="footer-bottom py-1">
                <div class="container">
                    <div class="row justify-content-center align-items-center logo-badges-row mb-2">
                        <div class="col-6 col-sm-4 col-md-2 text-center py-1">
                            <div class="logo-badge-item">
                                <img class="lazy footer-img img-fluid"
                                    src="<?= base_url('public') ?>/assets/images/loader1.jpg"
                                    data-src="<?= base_url('public') ?>/assets/images/icons/mca.png" alt="MCA" />
                            </div>
                        </div>
                        <div class="col-6 col-sm-4 col-md-2 text-center py-1">
                            <div class="logo-badge-item">
                                <img class="lazy footer-img img-fluid"
                                    src="<?= base_url('public') ?>/assets/images/loader1.jpg"
                                    data-src="<?= base_url('public') ?>/assets/images/icons/gem.png" alt="GeM" />
                            </div>
                        </div>
                        <div class="col-6 col-sm-4 col-md-2 text-center py-1">
                            <div class="logo-badge-item">
                                <img class="lazy footer-img img-fluid"
                                    src="<?= base_url('public') ?>/assets/images/loader1.jpg"
                                    data-src="<?= base_url('public') ?>/assets/images/icons/iso.png" alt="ISO" />
                            </div>
                        </div>
                        <div class="col-6 col-sm-4 col-md-2 text-center py-1">
                            <div class="logo-badge-item">
                                <img class="lazy footer-img img-fluid"
                                    src="<?= base_url('public') ?>/assets/images/loader1.jpg"
                                    data-src="<?= base_url('public') ?>/assets/images/icons/startupindia.png"
                                    alt="Startup India" />
                            </div>
                        </div>
                        <div class="col-6 col-sm-4 col-md-2 text-center py-1">
                            <div class="logo-badge-item">
                                <img class="lazy footer-img img-fluid"
                                    src="<?= base_url('public') ?>/assets/images/loader1.jpg"
                                    data-src="<?= base_url('public') ?>/assets/images/icons/msme.png" alt="MSME" />
                            </div>
                        </div>
                        <div class="col-6 col-sm-4 col-md-2 text-center py-1">
                            <div class="logo-badge-item">
                                <img class="lazy footer-img img-fluid"
                                    src="<?= base_url('public') ?>/assets/images/loader1.jpg"
                                    data-src="<?= base_url('public') ?>/assets/images/icons/digital.png"
                                    alt="Digital India" />
                            </div>
                        </div>
                    </div>

                    <div class="row border-top pt-3">
                        <div class="col-lg-12 col-md-12 col-sm-12 text-center">
                            <div class="footer-legal-info">
                                <span class="legal-badge"><strong>Legal Name:</strong> DigiCoders Technologies Private
                                    Limited</span>
                                <span class="legal-badge"><strong>Company Type:</strong> Private Limited</span>
                                <span class="legal-badge"><strong>Date of Incorporation:</strong> 14-Feb-2019</span>
                                <span class="legal-badge"><strong>CIN:</strong> U72900UP2019PTC113696</span>
                                <span class="legal-badge"><strong>GSTIN:</strong> 09AAHCD1032D1Z6</span>
                                <span class="legal-badge"><strong>Registered Office:</strong> B-36, Sector-'O', Aliganj,
                                    Lucknow, 226024</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="footer-copyright-area section-space--pb_30">
        <div class="container border-top pt-3">
            <div class="row align-items-center">
                <div class="col-md-6 text-center text-md-left col-sm-12 footer-icon mb-2 mb-md-0">
                    <span class="copyright-text">&copy; 2019 - <?= date("Y") ?> DigiCoders Technologies (P) Ltd. All
                        Rights Reserved.</span>
                </div>
                <div class="col-md-6 text-center text-md-right col-sm-12">
                    <ul
                        class="list ht-social-networks solid-rounded-icon footer-icon justify-content-center justify-content-md-end">
                        <li class="item">
                            <a href="https://www.whatsapp.com/channel/0029VaDTIxW5EjxzOyubYT3l" target="_blank" rel="noopener noreferrer"
                                aria-label="WhatsApp Channel" title="WhatsApp Channel"
                                class="social-link hint--bounce hint--top hint--primary">
                                <i class="fab fa-whatsapp link-icon"></i>
                            </a>
                        </li>
                        <li class="item">
                            <a href="https://twitter.com/DigiCodersTech/" target="_blank" rel="noopener noreferrer"
                                aria-label="Twitter" class="social-link hint--bounce hint--top hint--primary">
                                <i class="fa-brands fa-x-twitter link-icon"></i>
                            </a>
                        </li>
                        <li class="item">
                            <a href="https://www.facebook.com/DigiCodersTech/" target="_blank" rel="noopener noreferrer"
                                aria-label="Facebook" class="social-link hint--bounce hint--top hint--primary">
                                <i class="fab fa-facebook-f link-icon"></i>
                            </a>
                        </li>
                        <li class="item">
                            <a href="https://www.instagram.com/digicoderstech" target="_blank" rel="noopener noreferrer"
                                aria-label="Instagram" class="social-link hint--bounce hint--top hint--primary">
                                <i class="fab fa-instagram link-icon"></i>
                            </a>
                        </li>
                        <li class="item">
                            <a href="https://www.linkedin.com/company/digicoders/" target="_blank" rel="noopener noreferrer"
                                aria-label="Linkedin" class="social-link hint--bounce hint--top hint--primary">
                                <i class="fab fa-linkedin link-icon"></i>
                            </a>
                        </li>
                        <li class="item">
                            <a href="https://www.youtube.com/@digicoders" target="_blank" rel="noopener noreferrer"
                                aria-label="YouTube" title="YouTube"
                                class="social-link hint--bounce hint--top hint--primary">
                                <i class="fab fa-youtube link-icon"></i>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

</div>



<!-- <div id="footer2" class="footer-area-wrapper bg-gray ftbg">
   
    <div class="footer-area section-space--ptb_80">
        <div class="container">
        </div>
    </div>

    <div class="footer-copyright-area section-space--pb_30">
    </div>

</div> -->

<!--====================  End of footer area  ====================-->

<!--====================  scroll top ====================-->
<a href="#" class="scroll-top" id="scroll-top" aria-label="top-up">
    <i class="arrow-top fal fa-long-arrow-up"></i>
    <i class="arrow-bottom fal fa-long-arrow-up"></i>
</a>
<!--====================  End of scroll top  ====================-->

<!--====================  mobile menu overlay ====================-->
<div class="mobile-menu-overlay" id="mobile-menu-overlay">
    <div class="mobile-menu-overlay__inner">
        <div class="mobile-menu-overlay__header">
            <div class="container-fluid">
                <div class="row align-items-center">
                    <div class="col-md-6 col-8">
                        <!-- logo -->
                        <div class="logo">
                            <a href="<?= base_url() ?>">
                                <img src="<?= base_url('public/assets/images/DigiCoders Technologies Logo.jpg') ?>"
                                    class="img-fluid header-logo-img" title="Digicoders Technologies"
                                    alt="Digicoders Technologies" />
                            </a>
                        </div>
                    </div>
                    <div class="col-md-6 col-4">
                        <!-- mobile menu content -->
                        <div class="mobile-menu-content text-right">
                            <span class="mobile-navigation-close-icon" id="mobile-menu-close-trigger"></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="mobile-menu-overlay__body">
            <nav class="offcanvas-navigation">
                <ul>
                    <li>
                        <a href="<?= base_url() ?>"><span>Home</span></a>
                    </li>
                    <li class="has-children">
                        <a href="<?= base_url() ?>Home/AboutDigiCoders" aria-label="dropdown"><span>About
                                Company</span></a>
                        <ul class="sub-menu">
                            <li class="has-children">
                                <a href="<?= base_url() ?>Home/AboutDigiCoders"><span>About Us</span></a>
                                <ul class="sub-menu">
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
                        <a href="<?= base_url() ?>Home/ITServices" aria-label="dropdown"><span>Our Services</span></a>
                        <ul class="sub-menu">
                            <li><a href="<?= base_url() ?>Home/ITServices"><span>All Services</span></a></li>
                            <li><a href="<?= base_url() ?>Home/SoftwareDevelopment"><span>Software
                                        Development</span></a></li>
                            <li class="has-children">
                                <a href="<?= base_url() ?>Home/Our_Products"><span>Our Products</span></a>
                                <ul class="sub-menu">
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
                        <a href="<?= base_url() ?>Home/OurProjects" aria-label="dropdown"><span>Our Portfolio</span></a>
                        <ul class="sub-menu">
                            <li><a href="<?= base_url() ?>Home/OurProjects"><span>Our Projects</span></a></li>
                            <li><a href="<?= base_url() ?>Home/OurClient"><span>Our Clients</span></a></li>
                        </ul>
                    </li>

                    <li class="has-children">
                        <a href="<?= base_url() ?>Home/LucknowBranch" aria-label="dropdown"><span>Branches</span></a>
                        <ul class="sub-menu">
                            <li><a href="<?= base_url() ?>Home/LucknowBranch"><span>Lucknow (Main Office)</span></a>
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
        </div>
    </div>
</div>
<!--====================  End of mobile menu overlay  ====================-->

<!--====================  search overlay ====================-->
<div class="search-overlay" id="search-overlay">
    <div class="search-overlay__header">
        <div class="container-fluid">
            <div class="row align-items-center">
                <div class="col-md-6 ml-auto col-4">
                    <!-- search content -->
                    <div class="search-content text-right">
                        <span class="mobile-navigation-close-icon" id="search-close-trigger"></span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="search-overlay__inner">
        <div class="search-overlay__body">
            <div class="search-overlay__form">
                <form action="#">
                    <input type="text" placeholder="Search">
                </form>
            </div>
        </div>
    </div>
</div>



<script>

    $().ready(function () {
        $("#callback").validate({
        });
    })

    $().ready(function () {
        $("#contact").validate({
        });
    })

    $().ready(function () {
        $("#request").validate({
        });
    })

    $().ready(function () {
        $("#career").validate({
        });
    })

    $(function () {
        if (typeof $.fn.Lazy !== 'undefined') {
            $('.lazy').Lazy({
                bind: "scroll",
            });
        }
    });

    $().ready(function () {
        $("#enquiry").validate({
        });
    })
</script>



<script>
    function hideShow(id) {
        var text = $("#" + id).text();
        // alert(text);
        if (text == "Show" || text == "Show") {
            $(".text12").text("Show");
            $("#" + id).text("Hide");
            $(".collapse1").removeClass("Show");
            $(".") + id.addClass("Show");
        }
        else {
            $(".text12").text("Show");
            if (text == "Show" || text == "Show") {
                $("#" + id).text("Hide");
            } else {
                $("#" + id).text("Show");
            }
        }
    }
</script>

<!-- @RenderSection("scripts", false) -->
<!----request call back modal-------->
<!-- Modal -->

<!-- @if (TempData["popupkey"] == "CallBackRequestSuccess")
    {
        <script>
            swal("Call Back Request!", "Your Request Saved Successfully!", "success");
        </script>
    }
    @if (TempData["Msg"] == "This is Message")
    {
        <script>
            swal("Contact Request!", "Your Contact Request Saved Successfully!", "success");
        </script>
    }
    @if (TempData["Quick"] == "msg")
    {
        <script>
            swal("Enquiry Request!", "Your Quick Enquiry Request Saved Successfully!", "success");
        </script>
    }
    @if (TempData["Request"] == "Proposal")
    {
        <script>
            swal("Proposal Request!", "Your Proposal Request Saved Successfully!", "success");
        </script>
    }
    @if (TempData["Career"] == "Career")
    {
        <script>
            swal("Career Details!", "Your Career Details Saved Successfully!", "success");
        </script>
    } -->

<div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
    aria-hidden="true" style="z-index: 100050 !important;">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h6 class="modal-title font-weight-bold" id="exampleModalLabel">Request Call Back</h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="<?= base_url('Home/SubmitForm/callBackReq') ?>" method="post" id="callBackRreq-form">
                    <div class="contact-form">
                        <div class="contact-input">
                            <div class="contact-inner">
                                <span>Name</span>
                                <input name="Name" type="text" placeholder="Name *" required>
                            </div>
                            <div class="contact-inner">
                                <span>Mobile</span>
                                <input name="Mobile" type="tel" placeholder="10-digit Mobile (6/7/8/9) *"
                                    maxlength="10" minlength="10" pattern="[6-9][0-9]{9}" inputmode="numeric"
                                    data-parsley-pattern="/^[6-9]\d{9}$/"
                                    data-parsley-pattern-message="Please enter a valid 10-digit Mobile Number starting with 9, 8, 7, or 6."
                                    oninput="this.value=this.value.replace(/[^0-9]/g,'').slice(0,10);" required>
                            </div>
                        </div>
                    </div>
                    <div class="submit-btn mt-20">
                        <button class="ht-btn ht-btn-md" type="submit" id="btnsa"><i
                                class="fas fa-spinner fa-spin d-none"></i>&ensp;Submit</button>
                        <!-- @*<p class="form-messege"></p>*@ -->
                    </div>
                </form>
            </div>

        </div>
    </div>
</div>
<script>
    (function () {
        function mountCallbackModalToBody() {
            var modalEl = document.getElementById('exampleModal');
            if (modalEl && modalEl.parentElement !== document.body) {
                document.body.appendChild(modalEl);
            }
        }
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', mountCallbackModalToBody);
        } else {
            mountCallbackModalToBody();
        }
    })();
</script>


<!-------//request call back modal--->



<!--float button-->

<div id="feedback2">
    <a href="https://www.thedigicoders.com/Home/Registration" target="_blank" rel="noopener noreferrer" aria-label="left-align"><span
            class="pt-3">Register For Training</span></a>
</div>



<!--Start of Tawk.to Script (Optimized & Deferred without CORS error)-->
<script type="text/javascript">
    var Tawk_API = Tawk_API || {}, Tawk_LoadStart = new Date();
    function loadTawkToWidget() {
        if (window.tawkInitialized) return;
        window.tawkInitialized = true;
        var s1 = document.createElement("script"), s0 = document.getElementsByTagName("script")[0];
        s1.async = true;
        s1.src = "https://embed.tawk.to/63bfbed047425128790d02ba/1gmig2oet";
        s1.charset = "UTF-8";
        s0.parentNode.insertBefore(s1, s0);
    }
    ["scroll", "mousemove", "touchstart", "click"].forEach(function(evt) {
        window.addEventListener(evt, loadTawkToWidget, { once: true, passive: true });
    });
    setTimeout(loadTawkToWidget, 3500);
</script>
<!--End of Tawk.to Script-->
<script>
    document.querySelectorAll('.city-item').forEach(item => {
        item.addEventListener('mouseenter', () => {
            const tooltip = item.querySelector('.city-tooltip');
            const rect = tooltip.getBoundingClientRect();

            if (rect.right > window.innerWidth) {
                tooltip.style.left = 'auto';
                tooltip.style.right = '110%';
            }
        });
    });
</script>