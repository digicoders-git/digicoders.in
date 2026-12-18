<!DOCTYPE html>
<html lang="en">

<head>
    <title>Pharmacy Website Development in Uttar Pradesh | Medical Store Website - DigiCoders</title>
    <meta name="description"
        content="Medical stores and pharmacies in Uttar Pradesh can get a professional pharmacy website with drug licence details, pharmacist information, medicine catalogue, stock updates, QR code and responsive design from DigiCoders.">
    <meta name="keywords"
        content="Pharmacy Website Development, Medical Store Website, Chemist Website, Pharmacy Website in Uttar Pradesh, Medical Store Website Development, UP Pharmacy Website, Medicine Catalogue Website, Pharmacy Website with Admin Panel">
    <?php include('include/headerlinks.php') ?>
    <style>
        html {
            scroll-behavior: smooth;
        }

        .pw-section {
            padding: 58px 0;
        }

        .pw-section--gray {
            background: #f8fafc;
        }

        .pw-section--white {
            background: #ffffff;
        }

        .pw-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: #ecfdf5;
            color: #046a38;
            border: 1px solid #bbf7d0;
            font-size: 12.5px;
            font-weight: 700;
            padding: 5px 14px;
            border-radius: 999px;
            margin-bottom: 12px;
        }

        .pw-badge--blue {
            background: #eff6ff;
            color: #086AD8;
            border-color: #bfdbfe;
        }

        .pw-heading {
            font-size: 30px;
            font-weight: 800;
            color: #0f172a;
            line-height: 1.25;
            margin-bottom: 10px;
        }

        .pw-heading span {
            color: #086AD8;
        }

        .pw-heading span.pw-green {
            color: #046a38;
        }

        .pw-subheading {
            font-size: 15px;
            color: #475569;
            line-height: 1.55;
            max-width: 660px;
            margin: 0 auto;
        }

        /* Hero Section */
        .pw-hero {
            background: #ffffff;
            border-bottom: 1px solid #e2e8f0;
            padding: 44px 0 56px;
        }

        .pw-hero-title {
            font-size: 34px;
            font-weight: 800;
            color: #0f172a;
            line-height: 1.24;
            margin-bottom: 14px;
        }

        .pw-hero-desc {
            font-size: 15.5px;
            color: #334155;
            line-height: 1.6;
            margin-bottom: 16px;
        }

        .pw-hero-highlight {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: #eff6ff;
            border-left: 4px solid #086AD8;
            color: #0f172a;
            font-size: 14.5px;
            font-weight: 700;
            padding: 10px 16px;
            border-radius: 0 8px 8px 0;
            margin-bottom: 22px;
        }

        .pw-hero-highlight i {
            color: #086AD8;
        }

        .pw-cta-group {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 20px;
        }

        .pw-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            font-size: 14px;
            font-weight: 700;
            padding: 12px 20px;
            border-radius: 10px;
            text-decoration: none !important;
            transition: all 0.22s ease;
            border: 1.5px solid transparent;
            cursor: pointer;
            white-space: nowrap;
        }

        .pw-btn--primary {
            background: #086AD8;
            color: #ffffff !important;
            box-shadow: 0 8px 18px rgba(8, 106, 216, 0.22);
        }

        .pw-btn--primary:hover {
            background: #0653ad;
            transform: translateY(-2px);
        }

        .pw-btn--whatsapp {
            background: #046a38;
            color: #ffffff !important;
            box-shadow: 0 8px 18px rgba(4, 106, 56, 0.18);
        }

        .pw-btn--whatsapp:hover {
            background: #03542c;
            transform: translateY(-2px);
        }

        /* Highlighted Red Call Button */
        .pw-btn--call {
            background: #dc2626;
            color: #ffffff !important;
            box-shadow: 0 8px 20px rgba(220, 38, 38, 0.28);
        }

        .pw-btn--call:hover {
            background: #b91c1c;
            color: #ffffff !important;
            transform: translateY(-2px);
            box-shadow: 0 12px 24px rgba(220, 38, 38, 0.36);
        }

        .pw-trust-row {
            display: flex;
            flex-wrap: wrap;
            gap: 10px 18px;
            padding-top: 14px;
            border-top: 1px solid #e2e8f0;
        }

        .pw-trust-item {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 13px;
            font-weight: 600;
            color: #334155;
        }

        .pw-trust-item i {
            color: #046a38;
        }

        /* Quick Section Jump Strip */
        .pw-quick-nav {
            background: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
            padding: 11px 0;
        }

        .pw-quick-nav-list {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: center;
            gap: 8px 12px;
        }

        .pw-quick-link {
            font-size: 12.5px;
            font-weight: 600;
            color: #334155 !important;
            background: #ffffff;
            border: 1px solid #cbd5e1;
            border-radius: 999px;
            padding: 5px 13px;
            text-decoration: none !important;
            transition: all 0.2s ease;
        }

        .pw-quick-link:hover {
            background: #086AD8;
            border-color: #086AD8;
            color: #ffffff !important;
        }

        /* Hero Mockup Showcase */
        .pw-hero-visual {
            position: relative;
            padding: 8px 0 32px;
        }

        .pw-browser-frame {
            background: #ffffff;
            border: 1px solid #cbd5e1;
            border-radius: 16px;
            box-shadow: 0 22px 46px rgba(15, 23, 42, 0.1);
            overflow: hidden;
        }

        .pw-browser-topbar {
            background: #f1f5f9;
            padding: 9px 14px;
            border-bottom: 1px solid #e2e8f0;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
        }

        .pw-browser-dots {
            display: flex;
            gap: 6px;
        }

        .pw-browser-dots span {
            width: 9px;
            height: 9px;
            border-radius: 50%;
            background: #cbd5e1;
        }

        .pw-browser-dots span:nth-child(1) { background: #f87171; }
        .pw-browser-dots span:nth-child(2) { background: #fbbf24; }
        .pw-browser-dots span:nth-child(3) { background: #34d399; }

        .pw-browser-url {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 999px;
            padding: 4px 14px;
            font-size: 11.5px;
            color: #475569;
            font-weight: 600;
            flex: 1;
            max-width: 260px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .pw-browser-body {
            padding: 16px;
        }

        .pw-mock-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
            padding-bottom: 12px;
            border-bottom: 1px solid #f1f5f9;
            margin-bottom: 12px;
        }

        .pw-mock-brand {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .pw-mock-logo {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            background: #046a38;
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
        }

        .pw-mock-pill {
            font-size: 11px;
            font-weight: 700;
            color: #086AD8;
            background: #eff6ff;
            border: 1px solid #bfdbfe;
            padding: 4px 10px;
            border-radius: 999px;
        }

        .pw-mock-grid {
            display: grid;
            grid-template-columns: 1.2fr 0.8fr;
            gap: 12px;
            margin-bottom: 12px;
        }

        .pw-mock-box {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            padding: 11px;
        }

        .pw-mock-box h6 {
            font-size: 12px;
            font-weight: 700;
            color: #0f172a;
            margin-bottom: 8px;
        }

        .pw-mock-med-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-size: 11.5px;
            padding: 4px 0;
            border-bottom: 1px dashed #e2e8f0;
            color: #334155;
        }

        .pw-mock-med-item:last-child {
            border-bottom: none;
            padding-bottom: 0;
        }

        .pw-stock-ok {
            background: #ecfdf5;
            color: #046a38;
            font-size: 10.5px;
            font-weight: 700;
            padding: 2px 8px;
            border-radius: 999px;
        }

        .pw-phone-frame {
            position: absolute;
            right: -6px;
            bottom: 0;
            width: 170px;
            background: #ffffff;
            border: 4px solid #0f172a;
            border-radius: 22px;
            padding: 10px;
            box-shadow: 0 20px 40px rgba(15, 23, 42, 0.22);
            z-index: 3;
        }

        .pw-phone-notch {
            width: 50px;
            height: 5px;
            background: #cbd5e1;
            border-radius: 999px;
            margin: 0 auto 8px;
        }

        /* Visual Cards */
        .pw-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            padding: 22px 20px;
            height: 100%;
            box-shadow: 0 8px 22px rgba(15, 23, 42, 0.04);
            transition: transform 0.25s ease, box-shadow 0.25s ease, border-color 0.25s ease;
        }

        .pw-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 14px 30px rgba(15, 23, 42, 0.08);
            border-color: #93c5fd;
        }

        /* Enhanced Checklist Card */
        .pw-check-card {
            background: #ffffff;
            border: 1px solid #dbe4f0;
            border-top: 4px solid #086AD8;
            border-radius: 18px;
            padding: 22px 22px 18px;
            height: 100%;
            display: flex;
            flex-direction: column;
            box-shadow: 0 10px 26px rgba(15, 23, 42, 0.05);
            transition: transform 0.25s ease, box-shadow 0.25s ease, border-color 0.25s ease;
        }

        .pw-check-card--green {
            border-top-color: #046a38;
        }

        .pw-check-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 18px 36px rgba(8, 106, 216, 0.12);
        }

        .pw-check-card-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 14px;
        }

        .pw-check-card-num {
            font-size: 12px;
            font-weight: 800;
            color: #64748b;
            background: #f1f5f9;
            padding: 4px 11px;
            border-radius: 999px;
            letter-spacing: 0.5px;
        }

        .pw-check-card h3 {
            font-size: 18px;
            font-weight: 800;
            color: #0f172a;
            margin-bottom: 12px;
        }

        .pw-check-card-body {
            flex-grow: 1;
            margin-bottom: 16px;
        }

        .pw-card-quote-bar {
            padding-top: 14px;
            border-top: 1px dashed #e2e8f0;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
        }

        .pw-card-quote-meta {
            font-size: 12px;
            font-weight: 600;
            color: #64748b;
        }

        .pw-card-quote-btn {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            background: #dc2626;
            color: #ffffff !important;
            font-size: 13px;
            font-weight: 700;
            padding: 8px 15px;
            border-radius: 999px;
            text-decoration: none !important;
            box-shadow: 0 6px 16px rgba(220, 38, 38, 0.25);
            transition: background 0.2s ease, transform 0.2s ease;
            white-space: nowrap;
        }

        .pw-card-quote-btn:hover {
            background: #b91c1c;
            color: #ffffff !important;
            transform: translateY(-1px);
        }

        /* Guideline / Awareness Box */
        .pw-disclaimer-box {
            background: #fffbeb;
            border: 1px solid #fde68a;
            border-left: 5px solid #d97706;
            border-radius: 12px;
            padding: 16px 20px;
            margin-top: 24px;
            display: flex;
            align-items: flex-start;
            gap: 12px;
        }

        .pw-disclaimer-box i {
            color: #d97706;
            font-size: 19px;
            margin-top: 2px;
            flex-shrink: 0;
        }

        .pw-disclaimer-box p {
            margin: 0;
            font-size: 13.5px;
            color: #78350f;
            line-height: 1.6;
            font-weight: 500;
        }

        .pw-card-icon {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            background: #eff6ff;
            color: #086AD8;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            margin-bottom: 12px;
        }

        .pw-card-icon--green {
            background: #ecfdf5;
            color: #046a38;
        }

        .pw-card-icon--red {
            background: #fef2f2;
            color: #dc2626;
        }

        .pw-card h3 {
            font-size: 17px;
            font-weight: 700;
            color: #0f172a;
            margin-bottom: 8px;
        }

        .pw-card p {
            font-size: 13.5px;
            color: #475569;
            line-height: 1.5;
            margin-bottom: 0;
        }

        /* Visual Tile Grid for Regulatory Awareness */
        .pw-info-tile {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 14px 16px;
            display: flex;
            align-items: center;
            gap: 12px;
            height: 100%;
            box-shadow: 0 4px 12px rgba(15, 23, 42, 0.03);
        }

        .pw-info-tile-icon {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            background: #ecfdf5;
            color: #046a38;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
            flex-shrink: 0;
        }

        .pw-info-tile-text {
            font-size: 13.5px;
            font-weight: 600;
            color: #0f172a;
            line-height: 1.35;
        }

        .pw-hospital-note {
            background: #eff6ff;
            border: 1px solid #bfdbfe;
            border-radius: 16px;
            padding: 24px;
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .pw-hospital-tags {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-top: 12px;
        }

        .pw-hospital-tag {
            background: #ffffff;
            border: 1px solid #93c5fd;
            color: #086AD8;
            font-size: 12.5px;
            font-weight: 700;
            padding: 5px 12px;
            border-radius: 8px;
        }

        .pw-check-list {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .pw-check-list li {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 13.5px;
            color: #334155;
            margin-bottom: 6px;
        }

        .pw-check-list li:last-child {
            margin-bottom: 0;
        }

        .pw-check-list li i {
            color: #046a38;
            font-size: 12px;
            flex-shrink: 0;
        }

        .pw-cat-badges {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
            margin-top: 8px;
        }

        .pw-cat-badge {
            background: #f1f5f9;
            color: #0f172a;
            font-size: 11.5px;
            font-weight: 600;
            padding: 4px 9px;
            border-radius: 6px;
        }

        /* Interactive Demo Section */
        .pw-demo-shell {
            background: #ffffff;
            border: 1px solid #cbd5e1;
            border-radius: 20px;
            box-shadow: 0 18px 46px rgba(15, 23, 42, 0.08);
            overflow: hidden;
        }

        .pw-demo-bar {
            background: #f1f5f9;
            border-bottom: 1px solid #e2e8f0;
            padding: 12px 20px;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
        }

        .pw-demo-notice {
            background: #fef3c7;
            color: #92400e;
            font-size: 12px;
            font-weight: 700;
            padding: 4px 12px;
            border-radius: 999px;
        }

        .pw-demo-content {
            padding: 22px;
        }

        .pw-demo-filter-btn {
            background: #f1f5f9;
            border: 1px solid #e2e8f0;
            color: #334155;
            font-size: 12.5px;
            font-weight: 600;
            padding: 5px 13px;
            border-radius: 999px;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .pw-demo-filter-btn.active,
        .pw-demo-filter-btn:hover {
            background: #086AD8;
            border-color: #086AD8;
            color: #ffffff;
        }

        .pw-demo-table th {
            font-size: 12px;
            text-transform: uppercase;
            color: #475569;
            background: #f8fafc;
        }

        .pw-demo-table td {
            font-size: 13px;
            vertical-align: middle;
            color: #0f172a;
        }

        /* Step Timeline Cards */
        .pw-step-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            padding: 22px 20px;
            height: 100%;
            box-shadow: 0 8px 22px rgba(15, 23, 42, 0.04);
            text-align: center;
        }

        .pw-step-num {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: #086AD8;
            color: #ffffff;
            font-size: 12.5px;
            font-weight: 700;
            padding: 4px 14px;
            border-radius: 999px;
            margin-bottom: 12px;
        }

        /* Lead Form Section */
        .pw-form-wrapper {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 20px;
            padding: 32px;
            box-shadow: 0 16px 40px rgba(15, 23, 42, 0.07);
        }

        .pw-input {
            width: 100%;
            border: 1.5px solid #cbd5e1;
            border-radius: 10px;
            padding: 12px 14px;
            font-size: 15px;
            color: #0f172a;
            background: #ffffff;
            transition: border-color 0.2s ease;
        }

        .pw-input:focus {
            outline: none;
            border-color: #086AD8;
            box-shadow: 0 0 0 3px rgba(8, 106, 216, 0.12);
        }

        .pw-label {
            font-size: 13.5px;
            font-weight: 600;
            color: #1e293b;
            margin-bottom: 6px;
            display: block;
        }

        /* FAQ Accordion */
        .pw-faq-item {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            margin-bottom: 10px;
            overflow: hidden;
            transition: border-color 0.2s ease;
        }

        .pw-faq-item.open {
            border-color: #93c5fd;
        }

        .pw-faq-btn {
            width: 100%;
            text-align: left;
            background: #ffffff;
            border: none;
            padding: 15px 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            font-size: 15px;
            font-weight: 700;
            color: #0f172a;
            cursor: pointer;
        }

        .pw-faq-btn i {
            color: #086AD8;
            transition: transform 0.25s ease;
            flex-shrink: 0;
        }

        .pw-faq-btn[aria-expanded="true"] i {
            transform: rotate(180deg);
        }

        .pw-faq-body {
            padding: 0 20px 15px;
            font-size: 14px;
            color: #475569;
            line-height: 1.55;
            display: none;
        }

        .pw-faq-item.open .pw-faq-body {
            display: block;
        }

        /* Final CTA */
        .pw-final-cta {
            background: #f0fdf4;
            border-top: 1px solid #bbf7d0;
            border-bottom: 1px solid #bbf7d0;
            padding: 56px 0;
            text-align: center;
        }

        @media (max-width: 991.98px) {
            .pw-hero-title { font-size: 28px; }
            .pw-phone-frame {
                position: static;
                width: 100%;
                max-width: 240px;
                margin: 18px auto 0;
            }
        }

        @media (max-width: 767.98px) {
            .pw-section { padding: 42px 0; }
            .pw-hero { padding: 34px 0 42px; }
            .pw-hero-title, .pw-heading { font-size: 24px; }
            .pw-mock-grid { grid-template-columns: 1fr; }
            .pw-form-wrapper { padding: 22px 18px; }
            .pw-btn { width: 100%; }
        }
    </style>
</head>

<body>
    <?php include('include/header.php') ?>

    <!-- =========================================================
         1. HERO SECTION
         ========================================================= -->
    <section class="pw-hero">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 mb-4 mb-lg-0">
                    <span class="pw-badge"><i class="fas fa-laptop-medical"></i> Medical Store Website Development &bull; UP</span>
                    <h1 class="pw-hero-title">
                        Professional Website for Your Medical Store &amp; Pharmacy
                    </h1>
                    <p class="pw-hero-desc">
                        Launch a clean website for your chemist shop, medical store, or hospital pharmacy in Uttar Pradesh—showing drug licence, pharmacist details, store location, and medicine stock in one place.
                    </p>
                    <div class="pw-hero-highlight">
                        <i class="fas fa-check-circle"></i>
                        <span>Start your pharmacy's digital presence today.</span>
                    </div>

                    <div class="pw-cta-group">
                        <button type="button" data-toggle="modal" data-target="#exampleModal" class="pw-btn pw-btn--primary">
                            <i class="fas fa-globe"></i> Get Your Pharmacy Website
                        </button>
                        <a href="https://api.whatsapp.com/send?phone=919198483820&text=Hello%20DigiCoders%20Technologies%2C%20I%20want%20to%20get%20a%20Medical%20Store%20%2F%20Pharmacy%20Website%20developed."
                            target="_blank" rel="noopener noreferrer" class="pw-btn pw-btn--whatsapp">
                            <i class="fab fa-whatsapp"></i> WhatsApp Us
                        </a>
                        <a href="tel:+919198483820" class="pw-btn pw-btn--call">
                            <i class="fas fa-phone-alt"></i> Call Now
                        </a>
                    </div>

                    <div class="pw-trust-row">
                        <span class="pw-trust-item"><i class="fas fa-capsules"></i> Medicine Search</span>
                        <span class="pw-trust-item"><i class="fas fa-qrcode"></i> Counter QR Code</span>
                        <span class="pw-trust-item"><i class="fas fa-user-shield"></i> Easy Admin Panel</span>
                    </div>
                </div>

                <!-- Visual Desktop + Mobile Mockup -->
                <div class="col-lg-6">
                    <div class="pw-hero-visual">
                        <div class="pw-browser-frame">
                            <div class="pw-browser-topbar">
                                <div class="pw-browser-dots"><span></span><span></span><span></span></div>
                                <div class="pw-browser-url"><i class="fas fa-lock text-success mr-1"></i> https://yourmedicalstore.in</div>
                                <span style="font-size: 11px; color: #046a38; font-weight: 700;">Live Preview</span>
                            </div>
                            <div class="pw-browser-body">
                                <div class="pw-mock-header">
                                    <div class="pw-mock-brand">
                                        <div class="pw-mock-logo"><i class="fas fa-plus"></i></div>
                                        <div>
                                            <div style="font-size: 14px; font-weight: 800; color: #0f172a;">Your Medical Store</div>
                                            <div style="font-size: 11px; color: #64748b;">Licence &bull; Pharmacist &bull; Stock</div>
                                        </div>
                                    </div>
                                    <span class="pw-mock-pill"><i class="fas fa-sync-alt mr-1"></i> Weekly Stock</span>
                                </div>

                                <div class="pw-mock-grid">
                                    <div class="pw-mock-box">
                                        <h6><i class="fas fa-pills text-primary mr-1"></i> Medicine Stock</h6>
                                        <div class="pw-mock-med-item"><span>Generic &amp; Brand Items</span><span class="pw-stock-ok">In Stock</span></div>
                                        <div class="pw-mock-med-item"><span>OTC &amp; Wellness Care</span><span class="pw-stock-ok">Available</span></div>
                                        <div class="pw-mock-med-item"><span>Medical Devices</span><span class="pw-stock-ok">Updated</span></div>
                                    </div>

                                    <div class="pw-mock-box">
                                        <h6><i class="fas fa-user-md text-success mr-1"></i> Pharmacist</h6>
                                        <div style="font-size: 11.5px; font-weight: 700; color: #0f172a;">Registered Profile</div>
                                        <div style="font-size: 11px; color: #475569; margin-bottom: 6px;">Reg. No. &amp; Photo</div>
                                        <div style="background: #ffffff; border: 1px dashed #cbd5e1; border-radius: 6px; padding: 5px; text-align: center; font-size: 10.5px; color: #046a38; font-weight: 700;">
                                            <i class="fas fa-id-card mr-1"></i> Drug Licence Card
                                        </div>
                                    </div>
                                </div>

                                <div style="background: #eff6ff; border: 1px solid #bfdbfe; border-radius: 8px; padding: 7px 12px; display: flex; align-items: center; justify-content: space-between; font-size: 11.5px; color: #1e3a8a; font-weight: 600;">
                                    <span><i class="fas fa-search mr-1"></i> Catalogue &bull; Map &bull; WhatsApp</span>
                                    <span>Mobile Ready</span>
                                </div>
                            </div>
                        </div>

                        <div class="pw-phone-frame">
                            <div class="pw-phone-notch"></div>
                            <div style="background: #ecfdf5; border-radius: 8px; padding: 8px; text-align: center; margin-bottom: 8px;">
                                <div style="font-size: 10px; font-weight: 800; color: #046a38;">SCAN COUNTER QR</div>
                                <i class="fas fa-qrcode" style="font-size: 34px; color: #0f172a; margin: 4px 0;"></i>
                                <div style="font-size: 9.5px; color: #475569;">Open Store Website</div>
                            </div>
                            <div style="font-size: 10px; font-weight: 700; color: #0f172a; margin-bottom: 3px;"><i class="fas fa-check text-success mr-1"></i> Licence Info</div>
                            <div style="font-size: 10px; font-weight: 700; color: #0f172a; margin-bottom: 3px;"><i class="fas fa-check text-success mr-1"></i> Live Stock</div>
                            <div style="font-size: 10px; font-weight: 700; color: #0f172a;"><i class="fas fa-check text-success mr-1"></i> Pharmacist</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Quick Jump Navigation Strip -->
    <nav class="pw-quick-nav" aria-label="Page Sections">
        <div class="container">
            <div class="pw-quick-nav-list">
                <a href="#regulatory-awareness" class="pw-quick-link">UP FSDA Info</a>
                <a href="#pharmacy-checklist" class="pw-quick-link">Checklist</a>
                <a href="#pharmacy-features" class="pw-quick-link">Features</a>
                <a href="#pharmacy-demo-preview" class="pw-quick-link">Live Demo</a>
                <a href="#how-it-works" class="pw-quick-link">Process</a>
                <a href="#pharmacy-faqs" class="pw-quick-link">FAQs</a>
                <a href="#pharmacy-inquiry-form" class="pw-quick-link" style="background: #eff6ff; color: #086AD8 !important; border-color: #bfdbfe;">Get Callback</a>
            </div>
        </div>
    </nav>

    <!-- =========================================================
         2. VISUAL UP FSDA INFO SECTION
         ========================================================= -->
    <section class="pw-section pw-section--gray" id="regulatory-awareness">
        <div class="container">
            <div class="text-center mb-4">
                <span class="pw-badge pw-badge--blue"><i class="fas fa-info-circle"></i> Key Information</span>
                <h2 class="pw-heading">UP FSDA Pharmacy Website <span>Key Highlights</span></h2>
            </div>

            <div class="row align-items-stretch">
                <div class="col-lg-8 mb-4 mb-lg-0">
                    <div class="row">
                        <div class="col-sm-6 col-md-4 mb-3">
                            <div class="pw-info-tile">
                                <div class="pw-info-tile-icon"><i class="fas fa-globe"></i></div>
                                <div class="pw-info-tile-text">Dedicated Store Website</div>
                            </div>
                        </div>
                        <div class="col-sm-6 col-md-4 mb-3">
                            <div class="pw-info-tile">
                                <div class="pw-info-tile-icon"><i class="fas fa-id-card"></i></div>
                                <div class="pw-info-tile-text">Drug Licence Number &amp; Type</div>
                            </div>
                        </div>
                        <div class="col-sm-6 col-md-4 mb-3">
                            <div class="pw-info-tile">
                                <div class="pw-info-tile-icon"><i class="fas fa-user-check"></i></div>
                                <div class="pw-info-tile-text">Licence Holder &amp; Address</div>
                            </div>
                        </div>
                        <div class="col-sm-6 col-md-4 mb-3">
                            <div class="pw-info-tile">
                                <div class="pw-info-tile-icon"><i class="fas fa-user-md"></i></div>
                                <div class="pw-info-tile-text">Pharmacist Name &amp; Reg. No.</div>
                            </div>
                        </div>
                        <div class="col-sm-6 col-md-4 mb-3">
                            <div class="pw-info-tile">
                                <div class="pw-info-tile-icon"><i class="fas fa-portrait"></i></div>
                                <div class="pw-info-tile-text">Pharmacist Photo (Consent)</div>
                            </div>
                        </div>
                        <div class="col-sm-6 col-md-4 mb-3">
                            <div class="pw-info-tile">
                                <div class="pw-info-tile-icon"><i class="fas fa-boxes"></i></div>
                                <div class="pw-info-tile-text">Weekly Medicine Stock</div>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="pw-info-tile">
                                <div class="pw-info-tile-icon"><i class="fas fa-qrcode"></i></div>
                                <div class="pw-info-tile-text">Website URL &amp; Scannable QR Code at Store Counter</div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="pw-hospital-note">
                        <span class="pw-badge mb-2" style="align-self: flex-start;"><i class="fas fa-hospital"></i> Hospital Pharmacies</span>
                        <h4 style="font-size: 18px; font-weight: 700; color: #0f172a; margin-bottom: 8px;">Hospital Pharmacy Extras</h4>
                        <p style="font-size: 13.5px; color: #334155; margin-bottom: 0;">Extra product fields reported where applicable:</p>
                        <div class="pw-hospital-tags">
                            <span class="pw-hospital-tag">PTR / PTC Price</span>
                            <span class="pw-hospital-tag">Manufacturer</span>
                            <span class="pw-hospital-tag">Brand Name</span>
                            <span class="pw-hospital-tag">Generic Name</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- =========================================================
         3. PHARMACY WEBSITE CHECKLIST (ENHANCED VISUAL CARDS)
         ========================================================= -->
    <section class="pw-section pw-section--white" id="pharmacy-checklist">
        <div class="container">
            <div class="text-center mb-4">
                <span class="pw-badge"><i class="fas fa-tasks"></i> Visual Checklist</span>
                <h2 class="pw-heading">What Goes on Your <span>Pharmacy Website?</span></h2>
            </div>

            <div class="row">
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="pw-check-card">
                        <div class="pw-check-card-top">
                            <div class="pw-card-icon mb-0"><i class="fas fa-file-medical"></i></div>
                            <span class="pw-check-card-num">01 &bull; LICENCE</span>
                        </div>
                        <h3>Drug Licence Details</h3>
                        <div class="pw-check-card-body">
                            <ul class="pw-check-list">
                                <li><i class="fas fa-check-circle"></i><span>Licence number &amp; category</span></li>
                                <li><i class="fas fa-check-circle"></i><span>Licence holder name</span></li>
                                <li><i class="fas fa-check-circle"></i><span>Licensed shop verification view</span></li>
                            </ul>
                        </div>
                        <div class="pw-card-quote-bar">
                            <span class="pw-card-quote-meta">Included Feature</span>
                            <a href="tel:+919198483820" class="pw-card-quote-btn"><i class="fas fa-phone-alt"></i> Get Quote</a>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="pw-check-card pw-check-card--green">
                        <div class="pw-check-card-top">
                            <div class="pw-card-icon pw-card-icon--green mb-0"><i class="fas fa-clinic-medical"></i></div>
                            <span class="pw-check-card-num">02 &bull; STORE</span>
                        </div>
                        <h3>Store Information</h3>
                        <div class="pw-check-card-body">
                            <ul class="pw-check-list">
                                <li><i class="fas fa-check-circle"></i><span>Store name, address &amp; timings</span></li>
                                <li><i class="fas fa-check-circle"></i><span>Contact number &amp; WhatsApp</span></li>
                                <li><i class="fas fa-check-circle"></i><span>Google Map directions link</span></li>
                            </ul>
                        </div>
                        <div class="pw-card-quote-bar">
                            <span class="pw-card-quote-meta">Included Feature</span>
                            <a href="tel:+919198483820" class="pw-card-quote-btn"><i class="fas fa-phone-alt"></i> Get Quote</a>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="pw-check-card">
                        <div class="pw-check-card-top">
                            <div class="pw-card-icon mb-0"><i class="fas fa-user-md"></i></div>
                            <span class="pw-check-card-num">03 &bull; PHARMACIST</span>
                        </div>
                        <h3>Registered Pharmacist</h3>
                        <div class="pw-check-card-body">
                            <ul class="pw-check-list">
                                <li><i class="fas fa-check-circle"></i><span>Name &amp; registration number</span></li>
                                <li><i class="fas fa-check-circle"></i><span>Photo (with consent) &amp; profile</span></li>
                                <li><i class="fas fa-check-circle"></i><span>Qualification &amp; duty info</span></li>
                            </ul>
                        </div>
                        <div class="pw-card-quote-bar">
                            <span class="pw-card-quote-meta">Included Feature</span>
                            <a href="tel:+919198483820" class="pw-card-quote-btn"><i class="fas fa-phone-alt"></i> Get Quote</a>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 mb-4 mb-lg-0">
                    <div class="pw-check-card pw-check-card--green">
                        <div class="pw-check-card-top">
                            <div class="pw-card-icon pw-card-icon--green mb-0"><i class="fas fa-boxes"></i></div>
                            <span class="pw-check-card-num">04 &bull; STOCK</span>
                        </div>
                        <h3>Medicine Stock</h3>
                        <div class="pw-check-card-body">
                            <ul class="pw-check-list">
                                <li><i class="fas fa-check-circle"></i><span>Medicine, brand &amp; generic name</span></li>
                                <li><i class="fas fa-check-circle"></i><span>Manufacturer &amp; category list</span></li>
                                <li><i class="fas fa-check-circle"></i><span>In-stock / available status</span></li>
                            </ul>
                        </div>
                        <div class="pw-card-quote-bar">
                            <span class="pw-card-quote-meta">Included Feature</span>
                            <a href="tel:+919198483820" class="pw-card-quote-btn"><i class="fas fa-phone-alt"></i> Get Quote</a>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 mb-4 mb-md-0">
                    <div class="pw-check-card">
                        <div class="pw-check-card-top">
                            <div class="pw-card-icon mb-0"><i class="fas fa-calendar-check"></i></div>
                            <span class="pw-check-card-num">05 &bull; UPDATES</span>
                        </div>
                        <h3>Weekly Stock Updates</h3>
                        <div class="pw-check-card-body">
                            <ul class="pw-check-list">
                                <li><i class="fas fa-check-circle"></i><span>Easy regular stock updates</span></li>
                                <li><i class="fas fa-check-circle"></i><span>Visible last updated date</span></li>
                                <li><i class="fas fa-check-circle"></i><span>Admin panel mobile access</span></li>
                            </ul>
                        </div>
                        <div class="pw-card-quote-bar">
                            <span class="pw-card-quote-meta">Included Feature</span>
                            <a href="tel:+919198483820" class="pw-card-quote-btn"><i class="fas fa-phone-alt"></i> Get Quote</a>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="pw-check-card pw-check-card--green">
                        <div class="pw-check-card-top">
                            <div class="pw-card-icon pw-card-icon--green mb-0"><i class="fas fa-qrcode"></i></div>
                            <span class="pw-check-card-num">06 &bull; QR CODE</span>
                        </div>
                        <h3>Website QR Code</h3>
                        <div class="pw-check-card-body">
                            <ul class="pw-check-list">
                                <li><i class="fas fa-check-circle"></i><span>Scan to open store website</span></li>
                                <li><i class="fas fa-check-circle"></i><span>Printable counter QR poster</span></li>
                                <li><i class="fas fa-check-circle"></i><span>Fast mobile browser opening</span></li>
                            </ul>
                        </div>
                        <div class="pw-card-quote-bar">
                            <span class="pw-card-quote-meta">Included Feature</span>
                            <a href="tel:+919198483820" class="pw-card-quote-btn"><i class="fas fa-phone-alt"></i> Get Quote</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- =========================================================
         4. FEATURES WE OFFER (CONCISE & VISUAL)
         ========================================================= -->
    <section class="pw-section pw-section--gray" id="pharmacy-features">
        <div class="container">
            <div class="text-center mb-4">
                <span class="pw-badge pw-badge--blue"><i class="fas fa-star"></i> Built for Medical Stores</span>
                <h2 class="pw-heading">Key Website <span>Features</span></h2>
            </div>

            <div class="row">
                <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
                    <div class="pw-card text-center">
                        <div class="pw-card-icon mx-auto"><i class="fas fa-laptop-medical"></i></div>
                        <h3>Pharmacy Website</h3>
                        <p>Clean responsive site for retail &amp; hospital pharmacies.</p>
                    </div>
                </div>

                <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
                    <div class="pw-card text-center">
                        <div class="pw-card-icon pw-card-icon--green mx-auto"><i class="fas fa-search"></i></div>
                        <h3>Medicine Search</h3>
                        <p>Find items by name, brand, or category quickly.</p>
                    </div>
                </div>

                <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
                    <div class="pw-card text-center">
                        <div class="pw-card-icon mx-auto"><i class="fas fa-clipboard-check"></i></div>
                        <h3>Stock Availability</h3>
                        <p>Live status with last updated date display.</p>
                    </div>
                </div>

                <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
                    <div class="pw-card text-center">
                        <div class="pw-card-icon pw-card-icon--green mx-auto"><i class="fas fa-user-tie"></i></div>
                        <h3>Pharmacist &amp; Licence</h3>
                        <p>Dedicated drug licence &amp; pharmacist profile block.</p>
                    </div>
                </div>

                <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
                    <div class="pw-card text-center">
                        <div class="pw-card-icon mx-auto"><i class="fab fa-whatsapp"></i></div>
                        <h3>WhatsApp &amp; Map</h3>
                        <p>Tap-to-call, WhatsApp chat &amp; Google Map directions.</p>
                    </div>
                </div>

                <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
                    <div class="pw-card text-center">
                        <div class="pw-card-icon pw-card-icon--green mx-auto"><i class="fas fa-mobile-alt"></i></div>
                        <h3>Mobile Ready</h3>
                        <p>Fast loading on phones, tablets &amp; desktops.</p>
                    </div>
                </div>

                <div class="col-lg-6 col-md-12 mb-4">
                    <div class="pw-card">
                        <div class="d-flex align-items-center mb-2" style="gap: 12px;">
                            <div class="pw-card-icon mb-0 flex-shrink-0"><i class="fas fa-th-large"></i></div>
                            <h3 class="mb-0">Configurable Medicine Catalogue</h3>
                        </div>
                        <div class="pw-cat-badges">
                            <span class="pw-cat-badge">OTC Products</span>
                            <span class="pw-cat-badge">Wellness</span>
                            <span class="pw-cat-badge">Medical Devices</span>
                            <span class="pw-cat-badge">Generic Medicines</span>
                            <span class="pw-cat-badge">Personal Care</span>
                        </div>
                        <p class="mt-2" style="font-size: 12.5px;">Configured per applicable laws &amp; licence (catalogue view does not imply online sale of restricted medicines).</p>
                    </div>
                </div>

                <div class="col-lg-6 col-md-6 mb-4 mb-lg-0">
                    <div class="pw-card d-flex align-items-center" style="gap: 14px;">
                        <div class="pw-card-icon pw-card-icon--green mb-0 flex-shrink-0"><i class="fas fa-qrcode"></i></div>
                        <div>
                            <h3 class="mb-1">Counter QR Code &amp; Poster</h3>
                            <p>Printable scannable QR code linked straight to your website.</p>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6 col-md-6">
                    <div class="pw-card">
                        <div class="d-flex align-items-center mb-2" style="gap: 12px;">
                            <div class="pw-card-icon mb-0 flex-shrink-0"><i class="fas fa-sliders-h"></i></div>
                            <h3 class="mb-0">Easy Admin Panel</h3>
                        </div>
                        <div class="pw-cat-badges">
                            <span class="pw-cat-badge">Medicines</span>
                            <span class="pw-cat-badge">Stock Status</span>
                            <span class="pw-cat-badge">Categories</span>
                            <span class="pw-cat-badge">PTR / PTC</span>
                            <span class="pw-cat-badge">Update Date</span>
                            <span class="pw-cat-badge">Pharmacist Info</span>
                            <span class="pw-cat-badge">Store Info</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- =========================================================
         5. INTERACTIVE DEMO PREVIEW
         ========================================================= -->
    <section class="pw-section pw-section--white" id="pharmacy-demo-preview">
        <div class="container">
            <div class="text-center mb-4">
                <span class="pw-badge"><i class="fas fa-desktop"></i> Interactive Demo</span>
                <h2 class="pw-heading">Live Sample <span>Website Preview</span></h2>
                <p class="pw-subheading">Test the search bar and category buttons below (fictional demo data only).</p>
            </div>

            <div class="pw-demo-shell">
                <div class="pw-demo-bar">
                    <div class="d-flex align-items-center gap-2">
                        <div class="pw-browser-dots"><span></span><span></span><span></span></div>
                        <span style="font-size: 13px; font-weight: 700; color: #0f172a; margin-left: 8px;">ArogyaCare Medical Store (Demo)</span>
                    </div>
                    <span class="pw-demo-notice"><i class="fas fa-info-circle mr-1"></i> Sample Demo Data</span>
                </div>

                <div class="pw-demo-content">
                    <div class="row">
                        <div class="col-lg-4 mb-4 mb-lg-0">
                            <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 14px; padding: 16px; margin-bottom: 14px;">
                                <div class="d-flex align-items-center gap-3 mb-2">
                                    <div style="width: 40px; height: 40px; border-radius: 10px; background: #046a38; color: #fff; display: flex; align-items: center; justify-content: center; font-size: 18px; flex-shrink: 0;">
                                        <i class="fas fa-clinic-medical"></i>
                                    </div>
                                    <div>
                                        <h5 style="font-size: 15px; font-weight: 800; color: #0f172a; margin: 0;">ArogyaCare Chemists</h5>
                                        <small style="color: #64748b;">Aliganj, Lucknow (Sample)</small>
                                    </div>
                                </div>
                                <div style="font-size: 12.5px; color: #334155; border-top: 1px dashed #cbd5e1; padding-top: 8px; margin-top: 8px;">
                                    <div><strong>Licence:</strong> UP-LKO-DEMO-0000</div>
                                    <div><strong>Timings:</strong> 9 AM &ndash; 10 PM</div>
                                </div>
                            </div>

                            <div style="background: #eff6ff; border: 1px solid #bfdbfe; border-radius: 14px; padding: 14px; margin-bottom: 14px;">
                                <div style="font-size: 12.5px; font-weight: 800; color: #086AD8; margin-bottom: 6px;">
                                    <i class="fas fa-user-md mr-1"></i> Pharmacist (Sample)
                                </div>
                                <div style="font-size: 12.5px; color: #1e293b;">
                                    <div><strong>R. K. Verma</strong> &bull; Reg: UPPC-DEMO-0000</div>
                                </div>
                            </div>

                            <div style="background: #f8fafc; border: 1px dashed #94a3b8; border-radius: 14px; padding: 12px; text-align: center;">
                                <i class="fas fa-qrcode" style="font-size: 40px; color: #0f172a;"></i>
                                <div style="font-size: 12px; font-weight: 700; color: #0f172a; margin-top: 4px;">Counter QR Code</div>
                            </div>
                        </div>

                        <div class="col-lg-8">
                            <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 14px; padding: 18px; height: 100%;">
                                <div class="d-flex flex-wrap align-items-center justify-content-between mb-3" style="gap: 10px;">
                                    <div>
                                        <h5 style="font-size: 16px; font-weight: 800; color: #0f172a; margin: 0;">Medicine Stock Preview</h5>
                                        <small style="color: #046a38; font-weight: 600;"><i class="fas fa-calendar-alt mr-1"></i> Weekly Sync Demo</small>
                                    </div>
                                    <div style="min-width: 200px; flex: 1; max-width: 260px;">
                                        <input type="text" id="pwDemoSearch" class="pw-input" style="padding: 7px 12px; font-size: 13px;" placeholder="Search medicine...">
                                    </div>
                                </div>

                                <div class="d-flex flex-wrap mb-3" style="gap: 6px;" id="pwDemoFilters">
                                    <button type="button" class="pw-demo-filter-btn active" data-cat="all">All</button>
                                    <button type="button" class="pw-demo-filter-btn" data-cat="OTC Products">OTC</button>
                                    <button type="button" class="pw-demo-filter-btn" data-cat="Generic Medicines">Generic</button>
                                    <button type="button" class="pw-demo-filter-btn" data-cat="Wellness">Wellness</button>
                                    <button type="button" class="pw-demo-filter-btn" data-cat="Medical Devices">Devices</button>
                                </div>

                                <div class="table-responsive">
                                    <table class="table table-bordered bg-white mb-0 pw-demo-table" id="pwDemoTable">
                                        <thead>
                                            <tr>
                                                <th>Item (Demo)</th>
                                                <th>Generic / Type</th>
                                                <th>Company</th>
                                                <th>Stock</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr data-cat="Generic Medicines">
                                                <td><strong>Paracetamol 500mg</strong></td>
                                                <td>Paracetamol IP</td>
                                                <td>Sample Pharma</td>
                                                <td><span class="pw-stock-ok">In Stock</span></td>
                                            </tr>
                                            <tr data-cat="OTC Products">
                                                <td><strong>ORS Hydration Pack</strong></td>
                                                <td>Oral Salts</td>
                                                <td>Demo Care</td>
                                                <td><span class="pw-stock-ok">In Stock</span></td>
                                            </tr>
                                            <tr data-cat="Wellness">
                                                <td><strong>Multivitamin Cap</strong></td>
                                                <td>Vitamins</td>
                                                <td>Sample Health</td>
                                                <td><span class="pw-stock-ok">In Stock</span></td>
                                            </tr>
                                            <tr data-cat="Medical Devices">
                                                <td><strong>Digital Thermometer</strong></td>
                                                <td>Device</td>
                                                <td>MedTech Demo</td>
                                                <td><span class="pw-stock-ok">Available</span></td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                                <div id="pwDemoEmpty" class="text-center py-3" style="display: none; font-size: 13px; color: #64748b; background: #fff; border: 1px solid #e2e8f0; border-top: none;">
                                    No sample items match your search.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- =========================================================
         6. WHY CHOOSE DIGICODERS & 4 STEPS
         ========================================================= -->
    <section class="pw-section pw-section--gray" id="how-it-works">
        <div class="container">
            <div class="text-center mb-4">
                <span class="pw-badge pw-badge--blue"><i class="fas fa-award"></i> 1200+ Clients &bull; 8+ Years of Experinced Company</span>
                <h2 class="pw-heading">How It Works – <span>4 Simple Steps</span></h2>
            </div>

            <div class="row mb-5">
                <div class="col-lg-3 col-md-6 mb-4 mb-lg-0">
                    <div class="pw-step-card">
                        <span class="pw-step-num">Step 1</span>
                        <h3 style="font-size: 17px; font-weight: 700; color: #0f172a; margin-bottom: 6px;">Contact Us</h3>
                        <p style="font-size: 13.5px; color: #475569; margin: 0;">Send your name &amp; number or call us.</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-4 mb-lg-0">
                    <div class="pw-step-card">
                        <span class="pw-step-num" style="background: #046a38;">Step 2</span>
                        <h3 style="font-size: 17px; font-weight: 700; color: #0f172a; margin-bottom: 6px;">Share Details</h3>
                        <p style="font-size: 13.5px; color: #475569; margin: 0;">Share licence, pharmacist &amp; store info.</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-4 mb-md-0">
                    <div class="pw-step-card">
                        <span class="pw-step-num">Step 3</span>
                        <h3 style="font-size: 17px; font-weight: 700; color: #0f172a; margin-bottom: 6px;">Website Setup</h3>
                        <p style="font-size: 13.5px; color: #475569; margin: 0;">We build your website &amp; admin panel.</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="pw-step-card">
                        <span class="pw-step-num" style="background: #046a38;">Step 4</span>
                        <h3 style="font-size: 17px; font-weight: 700; color: #0f172a; margin-bottom: 6px;">Go Live + QR</h3>
                        <p style="font-size: 13.5px; color: #475569; margin: 0;">Launch live with login &amp; counter QR.</p>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-lg-3 col-md-6 mb-3 mb-lg-0">
                    <div class="pw-info-tile"><div class="pw-info-tile-icon"><i class="fas fa-check"></i></div><div class="pw-info-tile-text">Custom Pharmacy Design</div></div>
                </div>
                <div class="col-lg-3 col-md-6 mb-3 mb-lg-0">
                    <div class="pw-info-tile"><div class="pw-info-tile-icon"><i class="fas fa-check"></i></div><div class="pw-info-tile-text">SEO-Friendly Structure</div></div>
                </div>
                <div class="col-lg-3 col-md-6 mb-3 mb-md-0">
                    <div class="pw-info-tile"><div class="pw-info-tile-icon"><i class="fas fa-check"></i></div><div class="pw-info-tile-text">Admin &amp; Stock Control</div></div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="pw-info-tile"><div class="pw-info-tile-icon"><i class="fas fa-check"></i></div><div class="pw-info-tile-text">UP Support Team</div></div>
                </div>
            </div>
        </div>
    </section>

    <!-- =========================================================
         7. LEAD GENERATION FORM (NAME & 10-DIGIT MOBILE ONLY)
         ========================================================= -->
    <section class="pw-section pw-section--white" id="pharmacy-inquiry-form">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-5 mb-4 mb-lg-0">
                    <span class="pw-badge"><i class="fas fa-paper-plane"></i> Quick Callback</span>
                    <h2 class="pw-heading">Get Your Medical Store Website <span>Today</span></h2>
                    <p style="font-size: 15px; color: #475569; line-height: 1.6; margin-bottom: 20px;">
                        Just enter your Name and Mobile Number. Our team will call you with demo &amp; pricing details.
                    </p>

                    <a href="tel:+919198483820"
                        style="display: inline-flex; width: fit-content; align-items: center; gap: 8px; padding: 7px 13px; border: 1px solid #fecaca; background: #fffafa; border-radius: 10px; text-decoration: none; box-shadow: 0 3px 10px rgba(220, 38, 38, 0.08);">
                        <span style="width: 28px; height: 28px; border-radius: 8px; background: #fef2f2; color: #dc2626; display: inline-flex; align-items: center; justify-content: center; font-size: 12px; flex-shrink: 0;">
                            <i class="fas fa-phone-alt"></i>
                        </span>
                        <span>
                            <span style="display: block; font-size: 10.5px; color: #dc2626; font-weight: 700; line-height: 1.15;">Call Directly</span>
                            <span style="display: block; font-size: 13.5px; font-weight: 800; color: #0f172a; line-height: 1.25;">+91 9198483820</span>
                        </span>
                    </a>
                </div>

                <div class="col-lg-7">
                    <div class="pw-form-wrapper">
                        <form id="pharmacyEnquiryForm" action="<?= base_url('Home/SubmitForm/pharmacyEnquiry') ?>" method="post">
                            <?php
                            $csrf = array(
                                'name' => $this->security->get_csrf_token_name(),
                                'hash' => $this->security->get_csrf_hash()
                            );
                            ?>
                            <input type="hidden" name="<?= $csrf['name']; ?>" value="<?= $csrf['hash']; ?>" />

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="pw-label" for="pwName">Your Name <span class="text-danger">*</span></label>
                                    <input type="text" id="pwName" name="Name" class="pw-input" placeholder="Enter your full name" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="pw-label" for="pwMobile">Mobile Number <span class="text-danger">*</span></label>
                                    <input type="tel" id="pwMobile" name="Mobile" class="pw-input"
                                        placeholder="10 digits (starts with 6/7/8/9)"
                                        maxlength="10" minlength="10" pattern="[6-9][0-9]{9}" inputmode="numeric"
                                        oninput="this.value=this.value.replace(/[^0-9]/g,'').slice(0,10);" required>
                                </div>
                            </div>

                            <div class="d-flex flex-wrap align-items-center mt-2" style="gap: 10px;">
                                <button type="submit" id="pwSubmitBtn" class="pw-btn pw-btn--primary">
                                    <i class="fas fa-spinner fa-spin d-none" id="pwSubmitSpinner"></i>
                                    <i class="fas fa-paper-plane"></i> Submit Inquiry
                                </button>
                                <a href="https://api.whatsapp.com/send?phone=919198483820&text=Hello%20DigiCoders%20Technologies%2C%20I%20want%20a%20Medical%20Store%20Website."
                                    target="_blank" rel="noopener noreferrer" class="pw-btn pw-btn--whatsapp">
                                    <i class="fab fa-whatsapp"></i> WhatsApp Inquiry
                                </a>
                                <a href="tel:+919198483820" class="pw-btn pw-btn--call">
                                    <i class="fas fa-phone-alt"></i> Call DigiCoders
                                </a>
                            </div>
                            <div id="pwFormFeedback" class="mt-3" style="font-size: 14px; font-weight: 600;"></div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- =========================================================
         8. COMPACT FAQ SECTION
         ========================================================= -->
    <section class="pw-section pw-section--gray" id="pharmacy-faqs">
        <div class="container">
            <div class="text-center mb-4">
                <span class="pw-badge pw-badge--blue"><i class="fas fa-question-circle"></i> Quick Answers</span>
                <h2 class="pw-heading">Frequently Asked <span>Questions</span></h2>
            </div>

            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="pw-faq-item open">
                        <button type="button" class="pw-faq-btn" aria-expanded="true">
                            <span>1. Should every medical store have a website?</span>
                            <i class="fas fa-chevron-down"></i>
                        </button>
                        <div class="pw-faq-body">Yes—it helps customers find your shop, timings, and medicine stock easily, and aligns with recent UP FSDA website news reports.</div>
                    </div>
                    <div class="pw-faq-item">
                        <button type="button" class="pw-faq-btn" aria-expanded="false">
                            <span>2. What is the UP FSDA pharmacy website requirement?</span>
                            <i class="fas fa-chevron-down"></i>
                        </button>
                        <div class="pw-faq-body">Reports mention displaying drug licence details, store address, pharmacist info, weekly medicine stock updates, and a counter QR code. Confirm official rules with your local Drug Inspector.</div>
                    </div>
                    <div class="pw-faq-item">
                        <button type="button" class="pw-faq-btn" aria-expanded="false">
                            <span>3. How will Drug Licence details appear?</span>
                            <i class="fas fa-chevron-down"></i>
                        </button>
                        <div class="pw-faq-body">Shown clearly in a dedicated Licence &amp; Store section with your licence number, category, and holder name.</div>
                    </div>
                    <div class="pw-faq-item">
                        <button type="button" class="pw-faq-btn" aria-expanded="false">
                            <span>4. Can Pharmacist details and photo be shown?</span>
                            <i class="fas fa-chevron-down"></i>
                        </button>
                        <div class="pw-faq-body">Yes, name, registration number, and photo (with pharmacist consent) are shown cleanly.</div>
                    </div>
                    <div class="pw-faq-item">
                        <button type="button" class="pw-faq-btn" aria-expanded="false">
                            <span>5. Can we display Medicine Stock on the website?</span>
                            <i class="fas fa-chevron-down"></i>
                        </button>
                        <div class="pw-faq-body">Yes, organized by categories (OTC, Wellness, Medical Devices, Generic Medicines, Personal Care) per your licence.</div>
                    </div>
                    <div class="pw-faq-item">
                        <button type="button" class="pw-faq-btn" aria-expanded="false">
                            <span>6. How will stock be updated?</span>
                            <i class="fas fa-chevron-down"></i>
                        </button>
                        <div class="pw-faq-body">Through a simple Admin Panel login from mobile or desktop, showing the latest stock update date.</div>
                    </div>
                    <div class="pw-faq-item">
                        <button type="button" class="pw-faq-btn" aria-expanded="false">
                            <span>7. Will we get a Counter QR Code?</span>
                            <i class="fas fa-chevron-down"></i>
                        </button>
                        <div class="pw-faq-body">Yes, we provide a scannable QR code plus a printable counter poster linked to your website.</div>
                    </div>
                    <div class="pw-faq-item">
                        <button type="button" class="pw-faq-btn" aria-expanded="false">
                            <span>8. Will the website work on mobile phones?</span>
                            <i class="fas fa-chevron-down"></i>
                        </button>
                        <div class="pw-faq-body">Yes, 100% mobile-friendly and fast when scanned from any smartphone.</div>
                    </div>
                    <div class="pw-faq-item">
                        <button type="button" class="pw-faq-btn" aria-expanded="false">
                            <span>9. Will the medical store get an Admin Panel?</span>
                            <i class="fas fa-chevron-down"></i>
                        </button>
                        <div class="pw-faq-body">Yes—manage medicines, stock, categories, prices/PTR-PTC (if needed), pharmacist info, and store details yourself.</div>
                    </div>
                    <div class="pw-faq-item">
                        <button type="button" class="pw-faq-btn" aria-expanded="false">
                            <span>10. How long does it take to build the website?</span>
                            <i class="fas fa-chevron-down"></i>
                        </button>
                        <div class="pw-faq-body">Usually within a few working days once you share your store, licence, and pharmacist details.</div>
                    </div>
                    <div class="pw-faq-item">
                        <button type="button" class="pw-faq-btn" aria-expanded="false">
                            <span>11. Can it be built for a Hospital Pharmacy too?</span>
                            <i class="fas fa-chevron-down"></i>
                        </button>
                        <div class="pw-faq-body">Yes, with extra fields for manufacturer, brand name, generic name, and PTR/PTC pricing where applicable.</div>
                    </div>
                    <div class="pw-faq-item mb-0">
                        <button type="button" class="pw-faq-btn" aria-expanded="false">
                            <span>12. What details are needed to start?</span>
                            <i class="fas fa-chevron-down"></i>
                        </button>
                        <div class="pw-faq-body">Store name, address, phone, timings, drug licence info, registered pharmacist details/photo (consent), and initial medicine list.</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- =========================================================
         9. FINAL CTA SECTION
         ========================================================= -->
    <section class="pw-final-cta">
        <div class="container">
            <span class="pw-badge"><i class="fas fa-rocket"></i> Take Your Store Digital</span>
            <h2 class="pw-heading" style="max-width: 720px; margin-left: auto; margin-right: auto;">
                Make Your Medical Store <span class="pw-green">Digital Today.</span>
            </h2>
            <p class="pw-subheading mb-4">
                Display your store info, pharmacist profile, medicine catalogue, and weekly stock updates cleanly online.
            </p>
            <div class="pw-cta-group justify-content-center mb-0">
                <button type="button" data-toggle="modal" data-target="#exampleModal" class="pw-btn pw-btn--primary">
                    <i class="fas fa-globe"></i> Get Pharmacy Website
                </button>
                <a href="https://api.whatsapp.com/send?phone=919198483820&text=Hello%20DigiCoders%20Technologies%2C%20I%20want%20to%20make%20a%20Pharmacy%20Website."
                    target="_blank" rel="noopener noreferrer" class="pw-btn pw-btn--whatsapp">
                    <i class="fab fa-whatsapp"></i> WhatsApp Now
                </a>
                <a href="tel:+919198483820" class="pw-btn pw-btn--call">
                    <i class="fas fa-phone-alt"></i> Call Now
                </a>
            </div>
        </div>
    </section>

    <?php include('include/jslinks.php') ?>
    <?php include('include/footer.php') ?>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // 1. Demo Medicine Catalogue Filter & Search
            var searchInput = document.getElementById('pwDemoSearch');
            var filterBtns = document.querySelectorAll('#pwDemoFilters .pw-demo-filter-btn');
            var rows = document.querySelectorAll('#pwDemoTable tbody tr');
            var emptyNotice = document.getElementById('pwDemoEmpty');
            var activeCat = 'all';

            function applyDemoFilter() {
                var query = (searchInput ? searchInput.value : '').toLowerCase().trim();
                var visibleCount = 0;

                rows.forEach(function (row) {
                    var rowCat = row.getAttribute('data-cat') || '';
                    var rowText = row.textContent.toLowerCase();
                    var matchesCat = (activeCat === 'all' || rowCat === activeCat);
                    var matchesSearch = (!query || rowText.indexOf(query) !== -1);
                    var show = (matchesCat && matchesSearch);
                    row.style.display = show ? '' : 'none';
                    if (show) visibleCount++;
                });

                if (emptyNotice) {
                    emptyNotice.style.display = (visibleCount === 0) ? 'block' : 'none';
                }
            }

            if (searchInput) {
                searchInput.addEventListener('input', applyDemoFilter);
            }

            filterBtns.forEach(function (btn) {
                btn.addEventListener('click', function () {
                    filterBtns.forEach(function (b) { b.classList.remove('active'); });
                    btn.classList.add('active');
                    activeCat = btn.getAttribute('data-cat') || 'all';
                    applyDemoFilter();
                });
            });

            // 2. FAQ Accordion
            var faqBtns = document.querySelectorAll('.pw-faq-btn');
            faqBtns.forEach(function (btn) {
                btn.addEventListener('click', function () {
                    var item = btn.closest('.pw-faq-item');
                    var isOpen = item.classList.contains('open');
                    item.classList.toggle('open', !isOpen);
                    btn.setAttribute('aria-expanded', isOpen ? 'false' : 'true');
                });
            });

            // 3. Name + 10-digit (starting 6/7/8/9) Mobile Lead Form Submission
            var form = document.getElementById('pharmacyEnquiryForm');
            if (form) {
                form.addEventListener('submit', function (e) {
                    e.preventDefault();
                    var nameInput = document.getElementById('pwName');
                    var mobileInput = document.getElementById('pwMobile');
                    var submitBtn = document.getElementById('pwSubmitBtn');
                    var spinner = document.getElementById('pwSubmitSpinner');
                    var feedback = document.getElementById('pwFormFeedback');

                    var nameVal = (nameInput ? nameInput.value : '').trim();
                    var mobileVal = (mobileInput ? mobileInput.value : '').replace(/\D+/g, '');

                    if (!nameVal || !/^[6-9]\d{9}$/.test(mobileVal)) {
                        var valMsg = 'Please enter your Name and a valid 10-digit Mobile Number starting with 9, 8, 7, or 6.';
                        if (typeof iziToast !== 'undefined') {
                            iziToast.error({ title: 'Invalid Input', message: valMsg, position: 'topRight' });
                        }
                        if (feedback) {
                            feedback.style.color = '#dc2626';
                            feedback.textContent = valMsg;
                        }
                        return;
                    }

                    var formData = new FormData(form);
                    submitBtn.disabled = true;
                    if (spinner) spinner.classList.remove('d-none');
                    if (feedback) feedback.innerHTML = '';

                    fetch(form.action, {
                        method: 'POST',
                        headers: { 'X-Requested-With': 'XMLHttpRequest' },
                        body: formData
                    })
                    .then(function (res) { return res.json(); })
                    .then(function (data) {
                        submitBtn.disabled = false;
                        if (spinner) spinner.classList.add('d-none');

                        if (data.status === 'success') {
                            form.reset();
                            if (typeof iziToast !== 'undefined') {
                                iziToast.success({ title: data.title || 'Success', message: data.msg, position: 'topRight' });
                            }
                            if (feedback) {
                                feedback.style.color = '#046a38';
                                feedback.textContent = data.msg;
                            }
                        } else {
                            if (typeof iziToast !== 'undefined') {
                                iziToast.error({ title: data.title || 'Error', message: data.msg, position: 'topRight' });
                            }
                            if (feedback) {
                                feedback.style.color = '#dc2626';
                                feedback.textContent = data.msg || 'Please check your input and try again.';
                            }
                        }
                    })
                    .catch(function () {
                        submitBtn.disabled = false;
                        if (spinner) spinner.classList.add('d-none');
                        var errMsg = 'Unable to submit right now. Please WhatsApp or Call +91 9198483820.';
                        if (typeof iziToast !== 'undefined') {
                            iziToast.error({ title: 'Network Error', message: errMsg, position: 'topRight' });
                        }
                        if (feedback) {
                            feedback.style.color = '#dc2626';
                            feedback.textContent = errMsg;
                        }
                    });
                });
            }
        });
    </script>
</body>

</html>
