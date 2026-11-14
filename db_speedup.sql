-- =====================================================================
-- DigiCoders (digicoders-in) Performance Speedup & Database Optimization
-- 1. Permanent B-Tree Database Indexes for Lightning-Fast Lookups (<0.01s)
-- 2. Table Defragmentation & Optimization
-- =====================================================================

-- ---------------------------------------------------------------------
-- STEP 1: Blog Views Tracking Table (with compound index for fast lookup)
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `blog_views` (
    `id` int(11) NOT NULL AUTO_INCREMENT,
    `blog_id` int(11) NOT NULL,
    `ip_address` varchar(45) NOT NULL,
    `created_at` datetime NOT NULL,
    PRIMARY KEY (`id`),
    KEY `idx_blog_views_id_ip` (`blog_id`, `ip_address`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


-- ---------------------------------------------------------------------
-- STEP 2: Software Products & Panels (Fallback creation with indexes)
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `software_products` (
    `id` int(11) NOT NULL AUTO_INCREMENT,
    `title` varchar(255) DEFAULT NULL,
    `slug` varchar(255) DEFAULT NULL,
    `short_description` text DEFAULT NULL,
    `description` longtext DEFAULT NULL,
    `features` longtext DEFAULT NULL,
    `image` varchar(255) DEFAULT NULL,
    `additional_images` text DEFAULT NULL,
    `meta_title` text DEFAULT NULL,
    `meta_description` text DEFAULT NULL,
    `status` varchar(50) DEFAULT 'Active',
    `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
    PRIMARY KEY (`id`),
    KEY `idx_sw_status` (`status`),
    KEY `idx_sw_slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS `software_panels` (
    `id` int(11) NOT NULL AUTO_INCREMENT,
    `software_id` int(11) NOT NULL,
    `panel_name` varchar(255) DEFAULT NULL,
    `panel_type` varchar(50) DEFAULT 'link',
    `panel_value` text DEFAULT NULL,
    PRIMARY KEY (`id`),
    KEY `idx_sw_panels_sw_id` (`software_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


-- ---------------------------------------------------------------------
-- STEP 3: Permanent B-Tree Indexes on Critical Search & Filter Tables
-- ---------------------------------------------------------------------

-- 1. SEO Pages (5,700+ rows: Compound index for state, city, service & status)
ALTER TABLE `seo_pages` ADD INDEX `idx_seo_state_city_service` (`state_name`, `city_name`, `service_name`, `status`);
ALTER TABLE `seo_pages` ADD INDEX `idx_seo_status` (`status`);
ALTER TABLE `seo_pages` ADD INDEX `idx_seo_city` (`city_name`);
ALTER TABLE `seo_pages` ADD INDEX `idx_seo_service` (`service_name`);

-- 2. Cities (Fast location dropdown & status queries)
ALTER TABLE `cities` ADD INDEX `idx_cities_status_name` (`status`, `city_name`);

-- 3. Projects (Instant portfolio category & status filtering)
ALTER TABLE `projects` ADD INDEX `idx_projects_status_type` (`status`, `type`);

-- 4. Client (Fast client logo carousel loading)
ALTER TABLE `client` ADD INDEX `idx_client_status_id` (`status`, `id`);

-- 5. Expert (Sequence and status sorting)
ALTER TABLE `expert` ADD INDEX `idx_expert_status_seq` (`status`, `sequence`);

-- 6. Slider (Hero banner display)
ALTER TABLE `slider` ADD INDEX `idx_slider_status_id` (`status`, `id`);

-- 7. Reviews (Testimonials carousel)
ALTER TABLE `review` ADD INDEX `idx_review_status_id` (`status`, `id`);

-- 8. Blogs & Articles
ALTER TABLE `blog` ADD INDEX `idx_blog_status_id` (`status`, `id`);
ALTER TABLE `tbl_blogs` ADD INDEX `idx_tbl_blogs_status_id` (`status`, `id`);

-- 9. Career & Job Applications
ALTER TABLE `career` ADD INDEX `idx_career_status_date` (`status`, `date`);

-- 10. Enquiries & Leads
ALTER TABLE `contact` ADD INDEX `idx_contact_status_date` (`status`, `date`);
ALTER TABLE `call_request` ADD INDEX `idx_call_req_status_date` (`status`, `date`);
ALTER TABLE `quick_enquiry` ADD INDEX `idx_quick_enq_status_date` (`status`, `date`);
ALTER TABLE `proposal_req` ADD INDEX `idx_proposal_status_date` (`status`, `date`);

-- 11. Admin Login Audit Logs
ALTER TABLE `tbl_adminlogindetails` ADD INDEX `idx_adminlog_date` (`Date`);


-- ---------------------------------------------------------------------
-- STEP 4: Rebuild B-Trees and Reclaim Fragmented Table Space
-- ---------------------------------------------------------------------
OPTIMIZE TABLE 
    `seo_pages`, 
    `cities`, 
    `projects`, 
    `client`, 
    `expert`, 
    `slider`, 
    `review`, 
    `blog`, 
    `tbl_blogs`, 
    `career`, 
    `contact`, 
    `call_request`, 
    `quick_enquiry`;

