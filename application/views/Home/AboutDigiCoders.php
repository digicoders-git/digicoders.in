<!DOCTYPE html>
<html lang="en">

<head>
    <title>About Us | Best IT Company in Lucknow - DigiCoders</title>
    <meta name="description"
        content="We provide end-to-end web, software, and mobile app solutions. Contact DigiCoders Technologies in Lucknow, Kanpur, and Gorakhpur.">
    <?php include('include/headerlinks.php') ?>
    <style>
        .ab-section {
            padding: 64px 0;
        }

        .ab-section--gray {
            background: #f8fafc;
        }

        .ab-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: #eff6ff;
            color: #086AD8;
            border: 1px solid #bfdbfe;
            font-size: 12.5px;
            font-weight: 700;
            padding: 5px 14px;
            border-radius: 999px;
            margin-bottom: 12px;
        }

        .ab-badge--green {
            background: #ecfdf5;
            color: #046a38;
            border-color: #bbf7d0;
        }

        .ab-heading {
            font-size: 32px;
            font-weight: 800;
            color: #0f172a;
            line-height: 1.28;
            margin-bottom: 12px;
        }

        .ab-heading span {
            color: #086AD8;
        }

        .ab-exp-card {
            background: linear-gradient(135deg, #f8fafc 0%, #eff6ff 100%);
            border: 1px solid #dbeafe;
            border-radius: 20px;
            padding: 32px;
            height: 100%;
            box-shadow: 0 12px 30px rgba(15, 23, 42, 0.05);
        }

        .ab-exp-num {
            font-size: 56px;
            font-weight: 900;
            color: #086AD8;
            line-height: 1;
            margin-bottom: 8px;
        }

        .ab-best-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            overflow: hidden;
            height: 100%;
            display: flex;
            flex-direction: column;
            box-shadow: 0 8px 24px rgba(15, 23, 42, 0.05);
            transition: transform 0.25s ease, box-shadow 0.25s ease, border-color 0.25s ease;
        }

        .ab-best-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 18px 36px rgba(8, 106, 216, 0.12);
            border-color: #93c5fd;
        }

        .ab-best-img {
            height: 200px;
            background: #f1f5f9;
            overflow: hidden;
        }

        .ab-best-img img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.35s ease;
        }

        .ab-best-card:hover .ab-best-img img {
            transform: scale(1.04);
        }

        .ab-best-body {
            padding: 18px 20px;
            text-align: center;
        }

        .ab-best-body h5 {
            font-size: 17px;
            font-weight: 700;
            color: #0f172a;
            margin: 0;
        }

        .ab-strategy-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            padding: 26px 24px;
            height: 100%;
            box-shadow: 0 8px 24px rgba(15, 23, 42, 0.04);
            transition: transform 0.25s ease, border-color 0.25s ease;
        }

        .ab-strategy-card:hover {
            transform: translateY(-4px);
            border-color: #93c5fd;
        }

        .ab-strategy-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            background: #eff6ff;
            color: #086AD8;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            margin-bottom: 14px;
        }

        .ab-strategy-icon--green {
            background: #ecfdf5;
            color: #046a38;
        }

        .ab-stats-band {
            background: linear-gradient(135deg, #086AD8 0%, #0653ad 100%);
            padding: 48px 0;
            color: #ffffff;
        }

        .ab-stat-box {
            text-align: center;
            padding: 12px 8px;
        }

        .ab-stat-num {
            font-size: 36px;
            font-weight: 900;
            color: #ffffff;
            line-height: 1.15;
            margin-bottom: 6px;
        }

        .ab-stat-label {
            font-size: 13px;
            font-weight: 700;
            letter-spacing: 0.8px;
            text-transform: uppercase;
            color: rgba(255, 255, 255, 0.9);
            margin: 0;
        }

        .ab-cta-strip {
            background: #f0fdf4;
            border-top: 1px solid #bbf7d0;
            padding: 48px 0;
            text-align: center;
        }

        @media (max-width: 767.98px) {
            .ab-section {
                padding: 42px 0;
            }

            .ab-heading {
                font-size: 24px;
            }

            .ab-exp-num {
                font-size: 42px;
            }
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
                        <h2 class="breadcrumb-title">About DigiCoders</h2>
                        <ul class="breadcrumb-list">
                            <li class="breadcrumb-item"><a href="<?= base_url() ?>">Home</a></li>
                            <li class="breadcrumb-item active">About DigiCoders</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- breadcrumb-area end -->

    <!-- Overview & Experience Section -->
    <section class="ab-section bg-white">
        <div class="container">
            <div class="text-center mb-5">
                <span class="ab-badge"><i class="fas fa-building"></i> Who We Are</span>
                <h1 class="ab-heading">
                    We have worked hard to share the joy of achieving <span>glorious moments</span> &amp; climbed up <span>the top</span>
                </h1>
            </div>

            <div class="row align-items-stretch">
                <div class="col-lg-5 mb-4 mb-lg-0">
                    <div class="ab-exp-card">
                        <div class="ab-exp-num">11+</div>
                        <h3 style="font-size: 22px; font-weight: 800; color: #0f172a; margin-bottom: 14px;">Years of Experienced Team</h3>
                        <p style="font-size: 15.5px; color: #334155; line-height: 1.7; margin-bottom: 18px;">
                            We’ve developed more than <strong>1300+ projects</strong> for <strong>1200+ clients</strong> in our <span style="color: #086AD8; font-weight: 700;">8+ Years</span> journey. Sacrifices and dedication are what build lasting success.
                        </p>
                        <a href="<?= base_url('Home/ContactUs') ?>" class="ht-btn ht-btn-md">Talk to Our Team</a>
                    </div>
                </div>

                <div class="col-lg-7">
                    <div class="faq-wrapper">
                        <div id="accordion">
                            <div class="card">
                                <div class="card-header" id="headingOne">
                                    <h5 class="mb-0">
                                        <button class="btn-link" data-toggle="collapse" data-target="#collapseOne"
                                            aria-expanded="true" aria-controls="collapseOne">
                                            How can we help your business? <span>
                                                <i class="fas fa-chevron-down"></i>
                                                <i class="fas fa-chevron-up"></i>
                                            </span>
                                        </button>
                                    </h5>
                                </div>
                                <div id="collapseOne" class="show" aria-labelledby="headingOne" data-parent="#accordion">
                                    <div class="card-body">
                                        <p>Through our innovative and technology-expert team, we put your business online and help you reach more customers to grow faster using modern web, software, and mobile solutions.</p>
                                    </div>
                                </div>
                            </div>

                            <div class="card">
                                <div class="card-header" id="headingTwo">
                                    <h5 class="mb-0">
                                        <button class="btn-link collapsed" data-toggle="collapse" data-target="#collapseTwo"
                                            aria-expanded="false" aria-controls="collapseTwo">
                                            What are the advantages of DigiCoders? <span>
                                                <i class="fas fa-chevron-down"></i>
                                                <i class="fas fa-chevron-up"></i>
                                            </span>
                                        </button>
                                    </h5>
                                </div>
                                <div id="collapseTwo" class="collapse" aria-labelledby="headingTwo" data-parent="#accordion">
                                    <div class="card-body">
                                        <p>We have a young, energetic team with innovative ideas to turn your vision into reality. At DigiCoders, client satisfaction is the key to success, backed by responsive 24x7 technical support.</p>
                                    </div>
                                </div>
                            </div>

                            <div class="card">
                                <div class="card-header" id="headingThree">
                                    <h5 class="mb-0">
                                        <button class="btn-link collapsed" data-toggle="collapse" data-target="#collapseThree"
                                            aria-expanded="false" aria-controls="collapseThree">
                                            How is our working process simplified? <span>
                                                <i class="fas fa-chevron-down"></i>
                                                <i class="fas fa-chevron-up"></i>
                                            </span>
                                        </button>
                                    </h5>
                                </div>
                                <div id="collapseThree" class="collapse" aria-labelledby="headingThree" data-parent="#accordion">
                                    <div class="card-body">
                                        <p>We have an experienced team in its 11+ year to help implement your idea. We analyse, design, develop, test, and deploy your requirement smoothly.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- How We Claim to Be Best -->
    <section class="ab-section ab-section--gray">
        <div class="container">
            <div class="text-center mb-5">
                <span class="ab-badge ab-badge--green"><i class="fas fa-award"></i> Hire Us, Why Not?</span>
                <h2 class="ab-heading">How we claim to be <span>best?</span></h2>
            </div>

            <div class="row">
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="ab-best-card">
                        <div class="ab-best-img">
                            <img class="lazy img-fluid" src="<?= base_url('public') ?>/assets/images/loader1.jpg"
                                data-src="<?= base_url('public') ?>/assets/images/WhoWeAre.jpg" alt="Better Team">
                        </div>
                        <div class="ab-best-body">
                            <h5>Better Team</h5>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="ab-best-card">
                        <div class="ab-best-img">
                            <img class="lazy img-fluid" src="<?= base_url('public') ?>/assets/images/loader1.jpg"
                                data-src="<?= base_url('public') ?>/assets/images/other/customer-satisfaction.jpg" alt="Client Satisfaction">
                        </div>
                        <div class="ab-best-body">
                            <h5>Client Satisfaction</h5>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="ab-best-card">
                        <div class="ab-best-img">
                            <img class="lazy img-fluid" src="<?= base_url('public') ?>/assets/images/loader1.jpg"
                                data-src="<?= base_url('public') ?>/assets/images/other/best-price.jpg" alt="Affordable Price">
                        </div>
                        <div class="ab-best-body">
                            <h5>Affordable Price</h5>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 mb-4 mb-lg-0">
                    <div class="ab-best-card">
                        <div class="ab-best-img">
                            <img class="lazy img-fluid" src="<?= base_url('public') ?>/assets/images/loader1.jpg"
                                data-src="<?= base_url('public') ?>/assets/images/other/delservice.png" alt="Quick Delivery">
                        </div>
                        <div class="ab-best-body">
                            <h5>Quick Delivery</h5>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 mb-4 mb-md-0">
                    <div class="ab-best-card">
                        <div class="ab-best-img">
                            <img class="lazy img-fluid" src="<?= base_url('public') ?>/assets/images/loader1.jpg"
                                data-src="<?= base_url('public') ?>/assets/images/other/24x7-support.png" alt="24*7 Support">
                        </div>
                        <div class="ab-best-body">
                            <h5>24*7 Support</h5>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="ab-best-card">
                        <div class="ab-best-img">
                            <img class="lazy img-fluid" src="<?= base_url('public') ?>/assets/images/loader1.jpg"
                                data-src="<?= base_url('public') ?>/assets/images/other/budget-services.jpg" alt="Less budget more features">
                        </div>
                        <div class="ab-best-body">
                            <h5>Less budget more features</h5>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Strategy & Approach Section -->
    <section class="ab-section bg-white">
        <div class="container">
            <div class="text-center mb-5">
                <span class="ab-badge"><i class="fas fa-chess"></i> Our Methodology</span>
                <h2 class="ab-heading">Our Strategic <span>Approach</span></h2>
            </div>

            <div class="row">
                <div class="col-lg-6 mb-4">
                    <div class="ab-strategy-card">
                        <div class="ab-strategy-icon"><i class="fal fa-life-ring"></i></div>
                        <h4 style="font-size: 19px; font-weight: 700; color: #0f172a; margin-bottom: 8px;">Market &amp; Product Strategy</h4>
                        <p style="font-size: 14.5px; color: #475569; line-height: 1.65; margin: 0;">
                            The product strategy enables you to focus on a specific target market and feature set, instead of trying to be everything to everyone.
                        </p>
                    </div>
                </div>

                <div class="col-lg-6 mb-4">
                    <div class="ab-strategy-card">
                        <div class="ab-strategy-icon ab-strategy-icon--green"><i class="fal fa-lock-alt"></i></div>
                        <h4 style="font-size: 19px; font-weight: 700; color: #0f172a; margin-bottom: 8px;">Outcome-Based Segmentation</h4>
                        <p style="font-size: 14.5px; color: #475569; line-height: 1.65; margin: 0;">
                            Our methodology works because it is focused on understanding the job the customer is trying to get done and uses the customer’s unmet desired outcomes.
                        </p>
                    </div>
                </div>

                <div class="col-lg-6 mb-4 mb-lg-0">
                    <div class="ab-strategy-card">
                        <div class="ab-strategy-icon"><i class="fal fa-globe"></i></div>
                        <h4 style="font-size: 19px; font-weight: 700; color: #0f172a; margin-bottom: 8px;">Customer Need Discovery</h4>
                        <p style="font-size: 14.5px; color: #475569; line-height: 1.65; margin: 0;">
                            Its primary objective is to identify your ideal customers by validating core assumptions about who your customer is and what they need most.
                        </p>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="ab-strategy-card">
                        <div class="ab-strategy-icon ab-strategy-icon--green"><i class="fal fa-medal"></i></div>
                        <h4 style="font-size: 19px; font-weight: 700; color: #0f172a; margin-bottom: 8px;">Competitive Analysis</h4>
                        <p style="font-size: 14.5px; color: #475569; line-height: 1.65; margin: 0;">
                            Identifying your competitors and evaluating their strategies to determine strengths and weaknesses relative to your own product or service.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Band -->
    <section class="ab-stats-band">
        <div class="container">
            <div class="row">
                <div class="col-md-3 col-6">
                    <div class="ab-stat-box">
                        <div class="ab-stat-num"><span class="counter">1200</span>+</div>
                        <p class="ab-stat-label">Happy Clients</p>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="ab-stat-box">
                        <div class="ab-stat-num"><span class="counter">1300</span>+</div>
                        <p class="ab-stat-label">Finished Projects</p>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="ab-stat-box">
                        <div class="ab-stat-num"><span class="counter">8</span>+ Years</div>
                        <p class="ab-stat-label">Experienced Company</p>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="ab-stat-box">
                        <div class="ab-stat-num"><span class="counter">11</span>+ Years</div>
                        <p class="ab-stat-label">Experienced Team</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Clean CTA Strip -->
    <section class="ab-cta-strip">
        <div class="container">
            <h3 style="font-size: 26px; font-weight: 800; color: #0f172a; margin-bottom: 10px;">
                Ready to Build Your Next Digital Solution?
            </h3>
            <p style="font-size: 15px; color: #475569; margin-bottom: 22px;">
                Challenges are just opportunities in disguise. Let's discuss your project today.
            </p>
            <div class="d-flex flex-wrap justify-content-center" style="gap: 12px;">
                <button type="button" data-toggle="modal" data-target="#exampleModal" class="ht-btn ht-btn-md">
                    Request Call Back
                </button>
                <a href="tel:+919198483820" class="ht-btn ht-btn-md" style="background: #dc2626; border-color: #dc2626; color: #ffffff !important;">
                    <i class="fas fa-phone-alt mr-2"></i> Call +91 9198483820
                </a>
            </div>
        </div>
    </section>

    <?php include('include/jslinks.php') ?>
    <?php include('include/footer.php') ?>
</body>

</html>
