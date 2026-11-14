<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once dirname(__DIR__) . '/admin/db-conn.php';

$admin_id = $_SESSION['admin_id'] ?? 0;
$adminUser = $_SESSION['admin_user'] ?? 'Admin';
$adminEmail = $_SESSION['admin_email'] ?? '';
$adminRole = ucfirst($_SESSION['admin_role'] ?? 'Super Admin');
$currentPage = basename($_SERVER['PHP_SELF'] ?? '');

$pageTitles = [
    'index.php' => 'Dashboard Overview',
    'view-all-blog.php' => 'Manage Blogs',
    'add-blog.php' => 'Add New Blog',
    'edit-blog.php' => 'Edit Blog Post',
    'blog-comments.php' => 'Blog Comments Moderation',
    'social-queue.php' => 'Social Automation Queue',
    'social-oauth.php' => 'Social OAuth & API Tokens',
    'view-testimonials.php' => 'Client Testimonials',
    'add-testimonial.php' => 'Add Testimonial',
    'testimonials-social.php' => 'Testimonial Social Cards',
    'new-leads.php' => 'Client Inquiries & Leads',
    'view_inquiry.php' => 'Inquiry Details',
    'show-products.php' => 'Portfolio Projects',
    'add-products.php' => 'Add New Project',
    'edit_products.php' => 'Edit Project',
    'view-categories.php' => 'Project Categories',
    'add-categories.php' => 'Add Category',
    'edit_category.php' => 'Edit Category',
    'view-sub-categories.php' => 'Sub Categories',
    'add-sub-category.php' => 'Add Sub Category',
    'edit_sub_category.php' => 'Edit Sub Category',
    'home-items.php' => 'Site Logo Settings',
    'add-banner.php' => 'Hero Banners',
    'about_us.php' => 'About Us Content',
    'add-about-us-section.php' => 'About Us Sections',
    'add_contact.php' => 'Contact Details',
    'add-gallery.php' => 'Media Gallery',
    'all-admin.php' => 'Administrator Accounts',
    'admin-create.php' => 'Create Administrator',
];
$currentTitle = $pageTitles[$currentPage] ?? 'Executive Suite';

// Fetch latest notifications
$notifications = [];

if (isset($conn) && $conn instanceof mysqli && !$conn->connect_error) {
    // 1. Pending comments
    $resC = $conn->query("SELECT id, name, blog_slug, created_at FROM `blog_comments` WHERE `status` = 'pending' ORDER BY id DESC LIMIT 3");
    if ($resC) {
        while ($r = $resC->fetch_assoc()) {
            $notifications[] = [
                'type' => 'comment',
                'title' => 'Comment from ' . htmlspecialchars($r['name']),
                'desc' => 'On: ' . htmlspecialchars($r['blog_slug']),
                'time' => date('d M, h:i A', strtotime($r['created_at'])),
                'link' => 'blog-comments.php?status=pending',
                'icon' => 'fa-solid fa-comment-dots text-warning'
            ];
        }
    }

    // 2. Pending social jobs
    $resS = $conn->query("SELECT id, platform, scheduled_at FROM `social_jobs` WHERE `status` = 'draft' ORDER BY id DESC LIMIT 3");
    if ($resS) {
        while ($r = $resS->fetch_assoc()) {
            $notifications[] = [
                'type' => 'social',
                'title' => 'Social Draft: ' . strtoupper($r['platform']),
                'desc' => 'Awaiting approval for cross-posting',
                'time' => date('d M, h:i A', strtotime($r['scheduled_at'])),
                'link' => 'social-queue.php?status=draft',
                'icon' => 'fa-solid fa-share-nodes text-primary'
            ];
        }
    }

    // 3. New inquiries
    $resI = $conn->query("SELECT id, name, subject, created_at FROM `inquiries` WHERE `status` = 'new' ORDER BY id DESC LIMIT 3");
    if ($resI) {
        while ($r = $resI->fetch_assoc()) {
            $notifications[] = [
                'type' => 'lead',
                'title' => 'Lead from ' . htmlspecialchars($r['name']),
                'desc' => htmlspecialchars($r['subject'] ?: 'New project inquiry'),
                'time' => date('d M, h:i A', strtotime($r['created_at'])),
                'link' => 'new-leads.php',
                'icon' => 'fa-solid fa-user-plus text-success'
            ];
        }
    }
}
$notifCount = count($notifications);
?>

<div class="top-navbar-sticky px-3 px-lg-4">
    <div class="d-flex justify-content-between align-items-center h-100">
        
        <!-- Left: Mobile Toggle & Desktop Breadcrumb -->
        <div class="d-flex align-items-center gap-2">
            <!-- Mobile Offcanvas Toggle Button -->
            <button class="btn btn-sm btn-light border d-lg-none d-inline-flex align-items-center justify-content-center rounded-3 p-2" 
                    type="button" 
                    data-bs-toggle="offcanvas" 
                    data-bs-target="#adminSidebar" 
                    aria-controls="adminSidebar"
                    aria-label="Toggle Navigation"
                    style="width: 38px; height: 38px;">
                <i class="fa-solid fa-bars text-secondary" style="font-size: 16px;"></i>
            </button>

            <!-- Mobile Brand Mark -->
            <a href="index.php" class="d-inline-flex d-lg-none align-items-center gap-2 text-decoration-none ms-1">
                <div class="rounded-2 d-flex align-items-center justify-content-center p-1 bg-dark" style="width: 30px; height: 30px;">
                    <img src="../assets/img/logo/fav-logo5.png" alt="NikhilWorks Favicon" width="22" height="22" style="object-fit: contain;">
                </div>
                <span class="fw-bold text-dark mb-0" style="font-size: 15px; letter-spacing: -0.3px;">
                    Nikhil<span class="text-emerald" style="color: #10b981;">Works</span>
                </span>
            </a>

            <!-- Desktop Breadcrumb & Current Context -->
            <div class="d-none d-lg-flex align-items-center gap-2 text-muted small ms-1">
                <span class="badge bg-light text-secondary border px-2 py-1 fw-normal" style="font-size: 11.5px;">
                    <i class="fa-solid fa-cube text-emerald me-1" style="color:#10b981;"></i>Workspace
                </span>
                <i class="fa-solid fa-chevron-right fa-xs text-muted opacity-50"></i>
                <span class="fw-semibold text-dark" style="font-size: 13.5px;"><?= htmlspecialchars($currentTitle) ?></span>
                
                <span class="badge bg-light text-secondary border ms-3 px-2 py-1 fw-normal" style="font-size: 11.5px;">
                    <i class="fa-regular fa-calendar-alt text-muted me-1"></i><?= date('D, d M Y') ?>
                </span>
            </div>
        </div>

        <!-- Right: Actions, Notifications & Profile -->
        <div class="d-flex align-items-center gap-2">
            
            <!-- Quick Sitemap Sync -->
            <button type="button" 
                    class="btn btn-sm btn-light border text-secondary d-none d-md-inline-flex align-items-center gap-1 rounded-pill px-3 py-1 fw-medium" 
                    onclick="syncSitemapNow(this)" 
                    title="Regenerate all XML Sitemaps"
                    style="font-size: 12px;">
                <i class="fa-solid fa-sitemap fa-xs text-muted"></i> Sync Sitemap
            </button>
            <button type="button" 
                    class="btn btn-sm btn-light border text-secondary d-inline-flex d-md-none align-items-center justify-content-center rounded-circle" 
                    style="width: 36px; height: 36px;" 
                    onclick="syncSitemapNow(this)" 
                    title="Sync Sitemaps">
                <i class="fa-solid fa-sitemap fa-xs text-muted"></i>
            </button>

            <!-- View Live Website Link -->
            <a href="../" target="_blank" 
               class="btn btn-sm btn-light border text-secondary d-none d-sm-inline-flex align-items-center gap-1 rounded-pill px-3 py-1 fw-medium"
               style="font-size: 12px;">
                <i class="fa-solid fa-arrow-up-right-from-square fa-xs text-muted"></i> Live Site
            </a>
            <a href="../" target="_blank" 
               class="btn btn-sm btn-light border text-secondary d-inline-flex d-sm-none align-items-center justify-content-center rounded-circle" 
               style="width: 36px; height: 36px;" 
               title="View Live Website">
                <i class="fa-solid fa-arrow-up-right-from-square fa-xs text-muted"></i>
            </a>

            <!-- Notifications Dropdown -->
            <div class="dropdown">
                <button class="btn btn-light btn-sm position-relative rounded-circle p-0 border d-flex align-items-center justify-content-center" 
                        type="button" 
                        id="notifDropdown" 
                        data-bs-toggle="dropdown" 
                        aria-expanded="false" 
                        style="width: 36px; height: 36px;">
                    <i class="fa-regular fa-bell text-secondary" style="font-size: 14px;"></i>
                    <?php if ($notifCount > 0): ?>
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger border border-white" style="font-size: 9px; padding: 2.5px 5px;">
                            <?= $notifCount ?>
                        </span>
                    <?php endif; ?>
                </button>
                <ul class="dropdown-menu dropdown-menu-end shadow border-0 py-0 mt-2" aria-labelledby="notifDropdown" style="width: 330px; max-width: calc(100vw - 24px); border-radius: 12px; overflow: hidden;">
                    <li class="p-3 bg-light border-bottom d-flex justify-content-between align-items-center">
                        <div class="fw-bold text-dark small"><i class="fa-solid fa-bell me-1 text-primary"></i> Action Center</div>
                        <span class="badge bg-primary rounded-pill" style="font-size: 10px;"><?= $notifCount ?> pending</span>
                    </li>
                    <div style="max-height: 280px; overflow-y: auto;">
                        <?php if (empty($notifications)): ?>
                            <li class="p-4 text-center text-muted small">
                                <i class="fa-solid fa-circle-check text-success fa-2x mb-2 d-block opacity-75"></i>
                                All caught up! No pending actions.
                            </li>
                        <?php else: ?>
                            <?php foreach ($notifications as $n): ?>
                                <li>
                                    <a class="dropdown-item p-3 border-bottom d-flex align-items-start gap-2 text-wrap" href="<?= htmlspecialchars($n['link']) ?>">
                                        <div class="rounded-circle bg-light p-2 text-center flex-shrink-0" style="width: 32px; height: 32px; line-height: 16px;">
                                            <i class="<?= $n['icon'] ?>"></i>
                                        </div>
                                        <div class="flex-grow-1 overflow-hidden">
                                            <div class="fw-semibold small text-dark text-truncate"><?= $n['title'] ?></div>
                                            <div class="text-muted text-truncate" style="font-size: 11.5px;"><?= $n['desc'] ?></div>
                                            <small class="text-muted opacity-75" style="font-size: 10px;"><?= $n['time'] ?></small>
                                        </div>
                                    </a>
                                </li>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                    <li class="p-2 text-center bg-light border-top">
                        <a href="social-queue.php" class="text-primary small text-decoration-none fw-semibold">View Social Queue &rarr;</a>
                    </li>
                </ul>
            </div>

            <!-- Admin Profile Dropdown -->
            <div class="dropdown">
                <button class="btn btn-light btn-sm d-flex align-items-center gap-2 rounded-pill px-2 py-1 border" 
                        type="button" 
                        id="adminUserDropdown" 
                        data-bs-toggle="dropdown" 
                        aria-expanded="false">
                    <img src="../assets/img/logo/fav-logo5.png" alt="Avatar" class="rounded-circle border p-1 bg-white" width="28" height="28" style="object-fit:contain;">
                    <span class="fw-semibold text-dark d-none d-md-inline" style="font-size: 13px;"><?= htmlspecialchars($adminUser) ?></span>
                    <i class="fa-solid fa-chevron-down fa-xs text-muted"></i>
                </button>
                <ul class="dropdown-menu dropdown-menu-end shadow border-0 mt-2 py-2" aria-labelledby="adminUserDropdown" style="min-width: 210px; border-radius: 12px;">
                    <li class="px-3 py-2 border-bottom">
                        <div class="fw-bold text-dark small"><?= htmlspecialchars($adminUser) ?></div>
                        <small class="text-muted d-block text-truncate" style="font-size: 11.5px;"><?= htmlspecialchars($adminEmail ?: 'admin@nikhilworks.com') ?></small>
                        <span class="badge bg-emerald-subtle text-emerald mt-1" style="font-size: 10px; background: rgba(16, 185, 129, 0.1); color: #10b981;"><?= htmlspecialchars($adminRole) ?></span>
                    </li>
                    <li><a class="dropdown-item py-2 small" href="all-admin.php"><i class="fa-solid fa-users-gear me-2 text-muted"></i> Manage Admins</a></li>
                    <li><a class="dropdown-item py-2 small" href="social-oauth.php"><i class="fa-solid fa-key me-2 text-muted"></i> API Keys &amp; OAuth</a></li>
                    <li><hr class="dropdown-divider my-1"></li>
                    <li><a class="dropdown-item py-2 text-danger fw-semibold small" href="auth/logout.php"><i class="fa-solid fa-power-off me-2"></i> Sign Out</a></li>
                </ul>
            </div>

        </div>
    </div>
</div>

<style>
/* Modern Sticky Topbar Styling */
.top-navbar-sticky {
    position: sticky;
    top: 0;
    z-index: 1020;
    background: #ffffff;
    border-bottom: 1px solid #e2e8f0;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.03);
    height: 64px;
    width: 100%;
    max-width: 100%;
}
</style>

<script>
// Pure Vanilla JS Sitemap Sync
function syncSitemapNow(btn) {
    const orig = btn.innerHTML;
    btn.disabled = true;
    btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin fa-xs"></i> Syncing...';
    fetch('../util/sitemap_generator.php?run=1')
        .then(response => response.json())
        .then(res => {
            btn.disabled = false;
            btn.innerHTML = '<i class="fa-solid fa-check text-success fa-xs"></i> Synced!';
            alert('✅ Sitemaps Synchronized Successfully!\n\nTotal Indexed URLs: ' + (res.counts ? res.counts.total : '668') + '\n- Main & Tools: ' + (res.counts ? res.counts.main : '') + '\n- Published Blogs: ' + (res.counts ? res.counts.blogs : '') + '\n- Cities & Hubs: ' + (res.counts ? res.counts.locations : ''));
            setTimeout(() => { btn.innerHTML = orig; }, 2500);
        })
        .catch(err => {
            btn.disabled = false;
            btn.innerHTML = orig;
            alert('Error updating sitemap. Please check server logs.');
        });
}
</script>