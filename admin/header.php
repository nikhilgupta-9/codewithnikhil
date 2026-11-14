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

<nav class="sidebar dark_sidebar" id="adminSidebar">
    
    <!-- Top Header: Brand Identity -->
    <div class="sidebar-header d-flex justify-content-between align-items-center px-3 py-3 border-bottom border-white border-opacity-10">
        <a href="index.php" class="text-decoration-none d-flex align-items-center gap-2">
            <div class="brand-badge d-flex align-items-center justify-content-center">
                <i class="fas fa-layer-group text-white fa-sm"></i>
            </div>
            <div>
                <div class="brand-title text-white fw-bold leading-none">Nikhil<span class="text-emerald">Works</span></div>
                <div class="brand-sub">Executive Console</div>
            </div>
        </a>
        <button type="button" class="btn btn-sm btn-link text-white-50 p-1 d-lg-none border-0 text-decoration-none" onclick="toggleMobileSidebar()" aria-label="Close Sidebar">
            <i class="fas fa-times fa-lg"></i>
        </button>
    </div>

    <!-- Executive User Profile Pill -->
    <div class="sidebar-profile-card mx-3 my-3 p-2 rounded-3 border border-white border-opacity-10 d-flex align-items-center gap-2">
        <div class="position-relative flex-shrink-0">
            <img src="assets/img/logo_icon.jpg" alt="Admin" class="rounded-circle border border-white border-opacity-20" width="36" height="36" style="object-fit: cover;">
            <span class="status-pulse-dot"></span>
        </div>
        <div class="overflow-hidden flex-grow-1">
            <div class="text-white fw-semibold small text-truncate leading-tight"><?= htmlspecialchars($adminUser) ?></div>
            <div class="user-role-text text-truncate"><?= htmlspecialchars($adminRole) ?></div>
        </div>
    </div>
    
    <!-- Quick Search Bar -->
    <div class="sidebar-search px-3 mb-2">
        <div class="input-group input-group-sm">
            <span class="input-group-text bg-transparent border-0 text-muted ps-2 pe-1">
                <i class="fas fa-search fa-xs"></i>
            </span>
            <input type="text" id="sidebarSearch" class="form-control bg-transparent border-0 text-white shadow-none ps-1" placeholder="Search navigation..." autocomplete="off">
        </div>
    </div>

    <!-- Navigation Menu List -->
    <ul id="sidebar_menu" class="sidebar-menu">
        
        <!-- Dashboard -->
        <li class="<?= $currentPage === 'index.php' ? 'mm-active' : '' ?>">
            <a href="index.php" class="<?= $currentPage === 'index.php' ? 'active' : '' ?>">
                <i class="fas fa-chart-pie sidebar-icon"></i> 
                <span>Dashboard</span>
            </a>
        </li>

        <li class="menu-label">Content &amp; Automation</li>

        <!-- Blogs & Content -->
        <li class="<?= $isBlogActive ? 'mm-active' : '' ?>">
            <a class="has-arrow <?= $isBlogActive ? 'active' : '' ?>" href="#" aria-expanded="<?= $isBlogActive ? 'true' : 'false' ?>">
                <i class="fas fa-newspaper sidebar-icon"></i> 
                <span>Blogs &amp; News</span>
                <?php if ($pendingCommentsCount > 0): ?>
                    <span class="badge badge-accent ms-auto"><?= $pendingCommentsCount ?></span>
                <?php endif; ?>
            </a>
            <ul class="<?= $isBlogActive ? 'mm-show' : '' ?>">
                <li><a href="add-blog.php" class="<?= $currentPage === 'add-blog.php' ? 'active' : '' ?>"><i class="fas fa-pen-nib sidebar-sub-icon"></i> Add New Blog</a></li>
                <li><a href="view-all-blog.php" class="<?= $currentPage === 'view-all-blog.php' ? 'active' : '' ?>"><i class="fas fa-list sidebar-sub-icon"></i> Manage Blogs</a></li>
                <li>
                    <a href="blog-comments.php" class="<?= $currentPage === 'blog-comments.php' ? 'active' : '' ?>">
                        <i class="fas fa-comments sidebar-sub-icon"></i> Comments 
                        <?php if ($pendingCommentsCount > 0): ?>
                            <span class="badge badge-accent ms-auto"><?= $pendingCommentsCount ?></span>
                        <?php endif; ?>
                    </a>
                </li>
            </ul>
        </li>

        <!-- Social Automation -->
        <li class="<?= $isSocialActive ? 'mm-active' : '' ?>">
            <a class="has-arrow <?= $isSocialActive ? 'active' : '' ?>" href="#" aria-expanded="<?= $isSocialActive ? 'true' : 'false' ?>">
                <i class="fas fa-share-nodes sidebar-icon"></i> 
                <span>Social Automation</span>
                <?php if ($pendingSocialCount > 0): ?>
                    <span class="badge badge-accent ms-auto"><?= $pendingSocialCount ?></span>
                <?php endif; ?>
            </a>
            <ul class="<?= $isSocialActive ? 'mm-show' : '' ?>">
                <li>
                    <a href="social-queue.php" class="<?= $currentPage === 'social-queue.php' ? 'active' : '' ?>">
                        <i class="fas fa-tasks sidebar-sub-icon"></i> Approval Queue
                        <?php if ($pendingSocialCount > 0): ?>
                            <span class="badge badge-accent ms-auto"><?= $pendingSocialCount ?></span>
                        <?php endif; ?>
                    </a>
                </li>
                <li><a href="social-oauth.php" class="<?= $currentPage === 'social-oauth.php' ? 'active' : '' ?>"><i class="fas fa-key sidebar-sub-icon"></i> OAuth &amp; API Tokens</a></li>
            </ul>
        </li>

        <!-- Client Testimonials -->
        <li class="<?= $isReviewActive ? 'mm-active' : '' ?>">
            <a class="has-arrow <?= $isReviewActive ? 'active' : '' ?>" href="#" aria-expanded="<?= $isReviewActive ? 'true' : 'false' ?>">
                <i class="fas fa-star sidebar-icon"></i> 
                <span>Client Reviews</span>
            </a>
            <ul class="<?= $isReviewActive ? 'mm-show' : '' ?>">
                <li><a href="add-testimonial.php" class="<?= $currentPage === 'add-testimonial.php' ? 'active' : '' ?>"><i class="fas fa-plus sidebar-sub-icon"></i> Add Review</a></li>
                <li><a href="view-testimonials.php" class="<?= $currentPage === 'view-testimonials.php' ? 'active' : '' ?>"><i class="fas fa-table sidebar-sub-icon"></i> All Reviews</a></li>
                <li><a href="testimonials-social.php" class="<?= $currentPage === 'testimonials-social.php' ? 'active' : '' ?>"><i class="fas fa-wand-magic-sparkles sidebar-sub-icon"></i> Quote-Cards</a></li>
            </ul>
        </li>

        <li class="menu-label">Leads &amp; Portfolio</li>

        <!-- Inquiries / Leads -->
        <li class="<?= in_array($currentPage, ['new-leads.php', 'view_inquiry.php'], true) ? 'mm-active' : '' ?>">
            <a href="new-leads.php" class="<?= in_array($currentPage, ['new-leads.php', 'view_inquiry.php'], true) ? 'active' : '' ?>">
                <i class="fas fa-envelope-open-text sidebar-icon"></i> 
                <span>Client Inquiries</span>
                <?php if ($newLeadsCount > 0): ?>
                    <span class="badge badge-emerald ms-auto"><?= $newLeadsCount ?> new</span>
                <?php endif; ?>
            </a>
        </li>

        <!-- Portfolio Projects -->
        <li class="<?= $isPortfolioActive ? 'mm-active' : '' ?>">
            <a class="has-arrow <?= $isPortfolioActive ? 'active' : '' ?>" href="#" aria-expanded="<?= $isPortfolioActive ? 'true' : 'false' ?>">
                <i class="fas fa-laptop-code sidebar-icon"></i> 
                <span>Portfolio Projects</span>
            </a>
            <ul class="<?= $isPortfolioActive ? 'mm-show' : '' ?>">
                <li><a href="add-products.php" class="<?= $currentPage === 'add-products.php' ? 'active' : '' ?>"><i class="fas fa-plus sidebar-sub-icon"></i> Add Project</a></li>
                <li><a href="show-products.php" class="<?= in_array($currentPage, ['show-products.php', 'edit_products.php'], true) ? 'active' : '' ?>"><i class="fas fa-briefcase sidebar-sub-icon"></i> Manage Projects</a></li>
                <li><a href="view-categories.php" class="<?= in_array($currentPage, ['view-categories.php', 'add-categories.php', 'edit_category.php'], true) ? 'active' : '' ?>"><i class="fas fa-folder-tree sidebar-sub-icon"></i> Categories</a></li>
                <li><a href="view-sub-categories.php" class="<?= in_array($currentPage, ['view-sub-categories.php', 'add-sub-category.php', 'edit_sub_category.php'], true) ? 'active' : '' ?>"><i class="fas fa-tags sidebar-sub-icon"></i> Sub Categories</a></li>
            </ul>
        </li>

        <li class="menu-label">System &amp; Settings</li>

        <!-- Website Pages & Content -->
        <li class="<?= $isSitePagesActive ? 'mm-active' : '' ?>">
            <a class="has-arrow <?= $isSitePagesActive ? 'active' : '' ?>" href="#" aria-expanded="<?= $isSitePagesActive ? 'true' : 'false' ?>">
                <i class="fas fa-sliders sidebar-icon"></i> 
                <span>Site Content</span>
            </a>
            <ul class="<?= $isSitePagesActive ? 'mm-show' : '' ?>">
                <li><a href="home-items.php" class="<?= $currentPage === 'home-items.php' ? 'active' : '' ?>"><i class="fas fa-image sidebar-sub-icon"></i> Site Logo</a></li>
                <li><a href="add-banner.php" class="<?= in_array($currentPage, ['add-banner.php', 'edit_banner.php'], true) ? 'active' : '' ?>"><i class="fas fa-panorama sidebar-sub-icon"></i> Home Banners</a></li>
                <li><a href="about_us.php" class="<?= $currentPage === 'about_us.php' ? 'active' : '' ?>"><i class="fas fa-user-tie sidebar-sub-icon"></i> About Us Content</a></li>
                <li><a href="add-about-us-section.php" class="<?= $currentPage === 'add-about-us-section.php' ? 'active' : '' ?>"><i class="fas fa-puzzle-piece sidebar-sub-icon"></i> About Sections</a></li>
                <li><a href="add_contact.php" class="<?= $currentPage === 'add_contact.php' ? 'active' : '' ?>"><i class="fas fa-address-book sidebar-sub-icon"></i> Contact Details</a></li>
                <li><a href="add-gallery.php" class="<?= $currentPage === 'add-gallery.php' ? 'active' : '' ?>"><i class="fas fa-images sidebar-sub-icon"></i> Media Gallery</a></li>
            </ul>
        </li>

        <!-- Administrators -->
        <li class="<?= $isAdminActive ? 'mm-active' : '' ?>">
            <a class="has-arrow <?= $isAdminActive ? 'active' : '' ?>" href="#" aria-expanded="<?= $isAdminActive ? 'true' : 'false' ?>">
                <i class="fas fa-user-shield sidebar-icon"></i> 
                <span>Administrators</span>
            </a>
            <ul class="<?= $isAdminActive ? 'mm-show' : '' ?>">
                <li><a href="all-admin.php" class="<?= $currentPage === 'all-admin.php' ? 'active' : '' ?>"><i class="fas fa-users-gear sidebar-sub-icon"></i> All Admins</a></li>
                <li><a href="admin-create.php" class="<?= $currentPage === 'admin-create.php' ? 'active' : '' ?>"><i class="fas fa-user-plus sidebar-sub-icon"></i> Create Admin</a></li>
            </ul>
        </li>

        <!-- Quick Live Site Link -->
        <li class="mt-2">
            <a href="../" target="_blank" class="sidebar-link-external">
                <i class="fas fa-external-link-alt sidebar-icon"></i> 
                <span>Open Live Site</span>
            </a>
        </li>

        <!-- Logout -->
        <li class="mt-2 mb-4 border-top border-white border-opacity-10 pt-2">
            <a href="auth/logout.php" class="sidebar-link-logout">
                <i class="fas fa-power-off sidebar-icon text-danger"></i> 
                <span>Sign Out</span>
            </a>
        </li>
    </ul>
</nav>

<style>
/* ==========================================================================
   NIKHILWORKS UNIFIED EXECUTIVE SIDEBAR DESIGN SYSTEM
   Palette: Rich Midnight Slate (#0B1324) + Emerald Accent (#10B981)
   ========================================================================== */
.sidebar.dark_sidebar {
    background: linear-gradient(180deg, #0b1324 0%, #080d1a 100%) !important;
    border-right: 1px solid rgba(255, 255, 255, 0.07);
    transition: transform 0.28s cubic-bezier(0.16, 1, 0.3, 1), left 0.28s cubic-bezier(0.16, 1, 0.3, 1);
    z-index: 1050;
    width: 260px;
    height: 100vh;
    position: fixed;
    top: 0;
    left: 0;
    overflow-y: auto;
    overflow-x: hidden;
    scrollbar-width: thin;
    scrollbar-color: rgba(255, 255, 255, 0.12) transparent;
}
.sidebar.dark_sidebar::-webkit-scrollbar {
    width: 4px;
}
.sidebar.dark_sidebar::-webkit-scrollbar-thumb {
    background: rgba(255, 255, 255, 0.12);
    border-radius: 4px;
}

/* Brand Identity */
.brand-badge {
    width: 32px;
    height: 32px;
    background: linear-gradient(135deg, #10b981 0%, #059669 100%);
    border-radius: 8px;
    box-shadow: 0 4px 10px rgba(16, 185, 129, 0.25);
}
.brand-title {
    font-size: 15px;
    letter-spacing: -0.3px;
}
.brand-sub {
    font-size: 9.5px;
    letter-spacing: 0.8px;
    text-transform: uppercase;
    color: #64748b;
    font-weight: 600;
}
.text-emerald {
    color: #10b981 !important;
}

/* Profile Card */
.sidebar-profile-card {
    background: rgba(255, 255, 255, 0.03);
}
.status-pulse-dot {
    position: absolute;
    bottom: -1px;
    right: -1px;
    width: 9px;
    height: 9px;
    background: #10b981;
    border: 2px solid #0b1324;
    border-radius: 50%;
}
.user-role-text {
    font-size: 11px;
    color: #10b981;
    font-weight: 500;
    letter-spacing: 0.2px;
}

/* Search Box */
.sidebar-search .input-group {
    background: rgba(255, 255, 255, 0.04);
    border: 1px solid rgba(255, 255, 255, 0.08);
    border-radius: 8px;
    transition: all 0.2s ease;
}
.sidebar-search .input-group:focus-within {
    background: rgba(255, 255, 255, 0.07);
    border-color: rgba(16, 185, 129, 0.4);
    box-shadow: 0 0 0 2px rgba(16, 185, 129, 0.12);
}
.sidebar-search input::placeholder {
    color: #64748b !important;
    font-size: 12px;
}

/* Navigation Lists */
.sidebar-menu {
    padding-left: 0;
    list-style: none;
    margin-bottom: 50px;
}
.menu-label {
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 0.8px;
    text-transform: uppercase;
    color: #475569;
    padding: 14px 14px 6px;
    list-style: none;
}

/* Top-Level Menu Items */
.sidebar-menu li a {
    color: #94a3b8;
    border-radius: 8px;
    margin: 2px 10px;
    padding: 8px 12px;
    transition: all 0.18s ease;
    display: flex;
    align-items: center;
    gap: 10px;
    font-size: 13px;
    font-weight: 500;
    text-decoration: none;
    position: relative;
}
.sidebar-menu li a:hover {
    background: rgba(255, 255, 255, 0.05) !important;
    color: #ffffff !important;
}
.sidebar-menu li a:hover .sidebar-icon {
    color: #10b981;
}

/* Parent Dropdown Open / Expanded (Neutral Subtle - No Clashing Green Block) */
.sidebar-menu > li.mm-active > a.has-arrow {
    background: rgba(255, 255, 255, 0.04) !important;
    color: #ffffff !important;
    font-weight: 600 !important;
}
.sidebar-menu > li.mm-active > a.has-arrow .sidebar-icon {
    color: #10b981 !important;
}

/* Standalone Top-Level Active Item (Dashboard, Inquiries) */
.sidebar-menu > li.mm-active > a:not(.has-arrow),
.sidebar-menu > li > a.active:not(.has-arrow) {
    background: linear-gradient(90deg, rgba(16, 185, 129, 0.16) 0%, rgba(16, 185, 129, 0.04) 100%) !important;
    color: #ffffff !important;
    font-weight: 600 !important;
    border-left: 3px solid #10b981 !important;
    border-radius: 0 8px 8px 0 !important;
}
.sidebar-menu > li.mm-active > a:not(.has-arrow) .sidebar-icon,
.sidebar-menu > li > a.active:not(.has-arrow) .sidebar-icon {
    color: #10b981 !important;
}

/* Unified Monochromatic Icon System */
.sidebar-icon {
    width: 18px;
    text-align: center;
    font-size: 13.5px;
    color: #64748b;
    transition: color 0.18s ease;
    flex-shrink: 0;
}
.sidebar-sub-icon {
    font-size: 11px;
    width: 14px;
    text-align: center;
    color: #64748b;
    opacity: 0.8;
}

/* Submenu Styling */
.sidebar-menu ul {
    list-style: none;
    padding-left: 8px;
    margin: 3px 10px 4px 26px;
    border-left: 1.5px solid rgba(255, 255, 255, 0.08);
}
.sidebar-menu ul li a {
    font-size: 12.5px;
    padding: 6px 10px;
    margin: 2px 0;
    color: #94a3b8;
    border-radius: 6px;
    gap: 8px;
}
.sidebar-menu ul li a:hover {
    color: #ffffff !important;
    background: rgba(255, 255, 255, 0.04) !important;
}
/* Exact Active Submenu Page Link: Crisp Emerald Accent Bar & Pill */
.sidebar-menu ul li a.active {
    color: #34d399 !important;
    background: rgba(16, 185, 129, 0.15) !important;
    font-weight: 600 !important;
    border-left: 3px solid #10b981 !important;
    padding-left: 10px !important;
    border-radius: 0 6px 6px 0 !important;
}
.sidebar-menu ul li a.active .sidebar-sub-icon {
    color: #10b981 !important;
    opacity: 1 !important;
}

/* Unified Badge Design System */
.badge-accent {
    background: rgba(245, 158, 11, 0.15) !important;
    color: #fbbf24 !important;
    border: 1px solid rgba(245, 158, 11, 0.3);
    font-size: 10.5px;
    font-weight: 600;
    padding: 2px 7px;
    border-radius: 12px;
}
.badge-emerald {
    background: rgba(16, 185, 129, 0.15) !important;
    color: #34d399 !important;
    border: 1px solid rgba(16, 185, 129, 0.3);
    font-size: 10.5px;
    font-weight: 600;
    padding: 2px 7px;
    border-radius: 12px;
}

/* External Link & Sign Out */
.sidebar-link-external:hover .sidebar-icon {
    color: #38bdf8 !important;
}
.sidebar-link-logout {
    color: #f87171 !important;
}
.sidebar-link-logout:hover {
    background: rgba(239, 68, 68, 0.1) !important;
    color: #fca5a5 !important;
}

/* Mobile Responsive Sidebar Off-canvas */
.sidebar-overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100vw;
    height: 100vh;
    background: rgba(4, 9, 20, 0.7);
    backdrop-filter: blur(4px);
    -webkit-backdrop-filter: blur(4px);
    z-index: 1040;
    display: none;
    opacity: 0;
    transition: opacity 0.25s ease;
}
.sidebar-overlay.active {
    display: block !important;
    opacity: 1 !important;
}

@media (max-width: 991px) {
    .sidebar.dark_sidebar {
        left: -280px !important;
        width: 280px !important;
        box-shadow: none;
    }
    .sidebar.dark_sidebar.mobile-open {
        left: 0 !important;
        box-shadow: 14px 0 35px rgba(0, 0, 0, 0.5) !important;
    }
    .main_content {
        padding-left: 0 !important;
        margin-left: 0 !important;
        width: 100% !important;
    }
}
</style>

<script>
// Real-time sidebar menu search filter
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
        document.body.style.overflow = 'hidden';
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
