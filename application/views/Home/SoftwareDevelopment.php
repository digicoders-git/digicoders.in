<!DOCTYPE html>
<html lang="en">

<head>
    <title>Software Development | Best IT Company in Lucknow - DigiCoders</title>
    <meta name="description"
        content="We are the best website and app development company located near IT Chauraha, Lucknow, UP, India. We also provide internet marketing services please contact us for more details.">
    <?php include('include/headerlinks.php') ?>
    <style>
        .sd-step-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 12px;
            margin-top: 16px;
        }
        .sd-step-card {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-left: 3px solid #006DAB;
            border-radius: 8px;
            padding: 12px 14px;
            font-weight: 600;
            font-size: 14px;
            color: #0f172a;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .sd-step-card span {
            color: #006DAB;
            font-weight: 700;
            font-size: 12px;
        }
        .wrap {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            padding: 22px;
            margin-bottom: 24px;
            box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04);
            transition: all 0.25s ease;
            height: calc(100% - 24px);
        }
        .wrap:hover {
            border-color: #006DAB;
            box-shadow: 0 10px 26px rgba(0, 109, 171, 0.12);
            transform: translateY(-3px);
        }
        .wrap .mbr-section-title3 {
            font-size: 18px !important;
            color: #0f172a;
            margin-bottom: 8px;
        }
        .wrap .mbr-text {
            font-size: 14px !important;
            color: #475569;
            margin-bottom: 0;
        }
    </style>
</head>

<body>
    <?php include('include/header.php') ?>
    <!-- breadcrumb-area start -->
    <div class="breadcrumb-area">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="breadcrumb_box text-center">
                        <h2 class="breadcrumb-title">Software Development</h2>
                        <!-- breadcrumb-list start -->
                        <ul class="breadcrumb-list">
                            <li class="breadcrumb-item"><a href="<?= base_url() ?>/Home/Index">Home</a></li>
                            <li class="breadcrumb-item active">Software Development</li>
                        </ul>
                        <!-- breadcrumb-list end -->
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- breadcrumb-area end --><br /><br />


    <div class="site-wrapper-reveal">
        <!--====================  Blog Area Start ====================-->
        <div class="blog-pages-wrapper">
            <div class="container">
                <div class="row">
                    <div class="col-lg-4 order-lg-2 order-2">
                        <div class="page-sidebar-content-wrapper page-sidebar-right small-mt__40 tablet-mt__40">
                            <!-- === Sidebar Widget Start === -->
                            <div class="sidebar-widget widget-blog-recent-post wow move-up">
                                <h4 class="sidebar-widget-title">Other Services</h4>
                                <ul class="check-list">
                                    <li class="list-item">
                                        <a href="SoftwareDevelopment">Software Development</a>
                                    </li>
                                    <li class="list-item">
                                        <a href="<?= base_url() ?>/Home/WebsiteDevelopment">Website Development</a>
                                    </li>
                                    <li class="list-item">
                                        <a href="<?= base_url() ?>/Home/MobileApplicationDevelopment">Mobile Application
                                            Development</a>
                                    </li>
                                    <li class="list-item">
                                        <a href="<?= base_url() ?>/Home/DigitalMarketing">Digital Marketing</a>
                                    </li>
                                    <li class="list-item">
                                        <a href="<?= base_url() ?>/Home/GraphicsDesigning">Graphics Designing</a>
                                    </li>
                                    <li class="list-item">
                                        <a href="<?= base_url() ?>/Home/DomainAndHosting">Domain & Hosting</a>
                                    </li>
                                    <li class="list-item">
                                        <a href="<?= base_url() ?>/Home/ERPandCRMDevelopment">ERP & CRM Development</a>
                                    </li>
                                    <li class="list-item">
                                        <a href="<?= base_url() ?>/Home/MaintenanceServices">Maintenance Services</a>
                                    </li>
                                </ul>
                            </div>
                            <!-- === Sidebar Widget End === -->
                            <!-- === Sidebar Widget Start === -->
                            <div class="sidebar-widget widget-images wow move-up">
                                <div class="card">
                                    <div class="card-header text-center">
                                        <h3>Quick Enquiry</h3>
                                    </div>
                                    <div class="card-body">
                                        <div class="contact-form-wrap">
                                            <form id="quick-enquiry" action="<?= base_url() ?>Home/SubmitForm/quickEnq"
                                                method="post">

                                                <?php
                                                $csrf = array(
                                                    'name' => $this->security->get_csrf_token_name(),
                                                    'hash' => $this->security->get_csrf_hash()
                                                );
                                                ?>
                                                <input type="hidden" name="<?= $csrf['name']; ?>"
                                                    value="<?= $csrf['hash']; ?>"   />
                                                <div class="contact-form">
                                                    <div class="row contact-input justify-content-center">
                                                        <div class="contact-inner wid">
                                                            <input name="Name" type="text" placeholder="Name *"
                                                                required="required">
                                                        </div>
                                                    </div>
                                                    <div class="row contact-input">
                                                        <div class="contact-inner wid">
                                                            <input name="Mobile" type="number" maxlength="10" min="10"
                                                                placeholder="Phone Number *" required="required">
                                                        </div>
                                                    </div>
                                                    <div class="submit-btn mt-15 row justify-content-center">
                                                        <button class="ht-btn ht-btn-md" type="submit"><i
                                                                class="fas fa-spinner fa-spin d-none"></i>&ensp;Submit
                                                            Query</button>
                                                        <p class="form-messege"></p>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>

                            </div>
                            <!-- === Sidebar Widget End === -->
                        </div>
                    </div>
                    <div class="col-lg-8 order-lg-1 order-1">
                        <div class="main-blog-wrap">
                            <!--======= Single Blog Item Start ========-->
                            <div class="single-blog-item">
                                <!-- Post Feature Start -->
                                <div class="post-feature blog-thumbnail  wow move-up">
                                    <img data-src="<?= base_url('public') ?>/assets/images/services/software-development.jpg"
                                        src="<?= base_url('public') ?>/assets/images/loader2.jpg"
                                        class="lazy img-fluid proposal-img" title="what we do" alt="what we do" />

                                </div>
                                <!-- Post Feature End -->
                                <!-- Post info Start -->
                                <div class="post-info lg-blog-post-info  wow move-up">
                                    <h3 class="post-title">What Can We Do</h3>
                                    <div class="post-excerpt mt-15 text-justify">
                                        <p>Software development is the process of conceiving, specifying, designing,
                                            programming, documenting, testing, and bug fixing involved in creating and
                                            maintaining applications, frameworks, or other software components. Software
                                            development is a process of writing and maintaining the source code, but in
                                            a broader sense, it includes all that is involved between the conception of
                                            the desired software through to the final manifestation of the software,
                                            sometimes in a planned and structured process. Therefore, software
                                            development may include research, new development, prototyping,
                                            modification, reuse, re-engineering, maintenance, or any other activities
                                            that result in software products.</p>
                                        <blockquote>
                                            <p class="p1">The need for better quality control of the software
                                                development process has given rise to the discipline of software
                                                engineering, which aims to apply the systematic approach exemplified in
                                                the engineering paradigm to the process of software development. The
                                                Software development core activities</p>
                                        </blockquote>
                                        <div class="list-group-wrap section-space--mb_60">
                                            <div class="sd-step-grid">
                                                <div class="sd-step-card"><span>01</span> Planning</div>
                                                <div class="sd-step-card"><span>02</span> Analysis</div>
                                                <div class="sd-step-card"><span>03</span> Designing</div>
                                                <div class="sd-step-card"><span>04</span> Implementation</div>
                                                <div class="sd-step-card"><span>05</span> Integration</div>
                                                <div class="sd-step-card"><span>06</span> Testing</div>
                                                <div class="sd-step-card"><span>07</span> Maintenance</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- Post info End -->
                            </div>
                            <!--===== Single Blog Item End =========-->
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!--====================  Blog Area End  ====================-->

        <section>
            <div class="container">
                <h5 class="post-title p-2 text-center">Which Types Of Softwares We Provide?</h5><br />
                <div class="row mbr-justify-content-center">
                    <div class="col-lg-4 col-md-6 col-12 mb-4">
                        <div class="wrap">
                            <div class="ico-wrap">
                                <img data-src="<?= base_url('public') ?>/assets/images/other/Education.png"
                                    src="<?= base_url('public') ?>/assets/images/loader2.jpg"
                                    class="lazy marketing-icon" title="School Management Software"
                                    alt="School Management Software" />

                            </div>
                            <div class="text-wrap vcenter pl-3">
                                <h2 class="mbr-fonts-style mbr-bold mbr-section-title3 display-5">School Management
                                    Software</h2>
                                <p class="mbr-fonts-style text1 mbr-text display-6">It also provides a dedicated portal
                                    for teachers making it easier for them to find all the information related to
                                    students and school activities.</p>
                                <div class="wrap-actions"><a href="https://wa.me/919198483820" target="_blank" class="wrap-btn-wa"><i class="fab fa-whatsapp"></i> WhatsApp</a><a href="tel:+919198483820" class="wrap-btn-call"><i class="fas fa-phone-alt"></i> Call Now</a></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 col-12 mb-4">
                        <div class="wrap">
                            <div class="ico-wrap">
                                <img data-src="<?= base_url('public') ?>/assets/images/other/library-1.png"
                                    src="<?= base_url('public') ?>/assets/images/loader2.jpg"
                                    class="lazy marketing-icon" title="Library management" alt="Library management" />

                            </div>
                            <div class="text-wrap vcenter pl-3">
                                <h2 class="mbr-fonts-style mbr-bold mbr-section-title3 display-5">
                                    Library Management Software
                                </h2>
                                <p class="mbr-fonts-style text1 mbr-text display-6">Library management systems help
                                    libraries keep track of their documents inventory and loans, and member
                                    subscriptions and profiles, sometimes for multiple physical locations</p>
                                <div class="wrap-actions"><a href="https://wa.me/919198483820" target="_blank" class="wrap-btn-wa"><i class="fab fa-whatsapp"></i> WhatsApp</a><a href="tel:+919198483820" class="wrap-btn-call"><i class="fas fa-phone-alt"></i> Call Now</a></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 col-12 mb-4">
                        <div class="wrap">
                            <div class="ico-wrap">
                                <img data-src="<?= base_url('public') ?>/assets/images/other/hotel-1.png"
                                    src="<?= base_url('public') ?>/assets/images/loader2.jpg"
                                    class="lazy marketing-icon" title="hotel management" alt="hotel management" />

                            </div>
                            <div class="text-wrap vcenter pl-3">
                                <h2 class="mbr-fonts-style mbr-bold mbr-section-title3 display-5">
                                    Hotel Management Software
                                </h2>
                                <p class="mbr-fonts-style text1 mbr-text display-6"> A hotel management software
                                    designed to simplify hotel operations management via its integrated management
                                    suite.</p>
                                <div class="wrap-actions"><a href="https://wa.me/919198483820" target="_blank" class="wrap-btn-wa"><i class="fab fa-whatsapp"></i> WhatsApp</a><a href="tel:+919198483820" class="wrap-btn-call"><i class="fas fa-phone-alt"></i> Call Now</a></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 col-12 mb-4">
                        <div class="wrap">
                            <div class="ico-wrap">
                                <img data-src="<?= base_url('public') ?>/assets/images/other/gym-3.png"
                                    src="<?= base_url('public') ?>/assets/images/loader2.jpg"
                                    class="lazy marketing-icon" title="Gym Management" alt="Gym Management" />

                            </div>
                            <div class="text-wrap vcenter pl-3">
                                <h2 class="mbr-fonts-style mbr-bold mbr-section-title3 display-5">Gym Management
                                    Software</h2>
                                <p class="mbr-fonts-style text1 mbr-text display-6">Gym scheduling software is also
                                    sometimes referred to as fitness software, studio software, scheduling software.</p>
                                <div class="wrap-actions"><a href="https://wa.me/919198483820" target="_blank" class="wrap-btn-wa"><i class="fab fa-whatsapp"></i> WhatsApp</a><a href="tel:+919198483820" class="wrap-btn-call"><i class="fas fa-phone-alt"></i> Call Now</a></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 col-12 mb-4">
                        <div class="wrap">
                            <div class="ico-wrap">
                                <img data-src="<?= base_url('public') ?>/assets/images/other/invoice.png"
                                    src="<?= base_url('public') ?>/assets/images/loader2.jpg"
                                    class="lazy marketing-icon" title="Billing Softwares" alt="Billing Softwares" />
                            </div>
                            <div class="text-wrap vcenter pl-3">
                                <h2 class="mbr-fonts-style mbr-bold mbr-section-title3 display-5">Billing Softwares</h2>
                                <p class="mbr-fonts-style text1 mbr-text display-6">A billing software can be any
                                    software designed to handle time and billing tracking as well as invoicing
                                    customers.</p>
                                <div class="wrap-actions"><a href="https://wa.me/919198483820" target="_blank" class="wrap-btn-wa"><i class="fab fa-whatsapp"></i> WhatsApp</a><a href="tel:+919198483820" class="wrap-btn-call"><i class="fas fa-phone-alt"></i> Call Now</a></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 col-12 mb-4">
                        <div class="wrap">
                            <div class="ico-wrap">
                                <img data-src="<?= base_url('public') ?>/assets/images/other/brick.png"
                                    src="<?= base_url('public') ?>/assets/images/loader2.jpg"
                                    class="lazy marketing-icon" title="Brick Management Software"
                                    alt="Brick Management Software" />
                            </div>
                            <div class="text-wrap vcenter pl-3">
                                <h2 class="mbr-fonts-style mbr-bold mbr-section-title3 display-5">Brick Management
                                    Software</h2>
                                <p class="mbr-fonts-style text1 mbr-text display-6">The Brick project established a
                                    network of cultural institutions to share digital cultural resources.</p>
                                <div class="wrap-actions"><a href="https://wa.me/919198483820" target="_blank" class="wrap-btn-wa"><i class="fab fa-whatsapp"></i> WhatsApp</a><a href="tel:+919198483820" class="wrap-btn-call"><i class="fas fa-phone-alt"></i> Call Now</a></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 col-12 mb-4">
                        <div class="wrap">
                            <div class="ico-wrap">
                                <img data-src="<?= base_url('public') ?>/assets/images/other/Healthcare.png"
                                    src="<?= base_url('public') ?>/assets/images/loader2.jpg"
                                    class="lazy marketing-icon" title="Pathology Software" alt="Pathology Software" />
                            </div>
                            <div class="text-wrap vcenter pl-2">
                                <h2 class="mbr-fonts-style mbr-bold mbr-section-title3 display-5">Pathology Software
                                </h2>
                                <p class="mbr-fonts-style text1 mbr-text display-6">Pathology Software allows machine
                                    integration that all equipment can be connected to manage online lab test reports.
                                </p>
                                <div class="wrap-actions"><a href="https://wa.me/919198483820" target="_blank" class="wrap-btn-wa"><i class="fab fa-whatsapp"></i> WhatsApp</a><a href="tel:+919198483820" class="wrap-btn-call"><i class="fas fa-phone-alt"></i> Call Now</a></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 col-12 mb-4">
                        <div class="wrap">
                            <div class="ico-wrap">
                                <img data-src="<?= base_url('public') ?>/assets/images/other/Food-2.png"
                                    src="<?= base_url('public') ?>/assets/images/loader2.jpg"
                                    class="lazy marketing-icon" title="Restaurant Management"
                                    alt="Restaurant Management" />
                            </div>
                            <div class="text-wrap vcenter pl-3">
                                <h2 class="mbr-fonts-style mbr-bold mbr-section-title3 display-5">Restaurant Management
                                    and Billing Software</h2>
                                <p class="mbr-fonts-style text1 mbr-text display-6"> A restaurant pos software refers to
                                    any system which helps run restaurants, food outlets, bakeries, food trucks.</p>
                                <div class="wrap-actions"><a href="https://wa.me/919198483820" target="_blank" class="wrap-btn-wa"><i class="fab fa-whatsapp"></i> WhatsApp</a><a href="tel:+919198483820" class="wrap-btn-call"><i class="fas fa-phone-alt"></i> Call Now</a></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 col-12 mb-4">
                        <div class="wrap">
                            <div class="ico-wrap">
                                <img data-src="<?= base_url('public') ?>/assets/images/other/shelf.png"
                                    src="<?= base_url('public') ?>/assets/images/loader2.jpg"
                                    class="lazy marketing-icon" title="Inventory Management"
                                    alt="Inventory Management" />
                            </div>
                            <div class="text-wrap vcenter pl-3">
                                <h2 class="mbr-fonts-style mbr-bold mbr-section-title3 display-5">Inventory Management
                                    Software</h2>
                                <p class="mbr-fonts-style text1 mbr-text display-6">Inventory management software is a
                                    software system for tracking inventory levels, orders, sales and deliveries.</p>
                                <div class="wrap-actions"><a href="https://wa.me/919198483820" target="_blank" class="wrap-btn-wa"><i class="fab fa-whatsapp"></i> WhatsApp</a><a href="tel:+919198483820" class="wrap-btn-call"><i class="fas fa-phone-alt"></i> Call Now</a></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 col-12 mb-4">
                        <div class="wrap">
                            <div class="ico-wrap">
                                <img data-src="<?= base_url('public') ?>/assets/images/other/Fashion-2.png"
                                    src="<?= base_url('public') ?>/assets/images/loader2.jpg"
                                    class="lazy marketing-icon" title="Garments Software" alt="Garments Software" />

                            </div>
                            <div class="text-wrap vcenter pl-3">
                                <h2 class="mbr-fonts-style mbr-bold mbr-section-title3 display-5">Garments Software</h2>
                                <p class="mbr-fonts-style text1 mbr-text display-6">It helps track the non-moving or the
                                    slow-moving items and helps get the best supplier deals along with designing.</p>
                                <div class="wrap-actions"><a href="https://wa.me/919198483820" target="_blank" class="wrap-btn-wa"><i class="fab fa-whatsapp"></i> WhatsApp</a><a href="tel:+919198483820" class="wrap-btn-call"><i class="fas fa-phone-alt"></i> Call Now</a></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 col-12 mb-4">
                        <div class="wrap">
                            <div class="ico-wrap">
                                <img data-src="<?= base_url('public') ?>/assets/images/other/setting.jpg"
                                    src="<?= base_url('public') ?>/assets/images/loader2.jpg"
                                    class="lazy marketing-icon" title="GST Software" alt="GST Software" />
                            </div>
                            <div class="text-wrap vcenter pl-2">
                                <h2 class="mbr-fonts-style mbr-bold mbr-section-title3 display-5">GST Software</h2>
                                <p class="mbr-fonts-style text1 mbr-text display-6">GST software provides you with the
                                    best GST Billing and Return Filing experience. We aim at reducing the compliance
                                    time significantly which will consequently cut down the cost by half.</p>
                                <div class="wrap-actions"><a href="https://wa.me/919198483820" target="_blank" class="wrap-btn-wa"><i class="fab fa-whatsapp"></i> WhatsApp</a><a href="tel:+919198483820" class="wrap-btn-call"><i class="fas fa-phone-alt"></i> Call Now</a></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 col-12 mb-4">
                        <div class="wrap">
                            <div class="ico-wrap">
                                <img data-src="<?= base_url('public') ?>/assets/images/other/automation.png"
                                    src="<?= base_url('public') ?>/assets/images/loader2.jpg"
                                    class="lazy marketing-icon" title="Vehicle Stand Management"
                                    alt="Vehicle Stand Management" />
                            </div>
                            <div class="text-wrap vcenter pl-3">
                                <h2 class="mbr-fonts-style mbr-bold mbr-section-title3 display-5">Vehicle Stand
                                    Management Software</h2>
                                <p class="mbr-fonts-style text1 mbr-text display-6">The Vehicle Management System (VMS)
                                    is an application for the Automotive industry. It supports, in the area of Sales &
                                    Services, the business processes that you require.</p>
                                <div class="wrap-actions"><a href="https://wa.me/919198483820" target="_blank" class="wrap-btn-wa"><i class="fab fa-whatsapp"></i> WhatsApp</a><a href="tel:+919198483820" class="wrap-btn-call"><i class="fas fa-phone-alt"></i> Call Now</a></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 col-12 mb-4">
                        <div class="wrap">
                            <div class="ico-wrap">
                                <img data-src="<?= base_url('public') ?>/assets/images/other/automation.png"
                                    src="<?= base_url('public') ?>/assets/images/loader2.jpg"
                                    class="lazy marketing-icon" title="Car" alt="Car" />
                            </div>
                            <div class="text-wrap vcenter pl-2">
                                <h2 class="mbr-fonts-style mbr-bold mbr-section-title3 display-5">Car/Bike Showroom CRM
                                    Software</h2>
                                <p class="mbr-fonts-style text1 mbr-text display-6">An Automotive CRM is a customer
                                    relationship management software which helps automotive businesses improve sales
                                    efficiency and revenue growth by effectively managing sales targets, leads, vehicle
                                    details, auto insurance policies, etc.</p>
                                <div class="wrap-actions"><a href="https://wa.me/919198483820" target="_blank" class="wrap-btn-wa"><i class="fab fa-whatsapp"></i> WhatsApp</a><a href="tel:+919198483820" class="wrap-btn-call"><i class="fas fa-phone-alt"></i> Call Now</a></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 col-12 mb-4">
                        <div class="wrap">
                            <div class="ico-wrap">
                                <img data-src="<?= base_url('public') ?>/assets/images/other/Real-Estate.png"
                                    src="<?= base_url('public') ?>/assets/images/loader2.jpg"
                                    class="lazy marketing-icon" title="Real Estate Software"
                                    alt="Real Estate Software" />

                            </div>
                            <div class="text-wrap vcenter pl-3">
                                <h2 class="mbr-fonts-style mbr-bold mbr-section-title3 display-5">Real Estate Software
                                </h2>
                                <p class="mbr-fonts-style text1 mbr-text display-6">Real estate CRM software is a system
                                    that caters to the multiple requirements of real estate agents and real estate
                                    firms. From managing incoming requests, to preparing price quotes, to selling a
                                    property.</p>
                                <div class="wrap-actions"><a href="https://wa.me/919198483820" target="_blank" class="wrap-btn-wa"><i class="fab fa-whatsapp"></i> WhatsApp</a><a href="tel:+919198483820" class="wrap-btn-call"><i class="fas fa-phone-alt"></i> Call Now</a></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 col-12 mb-4">
                        <div class="wrap">
                            <div class="ico-wrap">
                                <img data-src="<?= base_url('public') ?>/assets/images/other/hospital.png"
                                    src="<?= base_url('public') ?>/assets/images/loader2.jpg"
                                    class="lazy marketing-icon" title="Hospital Software" alt="Hospital Software" />

                            </div>
                            <div class="text-wrap vcenter">
                                <h2 class="mbr-fonts-style mbr-bold mbr-section-title3 display-5">Hospital Software</h2>
                                <p class="mbr-fonts-style text1 mbr-text display-6">Hospital management system is a
                                    computer system that helps manage the information related to health care and aids in
                                    the job completion of health care providers effectively.</p>
                                <div class="wrap-actions"><a href="https://wa.me/919198483820" target="_blank" class="wrap-btn-wa"><i class="fab fa-whatsapp"></i> WhatsApp</a><a href="tel:+919198483820" class="wrap-btn-call"><i class="fas fa-phone-alt"></i> Call Now</a></div>
                            </div>
                        </div>
                    </div>


                </div>
            </div>
        </section>
        <!----------->

        <!--========== Call to Action Area Start ============-->
        <div class="cta-image-area_one section-space--ptb_80 cta-bg-image_one">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-xl-8 col-lg-7">
                        <div class="cta-content md-text-center">
                            <h3 class="heading text-white">We Help Organisations to <span
                                    class="text-color-secondary">Manage Changes With DigiCoders <span
                                        class="text-white">Software Development Services</span></span></h3>
                        </div>
                    </div>
                    <div class="col-xl-4 col-lg-5">
                        <div class="cta-button-group--one text-center">
                            <a href="tel:9198483820" class="btn btn--white btn-one"><span class="btn-icon mr-2"><i
                                        class="far fa-comment-alt-dots"></i></span> Let's talk</a>
                            <a href="<?= base_url() ?>/Home/ContactUs" class="btn btn--secondary  btn-two"><span
                                    class="btn-icon mr-2"><i class="far fa-info-circle"></i></span> Get info</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!--========== Call to Action Area End ============-->
    </div>


    <?php include('include/jslinks.php') ?>
    <?php include('include/footer.php') ?>
</body>

</html>