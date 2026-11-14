<?php
declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: auth/login.php");
    exit();
}

require_once dirname(__DIR__) . '/config/connect.php';

// Generate CSRF token
if (empty($_SESSION['comment_admin_csrf'])) {
    $_SESSION['comment_admin_csrf'] = bin2hex(random_bytes(32));
}
$csrfToken = $_SESSION['comment_admin_csrf'];

$alertMessage = '';
$alertType = 'info';

// Handle Single / Bulk Actions
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST' && isset($_POST['action'])) {
    $submittedCsrf = $_POST['csrf_token'] ?? '';
    if (!hash_equals($csrfToken, $submittedCsrf)) {
        $alertMessage = 'Invalid security token. Please refresh.';
        $alertType = 'danger';
    } else {
        $action = $_POST['action'];
        $commentId = (int)($_POST['comment_id'] ?? 0);
        $selectedIds = $_POST['selected_ids'] ?? [];

        if (!empty($selectedIds) && is_array($selectedIds)) {
            // Bulk Actions
            $sanitizedIds = array_map('intval', $selectedIds);
            $idList = implode(',', $sanitizedIds);

            if ($action === 'bulk_approve') {
                $conn->query("UPDATE `blog_comments` SET `status` = 'approved' WHERE `id` IN ($idList)");
                $alertMessage = count($sanitizedIds) . ' comments approved successfully!';
                $alertType = 'success';
            } elseif ($action === 'bulk_spam') {
                $conn->query("UPDATE `blog_comments` SET `status` = 'spam' WHERE `id` IN ($idList)");
                $alertMessage = count($sanitizedIds) . ' comments marked as spam!';
                $alertType = 'warning';
            } elseif ($action === 'bulk_delete') {
                $conn->query("DELETE FROM `blog_comments` WHERE `id` IN ($idList)");
                $alertMessage = count($sanitizedIds) . ' comments permanently deleted!';
                $alertType = 'danger';
            }
        } elseif ($commentId > 0) {
            // Single Action
            if ($action === 'approve') {
                $stmt = $conn->prepare("UPDATE `blog_comments` SET `status` = 'approved' WHERE `id` = ?");
                $stmt->bind_param('i', $commentId);
                $stmt->execute();
                $stmt->close();
                $alertMessage = 'Comment approved and published!';
                $alertType = 'success';
            } elseif ($action === 'reject') {
                $stmt = $conn->prepare("UPDATE `blog_comments` SET `status` = 'rejected' WHERE `id` = ?");
                $stmt->bind_param('i', $commentId);
                $stmt->execute();
                $stmt->close();
                $alertMessage = 'Comment rejected.';
                $alertType = 'secondary';
            } elseif ($action === 'spam') {
                $stmt = $conn->prepare("UPDATE `blog_comments` SET `status` = 'spam' WHERE `id` = ?");
                $stmt->bind_param('i', $commentId);
                $stmt->execute();
                $stmt->close();
                $alertMessage = 'Comment marked as spam.';
                $alertType = 'warning';
            } elseif ($action === 'delete') {
                $stmt = $conn->prepare("DELETE FROM `blog_comments` WHERE `id` = ?");
                $stmt->bind_param('i', $commentId);
                $stmt->execute();
                $stmt->close();
                $alertMessage = 'Comment deleted permanently.';
                $alertType = 'danger';
            }
        }
    }
}

// Filter Status
$filterStatus = $_GET['status'] ?? 'all';

$sql = "SELECT c.*, b.title AS blog_title 
        FROM `blog_comments` c 
        LEFT JOIN `blogs` b ON c.blog_slug = b.slug_url 
        WHERE 1=1 ";

if (in_array($filterStatus, ['pending', 'approved', 'spam', 'rejected'], true)) {
    $escapedStatus = mysqli_real_escape_string($conn, $filterStatus);
    $sql .= "AND c.status = '$escapedStatus' ";
}

$sql .= "ORDER BY c.created_at DESC";
$result = $conn->query($sql);
$comments = [];
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $comments[] = $row;
    }
}

// Counts
$counts = ['all' => 0, 'pending' => 0, 'approved' => 0, 'spam' => 0, 'rejected' => 0];
$countRes = $conn->query("SELECT `status`, COUNT(*) as cnt FROM `blog_comments` GROUP BY `status`");
if ($countRes) {
    while ($r = $countRes->fetch_assoc()) {
        $st = $r['status'];
        if (isset($counts[$st])) {
            $counts[$st] = (int)$r['cnt'];
        }
        $counts['all'] += (int)$r['cnt'];
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <title>Blog Comments Moderation - NikhilWorks Admin</title>
    <link rel="icon" type="image/png" sizes="32x32" href="../assets/img/logo/fav-logo5.png">
    <link rel="shortcut icon" href="../assets/img/logo/fav-logo5.png" type="image/png">
<?php include "links.php"; ?>
    <style>
        .comment-text-box {
            max-width: 480px;
            font-size: 13px;
            line-height: 1.55;
            color: #334155;
            word-break: break-word;
        }
        /* Unified Modern Badge System */
        .badge-status {
            font-size: 11px;
            font-weight: 600;
            padding: 3px 8px;
            border-radius: 6px;
            letter-spacing: 0.3px;
            text-transform: uppercase;
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }
        .badge-pending { background-color: #fef3c7; color: #92400e; border: 1px solid #fde68a; }
        .badge-approved { background-color: #d1fae5; color: #065f46; border: 1px solid #a7f3d0; }
        .badge-spam { background-color: #fee2e2; color: #991b1b; border: 1px solid #fecaca; }
        .badge-rejected { background-color: #f1f5f9; color: #475569; border: 1px solid #e2e8f0; }

        .commenter-avatar-sm {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: #e2e8f0;
            color: #0f172a;
            border: 1px solid #cbd5e1;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 12px;
            flex-shrink: 0;
        }

        /* Filter Tab Pills */
        .filter-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 12px;
            border-radius: 8px;
            font-size: 12.5px;
            font-weight: 500;
            text-decoration: none;
            transition: all 0.15s ease;
            border: 1px solid #e2e8f0;
            background: #ffffff;
            color: #475569;
        }
        .filter-pill:hover {
            background: #f8fafc;
            color: #0f172a;
            border-color: #cbd5e1;
        }
        .filter-pill.active {
            background: #0f172a;
            color: #ffffff;
            border-color: #0f172a;
            font-weight: 600;
        }
        .filter-pill .pill-badge {
            font-size: 11px;
            padding: 1px 6px;
            border-radius: 10px;
            background: #f1f5f9;
            color: #475569;
            font-weight: 600;
        }
        .filter-pill.active .pill-badge {
            background: rgba(255, 255, 255, 0.2);
            color: #ffffff;
        }

        /* Action Buttons */
        .btn-action-icon {
            width: 30px;
            height: 30px;
            border-radius: 6px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            border: 1px solid #e2e8f0;
            background: #ffffff;
            color: #64748b;
            transition: all 0.15s ease;
            cursor: pointer;
            padding: 0;
        }
        .btn-action-icon:hover {
            transform: translateY(-1px);
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
        }
        .btn-action-approve:hover {
            background: #10b981;
            border-color: #10b981;
            color: #ffffff;
        }
        .btn-action-spam:hover {
            background: #f59e0b;
            border-color: #f59e0b;
            color: #ffffff;
        }
        .btn-action-reject:hover {
            background: #64748b;
            border-color: #64748b;
            color: #ffffff;
        }
        .btn-action-delete:hover {
            background: #ef4444;
            border-color: #ef4444;
            color: #ffffff;
        }
    </style>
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
            <div class="container-fluid p-0 sm_padding_15px">

                <?php if (!empty($alertMessage)): ?>
                    <div class="alert alert-<?= $alertType ?> alert-dismissible fade show mb-4" role="alert">
                        <i class="fas fa-info-circle me-2"></i> <?= htmlspecialchars($alertMessage) ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>

                <!-- Page Header -->
                <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
                    <div>
                        <h2 class="mb-1 fw-bold text-dark"><i class="fas fa-comments text-emerald me-2" style="color: #10b981;"></i>Blog Comments Moderation</h2>
                        <p class="text-muted mb-0" style="font-size: 13px;">Review, verify, approve, and protect your blog against spam bots and malicious attacks.</p>
                    </div>
                    <div>
                        <a href="view-all-blog.php" class="btn btn-sm btn-light border text-secondary">
                            <i class="fas fa-newspaper me-1 text-muted"></i> View Blogs
                        </a>
                    </div>
                </div>

                <!-- Status Filter Pills -->
                <div class="white_card p-3 mb-4">
                    <div class="d-flex flex-wrap gap-2 align-items-center">
                        <span class="fw-semibold text-muted me-2" style="font-size: 12.5px;"><i class="fas fa-filter me-1 text-muted"></i>Filter:</span>
                        <a href="blog-comments.php?status=all" class="filter-pill <?= $filterStatus === 'all' ? 'active' : '' ?>">
                            All Comments <span class="pill-badge"><?= $counts['all'] ?></span>
                        </a>
                        <a href="blog-comments.php?status=pending" class="filter-pill <?= $filterStatus === 'pending' ? 'active' : '' ?>">
                            Pending <span class="pill-badge"><?= $counts['pending'] ?></span>
                        </a>
                        <a href="blog-comments.php?status=approved" class="filter-pill <?= $filterStatus === 'approved' ? 'active' : '' ?>">
                            Approved <span class="pill-badge"><?= $counts['approved'] ?></span>
                        </a>
                        <a href="blog-comments.php?status=spam" class="filter-pill <?= $filterStatus === 'spam' ? 'active' : '' ?>">
                            Spam <span class="pill-badge"><?= $counts['spam'] ?></span>
                        </a>
                        <a href="blog-comments.php?status=rejected" class="filter-pill <?= $filterStatus === 'rejected' ? 'active' : '' ?>">
                            Rejected <span class="pill-badge"><?= $counts['rejected'] ?></span>
                        </a>
                    </div>
                </div>

                <!-- Comments Table with Bulk Form -->
                <div class="white_card mb_30">
                    <div class="white_card_header py-3 border-bottom">
                        <form method="POST" id="bulkActionForm" onsubmit="return confirmBulkAction();">
                            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">
                            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                                <div class="d-flex align-items-center gap-2">
                                    <select name="action" class="form-select form-select-sm w-auto" required>
                                        <option value="">Bulk Actions</option>
                                        <option value="bulk_approve">Approve Selected</option>
                                        <option value="bulk_spam">Mark Selected as Spam</option>
                                        <option value="bulk_delete">Delete Selected</option>
                                    </select>
                                    <button type="submit" class="btn btn-sm btn-primary">Apply</button>
                                </div>
                                <span class="text-muted small">Showing <?= count($comments) ?> comments</span>
                            </div>
                    </div>

                    <div class="white_card_body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th style="width: 40px;" class="text-center">
                                            <input type="checkbox" id="selectAllCheckbox" onclick="toggleAllCheckboxes(this)">
                                        </th>
                                        <th>Author &amp; IP</th>
                                        <th>Comment &amp; Article</th>
                                        <th>Status</th>
                                        <th>Submitted Date</th>
                                        <th class="text-end">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (empty($comments)): ?>
                                        <tr>
                                            <td colspan="6" class="text-center py-5 text-muted">
                                                <i class="fas fa-inbox fa-3x mb-2 d-block opacity-50"></i>
                                                No comments found under this filter.
                                            </td>
                                        </tr>
                                    <?php else: ?>
                                        <?php foreach ($comments as $c): 
                                            $st = (string)$c['status'];
                                        ?>
                                            <tr>
                                                <td class="text-center">
                                                    <input type="checkbox" name="selected_ids[]" value="<?= $c['id'] ?>" class="comment-checkbox">
                                                </td>
                                                <td>
                                                    <div class="d-flex align-items-center gap-2">
                                                        <div class="commenter-avatar-sm">
                                                            <?= strtoupper(mb_substr($c['name'], 0, 1)) ?>
                                                        </div>
                                                        <div>
                                                            <div class="fw-bold text-dark"><?= htmlspecialchars($c['name']) ?></div>
                                                            <small class="text-muted d-block">
                                                                <a href="mailto:<?= htmlspecialchars($c['email']) ?>" class="text-decoration-none text-muted">
                                                                    <i class="fas fa-envelope fa-xs"></i> <?= htmlspecialchars($c['email']) ?>
                                                                </a>
                                                            </small>
                                                            <?php if (!empty($c['website'])): ?>
                                                                <small class="text-muted d-block">
                                                                    <a href="<?= htmlspecialchars($c['website']) ?>" target="_blank" rel="nofollow noopener" class="text-primary text-decoration-none">
                                                                        <i class="fas fa-link fa-xs"></i> <?= htmlspecialchars(substr($c['website'], 0, 30)) ?>
                                                                    </a>
                                                                </small>
                                                            <?php endif; ?>
                                                            <?php if (!empty($c['ip_address'])): ?>
                                                                <small class="text-muted font-monospace" style="font-size:11px;">
                                                                    <i class="fas fa-network-wired fa-xs"></i> <?= htmlspecialchars($c['ip_address']) ?>
                                                                </small>
                                                            <?php endif; ?>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="comment-text-box mb-1">
                                                        <?= nl2br(htmlspecialchars($c['comment'])) ?>
                                                    </div>
                                                    <small class="text-muted">
                                                        <i class="fas fa-file-alt me-1"></i> In: 
                                                        <a href="../blog-detail.php?alias=<?= urlencode($c['blog_slug']) ?>" target="_blank" class="fw-semibold text-primary text-decoration-none">
                                                            <?= htmlspecialchars($c['blog_title'] ?: $c['blog_slug']) ?>
                                                        </a>
                                                    </small>
                                                </td>
                                                <td>
                                                    <span class="badge-status badge-<?= $st ?>">
                                                        <?= $st ?>
                                                    </span>
                                                </td>
                                                <td class="text-muted small">
                                                    <?= date('d M Y, h:i A', strtotime($c['created_at'])) ?>
                                                </td>
                                                <td class="text-end">
                                                    <div class="d-inline-flex gap-1 justify-content-end">
                                                        <?php if ($st !== 'approved'): ?>
                                                            <button type="button" class="btn-action-icon btn-action-approve" title="Approve & Publish" onclick="submitSingleAction('approve', <?= $c['id'] ?>)">
                                                                <i class="fas fa-check"></i>
                                                            </button>
                                                        <?php endif; ?>

                                                        <?php if ($st !== 'spam'): ?>
                                                            <button type="button" class="btn-action-icon btn-action-spam" title="Mark as Spam" onclick="submitSingleAction('spam', <?= $c['id'] ?>)">
                                                                <i class="fas fa-shield-alt"></i>
                                                            </button>
                                                        <?php endif; ?>

                                                        <?php if ($st !== 'rejected'): ?>
                                                            <button type="button" class="btn-action-icon btn-action-reject" title="Reject" onclick="submitSingleAction('reject', <?= $c['id'] ?>)">
                                                                <i class="fas fa-ban"></i>
                                                            </button>
                                                        <?php endif; ?>

                                                        <button type="button" class="btn-action-icon btn-action-delete" title="Delete Permanently" onclick="submitSingleAction('delete', <?= $c['id'] ?>)">
                                                            <i class="fas fa-trash-alt"></i>
                                                        </button>
                                                    </div>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    </form>
                </div>

            </div>
        </div>

        <!-- Hidden form for single actions -->
        <form id="singleActionForm" method="POST" style="display: none;">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">
            <input type="hidden" name="action" id="singleActionInput" value="">
            <input type="hidden" name="comment_id" id="singleCommentIdInput" value="">
        </form>

        <script>
        function toggleAllCheckboxes(master) {
            const checkboxes = document.querySelectorAll('.comment-checkbox');
            checkboxes.forEach(cb => cb.checked = master.checked);
        }

        function confirmBulkAction() {
            const checked = document.querySelectorAll('.comment-checkbox:checked');
            if (checked.length === 0) {
                alert('Please select at least one comment to perform bulk action.');
                return false;
            }
            return confirm('Are you sure you want to perform this action on ' + checked.length + ' comment(s)?');
        }

        function submitSingleAction(action, commentId) {
            const confirmMsg = action === 'delete' ? 'Are you sure you want to delete this comment permanently?' :
                               action === 'spam' ? 'Mark this comment as spam?' :
                               action === 'approve' ? 'Approve and publish this comment?' : 'Reject this comment?';
            if (!confirm(confirmMsg)) return;

            document.getElementById('singleActionInput').value = action;
            document.getElementById('singleCommentIdInput').value = commentId;
            document.getElementById('singleActionForm').submit();
        }
        </script>

        <?php include "footer.php"; ?>
