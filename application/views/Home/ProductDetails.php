<?php
$raw_title = isset($item->title) ? trim($item->title) : 'Software Product';
$safe_title = htmlspecialchars($raw_title, ENT_QUOTES, 'UTF-8');
$slug_key = strtolower($raw_title);

$product_profiles = array(
    'school' => array(
        'category' => 'Education ERP Solution',
        'tagline' => 'Complete digital campus management for schools, colleges, and coaching institutes.',
        'overview' => 'Streamline admissions, student attendance, fee collection, exam results, timetables, and parent-teacher communication inside one unified web and mobile-friendly portal.',
        'features' => array(
            array('icon' => 'fa-user-graduate', 'title' => 'Student Admissions & Records', 'desc' => 'Digital admission forms, student profiles, class allocation, and transfer certificates.'),
            array('icon' => 'fa-rupee-sign', 'title' => 'Fee & Receipt Automation', 'desc' => 'Automated fee structure, installment tracking, due alerts, and instant PDF receipts.'),
            array('icon' => 'fa-clipboard-check', 'title' => 'Attendance & Timetable', 'desc' => 'Daily class attendance tracking, subject scheduling, and automated absence SMS alerts.'),
            array('icon' => 'fa-file-alt', 'title' => 'Exam & Report Cards', 'desc' => 'Marks entry, grade calculation, printable mark sheets, and result publishing.'),
            array('icon' => 'fa-chalkboard-teacher', 'title' => 'Staff & Payroll Management', 'desc' => 'Teacher attendance, leave tracking, and monthly salary slip generation.'),
            array('icon' => 'fa-bus', 'title' => 'Transport & Library Modules', 'desc' => 'Route mapping, vehicle tracking logs, and book issue/return management.')
        ),
        'modules' => array('Super Admin Dashboard', 'Fee & Accounts Panel', 'Teacher & Attendance App', 'Student & Parent Portal', 'Exam & Result Engine', 'SMS / WhatsApp Alerts'),
        'ideal_for' => array('K-12 Schools', 'Degree Colleges', 'Convent & Public Schools', 'Coaching Institutes')
    ),
    'hospital' => array(
        'category' => 'Healthcare Management System',
        'tagline' => 'End-to-end OPD, IPD, pharmacy, billing, and patient care software for hospitals and clinics.',
        'overview' => 'Digitize every hospital department from patient registration and doctor scheduling to ward beds, lab reports, pharmacy inventory, and discharge summaries with accuracy.',
        'features' => array(
            array('icon' => 'fa-procedures', 'title' => 'OPD & IPD Management', 'desc' => 'Quick patient registration, token queues, bed allocation, and ward shift tracking.'),
            array('icon' => 'fa-user-md', 'title' => 'Doctor & Appointment Scheduler', 'desc' => 'Manage doctor availability, consultation slots, and electronic prescriptions.'),
            array('icon' => 'fa-file-invoice-dollar', 'title' => 'Hospital Billing & Invoices', 'desc' => 'Consolidated billing for consultations, bed charges, lab tests, and procedures.'),
            array('icon' => 'fa-pills', 'title' => 'Pharmacy & Stock Control', 'desc' => 'Batch-wise medicine stock, expiry alerts, and inpatient pharmacy requisitions.'),
            array('icon' => 'fa-vials', 'title' => 'Diagnostics & Lab Integration', 'desc' => 'Order tests from OPD/IPD and link digital lab reports directly to patient files.'),
            array('icon' => 'fa-notes-medical', 'title' => 'Discharge Summary & EMR', 'desc' => 'Maintain structured medical histories and print clean discharge summaries.')
        ),
        'modules' => array('Reception & OPD Desk', 'IPD & Ward Management', 'Doctor EMR Console', 'Pharmacy & Store', 'Pathology & Lab Link', 'Accounts & MIS Reports'),
        'ideal_for' => array('Multi-Specialty Hospitals', 'Nursing Homes', 'Polyclinics', 'Maternity & Trauma Centers')
    ),
    'pathology' => array(
        'category' => 'Diagnostic & Lab Software',
        'tagline' => 'Smart pathology lab management for sample tracking, test reporting, QR-verified reports, and billing.',
        'overview' => 'Automate your diagnostic laboratory workflow from patient sample collection and test rate lists to formatted PDF reports with doctor sign-off and digital sharing.',
        'features' => array(
            array('icon' => 'fa-vial', 'title' => 'Sample Collection & Barcoding', 'desc' => 'Assign unique sample IDs and track processing stages from reception to completion.'),
            array('icon' => 'fa-file-medical-alt', 'title' => 'Smart Report Templates', 'desc' => 'Pre-built & customizable templates for Hematology, Biochemistry, Urine, and Serology.'),
            array('icon' => 'fa-qrcode', 'title' => 'QR-Coded Verified Reports', 'desc' => 'Print tamper-evident PDF lab reports with optional QR verification and letterhead.'),
            array('icon' => 'fa-share-alt', 'title' => 'WhatsApp & Email Delivery', 'desc' => 'Send completed lab reports directly to patients and referring doctors in one click.'),
            array('icon' => 'fa-user-friends', 'title' => 'Doctor Referral & Commission', 'desc' => 'Track B2B collection centers and referring doctor analytics accurately.'),
            array('icon' => 'fa-cash-register', 'title' => 'Lab Billing & Daily Register', 'desc' => 'Fast patient receipts, due tracking, and daily collection summaries.')
        ),
        'modules' => array('Patient Registration Desk', 'Sample Processing Queue', 'Report Approval & Signature', 'Rate Card & Packages', 'Referral Analytics', 'Downloadable PDF Reports'),
        'ideal_for' => array('Pathology Laboratories', 'Diagnostic Centers', 'Sample Collection Points', 'Hospital Lab Departments')
    ),
    'billing' => array(
        'category' => 'GST Billing & Inventory Software',
        'tagline' => 'Fast, accurate GST invoicing, inventory tracking, and ledger management for shops and businesses.',
        'overview' => 'Replace manual bill books with lightning-fast POS & GST billing, automatic stock deduction, party ledgers, barcode scanning, and real-time profit & tax reports.',
        'features' => array(
            array('icon' => 'fa-receipt', 'title' => 'Instant GST / Non-GST Billing', 'desc' => 'Generate thermal POS receipts or A4/A5 GST invoices in seconds.'),
            array('icon' => 'fa-barcode', 'title' => 'Barcode & Product Search', 'desc' => 'Scan barcodes or search by item code, batch, or HSN/SAC cleanly.'),
            array('icon' => 'fa-boxes', 'title' => 'Live Stock & Low-Stock Alerts', 'desc' => 'Track purchase entries, stock valuation, and automatic reorder alerts.'),
            array('icon' => 'fa-book', 'title' => 'Party & Supplier Ledgers', 'desc' => 'Monitor customer credit balances, supplier payables, and payment reminders.'),
            array('icon' => 'fa-chart-pie', 'title' => 'Profit, Loss & GST Reports', 'desc' => 'Export GSTR summary, daily sales register, and item-wise margin reports.'),
            array('icon' => 'fa-users', 'title' => 'Multi-User Role Permissions', 'desc' => 'Separate cashier, storekeeper, and owner access levels securely.')
        ),
        'modules' => array('Quick POS Billing', 'Purchase & Vendor Entry', 'Inventory & Batch Control', 'Customer Credit Ledger', 'GST Return Summaries', 'Role-Based Admin Panel'),
        'ideal_for' => array('Retail & Wholesale Stores', 'Distributors & Traders', 'Supermarkets & Hardware', 'Service & Agency Billing')
    ),
    'hostel' => array(
        'category' => 'Hostel & PG Management',
        'tagline' => 'Complete digital management for hostels, PG accommodations, rooms, mess billing, and residents.',
        'overview' => 'Manage building blocks, room & bed occupancy, resident KYC verification, monthly rent & mess invoicing, visitor logs, and complaint tickets from one central dashboard.',
        'features' => array(
            array('icon' => 'fa-bed', 'title' => 'Room & Bed Allocation', 'desc' => 'Visual floor-by-floor occupancy view with single, double, or sharing bed tracking.'),
            array('icon' => 'fa-id-card', 'title' => 'Resident Onboarding & KYC', 'desc' => 'Store student/working resident ID documents, guardian info, and check-in dates.'),
            array('icon' => 'fa-file-invoice', 'title' => 'Rent & Mess Fee Automation', 'desc' => 'Recurring monthly rent invoices, security deposits, and pending dues alerts.'),
            array('icon' => 'fa-utensils', 'title' => 'Mess & Attendance Tracking', 'desc' => 'Daily meal counts, menu schedules, and resident entry/exit logs.'),
            array('icon' => 'fa-tools', 'title' => 'Complaint & Maintenance Desk', 'desc' => 'Track room repair requests and housekeeping resolution status.'),
            array('icon' => 'fa-chart-bar', 'title' => 'Owner Revenue Reports', 'desc' => 'Monitor branch-wise income, expenses, and vacant seat insights.')
        ),
        'modules' => array('Occupancy Visual Map', 'Resident KYC Vault', 'Monthly Billing & Dues', 'Mess & Visitor Log', 'Maintenance Helpdesk', 'Branch Finance Summary'),
        'ideal_for' => array('Boys & Girls Hostels', 'Paying Guest (PG) Chains', 'University Hostels', 'Co-Living Spaces')
    ),
    'tiffin' => array(
        'category' => 'Subscription & Kitchen Software',
        'tagline' => 'Automated meal subscription, daily tiffin scheduling, delivery routing, and wallet billing software.',
        'overview' => 'Built specifically for tiffin kitchens and meal-box startups to handle recurring weekly/monthly plans, pause/skip requests, kitchen prep counts, and delivery partner sheets.',
        'features' => array(
            array('icon' => 'fa-calendar-alt', 'title' => 'Flexible Meal Subscriptions', 'desc' => 'Daily, weekly, and monthly lunch/dinner plans with custom pricing tiers.'),
            array('icon' => 'fa-pause-circle', 'title' => 'Skip / Pause Meal Controls', 'desc' => 'Allow customers to pause a meal before cutoff time and auto-adjust validity.'),
            array('icon' => 'fa-utensil-spoon', 'title' => 'Daily Kitchen Prep Summary', 'desc' => 'Know exact veg/non-veg/special thali counts before cooking starts.'),
            array('icon' => 'fa-route', 'title' => 'Delivery Area & Boy Sheet', 'desc' => 'Group tiffins by colony, route, or office hub for zero missed deliveries.'),
            array('icon' => 'fa-wallet', 'title' => 'Customer Wallet & Renewals', 'desc' => 'Track remaining meal credits and send automated renewal reminders.'),
            array('icon' => 'fa-mobile-alt', 'title' => 'Mobile-Friendly Ordering', 'desc' => 'Customers can check weekly menus and manage plans right from their phone.')
        ),
        'modules' => array('Subscription Plan Builder', 'Kitchen Demand Sheet', 'Delivery Route Manager', 'Customer Meal Wallet', 'Menu Planner', 'Renewal Notifications'),
        'ideal_for' => array('Tiffin Centers', 'Home-Style Mess Services', 'Corporate Lunch Providers', 'Healthy Meal-Box Brands')
    ),
    'real estate' => array(
        'category' => 'Property & Real Estate CRM',
        'tagline' => 'Manage property listings, plot maps, site visits, agent commissions, and installment EMIs effortlessly.',
        'overview' => 'Empower builders, colonizers, and property brokers with an organized property inventory system, plot availability tracking, buyer EMI schedules, and sales team follow-ups.',
        'features' => array(
            array('icon' => 'fa-map-marked-alt', 'title' => 'Project & Plot Inventory', 'desc' => 'Track available, booked, and sold plots, flats, or commercial units in real time.'),
            array('icon' => 'fa-funnel-dollar', 'title' => 'Lead & Site Visit CRM', 'desc' => 'Assign inquiries to sales executives and track site-visit follow-up reminders.'),
            array('icon' => 'fa-hand-holding-usd', 'title' => 'Booking & EMI Schedules', 'desc' => 'Generate allotment letters, installment plans, and automated payment receipts.'),
            array('icon' => 'fa-user-tie', 'title' => 'Associate / Broker Commission', 'desc' => 'Calculate level-wise agent payouts accurately against cleared installments.'),
            array('icon' => 'fa-folder-open', 'title' => 'Registry & Document Vault', 'desc' => 'Keep buyer KYC, agreements, and registry statuses organized per unit.'),
            array('icon' => 'fa-globe', 'title' => 'Public Property Showcase', 'desc' => 'Showcase featured projects, floor plans, and inquiry forms on your website.')
        ),
        'modules' => array('Project & Block Map', 'Lead & Follow-Up Pipeline', 'Booking & Installment Desk', 'Associate Payout Engine', 'Property Website Showcase', 'Collection Analytics'),
        'ideal_for' => array('Real Estate Developers', 'Land & Township Colonizers', 'Property Brokers & Agencies', 'Commercial Builders')
    ),
    'bricks' => array(
        'category' => 'Bhatta & Manufacturing ERP',
        'tagline' => 'Dedicated software for brick kilns (Ent Bhatta) to manage production, labour advances, dispatch & billing.',
        'overview' => 'Simplify brick kiln operations with complete tracking of raw brick molding (pathai), firing rounds, brick grades (Awwal/Doyam/etc.), tractor/trolley dispatch, labour hisab, and customer credit.',
        'features' => array(
            array('icon' => 'fa-industry', 'title' => 'Production & Grade Tracking', 'desc' => 'Record daily molding, chamber loading, and grade-wise brick output accurately.'),
            array('icon' => 'fa-truck-moving', 'title' => 'Dispatch & Challan Management', 'desc' => 'Track vehicle/trolley numbers, driver trips, delivery sites, and brick quantities.'),
            array('icon' => 'fa-users', 'title' => 'Labour & Contractor Hisab', 'desc' => 'Maintain weekly/seasonal advance payments, piece-rate wages, and settlements.'),
            array('icon' => 'fa-fire', 'title' => 'Coal & Raw Material Stock', 'desc' => 'Monitor coal, wood, soil, and diesel inventory against consumption.'),
            array('icon' => 'fa-file-invoice-dollar', 'title' => 'Customer Credit & Receipts', 'desc' => 'Track contractor & builder dues, cash receipts, and pending balances.'),
            array('icon' => 'fa-chart-line', 'title' => 'Season Profit & Cost Reports', 'desc' => 'Clear kiln-wise overview of expenses, sales revenue, and remaining stock.')
        ),
        'modules' => array('Molding & Chamber Log', 'Trip & Challan Desk', 'Labour Advance Register', 'Fuel & Material Inventory', 'Party Khata & Billing', 'Owner Mobile Reports'),
        'ideal_for' => array('Brick Kiln Owners (Bhatta)', 'Fly-Ash Brick Plants', 'Paver Block Manufacturers', 'Building Material Suppliers')
    ),
    'logo' => array(
        'category' => 'Creative Branding & Design',
        'tagline' => 'High-impact business logos, social media banners, flyers, and brand identity kits crafted by experts.',
        'overview' => 'Build an unforgettable first impression with custom vector logos, festival creatives, product banners, visiting cards, and complete digital brand guidelines tailored to your audience.',
        'features' => array(
            array('icon' => 'fa-pen-nib', 'title' => 'Custom Vector Logo Concepts', 'desc' => 'Unique, scalable logo designs delivered in PNG, SVG, PDF, and AI/CDR formats.'),
            array('icon' => 'fa-images', 'title' => 'Website & Social Media Banners', 'desc' => 'Crisp promotional banners for websites, Instagram, Facebook, and WhatsApp campaigns.'),
            array('icon' => 'fa-id-badge', 'title' => 'Print & Stationery Design', 'desc' => 'Letterheads, visiting cards, brochures, pamphlets, and counter posters.'),
            array('icon' => 'fa-palette', 'title' => 'Consistent Color & Typography', 'desc' => 'Cohesive brand palette that stands out across print and digital screens.'),
            array('icon' => 'fa-sync', 'title' => 'Multiple Revision Rounds', 'desc' => 'Refinements based on your feedback until your brand visual looks just right.'),
            array('icon' => 'fa-bolt', 'title' => 'Quick Turnaround Delivery', 'desc' => 'Fast delivery with print-ready CMYK and web-ready RGB source files.')
        ),
        'modules' => array('Brand Discovery Brief', 'Multiple Logo Concepts', 'Social Banner Pack', 'Print-Ready Artwork', 'Source File Handover', 'Brand Color Guide'),
        'ideal_for' => array('New Startups & Shops', 'Medical Stores & Clinics', 'Educational Institutes', 'Growing Corporate Brands')
    ),
    'content' => array(
        'category' => 'SEO Content & Copywriting',
        'tagline' => 'Engaging, plagiarism-free website copy, blogs, product descriptions, and SEO articles for higher rankings.',
        'overview' => 'Communicate your value clearly and rank better on search engines with structured website landing pages, technical articles, product catalogs, and persuasive marketing copy.',
        'features' => array(
            array('icon' => 'fa-search', 'title' => 'SEO-Optimized Structure', 'desc' => 'Well-researched keywords, headings, and meta descriptions for better organic reach.'),
            array('icon' => 'fa-check-double', 'title' => '100% Original & Verified Copy', 'desc' => 'Clean, human-reviewed writing tailored specifically to your industry tone.'),
            array('icon' => 'fa-globe', 'title' => 'Website Pages & Landing Copy', 'desc' => 'High-clarity Home, About, Services, and Product page storytelling.'),
            array('icon' => 'fa-newspaper', 'title' => 'Industry Blogs & Guides', 'desc' => 'Informative long-form articles that build domain authority and customer trust.'),
            array('icon' => 'fa-tags', 'title' => 'Product & App Descriptions', 'desc' => 'Concise feature bullets and conversion-focused descriptions for eCommerce & apps.'),
            array('icon' => 'fa-language', 'title' => 'English & Hindi Content Support', 'desc' => 'Reach regional and national audiences effectively in clear language.')
        ),
        'modules' => array('Keyword & Topic Mapping', 'Website Copywriting', 'Blog & Article Writing', 'Product Catalog Copy', 'Meta Title & Description', 'Editorial Proofreading'),
        'ideal_for' => array('Business & Corporate Sites', 'E-Commerce Stores', 'Healthcare & EdTech Portals', 'Digital Marketing Agencies')
    ),
    'domain' => array(
        'category' => 'Web Infrastructure & Cloud',
        'tagline' => 'Reliable domain registration, high-speed SSD hosting, SSL certificates, and business email setup.',
        'overview' => 'Keep your website fast, secure, and always accessible with properly configured domains, cloud/VPS or shared hosting, automated backups, SSL security, and branded company emails.',
        'features' => array(
            array('icon' => 'fa-globe-asia', 'title' => 'Domain Registration & DNS', 'desc' => 'Register .in, .com, .org, and custom domains with full DNS & renewal management.'),
            array('icon' => 'fa-server', 'title' => 'High-Speed NVMe SSD Hosting', 'desc' => 'Optimized web servers tuned for PHP, Laravel, Node.js, WordPress, and React apps.'),
            array('icon' => 'fa-lock', 'title' => 'Free SSL & Security Hardening', 'desc' => 'HTTPS encryption, firewall protection, and malware monitoring for visitor trust.'),
            array('icon' => 'fa-envelope-open-text', 'title' => 'Professional Business Emails', 'desc' => 'Create branded mailboxes like info@yourcompany.in seamlessly.'),
            array('icon' => 'fa-cloud-upload-alt', 'title' => 'Automated Backups', 'desc' => 'Scheduled site and database backups to keep your business data safe.'),
            array('icon' => 'fa-headset', 'title' => 'Managed Migration & Support', 'desc' => 'Zero-downtime website transfer and responsive server assistance.')
        ),
        'modules' => array('Domain & DNS Manager', 'cPanel / Cloud Server', 'SSL Encryption Setup', 'Corporate Webmail', 'Scheduled Backup Vault', 'Uptime & Tech Support'),
        'ideal_for' => array('Startups & Local Businesses', 'E-Commerce Websites', 'Software Portals', 'Agencies & Professionals')
    ),
    'crm' => array(
        'category' => 'Enterprise CRM & ERP',
        'tagline' => 'Unify sales pipelines, client support, project operations, HR, and billing inside one custom CRM/ERP.',
        'overview' => 'Eliminate scattered spreadsheets by automating lead capture, follow-ups, quotations, team tasks, inventory, invoicing, and executive dashboards in a single enterprise platform.',
        'features' => array(
            array('icon' => 'fa-funnel-dollar', 'title' => 'Lead & Sales Pipeline', 'desc' => 'Track every inquiry from first contact and quotation to deal closure.'),
            array('icon' => 'fa-users-cog', 'title' => 'Team & Role Management', 'desc' => 'Assign tasks, monitor executive performance, and enforce department permissions.'),
            array('icon' => 'fa-file-invoice', 'title' => 'Quotations & Invoicing', 'desc' => 'Create branded proposals and convert approved quotes directly into bills.'),
            array('icon' => 'fa-warehouse', 'title' => 'Inventory & Purchase Flow', 'desc' => 'Coordinate procurement, stock transfers, and vendor payments seamlessly.'),
            array('icon' => 'fa-headset', 'title' => 'Client Ticket & Support Desk', 'desc' => 'Resolve customer queries faster with SLA timers and ticket history.'),
            array('icon' => 'fa-chart-area', 'title' => 'Real-Time MIS Analytics', 'desc' => 'Actionable revenue, conversion, and productivity charts for decision makers.')
        ),
        'modules' => array('Lead & Opportunity CRM', 'Quotation & Sales Desk', 'ERP Operations & Stock', 'HR & Attendance Sync', 'Accounts & Billing', 'Executive MIS Dashboard'),
        'ideal_for' => array('IT & Service Companies', 'Manufacturing Units', 'Distributors & Agencies', 'Multi-Branch Enterprises')
    ),
    'mlm' => array(
        'category' => 'Network Marketing Platform',
        'tagline' => 'Custom Binary, Matrix, Generation, or Hybrid MLM web & app platform with automated payouts and e-pin.',
        'overview' => 'Launch a transparent, scalable direct-selling or network marketing portal featuring interactive genealogy trees, automated commission calculations, e-wallet transfers, KYC, and shopping integration.',
        'features' => array(
            array('icon' => 'fa-sitemap', 'title' => 'Visual Genealogy Tree', 'desc' => 'Clear downline hierarchy supporting Binary, Unilevel, Matrix, or custom compensation plans.'),
            array('icon' => 'fa-wallet', 'title' => 'Automated Payouts & E-Wallet', 'desc' => 'Instant pair matching, level income calculation, TDS deductions, and withdrawal logs.'),
            array('icon' => 'fa-key', 'title' => 'E-Pin & Activation Management', 'desc' => 'Generate, transfer, and track activation pins with full audit trails.'),
            array('icon' => 'fa-user-check', 'title' => 'Member KYC & Bank Verification', 'desc' => 'Document upload and admin verification workflow before payout release.'),
            array('icon' => 'fa-shopping-bag', 'title' => 'Product Repurchase Module', 'desc' => 'Link physical or digital product kits with BV/PV volume calculation.'),
            array('icon' => 'fa-shield-alt', 'title' => 'High-Security Architecture', 'desc' => 'Protected wallets, activity logs, and scalable cloud-ready backend.')
        ),
        'modules' => array('Member Self-Service Portal', 'Dynamic Genealogy Viewer', 'Compensation Calculation Engine', 'E-Wallet & Payout Desk', 'E-Pin & KYC Control', 'Admin Analytics & Reports'),
        'ideal_for' => array('Direct Selling Brands', 'Product-Based Network Companies', 'Wellness & FMCG Networks', 'B2B Affiliate Platforms')
    ),
    'e-commerce' => array(
        'category' => 'E-Commerce Website & App',
        'tagline' => 'High-converting online store with product variants, cart checkout, payment gateways, and order tracking.',
        'overview' => 'Sell across web and mobile with an intuitive shopping storefront, smart category filters, discount coupons, UPI/card payment gateways, shipping integration, and full admin inventory control.',
        'features' => array(
            array('icon' => 'fa-shopping-cart', 'title' => 'Modern Storefront & Cart', 'desc' => 'Clean product pages, size/color variants, wishlists, and smooth one-page checkout.'),
            array('icon' => 'fa-credit-card', 'title' => 'Payment Gateway & COD', 'desc' => 'Accept UPI, cards, net banking (Razorpay/PhonePe/Stripe), and Cash on Delivery.'),
            array('icon' => 'fa-shipping-fast', 'title' => 'Order Tracking & Invoices', 'desc' => 'Step-by-step order status updates, automated PDF bills, and courier integration.'),
            array('icon' => 'fa-tags', 'title' => 'Coupons, Offers & Flash Sales', 'desc' => 'Run festive promo codes, bundle discounts, and featured banners easily.'),
            array('icon' => 'fa-boxes', 'title' => 'SKU & Multi-Category Control', 'desc' => 'Bulk product upload, stock limits, and category filtering from Admin Panel.'),
            array('icon' => 'fa-mobile-alt', 'title' => 'Web + Android/iOS Ready', 'desc' => 'Synchronized shopping experience across mobile browsers and native apps.')
        ),
        'modules' => array('Responsive Customer Storefront', 'Category & Variant Catalog', 'Payment & Checkout Engine', 'Order & Shipping Desk', 'Offers & Coupon Manager', 'Customer & Sales Reports'),
        'ideal_for' => array('Retail & D2C Brands', 'Fashion & Electronics Stores', 'Wholesale B2B Catalogs', 'Multi-Vendor Marketplaces')
    ),
    'taxi' => array(
        'category' => 'On-Demand Mobility Solution',
        'tagline' => 'Uber/Ola style Passenger App, Driver App, and Dispatch Admin Panel with live GPS and fare calculation.',
        'overview' => 'Launch a reliable cab, auto, or bike taxi booking network featuring real-time ride matching, Google Maps navigation, dynamic distance-based fares, driver wallets, and SOS safety tools.',
        'features' => array(
            array('icon' => 'fa-map-marker-alt', 'title' => 'Live GPS Pickup & Tracking', 'desc' => 'Real-time driver location, route preview, ETA updates, and ride OTP verification.'),
            array('icon' => 'fa-calculator', 'title' => 'Automated Fare Estimation', 'desc' => 'Configure base fare, per-km/minute rates, outstation packages, and surge zones.'),
            array('icon' => 'fa-car', 'title' => 'Driver Partner App', 'desc' => 'Online/offline toggle, ride accept/decline, navigation, and daily earnings ledger.'),
            array('icon' => 'fa-shield-alt', 'title' => 'SOS Safety & Ride History', 'desc' => 'Emergency alert button, live trip sharing, and downloadable digital trip invoices.'),
            array('icon' => 'fa-wallet', 'title' => 'Online Payments & Wallets', 'desc' => 'Support UPI, cards, ride wallets, and cash collection tracking.'),
            array('icon' => 'fa-tachometer-alt', 'title' => 'Central Dispatch Dashboard', 'desc' => 'Monitor active rides, driver KYC approvals, commissions, and promo campaigns.')
        ),
        'modules' => array('Passenger Booking App', 'Driver Partner App', 'Live Fleet Map Panel', 'Fare & Zone Configurator', 'Commission & Payout Engine', 'Support & SOS Desk'),
        'ideal_for' => array('City Cab & Auto Startups', 'Outstation Travel Agencies', 'Corporate Fleet Operators', 'Airport Transfer Services')
    ),
    'food delivery' => array(
        'category' => 'Food Ordering Ecosystem',
        'tagline' => 'Complete 4-in-1 food ordering app with Customer App, Restaurant Panel, Delivery App & Admin.',
        'overview' => 'Power your local food delivery marketplace or multi-branch restaurant chain with digital menus, add-on customizations, instant kitchen alerts, live delivery tracking, and automated payouts.',
        'features' => array(
            array('icon' => 'fa-hamburger', 'title' => 'Interactive Digital Menu', 'desc' => 'Showcase dishes, veg/non-veg tags, combos, add-ons, and real-time availability.'),
            array('icon' => 'fa-store', 'title' => 'Restaurant Partner Dashboard', 'desc' => 'Accept orders instantly, manage prep time, update menu items, and view payouts.'),
            array('icon' => 'fa-motorcycle', 'title' => 'Delivery Executive App', 'desc' => 'Smart order assignment, pickup/drop maps, COD settlement, and earnings tracker.'),
            array('icon' => 'fa-map-marked', 'title' => 'Live Order Status & Tracking', 'desc' => 'Real-time updates from kitchen preparation to doorstep arrival.'),
            array('icon' => 'fa-percent', 'title' => 'Promo Codes & Loyalty', 'desc' => 'Boost repeat orders with discount coupons, referral rewards, and featured restaurants.'),
            array('icon' => 'fa-credit-card', 'title' => 'Secure Multi-Mode Checkout', 'desc' => 'Seamless UPI, card, wallet, and Cash on Delivery checkout flow.')
        ),
        'modules' => array('Customer Ordering App/Web', 'Restaurant Order Panel', 'Delivery Partner App', 'Commission & Settlement', 'Coupon & Offer Engine', 'Super Admin Analytics'),
        'ideal_for' => array('Hyperlocal Food Startups', 'Cloud Kitchens', 'Multi-Outlet Restaurants', 'Cafes & Bakery Chains')
    ),
    'service provider' => array(
        'category' => 'On-Demand Home Services',
        'tagline' => 'Urban Company style app connecting customers with plumbers, electricians, salon & repair experts.',
        'overview' => 'Build an on-demand service booking platform with time-slot scheduling, rate cards, verified technician profiles, live booking status, digital invoicing, and ratings.',
        'features' => array(
            array('icon' => 'fa-tools', 'title' => 'Category & Rate Card Catalog', 'desc' => 'List AC repair, salon, cleaning, appliance, and handyman services with transparent pricing.'),
            array('icon' => 'fa-calendar-check', 'title' => 'Time-Slot Booking Engine', 'desc' => 'Let customers pick preferred service dates, addresses, and time windows easily.'),
            array('icon' => 'fa-user-check', 'title' => 'Provider Partner App', 'desc' => 'Technician KYC verification, job accept/reject, OTP start/end, and payout summary.'),
            array('icon' => 'fa-star', 'title' => 'Ratings, Reviews & Quality', 'desc' => 'Collect verified customer feedback to maintain top service standards.'),
            array('icon' => 'fa-file-invoice', 'title' => 'Extra Parts & Digital Billing', 'desc' => 'Add inspection or spare-part charges transparently inside the final invoice.'),
            array('icon' => 'fa-chart-line', 'title' => 'Admin Commission Control', 'desc' => 'Set category-wise commissions, service zones, and partner payouts effortlessly.')
        ),
        'modules' => array('Customer Booking App', 'Service Partner App', 'KYC & Onboarding Panel', 'Zone & Slot Scheduler', 'Billing & Commission Engine', 'Admin Command Center'),
        'ideal_for' => array('Home Maintenance Startups', 'Appliance Repair Networks', 'At-Home Salon Brands', 'Facility Management Firms')
    ),
    'tournament' => array(
        'category' => 'Gaming & Contest Platform',
        'tagline' => 'Structured esports tournament & contest hosting app with team registration, schedules, and leaderboards.',
        'overview' => 'Organize competitive gaming tournaments, college fests, or skill-based contests smoothly with automated match brackets, room/slot management, live points tables, and participant dashboards.',
        'features' => array(
            array('icon' => 'fa-trophy', 'title' => 'Tournament & Bracket Builder', 'desc' => 'Create solo, duo, or squad tournaments with knockout, league, or round-robin formats.'),
            array('icon' => 'fa-users', 'title' => 'Team & Player Registration', 'desc' => 'Smooth player sign-ups, squad rosters, slot assignment, and verification checks.'),
            array('icon' => 'fa-list-ol', 'title' => 'Live Leaderboards & Scoring', 'desc' => 'Update match points, kill/win stats, and rankings automatically in real time.'),
            array('icon' => 'fa-bell', 'title' => 'Match Alerts & Room Details', 'desc' => 'Share timely match schedules and room notifications cleanly with registered players.'),
            array('icon' => 'fa-shield-alt', 'title' => 'Fair-Play & Admin Moderation', 'desc' => 'Review match screenshots, resolve disputes, and enforce tournament rules.'),
            array('icon' => 'fa-mobile-alt', 'title' => 'Responsive Web & Mobile UI', 'desc' => 'Fast, crisp dark-accented or light tournament interface built for gamers.')
        ),
        'modules' => array('Event & Match Manager', 'Player / Squad Portal', 'Live Points Leaderboard', 'Schedule & Notification Hub', 'Dispute Review Desk', 'Admin Control Panel'),
        'ideal_for' => array('Esports Organizers', 'College Gaming Clubs', 'Community Event Hosts', 'Sports & Contest Portals')
    ),
    'small business' => array(
        'category' => 'SME Growth Software',
        'tagline' => 'Affordable, easy-to-use business software combining billing, customer records, expenses & reports.',
        'overview' => 'Designed specially for growing MSMEs and local enterprises to digitize daily sales, client follow-ups, staff attendance, quotations, and cashflow without complex enterprise overhead.',
        'features' => array(
            array('icon' => 'fa-store', 'title' => 'All-in-One Business Dashboard', 'desc' => 'View today’s sales, pending payments, leads, and expenses at a glance.'),
            array('icon' => 'fa-file-invoice', 'title' => 'Quotes & Professional Invoices', 'desc' => 'Send clean branded quotations and tax invoices directly to customers.'),
            array('icon' => 'fa-address-book', 'title' => 'Customer & Vendor Khata', 'desc' => 'Keep party histories, phone numbers, and credit balances organized cleanly.'),
            array('icon' => 'fa-wallet', 'title' => 'Expense & Cashbook Tracking', 'desc' => 'Log daily shop expenses, staff salaries, and petty cash effortlessly.'),
            array('icon' => 'fa-boxes', 'title' => 'Simple Stock Monitoring', 'desc' => 'Track key products or service packages without steep learning curves.'),
            array('icon' => 'fa-cloud', 'title' => 'Access Anywhere Securely', 'desc' => 'Check business updates anytime from laptop, tablet, or mobile browser.')
        ),
        'modules' => array('Billing & Quotation', 'Customer CRM Lite', 'Income & Expense Book', 'Stock Register', 'Staff Attendance', 'Owner Daily Summary'),
        'ideal_for' => array('Local Retailers & Traders', 'Consultants & Freelancers', 'Clinics, Salons & Agencies', 'Growing MSMEs')
    ),
    'examnation' => array(
        'category' => 'Online Assessment System',
        'tagline' => 'Secure online examination platform with question banks, timer controls, auto-grading & merit lists.',
        'overview' => 'Conduct fair, scalable online and computer-based tests for schools, universities, and coaching centers with randomized questions, negative marking, instant scorecards, and detailed analytics.',
        'features' => array(
            array('icon' => 'fa-stopwatch', 'title' => 'Timed CBT Exam Interface', 'desc' => 'Clean exam screen with question palette, mark-for-review, and countdown timer.'),
            array('icon' => 'fa-database', 'title' => 'Multi-Subject Question Bank', 'desc' => 'Bulk import MCQs, Hindi/English bilingual questions, images, and math formulas.'),
            array('icon' => 'fa-random', 'title' => 'Shuffling & Negative Marking', 'desc' => 'Randomize question order and configure positive/negative marking rules per section.'),
            array('icon' => 'fa-award', 'title' => 'Instant Scorecards & Ranks', 'desc' => 'Automated answer evaluation with percentile, rank, and accuracy breakdown.'),
            array('icon' => 'fa-user-lock', 'title' => 'Candidate Verification & Logs', 'desc' => 'Batch logins, admit card generation, and tab-switch warning alerts.'),
            array('icon' => 'fa-chart-bar', 'title' => 'Topic-Wise Performance Reports', 'desc' => 'Identify weak subjects and compare candidate scores cleanly.')
        ),
        'modules' => array('Question Bank Manager', 'Exam & Batch Scheduler', 'Student CBT Test Panel', 'Admit Card & Result PDF', 'Merit & Rank Analytics', 'Admin Proctor Controls'),
        'ideal_for' => array('Competitive Coaching Centers', 'Colleges & Universities', 'Scholarship Exam Bodies', 'Corporate Skill Testing')
    ),
    'education portal' => array(
        'category' => 'Comprehensive EdTech Portal',
        'tagline' => 'Full-featured learning portal combining video courses, live classes, study notes, tests, and certificates.',
        'overview' => 'Build your own branded digital academy or university portal featuring structured course curriculums, recorded & live lectures, PDF study material, assignments, online exams, and student dashboards.',
        'features' => array(
            array('icon' => 'fa-play-circle', 'title' => 'Video Courses & Live Classes', 'desc' => 'Structured chapter-wise video lessons and Zoom/YouTube Live class integration.'),
            array('icon' => 'fa-book-reader', 'title' => 'PDF Notes & E-Books', 'desc' => 'Organize downloadable study materials, assignments, and practice sheets cleanly.'),
            array('icon' => 'fa-laptop-code', 'title' => 'Integrated Quizzes & Tests', 'desc' => 'Evaluate learners at the end of every module with automated quiz results.'),
            array('icon' => 'fa-certificate', 'title' => 'Digital Certificates', 'desc' => 'Generate verified course completion certificates automatically for students.'),
            array('icon' => 'fa-credit-card', 'title' => 'Course Enrollment & Payments', 'desc' => 'Sell paid courses, batch memberships, or free demo classes with coupon support.'),
            array('icon' => 'fa-users', 'title' => 'Instructor & Admin Portals', 'desc' => 'Empower multiple faculty members to upload content and track student progress.')
        ),
        'modules' => array('Course Marketplace Web', 'Student Learning Dashboard', 'Faculty Content Studio', 'Online Test & Quiz Engine', 'Payment & Batch Access', 'Certificate Generator'),
        'ideal_for' => array('EdTech Startups', 'Coaching Academies', 'Training Institutes', 'Universities & Skill Centers')
    ),
    'quiz' => array(
        'category' => 'Interactive Quiz Software',
        'tagline' => 'Engaging online quiz competition platform for events, colleges, Olympiads, and live leaderboards.',
        'overview' => 'Host timed online quiz competitions smoothly with instant participant registration, synchronized question timers, automatic tie-breakers, live rankings, and participation e-certificates.',
        'features' => array(
            array('icon' => 'fa-stopwatch-20', 'title' => 'Fast Timed Quiz Rounds', 'desc' => 'Configure per-question or overall quiz timers with zero-lag mobile UX.'),
            array('icon' => 'fa-trophy', 'title' => 'Instant Leaderboard & Tie-Break', 'desc' => 'Rank winners fairly using both highest score and fastest completion time.'),
            array('icon' => 'fa-id-badge', 'title' => 'Quick Participant Sign-Up', 'desc' => 'Capture participant school/college, city, and contact details before quiz start.'),
            array('icon' => 'fa-certificate', 'title' => 'Auto Participation Certificates', 'desc' => 'Provide instant downloadable e-certificates upon completing the quiz.'),
            array('icon' => 'fa-question-circle', 'title' => 'Multi-Category Questions', 'desc' => 'Run GK, Tech, Coding, Science, or Campus Fest quiz rounds effortlessly.'),
            array('icon' => 'fa-chart-pie', 'title' => 'Event Organizer Reports', 'desc' => 'Export full participant lists, scores, and winner reports in Excel/CSV.')
        ),
        'modules' => array('Quiz Round Builder', 'Participant Entry Form', 'Live Timed Quiz Screen', 'Auto Score & Ranking', 'Certificate Download', 'Winner Export Dashboard'),
        'ideal_for' => array('Schools & Colleges', 'Tech & Cultural Fests', 'Olympiad Organizers', 'Community Quiz Hosts')
    )
);

$profile = null;
foreach ($product_profiles as $key => $candidate) {
    if (strpos($slug_key, $key) !== false) {
        $profile = $candidate;
        break;
    }
}

if (!$profile) {
    $profile = array(
        'category' => 'Custom Software Solution',
        'tagline' => 'Scalable, modern, and customizable ' . $raw_title . ' built by DigiCoders Technologies.',
        'overview' => 'Designed to simplify daily operations, automate workflows, and give your business complete control with an intuitive admin panel, responsive web access, and dedicated technical support.',
        'features' => array(
            array('icon' => 'fa-cogs', 'title' => 'Tailored Workflow Automation', 'desc' => 'Structured modules customized to match your exact operational process.'),
            array('icon' => 'fa-mobile-alt', 'title' => 'Mobile Responsive Experience', 'desc' => 'Works smoothly on desktops, laptops, tablets, and mobile devices.'),
            array('icon' => 'fa-user-shield', 'title' => 'Role-Based Admin Panel', 'desc' => 'Manage users, entries, permissions, and reports securely from one dashboard.'),
            array('icon' => 'fa-chart-line', 'title' => 'Real-Time Analytics & Reports', 'desc' => 'Generate clean daily, monthly, and exportable business summaries.'),
            array('icon' => 'fa-lock', 'title' => 'Reliable Data Security', 'desc' => 'Structured database architecture with backup support and secure login.'),
            array('icon' => 'fa-headset', 'title' => 'Dedicated Technical Support', 'desc' => 'Onboarding training, customization, and ongoing assistance from our UP teams.')
        ),
        'modules' => array('Admin Control Panel', 'Staff / Operator Dashboard', 'Master Data Management', 'Billing / Activity Logs', 'Reporting & Exports', 'Notifications & Support'),
        'ideal_for' => array('Small & Medium Businesses', 'Growing Enterprises', 'Service Providers', 'Organizations across UP & India')
    );
}

$img_url = !empty($item->img)
    ? base_url('public/uploads/product/') . $item->img
    : base_url('public/assets/images/loader2.jpg');

$wa_text = urlencode('Hello DigiCoders Technologies, I want demo and pricing details for ' . $raw_title . '.');
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <title><?= $safe_title ?> | Products - DigiCoders Technologies</title>
    <meta name="description"
        content="<?= htmlspecialchars($raw_title . ' - ' . $profile['tagline'], ENT_QUOTES, 'UTF-8') ?>">
    <?php include('include/headerlinks.php') ?>
    <style>
        .pd-section {
            padding: 64px 0;
        }

        .pd-section--gray {
            background: #f8fafc;
        }

        .pd-hero {
            background: #ffffff;
            border-bottom: 1px solid #e2e8f0;
            padding: 52px 0 64px;
        }

        .pd-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: #eff6ff;
            color: #086AD8;
            border: 1px solid #bfdbfe;
            font-size: 13px;
            font-weight: 700;
            padding: 6px 15px;
            border-radius: 999px;
            margin-bottom: 14px;
        }

        .pd-badge--green {
            background: #ecfdf5;
            color: #046a38;
            border-color: #bbf7d0;
        }

        .pd-hero-title {
            font-size: 34px;
            font-weight: 800;
            color: #0f172a;
            line-height: 1.25;
            margin-bottom: 12px;
        }

        .pd-hero-tagline {
            font-size: 17px;
            font-weight: 600;
            color: #086AD8;
            margin-bottom: 14px;
        }

        .pd-hero-desc {
            font-size: 15.5px;
            color: #475569;
            line-height: 1.7;
            margin-bottom: 22px;
        }

        .pd-img-card {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 20px;
            padding: 16px;
            box-shadow: 0 18px 40px rgba(15, 23, 42, 0.08);
        }

        .pd-img-card img {
            width: 100%;
            max-height: 390px;
            object-fit: cover;
            border-radius: 14px;
            background: #ffffff;
        }

        .pd-trust-strip {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 10px;
            margin-top: 14px;
        }

        .pd-trust-pill {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            padding: 10px 8px;
            text-align: center;
        }

        .pd-trust-pill strong {
            display: block;
            font-size: 16px;
            font-weight: 800;
            color: #0f172a;
        }

        .pd-trust-pill span {
            font-size: 11.5px;
            color: #64748b;
            font-weight: 600;
        }

        .pd-cta-row {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 22px;
        }

        .pd-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            font-size: 14.5px;
            font-weight: 700;
            padding: 13px 22px;
            border-radius: 10px;
            text-decoration: none !important;
            transition: all 0.25s ease;
            border: 1.5px solid transparent;
            cursor: pointer;
            white-space: nowrap;
        }

        .pd-btn--primary {
            background: #086AD8;
            color: #ffffff !important;
            box-shadow: 0 8px 20px rgba(8, 106, 216, 0.24);
        }

        .pd-btn--primary:hover {
            background: #0653ad;
            transform: translateY(-2px);
        }

        .pd-btn--whatsapp {
            background: #046a38;
            color: #ffffff !important;
            box-shadow: 0 8px 20px rgba(4, 106, 56, 0.2);
        }

        .pd-btn--whatsapp:hover {
            background: #03542c;
            transform: translateY(-2px);
        }

        .pd-btn--outline {
            background: #ffffff;
            color: #0f172a !important;
            border-color: #cbd5e1;
        }

        .pd-btn--outline:hover {
            border-color: #086AD8;
            color: #086AD8 !important;
            background: #eff6ff;
            transform: translateY(-2px);
        }

        .pd-quick-bullets {
            list-style: none;
            padding: 0;
            margin: 0;
            display: flex;
            flex-wrap: wrap;
            gap: 12px 20px;
        }

        .pd-quick-bullets li {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            font-size: 13.5px;
            font-weight: 600;
            color: #334155;
        }

        .pd-quick-bullets li i {
            color: #046a38;
        }

        .pd-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            padding: 26px 24px;
            height: 100%;
            box-shadow: 0 8px 24px rgba(15, 23, 42, 0.04);
            transition: transform 0.25s ease, box-shadow 0.25s ease, border-color 0.25s ease;
        }

        .pd-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 16px 34px rgba(15, 23, 42, 0.08);
            border-color: #93c5fd;
        }

        .pd-card-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            background: #eff6ff;
            color: #086AD8;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            margin-bottom: 16px;
        }

        .pd-card-icon--green {
            background: #ecfdf5;
            color: #046a38;
        }

        .pd-card h3 {
            font-size: 18px;
            font-weight: 700;
            color: #0f172a;
            margin-bottom: 10px;
        }

        .pd-card p {
            font-size: 14px;
            color: #475569;
            line-height: 1.6;
            margin: 0;
        }

        .pd-module-chip {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 15px 18px;
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 14.5px;
            font-weight: 700;
            color: #0f172a;
            box-shadow: 0 4px 12px rgba(15, 23, 42, 0.03);
        }

        .pd-module-chip i {
            color: #046a38;
            font-size: 17px;
        }

        .pd-form-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 20px;
            padding: 34px;
            box-shadow: 0 16px 40px rgba(15, 23, 42, 0.07);
        }

        .pd-input {
            width: 100%;
            border: 1.5px solid #cbd5e1;
            border-radius: 10px;
            padding: 11px 14px;
            font-size: 14.5px;
            color: #0f172a;
            background: #ffffff;
        }

        .pd-input:focus {
            outline: none;
            border-color: #086AD8;
            box-shadow: 0 0 0 3px rgba(8, 106, 216, 0.12);
        }

        .pd-label {
            font-size: 13.5px;
            font-weight: 600;
            color: #1e293b;
            margin-bottom: 6px;
            display: block;
        }

        .pd-rel-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            height: 100%;
            text-decoration: none !important;
            transition: transform 0.25s ease, box-shadow 0.25s ease, border-color 0.25s ease;
        }

        .pd-rel-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 14px 30px rgba(8, 106, 216, 0.1);
            border-color: #93c5fd;
        }

        .pd-rel-card img {
            width: 100%;
            height: 165px;
            object-fit: cover;
        }

        @media (max-width: 767.98px) {
            .pd-hero {
                padding: 36px 0 44px;
            }

            .pd-section {
                padding: 46px 0;
            }

            .pd-hero-title {
                font-size: 25px;
            }

            .pd-btn {
                width: 100%;
            }

            .pd-form-card {
                padding: 22px 18px;
            }
        }
    </style>
</head>

<body>
    <?php include('include/header.php') ?>

    <!-- Breadcrumb -->
    <div class="breadcrumb-area">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="breadcrumb_box text-center">
                        <h2 class="breadcrumb-title"><?= $safe_title ?></h2>
                        <ul class="breadcrumb-list">
                            <li class="breadcrumb-item"><a href="<?= base_url('Home/Index') ?>">Home</a></li>
                            <li class="breadcrumb-item"><a href="<?= base_url('Home/Products') ?>">Products</a></li>
                            <li class="breadcrumb-item active"><?= $safe_title ?></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Product Hero Overview -->
    <section class="pd-hero">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 mb-4 mb-lg-0">
                    <div class="pd-img-card">
                        <img src="<?= $img_url ?>" alt="<?= $safe_title ?>" title="<?= $safe_title ?>">
                        <div class="pd-trust-strip">
                            <div class="pd-trust-pill">
                                <strong>1200+</strong>
                                <span>Clients</span>
                            </div>
                            <div class="pd-trust-pill">
                                <strong>1300+</strong>
                                <span>Projects</span>
                            </div>
                            <div class="pd-trust-pill">
                                <strong>8th Year</strong>
                                <span>Excellence</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6 pl-lg-4">
                    <span class="pd-badge"><i class="fas fa-layer-group"></i> <?= htmlspecialchars($profile['category']) ?></span>
                    <h1 class="pd-hero-title"><?= $safe_title ?></h1>
                    <p class="pd-hero-tagline"><?= htmlspecialchars($profile['tagline']) ?></p>
                    <p class="pd-hero-desc"><?= htmlspecialchars($profile['overview']) ?></p>

                    <div class="pd-cta-row">
                        <button type="button" data-toggle="modal" data-target="#exampleModal" class="pd-btn pd-btn--primary">
                            <i class="fas fa-desktop"></i> Request Demo &amp; Quote
                        </button>
                        <a href="https://api.whatsapp.com/send?phone=919198483820&text=<?= $wa_text ?>"
                            target="_blank" rel="noopener noreferrer" class="pd-btn pd-btn--whatsapp">
                            <i class="fab fa-whatsapp"></i> WhatsApp Now
                        </a>
                        <a href="tel:+919198483820" class="pd-btn pd-btn--outline">
                            <i class="fas fa-phone-alt"></i> Call +91 9198483820
                        </a>
                    </div>

                    <ul class="pd-quick-bullets">
                        <li><i class="fas fa-check-circle"></i> 100% Customizable Modules</li>
                        <li><i class="fas fa-check-circle"></i> Mobile &amp; Desktop Responsive</li>
                        <li><i class="fas fa-check-circle"></i> Admin Panel Included</li>
                        <li><i class="fas fa-check-circle"></i> Dedicated UP Support Team</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- Key Features Section -->
    <section class="pd-section pd-section--gray">
        <div class="container">
            <div class="text-center mb-5">
                <span class="pd-badge pd-badge--green"><i class="fas fa-star"></i> Powerful Capabilities</span>
                <h2 style="font-size: 30px; font-weight: 800; color: #0f172a; margin-bottom: 10px;">
                    Key Features of <span style="color: #086AD8;"><?= $safe_title ?></span>
                </h2>
                <p style="font-size: 15.5px; color: #475569; max-width: 720px; margin: 0 auto;">
                    Built with modern architecture for smooth day-to-day performance, security, and ease of use.
                </p>
            </div>

            <div class="row">
                <?php foreach ($profile['features'] as $idx => $feat): ?>
                    <div class="col-lg-4 col-md-6 mb-4">
                        <div class="pd-card">
                            <div class="pd-card-icon <?= ($idx % 2 === 1) ? 'pd-card-icon--green' : '' ?>">
                                <i class="fas <?= htmlspecialchars($feat['icon']) ?>"></i>
                            </div>
                            <h3><?= htmlspecialchars($feat['title']) ?></h3>
                            <p><?= htmlspecialchars($feat['desc']) ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Modules & Ideal For -->
    <section class="pd-section bg-white">
        <div class="container">
            <div class="row align-items-stretch">
                <div class="col-lg-7 mb-4 mb-lg-0">
                    <div class="pd-card" style="background: #f8fafc;">
                        <span class="pd-badge"><i class="fas fa-cubes"></i> Included Architecture</span>
                        <h2 style="font-size: 25px; font-weight: 800; color: #0f172a; margin-bottom: 18px;">
                            Core Modules &amp; Panels Included
                        </h2>
                        <div class="row">
                            <?php foreach ($profile['modules'] as $mod): ?>
                                <div class="col-sm-6 mb-3">
                                    <div class="pd-module-chip">
                                        <i class="fas fa-check-circle"></i>
                                        <span><?= htmlspecialchars($mod) ?></span>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>

                <div class="col-lg-5">
                    <div class="pd-card" style="background: #f0fdf4; border-color: #bbf7d0;">
                        <span class="pd-badge pd-badge--green"><i class="fas fa-users"></i> Best Suited For</span>
                        <h2 style="font-size: 25px; font-weight: 800; color: #0f172a; margin-bottom: 16px;">
                            Who Can Use This Solution?
                        </h2>
                        <ul class="list-unstyled mb-4">
                            <?php foreach ($profile['ideal_for'] as $target): ?>
                                <li style="display: flex; align-items: center; gap: 10px; font-size: 15px; font-weight: 600; color: #0f172a; padding: 9px 0; border-bottom: 1px dashed #bbf7d0;">
                                    <i class="fas fa-arrow-circle-right" style="color: #046a38;"></i>
                                    <span><?= htmlspecialchars($target) ?></span>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                        <p style="font-size: 13.5px; color: #046a38; font-weight: 600; margin: 0;">
                            <i class="fas fa-shield-alt mr-1"></i> Fully customizable branding, domain setup, and onboarding training included.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 4-Step Delivery Process -->
    <section class="pd-section pd-section--gray">
        <div class="container">
            <div class="text-center mb-5">
                <span class="pd-badge"><i class="fas fa-route"></i> Quick Deployment</span>
                <h2 style="font-size: 30px; font-weight: 800; color: #0f172a; margin-bottom: 10px;">How We Launch Your Solution</h2>
            </div>
            <div class="row">
                <div class="col-lg-3 col-md-6 mb-4 mb-lg-0">
                    <div class="pd-card">
                        <span class="pd-badge mb-2">Step 01</span>
                        <h3>Live Demo &amp; Consultation</h3>
                        <p>Discuss your business workflow and see how the modules fit your needs.</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-4 mb-lg-0">
                    <div class="pd-card">
                        <span class="pd-badge pd-badge--green mb-2">Step 02</span>
                        <h3>Branding &amp; Customization</h3>
                        <p>We configure your logo, business details, roles, and custom fields cleanly.</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-4 mb-md-0">
                    <div class="pd-card">
                        <span class="pd-badge mb-2">Step 03</span>
                        <h3>Testing &amp; Staff Training</h3>
                        <p>Complete QA testing and hands-on training for your team or operators.</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="pd-card">
                        <span class="pd-badge pd-badge--green mb-2">Step 04</span>
                        <h3>Go Live &amp; Tech Support</h3>
                        <p>Deploy on your domain/server with continuous support from DigiCoders.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Product Inquiry Form -->
    <section class="pd-section bg-white" id="product-inquiry-form">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-5 mb-4 mb-lg-0">
                    <span class="pd-badge pd-badge--green"><i class="fas fa-paper-plane"></i> Get Live Demo &amp; Pricing</span>
                    <h2 style="font-size: 30px; font-weight: 800; color: #0f172a; margin-bottom: 12px;">
                        Interested in <span style="color: #086AD8;"><?= $safe_title ?></span>?
                    </h2>
                    <p style="font-size: 15px; color: #475569; line-height: 1.7; margin-bottom: 20px;">
                        Share your contact details and our solution specialist will schedule a live walkthrough and share tailored pricing for your organization.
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
                    <div class="pd-form-card">
                        <form id="productEnquiryForm" action="<?= base_url('Home/SubmitForm/productEnquiry') ?>" method="post">
                            <?php
                            $csrf = array(
                                'name' => $this->security->get_csrf_token_name(),
                                'hash' => $this->security->get_csrf_hash()
                            );
                            ?>
                            <input type="hidden" name="<?= $csrf['name']; ?>" value="<?= $csrf['hash']; ?>" />
                            <input type="hidden" name="ProductName" value="<?= $safe_title ?>" />

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="pd-label" for="pdName">Your Name <span class="text-danger">*</span></label>
                                    <input type="text" id="pdName" name="Name" class="pd-input" placeholder="Enter your full name" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="pd-label" for="pdMobile">Mobile Number <span class="text-danger">*</span></label>
                                    <input type="tel" id="pdMobile" name="Mobile" class="pd-input"
                                        placeholder="10 digits (starts with 6/7/8/9)"
                                        maxlength="10" minlength="10" pattern="[6-9][0-9]{9}" inputmode="numeric"
                                        oninput="this.value=this.value.replace(/[^0-9]/g,'').slice(0,10);" required>
                                </div>
                            </div>

                            <div class="d-flex flex-wrap align-items-center" style="gap: 10px;">
                                <button type="submit" id="pdSubmitBtn" class="pd-btn pd-btn--primary">
                                    <i class="fas fa-spinner fa-spin d-none" id="pdSpinner"></i>
                                    <i class="fas fa-paper-plane"></i> Submit Inquiry
                                </button>
                                <a href="https://api.whatsapp.com/send?phone=919198483820&text=<?= $wa_text ?>"
                                    target="_blank" rel="noopener noreferrer" class="pd-btn pd-btn--whatsapp">
                                    <i class="fab fa-whatsapp"></i> WhatsApp Inquiry
                                </a>
                            </div>
                            <div id="pdFeedback" class="mt-3" style="font-size: 14px; font-weight: 600;"></div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <?php include('include/jslinks.php') ?>
    <?php include('include/footer.php') ?>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var form = document.getElementById('productEnquiryForm');
            if (!form) return;

            form.addEventListener('submit', function (e) {
                e.preventDefault();
                var btn = document.getElementById('pdSubmitBtn');
                var spinner = document.getElementById('pdSpinner');
                var feedback = document.getElementById('pdFeedback');
                var formData = new FormData(form);

                btn.disabled = true;
                if (spinner) spinner.classList.remove('d-none');
                if (feedback) feedback.innerHTML = '';

                fetch(form.action, {
                    method: 'POST',
                    headers: { 'X-Requested-With': 'XMLHttpRequest' },
                    body: formData
                })
                .then(function (res) { return res.json(); })
                .then(function (data) {
                    btn.disabled = false;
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
                    btn.disabled = false;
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
        });
    </script>
</body>

</html>
