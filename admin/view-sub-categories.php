<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: auth/login.php");
    exit();
}
require_once "db-conn.php";
require_once "functions.php";

// Fetch all sub categories with parent category
$sql = "SELECT sc.*, c.categories as parent_category 
        FROM `sub_categories` sc
        LEFT JOIN `categories` c ON sc.parent_id = c.cate_id
        ORDER BY sc.id DESC";
$res = $conn->query($sql);
$subCategories = [];
if ($res) {
    while ($row = $res->fetch_assoc()) {
        $subCategories[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <title>Sub Categories Management | NikhilWorks Admin</title>
    <link rel="icon" type="image/png" sizes="32x32" href="../assets/img/logo/fav-logo5.png">
    <link rel="shortcut icon" href="../assets/img/logo/fav-logo5.png" type="image/png">
<?php include "links.php"; ?>
</head>

<body class="crm_body_bg">

<?php include "header.php"; ?>

<section class="main_content dashboard_part large_header_bg">
    <div class="container-fluid g-0">
        <div class="row">
            <div class="col-lg-12 p-0">
                <?php include "top_nav.php"; ?>
            </div>
        </div>
    </div>

    <div class="main_content_iner">
        <div class="container-fluid p-0">
            
            <!-- Page Header Card -->
            <div class="white_card card_height_100 mb-4 shadow-sm border-0">
                <div class="card-body p-4">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                        <div>
                            <div class="d-flex align-items-center gap-2">
                                <h3 class="fw-bold text-dark mb-0">Project Sub Categories</h3>
                                <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill"><?= count($subCategories) ?> total</span>
                            </div>
                            <p class="text-muted small mb-0 mt-1">Organize and manage nested portfolio and project taxonomy.</p>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <a href="view-categories.php" class="btn btn-outline-secondary btn-sm rounded-pill px-3">
                                <i class="fas fa-folder-tree me-1"></i> Parent Categories
                            </a>
                            <a href="add-sub-category.php" class="btn btn-primary btn-sm rounded-pill px-3 shadow-sm">
                                <i class="fas fa-plus me-1"></i> Add Sub Category
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sub Categories Table Card -->
            <div class="white_card shadow-sm border-0">
                <div class="card-header bg-white border-bottom py-3 d-flex flex-wrap justify-content-between align-items-center gap-3">
                    <div class="input-group input-group-sm" style="max-width: 320px;">
                        <span class="input-group-text bg-light border-end-0 text-muted"><i class="fas fa-search"></i></span>
                        <input type="text" id="subCatSearchInput" class="form-control bg-light border-start-0" placeholder="Filter sub categories...">
                    </div>
                </div>

                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0" id="subCategoryTable">
                            <thead class="table-light text-muted small text-uppercase">
                                <tr>
                                    <th class="ps-4" style="width: 60px;">#</th>
                                    <th>Sub Category Name</th>
                                    <th>Parent Category</th>
                                    <th>Slug URL</th>
                                    <th class="text-center">Status</th>
                                    <th class="text-center">Added Date</th>
                                    <th class="text-end pe-4" style="width: 120px;">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($subCategories)): ?>
                                    <tr>
                                        <td colspan="7" class="text-center py-5 text-muted">
                                            <i class="fas fa-tags fa-2x mb-2 d-block text-secondary opacity-50"></i>
                                            No sub categories found. Click "Add Sub Category" to create one.
                                        </td>
                                    </tr>
                                <?php else: ?>
                                    <?php $idx = 1; foreach ($subCategories as $row): 
                                        $isActive = ($row['status'] == '1');
                                        $parentName = $row['parent_category'] ?? 'N/A';
                                    ?>
                                        <tr class="sub-cat-row">
                                            <td class="ps-4 text-muted small"><?= $idx++ ?></td>
                                            <td>
                                                <div class="fw-semibold text-dark"><?= htmlspecialchars($row['categories']) ?></div>
                                                <small class="text-muted font-monospace" style="font-size: 11px;">ID: #<?= htmlspecialchars($row['cate_id']) ?></small>
                                            </td>
                                            <td>
                                                <span class="badge bg-light text-dark border">
                                                    <i class="fas fa-folder me-1 text-warning"></i><?= htmlspecialchars($parentName) ?>
                                                </span>
                                            </td>
                                            <td>
                                                <span class="text-muted small font-monospace">/<?= htmlspecialchars($row['slug_url']) ?></span>
                                            </td>
                                            <td class="text-center">
                                                <?php if ($isActive): ?>
                                                    <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 px-2 py-1">Active</span>
                                                <?php else: ?>
                                                    <span class="badge bg-secondary bg-opacity-10 text-secondary border border-secondary border-opacity-25 px-2 py-1">Inactive</span>
                                                <?php endif; ?>
                                            </td>
                                            <td class="text-center text-muted small">
                                                <?= !empty($row['added_on']) ? date('d M Y', strtotime($row['added_on'])) : 'N/A' ?>
                                            </td>
                                            <td class="text-end pe-4">
                                                <div class="d-inline-flex gap-1">
                                                    <a href="edit_sub_category.php?id=<?= $row['cate_id'] ?>" 
                                                       class="btn btn-sm btn-outline-primary rounded-circle" 
                                                       style="width: 32px; height: 32px; padding: 0; line-height: 30px; text-align: center;" 
                                                       title="Edit">
                                                        <i class="fas fa-pen fa-xs"></i>
                                                    </a>
                                                    <a href="delete_sub_category.php?id=<?= $row['cate_id'] ?>" 
                                                       onclick="return confirm('Are you sure you want to delete this sub-category?')" 
                                                       class="btn btn-sm btn-outline-danger rounded-circle" 
                                                       style="width: 32px; height: 32px; padding: 0; line-height: 30px; text-align: center;" 
                                                       title="Delete">
                                                        <i class="fas fa-trash fa-xs"></i>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<?php include "footer.php"; ?>

<script>
// Instant live filter for sub category rows
document.getElementById('subCatSearchInput')?.addEventListener('input', function() {
    const q = this.value.toLowerCase().trim();
    document.querySelectorAll('.sub-cat-row').forEach(row => {
        const text = row.textContent.toLowerCase();
        row.style.display = text.includes(q) ? '' : 'none';
    });
});
</script>

</body>
</html>
