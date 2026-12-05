<!DOCTYPE html>
<html lang="en">

<head>
    <title>Photo Gallery | Best IT Company in Lucknow - DigiCoders</title>
    <meta name="description"
        content="Explore the DigiCoders gallery featuring seminars, workshops, MOU signings, team events, and celebrations.">
    <?php include('include/headerlinks.php') ?>
    <style>
        /* STACKED PHOTO EFFECT GALLERY CARDS */
        .gallery-card-container {
            margin-bottom: 42px;
            perspective: 1000px;
        }

        .gallery-stack {
            position: relative;
            z-index: 1;
            display: block;
            text-decoration: none !important;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .gallery-stack::before,
        .gallery-stack::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            z-index: -1;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .gallery-stack::before {
            transform: rotate(-3deg);
            background: #f8fafc;
        }

        .gallery-stack::after {
            transform: rotate(3deg);
            background: #f1f5f9;
        }

        .gallery-card-container:hover .gallery-stack::before {
            transform: rotate(-6deg) translate(-5px, -5px);
        }

        .gallery-card-container:hover .gallery-stack::after {
            transform: rotate(6deg) translate(5px, -5px);
        }

        .gallery-card {
            background: #ffffff;
            overflow: hidden;
            border: 1px solid #e2e8f0;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05);
            display: flex;
            flex-direction: column;
        }

        .gallery-img-top {
            width: 100%;
            height: 220px;
            overflow: hidden;
            background: #f8fafc;
            position: relative;
        }

        .gallery-img-top img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
            transition: transform 0.5s ease;
        }

        .gallery-card-container:hover .gallery-img-top img {
            transform: scale(1.08);
        }

        .photo-count-badge {
            position: absolute;
            top: 14px;
            right: 14px;
            background: rgba(8, 106, 216, 0.92);
            color: #ffffff;
            padding: 5px 12px;
            font-size: 11px;
            font-weight: 600;
            border-radius: 50px;
            z-index: 2;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.12);
        }

        .gallery-content {
            padding: 20px;
            text-align: center;
        }

        .gallery-name-text {
            font-size: 1.05rem;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 14px;
            text-transform: uppercase;
            letter-spacing: 0.4px;
        }

        .btn-view-gallery {
            display: inline-block;
            width: 100%;
            padding: 10px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            color: #086AD8;
            font-weight: 700;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            transition: all 0.3s ease;
        }

        .gallery-card-container:hover .btn-view-gallery {
            background: #086AD8;
            color: #ffffff;
            border-color: #086AD8;
            box-shadow: 0 5px 15px rgba(8, 106, 216, 0.22);
        }

        .dg-sidebar-box {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.04);
            position: sticky;
            top: 90px;
        }

        .dg-sidebar-title {
            font-size: 16px;
            font-weight: 800;
            color: #0f172a;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 2px solid #086AD8;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .dg-cat-list {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .dg-cat-list li {
            margin-bottom: 8px;
        }

        .dg-cat-list li:last-child {
            margin-bottom: 0;
        }

        .dg-cat-link {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 10px 14px;
            border-radius: 6px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            color: #334155;
            font-weight: 600;
            font-size: 14px;
            text-decoration: none !important;
            transition: all 0.25s ease;
        }

        .dg-cat-link:hover,
        .dg-cat-link.active {
            background: #086AD8;
            color: #ffffff;
            border-color: #086AD8;
        }

        .dg-cat-count {
            font-size: 11px;
            font-weight: 700;
            padding: 2px 8px;
            border-radius: 20px;
            background: #e2e8f0;
            color: #0f172a;
        }

        .dg-cat-link:hover .dg-cat-count,
        .dg-cat-link.active .dg-cat-count {
            background: rgba(255, 255, 255, 0.22);
            color: #ffffff;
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
                        <h1 class="breadcrumb-title">Our Memories</h1>
                        <ul class="breadcrumb-list">
                            <li class="breadcrumb-item"><a href="<?= base_url() ?>">Home</a></li>
                            <li class="breadcrumb-item active">Photo Gallery</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- breadcrumb-area end -->

    <section class="py-5 bg-white">
        <div class="container py-3">
            <div class="row">
                <?php if (!empty($categories)): foreach ($categories as $cat):
                    $photo_count = $this->db->where('category_id', $cat->id)->where('status', 1)->count_all_results('tbl_gallery_items');
                    if ($cat->thumbnail) {
                        $thumb = 'uploads/category_thumbnails/' . $cat->thumbnail;
                    } else {
                        $first_item = $this->db->select('media_url')->where('category_id', $cat->id)->where('media_type', 'image')->where('status', 1)->order_by('id', 'asc')->limit(1)->get('tbl_gallery_items')->row();
                        $thumb = ($first_item && !empty($first_item->media_url)) ? $first_item->media_url : 'assets/images/loader1.jpg';
                    }
                ?>
                    <div class="col-lg-3 col-md-6 col-sm-12">
                        <div class="gallery-card-container">
                            <a href="<?= base_url('gallery/' . $cat->slug) ?>" class="gallery-stack">
                                <div class="gallery-card">
                                    <div class="gallery-img-top">
                                        <div class="photo-count-badge">
                                            <i class="fas fa-camera mr-1"></i> <?= $photo_count ?> ITEMS
                                        </div>
                                        <img loading="lazy" class="lazy"
                                            src="<?= base_url('public') ?>/assets/images/loader1.jpg"
                                            data-src="<?= base_url('public/' . $thumb) ?>"
                                            alt="<?= htmlspecialchars($cat->category_name) ?>" />
                                    </div>
                                    <div class="gallery-content">
                                        <h3 class="gallery-name-text"><?= htmlspecialchars($cat->category_name) ?></h3>
                                        <div class="btn-view-gallery">
                                            View All Photos <i class="fas fa-arrow-right ml-1"></i>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        </div>
                    </div>
                <?php endforeach; else: ?>
                    <div class="col-12 text-center py-5">
                        <h4 class="text-muted">No gallery categories found yet.</h4>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <?php include('include/jslinks.php') ?>
    <?php include('include/footer.php') ?>
</body>

</html>
