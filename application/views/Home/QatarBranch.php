<!DOCTYPE html>
<html lang="en">

<head>
    <title>Qatar Branch | Software, Web &amp; Mobile App Development - DigiCoders Technologies</title>
    <meta name="description"
        content="DigiCoders Technologies Qatar Branch delivers custom software development, website development, mobile app development, digital marketing, and IT consulting for businesses across Qatar.">
    <meta name="keywords"
        content="DigiCoders Qatar, Software Development Company in Qatar, Web Development Qatar, Mobile App Development Qatar, Digital Marketing Qatar, IT Consulting Qatar">
    <link rel="canonical" href="<?= base_url('Home/QatarBranch') ?>" />
    <?php include('include/headerlinks.php') ?>

    <style>
        body {
            font-family: 'Poppins', sans-serif !important;
            color: #334155;
            background-color: #ffffff;
        }

        .qatar-hero-sec {
            position: relative;
            background: linear-gradient(135deg, #f8fafc 0%, #f0fdf4 48%, #e6f7ec 100%);
            padding: 55px 0 50px 0;
            min-height: 540px;
            overflow: hidden;
            display: flex;
            align-items: center;
        }

        .qatar-hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: #ecfdf5;
            border: 1px solid #a7f3d0;
            color: #046a38;
            padding: 6px 14px;
            border-radius: 30px;
            font-size: 12.5px;
            font-weight: 700;
            margin-bottom: 16px;
        }

        .qatar-hero-title {
            font-size: 40px !important;
            font-weight: 800 !important;
            color: #0f172a !important;
            line-height: 1.2 !important;
            letter-spacing: -0.6px;
            margin-bottom: 10px;
        }

        .qatar-hero-title span {
            color: #046a38 !important;
        }

        .qatar-hero-desc {
            font-size: 14.5px;
            color: #475569;
            line-height: 1.7;
            margin-bottom: 24px;
            max-width: 520px;
        }

        .qatar-cta-row {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 12px;
            margin-bottom: 24px;
        }

        .qatar-btn-primary {
            background: #046a38;
            color: #ffffff !important;
            padding: 12px 22px;
            border-radius: 10px;
            font-size: 13.5px;
            font-weight: 700;
            border: none;
            text-decoration: none !important;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 8px 20px rgba(4, 106, 56, 0.25);
            transition: all 0.25s ease;
            cursor: pointer;
        }

        .qatar-btn-primary:hover {
            background: #03522b;
            transform: translateY(-2px);
            color: #ffffff !important;
        }

        .qatar-btn-blue {
            background: linear-gradient(135deg, #086AD8, #2563eb);
            color: #ffffff !important;
            padding: 12px 22px;
            border-radius: 10px;
            font-size: 13.5px;
            font-weight: 700;
            border: none;
            text-decoration: none !important;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 8px 20px rgba(37, 99, 235, 0.25);
            transition: all 0.25s ease;
            cursor: pointer;
        }

        .qatar-btn-blue:hover {
            background: #1d4ed8;
            transform: translateY(-2px);
            color: #ffffff !important;
        }

        .qatar-btn-outline {
            background: #ffffff;
            color: #0f172a !important;
            border: 1px solid #cbd5e1;
            padding: 11px 20px;
            border-radius: 10px;
            font-size: 13.5px;
            font-weight: 700;
            text-decoration: none !important;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.25s ease;
            cursor: pointer;
        }

        .qatar-btn-outline:hover {
            border-color: #046a38;
            color: #046a38 !important;
            background: #f8fafc;
        }

        .qatar-trust-bar {
            background: #ffffff;
            border: 1px solid #bbf7d0;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.05);
            border-radius: 12px;
            padding: 12px 16px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
            max-width: 520px;
        }

        .qatar-trust-item {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .qatar-trust-icon {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: #ecfdf5;
            color: #046a38;
            border: 1px solid #a7f3d0;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            flex-shrink: 0;
        }

        /* Hero Visual Panel */
        .qatar-visual-panel {
            background: linear-gradient(145deg, #0b132b 0%, #07221a 55%, #046a38 100%);
            border-radius: 20px;
            padding: 28px;
            color: #ffffff;
            position: relative;
            overflow: hidden;
            box-shadow: 0 24px 55px rgba(4, 106, 56, 0.22);
            border: 1px solid rgba(255, 255, 255, 0.12);
        }

        .qatar-visual-panel::before {
            content: '';
            position: absolute;
            top: -80px;
            right: -60px;
            width: 240px;
            height: 240px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(16, 185, 129, 0.28) 0%, transparent 70%);
            pointer-events: none;
        }

        .qatar-mini-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 12px;
            margin-top: 18px;
            position: relative;
            z-index: 2;
        }

        .qatar-mini-tile {
            background: rgba(255, 255, 255, 0.09);
            border: 1px solid rgba(255, 255, 255, 0.14);
            border-radius: 12px;
            padding: 14px;
            backdrop-filter: blur(6px);
        }

        .qatar-mini-tile i {
            font-size: 18px;
            color: #34d399;
            margin-bottom: 6px;
        }

        .qatar-mini-tile h5 {
            font-size: 13.5px;
            font-weight: 700;
            color: #ffffff;
            margin: 0 0 3px 0;
        }

        .qatar-mini-tile p {
            font-size: 11.5px;
            color: rgba(226, 232, 240, 0.85);
            margin: 0;
            line-height: 1.4;
        }

        /* Dark Value Ribbon */
        .hero-value-ribbon {
            background: #091624;
            padding: 28px 0;
        }

        .value-ribbon-item {
            display: flex;
            align-items: flex-start;
            gap: 14px;
        }

        .value-ribbon-icon {
            width: 44px;
            height: 44px;
            border-radius: 10px;
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.15);
            color: #10b981;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            flex-shrink: 0;
        }

        .value-ribbon-title {
            font-size: 14px;
            font-weight: 700;
            color: #ffffff;
            margin: 0 0 3px 0;
        }

        .value-ribbon-desc {
            font-size: 12px;
            color: #94a3b8;
            margin: 0;
            line-height: 1.4;
        }

        /* Section Helpers */
        .qatar-sec {
            padding: 65px 0;
        }

        .qatar-sec-title {
            font-size: 32px;
            font-weight: 800;
            color: #0f172a;
            margin-bottom: 8px;
        }

        .qatar-sec-title span {
            color: #046a38;
        }

        .qatar-accent-line {
            width: 36px;
            height: 4px;
            background: #ea580c;
            border-radius: 2px;
            margin-bottom: 20px;
        }

        .qatar-accent-line.centered {
            margin: 0 auto 16px auto;
        }

        /* Stat Card */
        .stat-card-box {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            padding: 24px 14px;
            text-align: center;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.03);
            transition: transform 0.25s ease, box-shadow 0.25s ease;
            height: 100%;
        }

        .stat-card-box:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.07);
            border-color: #a7f3d0;
        }

        .stat-circle-icon {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            background: #ecfdf5;
            color: #046a38;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            margin: 0 auto 14px auto;
        }

        .stat-num-val {
            font-size: 26px;
            font-weight: 800;
            color: #ea580c;
            margin-bottom: 4px;
            line-height: 1.15;
        }

        .stat-label-text {
            font-size: 13px;
            color: #64748b;
            font-weight: 600;
            margin: 0;
        }

        /* Service & Solution Cards */
        .qatar-service-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            padding: 26px 22px;
            height: 100%;
            display: flex;
            flex-direction: column;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.02);
        }

        .qatar-service-card:hover {
            border-color: #046a38;
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.07);
        }

        .qatar-serv-icon {
            width: 50px;
            height: 50px;
            border-radius: 12px;
            background: #ecfdf5;
            border: 1px solid #a7f3d0;
            color: #046a38;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 21px;
            margin-bottom: 18px;
        }

        .qatar-service-card h3 {
            font-size: 18px;
            font-weight: 700;
            color: #0f172a;
            margin-bottom: 10px;
        }

        .qatar-service-card p {
            font-size: 13.5px;
            color: #64748b;
            line-height: 1.6;
            margin-bottom: 16px;
            flex-grow: 1;
        }

        .qatar-serv-link {
            font-size: 13px;
            font-weight: 700;
            color: #046a38 !important;
            text-decoration: none !important;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .qatar-serv-link:hover {
            color: #03522b !important;
            transform: translateX(3px);
        }

        /* Solution Pill Card */
        .qatar-solution-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            padding: 22px;
            height: 100%;
            transition: all 0.25s ease;
        }

        .qatar-solution-card:hover {
            border-color: #086AD8;
            box-shadow: 0 12px 28px rgba(8, 106, 216, 0.08);
            transform: translateY(-3px);
        }

        .qatar-sol-icon {
            width: 44px;
            height: 44px;
            border-radius: 10px;
            background: #eff6ff;
            color: #086AD8;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            margin-bottom: 14px;
        }

        /* Why Choose Card */
        .qatar-why-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            padding: 24px 20px;
            height: 100%;
            transition: all 0.25s ease;
        }

        .qatar-why-card:hover {
            border-color: #10b981;
            box-shadow: 0 12px 28px rgba(16, 185, 129, 0.1);
            transform: translateY(-3px);
        }

        /* Tech Card */
        .qatar-tech-item {
            background: #ffffff;
            border: 1px solid #f1f5f9;
            border-radius: 16px;
            padding: 18px 12px;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.04);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 10px;
            transition: all 0.25s ease;
            height: 100%;
        }

        .qatar-tech-item:hover {
            transform: translateY(-4px);
            border-color: #046a38;
        }

        /* Project Swiper */
        .project-swiper-container {
            width: 100%;
            position: relative;
            overflow: hidden;
            padding: 10px 0 20px 0 !important;
        }

        .project-swiper-container .swiper-wrapper {
            display: flex !important;
            align-items: stretch;
            transition-timing-function: linear !important;
        }

        .project-swiper-container .swiper-slide {
            height: auto !important;
            display: flex !important;
            flex-direction: column;
            flex-shrink: 0 !important;
        }

        /* Contact Cards & Form */
        .touch-info-box,
        .touch-form-box {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            padding: 28px 24px;
            height: 100%;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.03);
        }

        .touch-info-item {
            display: flex;
            align-items: flex-start;
            gap: 14px;
            margin-bottom: 20px;
        }

        .touch-info-item:last-child {
            margin-bottom: 0;
        }

        .touch-icon-wrap {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #046a38;
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 15px;
            flex-shrink: 0;
        }

        .touch-label {
            font-size: 11.5px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            font-weight: 700;
            color: #64748b;
            margin-bottom: 2px;
        }

        .touch-val {
            font-size: 14px;
            font-weight: 600;
            color: #1e293b;
            line-height: 1.45;
            margin: 0;
            word-break: break-word;
        }

        .touch-val a {
            color: #1e293b;
            text-decoration: none;
        }

        .touch-val a:hover {
            color: #046a38;
        }

        .q-form-control {
            width: 100%;
            height: 44px;
            padding: 0 14px;
            border-radius: 8px;
            border: 1px solid #cbd5e1;
            background: #f8fafc;
            font-size: 13.5px;
            color: #0f172a;
            outline: none;
            margin-bottom: 14px;
            transition: border-color 0.2s ease, background 0.2s ease;
        }

        .q-form-control:focus {
            border-color: #046a38;
            background: #ffffff;
            box-shadow: 0 0 0 3px rgba(4, 106, 56, 0.1);
        }

        textarea.q-form-control {
            height: 100px;
            padding: 10px 14px;
            resize: vertical;
        }

        .q-btn-send {
            background: #046a38;
            color: #ffffff;
            font-size: 14.5px;
            font-weight: 700;
            height: 46px;
            border-radius: 8px;
            border: none;
            width: 100%;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: background 0.2s ease;
        }

        .q-btn-send:hover {
            background: #03522b;
        }

        /* CTA Banner */
        .cta-project-banner {
            background: linear-gradient(135deg, #094723 0%, #116834 60%, #dd520f 100%);
            border-radius: 20px;
            padding: 36px 44px;
            margin-top: 50px;
            position: relative;
            overflow: hidden;
            box-shadow: 0 15px 40px rgba(9, 71, 35, 0.25);
            color: #ffffff;
        }

        .cta-banner-title {
            font-size: 30px;
            font-weight: 800;
            color: #ffffff;
            margin-bottom: 8px;
            line-height: 1.2;
        }

        .cta-banner-sub {
            font-size: 15px;
            color: rgba(255, 255, 255, 0.9);
            margin-bottom: 22px;
        }

        .cta-consult-btn {
            background: #ffffff;
            color: #094723 !important;
            padding: 12px 22px;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 700;
            border: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            text-decoration: none !important;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.15);
            transition: transform 0.2s ease;
            cursor: pointer;
        }

        .cta-consult-btn:hover {
            transform: translateY(-2px);
        }

        @media (max-width: 991px) {
            .qatar-hero-sec {
                padding: 40px 0;
                min-height: auto;
            }

            .qatar-hero-title {
                font-size: 32px;
            }

            .qatar-sec {
                padding: 48px 0;
            }

            .cta-project-banner {
                padding: 28px 22px;
                text-align: center;
            }

            .cta-banner-title {
                font-size: 24px;
            }
        }

        @media (max-width: 575px) {
            .qatar-hero-title {
                font-size: 27px;
            }

            .qatar-sec-title {
                font-size: 25px;
            }

            .qatar-mini-grid {
                grid-template-columns: 1fr;
            }

            .qatar-cta-row .qatar-btn-primary,
            .qatar-cta-row .qatar-btn-blue,
            .qatar-cta-row .qatar-btn-outline {
                width: 100%;
                justify-content: center;
            }
        }
    </style>
</head>

<body>
    <?php include('include/header.php') ?>

    <!-- 1. HERO SECTION -->
    <section class="qatar-hero-sec">
        <div class="container position-relative" style="z-index: 5;">
            <div class="row align-items-center">
                <!-- Left Column -->
                <div class="col-lg-6 col-md-12 mb-4 mb-lg-0">
                    <!-- Breadcrumb -->
                    <div
                        style="font-size: 13px; color: #475569; margin-bottom: 14px; display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
                        <a href="<?= base_url() ?>" style="color: #475569; text-decoration: none;">Home</a>
                        <i class="fas fa-chevron-right" style="font-size: 10px;"></i>
                        <span>Our Branches</span>
                        <i class="fas fa-chevron-right" style="font-size: 10px;"></i>
                        <span style="color: #046a38; font-weight: 600;">Qatar Branch</span>
                    </div>

                    <div class="qatar-hero-badge">
                        <i class="fas fa-globe"></i> International Presence &bull; Qatar
                    </div>

                    <h1 class="qatar-hero-title">
                        DigiCoders <span>Qatar Branch</span>
                    </h1>

                    <div
                        style="font-size: 15px; font-weight: 700; margin-bottom: 14px; display: flex; align-items: center; gap: 6px; flex-wrap: wrap;">
                        <span style="font-weight: 800;"><span style="color: #0f172a;">Digi</span><span
                                style="color: #ea580c;">{</span><span style="color: #046a38;">Coders</span><span
                                style="color: #ea580c;">}</span></span>
                        <span style="color: #046a38; font-weight: 700;">Technologies Pvt. Ltd.</span>
                    </div>

                    <p class="qatar-hero-desc">
                        Delivering enterprise-grade software development, modern websites, Android &amp; iOS mobile
                        applications, ROI-focused digital marketing, and strategic IT consulting for businesses and
                        startups across Qatar.
                    </p>

                    <!-- CTA Buttons -->
                    <div class="qatar-cta-row">
                        <a href="#qatar-contact" class="qatar-btn-primary">
                            <i class="fas fa-envelope"></i> Contact Us
                        </a>
                        <button type="button" class="qatar-btn-blue"
                            onclick="openProjectEnquiryModal('', 'Qatar Branch - Project Quote')">
                            <i class="fas fa-file-invoice"></i> Get a Quote
                        </button>
                        <button type="button" class="qatar-btn-outline" data-toggle="modal" data-target="#exampleModal">
                            <i class="fas fa-phone-alt"></i> Request a Callback
                        </button>
                    </div>

                    <!-- Trust Badges Bar -->
                    <div class="qatar-trust-bar">
                        <div class="qatar-trust-item">
                            <div class="qatar-trust-icon"><i class="fas fa-users"></i></div>
                            <div>
                                <div style="font-size: 12px; font-weight: 800; color: #0f172a; line-height: 1.2;">1200+
                                    Clients</div>
                                <div style="font-size: 10.5px; color: #64748b;">Trusted Worldwide</div>
                            </div>
                        </div>
                        <div class="qatar-trust-item">
                            <div class="qatar-trust-icon"><i class="fas fa-project-diagram"></i></div>
                            <div>
                                <div style="font-size: 12px; font-weight: 800; color: #0f172a; line-height: 1.2;">1300+
                                    Projects</div>
                                <div style="font-size: 10.5px; color: #64748b;">Successfully Delivered</div>
                            </div>
                        </div>
                        <div class="qatar-trust-item">
                            <div class="qatar-trust-icon"><i class="fas fa-award"></i></div>
                            <div>
                                <div style="font-size: 12px; font-weight: 800; color: #0f172a; line-height: 1.2;">8+
                                    Year</div>
                                <div style="font-size: 10.5px; color: #64748b;">8+ Year of Company Exp.</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Column: Qatar Digital Solutions Showcase Panel -->
                <div class="col-lg-6 col-md-12">
                    <div class="qatar-visual-panel">
                        <div class="d-flex align-items-center justify-content-between mb-3 flex-wrap"
                            style="gap: 10px;">
                            <div>
                                <span
                                    style="font-size: 11px; text-transform: uppercase; letter-spacing: 1px; color: #6ee7b7; font-weight: 700;">Digital
                                    Transformation Partner</span>
                                <h2 style="font-size: 22px; font-weight: 800; color: #ffffff; margin: 2px 0 0 0;">
                                    Powering Qatar Enterprises</h2>
                            </div>
                            <span
                                style="background: rgba(255,255,255,0.14); border: 1px solid rgba(255,255,255,0.22); border-radius: 30px; padding: 5px 12px; font-size: 11.5px; font-weight: 700; color: #ffffff;">
                                <i class="fas fa-check-circle text-success mr-1"></i> ISO 9001:2015 Certified
                            </span>
                        </div>

                        <!-- Vector Doha Skyline Accent -->
                        <div
                            style="background: rgba(255,255,255,0.06); border: 1px solid rgba(255,255,255,0.12); border-radius: 14px; padding: 14px 16px 8px 16px; margin-bottom: 8px;">
                            <svg viewBox="0 0 540 110" width="100%" height="95" aria-hidden="true"
                                xmlns="http://www.w3.org/2000/svg">
                                <defs>
                                    <linearGradient id="qatarSkyGrad" x1="0" y1="0" x2="1" y2="0">
                                        <stop offset="0%" stop-color="#34d399" stop-opacity="0.9" />
                                        <stop offset="50%" stop-color="#38bdf8" stop-opacity="0.95" />
                                        <stop offset="100%" stop-color="#f59e0b" stop-opacity="0.85" />
                                    </linearGradient>
                                </defs>
                                <path
                                    d="M0 98 L35 98 L35 66 L52 66 L52 98 L65 98 L65 52 L85 44 L85 98 L100 98 L100 32 L116 18 L132 32 L132 98 L148 98 L148 56 L172 56 L172 98 L188 98 L188 26 C188 14, 212 14, 212 26 L212 98 L230 98 L230 48 L254 48 L254 98 L272 98 L272 22 L286 12 L300 22 L300 98 L318 98 L318 44 L344 44 L344 98 L360 98 L360 30 L380 30 L380 98 L398 98 L398 54 L424 54 L424 98 L442 98 L442 36 L462 24 L462 98 L480 98 L480 62 L505 62 L505 98 L540 98"
                                    fill="none" stroke="url(#qatarSkyGrad)" stroke-width="2.5"
                                    stroke-linejoin="round" />
                                <line x1="0" y1="102" x2="540" y2="102" stroke="rgba(255,255,255,0.22)"
                                    stroke-width="1.5" />
                                <circle cx="48" cy="24" r="3" fill="#34d399" />
                                <circle cx="242" cy="18" r="2.5" fill="#38bdf8" />
                                <circle cx="410" cy="22" r="3" fill="#fbbf24" />
                            </svg>
                        </div>

                        <div class="qatar-mini-grid">
                            <div class="qatar-mini-tile">
                                <i class="fas fa-laptop-code"></i>
                                <h5>Custom Software</h5>
                                <p>Tailored ERP, CRM &amp; automation platforms built for scale.</p>
                            </div>
                            <div class="qatar-mini-tile">
                                <i class="fas fa-mobile-alt"></i>
                                <h5>Web &amp; Mobile Apps</h5>
                                <p>Bilingual-ready websites, Android, iOS &amp; Flutter solutions.</p>
                            </div>
                            <div class="qatar-mini-tile">
                                <i class="fas fa-chart-line"></i>
                                <h5>Digital Marketing</h5>
                                <p>SEO, performance ads &amp; brand growth strategies.</p>
                            </div>
                            <div class="qatar-mini-tile">
                                <i class="fas fa-lightbulb"></i>
                                <h5>IT Consulting</h5>
                                <p>Architecture advisory, cloud modernization &amp; tech roadmaps.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Dark Value Proposition Ribbon -->
    <div class="hero-value-ribbon">
        <div class="container">
            <div class="row">
                <div class="col-lg-3 col-md-6 col-12 mb-3 mb-lg-0">
                    <div class="value-ribbon-item">
                        <div class="value-ribbon-icon"><i class="fas fa-code"></i></div>
                        <div>
                            <h5 class="value-ribbon-title">End-to-End IT Solutions</h5>
                            <p class="value-ribbon-desc">From consulting to deployment we handle everything.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 col-12 mb-3 mb-lg-0">
                    <div class="value-ribbon-item">
                        <div class="value-ribbon-icon"><i class="fas fa-rocket"></i></div>
                        <div>
                            <h5 class="value-ribbon-title">Agile &amp; Scalable</h5>
                            <p class="value-ribbon-desc">Solutions engineered to grow with Qatar businesses.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 col-12 mb-3 mb-md-0">
                    <div class="value-ribbon-item">
                        <div class="value-ribbon-icon"><i class="fas fa-shield-alt"></i></div>
                        <div>
                            <h5 class="value-ribbon-title">Secure &amp; Reliable</h5>
                            <p class="value-ribbon-desc">Enterprise security, data privacy &amp; performance.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 col-12">
                    <div class="value-ribbon-item">
                        <div class="value-ribbon-icon"><i class="fas fa-clock"></i></div>
                        <div>
                            <h5 class="value-ribbon-title">Dedicated Consultation</h5>
                            <p class="value-ribbon-desc">Transparent milestones &amp; responsive technical support.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- 2. QATAR BRANCH INTRODUCTION + GLOBAL STATS -->
    <section class="qatar-sec" style="background: #ffffff;">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-5 col-md-12 mb-4 mb-lg-0">
                    <h2 class="qatar-sec-title">About DigiCoders <span>Qatar Branch</span></h2>
                    <div class="qatar-accent-line"></div>
                    <p style="font-size: 14.5px; color: #475569; line-height: 1.75; margin-bottom: 14px;">
                        DigiCoders Technologies brings its proven full-stack software engineering, web &amp; mobile
                        application development, and digital growth services to organizations across Qatar.
                    </p>
                    <p style="font-size: 14.5px; color: #475569; line-height: 1.75; margin-bottom: 20px;">
                        Now in our <strong>8th Year</strong> as a company and backed by a leadership and engineering
                        team in its <strong>11+ Year</strong> of industry experience, we partner with Qatar enterprises,
                        SMEs, and emerging startups to launch reliable, future-ready digital products.
                    </p>
                    <div class="d-flex flex-wrap" style="gap: 10px;">
                        <a href="<?= base_url('Home/AboutDigiCoders') ?>" class="qatar-btn-outline">
                            Learn About DigiCoders <i class="fas fa-arrow-right"></i>
                        </a>
                        <button type="button" class="qatar-btn-primary" data-toggle="modal" data-target="#exampleModal">
                            Request a Callback <i class="fas fa-phone-alt"></i>
                        </button>
                    </div>
                </div>

                <!-- 4 Updated Stat Cards -->
                <div class="col-lg-7 col-md-12">
                    <div class="row">
                        <div class="col-lg-3 col-md-6 col-6 mb-3 mb-lg-0">
                            <div class="stat-card-box">
                                <div class="stat-circle-icon"><i class="fas fa-smile"></i></div>
                                <h3 class="stat-num-val">1200+</h3>
                                <p class="stat-label-text">Happy Clients</p>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-6 mb-3 mb-lg-0">
                            <div class="stat-card-box">
                                <div class="stat-circle-icon"><i class="fas fa-project-diagram"></i></div>
                                <h3 class="stat-num-val">1300+</h3>
                                <p class="stat-label-text">Projects Delivered</p>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-6">
                            <div class="stat-card-box">
                                <div class="stat-circle-icon"><i class="fas fa-award"></i></div>
                                <h3 class="stat-num-val">8+ Year</h3>
                                <p class="stat-label-text">Experienced Company</p>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-6">
                            <div class="stat-card-box">
                                <div class="stat-circle-icon"><i class="fas fa-users-cog"></i></div>
                                <h3 class="stat-num-val">11+ Year</h3>
                                <p class="stat-label-text">Experienced Team</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 3. CORE SERVICES IN QATAR -->
    <section class="qatar-sec" style="background: #f8fafc;">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="qatar-sec-title">Our Services <span>in Qatar</span></h2>
                <div class="qatar-accent-line centered"></div>
                <p style="font-size: 14.5px; color: #64748b; max-width: 650px; margin: 0 auto;">
                    Comprehensive IT and digital engineering services tailored to accelerate business growth across
                    Qatar.
                </p>
            </div>

            <div class="row justify-content-center">
                <!-- 1. Software Development Services -->
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="qatar-service-card">
                        <div class="qatar-serv-icon"><i class="fas fa-code"></i></div>
                        <h3>Software Development Services</h3>
                        <p>Custom enterprise software, cloud-based SaaS platforms, billing &amp; inventory tools, and
                            workflow automation built specifically around your Qatar business operations.</p>
                        <a href="<?= base_url('Home/SoftwareDevelopment') ?>" class="qatar-serv-link">
                            Explore Software Services <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </div>

                <!-- 2. Website Development -->
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="qatar-service-card">
                        <div class="qatar-serv-icon"><i class="fas fa-desktop"></i></div>
                        <h3>Website Development</h3>
                        <p>Fast, responsive, SEO-ready corporate websites, dynamic business portals, and high-converting
                            e-commerce platforms with English &amp; Arabic RTL layout support.</p>
                        <a href="<?= base_url('Home/WebsiteDevelopment') ?>" class="qatar-serv-link">
                            Explore Web Development <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </div>

                <!-- 3. Mobile App Development -->
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="qatar-service-card">
                        <div class="qatar-serv-icon"><i class="fas fa-mobile-alt"></i></div>
                        <h3>Mobile App Development</h3>
                        <p>Native Android, iOS, and cross-platform Flutter applications for e-commerce, on-demand
                            services, logistics, booking systems, and enterprise mobility.</p>
                        <a href="<?= base_url('Home/MobileApplicationDevelopment') ?>" class="qatar-serv-link">
                            Explore Mobile Apps <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </div>

                <!-- 4. Digital Marketing -->
                <div class="col-lg-6 col-md-6 mb-4 mb-lg-0">
                    <div class="qatar-service-card">
                        <div class="qatar-serv-icon"><i class="fas fa-bullhorn"></i></div>
                        <h3>Digital Marketing</h3>
                        <p>Data-driven SEO, Google &amp; Meta performance advertising, social media brand management,
                            and lead generation campaigns designed to maximize visibility and ROI in Qatar.</p>
                        <a href="<?= base_url('Home/DigitalMarketing') ?>" class="qatar-serv-link">
                            Explore Digital Marketing <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </div>

                <!-- 5. IT Consulting -->
                <div class="col-lg-6 col-md-12">
                    <div class="qatar-service-card">
                        <div class="qatar-serv-icon"><i class="fas fa-chess-knight"></i></div>
                        <h3>IT Consulting</h3>
                        <p>Strategic technology roadmaps, software architecture reviews, legacy system modernization,
                            ERP/CRM integration advisory, and dedicated technical consultation for scaling teams.</p>
                        <a href="<?= base_url('Home/ITServices') ?>" class="qatar-serv-link">
                            Explore IT Consulting <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 4. SOFTWARE SOLUTIONS FOR QATAR BUSINESSES -->
    <section class="qatar-sec" style="background: #ffffff;">
        <div class="container">
            <div class="row align-items-end mb-5">
                <div class="col-lg-8 col-md-12 mb-3 mb-lg-0">
                    <h2 class="qatar-sec-title">Software Solutions for <span>Qatar Businesses</span></h2>
                    <div class="qatar-accent-line mb-2"></div>
                    <p style="font-size: 14.5px; color: #64748b; margin: 0;">
                        Ready-to-deploy and customizable industry software designed to streamline operations across key
                        sectors in Qatar.
                    </p>
                </div>
                <div class="col-lg-4 col-md-12 text-lg-right">
                    <button type="button" class="qatar-btn-blue"
                        onclick="openProjectEnquiryModal('', 'Custom Software Solution - Qatar')">
                        <i class="fas fa-paper-plane"></i> Get a Custom Quote
                    </button>
                </div>
            </div>

            <div class="row">
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="qatar-solution-card">
                        <div class="qatar-sol-icon"><i class="fas fa-cogs"></i></div>
                        <h4 style="font-size: 17px; font-weight: 700; color: #0f172a; margin-bottom: 8px;">ERP &amp; CRM
                            Automation</h4>
                        <p style="font-size: 13.5px; color: #64748b; line-height: 1.6; margin-bottom: 12px;">Unified
                            dashboards for sales pipelines, HR &amp; payroll, invoicing, procurement, and multi-branch
                            reporting.</p>
                        <a href="<?= base_url('Home/ERPandCRMDevelopment') ?>" class="qatar-serv-link">View ERP &amp;
                            CRM
                            <i class="fas fa-arrow-right"></i></a>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="qatar-solution-card">
                        <div class="qatar-sol-icon"><i class="fas fa-shopping-bag"></i></div>
                        <h4 style="font-size: 17px; font-weight: 700; color: #0f172a; margin-bottom: 8px;">E-Commerce
                            &amp; Retail Portals</h4>
                        <p style="font-size: 13.5px; color: #64748b; line-height: 1.6; margin-bottom: 12px;">Scalable
                            online stores, multi-vendor marketplaces, inventory sync, and seamless checkout experiences.
                        </p>
                        <a href="<?= base_url('Home/Ecommerce_website_in_digicoder_in_lucknow') ?>"
                            class="qatar-serv-link">Explore E-Commerce <i class="fas fa-arrow-right"></i></a>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="qatar-solution-card">
                        <div class="qatar-sol-icon"><i class="fas fa-building"></i></div>
                        <h4 style="font-size: 17px; font-weight: 700; color: #0f172a; margin-bottom: 8px;">Real Estate
                            &amp; Property Tech</h4>
                        <p style="font-size: 13.5px; color: #64748b; line-height: 1.6; margin-bottom: 12px;">Property
                            listing portals, tenant &amp; lease tracking, automated rent reminders, and maintenance
                            workflows.</p>
                        <a href="javascript:void(0);"
                            onclick="openProjectEnquiryModal('', 'Real Estate Software - Qatar')"
                            class="qatar-serv-link">Request Demo <i class="fas fa-arrow-right"></i></a>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 mb-4 mb-lg-0">
                    <div class="qatar-solution-card">
                        <div class="qatar-sol-icon"><i class="fas fa-truck"></i></div>
                        <h4 style="font-size: 17px; font-weight: 700; color: #0f172a; margin-bottom: 8px;">Logistics,
                            Fleet &amp; Delivery</h4>
                        <p style="font-size: 13.5px; color: #64748b; line-height: 1.6; margin-bottom: 12px;">Real-time
                            dispatching, driver &amp; rider mobile apps, booking engines, and live order tracking.</p>
                        <a href="<?= base_url('Home/Taxi_booking_app_in_digicoder_in_lucknow') ?>"
                            class="qatar-serv-link">Explore Mobility Apps <i class="fas fa-arrow-right"></i></a>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 mb-4 mb-md-0">
                    <div class="qatar-solution-card">
                        <div class="qatar-sol-icon"><i class="fas fa-graduation-cap"></i></div>
                        <h4 style="font-size: 17px; font-weight: 700; color: #0f172a; margin-bottom: 8px;">Education
                            &amp; LMS Platforms</h4>
                        <p style="font-size: 13.5px; color: #64748b; line-height: 1.6; margin-bottom: 12px;">Complete
                            school &amp; institute ERP, online courses &amp; testing apps, fee automation, and student
                            portals.</p>
                        <a href="<?= base_url('Home/School_management_system_in_digicoder_in_lucknow') ?>"
                            class="qatar-serv-link">Explore EdTech <i class="fas fa-arrow-right"></i></a>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="qatar-solution-card">
                        <div class="qatar-sol-icon"><i class="fas fa-heartbeat"></i></div>
                        <h4 style="font-size: 17px; font-weight: 700; color: #0f172a; margin-bottom: 8px;">Healthcare
                            &amp; Clinic Software</h4>
                        <p style="font-size: 13.5px; color: #64748b; line-height: 1.6; margin-bottom: 12px;">Patient
                            appointment portals, clinic management dashboards, lab reporting, and billing automation.
                        </p>
                        <a href="javascript:void(0);"
                            onclick="openProjectEnquiryModal('', 'Healthcare Software - Qatar')"
                            class="qatar-serv-link">Request Demo <i class="fas fa-arrow-right"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 5. WHY CHOOSE DIGICODERS -->
    <section class="qatar-sec" style="background: #f8fafc;">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="qatar-sec-title">Why Choose <span>DigiCoders?</span></h2>
                <div class="qatar-accent-line centered"></div>
                <p style="font-size: 14.5px; color: #64748b; max-width: 640px; margin: 0 auto;">
                    Combining engineering depth, agile execution, and business-first strategy to deliver measurable
                    outcomes.
                </p>
            </div>

            <div class="row">
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="qatar-why-card">
                        <div class="qatar-serv-icon"><i class="fas fa-history"></i></div>
                        <h4 style="font-size: 17px; font-weight: 700; color: #0f172a; margin-bottom: 8px;">8+ Year
                            Company Experience</h4>
                        <p style="font-size: 13.5px; color: #64748b; line-height: 1.6; margin: 0;">An ISO 9001:2015
                            certified organization with a strong track record of delivering dependable digital systems.
                        </p>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="qatar-why-card">
                        <div class="qatar-serv-icon"><i class="fas fa-user-tie"></i></div>
                        <h4 style="font-size: 17px; font-weight: 700; color: #0f172a; margin-bottom: 8px;">11+ Year
                            Team Experience</h4>
                        <p style="font-size: 13.5px; color: #64748b; line-height: 1.6; margin: 0;">Seasoned engineers,
                            UI/UX architects, and project managers guiding every stage of your product lifecycle.</p>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="qatar-why-card">
                        <div class="qatar-serv-icon"><i class="fas fa-award"></i></div>
                        <h4 style="font-size: 17px; font-weight: 700; color: #0f172a; margin-bottom: 8px;">1200+ Clients
                            &amp; 1300+ Projects</h4>
                        <p style="font-size: 13.5px; color: #64748b; line-height: 1.6; margin: 0;">Proven execution
                            across
                            diverse industries including retail, healthcare, education, logistics, and real estate.</p>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 mb-4 mb-lg-0">
                    <div class="qatar-why-card">
                        <div class="qatar-serv-icon"><i class="fas fa-lock"></i></div>
                        <h4 style="font-size: 17px; font-weight: 700; color: #0f172a; margin-bottom: 8px;">Security
                            &amp; Code Ownership</h4>
                        <p style="font-size: 13.5px; color: #64748b; line-height: 1.6; margin: 0;">100% data
                            confidentiality, clean maintainable architecture, and transparent IP &amp; source code
                            delivery.</p>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 mb-4 mb-md-0">
                    <div class="qatar-why-card">
                        <div class="qatar-serv-icon"><i class="fas fa-tasks"></i></div>
                        <h4 style="font-size: 17px; font-weight: 700; color: #0f172a; margin-bottom: 8px;">Transparent
                            Agile Delivery</h4>
                        <p style="font-size: 13.5px; color: #64748b; line-height: 1.6; margin: 0;">Milestone-based
                            progress updates, staging previews, and predictable timelines without hidden surprises.</p>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="qatar-why-card">
                        <div class="qatar-serv-icon"><i class="fas fa-headset"></i></div>
                        <h4 style="font-size: 17px; font-weight: 700; color: #0f172a; margin-bottom: 8px;">Post-Launch
                            Support</h4>
                        <p style="font-size: 13.5px; color: #64748b; line-height: 1.6; margin: 0;">Dedicated
                            maintenance, performance monitoring, and feature upgrades to keep your platform running
                            smoothly.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 6. OUR EXPERTISE / TECHNOLOGIES -->
    <section class="qatar-sec" style="background: #ffffff;">
        <div class="container">
            <div class="p-4 p-md-5"
                style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 20px; box-shadow: 0 10px 30px rgba(0, 0, 0, 0.03);">
                <div class="row align-items-center">
                    <div class="col-lg-4 col-md-12 mb-4 mb-lg-0">
                        <h2
                            style="font-size: 26px; font-weight: 800; color: #0f172a; line-height: 1.25; margin-bottom: 10px;">
                            Our Expertise &amp; <span style="color: #046a38;">Technologies</span>
                        </h2>
                        <p style="font-size: 13.5px; color: #64748b; line-height: 1.65; margin-bottom: 18px;">
                            We engineer secure, scalable, and future-ready applications using modern web, mobile, cloud,
                            and database stacks.
                        </p>
                        <a href="<?= base_url('Home/OurProjects') ?>" class="qatar-btn-outline">
                            Explore Our Portfolio <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>

                    <div class="col-lg-8 col-md-12">
                        <div class="row">
                            <div class="col-4 col-sm-3 mb-3">
                                <div class="qatar-tech-item">
                                    <i class="fab fa-laravel" style="font-size: 30px; color: #ff2d20;"></i>
                                    <span style="font-size: 12px; font-weight: 700; color: #1e293b;">Laravel</span>
                                </div>
                            </div>
                            <div class="col-4 col-sm-3 mb-3">
                                <div class="qatar-tech-item">
                                    <i class="fab fa-php" style="font-size: 30px; color: #777bb4;"></i>
                                    <span style="font-size: 12px; font-weight: 700; color: #1e293b;">PHP</span>
                                </div>
                            </div>
                            <div class="col-4 col-sm-3 mb-3">
                                <div class="qatar-tech-item">
                                    <i class="fab fa-react" style="font-size: 30px; color: #0ea5e9;"></i>
                                    <span style="font-size: 12px; font-weight: 700; color: #1e293b;">React</span>
                                </div>
                            </div>
                            <div class="col-4 col-sm-3 mb-3">
                                <div class="qatar-tech-item">
                                    <i class="fab fa-node-js" style="font-size: 30px; color: #16a34a;"></i>
                                    <span style="font-size: 12px; font-weight: 700; color: #1e293b;">Node.js</span>
                                </div>
                            </div>
                            <div class="col-4 col-sm-3 mb-3 mb-sm-0">
                                <div class="qatar-tech-item">
                                    <i class="fas fa-mobile-alt" style="font-size: 28px; color: #02569b;"></i>
                                    <span style="font-size: 12px; font-weight: 700; color: #1e293b;">Flutter</span>
                                </div>
                            </div>
                            <div class="col-4 col-sm-3 mb-3 mb-sm-0">
                                <div class="qatar-tech-item">
                                    <i class="fab fa-python" style="font-size: 30px; color: #3776ab;"></i>
                                    <span style="font-size: 12px; font-weight: 700; color: #1e293b;">Python</span>
                                </div>
                            </div>
                            <div class="col-6 col-sm-3">
                                <div class="qatar-tech-item">
                                    <i class="fas fa-database" style="font-size: 28px; color: #4479a1;"></i>
                                    <span style="font-size: 12px; font-weight: 700; color: #1e293b;">MySQL</span>
                                </div>
                            </div>
                            <div class="col-6 col-sm-3">
                                <div class="qatar-tech-item">
                                    <i class="fab fa-docker" style="font-size: 30px; color: #2496ed;"></i>
                                    <span style="font-size: 12px; font-weight: 700; color: #1e293b;">Cloud &amp;
                                        Docker</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 7. RECENT PROJECTS CAROUSEL (Reused from Branch Pages) -->
    <?php if (!empty($userdata)): ?>
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
        <section class="qatar-sec" style="background: #fafafa;">
            <div class="container">
                <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap" style="gap: 12px;">
                    <div>
                        <h2 class="qatar-sec-title mb-1">Our Recent <span>Projects</span></h2>
                        <p style="font-size: 14px; color: #64748b; margin: 0;">Explore digital products built by DigiCoders
                        </p>
                    </div>
                    <a href="<?= base_url('Home/OurProjects') ?>" class="btn btn-outline-dark btn-sm text-nowrap"
                        style="font-weight: 700; border-radius: 8px;">View All Projects <i
                            class="fas fa-arrow-right"></i></a>
                </div>

                <div class="swiper project-swiper-container">
                    <div class="swiper-wrapper">
                        <?php foreach ($userdata as $projects):
                            $is_link_active = (!isset($projects->link_status) || $projects->link_status == 'true' || $projects->link_status == '1');
                            ?>
                            <div class="swiper-slide">
                                <div class="d-flex flex-column h-100 shadow-sm"
                                    style="border-radius: 8px; background: #fff; border: 1px solid #e2e8f0; overflow: hidden; width: 100%;">
                                    <div style="height: 180px; position: relative; overflow: hidden; background: #f1f5f9;">
                                        <img src="<?= base_url('public/uploads/projects/') . $projects->image ?>"
                                            alt="<?= htmlspecialchars($projects->title, ENT_QUOTES) ?>"
                                            style="width: 100%; height: 100%; object-fit: cover;" loading="lazy" />
                                    </div>
                                    <div class="p-3 d-flex flex-column flex-grow-1">
                                        <div class="d-flex align-items-center justify-content-between mb-2">
                                            <span
                                                style="font-size: 11px; font-weight: 700; background: #ecfdf5; color: #046a38; padding: 4px 10px; border-radius: 6px; text-transform: uppercase;"><?= htmlspecialchars($projects->type) ?></span>
                                            <small class="text-muted" style="font-size: 12px; font-weight: 500;">
                                                <?php
                                                $date = !empty($projects->add_date) ? strtotime($projects->add_date) : false;
                                                echo $date ? date('M Y', $date) : '';
                                                ?>
                                            </small>
                                        </div>
                                        <h5 class="font-weight-bold text-dark mb-3"
                                            style="font-size: 15px; line-height: 1.4; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;"
                                            title="<?= htmlspecialchars($projects->title, ENT_QUOTES) ?>">
                                            <?= htmlspecialchars($projects->title) ?>
                                        </h5>
                                        <div class="mt-auto pt-2 d-flex align-items-center justify-content-between"
                                            style="gap: 6px;">
                                            <?php if ($is_link_active && !empty($projects->url)): ?>
                                                <a href="<?= $projects->url ?>" target="_blank"
                                                    class="btn btn-sm flex-grow-1 d-inline-flex align-items-center justify-content-center"
                                                    style="border-radius: 6px; font-size: 11.5px; font-weight: 600; background: #046a38; color: #fff; border: none; padding: 4px 8px; text-decoration: none; gap: 5px; height: 32px;">
                                                    <i class="fas fa-external-link-alt" style="font-size: 10px;"></i> Visit
                                                </a>
                                            <?php endif; ?>
                                            <button type="button"
                                                onclick="openProjectEnquiryModal('<?= $projects->id ?>', '<?= htmlspecialchars($projects->title, ENT_QUOTES) ?>')"
                                                class="btn btn-sm flex-grow-1 d-inline-flex align-items-center justify-content-center"
                                                style="border-radius: 6px; font-size: 11.5px; font-weight: 600; background: linear-gradient(135deg, #2563eb, #1d4ed8); color: #fff; border: none; padding: 4px 8px; gap: 5px; height: 32px;">
                                                <i class="fas fa-paper-plane" style="font-size: 10px;"></i> Enquiry
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </section>

        <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
        <script>
            (function initQatarProjectSwiper() {
                function runSwiper() {
                    if (typeof Swiper !== 'undefined') {
                        document.querySelectorAll('.project-swiper-container').forEach(function (container) {
                            if (container.swiper) {
                                try { container.swiper.destroy(true, true); } catch (e) { }
                            }
                            new Swiper(container, {
                                slidesPerView: 4,
                                spaceBetween: 20,
                                loop: true,
                                speed: 4000,
                                autoplay: {
                                    delay: 0,
                                    disableOnInteraction: false,
                                    pauseOnMouseEnter: true
                                },
                                breakpoints: {
                                    0: { slidesPerView: 1, spaceBetween: 15 },
                                    576: { slidesPerView: 2, spaceBetween: 16 },
                                    992: { slidesPerView: 3, spaceBetween: 20 },
                                    1200: { slidesPerView: 4, spaceBetween: 20 }
                                }
                            });
                        });
                    } else {
                        setTimeout(runSwiper, 100);
                    }
                }
                if (document.readyState === 'loading') {
                    document.addEventListener('DOMContentLoaded', runSwiper);
                } else {
                    runSwiper();
                }
                window.addEventListener('load', runSwiper);
            })();
        </script>
    <?php endif; ?>

    <!-- 8. CONTACT & INQUIRY SECTION -->
    <section id="qatar-contact" class="qatar-sec" style="background: #ffffff;">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="qatar-sec-title">Contact &amp; Inquiry – <span>Qatar Branch</span></h2>
                <div class="qatar-accent-line centered"></div>
                <p style="font-size: 14.5px; color: #64748b; max-width: 650px; margin: 0 auto;">
                    Connect with our international consultation team for project quotes, custom software demos, or IT
                    advisory in Qatar.
                </p>
            </div>

            <div class="row">
                <!-- Left: Verified Contact Details & Direct Inquiry Links -->
                <div class="col-lg-5 col-md-12 mb-4 mb-lg-0">
                    <div class="touch-info-box d-flex flex-column justify-content-between">
                        <div>
                            <h3 style="font-size: 20px; font-weight: 800; color: #0f172a; margin-bottom: 6px;">Qatar
                                &amp; Global Inquiry Desk</h3>
                            <p style="font-size: 13px; color: #64748b; margin-bottom: 22px;">Reach out directly through
                                our verified official channels.</p>

                            <div class="touch-info-item">
                                <div class="touch-icon-wrap"><i class="fas fa-globe"></i></div>
                                <div>
                                    <p class="touch-label">Regional Service Coverage</p>
                                    <p class="touch-val">Qatar Business Consulting &amp; Remote/Dedicated Delivery</p>
                                </div>
                            </div>

                            <div class="touch-info-item">
                                <div class="touch-icon-wrap"><i class="fas fa-envelope"></i></div>
                                <div>
                                    <p class="touch-label">Official Email</p>
                                    <p class="touch-val">
                                        <a href="mailto:<?= $this->data['email'] ?>"><?= $this->data['email'] ?></a><br>
                                        <a href="mailto:digicoderstech@gmail.com">digicoderstech@gmail.com</a>
                                    </p>
                                </div>
                            </div>

                            <div class="touch-info-item">
                                <div class="touch-icon-wrap"><i class="fas fa-phone-alt"></i></div>
                                <div>
                                    <p class="touch-label">Official Helpline</p>
                                    <p class="touch-val">
                                        <a href="tel:+91<?= $this->data['mobile_no'] ?>">+91
                                            <?= $this->data['mobile_no'] ?></a>
                                        &bull;
                                        <a
                                            href="tel:<?= $this->data['telephone_no'] ?>"><?= $this->data['telephone_no'] ?></a>
                                    </p>
                                </div>
                            </div>

                            <div class="touch-info-item">
                                <div class="touch-icon-wrap"><i class="fas fa-building"></i></div>
                                <div>
                                    <p class="touch-label">Corporate Head Office (India)</p>
                                    <p class="touch-val">2nd Floor, B-36, Sector O, Aliganj, Lucknow, Uttar Pradesh,
                                        226021</p>
                                </div>
                            </div>
                        </div>

                        <div class="pt-4 mt-3" style="border-top: 1px solid #f1f5f9;">
                            <div class="d-flex flex-wrap" style="gap: 10px;">
                                <a href="https://api.whatsapp.com/send?phone=91<?= $this->data['mobile_no'] ?>&text=Hello%20DigiCoders%20Technologies,%20I%20have%20an%20inquiry%20for%20Qatar%20Branch"
                                    target="_blank" rel="noopener" class="qatar-btn-primary"
                                    style="flex: 1 1 auto; justify-content: center;">
                                    <i class="fab fa-whatsapp"></i> WhatsApp Us
                                </a>
                                <button type="button" class="qatar-btn-blue" data-toggle="modal"
                                    data-target="#exampleModal" style="flex: 1 1 auto; justify-content: center;">
                                    <i class="fas fa-phone-alt"></i> Request Callback
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right: Inquiry Form (Reusing existing verified contactForm endpoint) -->
                <div class="col-lg-7 col-md-12">
                    <div class="touch-form-box">
                        <h3 style="font-size: 20px; font-weight: 800; color: #0f172a; margin-bottom: 6px;">Send Us a
                            Project Inquiry</h3>
                        <p style="font-size: 13px; color: #64748b; margin-bottom: 20px;">Share your requirements and our
                            technical team will prepare a tailored estimate.</p>

                        <form id="contact" action="<?= base_url() ?>Home/SubmitForm/contactForm" method="post">
                            <?php
                            $csrf = array(
                                'name' => $this->security->get_csrf_token_name(),
                                'hash' => $this->security->get_csrf_hash()
                            );
                            ?>
                            <input type="hidden" name="<?= $csrf['name']; ?>" value="<?= $csrf['hash']; ?>" />

                            <div class="row">
                                <div class="col-md-6">
                                    <input name="Name" type="text" class="q-form-control" placeholder="Full Name *"
                                        required>
                                </div>
                                <div class="col-md-6">
                                    <input name="Email" type="email" class="q-form-control"
                                        placeholder="Business Email *" required>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <input name="Mobile" type="text" class="q-form-control"
                                        placeholder="10-Digit Mobile Number *" required maxlength="10" minlength="10">
                                </div>
                                <div class="col-md-6">
                                    <select name="Enquiry" class="q-form-control" required aria-label="Service Needed">
                                        <option value="">Select Service (Qatar Branch)</option>
                                        <option>For Software Development</option>
                                        <option>For Website Development</option>
                                        <option>For Mobile Application Development</option>
                                        <option>For Digital Marketing</option>
                                        <option>For ERP &amp; CRM</option>
                                        <option>For Graphics Designing</option>
                                        <option>For Domain &amp; Hosting</option>
                                        <option>Any Other</option>
                                    </select>
                                </div>
                            </div>

                            <div>
                                <textarea name="Message" class="q-form-control"
                                    placeholder="Tell us about your Qatar business project, goals &amp; timeline..."
                                    maxlength="250" required></textarea>
                            </div>

                            <div class="mb-3">
                                <div class="g-recaptcha" data-sitekey="<?= RECAPTCHA_SITE_KEY ?>"
                                    data-callback="submitQatarForm"></div>
                            </div>

                            <button type="submit" id="qatarSubmitBtn" class="q-btn-send">
                                <i class="fas fa-spinner fa-spin d-none"></i>
                                <i class="fas fa-paper-plane"></i> Submit Inquiry
                            </button>
                            <p class="form-messege mt-2 mb-0"></p>
                        </form>
                        <script>
                            function submitQatarForm() {
                                var btn = document.getElementById('qatarSubmitBtn');
                                if (btn) btn.disabled = false;
                            }
                        </script>
                    </div>
                </div>
            </div>

            <!-- CTA BANNER -->
            <div class="cta-project-banner">
                <div class="row align-items-center">
                    <div class="col-lg-8 col-md-12 mb-3 mb-lg-0">
                        <h2 class="cta-banner-title">Ready to Scale Your Business in Qatar?</h2>
                        <p class="cta-banner-sub mb-0">Partner with DigiCoders Technologies for reliable software, web,
                            mobile, and digital marketing solutions.</p>
                    </div>
                    <div class="col-lg-4 col-md-12 text-lg-right">
                        <div class="d-inline-flex flex-wrap justify-content-center" style="gap: 10px;">
                            <a href="<?= base_url('Home/RequestProposal') ?>" class="cta-consult-btn">
                                Get a Quote <i class="fas fa-arrow-right"></i>
                            </a>
                            <a href="<?= base_url('Home/ContactUs') ?>" class="cta-consult-btn"
                                style="background: rgba(255,255,255,0.16); color: #ffffff !important; border: 1px solid rgba(255,255,255,0.35);">
                                Contact Us
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <?php include('include/jslinks.php') ?>
    <?php include('include/project_enquiry_modal.php') ?>
    <?php include('include/footer.php') ?>
</body>

</html>