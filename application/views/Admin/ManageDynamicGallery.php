<!DOCTYPE html>
<html lang="en" class="semi-dark">
<head>
    <?php include('include/headerlinks.php'); ?>
    <title>Manage Gallery Categories | Admin</title>
    <style>
        .table td, .table th { vertical-align: middle !important; }
        .badge { font-size: 0.85rem; padding: 0.5em 0.8em; }
        .slug-code { background: #f8f9fa; padding: 2px 5px; border-radius: 3px; font-family: monospace; color: #e83e8c; }
        .action-btns { white-space: nowrap; }
    </style>
</head>
<body>
<div class="wrapper">
    <?php include('include/header.php'); ?>
    <?php include('include/sidebar.php'); ?>

    <main class="page-content">
        <div class="card">
            <div class="card-header py-3">
                <div class="row align-items-center m-0">
                    <div class="col-sm-6">
                        <h6 class="mb-0">Manage Gallery Categories</h6>
                    </div>
                    <div class="col-sm-6 text-end">
                        <button class="btn btn-primary" type="button" data-bs-toggle="modal" data-bs-target="#addCategoryModal">
                            <i class="fa fa-plus"></i>&ensp;Add Category
                        </button>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table id="example2" class="table table-striped table-bordered" style="width:100%">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Thumbnail</th>
                                <th>Category Name</th>
                                <th>URL Slug</th>
                                <th>H1 Title</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($categories as $i => $cat): ?>
                            <tr>
                                <td><?= $i + 1; ?></td>
                                <td>
                                    <?php if ($cat->thumbnail): ?>
                                        <img src="<?= base_url('public/uploads/category_thumbnails/' . $cat->thumbnail); ?>" alt="Thumb" style="width: 60px; height: 40px; object-fit: cover; border-radius: 4px;">
                                    <?php else: ?>
                                        <span class="text-muted">No Image</span>
                                    <?php endif; ?>
                                </td>
                                <td><strong><?= htmlspecialchars($cat->category_name); ?></strong></td>
                                <td><span class="slug-code"><?= htmlspecialchars($cat->slug); ?></span></td>
                                <td><?= $cat->h1_title ? htmlspecialchars($cat->h1_title) : '<span class="text-muted">Not Set</span>'; ?></td>
                                <td>
                                    <span class="badge bg-<?= $cat->status ? 'success' : 'danger'; ?>">
                                        <?= $cat->status ? 'Active' : 'Inactive'; ?>
                                    </span>
                                </td>
                                <td class="action-btns">
                                    <a href="<?= base_url('Admin/ManageDynamicGalleryItems/' . $cat->id); ?>" class="btn btn-outline-info btn-sm" title="Manage Items">
                                        <i class="bi bi-images"></i> Items
                                    </a>
                                    <button class="btn btn-outline-warning btn-sm edit-cat"
                                            data-id="<?= $cat->id; ?>"
                                            data-name="<?= htmlspecialchars($cat->category_name, ENT_QUOTES); ?>"
                                            data-slug="<?= htmlspecialchars($cat->slug, ENT_QUOTES); ?>"
                                            data-h1="<?= htmlspecialchars($cat->h1_title ?? '', ENT_QUOTES); ?>"
                                            data-desc="<?= htmlspecialchars($cat->description_text ?? '', ENT_QUOTES); ?>"
                                            data-thumb="<?= htmlspecialchars($cat->thumbnail ?? '', ENT_QUOTES); ?>"
                                            data-status="<?= $cat->status; ?>" title="Edit Category">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    <button class="btn btn-outline-danger btn-sm delete-cat" data-id="<?= $cat->id; ?>" title="Delete Category">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>
</div>

<!-- Add Modal -->
<div class="modal fade" id="addCategoryModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="addCategoryForm" action="<?= base_url('Admin/AddDynamicGalleryCategory'); ?>" method="post" enctype="multipart/form-data">
                <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                <div class="modal-header">
                    <h4 class="modal-title">Add Category</h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="form-group mb-3">
                        <label>Category Name</label>
                        <input type="text" name="category_name" class="form-control" required placeholder="e.g. Farewell 2025">
                    </div>
                    <div class="form-group mb-3">
                        <label>URL Slug (Leave blank for auto)</label>
                        <input type="text" name="slug" class="form-control" placeholder="e.g. farewell-2025">
                    </div>
                    <div class="form-group mb-3">
                        <label>H1 Title</label>
                        <input type="text" name="h1_title" class="form-control" placeholder="Page Heading">
                    </div>
                    <div class="form-group mb-3">
                        <label>Description Text</label>
                        <textarea name="description_text" class="form-control" placeholder="Page Sub-heading / Description"></textarea>
                    </div>
                    <div class="form-group mb-3">
                        <label>Thumbnail Image</label>
                        <input type="file" name="thumbnail" class="form-control" accept="image/*">
                    </div>
                    <div class="form-group">
                        <label>Status</label>
                        <select name="status" class="form-control">
                            <option value="1">Active</option>
                            <option value="0">Inactive</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">Save Category</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Modal -->
<div class="modal fade" id="editCategoryModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="editCategoryForm" action="<?= base_url('Admin/UpdateDynamicGalleryCategory'); ?>" method="post" enctype="multipart/form-data">
                <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                <input type="hidden" name="id" id="edit_cat_id">
                <div class="modal-header">
                    <h4 class="modal-title">Edit Category</h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="form-group mb-3">
                        <label>Category Name</label>
                        <input type="text" name="category_name" id="edit_cat_name" class="form-control" required>
                    </div>
                    <div class="form-group mb-3">
                        <label>URL Slug</label>
                        <input type="text" name="slug" id="edit_cat_slug" class="form-control">
                    </div>
                    <div class="form-group mb-3">
                        <label>H1 Title</label>
                        <input type="text" name="h1_title" id="edit_cat_h1" class="form-control">
                    </div>
                    <div class="form-group mb-3">
                        <label>Description Text</label>
                        <textarea name="description_text" id="edit_cat_desc" class="form-control"></textarea>
                    </div>
                    <div id="curr_thumb_div" class="mb-3 d-none">
                        <label>Current Thumbnail</label><br>
                        <img id="edit_curr_thumb" src="" alt="Thumb" style="width: 100px; height: 70px; object-fit: cover; border-radius: 4px; border: 1px solid #ddd;">
                    </div>
                    <div class="form-group mb-3">
                        <label>Thumbnail Image (Leave blank to keep current)</label>
                        <input type="file" name="thumbnail" class="form-control" accept="image/*">
                    </div>
                    <div class="form-group">
                        <label>Status</label>
                        <select name="status" id="edit_cat_status" class="form-control">
                            <option value="1">Active</option>
                            <option value="0">Inactive</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">Update Category</button>
                </div>
            </form>
        </div>
    </div>
</div>

<form id="deleteCategoryForm" action="<?= base_url('Admin/DeleteDynamicGalleryCategory'); ?>" method="post" class="d-none">
    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
    <input type="hidden" name="id" id="delete_cat_id">
</form>

<?php include('include/jslinks.php'); ?>
<script>
$(document).ready(function() {
    <?php if ($this->session->flashdata('success')): ?>
        iziToast.success({ title: 'Success', message: '<?= addslashes($this->session->flashdata('success')); ?>', position: 'topRight' });
    <?php elseif ($this->session->flashdata('error')): ?>
        iziToast.error({ title: 'Error', message: '<?= addslashes($this->session->flashdata('error')); ?>', position: 'topRight' });
    <?php endif; ?>

    $(document).on('click', '.edit-cat', function() {
        $('#edit_cat_id').val($(this).data('id'));
        $('#edit_cat_name').val($(this).data('name'));
        $('#edit_cat_slug').val($(this).data('slug'));
        $('#edit_cat_h1').val($(this).data('h1'));
        $('#edit_cat_desc').val($(this).data('desc'));
        $('#edit_cat_status').val($(this).data('status'));

        let thumb = $(this).data('thumb');
        if(thumb) {
            $('#edit_curr_thumb').attr('src', '<?= base_url("public/uploads/category_thumbnails/"); ?>' + thumb);
            $('#curr_thumb_div').removeClass('d-none');
        } else {
            $('#curr_thumb_div').addClass('d-none');
        }

        var myModal = new bootstrap.Modal(document.getElementById('editCategoryModal'));
        myModal.show();
    });

    $(document).on('click', '.delete-cat', function() {
        let id = $(this).data('id');
        Swal.fire({
            title: 'Are you sure?',
            text: "This will delete all items in this category!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                $('#delete_cat_id').val(id);
                $('#deleteCategoryForm').submit();
            }
        });
    });
});
</script>
</body>
</html>
