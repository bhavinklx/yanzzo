<!-- Core Admin CSS -->
<link rel="stylesheet" href="{{ url('assets/fonts/remix/remixicon.css') }}">
<link rel="stylesheet" href="{{ url('assets/css/main.min.css') }}">
<link rel="stylesheet" href="{{ url('assets/vendor/overlay-scroll/OverlayScrollbars.min.css') }}">

<!-- Page-specific Vendor CSS -->
@stack('vendor-css')

<style>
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

    /* Header Action Buttons (on #116aef blue bar) */
    .header-btn-glass {
        background: rgba(255, 255, 255, 0.16) !important;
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
        background: rgba(255, 255, 255, 0.28) !important;
        color: #fff !important;
    }
    .header-btn-white {
        background: #fff !important;
        color: #116aef !important;
        border: 1px solid #fff !important;
        border-radius: 8px !important;
        padding: 6px 12px !important;
        font-size: 13px !important;
        font-weight: 600 !important;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.12) !important;
        transition: all 0.2s ease;
    }
    .header-btn-white:hover {
        background: #f1f5f9 !important;
        color: #0b5ed7 !important;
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
        background-color: #116aef;
        border-color: #116aef;
        color: #fff;
    }
    .filter-pill-tab.active[data-theme="success"] {
        background-color: #198754;
        border-color: #198754;
        color: #fff;
    }
    .filter-pill-tab.active[data-theme="warning"] {
        background-color: #f59e0b;
        border-color: #f59e0b;
        color: #1e293b;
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
        color: #1e293b;
    }
</style>

<!-- jQuery & Page Head Scripts (e.g., CKEditor when needed) -->
<script type="text/javascript" src="{{ url('assets/js/jquery.min.js') }}"></script>
@stack('head-scripts')
