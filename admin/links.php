<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<!-- Core Framework & Icon Fonts -->
<link rel="stylesheet" href="assets/css/bootstrap1.min.css" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
<link rel="stylesheet" href="assets/css/metisMenu.css">
<link rel="stylesheet" href="assets/css/style1.css" />

<style>
/* ==========================================================================
   NIKHILWORKS MASTER ADMIN DESIGN SYSTEM
   Bootstrap 5 Integration • Focus Resets • Typography Scale • Spacing Standards
   ========================================================================== */

:root {
    --brand-primary: #0f172a;
    --brand-accent: #10b981;
    --brand-teal: #0f172a;
    --brand-lime: #10b981;
    --brand-emerald: #10b981;
    --primary-color: #10b981;
    --body-bg: #f8fafc;
    --text-primary: #0f172a;
    --text-secondary: #475569;
    --text-muted: #64748b;
    --border-color: #e2e8f0;
}

/* 1. Global Typography Reset (Enforce Plus Jakarta Sans Everywhere) */
*, *::before, *::after, html, body, input, button, select, textarea,
.btn, .form-control, .form-select, .table, th, td, h1, h2, h3, h4, h5, h6,
.white_card, .card, .modal, .dropdown-menu {
    font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif !important;
}

html, body {
    background-color: #f8fafc !important;
    color: #1e293b !important;
    font-size: 13.5px !important;
    line-height: 1.5 !important;
    -webkit-font-smoothing: antialiased;
    -moz-osx-font-smoothing: grayscale;
}

/* 2. Standardized Font Hierarchy */
h1, .h1 { font-size: 24px !important; font-weight: 700 !important; color: #0f172a !important; letter-spacing: -0.02em !important; }
h2, .h2 { font-size: 20px !important; font-weight: 700 !important; color: #0f172a !important; letter-spacing: -0.015em !important; }
h3, .h3, .main-title h3, .dashboard_header_title h3 { 
    font-size: 18px !important; font-weight: 700 !important; color: #0f172a !important; letter-spacing: -0.01em !important; 
}
h4, .h4 { font-size: 15px !important; font-weight: 600 !important; color: #1e293b !important; }
h5, .h5 { font-size: 14px !important; font-weight: 600 !important; color: #1e293b !important; }
h6, .h6 { font-size: 12.5px !important; font-weight: 600 !important; color: #475569 !important; text-transform: uppercase; letter-spacing: 0.5px; }
p { font-size: 13.5px !important; color: #475569 !important; line-height: 1.55 !important; }
.small, small { font-size: 12px !important; }

/* 3. Focus State Overlap Elimination (Restore Crisp Accessible Focus Rings) */
:focus, :focus-visible {
    outline: none !important;
}
.form-control:focus, 
.form-select:focus,
input[type="text"]:focus,
input[type="email"]:focus,
input[type="password"]:focus,
input[type="number"]:focus,
input[type="search"]:focus,
input[type="url"]:focus,
textarea:focus {
    border-color: #10b981 !important;
    box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.18) !important;
    background-color: #ffffff !important;
    color: #0f172a !important;
}
.form-check-input:focus {
    border-color: #10b981 !important;
    box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.18) !important;
}
.form-check-input:checked {
    background-color: #10b981 !important;
    border-color: #10b981 !important;
}
.btn:focus, .btn:focus-visible {
    box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.25) !important;
}

/* 4. Form Control Standards */
.form-control, .form-select {
    font-size: 13.5px !important;
    border-radius: 8px !important;
    border: 1px solid #cbd5e1 !important;
    padding: 8px 12px !important;
    color: #0f172a !important;
    background-color: #ffffff !important;
}
.form-label, label {
    font-size: 12.5px !important;
    font-weight: 600 !important;
    color: #334155 !important;
    margin-bottom: 6px !important;
}

/* 5. Bootstrap Dropdown Overlap Fix */
.dropdown-menu {
    border-radius: 12px !important;
    border: 1px solid #e2e8f0 !important;
    box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1), 0 8px 10px -6px rgba(0, 0, 0, 0.05) !important;
    padding: 6px !important;
    font-size: 13px !important;
    margin-top: 6px !important;
}
.dropdown-item {
    border-radius: 6px !important;
    padding: 7px 12px !important;
    color: #334155 !important;
    font-size: 13px !important;
    font-weight: 500 !important;
    transition: background-color 0.15s ease, color 0.15s ease;
}
.dropdown-item:hover, .dropdown-item:focus {
    background-color: #f1f5f9 !important;
    color: #0f172a !important;
}

/* 6. Layout Spacing Standards */
.main_content {
    min-height: 100vh !important;
    background-color: #f8fafc !important;
    width: 100% !important;
    overflow-x: hidden !important;
}
@media (min-width: 992px) {
    .main_content {
        padding-left: 260px !important;
        padding-top: 0 !important;
        padding-bottom: 48px !important;
    }
    .main_content_iner {
        padding: 24px 28px !important;
    }
}
@media (max-width: 991px) {
    .main_content {
        padding-left: 0 !important;
        padding-top: 0 !important;
        padding-bottom: 32px !important;
    }
    .main_content_iner {
        padding: 16px 14px 28px !important;
    }
}

/* 7. Card & Container Spacing */
.white_card, .card {
    background: #ffffff !important;
    border-radius: 12px !important;
    border: 1px solid #e2e8f0 !important;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.04) !important;
    margin-bottom: 24px !important;
    overflow: hidden;
}
.white_card .white_card_header, .card-header {
    background: transparent !important;
    border-bottom: 1px solid #f1f5f9 !important;
    padding: 16px 20px !important;
}
.white_card .white_card_body, .card-body {
    padding: 20px !important;
}

/* 8. Table Typography & Spacing */
.table {
    margin-bottom: 0 !important;
    color: #334155 !important;
    vertical-align: middle !important;
}
.table th, .QA_section .QA_table th {
    font-size: 11.5px !important;
    font-weight: 700 !important;
    text-transform: uppercase !important;
    letter-spacing: 0.5px !important;
    color: #64748b !important;
    background-color: #f8fafc !important;
    border-bottom: 1px solid #e2e8f0 !important;
    padding: 12px 16px !important;
    vertical-align: middle !important;
}
.table td, .QA_section .QA_table td {
    font-size: 13px !important;
    color: #334155 !important;
    border-bottom: 1px solid #f1f5f9 !important;
    padding: 13px 16px !important;
    vertical-align: middle !important;
}
.table-hover tbody tr:hover {
    background-color: #f8fafc !important;
}

/* 9. Buttons Standard */
.btn {
    font-size: 13px !important;
    font-weight: 600 !important;
    border-radius: 8px !important;
    padding: 7px 14px !important;
    letter-spacing: 0.1px !important;
}
.btn-sm {
    font-size: 12px !important;
    padding: 4px 10px !important;
    border-radius: 6px !important;
}
.btn-primary {
    background-color: #10b981 !important;
    border-color: #10b981 !important;
    color: #ffffff !important;
}
.btn-primary:hover, .btn-primary:active {
    background-color: #059669 !important;
    border-color: #059669 !important;
    color: #ffffff !important;
}

/* 10. Slim Scrollbar & Chevron */
::-webkit-scrollbar { width: 6px; height: 6px; }
::-webkit-scrollbar-track { background: rgba(0, 0, 0, 0.04); }
::-webkit-scrollbar-thumb { background: rgba(0, 0, 0, 0.18); border-radius: 10px; }
::-webkit-scrollbar-thumb:hover { background: rgba(0, 0, 0, 0.3); }

.metismenu .has-arrow::after,
.sidebar .has-arrow::after {
    content: '' !important;
    position: absolute !important;
    right: 18px !important;
    top: 50% !important;
    width: 6px !important;
    height: 6px !important;
    border-right: 2px solid #64748b !important;
    border-bottom: 2px solid #64748b !important;
    border-left: 0 !important;
    border-top: 0 !important;
    background: transparent !important;
    font-family: inherit !important;
    transform: translateY(-65%) rotate(45deg) !important;
    transition: transform 0.2s ease, border-color 0.2s ease !important;
}
.metismenu .mm-active > .has-arrow::after,
.metismenu .has-arrow[aria-expanded="true"]::after,
.sidebar .mm-active > .has-arrow::after,
.sidebar .has-arrow[aria-expanded="true"]::after {
    transform: translateY(-35%) rotate(-135deg) !important;
    border-color: #10b981 !important;
}
</style>