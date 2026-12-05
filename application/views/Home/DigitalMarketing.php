<!DOCTYPE html>
<html lang="en">

<head>
    <title>Digital Marketing | Best IT Company in Lucknow - DigiCoders</title>
	<meta name="description" content="Businesses leverage digital channels such as search engines, social media, email, and their websites to connect with current and prospective customers. Contact us to know more!">
    <?php include('include/headerlinks.php') ?>
    <style>
        .wrap { background: #ffffff; border: 1px solid #e2e8f0; border-radius: 10px; padding: 22px; margin-bottom: 24px; box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04); transition: all 0.25s ease; height: calc(100% - 24px); }
        .wrap:hover { border-color: #006DAB; box-shadow: 0 10px 26px rgba(0, 109, 171, 0.12); transform: translateY(-3px); }
        .wrap .mbr-section-title3 { font-size: 18px !important; color: #0f172a; margin-bottom: 8px; }
        .wrap .mbr-text { font-size: 14px !important; color: #475569; margin-bottom: 0; }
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
                        <h2 class="breadcrumb-title">Digital Marketing</h2>
                        <!-- breadcrumb-list start -->
                        <ul class="breadcrumb-list">
                            <li class="breadcrumb-item"><a href="../Home/Index">Home</a></li>
                            <li class="breadcrumb-item active">Digital Marketing</li>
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
                                        <a href="../Home/SoftwareDevelopment">Software Development</a>
                                    </li>
                                    <li class="list-item">
                                        <a href="../Home/WebsiteDevelopment">Website Development</a>
                                    </li>
                                    <li class="list-item">
                                        <a href="../Home/MobileApplicationDevelopment">Mobile Application Development</a>
                                    </li>
                                    <li class="list-item">
                                        <a href="DigitalMarketing">Digital Marketing</a>
                                    </li>
                                    <li class="list-item">
                                        <a href="../Home/GraphicsDesigning">Graphics Designing</a>
                                    </li>
                                    <li class="list-item">
                                        <a href="../Home/DomainAndHosting">Domain & Hosting</a>
                                    </li>
                                    <li class="list-item">
                                        <a href="../Home/ERPandCRMDevelopment">ERP & CRM Development</a>
                                    </li>
                                    <li class="list-item">
                                        <a href="../Home/MaintenanceServices">Maintenance Services</a>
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
                                        <form id="quick-enquiry" action="<?= base_url() ?>Home/SubmitForm/quickEnq" method="post">
										 <?php
$csrf = array(
        'name' => $this->security->get_csrf_token_name(),
        'hash' => $this->security->get_csrf_hash()
);
?>
<input type="hidden" name="<?=$csrf['name'];?>" value="<?=$csrf['hash'];?>" />
                                                <div class="contact-form">
                                                    <div class="row contact-input justify-content-center">
                                                        <div class="contact-inner wid">
                                                            <input name="Name" type="text" placeholder="Name *" required="required">
                                                        </div>
                                                    </div>
                                                    <div class="row contact-input">
                                                        <div class="contact-inner wid">
                                                                                                                        <input name="Mobile" type="number" placeholder="Phone Number *" required="required" oninput="if(this.value.length > 10) this.value = this.value.slice(0, 10);">
                                                        </div>
                                                    </div>
                                                    <div class="submit-btn mt-15 row justify-content-center">
                                                        <button class="ht-btn ht-btn-md" type="submit"><i class="fas fa-spinner fa-spin d-none"></i>&ensp;Submit Query</button>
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
                                    <img data-src="<?= base_url('public') ?>/assets/images/services/digital-marketing.jpg" src="<?= base_url('public') ?>/assets/images/loader2.jpg" class="lazy img-fluid dg-img" title="Digital Marketing" alt="Digital Marketing" />
                                </div>
                                <!-- Post Feature End -->
                                <!-- Post info Start -->
                                <div class="post-info lg-blog-post-info  wow move-up">
                                    <h3 class="post-title">What Can We Do</h3>
                                    <div class="post-excerpt mt-15 text-justify">
                                        <p>Digital marketing encompasses all marketing efforts that use an electronic device or the internet. Businesses leverage digital channels such as search engines, social media, email, and their websites to connect with current and prospective customers.</p>
                                        <p>Marketing has always been about connecting with your audience in the right place and at the right time. Today, that means you need to meet them where they are already spending time: on the internet.</p>
                                        <blockquote>
                                            <p class="p1">Digital marketing is defined by the use of numerous digital tactics and channels to connect with customers where they spend much of their time: online. From the website itself to a business's online branding assets -- digital advertising, email marketing, online brochures, and beyond -- there's a spectrum of tactics that fall under the umbrella of "digital marketing."</p>
                                        </blockquote>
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
                <h5 class="post-title p-2 text-center">Features That We Provide In Digital Marketing</h5><br />
                <div class="row mbr-justify-content-center">
                    <div class="col-lg-4 col-md-6 col-12 mb-4">
                        <div class="wrap">
                            <div class="ico-wrap">
                                <img data-src="<?= base_url('public') ?>/assets/images/other/facebook-2.png" src="<?= base_url('public') ?>/assets/images/loader2.jpg" class="lazy marketing-icon" title="icon" alt="icon" />
                            </div>
                            <div class="text-wrap vcenter">
                                <h2 class="mbr-fonts-style mbr-bold mbr-section-title3 display-5">Facebook Marketing</h2>
                                <p class="mbr-fonts-style text1 mbr-text display-6">Facebook marketing is a platform that offers a variety of highly targeted paid advertisements and organic posts, allowing brands to put their products and services in front of the massive audience.</p>
                                <div class="wrap-actions"><a href="https://wa.me/919198483820" target="_blank" class="wrap-btn-wa"><i class="fab fa-whatsapp"></i> WhatsApp</a><a href="tel:+919198483820" class="wrap-btn-call"><i class="fas fa-phone-alt"></i> Call Now</a></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 col-12 mb-4">
                        <div class="wrap">
                            <div class="ico-wrap">
                                <img data-src="<?= base_url('public') ?>/assets/images/other/linkedin-1.png" src="<?= base_url('public') ?>/assets/images/loader2.jpg" class="lazy marketing-icon" title="icon" alt="icon" />
                            </div>
                            <div class="text-wrap vcenter pl-3">
                                <h2 class="mbr-fonts-style mbr-bold mbr-section-title3 display-5">
                                    Linkedin Marketing
                                </h2>
                                <p class="mbr-fonts-style text1 mbr-text display-6">LinkedIn marketing is the process of using LinkedIn to make connections, generate leads, improve brand awareness, foster business relationships and partnerships, share content and drive traffic to your website.</p>
                                <div class="wrap-actions"><a href="https://wa.me/919198483820" target="_blank" class="wrap-btn-wa"><i class="fab fa-whatsapp"></i> WhatsApp</a><a href="tel:+919198483820" class="wrap-btn-call"><i class="fas fa-phone-alt"></i> Call Now</a></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 col-12 mb-4">
                        <div class="wrap">
                            <div class="ico-wrap">
                                <img data-src="<?= base_url('public') ?>/assets/images/other/twitter-1.png" src="<?= base_url('public') ?>/assets/images/loader2.jpg" class="lazy marketing-icon" title="icon" alt="icon" />
                            </div>
                            <div class="text-wrap vcenter pl-3">
                                <h2 class="mbr-fonts-style mbr-bold mbr-section-title3 display-5">
                                    Twitter Marketing
                                </h2>
                                <p class="mbr-fonts-style text1 mbr-text display-6">A Twitter marketing strategy is a plan centered around creating, publishing, and distributing content for your buyer personas, audience, and followers through the social media platform.</p>
                                <div class="wrap-actions"><a href="https://wa.me/919198483820" target="_blank" class="wrap-btn-wa"><i class="fab fa-whatsapp"></i> WhatsApp</a><a href="tel:+919198483820" class="wrap-btn-call"><i class="fas fa-phone-alt"></i> Call Now</a></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 col-12 mb-4">
                        <div class="wrap">
                            <div class="ico-wrap">
                                <img data-src="<?= base_url('public') ?>/assets/images/other/letter.png" src="<?= base_url('public') ?>/assets/images/loader2.jpg" class="lazy marketing-icon" title="icon" alt="icon" />
                            </div>
                            <div class="text-wrap vcenter pl-3">
                                <h2 class="mbr-fonts-style mbr-bold mbr-section-title3 display-5">Email Marketing</h2>
                                <p class="mbr-fonts-style text1 mbr-text display-6">Email marketing is the act of sending a commercial message, typically to a group of people, using email. In its broadest sense, every email sent to a potential or current customer could be considered email marketing.</p>
                                <div class="wrap-actions"><a href="https://wa.me/919198483820" target="_blank" class="wrap-btn-wa"><i class="fab fa-whatsapp"></i> WhatsApp</a><a href="tel:+919198483820" class="wrap-btn-call"><i class="fas fa-phone-alt"></i> Call Now</a></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 col-12 mb-4">
                        <div class="wrap">
                            <div class="ico-wrap">
                                <img data-src="<?= base_url('public') ?>/assets/images/other/invoice.png" src="<?= base_url('public') ?>/assets/images/loader2.jpg" class="lazy marketing-icon" title="icon" alt="icon" />
                            </div>
                            <div class="text-wrap vcenter pl-3">
                                <h2 class="mbr-fonts-style mbr-bold mbr-section-title3 display-5">Bulk SMS</h2>
                                <p class="mbr-fonts-style text1 mbr-text display-6">Bulk messaging is the dissemination of large numbers of SMS messages for delivery to mobile phone terminals. It is used by media companies, enterprises, banks and consumer brands for a variety of purposes including entertainment, enterprise and mobile marketing.</p>
                                <div class="wrap-actions"><a href="https://wa.me/919198483820" target="_blank" class="wrap-btn-wa"><i class="fab fa-whatsapp"></i> WhatsApp</a><a href="tel:+919198483820" class="wrap-btn-call"><i class="fas fa-phone-alt"></i> Call Now</a></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 col-12 mb-4">
                        <div class="wrap">
                            <div class="ico-wrap">
                                <img data-src="<?= base_url('public') ?>/assets/images/other/keyword.png" src="<?= base_url('public') ?>/assets/images/loader2.jpg" class="lazy marketing-icon" title="icon" alt="icon" />
                            </div>
                            <div class="text-wrap vcenter pl-3">
                                <h2 class="mbr-fonts-style mbr-bold mbr-section-title3 display-5">Google Adwards</h2>
                                <p class="mbr-fonts-style text1 mbr-text display-6">Google Ads is an online advertising platform developed by Google, where advertisers pay to display brief advertisements, service offerings, product listings, video content, and generate mobile application installs within the Google ad network to web users.</p>
                                <div class="wrap-actions"><a href="https://wa.me/919198483820" target="_blank" class="wrap-btn-wa"><i class="fab fa-whatsapp"></i> WhatsApp</a><a href="tel:+919198483820" class="wrap-btn-call"><i class="fas fa-phone-alt"></i> Call Now</a></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 col-12 mb-4">
                        <div class="wrap">
                            <div class="ico-wrap">
                                <img data-src="<?= base_url('public') ?>/assets/images/other/branding.png" src="<?= base_url('public') ?>/assets/images/loader2.jpg" class="lazy marketing-icon" title="icon" alt="icon" />
                            </div>
                            <div class="text-wrap vcenter pl-2">
                                <h2 class="mbr-fonts-style mbr-bold mbr-section-title3 display-5">Content Marketing</h2>
                                <p class="mbr-fonts-style text1 mbr-text display-6">Content marketing is a form of marketing focused on creating, publishing, and distributing content for a targeted audience online.</p>
                                <div class="wrap-actions"><a href="https://wa.me/919198483820" target="_blank" class="wrap-btn-wa"><i class="fab fa-whatsapp"></i> WhatsApp</a><a href="tel:+919198483820" class="wrap-btn-call"><i class="fas fa-phone-alt"></i> Call Now</a></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 col-12 mb-4">
                        <div class="wrap">
                            <div class="ico-wrap">
                                <img data-src="<?= base_url('public') ?>/assets/images/other/ppc.png" src="<?= base_url('public') ?>/assets/images/loader2.jpg" class="lazy marketing-icon" title="icon" alt="icon" />
                            </div>
                            <div class="text-wrap vcenter pl-3">
                                <h2 class="mbr-fonts-style mbr-bold mbr-section-title3 display-5">Pay per click</h2>
                                <p class="mbr-fonts-style text1 mbr-text display-6">Pay-per-click is an internet advertising model used to drive traffic to websites, in which an advertiser pays a publisher when the ad is clicked.</p>
                                <div class="wrap-actions"><a href="https://wa.me/919198483820" target="_blank" class="wrap-btn-wa"><i class="fab fa-whatsapp"></i> WhatsApp</a><a href="tel:+919198483820" class="wrap-btn-call"><i class="fas fa-phone-alt"></i> Call Now</a></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 col-12 mb-4">
                        <div class="wrap">
                            <div class="ico-wrap">
                                <img data-src="<?= base_url('public') ?>/assets/images/other/search-engine-optimization%20(1).png" src="<?= base_url('public') ?>/assets/images/loader2.jpg" class="lazy marketing-icon" title="icon" alt="icon" />
                            </div>
                            <div class="text-wrap vcenter pl-3">
                                <h2 class="mbr-fonts-style mbr-bold mbr-section-title3 display-5">On Page SEO</h2>
                                <p class="mbr-fonts-style text1 mbr-text display-6">On-page SEO is the practice of optimizing individual web pages in order to rank higher and earn more relevant traffic in search engines. On-page refers to both the content and HTML source code of a page that can be optimized.</p>
                                <div class="wrap-actions"><a href="https://wa.me/919198483820" target="_blank" class="wrap-btn-wa"><i class="fab fa-whatsapp"></i> WhatsApp</a><a href="tel:+919198483820" class="wrap-btn-call"><i class="fas fa-phone-alt"></i> Call Now</a></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 col-12 mb-4">
                        <div class="wrap">
                            <div class="ico-wrap">
                                <img data-src="<?= base_url('public') ?>/assets/images/other/search-engine-optimization%20(2).png" src="<?= base_url('public') ?>/assets/images/loader2.jpg" class="lazy marketing-icon" title="icon" alt="icon" />
                            </div>
                            <div class="text-wrap vcenter pl-3">
                                <h2 class="mbr-fonts-style mbr-bold mbr-section-title3 display-5">Off Page SEO</h2>
                                <p class="mbr-fonts-style text1 mbr-text display-6">Off-Page SEO” refers to all of the activities that you and others do away from your website to raise the ranking of a page with search engines. Though many people associate off-page SEO with link building, it goes beyond that.</p>
                                <div class="wrap-actions"><a href="https://wa.me/919198483820" target="_blank" class="wrap-btn-wa"><i class="fab fa-whatsapp"></i> WhatsApp</a><a href="tel:+919198483820" class="wrap-btn-call"><i class="fas fa-phone-alt"></i> Call Now</a></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 col-12 mb-4">
                        <div class="wrap">
                            <div class="ico-wrap">
                                <img data-src="<?= base_url('public') ?>/assets/images/other/rank.png" src="<?= base_url('public') ?>/assets/images/loader2.jpg" class="lazy marketing-icon" title="icon" alt="icon" />
                            </div>
                            <div class="text-wrap vcenter pl-2">
                                <h2 class="mbr-fonts-style mbr-bold mbr-section-title3 display-5">Website Ranking Updation on Google</h2>
                                <p class="mbr-fonts-style text1 mbr-text display-6">By updating old content, you can get Google to crawl your site more frequently without needing to publish more often. The more Google crawls your site, the more likely your most recent information will show up in search results after publishing.</p>
                                <div class="wrap-actions"><a href="https://wa.me/919198483820" target="_blank" class="wrap-btn-wa"><i class="fab fa-whatsapp"></i> WhatsApp</a><a href="tel:+919198483820" class="wrap-btn-call"><i class="fas fa-phone-alt"></i> Call Now</a></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 col-12 mb-4">
                        <div class="wrap">
                            <div class="ico-wrap">
                                <img data-src="<?= base_url('public') ?>/assets/images/other/keyword.png" src="<?= base_url('public') ?>/assets/images/loader2.jpg" class="lazy marketing-icon" title="icon" alt="icon" />
                            </div>
                            <div class="text-wrap vcenter pl-3">
                                <h2 class="mbr-fonts-style mbr-bold mbr-section-title3 display-5">Keywords Searching</h2>
                                <p class="mbr-fonts-style text1 mbr-text display-6">Keyword research is a practice search engine optimization professionals use to find and research search terms that users enter into search engines when looking for products, services or general information.</p>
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
                            <h3 class="heading text-white">We Help Organisations to <span class="text-color-secondary">Manage Changes With DigiCoders <span class="text-white">Digital Marketing Services</span></span></h3>
                        </div>
                    </div>
                    <div class="col-xl-4 col-lg-5">
                        <div class="cta-button-group--one text-center">
                            <a href="tel:9198483820" class="btn btn--white btn-one"><span class="btn-icon mr-2"><i class="far fa-comment-alt-dots"></i></span> Let's talk</a>
                            <a href="../Home/ContactUs" class="btn btn--secondary  btn-two"><span class="btn-icon mr-2"><i class="far fa-info-circle"></i></span> Get info</a>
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
