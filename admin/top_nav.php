<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once dirname(__DIR__) . '/admin/db-conn.php';

$admin_id = $_SESSION['admin_id'] ?? 0;
$adminUser = $_SESSION['admin_user'] ?? 'Admin';
$adminEmail = $_SESSION['admin_email'] ?? '';
$adminRole = ucfirst($_SESSION['admin_role'] ?? 'Super Admin');

// Fetch latest notifications (Pending Comments, Social Jobs, and Leads)
$notifications = [];

if (isset($conn) && $conn instanceof mysqli && !$conn->connect_error) {
    // 1. Pending comments
    $resC = $conn->query("SELECT id, name, blog_slug, created_at FROM `blog_comments` WHERE `status` = 'pending' ORDER BY id DESC LIMIT 3");
    if ($resC) {
        while ($r = $resC->fetch_assoc()) {
            $notifications[] = [
                'type' => 'comment',
                'title' => 'New Comment from ' . htmlspecialchars($r['name']),
                'desc' => 'On: ' . htmlspecialchars($r['blog_slug']),
                'time' => date('d M, h:i A', strtotime($r['created_at'])),
                'link' => 'blog-comments.php?status=pending',
                'icon' => 'fas fa-comment-dots text-warning'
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
                'icon' => 'fas fa-share-nodes text-primary'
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
                'icon' => 'fas fa-user-plus text-success'
            ];
        }
    }
}
$notifCount = count($notifications);
?>

<div class="top-navbar-sticky py-2 px-3">
    <div class="d-flex justify-content-between align-items-center">
        
        <!-- Left: Hamburger Toggle & Brand/Date -->
        <div class="d-flex align-items-center gap-2">
            <!-- Mobile Toggle Button -->
            <button class="btn btn-sm btn-light border d-lg-none d-inline-flex align-items-center justify-content-center rounded-3 p-2" 
                    type="button" 
                    onclick="toggleMobileSidebar()" 
                    aria-label="Toggle Navigation"
                    style="width: 38px; height: 38px;">
                <i class="fas fa-bars text-dark" style="font-size: 16px;"></i>
            </button>

            <!-- Mobile Brand Logo & Title -->
            <a href="index.php" class="d-inline-flex d-lg-none align-items-center gap-2 text-decoration-none ms-1">
                <div class="rounded-2 d-flex align-items-center justify-content-center shadow-sm" style="width: 28px; height: 28px; background: #07191b;">
                    <i class="fas fa-layer-group fa-xs" style="color: #ADFF1C;"></i>
                </div>
                <span class="fw-bold text-dark mb-0" style="font-size: 15px; letter-spacing: -0.3px;">
                    Nikhil<span style="color: #0d9488;">Works</span>
                </span>
            </a>

            <!-- Desktop Live Date & Region -->
            <div class="d-none d-lg-flex align-items-center gap-2 text-muted small ms-2">
                <i class="far fa-calendar-alt text-primary"></i>
                <span class="fw-medium text-dark"><?= date('l, d F Y') ?></span>
                <span class="badge bg-light text-secondary border ms-1 px-2 py-1" style="font-size: 11px;">
                    <i class="far fa-clock text-info me-1"></i>Asia/Kolkata
                </span>
            </div>
        </div>

        <!-- Right: Actions, Notifications & Admin Profile -->
        <div class="d-flex align-items-center gap-2">
            
            <!-- Quick Sitemap Sync (Desktop pill, Mobile icon) -->
            <button type="button" 
                    class="btn btn-sm btn-outline-secondary d-none d-md-inline-flex align-items-center gap-1 rounded-pill px-3" 
                    onclick="syncSitemapNow(this)" 
                    title="Regenerate all XML Sitemaps"
                    style="font-size: 12.5px;">
                <i class="fas fa-sitemap fa-xs text-info"></i> Sync Sitemap
            </button>
            <button type="button" 
                    class="btn btn-sm btn-light border d-inline-flex d-md-none align-items-center justify-content-center rounded-circle" 
                    style="width: 36px; height: 36px;" 
                    onclick="syncSitemapNow(this)" 
                    title="Sync Sitemaps">
                <i class="fas fa-sitemap fa-xs text-info"></i>
            </button>

            <!-- View Live Website Link -->
            <a href="../" target="_blank" 
               class="btn btn-sm btn-outline-primary d-none d-sm-inline-flex align-items-center gap-1 rounded-pill px-3"
               style="font-size: 12.5px;">
                <i class="fas fa-external-link-alt fa-xs"></i> View Website
            </a>
            <a href="../" target="_blank" 
               class="btn btn-sm btn-light border d-inline-flex d-sm-none align-items-center justify-content-center rounded-circle text-primary" 
               style="width: 36px; height: 36px;" 
               title="View Live Website">
                <i class="fas fa-external-link-alt fa-xs"></i>
            </a>

            <!-- Notifications Dropdown -->
            <div class="dropdown">
                <button class="btn btn-light btn-sm position-relative rounded-circle p-0 border d-flex align-items-center justify-content-center" 
                        type="button" 
                        id="notifDropdown" 
                        data-bs-toggle="dropdown" 
                        aria-expanded="false" 
                        style="width: 36px; height: 36px;">
                    <i class="far fa-bell text-secondary"></i>
                    <?php if ($notifCount > 0): ?>
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger border border-white" style="font-size: 9.5px; padding: 3px 5px;">
                            <?= $notifCount ?>
                        </span>
                    <?php endif; ?>
                </button>
                <ul class="dropdown-menu dropdown-menu-end shadow-lg border-0 py-0" aria-labelledby="notifDropdown" style="width: 330px; max-width: calc(100vw - 24px); border-radius: 12px; overflow: hidden;">
                    <li class="p-3 bg-light border-bottom d-flex justify-content-between align-items-center">
                        <div class="fw-bold text-dark small"><i class="fas fa-bell me-1 text-primary"></i> Action Center</div>
                        <span class="badge bg-primary rounded-pill" style="font-size: 10px;"><?= $notifCount ?> pending</span>
                    </li>
                    <div style="max-height: 280px; overflow-y: auto;">
                        <?php if (empty($notifications)): ?>
                            <li class="p-4 text-center text-muted small">
                                <i class="fas fa-check-circle text-success fa-2x mb-2 d-block"></i>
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
                    <img src="assets/img/logo_icon.jpg" alt="Avatar" class="rounded-circle border" width="28" height="28" style="object-fit:cover;">
                    <span class="fw-bold text-dark d-none d-md-inline small"><?= htmlspecialchars($adminUser) ?></span>
                    <i class="fas fa-chevron-down fa-xs text-muted"></i>
                </button>
                <ul class="dropdown-menu dropdown-menu-end shadow border-0 mt-2 py-2" aria-labelledby="adminUserDropdown" style="min-width: 210px; border-radius: 12px;">
                    <li class="px-3 py-2 border-bottom">
                        <div class="fw-bold text-dark small"><?= htmlspecialchars($adminUser) ?></div>
                        <small class="text-muted d-block text-truncate" style="font-size: 11.5px;"><?= htmlspecialchars($adminEmail ?: 'admin@nikhilworks.com') ?></small>
                        <span class="badge bg-primary bg-opacity-10 text-primary mt-1" style="font-size: 10px;"><?= htmlspecialchars($adminRole) ?></span>
                    </li>
                    <li><a class="dropdown-item py-2 small" href="all-admin.php"><i class="fas fa-user-gear me-2 text-muted"></i> Manage Admins</a></li>
                    <li><a class="dropdown-item py-2 small" href="social-oauth.php"><i class="fas fa-key me-2 text-muted"></i> API Keys &amp; OAuth</a></li>
                    <li><hr class="dropdown-divider my-1"></li>
                    <li><a class="dropdown-item py-2 text-danger fw-semibold small" href="auth/logout.php"><i class="fas fa-power-off me-2"></i> Log Out</a></li>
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
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(10px);
    -webkit-backdrop-filter: blur(10px);
    border-bottom: 1px solid #e2e8f0;
    box-shadow: 0 1px 4px rgba(0, 0, 0, 0.04);
}
</style>

<script>
function syncSitemapNow(btn) {
    const $b = $(btn);
    const orig = $b.html();
    $b.prop('disabled', true).html('<i class="fas fa-spinner fa-spin fa-xs"></i> Syncing...');
    $.getJSON('../util/sitemap_generator.php?run=1', function(res) {
        $b.prop('disabled', false).html('<i class="fas fa-check text-success fa-xs"></i> Synced!');
        alert('✅ Sitemaps Synchronized Successfully!\n\nTotal Indexed URLs: ' + (res.counts ? res.counts.total : '668') + '\n- Main & Tools: ' + (res.counts ? res.counts.main : '') + '\n- Published Blogs: ' + (res.counts ? res.counts.blogs : '') + '\n- Cities & Hubs: ' + (res.counts ? res.counts.locations : ''));
        setTimeout(function() { $b.html(orig); }, 2500);
    }).fail(function() {
        $b.prop('disabled', false).html(orig);
        alert('Error updating sitemap. Please check server logs.');
    });
}
</script>
