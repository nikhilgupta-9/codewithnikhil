<!-- Authoritative NikhilWorks Brand Favicon (Multiple Sizes & Apple Touch) -->
<link rel="icon" type="image/png" sizes="32x32" href="../assets/img/logo/fav-logo5.png">
<link rel="icon" type="image/png" sizes="16x16" href="../assets/img/logo/fav-logo5.png">
<link rel="shortcut icon" href="../assets/img/logo/fav-logo5.png" type="image/png">
<link rel="apple-touch-icon" href="../assets/img/logo/fav-logo5.png">

<!-- Google Web Fonts: Plus Jakarta Sans -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<!-- Pure Latest Bootstrap 5.3.3 & Icon Libraries (Font Awesome 6 & Bootstrap Icons) -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@6.5.2/css/all.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<style>
/* ==========================================================================
   NIKHILWORKS PURE BOOTSTRAP 5 ADMIN SUITE
   Standardized Tokens • Mobile Responsive Grid • Clean Typography • Zero Bloat
   ========================================================================== */

:root {
    --bs-primary: #10b981;
    --bs-primary-rgb: 16, 185, 129;
    --brand-primary: #0b1324;
    --brand-accent: #10b981;
    --brand-emerald: #10b981;
    --sidebar-width: 260px;
    --sidebar-bg: #0b1324;
    --bs-body-font-family: 'Plus Jakarta Sans', system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
    --bs-body-bg: #f8fafc;
    --bs-body-color: #1e293b;
    --bs-border-color: #e2e8f0;
}

/* 1. Base Typography & Resets (DO NOT override ::before / ::after icon fonts) */
html, body, input, button, select, textarea,
.form-control, .form-select, .btn, .table, .card, .dropdown-menu {
    font-family: var(--bs-body-font-family);
}

/* Explicitly preserve Font Awesome 6 icon fonts */
.fa, .fas, .far, .fab, .fa-solid, .fa-regular, .fa-brands,
[class^="fa-"], [class*=" fa-"] {
    font-family: "Font Awesome 6 Free", "Font Awesome 6 Pro", "FontAwesome" !important;
}
.fa-brands, [class*=" fa-brands"] {
    font-family: "Font Awesome 6 Brands" !important;
}
.fa::before, .fas::before, .fa-solid::before,
.far::before, .fa-regular::before,
.fab::before, .fa-brands::before,
[class^="fa-"]::before, [class*=" fa-"]::before {
    font-family: inherit !important;
}

/* Explicitly preserve Bootstrap Icons */
.bi, [class^="bi-"], [class*=" bi-"] {
    font-family: "bootstrap-icons" !important;
}
.bi::before, [class^="bi-"]::before, [class*=" bi-"]::before {
    font-family: inherit !important;
}

html, body {
    overflow-x: hidden !important;
    max-width: 100% !important;
    width: 100% !important;
    margin: 0;
    padding: 0;
}

body {
    background-color: var(--bs-body-bg);
    color: var(--bs-body-color);
    font-size: 0.865rem;
    line-height: 1.55;
    -webkit-font-smoothing: antialiased;
    -moz-osx-font-smoothing: grayscale;
    min-height: 100vh;
}

/* 2. Responsive Layout System (Desktop Static Sidebar + Mobile Offcanvas) */
@media (min-width: 992px) {
    .admin-sidebar {
        position: fixed !important;
        top: 0;
        bottom: 0;
        left: 0;
        width: var(--sidebar-width) !important;
        z-index: 1040;
        overflow-y: auto;
        transform: none !important;
        visibility: visible !important;
        border-right: 1px solid rgba(255, 255, 255, 0.08) !important;
    }
    .main_content,
    .main_content.dashboard_part,
    section.main_content {
        margin-left: var(--sidebar-width) !important;
        width: calc(100% - var(--sidebar-width)) !important;
        max-width: calc(100% - var(--sidebar-width)) !important;
        min-height: 100vh;
        display: flex;
        flex-direction: column;
        background-color: var(--bs-body-bg);
        transition: margin-left 0.25s ease;
        box-sizing: border-box !important;
        overflow-x: hidden !important;
    }
    .main_content_iner {
        padding: 1.25rem 1.5rem;
        flex: 1 0 auto;
        width: 100% !important;
        max-width: 100% !important;
        box-sizing: border-box !important;
    }
    .footer_part {
        width: 100% !important;
    }
}

@media (max-width: 991.98px) {
    .admin-sidebar {
        width: 280px !important;
        max-width: 85vw !important;
    }
    .main_content,
    .main_content.dashboard_part,
    section.main_content {
        margin-left: 0 !important;
        width: 100% !important;
        max-width: 100% !important;
        min-height: 100vh;
        display: flex;
        flex-direction: column;
        background-color: var(--bs-body-bg);
        box-sizing: border-box !important;
        overflow-x: hidden !important;
    }
    .main_content_iner {
        padding: 1rem 0.875rem 2rem;
        flex: 1 0 auto;
        width: 100% !important;
        max-width: 100% !important;
        box-sizing: border-box !important;
    }
}

/* 3. Pure Bootstrap Sidebar Styling */
.admin-sidebar {
    background: linear-gradient(180deg, #0b1324 0%, #080d1a 100%) !important;
    color: #94a3b8;
    scrollbar-width: thin;
    scrollbar-color: rgba(255, 255, 255, 0.15) transparent;
}
.admin-sidebar::-webkit-scrollbar { width: 4px; }
.admin-sidebar::-webkit-scrollbar-thumb { background: rgba(255, 255, 255, 0.15); border-radius: 4px; }

.admin-sidebar .nav-link {
    color: #94a3b8;
    border-radius: 0.5rem;
    padding: 0.525rem 0.85rem;
    font-size: 0.835rem;
    font-weight: 500;
    display: flex;
    align-items: center;
    transition: background-color 0.15s ease, color 0.15s ease;
    text-decoration: none;
    margin-bottom: 2px;
}
.admin-sidebar .nav-link:hover {
    background-color: rgba(255, 255, 255, 0.06);
    color: #ffffff;
}
.admin-sidebar .nav-link.active,
.admin-sidebar .nav-link.active:hover {
    background: linear-gradient(90deg, rgba(16, 185, 129, 0.18) 0%, rgba(16, 185, 129, 0.05) 100%) !important;
    color: #34d399 !important;
    font-weight: 600;
    border-left: 3px solid #10b981;
    border-top-left-radius: 0;
    border-bottom-left-radius: 0;
}
.admin-sidebar .sidebar-icon {
    width: 1.25rem;
    text-align: center;
    margin-right: 0.65rem;
    font-size: 0.9rem;
    color: #64748b;
    flex-shrink: 0;
    transition: color 0.15s ease;
}
.admin-sidebar .nav-link:hover .sidebar-icon,
.admin-sidebar .nav-link.active .sidebar-icon {
    color: #10b981;
}
.admin-sidebar .nav-header {
    font-size: 0.675rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.08em;
    color: #64748b;
    padding: 1rem 0.85rem 0.35rem;
    list-style: none;
}
.admin-sidebar .submenu-arrow {
    font-size: 0.65rem;
    transition: transform 0.2s ease;
    margin-left: auto;
    color: #64748b;
}
.admin-sidebar .nav-link[data-bs-toggle="collapse"]:not(.collapsed) .submenu-arrow {
    transform: rotate(180deg);
    color: #10b981;
}
.admin-sidebar .submenu-nav {
    list-style: none;
    padding-left: 1.4rem;
    margin: 0.15rem 0 0.35rem 0.5rem;
    border-left: 1px solid rgba(255, 255, 255, 0.08);
}
.admin-sidebar .submenu-nav .nav-link {
    font-size: 0.8rem;
    padding: 0.35rem 0.65rem;
    color: #94a3b8;
    margin-bottom: 1px;
}
.admin-sidebar .submenu-nav .nav-link.active {
    background: rgba(16, 185, 129, 0.15) !important;
    color: #34d399 !important;
    border-left: 2px solid #10b981;
}

/* 4. Form Control & Accessible Focus Standards */
.form-control, .form-select {
    font-size: 0.85rem;
    border-radius: 0.5rem;
    border-color: #cbd5e1;
    padding: 0.5rem 0.75rem;
    color: #0f172a;
}
.form-control:focus, .form-select:focus {
    border-color: #10b981 !important;
    box-shadow: 0 0 0 0.2rem rgba(16, 185, 129, 0.18) !important;
    background-color: #ffffff;
}
.form-check-input:checked {
    background-color: #10b981;
    border-color: #10b981;
}
.form-check-input:focus {
    box-shadow: 0 0 0 0.2rem rgba(16, 185, 129, 0.18);
    border-color: #10b981;
}
.form-label {
    font-size: 0.8rem;
    font-weight: 600;
    color: #334155;
    margin-bottom: 0.35rem;
}

/* 5. Modern Bootstrap Buttons */
.btn-primary {
    background-color: #10b981 !important;
    border-color: #10b981 !important;
    color: #ffffff !important;
}
.btn-primary:hover, .btn-primary:active, .btn-primary:focus {
    background-color: #059669 !important;
    border-color: #059669 !important;
    color: #ffffff !important;
}
.btn-primary:focus-visible {
    box-shadow: 0 0 0 0.2rem rgba(16, 185, 129, 0.25) !important;
}
.btn {
    font-size: 0.825rem;
    font-weight: 600;
    border-radius: 0.5rem;
    padding: 0.45rem 0.9rem;
    letter-spacing: 0.01em;
}
.btn-sm {
    font-size: 0.775rem;
    padding: 0.3rem 0.65rem;
    border-radius: 0.375rem;
}

/* 6. Standard Card & Container System */
.white_card, .card {
    background-color: #ffffff !important;
    border: 1px solid #e2e8f0 !important;
    border-radius: 0.75rem !important;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.04) !important;
    margin-bottom: 1.5rem !important;
    overflow: hidden;
    width: 100% !important;
    max-width: 100% !important;
}
.white_card_header, .card-header {
    background-color: transparent !important;
    border-bottom: 1px solid #f1f5f9 !important;
    padding: 1rem 1.25rem !important;
}
.white_card_body, .card-body {
    padding: 1.25rem !important;
}

/* 7. Tables & Responsive Wrappers */
.table-responsive {
    width: 100% !important;
    max-width: 100% !important;
    overflow-x: auto !important;
    -webkit-overflow-scrolling: touch;
    margin-bottom: 0;
}
.table {
    margin-bottom: 0;
    font-size: 0.825rem;
    color: #334155;
    vertical-align: middle;
    width: 100% !important;
}
.table th, .QA_table th, .QA_section .QA_table th {
    font-size: 0.725rem !important;
    font-weight: 700 !important;
    text-transform: uppercase !important;
    letter-spacing: 0.05em !important;
    color: #64748b !important;
    background-color: #f8fafc !important;
    border-bottom: 1px solid #e2e8f0 !important;
    padding: 0.75rem 1rem !important;
    vertical-align: middle !important;
}
.table td, .QA_table td, .QA_section .QA_table td {
    border-bottom: 1px solid #f1f5f9 !important;
    padding: 0.85rem 1rem !important;
    vertical-align: middle !important;
}
.table-hover tbody tr:hover {
    background-color: #f8fafc;
}

/* 8. Modern Subtle Badges */
.badge {
    font-size: 0.7rem;
    font-weight: 600;
    padding: 0.3em 0.6em;
    letter-spacing: 0.02em;
}
.badge-emerald {
    background-color: rgba(16, 185, 129, 0.15) !important;
    color: #065f46 !important;
    border: 1px solid rgba(16, 185, 129, 0.3) !important;
}

/* 9. Layout Width & Container Normalization */
.main_content_iner > .container-fluid {
    width: 100% !important;
    max-width: 100% !important;
    padding-left: 0 !important;
    padding-right: 0 !important;
}
.container-fluid.g-0 > .row {
    margin-left: 0 !important;
    margin-right: 0 !important;
}

/* 10. Legacy Theme Class Compatibility Aliases */
.crm_body_bg { background-color: var(--bs-body-bg); }
.dashboard_part { min-height: 100vh; box-sizing: border-box; }
.large_header_bg { background: transparent; }
.sm_padding_15px { padding: 0 !important; }
.mb_30 { margin-bottom: 1.5rem !important; }
.text-emerald { color: #10b981 !important; }
</style>