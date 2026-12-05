<!DOCTYPE html>
<html lang="en">

<head>
    <title>Products | Best IT Company in Lucknow - DigiCoders</title>
    <meta name="description"
        content="Explore ready-to-deploy software products, mobile apps, and website solutions by DigiCoders including Pharmacy &amp; Medical Store Website, School ERP, Hospital Software, Billing, CRM, and Ecommerce.">
    <?php include('include/headerlinks.php') ?>
    <style>
        .dg-products-section {
            padding: 64px 0 80px;
            background: #f8fafc;
        }

        .dg-products-intro {
            max-width: 760px;
            margin: 0 auto 42px;
            text-align: center;
        }

        .dg-products-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: #eff6ff;
            color: #086AD8;
            border: 1px solid #bfdbfe;
            font-size: 13px;
            font-weight: 700;
            padding: 6px 16px;
            border-radius: 999px;
            margin-bottom: 12px;
        }

        .dg-products-heading {
            font-size: 32px;
            font-weight: 800;
            color: #0f172a;
            margin-bottom: 10px;
        }

        .dg-products-heading span {
            color: #086AD8;
        }

        .dg-prod-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            overflow: hidden;
            height: 100%;
            display: flex;
            flex-direction: column;
            box-shadow: 0 8px 24px rgba(15, 23, 42, 0.05);
            transition: transform 0.28s ease, box-shadow 0.28s ease, border-color 0.28s ease;
            text-decoration: none !important;
        }

        .dg-prod-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 18px 36px rgba(8, 106, 216, 0.12);
            border-color: #93c5fd;
        }

        .dg-prod-card--featured {
            border-color: #10b981;
            box-shadow: 0 10px 28px rgba(4, 106, 56, 0.1);
        }

        .dg-prod-card--featured:hover {
            border-color: #046a38;
            box-shadow: 0 18px 38px rgba(4, 106, 56, 0.16);
        }

        .dg-prod-thumb {
            position: relative;
            height: 215px;
            background: #f1f5f9;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .dg-prod-thumb img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.35s ease;
        }

        .dg-prod-card:hover .dg-prod-thumb img {
            transform: scale(1.04);
        }

        .dg-prod-pharmacy-thumb {
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, #f0fdf4 0%, #eff6ff 100%);
            padding: 20px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            border-bottom: 1px solid #e2e8f0;
        }

        .dg-prod-pharmacy-icon {
            width: 68px;
            height: 68px;
            border-radius: 18px;
            background: #046a38;
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 30px;
            margin-bottom: 12px;
            box-shadow: 0 10px 24px rgba(4, 106, 56, 0.22);
        }

        .dg-prod-tag {
            position: absolute;
            top: 12px;
            right: 12px;
            background: #046a38;
            color: #ffffff;
            font-size: 11px;
            font-weight: 700;
            padding: 4px 11px;
            border-radius: 999px;
            letter-spacing: 0.3px;
            box-shadow: 0 4px 12px rgba(4, 106, 56, 0.25);
        }

        .dg-prod-body {
            padding: 20px 22px 22px;
            display: flex;
            flex-direction: column;
            flex-grow: 1;
        }

        .dg-prod-title {
            font-size: 18px;
            font-weight: 700;
            color: #0f172a;
            line-height: 1.38;
            margin-bottom: 8px;
        }

        .dg-prod-sub {
            font-size: 13.5px;
            color: #64748b;
            line-height: 1.55;
            margin-bottom: 18px;
            flex-grow: 1;
        }

        .dg-prod-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding-top: 14px;
            border-top: 1px dashed #e2e8f0;
        }

        .dg-prod-cta {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            font-size: 14px;
            font-weight: 700;
            color: #086AD8;
            transition: gap 0.2s ease, color 0.2s ease;
        }

        .dg-prod-card--featured .dg-prod-cta {
            color: #046a38;
        }

        .dg-prod-card:hover .dg-prod-cta {
            gap: 11px;
        }

        .dg-prod-pill-mini {
            font-size: 11.5px;
            font-weight: 600;
            color: #475569;
            background: #f1f5f9;
            padding: 4px 10px;
            border-radius: 999px;
        }

        .dg-prod-actions {
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .dg-prod-action-btn {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
            color: #ffffff !important;
            text-decoration: none !important;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .dg-prod-action-btn--wa {
            background: #16a34a;
            box-shadow: 0 4px 10px rgba(22, 163, 74, 0.25);
        }

        .dg-prod-action-btn--call {
            background: #dc2626;
            box-shadow: 0 4px 10px rgba(220, 38, 38, 0.25);
        }

        .dg-prod-action-btn:hover {
            transform: translateY(-2px) scale(1.06);
        }

        .dg-products-help {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 18px;
            padding: 30px 24px;
            margin-top: 32px;
            text-align: center;
            box-shadow: 0 8px 24px rgba(15, 23, 42, 0.04);
        }

        @media (max-width: 767.98px) {
            .dg-products-section {
                padding: 44px 0 56px;
            }

            .dg-products-heading {
                font-size: 25px;
            }

            .dg-prod-thumb {
                height: 195px;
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
                        <h1 class="breadcrumb-title">Products</h1>
                        <ul class="breadcrumb-list">
                            <li class="breadcrumb-item"><a href="<?= base_url() ?>Home/Index">Home</a></li>
                            <li class="breadcrumb-item active">Products</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- breadcrumb-area end -->

    <div class="site-wrapper-reveal">
        <section class="dg-products-section">
            <div class="container">
                <div class="dg-products-intro">
                    <span class="dg-products-badge"><i class="fas fa-cubes"></i> Ready-Made &amp; Custom Software Solutions</span>
                    <h2 class="dg-products-heading">Our Digital <span>Products &amp; Software</span></h2>
                    <p style="font-size: 15.5px; color: #475569; line-height: 1.65; margin: 0;">
                        Explore complete product details, features, modules, and live demo options across our specialized software, website, and mobile application solutions.
                    </p>
                </div>

                <div class="row">
                    <!-- Pharmacy / Medical Store Website Card -->
                    <div class="col-lg-4 col-md-6 mb-4 wow move-up">
                        <div class="dg-prod-card">
                            <a href="<?= base_url('pharmacy-website-development-uttar-pradesh') ?>" class="dg-prod-thumb" style="text-decoration: none;">
                                <!-- Upload your product image at: public/uploads/product/pharmacy-website.jpg -->
                                <img data-src="<?= base_url('public/uploads/product/pharmacy-website.jpg') ?>"
                                    src="<?= base_url('public') ?>/assets/images/loader2.jpg"
                                    onerror="this.onerror=null;this.src='<?= base_url('public/assets/images/loader2.jpg') ?>';"
                                    class="lazy img-fluid"
                                    title="Pharmacy &amp; Medical Store Website Development"
                                    alt="Pharmacy &amp; Medical Store Website Development" />
                            </a>
                            <div class="dg-prod-body">
                                <a href="<?= base_url('pharmacy-website-development-uttar-pradesh') ?>" style="text-decoration: none;">
                                    <h3 class="dg-prod-title">Pharmacy &amp; Medical Store Website Development</h3>
                                </a>
                                <p class="dg-prod-sub">
                                    Complete customizable Pharmacy &amp; Medical Store Website Development with modern responsive interface, admin dashboard, and DigiCoders technical support.
                                </p>
                                <div class="dg-prod-footer">
                                    <a href="<?= base_url('pharmacy-website-development-uttar-pradesh') ?>" class="dg-prod-cta">View Full Details <i class="fas fa-arrow-right"></i></a>
                                    <div class="dg-prod-actions">
                                        <a href="https://api.whatsapp.com/send?phone=919198483820&text=<?= urlencode('Hello DigiCoders Technologies, I want details for Pharmacy & Medical Store Website Development.') ?>"
                                            target="_blank" rel="noopener noreferrer" class="dg-prod-action-btn dg-prod-action-btn--wa" title="WhatsApp Inquiry" aria-label="WhatsApp Inquiry">
                                            <i class="fab fa-whatsapp"></i>
                                        </a>
                                        <a href="tel:+919198483820" class="dg-prod-action-btn dg-prod-action-btn--call" title="Call Now" aria-label="Call Now">
                                            <i class="fas fa-phone-alt"></i>
                                        </a>
                                    </div>
                                    <span class="dg-prod-pill-mini">Customizable</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <?php foreach ($product as $data):
                        $product_title = trim($data->title);
                        $product_slug = url_title($product_title, '-', TRUE) . '-' . $data->id;
                        $product_url = base_url('product/' . $product_slug);
                        $product_wa = urlencode('Hello DigiCoders Technologies, I want details for ' . $product_title . '.');
                    ?>
                        <div class="col-lg-4 col-md-6 mb-4 wow move-up">
                            <div class="dg-prod-card">
                                <a href="<?= $product_url ?>" class="dg-prod-thumb" style="text-decoration: none;">
                                    <img data-src="<?= base_url('public/uploads/product/') . $data->img ?>"
                                        src="<?= base_url('public') ?>/assets/images/loader2.jpg"
                                        class="lazy img-fluid"
                                        title="<?= htmlspecialchars($product_title) ?>"
                                        alt="<?= htmlspecialchars($product_title) ?>" />
                                </a>
                                <div class="dg-prod-body">
                                    <a href="<?= $product_url ?>" style="text-decoration: none;">
                                        <h3 class="dg-prod-title"><?= htmlspecialchars($product_title) ?></h3>
                                    </a>
                                    <p class="dg-prod-sub">
                                        Complete customizable <?= htmlspecialchars($product_title) ?> with modern responsive interface, admin dashboard, and DigiCoders technical support.
                                    </p>
                                    <div class="dg-prod-footer">
                                        <a href="<?= $product_url ?>" class="dg-prod-cta">View Full Details <i class="fas fa-arrow-right"></i></a>
                                        <div class="dg-prod-actions">
                                            <a href="https://api.whatsapp.com/send?phone=919198483820&text=<?= $product_wa ?>"
                                                target="_blank" rel="noopener noreferrer" class="dg-prod-action-btn dg-prod-action-btn--wa" title="WhatsApp Inquiry" aria-label="WhatsApp Inquiry">
                                                <i class="fab fa-whatsapp"></i>
                                            </a>
                                            <a href="tel:+919198483820" class="dg-prod-action-btn dg-prod-action-btn--call" title="Call Now" aria-label="Call Now">
                                                <i class="fas fa-phone-alt"></i>
                                            </a>
                                        </div>
                                        <span class="dg-prod-pill-mini">Customizable</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <div class="dg-products-help">
                    <h4 style="font-size: 22px; font-weight: 700; color: #0f172a; margin-bottom: 8px;">Need Any Custom Website, Software, or Mobile App?</h4>
                    <p style="font-size: 14.5px; color: #64748b; margin-bottom: 18px;">Talk to our technical team for custom features, integration, and live demo scheduling.</p>
                    <a href="<?= base_url() ?>Home/ContactUs" class="ht-btn ht-btn-md">Contact Us</a>
                </div>
            </div>
        </section>

        <!--========== Call to Action Area Start ============-->
        <div class="cta-image-area_one section-space--ptb_80 cta-bg-image_one">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-xl-8 col-lg-7">
                        <div class="cta-content md-text-center">
                            <h3 class="heading text-white">Assess your business potentials and find opportunities <span class="text-color-secondary">for bigger success</span></h3>
                        </div>
                    </div>
                    <div class="col-xl-4 col-lg-5">
                        <div class="cta-button-group--one text-center">
                            <a href="tel:9198483820" class="btn btn--white btn-one"><span class="btn-icon mr-2"><i class="far fa-comment-alt-dots"></i></span> Let's talk</a>
                            <a href="<?= base_url() ?>Home/ContactUs" class="btn btn--secondary btn-two"><span class="btn-icon mr-2"><i class="far fa-info-circle"></i></span> Get info</a>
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
