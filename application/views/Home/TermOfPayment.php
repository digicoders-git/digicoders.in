<!DOCTYPE html>
<html lang="en">
<head>
    <title>Payment &amp; Terms Of Payment | Best IT Company in Lucknow - DigiCoders</title>
    <meta name="description" content="Official company payment details, ICICI Bank &amp; Central Bank of India account information, QR payment, and Terms of Payment for DigiCoders Technologies Private Limited.">
    <?php include('include/headerlinks.php') ?>
    <style>
        .tp-page-wrapper {
            background: #f8fafc;
            padding: 60px 0 80px;
        }

        .tp-section-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(8, 106, 216, 0.1);
            color: #086AD8;
            font-size: 13px;
            font-weight: 600;
            padding: 6px 14px;
            border-radius: 999px;
            margin-bottom: 12px;
        }

        .tp-section-title {
            font-size: 32px;
            font-weight: 700;
            color: #0f172a;
            line-height: 1.3;
            margin-bottom: 12px;
        }

        .tp-section-subtitle {
            color: #475569;
            font-size: 15.5px;
            line-height: 1.65;
            max-width: 720px;
            margin: 0 auto;
        }

        /* Accepted Modes Banner */
        .tp-overview-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 18px;
            padding: 28px 32px;
            box-shadow: 0 10px 30px rgba(15, 23, 42, 0.05);
            margin-bottom: 42px;
        }

        .tp-modes-list {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 16px;
        }

        .tp-mode-pill {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: #f1f5f9;
            color: #0f172a;
            border: 1px solid #e2e8f0;
            border-radius: 999px;
            padding: 7px 14px;
            font-size: 13.5px;
            font-weight: 500;
        }

        .tp-mode-pill i {
            color: #046a38;
        }

        .tp-pay-online-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            background: #086AD8;
            color: #ffffff !important;
            font-weight: 600;
            font-size: 15px;
            padding: 14px 28px;
            border-radius: 10px;
            text-decoration: none !important;
            box-shadow: 0 10px 22px rgba(8, 106, 216, 0.25);
            transition: all 0.25s ease;
            white-space: nowrap;
        }

        .tp-pay-online-btn:hover {
            background: #0653ad;
            transform: translateY(-2px);
        }

        /* Installment Cards */
        .tp-installments-section {
            margin-bottom: 52px;
        }

        .tp-step-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            padding: 26px 24px;
            height: 100%;
            box-shadow: 0 8px 24px rgba(15, 23, 42, 0.04);
            position: relative;
            transition: transform 0.25s ease, box-shadow 0.25s ease;
        }

        .tp-step-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 16px 34px rgba(15, 23, 42, 0.08);
        }

        .tp-step-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 16px;
        }

        .tp-step-num {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            background: rgba(8, 106, 216, 0.1);
            color: #086AD8;
            font-weight: 700;
            font-size: 17px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .tp-step-percent {
            background: #ecfdf5;
            color: #046a38;
            border: 1px solid #a7f3d0;
            font-weight: 700;
            font-size: 14px;
            padding: 5px 14px;
            border-radius: 999px;
        }

        .tp-step-card h5 {
            font-size: 18px;
            font-weight: 700;
            color: #0f172a;
            margin-bottom: 8px;
        }

        .tp-step-card p {
            color: #475569;
            font-size: 14.5px;
            line-height: 1.6;
            margin: 0;
        }

        /* Bank Cards & QR Card */
        .tp-gst-strip {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
            color: #ffffff;
            border-radius: 14px;
            padding: 16px 24px;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px 24px;
            margin-bottom: 28px;
        }

        .tp-gst-item {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 14.5px;
        }

        .tp-gst-item i {
            color: #34d399;
        }

        .tp-bank-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 12px 30px rgba(15, 23, 42, 0.05);
            margin-bottom: 24px;
        }

        .tp-bank-card--primary {
            border-color: #f97316;
            box-shadow: 0 14px 36px rgba(249, 115, 22, 0.09);
        }

        .tp-bank-header {
            padding: 18px 24px;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            border-bottom: 1px solid #f1f5f9;
        }

        .tp-bank-header--icici {
            background: linear-gradient(135deg, #9a3412 0%, #ea580c 100%);
            color: #ffffff;
        }

        .tp-bank-header--cbi {
            background: linear-gradient(135deg, #086AD8 0%, #0f4c81 100%);
            color: #ffffff;
        }

        .tp-bank-title-wrap {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .tp-bank-icon {
            width: 42px;
            height: 42px;
            border-radius: 10px;
            background: rgba(255, 255, 255, 0.18);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            color: #ffffff;
            flex-shrink: 0;
        }

        .tp-bank-header h4 {
            margin: 0;
            font-size: 18px;
            font-weight: 700;
            color: #ffffff;
        }

        .tp-bank-header small {
            display: block;
            font-size: 12.5px;
            color: rgba(255, 255, 255, 0.88);
        }

        .tp-bank-badge {
            background: rgba(255, 255, 255, 0.2);
            color: #ffffff;
            font-size: 12px;
            font-weight: 600;
            padding: 4px 12px;
            border-radius: 999px;
        }

        .tp-bank-body {
            padding: 20px 24px;
        }

        .tp-detail-row {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            padding: 12px 0;
            border-bottom: 1px dashed #e2e8f0;
        }

        .tp-detail-row:last-child {
            border-bottom: none;
            padding-bottom: 0;
        }

        .tp-detail-row:first-child {
            padding-top: 0;
        }

        .tp-detail-label {
            font-size: 13px;
            font-weight: 600;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 0.4px;
        }

        .tp-detail-value-wrap {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .tp-detail-value {
            font-size: 15px;
            font-weight: 700;
            color: #0f172a;
            word-break: break-word;
        }

        .tp-copy-btn {
            background: #f1f5f9;
            border: 1px solid #cbd5e1;
            color: #334155;
            font-size: 12px;
            font-weight: 600;
            padding: 4px 10px;
            border-radius: 6px;
            cursor: pointer;
            transition: all 0.2s ease;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .tp-copy-btn:hover {
            background: #086AD8;
            border-color: #086AD8;
            color: #ffffff;
        }

        .tp-copy-btn.copied {
            background: #046a38;
            border-color: #046a38;
            color: #ffffff;
        }

        /* QR Code Card */
        .tp-qr-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 18px;
            padding: 28px 24px;
            box-shadow: 0 12px 32px rgba(15, 23, 42, 0.06);
            text-align: center;
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .tp-qr-header h4 {
            font-size: 20px;
            font-weight: 700;
            color: #0f172a;
            margin-bottom: 6px;
        }

        .tp-qr-header p {
            font-size: 13.5px;
            color: #64748b;
            margin-bottom: 20px;
        }

        .tp-qr-frame {
            background: #f8fafc;
            border: 2px dashed #cbd5e1;
            border-radius: 16px;
            padding: 18px;
            margin: 0 auto 18px;
            width: 100%;
            max-width: 280px;
            aspect-ratio: 1 / 1;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
        }

        .tp-qr-image {
            width: 100%;
            height: 100%;
            object-fit: contain;
            border-radius: 10px;
            background: #ffffff;
        }

        .tp-qr-placeholder {
            display: none;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: #475569;
            padding: 12px;
        }

        .tp-qr-placeholder-icon {
            width: 72px;
            height: 72px;
            border-radius: 16px;
            background: rgba(8, 106, 216, 0.08);
            color: #086AD8;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 36px;
            margin-bottom: 14px;
        }

        .tp-qr-placeholder h6 {
            font-size: 15px;
            font-weight: 700;
            color: #0f172a;
            margin-bottom: 6px;
        }

        .tp-qr-placeholder p {
            font-size: 12.5px;
            line-height: 1.5;
            color: #64748b;
            margin: 0;
        }

        .tp-upi-apps {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 8px;
            margin-bottom: 18px;
        }

        .tp-upi-tag {
            font-size: 12px;
            font-weight: 600;
            color: #334155;
            background: #f1f5f9;
            border-radius: 6px;
            padding: 4px 10px;
        }

        .tp-support-box {
            background: #ecfdf5;
            border: 1px solid #a7f3d0;
            border-radius: 14px;
            padding: 20px 24px;
            margin-top: 30px;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
        }

        .tp-support-text h5 {
            font-size: 17px;
            font-weight: 700;
            color: #064e3b;
            margin-bottom: 4px;
        }

        .tp-support-text p {
            margin: 0;
            font-size: 14px;
            color: #047857;
        }

        .tp-support-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }

        .tp-support-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: #046a38;
            color: #ffffff !important;
            padding: 10px 18px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none !important;
            transition: background 0.2s ease;
        }

        .tp-support-btn:hover {
            background: #03542c;
        }

        .tp-support-btn--outline {
            background: #ffffff;
            color: #046a38 !important;
            border: 1px solid #046a38;
        }

        .tp-support-btn--outline:hover {
            background: #046a38;
            color: #ffffff !important;
        }

        @media (max-width: 767.98px) {
            .tp-page-wrapper {
                padding: 40px 0 56px;
            }

            .tp-section-title {
                font-size: 25px;
            }

            .tp-overview-card,
            .tp-bank-body,
            .tp-bank-header,
            .tp-qr-card {
                padding: 20px 18px;
            }

            .tp-pay-online-btn {
                width: 100%;
                margin-top: 16px;
            }

            .tp-detail-row {
                flex-direction: column;
                align-items: flex-start;
                gap: 4px;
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
                    <h2 class="breadcrumb-title">Payment &amp; Terms Of Payment</h2>
                    <ul class="breadcrumb-list">
                        <li class="breadcrumb-item"><a href="<?= base_url() ?>Home/Index">Home</a></li>
                        <li class="breadcrumb-item active">Terms Of Payment</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- breadcrumb-area end -->

<section class="tp-page-wrapper">
    <div class="container">

        <!-- Accepted Modes Overview -->
        <div class="tp-overview-card">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <span class="tp-section-badge"><i class="fas fa-shield-alt"></i> Official Billing &amp; Payment Options</span>
                    <h1 class="tp-section-title" style="font-size: 28px;">Flexible &amp; Transparent Payment Methods</h1>
                    <p class="mb-0" style="color: #475569; font-size: 15.5px; line-height: 1.65;">
                        We accept payment in all the ways like &ndash; By Cash, By Cheque, By Bank Transfer, By UPI or DD.
                    </p>
                    <div class="tp-modes-list">
                        <span class="tp-mode-pill"><i class="fas fa-university"></i> Bank Transfer (NEFT / IMPS / RTGS)</span>
                        <span class="tp-mode-pill"><i class="fas fa-qrcode"></i> UPI / QR Code</span>
                        <span class="tp-mode-pill"><i class="fas fa-credit-card"></i> Online Gateway</span>
                        <span class="tp-mode-pill"><i class="fas fa-money-check-alt"></i> Cheque / DD</span>
                        <span class="tp-mode-pill"><i class="fas fa-money-bill-wave"></i> Cash</span>
                    </div>
                </div>
                <div class="col-lg-4 text-lg-right mt-3 mt-lg-0">
                    <a href="https://rzp.io/l/pa3Rlt0qI" target="_blank" rel="noopener noreferrer" class="tp-pay-online-btn">
                        <i class="fas fa-lock"></i> Pay Online via Razorpay
                    </a>
                </div>
            </div>
        </div>

        <!-- Installment Schedule -->
        <div class="tp-installments-section">
            <div class="text-center mb-4">
                <span class="tp-section-badge"><i class="fas fa-tasks"></i> Milestone Billing Schedule</span>
                <h2 class="tp-section-title">Our Payment Terms</h2>
                <p class="tp-section-subtitle">Structured milestone-based billing designed for clarity and transparency across every stage of your project.</p>
            </div>
            <div class="row">
                <div class="col-lg-4 col-md-6 mb-4 mb-lg-0">
                    <div class="tp-step-card">
                        <div class="tp-step-top">
                            <span class="tp-step-num">01</span>
                            <span class="tp-step-percent">40% Advance</span>
                        </div>
                        <h5>Project Kickoff</h5>
                        <p>1st payment installment 40% in Advance to start the development.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 mb-4 mb-lg-0">
                    <div class="tp-step-card">
                        <div class="tp-step-top">
                            <span class="tp-step-num">02</span>
                            <span class="tp-step-percent">30% Milestone</span>
                        </div>
                        <h5>Development Progress</h5>
                        <p>2nd payment installment 30% at the time of completion of 60%-70% of working modules.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-12">
                    <div class="tp-step-card">
                        <div class="tp-step-top">
                            <span class="tp-step-num">03</span>
                            <span class="tp-step-percent">30% Final</span>
                        </div>
                        <h5>Full &amp; Final Delivery</h5>
                        <p>3rd Final payment of rest 30% will be at the time of completely delivering the full and final Project.</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Company Bank Details & QR Code Section -->
        <div class="text-center mb-4">
            <span class="tp-section-badge"><i class="fas fa-landmark"></i> Verified Company Accounts</span>
            <h2 class="tp-section-title">Company Bank Account &amp; QR Details</h2>
            <p class="tp-section-subtitle">Transfer directly to our verified corporate bank accounts or scan our official QR code below.</p>
        </div>

        <div class="tp-gst-strip">
            <div class="tp-gst-item">
                <i class="fas fa-building"></i>
                <span><strong>Legal Name:</strong> DIGICODERS TECHNOLOGIES PRIVATE LIMITED</span>
            </div>
            <div class="tp-gst-item">
                <i class="fas fa-file-invoice"></i>
                <span><strong>GST No.:</strong> 09AAHCD1032D1Z6</span>
                <button type="button" class="tp-copy-btn" data-copy="09AAHCD1032D1Z6" aria-label="Copy GST Number">
                    <i class="far fa-copy"></i> Copy
                </button>
            </div>
        </div>

        <div class="row align-items-stretch">
            <div class="col-lg-7">
                <!-- ICICI Bank Card -->
                <div class="tp-bank-card tp-bank-card--primary">
                    <div class="tp-bank-header tp-bank-header--icici">
                        <div class="tp-bank-title-wrap">
                            <div class="tp-bank-icon"><i class="fas fa-university"></i></div>
                            <div>
                                <h4>ICICI Bank Details</h4>
                                <small>Corporate Current Account</small>
                            </div>
                        </div>
                        <span class="tp-bank-badge">Primary Account</span>
                    </div>
                    <div class="tp-bank-body">
                        <div class="tp-detail-row">
                            <span class="tp-detail-label">A/C NAME</span>
                            <div class="tp-detail-value-wrap">
                                <span class="tp-detail-value">DIGICODERS TECHNOLOGIES PRIVATE LIMITED</span>
                                <button type="button" class="tp-copy-btn" data-copy="DIGICODERS TECHNOLOGIES PRIVATE LIMITED">
                                    <i class="far fa-copy"></i> Copy
                                </button>
                            </div>
                        </div>
                        <div class="tp-detail-row">
                            <span class="tp-detail-label">A/C No.</span>
                            <div class="tp-detail-value-wrap">
                                <span class="tp-detail-value">465105000270</span>
                                <button type="button" class="tp-copy-btn" data-copy="465105000270">
                                    <i class="far fa-copy"></i> Copy
                                </button>
                            </div>
                        </div>
                        <div class="tp-detail-row">
                            <span class="tp-detail-label">IFSC Code</span>
                            <div class="tp-detail-value-wrap">
                                <span class="tp-detail-value">ICIC0004651</span>
                                <button type="button" class="tp-copy-btn" data-copy="ICIC0004651">
                                    <i class="far fa-copy"></i> Copy
                                </button>
                            </div>
                        </div>
                        <div class="tp-detail-row">
                            <span class="tp-detail-label">Branch</span>
                            <div class="tp-detail-value-wrap">
                                <span class="tp-detail-value">ALIGANJ, SEC-J</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Central Bank of India Card -->
                <div class="tp-bank-card mb-lg-0">
                    <div class="tp-bank-header tp-bank-header--cbi">
                        <div class="tp-bank-title-wrap">
                            <div class="tp-bank-icon"><i class="fas fa-landmark"></i></div>
                            <div>
                                <h4>Central Bank of India</h4>
                                <small>Alternate Corporate Account</small>
                            </div>
                        </div>
                        <span class="tp-bank-badge">Verified Account</span>
                    </div>
                    <div class="tp-bank-body">
                        <div class="tp-detail-row">
                            <span class="tp-detail-label">A/c Holder Name</span>
                            <div class="tp-detail-value-wrap">
                                <span class="tp-detail-value">DigiCoders Technologies Private Limited</span>
                            </div>
                        </div>
                        <div class="tp-detail-row">
                            <span class="tp-detail-label">A/c Number</span>
                            <div class="tp-detail-value-wrap">
                                <span class="tp-detail-value">3755419817</span>
                                <button type="button" class="tp-copy-btn" data-copy="3755419817">
                                    <i class="far fa-copy"></i> Copy
                                </button>
                            </div>
                        </div>
                        <div class="tp-detail-row">
                            <span class="tp-detail-label">IFS Code</span>
                            <div class="tp-detail-value-wrap">
                                <span class="tp-detail-value">CBIN0280145</span>
                                <button type="button" class="tp-copy-btn" data-copy="CBIN0280145">
                                    <i class="far fa-copy"></i> Copy
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- QR Code Image Slot -->
            <div class="col-lg-5 mt-4 mt-lg-0">
                <div class="tp-qr-card">
                    <div class="tp-qr-header">
                        <h4>Scan &amp; Pay via QR Code</h4>
                        <p>Instant UPI transfer to DigiCoders Technologies Private Limited</p>
                    </div>

                    <div class="tp-qr-frame">
                        <!-- QR CODE IMAGE SLOT: Upload your QR code image as public/assets/images/payment-qr.png or update the src path below -->
                        <img src="<?= base_url('public/assets/images/payment-qr.png') ?>"
                             alt="DigiCoders Official Payment QR Code"
                             class="tp-qr-image"
                             onerror="this.style.display='none'; document.getElementById('qrPlaceholderBox').style.display='flex';" />

                        <div id="qrPlaceholderBox" class="tp-qr-placeholder">
                            <div class="tp-qr-placeholder-icon">
                                <i class="fas fa-qrcode"></i>
                            </div>
                            <h6>QR Code Image Space</h6>
                            <p>Upload your official QR code image at:<br><code>public/assets/images/payment-qr.png</code></p>
                        </div>
                    </div>

                    <div>
                        <div class="tp-upi-apps">
                            <span class="tp-upi-tag">Google Pay</span>
                            <span class="tp-upi-tag">PhonePe</span>
                            <span class="tp-upi-tag">Paytm</span>
                            <span class="tp-upi-tag">BHIM UPI</span>
                        </div>
                        <a href="https://rzp.io/l/pa3Rlt0qI" target="_blank" rel="noopener noreferrer" class="tp-pay-online-btn w-100">
                            <i class="fas fa-bolt"></i> Instant Online Payment
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Payment Confirmation Support Bar -->
        <div class="tp-support-box">
            <div class="tp-support-text">
                <h5><i class="fas fa-check-circle mr-2"></i>Payment Confirmation &amp; Billing Support</h5>
                <p>After completing your transfer, please share the transaction screenshot / UTR number with our billing team.</p>
            </div>
            <div class="tp-support-actions">
                <a href="tel:+919198483820" class="tp-support-btn">
                    <i class="fas fa-phone-alt"></i> Call 9198483820
                </a>
                <a href="mailto:info@digicoders.in" class="tp-support-btn tp-support-btn--outline">
                    <i class="fas fa-envelope"></i> info@digicoders.in
                </a>
            </div>
        </div>

    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var copyButtons = document.querySelectorAll('.tp-copy-btn[data-copy]');
    copyButtons.forEach(function (btn) {
        btn.addEventListener('click', function () {
            var text = btn.getAttribute('data-copy') || '';
            var markCopied = function () {
                var origHtml = btn.innerHTML;
                btn.classList.add('copied');
                btn.innerHTML = '<i class="fas fa-check"></i> Copied';
                setTimeout(function () {
                    btn.classList.remove('copied');
                    btn.innerHTML = origHtml;
                }, 1800);
            };

            if (navigator.clipboard && navigator.clipboard.writeText) {
                navigator.clipboard.writeText(text).then(markCopied).catch(function () {});
            } else {
                var temp = document.createElement('textarea');
                temp.value = text;
                temp.setAttribute('readonly', '');
                temp.style.position = 'absolute';
                temp.style.left = '-9999px';
                document.body.appendChild(temp);
                temp.select();
                document.execCommand('copy');
                document.body.removeChild(temp);
                markCopied();
            }
        });
    });
});
</script>

<?php include('include/jslinks.php') ?>
<?php include('include/footer.php') ?>
</body>
</html>
