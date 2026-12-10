<!-- Core Admin CSS -->
<link rel="stylesheet" href="{{ asset('assets/fonts/remix/remixicon.css') }}">
<link rel="stylesheet" href="{{ asset('assets/css/main.min.css') }}">
<link rel="stylesheet" href="{{ asset('assets/vendor/overlay-scroll/OverlayScrollbars.min.css') }}">

<!-- Page-specific Vendor CSS -->
@stack('vendor-css')

<style>
    /* Yanzzo Brand Theme Tokens (Navy #2d4487 + Amber Gold #f4b400 + Teal #0d6e7a) */
    :root, [data-bs-theme=light] {
        --yanzzo-navy: #2d4487;
        --yanzzo-navy-dark: #1b2f63;
        --yanzzo-gold: #f4b400;
        --yanzzo-teal: #0d6e7a;
        --yanzzo-teal-light: #39a68d;
        --bs-primary: #2d4487;
        --bs-primary-rgb: 45, 68, 135;
        --bs-primary-bg-subtle: #eef3fb;
        --bs-primary-border-subtle: #c5d4f0;
        --bs-primary-text-emphasis: #1b2f63;
        --bs-link-color: #2d4487;
        --bs-link-color-rgb: 45, 68, 135;
        --bs-link-hover-color: #0d6e7a;
        --bs-focus-ring-color: rgba(45, 68, 135, 0.22);
    }

    /* Header Branding */
    .app-header {
        background: linear-gradient(90deg, #1b2f63 0%, #2d4487 100%) !important;
        border-bottom: 3px solid #f4b400;
        box-shadow: 0 2px 10px rgba(15, 23, 42, 0.14);
    }
    .header-brand-pill {
        transition: transform 0.15s ease, box-shadow 0.15s ease;
    }
    .header-brand-pill:hover {
        transform: translateY(-1px);
    }
    .header-brand-logo {
        height: 22px;
        width: auto;
        display: block;
    }
    .toggle-sidebar i,
    .pin-sidebar i {
        color: #2d4487 !important;
    }
    .avatar-box {
        background: linear-gradient(135deg, #0d6e7a 0%, #39a68d 100%) !important;
        border: 2px solid #f4b400 !important;
        color: #fff !important;
    }

    /* Sidebar Brand Theme */
    .sidebar-menu > li > a > i {
        background: #eef3fb !important;
        color: #2d4487;
        transition: all 0.18s ease;
    }
    .sidebar-menu > li:hover > a {
        color: #1b2f63 !important;
        background: #f4f7fc !important;
        border-left-color: #f4b400 !important;
    }
    .sidebar-menu > li:hover > a i {
        background: #fff !important;
        color: #0d6e7a !important;
    }
    .sidebar-menu > li.active > a {
        color: #1b2f63 !important;
        background: #eef3fb !important;
        border-left-color: #f4b400 !important;
        font-weight: 600;
    }
    .sidebar-menu > li.active > a i {
        background: #fff !important;
        color: #2d4487 !important;
    }
    .sidebar-menu > li.current-page > a {
        color: #2d4487 !important;
        font-weight: 600;
        border-left-color: #f4b400 !important;
    }
    .sidebar-menu > li.current-page > a:hover {
        color: #1b2f63 !important;
    }
    .sidebar-menu > li.current-page > a i {
        background: linear-gradient(135deg, #1b2f63 0%, #2d4487 100%) !important;
        color: #fff !important;
    }
    .sidebar-menu .treeview-menu > li > a:hover,
    .sidebar-menu .treeview-menu > li > a.active-sub,
    .sidebar-menu .treeview-menu > li > a.active-sub:hover {
        color: #2d4487 !important;
        font-weight: 600;
    }

    /* Primary Buttons, Text, Tabs, Pagination & Focus */
    .text-primary {
        color: #2d4487 !important;
    }
    .bg-primary {
        background-color: #2d4487 !important;
    }
    .bg-primary-subtle {
        background-color: #eef3fb !important;
    }
    .border-primary {
        border-color: #2d4487 !important;
    }
    .border-primary-subtle {
        border-color: #c5d4f0 !important;
    }
    .btn-primary {
        background-color: #2d4487;
        border-color: #2d4487;
        color: #fff;
    }
    .btn-primary:hover,
    .btn-primary:focus,
    .btn-primary:active {
        background-color: #1b2f63 !important;
        border-color: #1b2f63 !important;
        color: #fff !important;
    }
    .btn-outline-primary {
        color: #2d4487;
        border-color: #2d4487;
    }
    .btn-outline-primary:hover,
    .btn-outline-primary:focus,
    .btn-outline-primary:active {
        background-color: #2d4487 !important;
        border-color: #2d4487 !important;
        color: #fff !important;
    }
    .form-control:focus,
    .form-select:focus {
        border-color: #2d4487;
        box-shadow: 0 0 0 0.2rem rgba(45, 68, 135, 0.16);
    }
    .form-check-input:checked {
        background-color: #2d4487 !important;
        border-color: #2d4487 !important;
    }
    .pagination .page-item.active .page-link {
        background-color: #2d4487;
        border-color: #2d4487;
        color: #fff;
    }
    .pagination .page-link {
        color: #2d4487;
    }
    .breadcrumb .breadcrumb-item i {
        color: #2d4487 !important;
    }
    .custom-tabs-container .nav-tabs .nav-link.active {
        border-bottom-color: #2d4487 !important;
        color: #2d4487 !important;
    }
    .nav-tabs .nav-link.active {
        color: #2d4487;
        font-weight: 600;
    }
    .app-footer {
        color: #475569 !important;
        border: 1px solid #edf2f7;
    }

    /* Editor & Badge Helpers */
    #fullEditor {
        min-height: 300px;
    }
    .ql-editor {
        min-height: 260px;
    }
    .badge-danger-bg {
        background-color: #ffeef0;
        color: #e53e3e;
        padding: 5px 10px;
        border-radius: 6px;
        font-weight: 600;
        font-size: 12px;
    }
    .badge-success-light-bg {
        background-color: #f0fff4;
        color: #2f855a;
        padding: 5px 10px;
        border-radius: 6px;
        font-weight: 600;
        font-size: 12px;
    }
    .badge-warning-light-bg {
        background-color: #fffbeb;
        color: #b7791f;
        padding: 5px 10px;
        border-radius: 6px;
        font-weight: 600;
        font-size: 12px;
    }

    /* Admin UI Polish */
    .card {
        border: 1px solid #edf2f7;
        box-shadow: 0 2px 10px rgba(15, 23, 42, 0.04);
        border-radius: 10px;
    }
    .card-header {
        background-color: #fff;
        border-bottom: 1px solid #f1f5f9;
        padding: 1rem 1.25rem;
    }
    .table thead th {
        font-size: 12px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.4px;
        color: #64748b;
        background-color: #f8fafc;
        border-bottom: 1px solid #e2e8f0;
        white-space: nowrap;
    }
    .table tbody tr:hover {
        background-color: #f8fafc;
    }
    .sidebar-brand-box {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 14px 16px;
        border-bottom: 1px solid rgba(255, 255, 255, 0.08);
    }
    .sidebar-brand-logo {
        max-height: 30px;
        width: auto;
        object-fit: contain;
    }
    .avatar-initials {
        width: 38px;
        height: 38px;
        min-width: 38px;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 14px;
        background: linear-gradient(135deg, #0d6e7a 0%, #39a68d 100%);
        color: #fff;
    }
    .kpi-card {
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .kpi-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(15, 23, 42, 0.08);
    }
    .dataTables_wrapper .dataTables_processing {
        box-shadow: 0 4px 16px rgba(0, 0, 0, 0.08);
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        padding: 8px 16px;
        background: rgba(255, 255, 255, 0.95);
    }

    /* Header Action Buttons (on Navy bar) */
    .header-btn-glass {
        background: rgba(255, 255, 255, 0.14) !important;
        color: #fff !important;
        border: 1px solid rgba(255, 255, 255, 0.35) !important;
        border-radius: 8px !important;
        padding: 6px 12px !important;
        font-size: 13px !important;
        font-weight: 600 !important;
        box-shadow: none !important;
        transition: all 0.2s ease;
    }
    .header-btn-glass:hover {
        background: rgba(255, 255, 255, 0.25) !important;
        color: #fff !important;
    }
    .header-btn-white {
        background: #fff !important;
        color: #2d4487 !important;
        border: 1px solid #fff !important;
        border-radius: 8px !important;
        padding: 6px 12px !important;
        font-size: 13px !important;
        font-weight: 600 !important;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.12) !important;
        transition: all 0.2s ease;
    }
    .header-btn-white:hover {
        background: #fff8e1 !important;
        color: #1b2f63 !important;
    }

    /* Product Filter Pill Tabs */
    .filter-pill-tab {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 7px 14px;
        border-radius: 50px;
        font-size: 13px;
        font-weight: 600;
        background-color: #f8fafc;
        color: #475569;
        border: 1px solid #e2e8f0;
        box-shadow: none !important;
        transition: all 0.18s ease;
        cursor: pointer;
    }
    .filter-pill-tab:hover {
        background-color: #eef2f7;
        color: #1e293b;
        border-color: #cbd5e1;
    }
    .filter-pill-tab .pill-count {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 22px;
        height: 20px;
        padding: 0 7px;
        border-radius: 50px;
        font-size: 11px;
        font-weight: 700;
        background-color: #e2e8f0;
        color: #334155;
    }
    .filter-pill-tab.active[data-theme="primary"] {
        background-color: #2d4487;
        border-color: #2d4487;
        color: #fff;
    }
    .filter-pill-tab.active[data-theme="success"] {
        background-color: #0d6e7a;
        border-color: #0d6e7a;
        color: #fff;
    }
    .filter-pill-tab.active[data-theme="warning"] {
        background-color: #f4b400;
        border-color: #f4b400;
        color: #1b2f63;
    }
    .filter-pill-tab.active[data-theme="danger"] {
        background-color: #dc3545;
        border-color: #dc3545;
        color: #fff;
    }
    .filter-pill-tab.active:not([data-theme="warning"]) .pill-count {
        background-color: rgba(255, 255, 255, 0.24);
        color: #fff;
    }
    .filter-pill-tab.active[data-theme="warning"] .pill-count {
        background-color: rgba(0, 0, 0, 0.14);
        color: #1b2f63;
    }
</style>

<!-- jQuery & Page Head Scripts (e.g., CKEditor when needed) -->
<script type="text/javascript" src="{{ asset('assets/js/jquery.min.js') }}"></script>
@stack('head-scripts')
