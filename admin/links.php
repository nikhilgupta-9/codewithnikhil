<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<!-- Core Framework & Icon Fonts -->
<link rel="stylesheet" href="assets/css/bootstrap1.min.css" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
<link rel="stylesheet" href="assets/css/metisMenu.css">
<link rel="stylesheet" href="assets/css/style1.css" />
<link rel="stylesheet" href="assets/css/colors/default.css" id="colorSkinCSS">

<style>
/* Global Modern Admin Typography & Resets */
body, html {
    font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif !important;
    background-color: #f1f5f9;
    color: #1e293b;
    -webkit-font-smoothing: antialiased;
}

/* Fix mobile padding-top bug from legacy style1.css */
@media (max-width: 991px) {
    .main_content {
        padding: 0 !important;
        margin-left: 0 !important;
        width: 100% !important;
    }
    .main_content_iner {
        padding: 20px 15px 40px !important;
    }
}

@media (min-width: 992px) {
    .main_content {
        padding-left: 260px !important;
        padding-top: 0 !important;
        padding-bottom: 40px !important;
        min-height: 100vh;
    }
}

/* Modern Clean Card & Table Defaults */
.white_card {
    background: #ffffff;
    border-radius: 14px;
    border: 1px solid #e2e8f0;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
    transition: box-shadow 0.2s ease;
}
.white_card:hover {
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
}
.white_card .white_card_header,
.white_card .card-header {
    background: transparent;
    border-bottom: 1px solid #f1f5f9;
    padding: 18px 24px;
}
.white_card .white_card_body,
.white_card .card-body {
    padding: 24px;
}

/* Custom Slim Scrollbars */
::-webkit-scrollbar {
    width: 6px;
    height: 6px;
}
::-webkit-scrollbar-track {
    background: rgba(0, 0, 0, 0.04);
}
::-webkit-scrollbar-thumb {
    background: rgba(0, 0, 0, 0.2);
    border-radius: 10px;
}
::-webkit-scrollbar-thumb:hover {
    background: rgba(0, 0, 0, 0.35);
}

/* Pure CSS Chevron for MetisMenu (Guaranteed crisp arrow, never broken box glyph) */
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
