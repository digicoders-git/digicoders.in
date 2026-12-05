<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DigiCoders Technologies Pvt. Ltd. | Software, Website &amp; Mobile App Development Company</title>
    <meta name="description"
        content="Turning Your Ideas Into Powerful Digital Solutions. DigiCoders Technologies Pvt. Ltd. (Est. 2019) delivers custom software, websites, mobile apps, ERP/CRM &amp; e-commerce solutions.">
    <meta property="og:type" content="website">
    <meta property="og:title" content="DigiCoders Technologies Pvt. Ltd. | Software, Website &amp; Mobile App Development">
    <meta property="og:description"
        content="From websites and mobile applications to custom software and enterprise solutions, DigiCoders helps businesses build, grow and transform digitally.">
    <meta property="og:url" content="<?= base_url('company-profile') ?>">
    <meta property="og:image" content="<?= base_url('public/assets/images/DigiCoders Technologies Logo.jpg') ?>">

    <?php include('include/headerlinks.php') ?>

    <style>
        html {
            scroll-behavior: smooth;
        }

        body.cp-landing-body {
            font-family: 'Poppins', sans-serif !important;
            color: #334155;
            background-color: #ffffff;
            overflow-x: hidden;
        }

        .cp-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 12px 22px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 700;
            text-decoration: none !important;
            transition: all 0.25s ease;
            border: 1px solid transparent;
            cursor: pointer;
            line-height: 1.2;
        }

        .cp-btn:hover {
            transform: translateY(-2px);
        }

        .cp-btn-sm {
            padding: 9px 16px;
            font-size: 13px;
        }

        .cp-btn-orange {
            background: #E76028;
            color: #ffffff !important;
            box-shadow: 0 6px 18px rgba(231, 96, 40, 0.25);
        }

        .cp-btn-orange:hover {
            background: #cf4f1b;
            box-shadow: 0 10px 24px rgba(231, 96, 40, 0.32);
        }

        .cp-btn-blue {
            background: #006DAB;
            color: #ffffff !important;
            box-shadow: 0 6px 18px rgba(0, 109, 171, 0.22);
        }

        .cp-btn-blue:hover {
            background: #00588a;
            box-shadow: 0 10px 24px rgba(0, 109, 171, 0.3);
        }

        .cp-btn-green {
            background: #00964C;
            color: #ffffff !important;
            box-shadow: 0 6px 18px rgba(0, 150, 76, 0.22);
        }

        .cp-btn-green:hover {
            background: #007d3f;
        }

        .cp-btn-outline {
            background: #ffffff;
            color: #0f172a !important;
            border-color: #cbd5e1;
        }

        .cp-btn-outline:hover {
            border-color: #006DAB;
            color: #006DAB !important;
        }

        /* Common Section Styles */
        .cp-section {
            padding: 72px 0;
        }

        .cp-section-light {
            background: #f8fafc;
        }

        .cp-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 6px 14px;
            border-radius: 30px;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            margin-bottom: 12px;
        }

        .cp-badge-orange {
            background: #fff4ed;
            color: #E76028;
            border: 1px solid #fed7aa;
        }

        .cp-badge-blue {
            background: #eff6ff;
            color: #006DAB;
            border: 1px solid #bfdbfe;
        }

        .cp-badge-green {
            background: #ecfdf5;
            color: #00964C;
            border: 1px solid #a7f3d0;
        }

        .cp-sec-title {
            font-size: clamp(26px, 3.2vw, 36px);
            font-weight: 800;
            color: #0f172a;
            line-height: 1.22;
            margin-bottom: 12px;
            letter-spacing: -0.4px;
        }

        .cp-sec-title .txt-blue { color: #006DAB; }
        .cp-sec-title .txt-orange { color: #E76028; }
        .cp-sec-title .txt-green { color: #00964C; }

        .cp-sec-sub {
            font-size: 15px;
            color: #475569;
            line-height: 1.7;
            max-width: 720px;
            margin: 0 auto;
        }

        /* Hero Section (Refined Conversion Layout) */
        .cp-hero {
            position: relative;
            background: radial-gradient(circle at top right, rgba(0, 109, 171, 0.07) 0%, transparent 45%),
                        radial-gradient(circle at bottom left, rgba(231, 96, 40, 0.05) 0%, transparent 45%),
                        linear-gradient(135deg, #ffffff 0%, #f8fafc 100%);
            padding: 58px 0 56px 0;
            border-bottom: 1px solid #e2e8f0;
            overflow: hidden;
        }

        .cp-hero-h1 {
            font-size: clamp(30px, 4vw, 46px) !important;
            font-weight: 800 !important;
            color: #0f172a !important;
            line-height: 1.15 !important;
            letter-spacing: -0.8px;
            margin-bottom: 16px;
        }

        .cp-hero-h1 span {
            color: #006DAB !important;
        }

        .cp-hero-p {
            font-size: 15.5px;
            color: #475569;
            line-height: 1.7;
            margin-bottom: 20px;
            max-width: 560px;
        }

        .cp-hero-highlights {
            list-style: none;
            padding: 0;
            margin: 0 0 24px 0;
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .cp-hero-highlights li {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 14px;
            font-weight: 600;
            color: #1e293b;
        }

        .cp-hero-highlights li i {
            color: #00964C;
            font-size: 15px;
        }

        .cp-hero-trust-strip {
            display: flex;
            flex-wrap: wrap;
            gap: 10px 18px;
            padding: 13px 16px;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04);
            margin-top: 24px;
        }

        .cp-trust-chip {
            display: flex;
            align-items: center;
            gap: 7px;
            font-size: 12.5px;
            font-weight: 700;
            color: #1e293b;
        }

        .cp-hero-panel {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 18px;
            padding: 20px;
            box-shadow: 0 24px 55px rgba(15, 23, 42, 0.08);
        }

        .cp-hero-panel-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding-bottom: 14px;
            margin-bottom: 14px;
            border-bottom: 1px solid #f1f5f9;
        }

        .cp-hero-visual-img {
            border-radius: 12px;
            overflow: hidden;
            margin-bottom: 14px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
        }

        .cp-hero-visual-img img {
            width: 100%;
            height: 215px;
            object-fit: cover;
            display: block;
        }

        .cp-hero-cap-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 10px;
        }

        .cp-hero-cap-box {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            padding: 12px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .cp-hero-cap-ico {
            width: 34px;
            height: 34px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 15px;
            flex-shrink: 0;
        }

        .cp-hero-cap-box strong {
            display: block;
            font-size: 12.5px;
            font-weight: 700;
            color: #0f172a;
            line-height: 1.25;
        }

        .cp-hero-cap-box span {
            font-size: 11px;
            color: #64748b;
        }

        /* Stats Bar */
        .cp-stat-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            padding: 26px 18px;
            text-align: center;
            height: 100%;
            box-shadow: 0 6px 20px rgba(15, 23, 42, 0.04);
            transition: transform 0.25s ease, border-color 0.25s ease;
        }

        .cp-stat-card:hover {
            transform: translateY(-4px);
            border-color: #006DAB;
        }

        .cp-stat-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            margin: 0 auto 14px auto;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
        }

        .cp-stat-num {
            font-size: 34px;
            font-weight: 800;
            color: #0f172a;
            line-height: 1.1;
            margin-bottom: 6px;
        }

        .cp-stat-label {
            font-size: 13px;
            font-weight: 600;
            color: #64748b;
            margin: 0;
        }

        /* About Glance Card (No Image) */
        .cp-about-glance {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            padding: 26px;
            height: 100%;
            box-shadow: 0 8px 26px rgba(15, 23, 42, 0.04);
        }

        .cp-glance-row {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            padding: 12px 0;
            border-bottom: 1px solid #e2e8f0;
        }

        .cp-glance-row:last-child {
            border-bottom: none;
            padding-bottom: 0;
        }

        .cp-glance-ico {
            width: 34px;
            height: 34px;
            border-radius: 8px;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
            flex-shrink: 0;
        }

        .cp-cert-grid {
            display: grid;
            grid-template-columns: repeat(6, 1fr);
            gap: 12px;
            margin-top: 32px;
        }

        .cp-cert-box {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            padding: 12px 10px;
            text-align: center;
        }

        .cp-cert-box img {
            height: 38px;
            width: auto;
            object-fit: contain;
            margin-bottom: 6px;
        }

        .cp-cert-box p {
            font-size: 11px;
            font-weight: 600;
            color: #475569;
            margin: 0;
            line-height: 1.3;
        }

        /* 9 Projects Portfolio Cards */
        .cp-filter-pills {
            display: inline-flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 8px;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            padding: 6px;
            border-radius: 40px;
            margin-bottom: 32px;
        }

        .cp-filter-btn {
            border: none;
            background: transparent;
            color: #475569;
            font-size: 13px;
            font-weight: 700;
            padding: 8px 18px;
            border-radius: 30px;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .cp-filter-btn.active,
        .cp-filter-btn:hover {
            background: #006DAB;
            color: #ffffff;
        }

        .cp-project-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            overflow: hidden;
            height: 100%;
            display: flex;
            flex-direction: column;
            box-shadow: 0 6px 22px rgba(15, 23, 42, 0.05);
            transition: all 0.3s ease;
        }

        .cp-project-card:hover {
            transform: translateY(-6px);
            border-color: #006DAB;
            box-shadow: 0 18px 38px rgba(0, 109, 171, 0.12);
        }

        .cp-project-thumb {
            height: 215px;
            background: #f1f5f9;
            position: relative;
            overflow: hidden;
        }

        .cp-project-thumb img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: top center;
            transition: transform 0.45s ease;
        }

        .cp-project-card:hover .cp-project-thumb img {
            transform: scale(1.05);
        }

        .cp-project-cat {
            position: absolute;
            top: 12px;
            left: 12px;
            background: rgba(15, 23, 42, 0.84);
            color: #ffffff;
            font-size: 11px;
            font-weight: 700;
            padding: 4px 10px;
            border-radius: 6px;
        }

        .cp-project-body {
            padding: 20px;
            display: flex;
            flex-direction: column;
            flex-grow: 1;
        }

        .cp-project-title {
            font-size: 17px;
            font-weight: 800;
            color: #0f172a;
            margin-bottom: 8px;
            line-height: 1.35;
        }

        .cp-project-desc {
            font-size: 13.5px;
            color: #475569;
            line-height: 1.6;
            margin-bottom: 14px;
            flex-grow: 1;
        }

        .cp-project-tech {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
            margin-bottom: 16px;
        }

        .cp-tech-tag {
            background: #f1f5f9;
            color: #334155;
            font-size: 11px;
            font-weight: 600;
            padding: 3px 9px;
            border-radius: 4px;
        }

        .cp-project-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            padding-top: 12px;
            border-top: 1px solid #f1f5f9;
        }

        /* Capabilities & Services & Why Choose Cards */
        .cp-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            padding: 24px;
            height: 100%;
            box-shadow: 0 4px 18px rgba(15, 23, 42, 0.04);
            transition: all 0.25s ease;
        }

        .cp-card:hover {
            transform: translateY(-4px);
            border-color: #006DAB;
            box-shadow: 0 12px 28px rgba(0, 109, 171, 0.1);
        }

        .cp-icon-box {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            margin-bottom: 16px;
        }

        .cp-cap-list {
            list-style: none;
            padding: 0;
            margin: 12px 0 0 0;
        }

        .cp-cap-list li {
            font-size: 13.5px;
            color: #334155;
            padding: 5px 0;
            display: flex;
            align-items: center;
            gap: 8px;
            font-weight: 500;
        }

        .cp-cap-list li i {
            color: #00964C;
            font-size: 12px;
        }

        /* Tech Stack */
        .cp-tech-group {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            padding: 22px;
            height: 100%;
            box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04);
        }

        .cp-tech-group-title {
            font-size: 15px;
            font-weight: 800;
            color: #0f172a;
            margin-bottom: 14px;
            padding-bottom: 10px;
            border-bottom: 2px solid #f1f5f9;
        }

        .cp-tech-items {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }

        .cp-tech-pill {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 7px 12px;
            font-size: 12.5px;
            font-weight: 700;
            color: #1e293b;
        }

        .cp-tech-pill img {
            width: 22px;
            height: 22px;
            object-fit: contain;
            border-radius: 4px;
        }

        /* Process Timeline */
        .cp-process-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(155px, 1fr));
            gap: 16px;
        }

        .cp-step-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-top: 3px solid #006DAB;
            border-radius: 12px;
            padding: 20px 16px;
            text-align: center;
            box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04);
            transition: transform 0.25s ease;
        }

        .cp-step-card:hover {
            transform: translateY(-4px);
            border-top-color: #E76028;
        }

        .cp-step-num {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            background: #eff6ff;
            color: #006DAB;
            font-size: 13px;
            font-weight: 800;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 12px auto;
        }

        /* Industries */
        .cp-industry-pill {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 18px 14px;
            text-align: center;
            height: 100%;
            box-shadow: 0 4px 14px rgba(15, 23, 42, 0.03);
            transition: all 0.25s ease;
        }

        .cp-industry-pill:hover {
            border-color: #00964C;
            transform: translateY(-3px);
        }

        .cp-industry-pill i {
            font-size: 26px;
            color: #006DAB;
            margin-bottom: 10px;
            display: block;
        }

        /* Enquiry & Lead Generation */
        .cp-enquiry-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 18px;
            padding: 32px;
            box-shadow: 0 18px 45px rgba(15, 23, 42, 0.07);
        }

        .cp-form-control {
            width: 100%;
            padding: 11px 14px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 14px;
            color: #0f172a;
            background: #ffffff;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }

        .cp-form-control:focus {
            outline: none;
            border-color: #006DAB;
            box-shadow: 0 0 0 3px rgba(0, 109, 171, 0.12);
        }

        .cp-contact-side {
            background: linear-gradient(145deg, #0f172a 0%, #1e293b 100%);
            color: #ffffff;
            border-radius: 18px;
            padding: 32px;
            height: 100%;
        }

        .cp-contact-row {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            margin-bottom: 18px;
        }

        .cp-contact-ico {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            background: rgba(255, 255, 255, 0.1);
            color: #38bdf8;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        @media (max-width: 991px) {
            .cp-cert-grid {
                grid-template-columns: repeat(3, 1fr);
            }
        }

        @media (max-width: 767px) {
            .cp-section {
                padding: 48px 0;
            }

            .cp-hero {
                padding: 36px 0;
            }

            .cp-hero-visual-img img {
                height: 185px;
            }

            .cp-hero-cap-grid {
                grid-template-columns: 1fr;
            }

            .cp-enquiry-card,
            .cp-contact-side {
                padding: 22px;
            }

            .cp-cert-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }
    </style>
</head>

<body class="cp-landing-body">

    <?php include('include/header.php') ?>

    <!-- 2. HERO SECTION -->
    <section class="cp-hero">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 col-md-12 mb-4 mb-lg-0">
                    <span class="cp-badge cp-badge-orange">
                        <i class="fas fa-award"></i> ISO 9001:2015 Certified IT Company &bull; Since 2019
                    </span>

                    <h1 class="cp-hero-h1">
                        Turning Your Ideas Into <span>Powerful Digital Solutions</span>
                    </h1>

                    <p class="cp-hero-p">
                        From websites and mobile applications to custom software and enterprise solutions, DigiCoders helps businesses build, grow and transform digitally.
                    </p>

                    <ul class="cp-hero-highlights">
                        <li><i class="fas fa-check-circle"></i> Custom Software, ERP, CRM &amp; Business Automation</li>
                        <li><i class="fas fa-check-circle"></i> High-Converting Websites &amp; E-commerce Platforms</li>
                        <li><i class="fas fa-check-circle"></i> Android, iOS &amp; Flutter Mobile App Development</li>
                    </ul>

                    <div class="d-flex flex-wrap align-items-center" style="gap: 12px;">
                        <button type="button" data-toggle="modal" data-target="#exampleModal" class="cp-btn cp-btn-orange">
                            <i class="fas fa-paper-plane"></i> Discuss Your Project
                        </button>
                        <a href="<?= base_url('Home/OurProjects') ?>" class="cp-btn cp-btn-blue">
                            <i class="fas fa-briefcase"></i> Explore Our Work
                        </a>
                        <a href="https://wa.me/919198483820?text=Hello%20DigiCoders,%20I%20would%20like%20to%20discuss%20a%20project."
                            target="_blank" rel="noopener noreferrer" class="cp-btn cp-btn-green">
                            <i class="fab fa-whatsapp"></i> WhatsApp
                        </a>
                    </div>

                    <div class="cp-hero-trust-strip">
                        <div class="cp-trust-chip">
                            <i class="fas fa-calendar-check" style="color: #006DAB;"></i> Est. 14 Feb 2019
                        </div>
                        <div class="cp-trust-chip">
                            <i class="fas fa-check-circle" style="color: #00964C;"></i> 1300+ Projects
                        </div>
                        <div class="cp-trust-chip">
                            <i class="fas fa-users" style="color: #E76028;"></i> 1200+ Clients
                        </div>
                        <div class="cp-trust-chip">
                            <i class="fas fa-code" style="color: #006DAB;"></i> 11+ Yrs Team Exp.
                        </div>
                    </div>
                </div>

                <div class="col-lg-6 col-md-12">
                    <div class="cp-hero-panel">
                        <div class="cp-hero-panel-top">
                            <img src="<?= base_url('public/assets/images/DigiCoders Technologies Logo.jpg') ?>"
                                alt="DigiCoders Technologies Pvt. Ltd." style="height: 36px; width: auto;">
                            <span style="background: #ecfdf5; color: #00964C; border: 1px solid #a7f3d0; font-size: 11.5px; font-weight: 700; padding: 4px 12px; border-radius: 30px;">
                                <i class="fas fa-shield-alt mr-1"></i> Full-Stack IT Partner
                            </span>
                        </div>

                        <div class="cp-hero-visual-img" style="padding: 16px; background: linear-gradient(135deg, #f8fafc 0%, #eff6ff 100%);">
                            <svg viewBox="0 0 460 190" width="100%" style="height: auto; display: block;" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="DigiCoders Full-Stack Engineering Architecture">
                                <defs>
                                    <linearGradient id="cpHeroCardGrad" x1="0" y1="0" x2="1" y2="1">
                                        <stop offset="0%" stop-color="#006DAB"/>
                                        <stop offset="100%" stop-color="#0f172a"/>
                                    </linearGradient>
                                </defs>
                                <!-- Browser / Code Window -->
                                <rect x="8" y="8" width="278" height="174" rx="12" fill="#ffffff" stroke="#cbd5e1" stroke-width="1.5"/>
                                <rect x="8" y="8" width="278" height="28" rx="12" fill="#f1f5f9"/>
                                <circle cx="24" cy="22" r="4" fill="#E76028"/>
                                <circle cx="38" cy="22" r="4" fill="#f59e0b"/>
                                <circle cx="52" cy="22" r="4" fill="#00964C"/>
                                <rect x="74" y="17" width="120" height="10" rx="5" fill="#e2e8f0"/>
                                <!-- Code & Metric Bars -->
                                <rect x="24" y="48" width="90" height="10" rx="4" fill="#006DAB" fill-opacity="0.16"/>
                                <rect x="24" y="65" width="170" height="8" rx="4" fill="#e2e8f0"/>
                                <rect x="24" y="79" width="135" height="8" rx="4" fill="#e2e8f0"/>
                                <!-- Mini Stat Cards inside SVG -->
                                <rect x="24" y="102" width="114" height="64" rx="8" fill="#f8fafc" stroke="#e2e8f0"/>
                                <text x="36" y="128" font-family="Poppins, sans-serif" font-size="16" font-weight="800" fill="#006DAB">1300+</text>
                                <text x="36" y="148" font-family="Poppins, sans-serif" font-size="10" font-weight="600" fill="#64748b">Projects Delivered</text>
                                <rect x="150" y="102" width="120" height="64" rx="8" fill="#ecfdf5" stroke="#a7f3d0"/>
                                <text x="162" y="128" font-family="Poppins, sans-serif" font-size="16" font-weight="800" fill="#00964C">1200+</text>
                                <text x="162" y="148" font-family="Poppins, sans-serif" font-size="10" font-weight="600" fill="#046a38">Happy Clients</text>
                                <!-- Mobile Device Card -->
                                <rect x="304" y="16" width="144" height="166" rx="16" fill="url(#cpHeroCardGrad)"/>
                                <rect x="352" y="25" width="48" height="4" rx="2" fill="rgba(255,255,255,0.35)"/>
                                <rect x="318" y="40" width="116" height="46" rx="8" fill="rgba(255,255,255,0.12)"/>
                                <circle cx="336" cy="63" r="10" fill="#E76028"/>
                                <rect x="354" y="54" width="66" height="7" rx="3" fill="#ffffff"/>
                                <rect x="354" y="66" width="46" height="6" rx="3" fill="rgba(255,255,255,0.65)"/>
                                <!-- Growth Chart Line -->
                                <rect x="318" y="96" width="116" height="52" rx="8" fill="rgba(255,255,255,0.08)"/>
                                <polyline points="328,136 350,124 372,128 396,110 422,104" fill="none" stroke="#34d399" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                                <circle cx="422" cy="104" r="3.5" fill="#E76028"/>
                                <rect x="318" y="156" width="116" height="14" rx="7" fill="#00964C"/>
                                <text x="342" y="166" font-family="Poppins, sans-serif" font-size="8.5" font-weight="700" fill="#ffffff">99.9% Reliable</text>
                            </svg>
                        </div>

                        <div class="cp-hero-cap-grid">
                            <div class="cp-hero-cap-box">
                                <div class="cp-hero-cap-ico" style="background: #eff6ff; color: #006DAB;">
                                    <i class="fas fa-globe"></i>
                                </div>
                                <div>
                                    <strong>Web Platforms</strong>
                                    <span>Business &amp; E-commerce</span>
                                </div>
                            </div>
                            <div class="cp-hero-cap-box">
                                <div class="cp-hero-cap-ico" style="background: #fff4ed; color: #E76028;">
                                    <i class="fas fa-laptop-code"></i>
                                </div>
                                <div>
                                    <strong>Custom Software</strong>
                                    <span>ERP, CRM &amp; HRMS</span>
                                </div>
                            </div>
                            <div class="cp-hero-cap-box">
                                <div class="cp-hero-cap-ico" style="background: #ecfdf5; color: #00964C;">
                                    <i class="fas fa-mobile-alt"></i>
                                </div>
                                <div>
                                    <strong>Mobile Apps</strong>
                                    <span>Android, iOS &amp; Flutter</span>
                                </div>
                            </div>
                            <div class="cp-hero-cap-box">
                                <div class="cp-hero-cap-ico" style="background: #eff6ff; color: #006DAB;">
                                    <i class="fas fa-headset"></i>
                                </div>
                                <div>
                                    <strong>Dedicated Support</strong>
                                    <span>Lucknow, Kanpur, GKP</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 3. COMPANY EXPERIENCE & STATISTICS -->
    <section class="cp-section cp-section-light" style="padding: 52px 0;">
        <div class="container">
            <div class="row">
                <div class="col-lg-3 col-md-6 col-6 mb-4 mb-lg-0">
                    <div class="cp-stat-card">
                        <div class="cp-stat-icon" style="background: #fff4ed; color: #E76028;">
                            <i class="fas fa-building"></i>
                        </div>
                        <div class="cp-stat-num"><span class="cp-counter" data-target="8">8</span>+</div>
                        <p class="cp-stat-label">Years Company Experience</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 col-6 mb-4 mb-lg-0">
                    <div class="cp-stat-card">
                        <div class="cp-stat-icon" style="background: #eff6ff; color: #006DAB;">
                            <i class="fas fa-user-tie"></i>
                        </div>
                        <div class="cp-stat-num"><span class="cp-counter" data-target="11">11</span>+</div>
                        <p class="cp-stat-label">Years Team Experience</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 col-6">
                    <div class="cp-stat-card">
                        <div class="cp-stat-icon" style="background: #ecfdf5; color: #00964C;">
                            <i class="fas fa-laptop-code"></i>
                        </div>
                        <div class="cp-stat-num"><span class="cp-counter" data-target="1300">1300</span>+</div>
                        <p class="cp-stat-label">Total Projects Completed</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 col-6">
                    <div class="cp-stat-card">
                        <div class="cp-stat-icon" style="background: #fff4ed; color: #E76028;">
                            <i class="fas fa-handshake"></i>
                        </div>
                        <div class="cp-stat-num"><span class="cp-counter" data-target="1200">1200</span>+</div>
                        <p class="cp-stat-label">Happy Clients Served</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 4. COMPANY OVERVIEW – ABOUT DIGICODERS -->
    <section id="about-section" class="cp-section bg-white">
        <div class="container">
            <div class="row align-items-stretch">
                <div class="col-lg-7 col-md-12 mb-4 mb-lg-0 pr-lg-4">
                    <span class="cp-badge cp-badge-blue">
                        <i class="fas fa-info-circle"></i> About DigiCoders Technologies Pvt. Ltd.
                    </span>
                    <h2 class="cp-sec-title">
                        Building Reliable Digital Products <span class="txt-blue">Since 2019</span>
                    </h2>
                    <p style="font-size: 15px; color: #475569; line-height: 1.75; margin-bottom: 14px;">
                        Incorporated on <strong>14 February 2019</strong> (CIN: U72900UP2019PTC113696), <strong>DigiCoders Technologies Private Limited</strong> is an ISO 9001:2015 certified software, website, and mobile application development company headquartered in Lucknow, with offices in Kanpur, Gorakhpur, and an international presence in Qatar.
                    </p>
                    <p style="font-size: 15px; color: #475569; line-height: 1.75; margin-bottom: 20px;">
                        With <strong>8+ years of company experience</strong> and a core engineering team bringing <strong>11+ years of industry expertise</strong>, we have delivered more than <strong>1300+ projects</strong> for <strong>1200+ clients</strong> across startups, SMEs, educational institutions, healthcare providers, and growing enterprises.
                    </p>

                    <div class="row mb-4">
                        <div class="col-sm-6 mb-2">
                            <div style="display: flex; align-items: center; gap: 10px; font-size: 14px; font-weight: 600; color: #0f172a;">
                                <i class="fas fa-check-circle" style="color: #00964C;"></i> Custom-Engineered Solutions
                            </div>
                        </div>
                        <div class="col-sm-6 mb-2">
                            <div style="display: flex; align-items: center; gap: 10px; font-size: 14px; font-weight: 600; color: #0f172a;">
                                <i class="fas fa-check-circle" style="color: #00964C;"></i> Transparent Process &amp; Delivery
                            </div>
                        </div>
                        <div class="col-sm-6 mb-2">
                            <div style="display: flex; align-items: center; gap: 10px; font-size: 14px; font-weight: 600; color: #0f172a;">
                                <i class="fas fa-check-circle" style="color: #00964C;"></i> Dedicated Technical Support
                            </div>
                        </div>
                        <div class="col-sm-6 mb-2">
                            <div style="display: flex; align-items: center; gap: 10px; font-size: 14px; font-weight: 600; color: #0f172a;">
                                <i class="fas fa-check-circle" style="color: #00964C;"></i> MCA, MSME &amp; Startup India Recognized
                            </div>
                        </div>
                    </div>

                    <div class="d-flex flex-wrap" style="gap: 12px;">
                        <a href="#enquiry-section" class="cp-btn cp-btn-orange">
                            Talk to Our Experts <i class="fas fa-arrow-right"></i>
                        </a>
                        <a href="<?= base_url('Home/AboutDigiCoders') ?>" class="cp-btn cp-btn-outline">
                            Read Full Company Profile
                        </a>
                    </div>
                </div>

                <div class="col-lg-5 col-md-12">
                    <div class="cp-about-glance">
                        <h4 style="font-size: 18px; font-weight: 800; color: #0f172a; margin-bottom: 14px;">
                            <i class="fas fa-building mr-2" style="color: #006DAB;"></i> DigiCoders At A Glance
                        </h4>
                        <div class="cp-glance-row">
                            <div class="cp-glance-ico" style="color: #006DAB;"><i class="fas fa-certificate"></i></div>
                            <div>
                                <strong style="display: block; font-size: 13.5px; color: #0f172a;">Registered Private Limited Company</strong>
                                <span style="font-size: 12.5px; color: #475569;">CIN: U72900UP2019PTC113696 &bull; Est. 14 Feb 2019</span>
                            </div>
                        </div>
                        <div class="cp-glance-row">
                            <div class="cp-glance-ico" style="color: #E76028;"><i class="fas fa-map-marked-alt"></i></div>
                            <div>
                                <strong style="display: block; font-size: 13.5px; color: #0f172a;">Multi-Branch Presence</strong>
                                <span style="font-size: 12.5px; color: #475569;">Lucknow (HQ), Kanpur, Gorakhpur &amp; Qatar Branch</span>
                            </div>
                        </div>
                        <div class="cp-glance-row">
                            <div class="cp-glance-ico" style="color: #00964C;"><i class="fas fa-laptop-code"></i></div>
                            <div>
                                <strong style="display: block; font-size: 13.5px; color: #0f172a;">Core Focus Areas</strong>
                                <span style="font-size: 12.5px; color: #475569;">Websites, Custom Software, ERP/CRM, Mobile Apps &amp; Digital Marketing</span>
                            </div>
                        </div>
                        <div class="cp-glance-row">
                            <div class="cp-glance-ico" style="color: #006DAB;"><i class="fas fa-handshake"></i></div>
                            <div>
                                <strong style="display: block; font-size: 13.5px; color: #0f172a;">Client-First Approach</strong>
                                <span style="font-size: 12.5px; color: #475569;">Tailored requirement analysis, timely delivery &amp; long-term support</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 5. OUR 9 BEST PROJECTS – PORTFOLIO SHOWCASE -->
    <section id="projects-section" class="cp-section cp-section-light">
        <div class="container">
            <div class="text-center mb-4">
                <span class="cp-badge cp-badge-orange">
                    <i class="fas fa-star"></i> Featured Portfolio
                </span>
                <h2 class="cp-sec-title">
                    Our <span class="txt-orange">Best</span> Real-World Projects
                </h2>
                <p class="cp-sec-sub">
                    Explore real software systems, websites, and mobile applications built by our engineering team for active businesses and organizations.
                </p>
            </div>

            <!-- Interactive Category Filter -->
            <div class="text-center">
                <div class="cp-filter-pills">
                    <button type="button" class="cp-filter-btn active" data-filter="all">All Projects (<?= !empty($best_projects) ? count($best_projects) : 0 ?>)</button>
                    <button type="button" class="cp-filter-btn" data-filter="software">Software</button>
                    <button type="button" class="cp-filter-btn" data-filter="website">Websites</button>
                    <button type="button" class="cp-filter-btn" data-filter="mobile">Mobile Apps</button>
                </div>
            </div>

            <div class="row" id="cp-projects-grid">
                <?php if (!empty($best_projects)): foreach ($best_projects as $proj):
                    $ptype_raw = !empty($proj->type) ? $proj->type : 'Website';
                    $ptype_lower = strtolower($ptype_raw);
                    $filter_key = (strpos($ptype_lower, 'mobile') !== false || strpos($ptype_lower, 'app') !== false) ? 'mobile' : (strpos($ptype_lower, 'software') !== false ? 'software' : 'website');
                    $has_live_url = !empty($proj->url) && filter_var($proj->url, FILTER_VALIDATE_URL) && (!isset($proj->link_status) || $proj->link_status !== 'false');

                    if (!empty($proj->summary_desc)) {
                        $desc = $proj->summary_desc;
                    } elseif ($filter_key === 'software') {
                        $desc = 'Custom web-based management & operational software tailored for streamlined workflow, reporting, and role-based access.';
                    } elseif ($filter_key === 'mobile') {
                        $desc = 'Production Android mobile application built with clean UI, real-time API integration, and smooth performance.';
                    } else {
                        $desc = 'Modern responsive business website designed for fast loading, clean brand presentation, and lead conversion.';
                    }
                ?>
                    <div class="col-lg-4 col-md-6 col-12 mb-4 cp-proj-item" data-category="<?= $filter_key ?>">
                        <div class="cp-project-card">
                            <div class="cp-project-thumb">
                                <img src="<?= base_url('public/uploads/projects/' . $proj->image) ?>"
                                    alt="<?= htmlspecialchars($proj->title) ?>" loading="lazy">
                                <span class="cp-project-cat"><?= htmlspecialchars($ptype_raw) ?></span>
                            </div>
                            <div class="cp-project-body">
                                <h3 class="cp-project-title"><?= htmlspecialchars($proj->title) ?></h3>
                                <p class="cp-project-desc"><?= htmlspecialchars($desc) ?></p>

                                <?php if (!empty($proj->tags)): ?>
                                    <div class="cp-project-tech">
                                        <?php foreach (array_slice(array_filter(array_map('trim', explode(',', $proj->tags))), 0, 4) as $tag): ?>
                                            <span class="cp-tech-tag"><?= htmlspecialchars($tag) ?></span>
                                        <?php endforeach; ?>
                                    </div>
                                <?php endif; ?>

                                <div class="cp-project-footer">
                                    <?php if ($has_live_url): ?>
                                        <a href="<?= htmlspecialchars($proj->url) ?>" target="_blank" rel="noopener noreferrer"
                                            class="cp-btn cp-btn-sm cp-btn-green">
                                            <i class="fas fa-external-link-alt"></i> Live Project
                                        </a>
                                    <?php else: ?>
                                        <span style="font-size: 12px; font-weight: 600; color: #64748b;">
                                            <i class="fas fa-lock mr-1"></i> Enterprise Solution
                                        </span>
                                    <?php endif; ?>

                                    <button type="button" data-toggle="modal" data-target="#exampleModal"
                                        class="cp-btn cp-btn-sm cp-btn-outline">
                                        Enquire Similar
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; endif; ?>
            </div>

            <div class="text-center mt-3">
                <a href="<?= base_url('Home/OurProjects') ?>" class="cp-btn cp-btn-blue">
                    View All Projects Portfolio <i class="fas fa-arrow-right"></i>
                </a>
            </div>
        </div>
    </section>

    <!-- 6. WHAT WE DEVELOP – OUR DEVELOPMENT CAPABILITIES -->
    <section id="capabilities-section" class="cp-section bg-white">
        <div class="container">
            <div class="text-center mb-5">
                <span class="cp-badge cp-badge-blue">
                    <i class="fas fa-layer-group"></i> Core Capabilities
                </span>
                <h2 class="cp-sec-title">
                    What We <span class="txt-blue">Develop</span>
                </h2>
                <p class="cp-sec-sub">
                    End-to-end engineering across web platforms, enterprise software, mobile apps, and backend integrations.
                </p>
            </div>

            <div class="row">
                <div class="col-lg-3 col-md-6 col-12 mb-4">
                    <div class="cp-card">
                        <div class="cp-icon-box" style="background: #eff6ff; color: #006DAB;">
                            <i class="fas fa-globe"></i>
                        </div>
                        <h4 style="font-size: 18px; font-weight: 800; color: #0f172a;">Website Development</h4>
                        <ul class="cp-cap-list">
                            <li><i class="fas fa-check"></i> Business Websites</li>
                            <li><i class="fas fa-check"></i> Corporate Websites</li>
                            <li><i class="fas fa-check"></i> E-commerce Websites</li>
                            <li><i class="fas fa-check"></i> Custom Web Applications</li>
                            <li><i class="fas fa-check"></i> Dynamic Websites</li>
                        </ul>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6 col-12 mb-4">
                    <div class="cp-card">
                        <div class="cp-icon-box" style="background: #fff4ed; color: #E76028;">
                            <i class="fas fa-laptop-code"></i>
                        </div>
                        <h4 style="font-size: 18px; font-weight: 800; color: #0f172a;">Software Development</h4>
                        <ul class="cp-cap-list">
                            <li><i class="fas fa-check"></i> School Management Software</li>
                            <li><i class="fas fa-check"></i> HRMS Software</li>
                            <li><i class="fas fa-check"></i> CRM Software</li>
                            <li><i class="fas fa-check"></i> ERP Software</li>
                            <li><i class="fas fa-check"></i> Custom Business Software</li>
                            <li><i class="fas fa-check"></i> Fee &amp; Lead Management Software</li>
                        </ul>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6 col-12 mb-4">
                    <div class="cp-card">
                        <div class="cp-icon-box" style="background: #ecfdf5; color: #00964C;">
                            <i class="fas fa-mobile-alt"></i>
                        </div>
                        <h4 style="font-size: 18px; font-weight: 800; color: #0f172a;">Mobile App Development</h4>
                        <ul class="cp-cap-list">
                            <li><i class="fas fa-check"></i> Android Applications</li>
                            <li><i class="fas fa-check"></i> Business Applications</li>
                            <li><i class="fas fa-check"></i> E-commerce Apps</li>
                            <li><i class="fas fa-check"></i> Delivery Applications</li>
                            <li><i class="fas fa-check"></i> Custom Mobile Apps</li>
                        </ul>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6 col-12 mb-4">
                    <div class="cp-card">
                        <div class="cp-icon-box" style="background: #eff6ff; color: #006DAB;">
                            <i class="fas fa-cogs"></i>
                        </div>
                        <h4 style="font-size: 18px; font-weight: 800; color: #0f172a;">Other Capabilities</h4>
                        <ul class="cp-cap-list">
                            <li><i class="fas fa-check"></i> API Development &amp; Integration</li>
                            <li><i class="fas fa-check"></i> Backend Development</li>
                            <li><i class="fas fa-check"></i> Database Design</li>
                            <li><i class="fas fa-check"></i> Payment Gateway Integration</li>
                            <li><i class="fas fa-check"></i> Website Maintenance</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 7. OUR SERVICES -->
    <section id="services-section" class="cp-section cp-section-light">
        <div class="container">
            <div class="text-center mb-5">
                <span class="cp-badge cp-badge-green">
                    <i class="fas fa-concierge-bell"></i> Full-Spectrum IT Services
                </span>
                <h2 class="cp-sec-title">
                    Our <span class="txt-green">Services</span>
                </h2>
                <p class="cp-sec-sub">
                    Complete digital transformation, custom development, design, hosting, and growth services under one roof.
                </p>
            </div>

            <?php
            $cp_services = [
                ['Website Development', 'Fast, responsive, SEO-ready websites tailored to showcase your brand and convert visitors.', 'fas fa-globe', '#006DAB', base_url('Home/WebsiteDevelopment')],
                ['Software Development', 'Scalable custom desktop, cloud, and web applications engineered around your operations.', 'fas fa-code', '#E76028', base_url('Home/SoftwareDevelopment')],
                ['Mobile App Development', 'Intuitive Android, iOS, and Flutter apps built for high performance and user engagement.', 'fas fa-mobile-alt', '#00964C', base_url('Home/MobileApplicationDevelopment')],
                ['E-commerce Development', 'Feature-rich online stores with cart, inventory, and secure payment gateway integration.', 'fas fa-shopping-cart', '#006DAB', base_url('Home/Ecommerce_website_in_digicoder_in_lucknow')],
                ['ERP & CRM Development', 'Integrated systems for leads, sales pipelines, billing, HR, and enterprise resource planning.', 'fas fa-project-diagram', '#E76028', base_url('Home/ERPandCRMDevelopment')],
                ['Pharmacy & Medical Store Website', 'Dedicated digital storefront and ordering solutions for pharmacies and medical stores.', 'fas fa-clinic-medical', '#00964C', base_url('pharmacy-website-development-uttar-pradesh')],
                ['Digital Marketing', 'SEO, social media marketing, and paid campaign management to generate targeted leads.', 'fas fa-bullhorn', '#006DAB', base_url('Home/DigitalMarketing')],
                ['Graphics Designing', 'Brand identity, social creatives, UI layouts, banners, and marketing visual design.', 'fas fa-paint-brush', '#E76028', base_url('Home/GraphicsDesigning')],
                ['Domain & Hosting', 'Reliable domain registration, SSL, and high-uptime server hosting infrastructure.', 'fas fa-server', '#00964C', base_url('Home/DomainAndHosting')],
                ['Maintenance Services', 'Ongoing security updates, performance monitoring, backups, and technical upkeep.', 'fas fa-tools', '#006DAB', base_url('Home/MaintenanceServices')],
                ['Other IT Services', 'IT consulting, third-party integrations, custom automation, and enterprise technical support.', 'fas fa-headset', '#E76028', base_url('Home/ITServices')],
            ];
            ?>
            <div class="row">
                <?php foreach ($cp_services as $srv): ?>
                    <div class="col-lg-4 col-md-6 col-12 mb-4">
                        <a href="<?= $srv[4] ?>" class="cp-card d-block text-decoration-none">
                            <div class="d-flex align-items-start" style="gap: 14px;">
                                <div class="cp-icon-box mb-0 flex-shrink-0" style="background: rgba(0, 109, 171, 0.08); color: <?= $srv[3] ?>;">
                                    <i class="<?= $srv[2] ?>"></i>
                                </div>
                                <div>
                                    <h5 style="font-size: 16px; font-weight: 800; color: #0f172a; margin-bottom: 6px;"><?= $srv[0] ?></h5>
                                    <p style="font-size: 13.5px; color: #475569; line-height: 1.55; margin: 0;"><?= $srv[1] ?></p>
                                </div>
                            </div>
                        </a>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- 8. WHY CHOOSE DIGICODERS -->
    <section class="cp-section bg-white">
        <div class="container">
            <div class="text-center mb-5">
                <span class="cp-badge cp-badge-orange">
                    <i class="fas fa-thumbs-up"></i> Why DigiCoders
                </span>
                <h2 class="cp-sec-title">
                    Why Businesses Choose <span class="txt-orange">DigiCoders</span>
                </h2>
                <p class="cp-sec-sub">
                    Practical engineering, transparent communication, and dependable post-launch support focused on real business outcomes.
                </p>
            </div>

            <div class="row">
                <?php
                $strengths = [
                    ['Experienced Development Team', 'Engineers bringing 11+ years of combined technical expertise across domains.', 'fas fa-users-cog', '#006DAB'],
                    ['Custom-Built Solutions', 'Every website, app, and software system is built around your exact workflow.', 'fas fa-sliders-h', '#E76028'],
                    ['Modern Technology Stack', 'Built with proven frameworks including Laravel, React, Flutter, Node.js, and PHP.', 'fas fa-layer-group', '#00964C'],
                    ['Business-Focused Development', 'Conversion-ready UX and practical features aligned with your growth goals.', 'fas fa-chart-line', '#006DAB'],
                    ['Responsive Design', 'Clean layouts tested across desktop, laptop, tablet, and mobile screens.', 'fas fa-desktop', '#E76028'],
                    ['Scalable Solutions', 'Clean database and modular architecture ready to grow as your user base expands.', 'fas fa-expand-arrows-alt', '#00964C'],
                    ['Reliable Technical Support', 'Responsive assistance for updates, bug fixes, training, and ongoing maintenance.', 'fas fa-life-ring', '#006DAB'],
                    ['Complete Development Services', 'Design, development, hosting, deployment, and digital marketing under one roof.', 'fas fa-check-double', '#E76028'],
                ];
                foreach ($strengths as $st): ?>
                    <div class="col-lg-3 col-md-6 col-12 mb-4">
                        <div class="cp-card">
                            <div class="cp-icon-box" style="background: #f8fafc; border: 1px solid #e2e8f0; color: <?= $st[3] ?>;">
                                <i class="<?= $st[2] ?>"></i>
                            </div>
                            <h5 style="font-size: 15.5px; font-weight: 800; color: #0f172a; margin-bottom: 8px;"><?= $st[0] ?></h5>
                            <p style="font-size: 13px; color: #475569; line-height: 1.6; margin: 0;"><?= $st[1] ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- 9. OUR TECHNOLOGY STACK -->
    <section id="tech-stack-section" class="cp-section cp-section-light">
        <div class="container">
            <div class="text-center mb-5">
                <span class="cp-badge cp-badge-blue">
                    <i class="fas fa-microchip"></i> Engineering Stack
                </span>
                <h2 class="cp-sec-title">
                    Our <span class="txt-blue">Technology Stack</span>
                </h2>
                <p class="cp-sec-sub">
                    Proven, modern technologies used by our developers to build fast, secure, and maintainable digital products.
                </p>
            </div>

            <div class="row">
                <div class="col-lg-4 col-md-6 col-12 mb-4">
                    <div class="cp-tech-group">
                        <div class="cp-tech-group-title"><i class="fas fa-palette mr-2" style="color: #E76028;"></i> Frontend &amp; UI/UX</div>
                        <div class="cp-tech-items">
                            <span class="cp-tech-pill"><img src="<?= base_url('public/assets/images/tech_logo/27.jpg') ?>" alt="React" loading="lazy"> React</span>
                            <span class="cp-tech-pill"><img src="<?= base_url('public/assets/images/tech_logo/50.jpg') ?>" alt="UI/UX Design" loading="lazy"> UI/UX Design</span>
                            <span class="cp-tech-pill"><img src="<?= base_url('public/assets/images/tech_logo/31.jpg') ?>" alt="MERN Stack" loading="lazy"> MERN Stack</span>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 col-12 mb-4">
                    <div class="cp-tech-group">
                        <div class="cp-tech-group-title"><i class="fas fa-server mr-2" style="color: #006DAB;"></i> Backend Technologies</div>
                        <div class="cp-tech-items">
                            <span class="cp-tech-pill"><img src="<?= base_url('public/assets/images/tech_logo/40.jpg') ?>" alt="PHP" loading="lazy"> PHP</span>
                            <span class="cp-tech-pill"><img src="<?= base_url('public/assets/images/tech_logo/30.jpg') ?>" alt="Laravel" loading="lazy"> Laravel</span>
                            <span class="cp-tech-pill"><img src="<?= base_url('public/assets/images/tech_logo/15.jpg') ?>" alt="CodeIgniter" loading="lazy"> CodeIgniter</span>
                            <span class="cp-tech-pill"><img src="<?= base_url('public/assets/images/tech_logo/51.jpg') ?>" alt="Node.js" loading="lazy"> Node.js</span>
                            <span class="cp-tech-pill"><img src="<?= base_url('public/assets/images/tech_logo/22.jpg') ?>" alt="Express JS" loading="lazy"> Express JS</span>
                            <span class="cp-tech-pill"><img src="<?= base_url('public/assets/images/tech_logo/20.jpg') ?>" alt="Python" loading="lazy"> Python</span>
                            <span class="cp-tech-pill"><img src="<?= base_url('public/assets/images/tech_logo/28.jpg') ?>" alt="Java" loading="lazy"> Java</span>
                            <span class="cp-tech-pill"><img src="<?= base_url('public/assets/images/tech_logo/2.jpg') ?>" alt="ASP.NET" loading="lazy"> ASP.NET</span>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-12 col-12 mb-4">
                    <div class="cp-tech-group">
                        <div class="cp-tech-group-title"><i class="fas fa-database mr-2" style="color: #00964C;"></i> Databases, Mobile &amp; CMS</div>
                        <div class="cp-tech-items">
                            <span class="cp-tech-pill"><img src="<?= base_url('public/assets/images/tech_logo/35.jpg') ?>" alt="MySQL" loading="lazy"> MySQL</span>
                            <span class="cp-tech-pill"><img src="<?= base_url('public/assets/images/tech_logo/41.jpg') ?>" alt="PostgreSQL" loading="lazy"> PostgreSQL</span>
                            <span class="cp-tech-pill"><img src="<?= base_url('public/assets/images/tech_logo/33.jpg') ?>" alt="MongoDB" loading="lazy"> MongoDB</span>
                            <span class="cp-tech-pill"><img src="<?= base_url('public/assets/images/tech_logo/25.jpg') ?>" alt="Flutter" loading="lazy"> Flutter</span>
                            <span class="cp-tech-pill"><img src="<?= base_url('public/assets/images/tech_logo/7.jpg') ?>" alt="Android" loading="lazy"> Android</span>
                            <span class="cp-tech-pill"><img src="<?= base_url('public/assets/images/tech_logo/1.jpg') ?>" alt="WordPress" loading="lazy"> WordPress</span>
                            <span class="cp-tech-pill"><img src="<?= base_url('public/assets/images/tech_logo/46.jpg') ?>" alt="Shopify" loading="lazy"> Shopify</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 10. OUR DEVELOPMENT PROCESS -->
    <section id="process-section" class="cp-section bg-white">
        <div class="container">
            <div class="text-center mb-5">
                <span class="cp-badge cp-badge-green">
                    <i class="fas fa-tasks"></i> Structured Workflow
                </span>
                <h2 class="cp-sec-title">
                    Our Development <span class="txt-green">Process</span>
                </h2>
                <p class="cp-sec-sub">
                    A transparent 7-step execution cycle from initial requirement discussion to deployment and long-term support.
                </p>
            </div>

            <div class="cp-process-grid">
                <?php
                $steps = [
                    ['01', 'Requirement Discussion', 'Understanding business goals, users, and project scope.'],
                    ['02', 'Planning & Analysis', 'Defining architecture, milestones, and timelines.'],
                    ['03', 'UI/UX Design', 'Designing intuitive, mobile-friendly user interfaces.'],
                    ['04', 'Development', 'Clean frontend, backend, database, and API engineering.'],
                    ['05', 'Testing & Quality Check', 'Functional, responsive, and security verification.'],
                    ['06', 'Deployment', 'Smooth server launch, domain setup, and store publishing.'],
                    ['07', 'Support & Maintenance', 'Dedicated monitoring, updates, and technical assistance.'],
                ];
                foreach ($steps as $st): ?>
                    <div class="cp-step-card">
                        <div class="cp-step-num"><?= $st[0] ?></div>
                        <h6 style="font-size: 14px; font-weight: 800; color: #0f172a; margin-bottom: 6px;"><?= $st[1] ?></h6>
                        <p style="font-size: 12.5px; color: #475569; line-height: 1.5; margin: 0;"><?= $st[2] ?></p>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- 11. INDUSTRIES WE SERVE -->
    <section class="cp-section cp-section-light" style="padding: 58px 0;">
        <div class="container">
            <div class="text-center mb-4">
                <span class="cp-badge cp-badge-orange">
                    <i class="fas fa-briefcase"></i> Domain Experience
                </span>
                <h2 class="cp-sec-title">
                    Industries We <span class="txt-orange">Serve</span>
                </h2>
            </div>

            <div class="row justify-content-center">
                <?php
                $industries = [
                    ['Education', 'fas fa-graduation-cap'],
                    ['Healthcare & Pharmacy', 'fas fa-heartbeat'],
                    ['E-commerce', 'fas fa-shopping-bag'],
                    ['Retail & Business', 'fas fa-store'],
                    ['Logistics & Delivery', 'fas fa-truck'],
                    ['Travel & Cab Booking', 'fas fa-taxi'],
                    ['Corporate Organizations', 'fas fa-building'],
                ];
                foreach ($industries as $ind): ?>
                    <div class="col-lg col-md-4 col-6 mb-3">
                        <div class="cp-industry-pill">
                            <i class="<?= $ind[1] ?>"></i>
                            <div style="font-size: 13px; font-weight: 700; color: #0f172a;"><?= $ind[0] ?></div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- 12. CONTACT & LEAD GENERATION SECTION -->
    <section id="enquiry-section" class="cp-section bg-white" style="padding: 48px 0;">
        <div class="container">
            <div class="text-center mb-4">
                <span class="cp-badge cp-badge-blue">
                    <i class="fas fa-comments"></i> Start Your Project
                </span>
                <h2 class="cp-sec-title" style="margin-bottom: 8px;">
                    Let&apos;s Build Something <span class="txt-blue">Great Together</span>
                </h2>
                <p class="cp-sec-sub">
                    Have an idea or business requirement? Tell us about your project and our team will connect with you.
                </p>
            </div>

            <div class="row align-items-stretch">
                <!-- Enquiry Form (Narrower Left Card: col-lg-5) -->
                <div class="col-lg-5 col-md-12 mb-4 mb-lg-0">
                    <div class="cp-enquiry-card d-flex flex-column justify-content-between h-100" style="padding: 24px;">
                        <div>
                            <div class="d-flex align-items-center justify-content-between flex-wrap mb-2" style="gap: 8px;">
                                <span style="display: inline-flex; align-items: center; gap: 6px; background: #eff6ff; color: #006DAB; border: 1px solid #bfdbfe; padding: 4px 10px; border-radius: 30px; font-size: 11px; font-weight: 700;">
                                    <i class="fas fa-headset"></i> Quick Inquiry
                                </span>
                                <span style="font-size: 11.5px; font-weight: 600; color: #00964C;">
                                    <i class="fas fa-shield-alt mr-1"></i> Zero Spam
                                </span>
                            </div>

                            <h4 style="font-size: 20px; font-weight: 800; color: #0f172a; margin-bottom: 4px;">
                                Request a Quick Callback
                            </h4>
                            <p style="font-size: 13px; color: #475569; line-height: 1.5; margin-bottom: 16px;">
                                Enter your name and 10-digit mobile number to get a callback.
                            </p>

                            <form id="cpEnquiryForm" method="post" action="<?= base_url('Home/SubmitForm/companyProfileEnquiry') ?>">
                                <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                                <div class="mb-3">
                                    <label style="font-size: 12.5px; font-weight: 700; color: #0f172a; margin-bottom: 5px;">Full Name <span class="text-danger">*</span></label>
                                    <div style="position: relative;">
                                        <i class="fas fa-user" style="position: absolute; left: 13px; top: 50%; transform: translateY(-50%); color: #006DAB; font-size: 13px; pointer-events: none;"></i>
                                        <input type="text" name="Name" id="cp_name" class="cp-form-control" style="padding-left: 36px; height: 42px;" placeholder="Enter your full name" required>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label style="font-size: 12.5px; font-weight: 700; color: #0f172a; margin-bottom: 5px;">Mobile Number <span class="text-danger">*</span></label>
                                    <div style="position: relative;">
                                        <i class="fas fa-phone-alt" style="position: absolute; left: 13px; top: 50%; transform: translateY(-50%); color: #006DAB; font-size: 13px; pointer-events: none;"></i>
                                        <input type="tel" name="Mobile" id="cp_mobile" class="cp-form-control" style="padding-left: 36px; height: 42px;" placeholder="10-digit mobile (6, 7, 8 or 9)" maxlength="10" minlength="10" pattern="[6-9][0-9]{9}" inputmode="numeric" oninput="this.value=this.value.replace(/[^0-9]/g,'').slice(0,10);" required>
                                    </div>
                                </div>

                                <div id="cpFormAlert" class="mb-2" style="display: none;"></div>

                                <button type="submit" id="cpSubmitBtn" class="cp-btn cp-btn-orange w-100" style="padding: 12px 20px; font-size: 14.5px;">
                                    <i class="fas fa-paper-plane"></i> Submit Enquiry
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Contact Info & Direct Actions (Wider Right Card: col-lg-7) -->
                <div class="col-lg-7 col-md-12">
                    <div class="cp-contact-side d-flex flex-column justify-content-between h-100" style="padding: 24px 28px;">
                        <div>
                            <div class="d-flex align-items-center justify-content-between flex-wrap mb-2" style="gap: 8px;">
                                <span style="display: inline-block; background: rgba(231, 96, 40, 0.2); color: #fdba74; font-size: 11px; font-weight: 700; padding: 4px 12px; border-radius: 30px;">
                                    Direct Consultation
                                </span>
                                <span style="font-size: 12px; color: #94a3b8;">
                                    <i class="fas fa-clock mr-1 text-info"></i> Mon - Sat: 10 AM - 7 PM
                                </span>
                            </div>

                            <h3 style="font-size: 22px; font-weight: 800; color: #ffffff; margin-bottom: 6px;">
                                Connect With DigiCoders
                            </h3>
                            <p style="font-size: 13.5px; color: #cbd5e1; line-height: 1.55; margin-bottom: 18px;">
                                Prefer a direct conversation? Call or WhatsApp our technical team to discuss your software, website, or mobile app project.
                            </p>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <div class="cp-contact-row" style="margin-bottom: 0;">
                                        <div class="cp-contact-ico"><i class="fas fa-phone-alt"></i></div>
                                        <div>
                                            <div style="font-size: 11.5px; color: #94a3b8;">Official Contact Numbers</div>
                                            <div><a href="tel:+919198483820" style="color: #ffffff; font-weight: 700; font-size: 14.5px; text-decoration: none;">+91 9198483820</a></div>
                                            <div><a href="tel:+916394296293" style="color: #ffffff; font-weight: 700; font-size: 14.5px; text-decoration: none;">+91 6394296293</a></div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <div class="cp-contact-row" style="margin-bottom: 0;">
                                        <div class="cp-contact-ico"><i class="fas fa-envelope"></i></div>
                                        <div>
                                            <div style="font-size: 11.5px; color: #94a3b8;">Official Email</div>
                                            <div><a href="mailto:info@digicoders.in" style="color: #ffffff; font-weight: 700; font-size: 14px; text-decoration: none;">info@digicoders.in</a></div>
                                            <div style="font-size: 12.5px; color: #cbd5e1;">digicoderstech@gmail.com</div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-12 mb-3">
                                    <div class="cp-contact-row" style="margin-bottom: 0;">
                                        <div class="cp-contact-ico"><i class="fas fa-map-marker-alt"></i></div>
                                        <div>
                                            <div style="font-size: 11.5px; color: #94a3b8;">Lucknow Head Office</div>
                                            <div style="font-size: 13px; color: #e2e8f0; line-height: 1.5;">
                                                2nd Floor, B-36, Sector O, Near Ram Ram Bank Chauraha, Aliganj, Lucknow, UP - 226021
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row mt-1">
                            <div class="col-sm-6 mb-2 mb-sm-0">
                                <a href="https://wa.me/919198483820?text=Hello%20DigiCoders,%20I%20want%20to%20discuss%20my%20project%20requirement."
                                    target="_blank" rel="noopener noreferrer" class="cp-btn cp-btn-green w-100" style="padding: 11px 16px;">
                                    <i class="fab fa-whatsapp"></i> WhatsApp Enquiry
                                </a>
                            </div>
                            <div class="col-sm-6">
                                <a href="tel:+919198483820" class="cp-btn cp-btn-blue w-100" style="padding: 11px 16px;">
                                    <i class="fas fa-phone-alt"></i> Direct Call Now
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <?php include('include/jslinks.php') ?>
    <?php include('include/footer.php') ?>

    <script>
        $(document).ready(function () {
            // 1. Portfolio category filtering
            $('.cp-filter-btn').on('click', function () {
                $('.cp-filter-btn').removeClass('active');
                $(this).addClass('active');
                var filter = $(this).data('filter');
                if (filter === 'all') {
                    $('.cp-proj-item').fadeIn(200);
                } else {
                    $('.cp-proj-item').each(function () {
                        if ($(this).data('category') === filter) {
                            $(this).fadeIn(200);
                        } else {
                            $(this).hide();
                        }
                    });
                }
            });

            // 2. Auto-open Quick Inquiry modal 3 seconds after page load
            setTimeout(function () {
                if (!$('#exampleModal').hasClass('show')) {
                    $('#exampleModal').modal('show');
                }
            }, 3000);

            // 3. Smooth counter animation when stats scroll into view
            var countersAnimated = false;
            function animateCounters() {
                if (countersAnimated) return;
                var firstCounter = $('.cp-counter').first();
                if (!firstCounter.length) return;
                var top = firstCounter.offset().top;
                if ($(window).scrollTop() + $(window).height() >= top) {
                    countersAnimated = true;
                    $('.cp-counter').each(function () {
                        var $this = $(this);
                        var target = parseInt($this.data('target'), 10);
                        $({ countNum: 0 }).animate({ countNum: target }, {
                            duration: 1200,
                            easing: 'swing',
                            step: function () {
                                $this.text(Math.floor(this.countNum));
                            },
                            complete: function () {
                                $this.text(target);
                            }
                        });
                    });
                }
            }
            $(window).on('scroll', animateCounters);
            animateCounters();

            // 4. AJAX Enquiry Form Submission (Name & 10-digit Mobile starting with 6,7,8,9)
            var isSubmitting = false;
            $('#cpEnquiryForm').on('submit', function (e) {
                e.preventDefault();
                if (isSubmitting) return;

                var name = $.trim($('#cp_name').val());
                var mobile = $.trim($('#cp_mobile').val()).replace(/\D+/g, '');
                var $alert = $('#cpFormAlert');
                var $btn = $('#cpSubmitBtn');

                if (!name) {
                    showFormAlert('danger', 'Please enter your Full Name.');
                    return;
                }
                if (!/^[6-9]\d{9}$/.test(mobile)) {
                    showFormAlert('danger', 'Please enter a valid 10-digit Mobile Number starting with 6, 7, 8, or 9.');
                    return;
                }

                isSubmitting = true;
                $btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Submitting...');
                $alert.hide();

                $.ajax({
                    url: '<?= parse_url(base_url("Home/SubmitForm/companyProfileEnquiry"), PHP_URL_PATH); ?>',
                    type: 'POST',
                    data: $(this).serialize(),
                    dataType: 'json',
                    success: function (res) {
                        isSubmitting = false;
                        $btn.prop('disabled', false).html('<i class="fas fa-paper-plane"></i> Submit Enquiry');
                        if (res && res.status === 'success') {
                            showFormAlert('success', res.msg);
                            $('#cpEnquiryForm')[0].reset();
                            if (typeof Swal !== 'undefined') {
                                Swal.fire('Thank You!', res.msg, 'success');
                            }
                        } else {
                            showFormAlert('danger', (res && res.msg) ? res.msg : 'Unable to submit your enquiry. Please try again.');
                        }
                    },
                    error: function () {
                        isSubmitting = false;
                        $btn.prop('disabled', false).html('<i class="fas fa-paper-plane"></i> Submit Enquiry');
                        showFormAlert('danger', 'Network error occurred. Please call or WhatsApp +91 9198483820.');
                    }
                });
            });

            function showFormAlert(type, msg) {
                var cls = type === 'success' ? 'alert alert-success' : 'alert alert-danger';
                $('#cpFormAlert').removeClass().addClass(cls + ' mb-3').text(msg).fadeIn(200);
            }
        });
    </script>
</body>

</html>
