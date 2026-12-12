<meta charset="utf-8">

<meta name="viewport" content="width=device-width, initial-scale=1">
<?php if (empty($has_custom_seo) && empty($blog) && empty($page)): ?>
    <meta name="keywords"
        content="Best Software Company in Lucknow, IT Company in Lucknow, Software Development, Web Development, Mobile App Development, CRM Solutions, Digital Marketing">
<?php endif; ?>
<meta name="theme-color" content="#006cd8">
<meta name="author" content="DigiCoders Technologies (P) Limited.">
<meta name="MobileOptimized" content="320">
<meta name="distribution" content="World Wide Web" />
<?php if (empty($has_custom_seo) && empty($blog) && empty($page)): ?>
    <meta property="og:image" content="<?= base_url() ?>public/assets/images/favicon-icon.png" />
    <meta property="og:image:secure_url" content="<?= base_url() ?>public/assets/images/favicon-icon.png" />
    <meta property="og:url" content="https://digicoders.in/" />
    <meta property="og:title" content="DigiCoders Technologies (P) Limited." />
<?php endif; ?>

<meta name="google-site-verification" content="IadmBNu_fQoB-3YJhdwwmF05VbB16bvK86LLmL3_gGQ" />
<link rel="canonical" href="<?= current_url() ?>">

<!-- Favicon -->
<link rel="icon" href="<?= base_url() ?>public/assets/images/favicon-icon.png">
<link rel="apple-touch-icon image_src" href="<?= base_url() ?>public/assets/images/favicon-icon.png">
<link rel="apple-touch-icon" sizes="180x180" href="<?= base_url() ?>public/assets/images/favicon-icon.png">

<!-- JSON-LD Structured Data -->
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "LocalBusiness",
  "name": "DigiCoders Technologies (P) Limited",
  "image": "<?= base_url('public/assets/images/favicon-icon.png') ?>",
  "@id": "https://digicoders.in/#organization",
  "url": "https://digicoders.in/",
  "telephone": "+919198483820",
  "priceRange": "$$",
  "address": {
    "@type": "PostalAddress",
    "addressLocality": "Lucknow",
    "addressRegion": "Uttar Pradesh",
    "addressCountry": "IN"
  }
}
</script>
<!-- Preconnect and Preload -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="preconnect" href="https://cdnjs.cloudflare.com">

<link rel="preload" as="style" href="<?= base_url() ?>public/assets/css/vendor/vendor.min.css">
<link rel="preload" as="style" href="<?= base_url() ?>public/assets/css/style.css">
<link rel="preload" as="style" href="https://fonts.googleapis.com/css?family=Poppins:300,400,500,700&display=swap">

<!-- Stylesheets-->
<link rel="stylesheet" href="<?= base_url() ?>public/assets/css/vendor/vendor.min.css">
<link rel="stylesheet" href="<?= base_url() ?>public/assets/css/plugins/plugins.min.css">
<!-- Main Style CSS -->
<link rel="stylesheet" href="<?= base_url() ?>public/assets/css/style.css">
<link rel="stylesheet" href="<?= base_url() ?>public/assets/css/CustomStyle.css?v=1.1.1" />
<link href="https://fonts.googleapis.com/css?family=Poppins:300,400,500,700&display=swap" rel="stylesheet" />
<link href="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert.min.css" rel="stylesheet" />
<link href="<?= base_url('public/assets') ?>/Mycss/ExternalCss.css" rel="stylesheet" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/izitoast/1.4.0/css/iziToast.min.css"
    integrity="sha512-O03ntXoVqaGUTAeAmvQ2YSzkCvclZEcPQu1eqloPaHfJ5RuNGiS4l+3duaidD801P50J28EHyonCV06CUlTSag=="
    crossorigin="anonymous" referrerpolicy="no-referrer" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"
    integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg=="
    crossorigin="anonymous" referrerpolicy="no-referrer" />
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@9/swiper-bundle.min.css" />
<style>
    .parsley-required {
        color: red;
    }

    html, body {
        overflow-x: hidden !important;
        max-width: 100% !important;
    }

    @media (max-width: 767px) {
        html, body {
            scrollbar-width: none !important;
            -ms-overflow-style: none !important;
        }
        html::-webkit-scrollbar, body::-webkit-scrollbar {
            display: none !important;
            width: 0 !important;
            height: 0 !important;
        }
    }

    .lg-toolbar .lg-close {
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        padding: 0 !important;
        line-height: 1 !important;
        text-align: center !important;
    }

    .blog-pages-wrapper .col-lg-8 img {
        max-width: 100%;
        height: auto !important;
        object-fit: contain;
        border-radius: 8px;
    }

    .wrap .ico-wrap {
        flex-shrink: 0 !important;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .wrap .ico-wrap img.marketing-icon {
        width: 64px !important;
        height: 64px !important;
        min-width: 64px !important;
        object-fit: contain !important;
    }

    .wrap-actions {
        display: flex;
        gap: 8px;
        margin-top: 14px;
        padding-top: 12px;
        border-top: 1px dashed #e2e8f0;
    }

    .wrap-btn-wa, .wrap-btn-call {
        flex: 1;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        padding: 7px 10px;
        border-radius: 6px;
        font-size: 12.5px;
        font-weight: 600;
        text-decoration: none !important;
        transition: all 0.2s ease;
    }

    .wrap-btn-wa {
        background: #e8f8f0;
        color: #00964C;
        border: 1px solid #b7ebcf;
    }

    .wrap-btn-wa:hover {
        background: #00964C;
        color: #ffffff;
    }

    .wrap-btn-call {
        background: #eaf4fc;
        color: #006DAB;
        border: 1px solid #bdddf5;
    }

    .wrap-btn-call:hover {
        background: #006DAB;
        color: #ffffff;
    }
</style>


<!-- Meta Pixel Code -->
<script>
    ! function (f, b, e, v, n, t, s) {
        if (f.fbq) return;
        n = f.fbq = function () {
            n.callMethod ?
                n.callMethod.apply(n, arguments) : n.queue.push(arguments)
        };
        if (!f._fbq) f._fbq = n;
        n.push = n;
        n.loaded = !0;
        n.version = '2.0';
        n.queue = [];
        t = b.createElement(e);
        t.async = !0;
        t.src = v;
        s = b.getElementsByTagName(e)[0];
        s.parentNode.insertBefore(t, s)
    }(window, document, 'script',
        'https://connect.facebook.net/en_US/fbevents.js');
    fbq('init', '772467344612291');
    fbq('track', 'PageView');
</script>
<noscript><img height="1" width="1" style="display:none" alt="img"
        src="https://www.facebook.com/tr?id=772467344612291&ev=PageView&noscript=1" /></noscript>
<!-- End Meta Pixel Code -->
<!-- Google Tag Manager -->
<script>
    (function (w, d, s, l, i) {
        w[l] = w[l] || [];
        w[l].push({
            'gtm.start': new Date().getTime(),
            event: 'gtm.js'
        });
        var f = d.getElementsByTagName(s)[0],
            j = d.createElement(s),
            dl = l != 'dataLayer' ? '&l=' + l : '';
        j.async = true;
        j.src =
            'https://www.googletagmanager.com/gtm.js?id=' + i + dl;
        f.parentNode.insertBefore(j, f);
    })(window, document, 'script', 'dataLayer', 'GTM-T9KRDCPP');
</script>
<!-- End Google Tag Manager -->
<!-- Google Tag Manager (noscript) -->
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-T9KRDCPP" height="0" width="0"
        style="display:none;visibility:hidden"></iframe></noscript>
<!-- End Google Tag Manager (noscript) -->