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

// Get real counts for sidebar notification badges if $conn is available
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

<!-- Mobile Sidebar Backdrop Overlay -->
<div class="sidebar-overlay" id="sidebarOverlay" onclick="toggleMobileSidebar()" aria-hidden="true"></div>

<nav class="sidebar vertical-scroll dark_sidebar" id="adminSidebar">
    
    <!-- Top Branding & Mobile Close Button -->
    <div class="sidebar-brand-wrapper px-3 py-3 border-bottom border-secondary border-opacity-25 d-flex justify-content-between align-items-center">
        <a href="index.php" class="text-decoration-none d-flex align-items-center gap-2">
            <div class="brand-logo-icon rounded-3 d-flex align-items-center justify-content-center" style="width: 36px; height: 36px; background: rgba(173, 255, 28, 0.15); border: 1px solid rgba(173, 255, 28, 0.4);">
                <i class="fas fa-layer-group text-accent" style="color: #ADFF1C; font-size: 16px;"></i>
            </div>
            <div>
                <span class="text-white fw-bold d-block lh-1" style="font-size: 16px; letter-spacing: -0.3px;">
                    Nikhil<span style="color: #ADFF1C;">Works</span>
                </span>
                <span class="text-muted text-uppercase" style="font-size: 9px; letter-spacing: 1px;">Admin Console</span>
            </div>
        </a>
        <button type="button" class="btn btn-sm text-secondary d-lg-none p-1 border-0" onclick="toggleMobileSidebar()" aria-label="Close Sidebar" style="font-size: 18px;">
            <i class="fas fa-times"></i>
        </button>
    </div>

    <!-- Admin User Quick Card -->
    <div class="admin-profile-card mx-3 my-3 p-2 rounded-3 border border-secondary border-opacity-25" style="background: rgba(255, 255, 255, 0.03);">
        <div class="d-flex align-items-center gap-2">
            <div class="position-relative">
                <img src="assets/img/logo_icon.jpg" alt="Admin" class="rounded-circle border border-primary border-opacity-50" width="40" height="40" style="object-fit: cover;">
                <span class="position-absolute bottom-0 end-0 bg-success border border-dark rounded-circle" style="width: 10px; height: 10px;"></span>
            </div>
            <div class="overflow-hidden">
                <div class="text-white fw-semibold text-truncate small"><?= htmlspecialchars($adminUser) ?></div>
                <div class="badge bg-primary bg-opacity-25 text-info px-2 py-0" style="font-size: 10px; font-weight: 500;">
                    <i class="fas fa-shield-alt me-1"></i><?= htmlspecialchars($adminRole) ?>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Instant Search / Filter Box -->
    <div class="search-box px-3 mb-2">
        <div class="input-group input-group-sm">
            <span class="input-group-text bg-dark border-secondary border-opacity-50 text-muted ps-2 pe-1">
                <i class="fas fa-search fa-xs"></i>
            </span>
            <input type="text" id="sidebarSearch" class="form-control bg-dark border-secondary border-opacity-50 text-white" placeholder="Filter menus..." style="font-size: 12px;">
        </div>
    </div>

    <!-- Navigation Menus -->
    <ul id="sidebar_menu" class="sidebar-menu">
        
        <!-- Dashboard -->
        <li class="<?= $currentPage === 'index.php' ? 'mm-active' : '' ?>">
            <a href="index.php" class="<?= $currentPage === 'index.php' ? 'active' : '' ?>">
                <i class="fas fa-tachometer-alt" style="color: #38bdf8;"></i> 
                <span>Dashboard</span>
            </a>
        </li>

        <li class="menu-label text-muted text-uppercase px-3 mt-3 mb-1" style="font-size: 10px; font-weight: 700; letter-spacing: 0.8px;">
            Content &amp; Automation
        </li>

        <!-- Blogs & Content -->
        <li class="<?= $isBlogActive ? 'mm-active' : '' ?>">
            <a class="has-arrow <?= $isBlogActive ? 'active' : '' ?>" href="#" aria-expanded="<?= $isBlogActive ? 'true' : 'false' ?>">
                <i class="fas fa-newspaper" style="color: #c084fc;"></i> 
                <span>Blogs &amp; News</span>
                <?php if ($pendingCommentsCount > 0): ?>
                    <span class="badge bg-warning text-dark ms-auto" style="font-size: 10px;"><?= $pendingCommentsCount ?></span>
                <?php endif; ?>
            </a>
            <ul class="<?= $isBlogActive ? 'mm-show' : '' ?>">
                <li><a href="add-blog.php" class="<?= $currentPage === 'add-blog.php' ? 'active' : '' ?>"><i class="fas fa-pen-nib me-2"></i> Add New Blog</a></li>
                <li><a href="view-all-blog.php" class="<?= $currentPage === 'view-all-blog.php' ? 'active' : '' ?>"><i class="fas fa-list me-2"></i> Manage Blogs</a></li>
                <li>
                    <a href="blog-comments.php" class="<?= $currentPage === 'blog-comments.php' ? 'active' : '' ?>">
                        <i class="fas fa-comments me-2"></i> Comments 
                        <?php if ($pendingCommentsCount > 0): ?>
                            <span class="badge bg-warning text-dark ms-1"><?= $pendingCommentsCount ?></span>
                        <?php endif; ?>
                    </a>
                </li>
            </ul>
        </li>

        <!-- Social Automation -->
        <li class="<?= $isSocialActive ? 'mm-active' : '' ?>">
            <a class="has-arrow <?= $isSocialActive ? 'active' : '' ?>" href="#" aria-expanded="<?= $isSocialActive ? 'true' : 'false' ?>">
                <i class="fas fa-share-nodes" style="color: #60a5fa;"></i> 
                <span>Social Automation</span>
                <?php if ($pendingSocialCount > 0): ?>
                    <span class="badge bg-danger ms-auto" style="font-size: 10px;"><?= $pendingSocialCount ?></span>
                <?php endif; ?>
            </a>
            <ul class="<?= $isSocialActive ? 'mm-show' : '' ?>">
                <li>
                    <a href="social-queue.php" class="<?= $currentPage === 'social-queue.php' ? 'active' : '' ?>">
                        <i class="fas fa-tasks me-2"></i> Approval Queue
                        <?php if ($pendingSocialCount > 0): ?>
                            <span class="badge bg-danger ms-1"><?= $pendingSocialCount ?></span>
                        <?php endif; ?>
                    </a>
                </li>
                <li><a href="social-oauth.php" class="<?= $currentPage === 'social-oauth.php' ? 'active' : '' ?>"><i class="fas fa-key me-2"></i> OAuth &amp; API Tokens</a></li>
            </ul>
        </li>

        <!-- Testimonials -->
        <li class="<?= $isReviewActive ? 'mm-active' : '' ?>">
            <a class="has-arrow <?= $isReviewActive ? 'active' : '' ?>" href="#" aria-expanded="<?= $isReviewActive ? 'true' : 'false' ?>">
                <i class="fas fa-quote-left" style="color: #34d399;"></i> 
                <span>Client Reviews</span>
            </a>
            <ul class="<?= $isReviewActive ? 'mm-show' : '' ?>">
                <li><a href="add-testimonial.php" class="<?= $currentPage === 'add-testimonial.php' ? 'active' : '' ?>"><i class="fas fa-plus me-2"></i> Add Review</a></li>
                <li><a href="view-testimonials.php" class="<?= $currentPage === 'view-testimonials.php' ? 'active' : '' ?>"><i class="fas fa-table me-2"></i> All Reviews</a></li>
                <li><a href="testimonials-social.php" class="<?= $currentPage === 'testimonials-social.php' ? 'active' : '' ?>"><i class="fas fa-wand-magic-sparkles me-2"></i> Quote-Cards &amp; Share</a></li>
            </ul>
        </li>

        <li class="menu-label text-muted text-uppercase px-3 mt-3 mb-1" style="font-size: 10px; font-weight: 700; letter-spacing: 0.8px;">
            Leads &amp; Projects
        </li>

        <!-- Inquiries / Leads -->
        <li class="<?= in_array($currentPage, ['new-leads.php', 'view_inquiry.php'], true) ? 'mm-active' : '' ?>">
            <a href="new-leads.php" class="<?= in_array($currentPage, ['new-leads.php', 'view_inquiry.php'], true) ? 'active' : '' ?>">
                <i class="fas fa-envelope-open-text" style="color: #4ade80;"></i> 
                <span>Client Inquiries</span>
                <?php if ($newLeadsCount > 0): ?>
                    <span class="badge bg-success ms-auto"><?= $newLeadsCount ?> new</span>
                <?php endif; ?>
            </a>
        </li>

        <!-- Portfolio Projects -->
        <li class="<?= $isPortfolioActive ? 'mm-active' : '' ?>">
            <a class="has-arrow <?= $isPortfolioActive ? 'active' : '' ?>" href="#" aria-expanded="<?= $isPortfolioActive ? 'true' : 'false' ?>">
                <i class="fas fa-laptop-code" style="color: #fbbf24;"></i> 
                <span>Portfolio Projects</span>
            </a>
            <ul class="<?= $isPortfolioActive ? 'mm-show' : '' ?>">
                <li><a href="add-products.php" class="<?= $currentPage === 'add-products.php' ? 'active' : '' ?>"><i class="fas fa-plus me-2"></i> Add New Project</a></li>
                <li><a href="show-products.php" class="<?= in_array($currentPage, ['show-products.php', 'edit_products.php'], true) ? 'active' : '' ?>"><i class="fas fa-briefcase me-2"></i> Manage Projects</a></li>
                <li><a href="view-categories.php" class="<?= in_array($currentPage, ['view-categories.php', 'add-categories.php', 'edit_category.php'], true) ? 'active' : '' ?>"><i class="fas fa-folder-tree me-2"></i> Categories</a></li>
                <li><a href="view-sub-categories.php" class="<?= in_array($currentPage, ['view-sub-categories.php', 'add-sub-category.php', 'edit_sub_category.php'], true) ? 'active' : '' ?>"><i class="fas fa-tags me-2"></i> Sub Categories</a></li>
            </ul>
        </li>

        <li class="menu-label text-muted text-uppercase px-3 mt-3 mb-1" style="font-size: 10px; font-weight: 700; letter-spacing: 0.8px;">
            Configuration
        </li>

        <!-- Website Pages & Content -->
        <li class="<?= $isSitePagesActive ? 'mm-active' : '' ?>">
            <a class="has-arrow <?= $isSitePagesActive ? 'active' : '' ?>" href="#" aria-expanded="<?= $isSitePagesActive ? 'true' : 'false' ?>">
                <i class="fas fa-globe" style="color: #f472b6;"></i> 
                <span>Site Content</span>
            </a>
            <ul class="<?= $isSitePagesActive ? 'mm-show' : '' ?>">
                <li><a href="home-items.php" class="<?= $currentPage === 'home-items.php' ? 'active' : '' ?>"><i class="fas fa-image me-2"></i> Site Logo</a></li>
                <li><a href="add-banner.php" class="<?= in_array($currentPage, ['add-banner.php', 'edit_banner.php'], true) ? 'active' : '' ?>"><i class="fas fa-panorama me-2"></i> Home Banners</a></li>
                <li><a href="about_us.php" class="<?= $currentPage === 'about_us.php' ? 'active' : '' ?>"><i class="fas fa-user-tie me-2"></i> About Us Content</a></li>
                <li><a href="add-about-us-section.php" class="<?= $currentPage === 'add-about-us-section.php' ? 'active' : '' ?>"><i class="fas fa-puzzle-piece me-2"></i> About Sections</a></li>
                <li><a href="add_contact.php" class="<?= $currentPage === 'add_contact.php' ? 'active' : '' ?>"><i class="fas fa-address-book me-2"></i> Contact Details</a></li>
                <li><a href="add-gallery.php" class="<?= $currentPage === 'add-gallery.php' ? 'active' : '' ?>"><i class="fas fa-images me-2"></i> Media Gallery</a></li>
            </ul>
        </li>

        <!-- Users & Security -->
        <li class="<?= $isAdminActive ? 'mm-active' : '' ?>">
            <a class="has-arrow <?= $isAdminActive ? 'active' : '' ?>" href="#" aria-expanded="<?= $isAdminActive ? 'true' : 'false' ?>">
                <i class="fas fa-user-shield" style="color: #94a3b8;"></i> 
                <span>Administrators</span>
            </a>
            <ul class="<?= $isAdminActive ? 'mm-show' : '' ?>">
                <li><a href="all-admin.php" class="<?= $currentPage === 'all-admin.php' ? 'active' : '' ?>"><i class="fas fa-users-gear me-2"></i> All Admins</a></li>
                <li><a href="admin-create.php" class="<?= $currentPage === 'admin-create.php' ? 'active' : '' ?>"><i class="fas fa-user-plus me-2"></i> Create Admin</a></li>
            </ul>
        </li>

        <!-- Quick Live Site Link -->
        <li class="mt-3">
            <a href="../" target="_blank" class="text-info">
                <i class="fas fa-external-link-alt text-info"></i> 
                <span>Open Live Site</span>
            </a>
        </li>

        <!-- Logout -->
        <li class="mt-2 mb-5 border-top border-secondary border-opacity-25 pt-2">
            <a href="auth/logout.php" class="text-danger">
                <i class="fas fa-power-off text-danger"></i> 
                <span>Sign Out</span>
            </a>
        </li>
    </ul>
</nav>

<style>
/* Modern Dark Executive Sidebar Styling */
.sidebar.dark_sidebar {
    background: #06191b !important;
    border-right: 1px solid rgba(255, 255, 255, 0.08);
    transition: transform 0.3s cubic-bezier(0.16, 1, 0.3, 1), left 0.3s cubic-bezier(0.16, 1, 0.3, 1);
    z-index: 1050;
    width: 260px;
    height: 100vh;
    position: fixed;
    top: 0;
    left: 0;
    overflow-y: auto;
    overflow-x: hidden;
    scrollbar-width: thin;
    scrollbar-color: rgba(255, 255, 255, 0.15) transparent;
}
.sidebar.dark_sidebar::-webkit-scrollbar {
    width: 4px;
}
.sidebar.dark_sidebar::-webkit-scrollbar-thumb {
    background: rgba(255, 255, 255, 0.15);
    border-radius: 4px;
}

.sidebar-menu {
    padding-left: 0;
    list-style: none;
    margin-bottom: 60px;
}
.sidebar-menu li a {
    color: #94a3b8;
    border-radius: 8px;
    margin: 2px 10px;
    padding: 9px 12px;
    transition: all 0.2s ease;
    display: flex;
    align-items: center;
    gap: 10px;
    font-size: 13.5px;
    font-weight: 500;
    text-decoration: none;
}
.sidebar-menu li a:hover {
    background: rgba(16, 64, 65, 0.5) !important;
    color: #ADFF1C !important;
}
.sidebar-menu li a.active,
.sidebar-menu li.mm-active > a {
    background: rgba(173, 255, 28, 0.12) !important;
    color: #ADFF1C !important;
    font-weight: 600;
}
.sidebar-menu li a i {
    width: 18px;
    text-align: center;
    font-size: 14px;
}
.sidebar-menu ul {
    list-style: none;
    padding-left: 20px;
    background: rgba(0, 0, 0, 0.15);
    margin: 4px 10px;
    border-radius: 8px;
    padding: 6px 0;
}
.sidebar-menu ul li a {
    font-size: 12.5px;
    padding: 7px 12px;
    margin: 1px 6px;
    color: #8b9bb4;
}
.sidebar-menu ul li a:hover,
.sidebar-menu ul li a.active {
    color: #ADFF1C !important;
    background: rgba(173, 255, 28, 0.08) !important;
}

/* Sidebar Backdrop Overlay */
.sidebar-overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100vw;
    height: 100vh;
    background: rgba(4, 18, 19, 0.7);
    backdrop-filter: blur(4px);
    -webkit-backdrop-filter: blur(4px);
    z-index: 1040;
    display: none;
    opacity: 0;
    transition: opacity 0.3s ease;
}
.sidebar-overlay.active {
    display: block !important;
    opacity: 1 !important;
}

/* Mobile Responsive Sidebar Off-canvas */
@media (max-width: 991px) {
    .sidebar.dark_sidebar {
        left: -280px !important;
        width: 280px !important;
        box-shadow: none;
    }
    .sidebar.dark_sidebar.mobile-open {
        left: 0 !important;
        box-shadow: 12px 0 35px rgba(0, 0, 0, 0.6) !important;
    }
    .main_content {
        padding-left: 0 !important;
        margin-left: 0 !important;
        width: 100% !important;
    }
}
</style>

<script>
// Sidebar search filter
document.getElementById('sidebarSearch')?.addEventListener('input', function() {
    let filter = this.value.toLowerCase().trim();
    document.querySelectorAll('#sidebar_menu > li').forEach(item => {
        if (item.classList.contains('menu-label')) {
            item.style.display = filter.length > 0 ? 'none' : '';
            return;
        }
        let text = item.textContent.toLowerCase();
        item.style.display = text.includes(filter) ? '' : 'none';
    });
});

// Mobile Sidebar Toggle
function toggleMobileSidebar() {
    const sidebar = document.getElementById('adminSidebar');
    const overlay = document.getElementById('sidebarOverlay');
    if (!sidebar || !overlay) return;
    
    const isOpen = sidebar.classList.contains('mobile-open');
    if (isOpen) {
        sidebar.classList.remove('mobile-open');
        overlay.classList.remove('active');
        document.body.style.overflow = '';
    } else {
        sidebar.classList.add('mobile-open');
        overlay.classList.add('active');
        document.body.style.overflow = 'hidden'; // prevent background scrolling on mobile
    }
}

// Close sidebar on escape key press
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        const sidebar = document.getElementById('adminSidebar');
        if (sidebar && sidebar.classList.contains('mobile-open')) {
            toggleMobileSidebar();
        }
    }
});
</script>
