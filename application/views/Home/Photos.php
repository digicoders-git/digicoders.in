<!DOCTYPE html>
<html lang="en">

<head>
    <title><?= htmlspecialchars($category->h1_title ?: $category->category_name); ?> - DigiCoders Technologies</title>
    <meta name="description" content="<?= htmlspecialchars(strip_tags($category->description_text ?? '')); ?>">
    <?php include('include/headerlinks.php') ?>
    <style>
        .dg-photo-card {
            background: #ffffff;
            overflow: hidden;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
            height: 100%;
            display: flex;
            flex-direction: column;
            text-decoration: none !important;
            position: relative;
            border: 2px solid #e2e8f0;
            border-radius: 10px;
        }

        .dg-photo-card:hover {
            box-shadow: 0 12px 28px rgba(8, 106, 216, 0.16);
            border-color: #086AD8;
        }

        .dg-photo-media {
            position: relative;
            overflow: hidden;
            height: 240px;
            background: #f8f9fa;
            width: 100%;
        }

        .dg-photo-media img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        .dg-photo-card:hover .dg-photo-media img {
            transform: scale(1.06);
        }

        .dg-photo-info {
            padding: 12px 14px;
            text-align: center;
            background: #ffffff;
            border-top: 1px solid #f1f5f9;
        }

        .dg-photo-info h6 {
            font-size: 0.95rem;
            font-weight: 700;
            color: #0f172a;
            margin: 0;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .video-play-icon {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            font-size: 48px;
            color: #ffffff;
            text-shadow: 0 4px 15px rgba(0, 0, 0, 0.4);
            z-index: 2;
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
                        <h1 class="breadcrumb-title"><?= htmlspecialchars($category->h1_title ?: $category->category_name); ?></h1>
                        <ul class="breadcrumb-list">
                            <li class="breadcrumb-item"><a href="<?= base_url() ?>">Home</a></li>
                            <li class="breadcrumb-item"><a href="<?= base_url('gallery') ?>">Photo Gallery</a></li>
                            <li class="breadcrumb-item active"><?= htmlspecialchars($category->category_name); ?></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- breadcrumb-area end -->

    <section class="py-5 bg-white">
        <div class="container py-2">
            <div class="row">
                <div class="col-lg-3 col-md-4 mb-4">
                    <div class="dg-sidebar-box">
                        <h5 class="dg-sidebar-title">Categories</h5>
                        <ul class="dg-cat-list">
                            <li>
                                <a href="<?= base_url('gallery') ?>" class="dg-cat-link">
                                    <span>All Categories</span>
                                    <span class="dg-cat-count"><?= !empty($categories) ? count($categories) : 0 ?></span>
                                </a>
                            </li>
                            <?php if (!empty($categories)): foreach ($categories as $side_cat):
                                $side_count = $this->db->where('category_id', $side_cat->id)->where('status', 1)->count_all_results('tbl_gallery_items');
                                $is_active = ($side_cat->id == $category->id);
                            ?>
                                <li>
                                    <a href="<?= base_url('gallery/' . $side_cat->slug) ?>" class="dg-cat-link <?= $is_active ? 'active' : '' ?>">
                                        <span><?= htmlspecialchars($side_cat->category_name) ?></span>
                                        <span class="dg-cat-count"><?= $side_count ?></span>
                                    </a>
                                </li>
                            <?php endforeach; endif; ?>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-9 col-md-8">
                    <div class="d-flex flex-wrap align-items-center justify-content-between mb-4" style="gap: 12px;">
                        <div>
                            <?php if (!empty($category->description_text)): ?>
                                <p class="mb-0" style="font-size: 15px; color: #475569;"><?= htmlspecialchars($category->description_text); ?></p>
                            <?php endif; ?>
                        </div>
                        <a href="<?= base_url('gallery') ?>" class="ht-btn ht-btn-sm">
                            <i class="fas fa-arrow-left mr-1"></i> Back to Categories
                        </a>
                    </div>

                    <div class="row gallery-wrapper" id="dynamic-lightgallery">
                        <?php if (!empty($items)): foreach ($items as $item): ?>
                            <div class="col-lg-4 col-md-6 col-sm-6 mb-4">
                        <?php if ($item->media_type == 'image'): ?>
                            <a href="<?= base_url('public/' . $item->media_url); ?>"
                               class="dg-photo-card single-gallery"
                               data-sub-html="<h6><?= htmlspecialchars($item->title ?: $category->category_name); ?></h6>">
                                <div class="dg-photo-media">
                                    <img class="lazy"
                                        src="<?= base_url('public') ?>/assets/images/loader1.jpg"
                                        data-src="<?= base_url('public/' . $item->media_url); ?>"
                                        alt="<?= htmlspecialchars($item->alt_text ?: $item->title ?: $category->category_name); ?>">
                                </div>
                            </a>
                        <?php else: ?>
                            <a href="<?= htmlspecialchars($item->media_url); ?>" target="_blank" rel="noopener noreferrer" class="dg-photo-card">
                                <div class="dg-photo-media d-flex align-items-center justify-content-center" style="background: #0f172a;">
                                    <i class="fas fa-play-circle video-play-icon"></i>
                                </div>
                                <div class="dg-photo-info">
                                    <h6><?= htmlspecialchars($item->title ?: 'Watch Video'); ?></h6>
                                </div>
                            </a>
                        <?php endif; ?>
                    </div>
                <?php endforeach; else: ?>
                    <div class="col-12 text-center py-5">
                        <h5 class="text-muted">No items added to this category yet.</h5>
                    </div>
                <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <?php include('include/jslinks.php') ?>
    <?php include('include/footer.php') ?>

    <script>
        $(document).ready(function () {
            if (typeof $.fn.lightGallery === 'function') {
                $('#dynamic-lightgallery').lightGallery({
                    selector: 'a.single-gallery',
                    download: false,
                    share: false
                });
            }
        });
    </script>
</body>

</html>
