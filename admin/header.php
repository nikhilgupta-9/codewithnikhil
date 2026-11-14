<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: auth/login.php");
    exit();
}

$adminUser = $_SESSION['admin_user'] ?? 'Admin';
$adminRole = ucfirst($_SESSION['admin_role'] ?? 'Super Admin');
$currentPage = basename($_SERVER['PHP_SELF'] ?? '');

// Real counts for sidebar notification badges if $conn is available
$pendingCommentsCount = 0;
$pendingSocialCount = 0;
$newLeadsCount = 0;

if (isset($conn) && $conn instanceof mysqli && !$conn->connect_error) {
    $q1 = $conn->query("SELECT COUNT(*) FROM `blog_comments` WHERE `status` = 'pending'");
    if ($q1) $pendingCommentsCount = (int)$q1->fetch_row()[0];

    $q2 = $conn->query("SELECT COUNT(*) FROM `social_jobs` WHERE `status` = 'draft'");
    if ($q2) $pendingSocialCount = (int)$q2->fetch_row()[0];

    $q3 = $conn->query("SELECT COUNT(*) FROM `inquiries` WHERE `status` = 'new'");
    if ($q3) $newLeadsCount = (int)$q3->fetch_row()[0];
}

// Active Menu Helpers
$isBlogActive = in_array($currentPage, ['add-blog.php', 'edit-blog.php', 'view-all-blog.php', 'blog-comments.php'], true);
$isSocialActive = in_array($currentPage, ['social-queue.php', 'social-oauth.php'], true);
$isReviewActive = in_array($currentPage, ['add-testimonial.php', 'edit-testimonial.php', 'view-testimonials.php', 'testimonials-social.php'], true);
$isPortfolioActive = in_array($currentPage, ['add-products.php', 'edit_products.php', 'show-products.php', 'show-products-review.php', 'add-categories.php', 'view-categories.php', 'edit_category.php', 'add-sub-category.php', 'view-sub-categories.php', 'edit_sub_category.php', 'multiple_img.php'], true);
$isSitePagesActive = in_array($currentPage, ['home-items.php', 'add-banner.php', 'edit_banner.php', 'about_us.php', 'add-about-us-section.php', 'add_contact.php', 'add-gallery.php'], true);
$isAdminActive = in_array($currentPage, ['all-admin.php', 'admin-create.php'], true);
?>

<!-- Responsive Bootstrap 5 Offcanvas Sidebar -->
<aside class="offcanvas-lg offcanvas-start admin-sidebar text-white d-flex flex-column" tabindex="-1" id="adminSidebar" aria-labelledby="adminSidebarLabel">
    
    <!-- Top Header: Brand Identity -->
    <div class="sidebar-header d-flex justify-content-between align-items-center px-3 py-3 border-bottom border-white border-opacity-10">
        <a href="index.php" class="text-decoration-none d-flex align-items-center gap-2 text-white">
            <div class="rounded-3 d-flex align-items-center justify-content-center p-1 bg-white bg-opacity-10 border border-white border-opacity-10 shadow-sm" style="width: 36px; height: 36px;">
                <img src="../assets/img/logo/fav-logo5.png" alt="NikhilWorks Favicon" width="26" height="26" style="object-fit: contain;">
            </div>
            <div>
                <div class="fw-bold fs-6 lh-1">Nikhil<span class="text-emerald" style="color: #10b981;">Works</span></div>
                <small class="text-white-50 text-uppercase fw-semibold" style="font-size: 9.5px; letter-spacing: 0.8px;">Executive Console</small>
            </div>
        </a>
        <button type="button" class="btn-close btn-close-white d-lg-none" data-bs-dismiss="offcanvas" data-bs-target="#adminSidebar" aria-label="Close"></button>
    </div>

    <!-- Executive User Profile Card -->
    <div class="p-3 pb-2">
        <div class="p-2 rounded-3 bg-white bg-opacity-10 border border-white border-opacity-10 d-flex align-items-center gap-2">
            <div class="position-relative flex-shrink-0">
                <img src="../assets/img/logo/fav-logo5.png" alt="Admin Favicon" class="rounded-circle border border-white border-opacity-25 p-1 bg-white" width="34" height="34" style="object-fit: contain;">
                <span class="position-absolute bottom-0 end-0 p-1 bg-success border border-dark rounded-circle"></span>
            </div>
            <div class="overflow-hidden flex-grow-1">
                <div class="text-white fw-semibold small text-truncate lh-sm"><?= htmlspecialchars($adminUser) ?></div>
                <small class="text-truncate d-block" style="color: #34d399; font-size: 11px;"><?= htmlspecialchars($adminRole) ?></small>
            </div>
        </div>
    </div>

    <!-- Quick Navigation Search Bar -->
    <div class="px-3 mb-2">
        <div class="input-group input-group-sm">
            <span class="input-group-text bg-white bg-opacity-10 border-white border-opacity-10 text-white-50">
                <i class="fa-solid fa-magnifying-glass fa-xs"></i>
            </span>
            <input type="text" id="sidebarSearch" class="form-control form-control-sm bg-white bg-opacity-10 border-white border-opacity-10 text-white shadow-none" placeholder="Filter menus..." autocomplete="off">
        </div>
    </div>

    <!-- Navigation Menu List -->
    <div class="flex-grow-1 overflow-y-auto px-2 pb-4">
        <ul class="nav flex-column gap-1" id="sidebarMenu">
            
            <!-- Dashboard -->
            <li class="nav-item">
                <a href="index.php" class="nav-link <?= $currentPage === 'index.php' ? 'active' : '' ?>">
                    <i class="fa-solid fa-chart-pie sidebar-icon"></i> 
                    <span>Dashboard</span>
                </a>
            </li>

            <li class="nav-header">Content &amp; Automation</li>

            <!-- Blogs & News -->
            <li class="nav-item">
                <a class="nav-link <?= $isBlogActive ? '' : 'collapsed' ?>" href="#blogSubmenu" data-bs-toggle="collapse" role="button" aria-expanded="<?= $isBlogActive ? 'true' : 'false' ?>" aria-controls="blogSubmenu">
                    <i class="fa-solid fa-newspaper sidebar-icon"></i> 
                    <span>Blogs &amp; News</span>
                    <?php if ($pendingCommentsCount > 0): ?>
                        <span class="badge rounded-pill bg-warning text-dark ms-2"><?= $pendingCommentsCount ?></span>
                    <?php endif; ?>
                    <i class="fa-solid fa-chevron-down submenu-arrow"></i>
                </a>
                <div class="collapse <?= $isBlogActive ? 'show' : '' ?>" id="blogSubmenu">
                    <ul class="submenu-nav">
                        <li><a href="add-blog.php" class="nav-link <?= $currentPage === 'add-blog.php' ? 'active' : '' ?>"><i class="fa-solid fa-pen-nib me-2"></i> Add New Blog</a></li>
                        <li><a href="view-all-blog.php" class="nav-link <?= $currentPage === 'view-all-blog.php' ? 'active' : '' ?>"><i class="fa-solid fa-list me-2"></i> Manage Blogs</a></li>
                        <li>
                            <a href="blog-comments.php" class="nav-link <?= $currentPage === 'blog-comments.php' ? 'active' : '' ?>">
                                <i class="fa-solid fa-comments me-2"></i> Comments
                                <?php if ($pendingCommentsCount > 0): ?>
                                    <span class="badge rounded-pill bg-warning text-dark ms-auto"><?= $pendingCommentsCount ?></span>
                                <?php endif; ?>
                            </a>
                        </li>
                    </ul>
                </div>
            </li>

            <!-- Social Automation -->
            <li class="nav-item">
                <a class="nav-link <?= $isSocialActive ? '' : 'collapsed' ?>" href="#socialSubmenu" data-bs-toggle="collapse" role="button" aria-expanded="<?= $isSocialActive ? 'true' : 'false' ?>" aria-controls="socialSubmenu">
                    <i class="fa-solid fa-share-nodes sidebar-icon"></i> 
                    <span>Social Automation</span>
                    <?php if ($pendingSocialCount > 0): ?>
                        <span class="badge rounded-pill bg-warning text-dark ms-2"><?= $pendingSocialCount ?></span>
                    <?php endif; ?>
                    <i class="fa-solid fa-chevron-down submenu-arrow"></i>
                </a>
                <div class="collapse <?= $isSocialActive ? 'show' : '' ?>" id="socialSubmenu">
                    <ul class="submenu-nav">
                        <li>
                            <a href="social-queue.php" class="nav-link <?= $currentPage === 'social-queue.php' ? 'active' : '' ?>">
                                <i class="fa-solid fa-list-check me-2"></i> Approval Queue
                                <?php if ($pendingSocialCount > 0): ?>
                                    <span class="badge rounded-pill bg-warning text-dark ms-auto"><?= $pendingSocialCount ?></span>
                                <?php endif; ?>
                            </a>
                        </li>
                        <li><a href="social-oauth.php" class="nav-link <?= $currentPage === 'social-oauth.php' ? 'active' : '' ?>"><i class="fa-solid fa-key me-2"></i> OAuth &amp; API Tokens</a></li>
                    </ul>
                </div>
            </li>

            <!-- Client Reviews -->
            <li class="nav-item">
                <a class="nav-link <?= $isReviewActive ? '' : 'collapsed' ?>" href="#reviewSubmenu" data-bs-toggle="collapse" role="button" aria-expanded="<?= $isReviewActive ? 'true' : 'false' ?>" aria-controls="reviewSubmenu">
                    <i class="fa-solid fa-star sidebar-icon"></i> 
                    <span>Client Reviews</span>
                    <i class="fa-solid fa-chevron-down submenu-arrow"></i>
                </a>
                <div class="collapse <?= $isReviewActive ? 'show' : '' ?>" id="reviewSubmenu">
                    <ul class="submenu-nav">
                        <li><a href="add-testimonial.php" class="nav-link <?= $currentPage === 'add-testimonial.php' ? 'active' : '' ?>"><i class="fa-solid fa-plus me-2"></i> Add Review</a></li>
                        <li><a href="view-testimonials.php" class="nav-link <?= $currentPage === 'view-testimonials.php' ? 'active' : '' ?>"><i class="fa-solid fa-table me-2"></i> All Reviews</a></li>
                        <li><a href="testimonials-social.php" class="nav-link <?= $currentPage === 'testimonials-social.php' ? 'active' : '' ?>"><i class="fa-solid fa-wand-magic-sparkles me-2"></i> Quote-Cards</a></li>
                    </ul>
                </div>
            </li>

            <li class="nav-header">Leads &amp; Portfolio</li>

            <!-- Inquiries / Leads -->
            <li class="nav-item">
                <a href="new-leads.php" class="nav-link <?= in_array($currentPage, ['new-leads.php', 'view_inquiry.php'], true) ? 'active' : '' ?>">
                    <i class="fa-solid fa-envelope-open-text sidebar-icon"></i> 
                    <span>Client Inquiries</span>
                    <?php if ($newLeadsCount > 0): ?>
                        <span class="badge rounded-pill bg-success ms-auto"><?= $newLeadsCount ?> new</span>
                    <?php endif; ?>
                </a>
            </li>

            <!-- Portfolio Projects -->
            <li class="nav-item">
                <a class="nav-link <?= $isPortfolioActive ? '' : 'collapsed' ?>" href="#portfolioSubmenu" data-bs-toggle="collapse" role="button" aria-expanded="<?= $isPortfolioActive ? 'true' : 'false' ?>" aria-controls="portfolioSubmenu">
                    <i class="fa-solid fa-laptop-code sidebar-icon"></i> 
                    <span>Portfolio Projects</span>
                    <i class="fa-solid fa-chevron-down submenu-arrow"></i>
                </a>
                <div class="collapse <?= $isPortfolioActive ? 'show' : '' ?>" id="portfolioSubmenu">
                    <ul class="submenu-nav">
                        <li><a href="add-products.php" class="nav-link <?= $currentPage === 'add-products.php' ? 'active' : '' ?>"><i class="fa-solid fa-plus me-2"></i> Add Project</a></li>
                        <li><a href="show-products.php" class="nav-link <?= in_array($currentPage, ['show-products.php', 'edit_products.php'], true) ? 'active' : '' ?>"><i class="fa-solid fa-briefcase me-2"></i> Manage Projects</a></li>
                        <li><a href="view-categories.php" class="nav-link <?= in_array($currentPage, ['view-categories.php', 'add-categories.php', 'edit_category.php'], true) ? 'active' : '' ?>"><i class="fa-solid fa-folder-tree me-2"></i> Categories</a></li>
                        <li><a href="view-sub-categories.php" class="nav-link <?= in_array($currentPage, ['view-sub-categories.php', 'add-sub-category.php', 'edit_sub_category.php'], true) ? 'active' : '' ?>"><i class="fa-solid fa-tags me-2"></i> Sub Categories</a></li>
                    </ul>
                </div>
            </li>

            <li class="nav-header">System &amp; Settings</li>

            <!-- Website Pages & Content -->
            <li class="nav-item">
                <a class="nav-link <?= $isSitePagesActive ? '' : 'collapsed' ?>" href="#siteContentSubmenu" data-bs-toggle="collapse" role="button" aria-expanded="<?= $isSitePagesActive ? 'true' : 'false' ?>" aria-controls="siteContentSubmenu">
                    <i class="fa-solid fa-sliders sidebar-icon"></i> 
                    <span>Site Content</span>
                    <i class="fa-solid fa-chevron-down submenu-arrow"></i>
                </a>
                <div class="collapse <?= $isSitePagesActive ? 'show' : '' ?>" id="siteContentSubmenu">
                    <ul class="submenu-nav">
                        <li><a href="home-items.php" class="nav-link <?= $currentPage === 'home-items.php' ? 'active' : '' ?>"><i class="fa-solid fa-image me-2"></i> Site Logo</a></li>
                        <li><a href="add-banner.php" class="nav-link <?= in_array($currentPage, ['add-banner.php', 'edit_banner.php'], true) ? 'active' : '' ?>"><i class="fa-solid fa-panorama me-2"></i> Home Banners</a></li>
                        <li><a href="about_us.php" class="nav-link <?= $currentPage === 'about_us.php' ? 'active' : '' ?>"><i class="fa-solid fa-user-tie me-2"></i> About Us Content</a></li>
                        <li><a href="add-about-us-section.php" class="nav-link <?= $currentPage === 'add-about-us-section.php' ? 'active' : '' ?>"><i class="fa-solid fa-puzzle-piece me-2"></i> About Sections</a></li>
                        <li><a href="add_contact.php" class="nav-link <?= $currentPage === 'add_contact.php' ? 'active' : '' ?>"><i class="fa-solid fa-address-book me-2"></i> Contact Details</a></li>
                        <li><a href="add-gallery.php" class="nav-link <?= $currentPage === 'add-gallery.php' ? 'active' : '' ?>"><i class="fa-solid fa-images me-2"></i> Media Gallery</a></li>
                    </ul>
                </div>
            </li>

            <!-- Administrators -->
            <li class="nav-item">
                <a class="nav-link <?= $isAdminActive ? '' : 'collapsed' ?>" href="#adminSubmenu" data-bs-toggle="collapse" role="button" aria-expanded="<?= $isAdminActive ? 'true' : 'false' ?>" aria-controls="adminSubmenu">
                    <i class="fa-solid fa-user-shield sidebar-icon"></i> 
                    <span>Administrators</span>
                    <i class="fa-solid fa-chevron-down submenu-arrow"></i>
                </a>
                <div class="collapse <?= $isAdminActive ? 'show' : '' ?>" id="adminSubmenu">
                    <ul class="submenu-nav">
                        <li><a href="all-admin.php" class="nav-link <?= $currentPage === 'all-admin.php' ? 'active' : '' ?>"><i class="fa-solid fa-users-gear me-2"></i> All Admins</a></li>
                        <li><a href="admin-create.php" class="nav-link <?= $currentPage === 'admin-create.php' ? 'active' : '' ?>"><i class="fa-solid fa-user-plus me-2"></i> Create Admin</a></li>
                    </ul>
                </div>
            </li>

            <!-- Quick Live Site Link -->
            <li class="nav-item mt-2 pt-2 border-top border-white border-opacity-10">
                <a href="../" target="_blank" class="nav-link">
                    <i class="fa-solid fa-arrow-up-right-from-square sidebar-icon text-info"></i> 
                    <span>Open Live Site</span>
                </a>
            </li>

            <!-- Logout -->
            <li class="nav-item mb-4">
                <a href="auth/logout.php" class="nav-link text-danger">
                    <i class="fa-solid fa-power-off sidebar-icon text-danger"></i> 
                    <span>Sign Out</span>
                </a>
            </li>
        </ul>
    </div>
</aside>

<script>
// Pure Vanilla JavaScript Search Filter for Sidebar
document.getElementById('sidebarSearch')?.addEventListener('input', function() {
    const q = this.value.toLowerCase().trim();
    document.querySelectorAll('#sidebarMenu > li.nav-item').forEach(item => {
        const text = item.textContent.toLowerCase();
        item.style.display = (q === '' || text.includes(q)) ? '' : 'none';
    });
    document.querySelectorAll('#sidebarMenu > li.nav-header').forEach(header => {
        header.style.display = q === '' ? '' : 'none';
    });
});
</script>