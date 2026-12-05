<!DOCTYPE html>
<html lang="en">

<head>
    <title>Contact Us | Best IT Company in Lucknow - DigiCoders</title>
    <meta name="description"
        content="Our experienced team can give you a best estimation for technology and budget for your requirement. Contact us for internet marketing and more!">
    <?php include('include/headerlinks.php') ?>
     <script>
    function submitregform() {
        document.getElementById('submitBtn').disabled = false
    }
    </script>
    <style>
        .teams-contact-section {
            padding: 90px 0;
            background: #f6f8fc;
        }

        /* =================== SECTION TITLE =================== */
        .section-title {
            text-align: center;
            margin-bottom: 70px;
        }

        .section-title h2 {
            font-size: 2.1rem;
            font-weight: 700;
            color: #1f2937;
            position: relative;
        }

        .section-title h2::after {
            content: "";
            width: 60px;
            height: 3px;
            background: #2563eb;
            display: block;
            margin: 15px auto 0;
            border-radius: 3px;
        }

        .section-title p {
            margin-top: 25px;
            max-width: 720px;
            margin-left: auto;
            margin-right: auto;
            color: #6b7280;
            font-size: 1rem;
            line-height: 1.7;
        }

        /* =================== GRID =================== */
        .teams-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 24px;
        }

        /* =================== CARD =================== */
        .team-card {
            background: #ffffff;
            border-radius: 10px;
            border: 1px solid #e5e7eb;
            transition: all 0.25s ease;
        }

        .team-card:hover {
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
            transform: translateY(-4px);
        }

        /* =================== HEADER =================== */
        .team-header {
            padding: 12px;
            font-size: 13px;
            text-transform: uppercase;
            font-weight: 600;
            color: #374151;
            background: #f9fafb;
            border-bottom: 1px solid #e5e7eb;
        }

        /* =================== BANNER =================== */
        .team-banner {
            position: relative;
            padding: 24px;
            min-height: 100px;
        }

        .banner-bg {
            display: none;
        }

        /* =================== TEXT =================== */
        .team-title {
            font-size: 20px;
            font-weight: 700;
            color: #111827;
        }

        .team-subtitle {
            font-size: 15px;
            font-weight: 600;
            color: #2563eb;
        }

        /* =================== ICON =================== */
        .banner-image {
            position: absolute;
            right: 20px;
            top: 25px;
            width: 44px;
            height: 44px;
            background: #eff6ff;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .banner-image i {
            font-size: 20px;
            color: #2563eb;
        }

        /* =================== CONTACT =================== */
        .team-contact {
            padding: 20px;
            border-top: 1px solid #e5e7eb;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .contact-column {
            text-align: center;
        }

        .phone-number {
            font-size: 15px;
            font-weight: 600;
            color: #111827;
            margin-bottom: 10px;
        }

        /* =================== BUTTONS =================== */
        .contact-buttons {
            display: flex;
            justify-content: center;
            gap: 10px;
        }

        .btn-contact {
            width: 30px;
            height: 30px;
            border-radius: 6px;
            font-size: 14px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: #ffffff;
            transition: 0.2s ease;
        }

        .btn-whatsapp {
            background: #0bc850ff;
        }

        .btn-call {
            background: #d81313ff;
        }

        .btn-contact:hover {
            opacity: 0.9;
        }

        /* =================== CONTACT INFO CARDS =================== */
        .conact-info-wrap {
            border-radius: 10px;
            border: 1px solid #e5e7eb;
            background: #ffffff;
            transition: 0.25s ease;
        }

        .conact-info-wrap:hover {
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08);
        }

        .conact-info-wrap h4 i {
            font-size: 28px;
            color: #2563eb;
            margin-bottom: 8px;
        }

        /* =================== RESPONSIVE =================== */
        @media (max-width: 1200px) {
            .teams-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 768px) {
            .teams-grid {
                grid-template-columns: 1fr;
            }

            .section-title h2 {
                font-size: 1.7rem;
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
                        <h2 class="breadcrumb-title">Contact us</h2>
                        <!-- breadcrumb-list start -->
                        <ul class="breadcrumb-list">
                            <li class="breadcrumb-item"><a href="../Home/Index">Home</a></li>
                            <li class="breadcrumb-item active">Contact us </li>
                        </ul>
                        <!-- breadcrumb-list end -->
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- breadcrumb-area end -->

    <div class="site-wrapper-reveal">
        <!--====================  Conact us Section Start ====================-->
        <div class="contact-us-section-wrappaer section-space--pt_100 section-space--pb_70">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-6 col-lg-6">
                        <div class="conact-us-wrap-one mb-30">
                            <h3 class="heading">Obtaining further <br>information by droping a <br><span
                                    class="text-color-primary">message to our experienced</span> IT professionals.</h3>
                            <div class="sub-heading">We're available for 16 hours a day!</div>
                            <div class="sub-heading">Contact will require a detailed analysis and assessment of your
                                plan. Our experienced team can give you a best esitimation for technology and budget for
                                your requirement.</div>
                        </div>
                    </div>

                    <div class="col-lg-6 col-lg-6">
                        <div class="contact-form-wrap">
                            <form id="contact" action="<?= base_url() ?>Home/SubmitForm/contactForm" method="post">
                                <?php
                                $csrf = array(
                                    'name' => $this->security->get_csrf_token_name(),
                                    'hash' => $this->security->get_csrf_hash()
                                );
                                ?>
                                <input type="hidden" name="<?= $csrf['name']; ?>" value="<?= $csrf['hash']; ?>" />
                                <div class="contact-form">
                                    <div class="contact-input">
                                        <div class="contact-inner">
                                            <input name="Name" type="text" placeholder="Name *" required
                                                autocomplete="off">
                                        </div>
                                        <div class="contact-inner">
                                            <input name="Email" type="email" placeholder="Email" autocomplete="off"
                                                required="required">
                                        </div>
                                    </div>
                                    <div class="contact-input">
                                        <div class="contact-inner">
                                            <input name="Mobile" type="number" placeholder="Phone Number *"
                                                required="required" autocomplete="off" maxlength="10" min="10">
                                        </div>
                                        <div class="contact-inner">
                                            <select name="Enquiry" class="select-item" autocomplete="off">
                                                <option value="">Your Enquiry for</option>
                                                <option>For Website Development</option>
                                                <option>For Software Development</option>
                                                <option>For Mobile Application Development</option>
                                                <option>For Graphics Designing</option>
                                                <option>For Digital Marketing</option>
                                                <option>For Domain &amp; Hosting</option>
                                                <option>For ERP &amp; CRM</option>
                                                <option>For Training Programs</option>
                                                <option>Any Other</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="contact-inner contact-message" autocomplete="off">
                                        <textarea name="Message" placeholder=" Please describe what you need."
                                            maxlength="250"></textarea>
                                    </div>
                                    <div class="col-lg-12">
                                        <label>Security Verification <span class="text-danger">*</span></label>
                                        <div class="g-recaptcha"
                                            data-sitekey="<?= RECAPTCHA_SITE_KEY ?>" data-callback="submitregform">
                                        </div>
                                    </div>
                                    <div class=" submit-btn mt-20">
                                        <button class="ht-btn ht-btn-md" id="submitBtn" type="submit"><i
                                                class="fas fa-spinner fa-spin d-none" ></i>&ensp;Send
                                            Your Message</button>
                                        <p class="form-messege"></p>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!--====================  Conact us Section End  ====================-->
        <!--====================  Conact us info Start ====================-->
        <!-- <div class="contact-us-info-wrappaer section-space--pb_100">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-4 col-md-6">
                        <div class="card">
                            <div class="conact-info-wrap mt-30 text-center">
                                <div class="card-body">
                                    <h4><i class="fa fa-map-marker"></i></h4>
                                    <h5 class="heading mb-20"> Address</h5>
                                    <ul class="conact-info__list">
                                        <li>2nd Floor, B-36, Sector O, Near Ram Ram Bank Chauraha, Aliganj, Lucknow,
                                            Uttar Pradesh, 226021</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6">
                        <div class="card">
                            <div class="conact-info-wrap mt-30 text-center">
                                <div class="card-body">
                                    <h4><i class="fa fa-phone"></i></h4>
                                    <h5 class="heading mb-20"> Phone No.</h5>
                                    <ul class="conact-info__list">
                                        <li>
                                            <a href="tel:9198483820">9198483820</a>, <a
                                                href="tel:0522-4235604">0522-4235604</a>,
                                            <a href="tel:6394296293">6394296293</a>, <a
                                                href="tel:9140967607">9140967607</a>,


                                        </li>
                                    </ul><br /><br />
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6">
                        <div class="card">
                            <div class="conact-info-wrap mt-30 text-center">
                                <div class="card-body">
                                    <h4><i class="fa fa-envelope"></i> </h4>
                                    <h5 class="heading mb-20">Email Address</h5>
                                    <ul class="conact-info__list">
                                        <li><a href="mailto:info@digicoders.in">info@digicoders.in</a></li>
                                        <li><a href="digicoderstech@gmail.com">digicoderstech@gmail.com</a></li>
                                    </ul><br /><br />
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div> -->
        <!--====================  Conact us info End  ====================-->

        <!--====================  Branch Locations & Maps Start ====================-->
        <section class="py-5" style="background: #f8fafc;">
            <div class="container py-2">
                <div class="text-center mb-5">
                    <h2 style="font-size: 32px; font-weight: 800; color: #0f172a; margin-bottom: 10px;">
                        Our <span style="color: #086AD8;">Branch Offices</span>
                    </h2>
                    <p style="font-size: 15.5px; color: #64748b; max-width: 660px; margin: 0 auto;">
                        Visit our offices or call directly to connect with our Lucknow, Kanpur, and Gorakhpur teams.
                    </p>
                </div>

                <div class="row justify-content-center">
                    <!-- Lucknow Head Office -->
                    <div class="col-lg-4 col-md-6 mb-4">
                        <div class="h-100 d-flex flex-column bg-white" style="border: 1px solid #e2e8f0; border-radius: 6px; overflow: hidden; box-shadow: 0 12px 30px rgba(15, 23, 42, 0.06);">
                            <div class="p-4 flex-grow-1 d-flex flex-column">
                                <span style="display: inline-block; align-self: flex-start; font-size: 11px; font-weight: 700; color: #086AD8; background: #eff6ff; padding: 4px 12px; border-radius: 999px; margin-bottom: 10px;">HEAD OFFICE</span>
                                <h4 style="font-size: 19px; font-weight: 800; color: #0f172a; margin-bottom: 10px;">LUCKNOW HEAD OFFICE</h4>
                                <p style="font-size: 13.5px; color: #475569; line-height: 1.6; margin-bottom: 16px; flex-grow: 1;">
                                    <i class="fas fa-map-marker-alt text-success mr-1"></i>
                                    2nd Floor, B-36, Sector O, Near Ram Ram Bank Chauraha, Aliganj, Lucknow, Uttar Pradesh, 226021
                                </p>
                                <div class="d-flex flex-wrap" style="gap: 8px;">
                                    <a href="tel:+919198483820" class="dg-office-phone-link"><i class="fas fa-phone-alt"></i> 9198483820</a>
                                    <a href="tel:+919140967607" class="dg-office-phone-link"><i class="fas fa-phone-alt"></i> 9140967607</a>
                                </div>
                            </div>
                            <div style="border-top: 1px solid #e2e8f0;">
                                <iframe
                                    src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d211.37018978878302!2d80.9493697!3d26.9044997!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x399bfd90f852511b%3A0xea3004cdf494ecbb!2sDigiCoders%20Technologies%20Private%20Limited%2C%20Best%20Software%2FWebsite%2FMobile%20App%20Development%20Company%20in%20Lucknow!5e0!3m2!1sen!2sin!4v1785160700575!5m2!1sen!2sin"
                                    width="100%" height="230" style="border:0; display:block;" allowfullscreen="" loading="lazy"></iframe>
                            </div>
                        </div>
                    </div>

                    <!-- Kanpur Office -->
                    <div class="col-lg-4 col-md-6 mb-4">
                        <div class="h-100 d-flex flex-column bg-white" style="border: 1px solid #e2e8f0; border-radius: 6px; overflow: hidden; box-shadow: 0 12px 30px rgba(15, 23, 42, 0.06);">
                            <div class="p-4 flex-grow-1 d-flex flex-column">
                                <span style="display: inline-block; align-self: flex-start; font-size: 11px; font-weight: 700; color: #046a38; background: #ecfdf5; padding: 4px 12px; border-radius: 999px; margin-bottom: 10px;">BRANCH OFFICE</span>
                                <h4 style="font-size: 19px; font-weight: 800; color: #0f172a; margin-bottom: 10px;">KANPUR OFFICE</h4>
                                <p style="font-size: 13.5px; color: #475569; line-height: 1.6; margin-bottom: 16px; flex-grow: 1;">
                                    <i class="fas fa-map-marker-alt text-success mr-1"></i>
                                    340, S-BLOCK, NEAR ANNAPOORNA HOSPITAL, SHEHNAI CHAURAHA, YASHODA NAGAR, KANPUR, 208011
                                </p>
                                <div class="d-flex flex-wrap" style="gap: 8px;">
                                    <a href="tel:+919198483820" class="dg-office-phone-link"><i class="fas fa-phone-alt"></i> 9198483820</a>
                                    <a href="tel:+916394296293" class="dg-office-phone-link"><i class="fas fa-phone-alt"></i> 6394296293</a>
                                </div>
                            </div>
                            <div style="border-top: 1px solid #e2e8f0;">
                                <iframe
                                    src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d3396.6310232277656!2d80.3252139!3d26.4092109!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x399c47cc6b1e061f%3A0xc3429fe37a9666a7!2sDigiCoders%20Technologies%20-%20Kanpur!5e0!3m2!1sen!2sin!4v1785050550992!5m2!1sen!2sin"
                                    width="100%" height="230" style="border:0; display:block;" allowfullscreen="" loading="lazy"></iframe>
                            </div>
                        </div>
                    </div>

                    <!-- Gorakhpur Office -->
                    <div class="col-lg-4 col-md-6 mb-4">
                        <div class="h-100 d-flex flex-column bg-white" style="border: 1px solid #e2e8f0; border-radius: 6px; overflow: hidden; box-shadow: 0 12px 30px rgba(15, 23, 42, 0.06);">
                            <div class="p-4 flex-grow-1 d-flex flex-column">
                                <span style="display: inline-block; align-self: flex-start; font-size: 11px; font-weight: 700; color: #086AD8; background: #eff6ff; padding: 4px 12px; border-radius: 999px; margin-bottom: 10px;">BRANCH OFFICE</span>
                                <h4 style="font-size: 19px; font-weight: 800; color: #0f172a; margin-bottom: 10px;">GORAKHPUR OFFICE</h4>
                                <p style="font-size: 13.5px; color: #475569; line-height: 1.6; margin-bottom: 16px; flex-grow: 1;">
                                    <i class="fas fa-map-marker-alt text-success mr-1"></i>
                                    INSIDE MAIN BUILDING, BUDDHA INSTITUTE OF TECHNOLOGY, CL-1, SECTOR-7, GIDA, GORAKHPUR, UP, 273209
                                </p>
                                <div class="d-flex flex-wrap" style="gap: 8px;">
                                    <a href="tel:+919198483820" class="dg-office-phone-link"><i class="fas fa-phone-alt"></i> 9198483820</a>
                                    <a href="tel:+919801017529" class="dg-office-phone-link"><i class="fas fa-phone-alt"></i> 9801017529</a>
                                </div>
                            </div>
                            <div style="border-top: 1px solid #e2e8f0;">
                                <iframe
                                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3386.8704010846063!2d83.2713807!3d26.7388471!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x399147e74ee92b4f%3A0x4fb76c52161857f!2sDigiCoders%20Technologies%20-%20Gorakhpur!5e0!3m2!1sen!2sin!4v1787641348663!5m2!1sen!2sin"
                                    width="100%" height="230" style="border:0; display:block;" allowfullscreen="" loading="lazy"></iframe>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!--====================  Branch Locations & Maps End ====================-->
    </div>

    <?php include('include/jslinks.php') ?>
    <?php include('include/footer.php') ?>
</body>

</html>
