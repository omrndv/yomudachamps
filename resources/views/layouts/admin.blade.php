<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow, noarchive, nosnippet">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin') - Yomuda Championship</title>

    <!-- PWA Support -->
    <link rel="manifest" href="/manifest.json">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="default">
    <meta name="apple-mobile-web-app-title" content="YMD Admin">
    <link rel="apple-touch-icon" href="/images/logo-yomuda.png">

    <!-- DNS Prefetch & Preconnect -->
    <link rel="dns-prefetch" href="//api.fontshare.com">
    <link rel="dns-prefetch" href="//fonts.googleapis.com">
    <link rel="dns-prefetch" href="//fonts.gstatic.com">
    <link rel="dns-prefetch" href="//cdn.jsdelivr.net">

    <link rel="preconnect" href="https://api.fontshare.com" crossorigin>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <!-- Stylesheets: Bootstrap 5, Satoshi (primary) + Plus Jakarta Sans (fallback), Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://api.fontshare.com/v2/css?f[]=satoshi@400,500,700,900&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="icon" type="image/png" href="{{ asset('images/logo-yomuda.png') }}">

    <script>
        (function() {
            try {
                if (localStorage.getItem('ymd_admin_theme') === 'dark') {
                    document.documentElement.setAttribute('data-theme', 'dark');
                }
            } catch (e) {}
        })();
    </script>

    <style>
        :root {
            --cv-font: 'Satoshi', 'Plus Jakarta Sans', system-ui, -apple-system, BlinkMacSystemFont, sans-serif;
            --cv-bg: #f6f7fb;
            --cv-shell: #ebedf3;
            --cv-surface: #ffffff;
            --cv-surface-muted: #f2f4f8;
            --cv-border: #e3e6ee;
            --cv-border-strong: #d0d5e0;
            --cv-ink: #1d1e2c;
            --cv-ink-soft: #3a3d4e;
            --cv-muted: #5f6478; /* WCAG AA > 5:1 */
            --cv-yellow: #f2c438;
            --cv-yellow-hover: #e3b429;
            --cv-yellow-soft: #f7eed0;
            --cv-yellow-tint: #f8f5e9;
            --cv-yellow-ink: #5c4308; /* High-contrast amber text */
            --cv-teal: #0891b2;
            --cv-teal-soft: #ecfeff;
            --cv-emerald: #059669;
            --cv-emerald-soft: #ecfdf5;
            --cv-danger: #dc2626;
            --cv-danger-soft: #fef2f2;
            --cv-sidebar-w: 256px;
            --cv-sidebar-collapsed-w: 76px;
            --cv-topbar-h: 68px;
            --cv-radius: 16px;
            --cv-shadow-sm: 0 1px 2px rgba(17, 24, 39, 0.04);
            --cv-shadow-md: 0 8px 24px -12px rgba(17, 24, 39, 0.12);
        }

        /* Global Crisp Neutral Table Headers & Solid Status Badges (hPanel-inspired) */
        .sn-table thead th,
        .ds-table thead th,
        .td-table thead th,
        .fn-table thead th,
        .cv-table thead th {
            background: var(--cv-surface-muted) !important;
            color: var(--cv-ink-soft) !important;
            border-bottom: 1px solid var(--cv-border) !important;
        }
        .sidebar-footer .nav-link-logout {
            background: #ffffff;
            border: 1px solid var(--cv-border);
            color: #dc2626 !important;
        }
        .sidebar-footer .nav-link-logout:hover {
            background: #dc2626 !important;
            border-color: #dc2626 !important;
            color: #ffffff !important;
        }
        .sn-pill.active,
        .cv-status-pill.ongoing {
            background: #eab308 !important;
            color: #1d1e2c !important;
            border: 0 !important;
        }
        .sn-pill.open,
        .ds-pill.paid,
        .td-pill.paid,
        .fn-pill.income,
        .cv-status-pill.paid,
        .nt-status.saved,
        .sm-role-chip.filled {
            background: #15803d !important;
            color: #ffffff !important;
            border: 0 !important;
        }
        .sn-pill.closed,
        .ds-pill.dup,
        .fn-pill.expense,
        .nt-status.error {
            background: #dc2626 !important;
            color: #ffffff !important;
            border: 0 !important;
        }
        .ds-pill.pending,
        .td-pill.pending,
        .nt-status.saving {
            background: #d97706 !important;
            color: #ffffff !important;
            border: 0 !important;
        }
        .ds-pill.loyal,
        .td-pill.loyal {
            background: #1d4ed8 !important;
            color: #ffffff !important;
            border: 0 !important;
        }
        .cv-trend-pill.positive {
            background: #15803d !important;
            color: #ffffff !important;
        }

        /* Curated Neutral Graphite Dark Mode */
        html[data-theme="dark"] {
            color-scheme: dark;
            --cv-bg: #0e1014;
            --cv-shell: #14171d;
            --cv-surface: #191d25;
            --cv-surface-muted: #20252f;
            --cv-border: #262c37;
            --cv-border-strong: #343c4b;
            --cv-ink: #eceff4;
            --cv-ink-soft: #c5ccd6;
            --cv-muted: #8b95a5;
            --cv-yellow: #e5b93a;
            --cv-yellow-hover: #f2c94c;
            --cv-yellow-soft: rgba(229, 185, 58, 0.14);
            --cv-yellow-tint: rgba(229, 185, 58, 0.08);
            --cv-yellow-ink: #f3cf65;
            --cv-teal: #22b8cf;
            --cv-teal-soft: rgba(34, 184, 207, 0.14);
            --cv-emerald: #34d399;
            --cv-emerald-soft: rgba(52, 211, 153, 0.14);
            --cv-danger: #f87171;
            --cv-danger-soft: rgba(248, 113, 113, 0.12);
            --cv-shadow-sm: 0 1px 2px rgba(0, 0, 0, 0.35);
            --cv-shadow-md: 0 12px 28px -12px rgba(0, 0, 0, 0.6);
        }

        /* Dark Mode Component Polish */
        html[data-theme="dark"] .sidebar-user-card {
            background: var(--cv-surface-muted);
            border-color: var(--cv-border);
        }
        html[data-theme="dark"] .sidebar-nav .nav-link:hover {
            background: var(--cv-surface-muted);
            color: var(--cv-ink);
        }
        html[data-theme="dark"] .sidebar-nav .nav-link.active {
            background: rgba(229, 185, 58, 0.14) !important;
            border-color: rgba(229, 185, 58, 0.3) !important;
            color: var(--cv-yellow-ink) !important;
        }
        html[data-theme="dark"] .sidebar-nav .nav-link.active i {
            color: var(--cv-yellow-ink) !important;
        }
        html[data-theme="dark"] .sidebar-footer .nav-link-logout {
            background: rgba(248, 113, 113, 0.1);
            border-color: rgba(248, 113, 113, 0.28);
            color: #fca5a5 !important;
        }
        html[data-theme="dark"] .sidebar-footer .nav-link-logout:hover {
            background: rgba(248, 113, 113, 0.2);
            color: #fecaca !important;
        }
        html[data-theme="dark"] #toggleSidebar {
            background: var(--cv-surface);
            border-color: var(--cv-border-strong);
            color: var(--cv-ink-soft);
        }
        html[data-theme="dark"] .navbar-mobile {
            background: var(--cv-shell);
            border-bottom-color: var(--cv-border);
        }
        html[data-theme="dark"] .topbar-icon-btn {
            background: var(--cv-surface);
            border-color: var(--cv-border);
            color: var(--cv-ink-soft);
        }
        html[data-theme="dark"] .topbar-icon-btn:hover {
            background: var(--cv-surface-muted);
            color: var(--cv-ink);
        }
        html[data-theme="dark"] .card,
        html[data-theme="dark"] .card-custom,
        html[data-theme="dark"] .cv-card,
        html[data-theme="dark"] .cv-kpi,
        html[data-theme="dark"] .sn-featured-card,
        html[data-theme="dark"] .sn-grid-card,
        html[data-theme="dark"] .sm-team-card,
        html[data-theme="dark"] .modal-content,
        html[data-theme="dark"] .dropdown-menu,
        html[data-theme="dark"] .popover,
        html[data-theme="dark"] .bg-white {
            background-color: var(--cv-surface) !important;
            border-color: var(--cv-border) !important;
            color: var(--cv-ink) !important;
        }
        html[data-theme="dark"] .bg-light,
        html[data-theme="dark"] .sn-role-box,
        html[data-theme="dark"] .sm-role-box,
        html[data-theme="dark"] .sm-empty-slot,
        html[data-theme="dark"] .sn-poster-fallback,
        html[data-theme="dark"] .sn-thumb {
            background-color: var(--cv-surface-muted) !important;
            border-color: var(--cv-border) !important;
            color: var(--cv-muted) !important;
        }
        html[data-theme="dark"] .sn-player-card,
        html[data-theme="dark"] .sm-player-card,
        html[data-theme="dark"] .nt-item {
            background-color: var(--cv-surface) !important;
            border-color: var(--cv-border) !important;
            color: var(--cv-ink) !important;
        }
        html[data-theme="dark"] .nt-item.active {
            background: rgba(229, 185, 58, 0.14) !important;
            border-color: rgba(229, 185, 58, 0.35) !important;
        }
        html[data-theme="dark"] .nt-editor-footer {
            background: var(--cv-shell) !important;
            border-top-color: var(--cv-border) !important;
        }
        html[data-theme="dark"] .cv-pay-item {
            background: var(--cv-surface-muted) !important;
            border-color: var(--cv-border) !important;
        }
        html[data-theme="dark"] .text-dark,
        html[data-theme="dark"] .text-body,
        html[data-theme="dark"] .dropdown-item {
            color: var(--cv-ink) !important;
        }
        html[data-theme="dark"] .text-secondary,
        html[data-theme="dark"] .text-muted {
            color: var(--cv-muted) !important;
        }
        html[data-theme="dark"] .dropdown-item:hover {
            background-color: var(--cv-surface-muted) !important;
        }
        html[data-theme="dark"] .dropdown-divider {
            border-color: var(--cv-border) !important;
        }
        html[data-theme="dark"] .table {
            --bs-table-bg: transparent;
            --bs-table-color: var(--cv-ink);
            --bs-table-border-color: var(--cv-border);
            --bs-table-hover-bg: rgba(255, 255, 255, 0.03);
            --bs-table-hover-color: var(--cv-ink);
            color: var(--cv-ink) !important;
        }
        html[data-theme="dark"] thead th,
        html[data-theme="dark"] .sn-table thead th,
        html[data-theme="dark"] .ds-table thead th,
        html[data-theme="dark"] .td-table thead th,
        html[data-theme="dark"] .fn-table thead th,
        html[data-theme="dark"] .cv-table thead th,
        html[data-theme="dark"] .sm-team-header {
            background: rgba(229, 185, 58, 0.09) !important;
            color: var(--cv-yellow-ink) !important;
            border-bottom-color: rgba(229, 185, 58, 0.22) !important;
        }
        html[data-theme="dark"] .table tbody tr:hover {
            background: rgba(255, 255, 255, 0.025) !important;
        }
        html[data-theme="dark"] .form-control,
        html[data-theme="dark"] .form-select,
        html[data-theme="dark"] .input-group-text,
        html[data-theme="dark"] .sn-search input,
        html[data-theme="dark"] .ds-search input,
        html[data-theme="dark"] .td-search input,
        html[data-theme="dark"] .nt-search input,
        html[data-theme="dark"] .sn-select,
        html[data-theme="dark"] .ds-select,
        html[data-theme="dark"] .td-input,
        html[data-theme="dark"] .sn-input,
        html[data-theme="dark"] .ds-input,
        html[data-theme="dark"] .fn-input,
        html[data-theme="dark"] .sm-input,
        html[data-theme="dark"] .cv-input {
            background-color: var(--cv-surface-muted) !important;
            border-color: var(--cv-border-strong) !important;
            color: var(--cv-ink) !important;
        }
        html[data-theme="dark"] .form-control::placeholder,
        html[data-theme="dark"] input::placeholder,
        html[data-theme="dark"] textarea::placeholder {
            color: #6b7688 !important;
        }
        html[data-theme="dark"] .btn-close {
            filter: invert(1) grayscale(100%) brightness(180%);
        }
        html[data-theme="dark"] .btn-light,
        html[data-theme="dark"] .ds-btn-secondary,
        html[data-theme="dark"] .fn-btn-secondary,
        html[data-theme="dark"] .sm-btn-secondary,
        html[data-theme="dark"] .td-reset-btn,
        html[data-theme="dark"] .sn-page-btn:not(.active),
        html[data-theme="dark"] .td-page-btn:not(.active),
        html[data-theme="dark"] .cv-preset-btn:not(.active),
        html[data-theme="dark"] .btn-outline-secondary {
            background-color: var(--cv-surface-muted) !important;
            border-color: var(--cv-border-strong) !important;
            color: var(--cv-ink) !important;
        }
        html[data-theme="dark"] .cv-icon-chip,
        html[data-theme="dark"] .ds-icon-chip,
        html[data-theme="dark"] .td-icon-chip,
        html[data-theme="dark"] .fn-icon-chip,
        html[data-theme="dark"] .sn-count-pill,
        html[data-theme="dark"] .td-count-pill,
        html[data-theme="dark"] .sm-count-pill,
        html[data-theme="dark"] .sm-rank-pill,
        html[data-theme="dark"] .cv-method-badge,
        html[data-theme="dark"] .td-season-link {
            background: var(--cv-surface-muted) !important;
            color: var(--cv-ink-soft) !important;
            border-color: var(--cv-border) !important;
        }
        html[data-theme="dark"] .sn-view-toggle,
        html[data-theme="dark"] .td-view-toggle,
        html[data-theme="dark"] .ds-segmented,
        html[data-theme="dark"] .cv-segmented {
            background: var(--cv-shell) !important;
            border-color: var(--cv-border) !important;
        }
        html[data-theme="dark"] .sn-toggle-btn.active,
        html[data-theme="dark"] .td-toggle-btn.active,
        html[data-theme="dark"] .ds-seg-btn.active,
        html[data-theme="dark"] .cv-seg-btn.active {
            background: var(--cv-surface-muted) !important;
            color: var(--cv-ink) !important;
        }
        html[data-theme="dark"] .cv-progress,
        html[data-theme="dark"] .sn-progress,
        html[data-theme="dark"] .ds-progress,
        html[data-theme="dark"] .progress {
            background: #272e3b !important;
        }
        html[data-theme="dark"] .modal-header,
        html[data-theme="dark"] .modal-footer {
            border-color: var(--cv-border) !important;
            background-color: var(--cv-surface) !important;
        }
        html[data-theme="dark"] .team-drop-zone {
            background: var(--cv-shell) !important;
        }
        html[data-theme="dark"] .sn-pill.open,
        html[data-theme="dark"] .ds-pill.paid,
        html[data-theme="dark"] .td-pill.paid,
        html[data-theme="dark"] .fn-pill.income,
        html[data-theme="dark"] .nt-status.saved,
        html[data-theme="dark"] .sm-role-chip.filled {
            background: rgba(52, 211, 153, 0.14) !important;
            color: #6ee7b7 !important;
            border-color: rgba(52, 211, 153, 0.25) !important;
        }
        html[data-theme="dark"] .sn-pill.closed,
        html[data-theme="dark"] .ds-pill.dup,
        html[data-theme="dark"] .fn-pill.expense,
        html[data-theme="dark"] .nt-status.error {
            background: rgba(248, 113, 113, 0.14) !important;
            color: #fca5a5 !important;
        }
        html[data-theme="dark"] .sm-role-chip {
            background: var(--cv-surface) !important;
            border-color: var(--cv-border) !important;
            color: var(--cv-muted) !important;
        }
        html[data-theme="dark"] .apexcharts-text,
        html[data-theme="dark"] .apexcharts-legend-text {
            fill: var(--cv-muted) !important;
            color: var(--cv-ink-soft) !important;
        }
        html[data-theme="dark"] .apexcharts-gridline {
            stroke: #262c37 !important;
        }
        html[data-theme="dark"] .apexcharts-tooltip {
            background: #20252f !important;
            border-color: #343c4b !important;
            color: #eceff4 !important;
        }
        html[data-theme="dark"] .apexcharts-tooltip-title {
            background: #191d25 !important;
            border-bottom-color: #262c37 !important;
            color: #eceff4 !important;
        }
        /* Fix inline white/slate backgrounds and text on yellow/primary buttons */
        html[data-theme="dark"] .container-fluid[style*="background-color: #f8fafc"],
        html[data-theme="dark"] .container-fluid[style*="background: #f8fafc"] {
            background: var(--cv-bg) !important;
            background-color: var(--cv-bg) !important;
        }
        html[data-theme="dark"] [style*="background: #fff"],
        html[data-theme="dark"] [style*="background:#fff"],
        html[data-theme="dark"] [style*="background: #f1f5f9"],
        html[data-theme="dark"] [style*="background: #f8fafc"],
        html[data-theme="dark"] [style*="background-color: #f8fafc"] {
            background: var(--cv-surface-muted) !important;
            background-color: var(--cv-surface-muted) !important;
            border-color: var(--cv-border-strong) !important;
            color: var(--cv-ink) !important;
        }
        html[data-theme="dark"] [style*="background: var(--cv-yellow)"],
        html[data-theme="dark"] .cv-arrow-btn,
        html[data-theme="dark"] .sn-page-btn.active,
        html[data-theme="dark"] .td-page-btn.active {
            background: var(--cv-yellow) !important;
            color: #14171d !important;
            border-color: #d4a72c !important;
        }
        html[data-theme="dark"] [style*="background: var(--cv-yellow)"] i,
        html[data-theme="dark"] .cv-arrow-btn i {
            color: #14171d !important;
        }
        html[data-theme="dark"] button[type="submit"][style*="background: var(--cv-ink)"],
        html[data-theme="dark"] #manualSave,
        html[data-theme="dark"] .admin-topbar div[style*="background: var(--cv-ink)"] {
            background: var(--cv-yellow) !important;
            color: #14171d !important;
            border-color: #d4a72c !important;
        }
        html[data-theme="dark"] #floatingActionBar > div {
            background: #20252f !important;
            border: 1px solid #343c4b !important;
            color: #eceff4 !important;
            box-shadow: 0 12px 32px rgba(0, 0, 0, 0.55) !important;
        }
        html[data-theme="dark"] #floatingActionBar span,
        html[data-theme="dark"] #floatingActionBar button[onclick="deselectAll()"] {
            color: #c5ccd6 !important;
        }
        html[data-theme="dark"] #floatingActionBar #countSelectedFloat {
            color: var(--cv-yellow-ink) !important;
        }
        html[data-theme="dark"] .sm-capacity-pill,
        html[data-theme="dark"] .badge[style*="background: var(--cv-ink)"] {
            background: var(--cv-yellow-soft) !important;
            color: var(--cv-yellow-ink) !important;
            border: 1px solid rgba(229, 185, 58, 0.3) !important;
        }
        /* Bracket page dark mode controls */
        html[data-theme="dark"] .search-box-season {
            background: var(--cv-surface-muted) !important;
            border-color: var(--cv-border-strong) !important;
        }
        html[data-theme="dark"] .search-box-season:focus-within {
            background: var(--cv-shell) !important;
            border-color: var(--cv-yellow) !important;
        }
        html[data-theme="dark"] .search-box-season input {
            background: transparent !important;
            color: var(--cv-ink) !important;
        }
        html[data-theme="dark"] .search-box-season i {
            color: var(--cv-muted) !important;
        }
        html[data-theme="dark"] .btn-outline-warning {
            background: rgba(229, 185, 58, 0.12) !important;
            border-color: rgba(229, 185, 58, 0.38) !important;
            color: var(--cv-yellow-ink) !important;
        }
        html[data-theme="dark"] .btn-outline-warning:hover {
            background: var(--cv-yellow) !important;
            border-color: var(--cv-yellow) !important;
            color: #14171d !important;
        }
        html[data-theme="dark"] .btn-outline-danger {
            background: rgba(248, 113, 113, 0.12) !important;
            border-color: rgba(248, 113, 113, 0.38) !important;
            color: #fca5a5 !important;
        }
        html[data-theme="dark"] .btn-outline-danger:hover {
            background: #dc2626 !important;
            border-color: #dc2626 !important;
            color: #ffffff !important;
        }
        html[data-theme="dark"] .btn-warning,
        html[data-theme="dark"] .round-filter-btn.active {
            background: var(--cv-yellow) !important;
            border-color: #d4a72c !important;
            color: #14171d !important;
        }
        html[data-theme="dark"] .btn-warning i,
        html[data-theme="dark"] .round-filter-btn.active i {
            color: #14171d !important;
        }
        /* Keep bracket canvas respecting its own Light/Dark switch */
        html[data-theme="dark"] #bracketCardContainer.theme-light {
            background-color: #f8fafc !important;
            border-color: #e2e8f0 !important;
            color: #1e293b !important;
        }
        html[data-theme="dark"] #bracketCardContainer.theme-light .round-headers-bar {
            background-color: #ffffff !important;
            border-bottom-color: #e2e8f0 !important;
        }
        /* Bootstrap subtle badges contrast in Dark Mode */
        html[data-theme="dark"] .bg-secondary-subtle {
            background-color: rgba(148, 163, 184, 0.16) !important;
            color: #cbd5e1 !important;
            border-color: rgba(148, 163, 184, 0.25) !important;
        }
        html[data-theme="dark"] .bg-warning-subtle {
            background-color: rgba(229, 185, 58, 0.16) !important;
            color: var(--cv-yellow-ink) !important;
            border-color: rgba(229, 185, 58, 0.3) !important;
        }
        html[data-theme="dark"] .bg-success-subtle {
            background-color: rgba(52, 211, 153, 0.15) !important;
            color: #6ee7b7 !important;
            border-color: rgba(52, 211, 153, 0.28) !important;
        }
        html[data-theme="dark"] .bg-danger-subtle {
            background-color: rgba(248, 113, 113, 0.15) !important;
            color: #fca5a5 !important;
            border-color: rgba(248, 113, 113, 0.28) !important;
        }
        /* Manage Admins page dark mode */
        html[data-theme="dark"] .admin-stat-card,
        html[data-theme="dark"] .admin-main-card {
            background: var(--cv-surface) !important;
            border-color: var(--cv-border) !important;
            color: var(--cv-ink) !important;
        }
        html[data-theme="dark"] .stat-details strong,
        html[data-theme="dark"] .admin-name-title,
        html[data-theme="dark"] .access-count-label,
        html[data-theme="dark"] .activity-cell strong {
            color: var(--cv-ink) !important;
        }
        html[data-theme="dark"] .stat-details span,
        html[data-theme="dark"] .admin-subtext,
        html[data-theme="dark"] .activity-cell span {
            color: var(--cv-muted) !important;
        }
        html[data-theme="dark"] .stat-icon-wrapper.gray {
            background: var(--cv-surface-muted) !important;
            color: var(--cv-ink-soft) !important;
        }
        html[data-theme="dark"] .stat-icon-wrapper.green,
        html[data-theme="dark"] .live-status-pill,
        html[data-theme="dark"] .status-pill.online {
            background: rgba(52, 211, 153, 0.14) !important;
            color: #6ee7b7 !important;
            border-color: rgba(52, 211, 153, 0.28) !important;
        }
        html[data-theme="dark"] .stat-icon-wrapper.blue {
            background: rgba(59, 130, 246, 0.14) !important;
            color: #93c5fd !important;
        }
        html[data-theme="dark"] .stat-icon-wrapper.orange {
            background: rgba(229, 185, 58, 0.14) !important;
            color: var(--cv-yellow-ink) !important;
        }
        html[data-theme="dark"] .admin-toolbar {
            background: var(--cv-surface) !important;
            border-bottom-color: var(--cv-border) !important;
        }
        html[data-theme="dark"] .admin-search-box input {
            background: var(--cv-surface-muted) !important;
            border-color: var(--cv-border-strong) !important;
            color: var(--cv-ink) !important;
        }
        html[data-theme="dark"] .admin-filter-chip {
            background: var(--cv-surface-muted) !important;
            border-color: var(--cv-border) !important;
            color: var(--cv-ink-soft) !important;
        }
        html[data-theme="dark"] .admin-filter-chip:hover {
            background: #282f3c !important;
            color: var(--cv-ink) !important;
        }
        html[data-theme="dark"] .admin-filter-chip.active {
            background: var(--cv-yellow) !important;
            border-color: #d4a72c !important;
            color: #14171d !important;
        }
        html[data-theme="dark"] .admin-filter-chip.active .chip-count {
            background: rgba(20, 23, 29, 0.16) !important;
            color: #14171d !important;
        }
        html[data-theme="dark"] .chip-count {
            background: rgba(255, 255, 255, 0.08) !important;
            color: var(--cv-ink-soft) !important;
        }
        html[data-theme="dark"] .admin-data-table th {
            background: rgba(229, 185, 58, 0.09) !important;
            color: var(--cv-yellow-ink) !important;
            border-bottom-color: rgba(229, 185, 58, 0.22) !important;
        }
        html[data-theme="dark"] .admin-data-table td {
            border-bottom-color: var(--cv-border) !important;
            color: var(--cv-ink) !important;
        }
        html[data-theme="dark"] .admin-data-table tbody tr:hover {
            background: rgba(255, 255, 255, 0.025) !important;
        }
        html[data-theme="dark"] .status-pill.offline {
            background: var(--cv-surface-muted) !important;
            color: var(--cv-muted) !important;
            border-color: var(--cv-border-strong) !important;
        }
        html[data-theme="dark"] .access-meter {
            background: #272e3b !important;
        }
        html[data-theme="dark"] .btn-manage-perms {
            background: rgba(229, 185, 58, 0.12) !important;
            border-color: rgba(229, 185, 58, 0.3) !important;
            color: var(--cv-yellow-ink) !important;
        }
        html[data-theme="dark"] .btn-manage-perms:hover {
            background: var(--cv-yellow) !important;
            color: #14171d !important;
        }
        html[data-theme="dark"] .admin-action-tools .btn,
        html[data-theme="dark"] .btn-table-dots {
            background: var(--cv-surface-muted) !important;
            border: 1px solid var(--cv-border-strong) !important;
            color: var(--cv-ink-soft) !important;
        }
        html[data-theme="dark"] .btn-table-dots:hover {
            background: #2a3140 !important;
            color: var(--cv-ink) !important;
        }
        html[data-theme="dark"] .cv-trend-pill.positive {
            background: rgba(52, 211, 153, 0.14) !important;
            color: #6ee7b7 !important;
        }
        html[data-theme="dark"] .cv-status-pill.ongoing {
            background: rgba(34, 184, 207, 0.16) !important;
            color: #67e8f9 !important;
        }
        html[data-theme="dark"] .cv-status-pill.paid {
            background: rgba(52, 211, 153, 0.14) !important;
            color: #6ee7b7 !important;
        }
        html[data-theme="dark"] .cv-preset-btn.active {
            background: rgba(229, 185, 58, 0.16) !important;
            border-color: rgba(229, 185, 58, 0.35) !important;
            color: var(--cv-yellow-ink) !important;
        }
        html[data-theme="dark"] .cv-kpi:hover {
            border-color: var(--cv-border-strong) !important;
        }

        html, body {
            font-family: var(--cv-font);
            background-color: var(--cv-bg);
            color: var(--cv-ink);
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }

        /* Tabular numerals helper for KPIs & tables */
        .tabular-nums {
            font-variant-numeric: tabular-nums;
        }

        /* Skip to main content link (Accessibility) */
        .skip-link {
            position: fixed;
            top: -100px;
            left: 16px;
            z-index: 2000;
            background: var(--cv-ink);
            color: #ffffff;
            padding: 10px 18px;
            border-radius: 10px;
            font-weight: 700;
            font-size: 0.875rem;
            text-decoration: none;
            box-shadow: var(--cv-shadow-md);
            transition: top 0.15s ease;
        }
        .skip-link:focus {
            top: 12px;
            color: #ffffff;
            outline: 3px solid var(--cv-yellow);
            outline-offset: 2px;
        }

        /* Accessible Focus Visible Ring */
        :is(a, button, input, select, textarea, [tabindex]):focus-visible {
            outline: 2px solid var(--cv-ink) !important;
            outline-offset: 2px !important;
            box-shadow: 0 0 0 4px rgba(250, 204, 21, 0.45) !important;
        }

        /* Reduced motion support */
        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                animation-duration: 0.01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: 0.01ms !important;
                scroll-behavior: auto !important;
            }
        }

        /* ----------------------------------------
           Desktop Sidebar (Convertex Light Style)
           ---------------------------------------- */
        .sidebar {
            display: none !important;
        }

        @media (min-width: 992px) {
            .sidebar {
                width: var(--cv-sidebar-w);
                height: 100vh !important;
                height: 100dvh !important;
                position: fixed !important;
                top: 0;
                left: 0;
                bottom: 0;
                background: var(--cv-shell);
                color: var(--cv-ink);
                z-index: 1000;
                display: flex !important;
                flex-direction: column !important;
                overflow: visible !important;
                box-sizing: border-box;
                border-right: 1px solid var(--cv-border);
                transition: width 0.25s cubic-bezier(0.4, 0, 0.2, 1);
            }
        }

        .sidebar-header {
            flex: 0 0 auto;
            height: var(--cv-topbar-h);
            padding: 0 18px;
            display: flex;
            align-items: center;
            border-bottom: 1px solid var(--cv-border);
            box-sizing: border-box;
        }

        .sidebar-brand {
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            color: var(--cv-ink);
            font-weight: 800;
            font-size: 1.12rem;
            letter-spacing: -0.02em;
            white-space: nowrap;
            overflow: hidden;
        }
        .sidebar-brand:hover {
            color: var(--cv-ink);
        }

        .brand-icon {
            width: 38px;
            height: 38px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            border-radius: 10px;
            overflow: hidden;
        }

        .brand-icon img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            display: block;
        }

        .brand-badge {
            font-size: 0.62rem;
            font-weight: 700;
            letter-spacing: 0.06em;
            color: var(--cv-yellow-ink);
            background: var(--cv-yellow-soft);
            padding: 2px 6px;
            border-radius: 6px;
            text-transform: uppercase;
        }

        .sidebar-nav {
            flex: 1 1 0;
            min-height: 0;
            display: flex;
            flex-direction: column;
            flex-wrap: nowrap !important;
            overflow-y: auto;
            overflow-x: hidden;
            padding: 16px 12px;
            scrollbar-width: thin;
            scrollbar-color: #cbd5e1 transparent;
        }
        .sidebar-nav > * {
            flex-shrink: 0;
        }
        .sidebar-nav::-webkit-scrollbar {
            width: 4px;
        }
        .sidebar-nav::-webkit-scrollbar-thumb {
            background: #d5dce5;
            border-radius: 20px;
        }

        .nav-section-label {
            font-size: 0.68rem;
            font-weight: 700;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            color: var(--cv-muted);
            padding: 10px 12px 6px 12px;
            margin: 4px 0 2px 0;
            white-space: nowrap;
        }
        .nav-section-label:first-child {
            margin-top: 0;
            padding-top: 2px;
        }

        .sidebar-nav .nav-link,
        .mobile-nav .nav-link {
            flex: 0 0 auto;
            color: var(--cv-ink-soft);
            padding: 9px 12px;
            margin-bottom: 3px;
            font-weight: 500;
            font-size: 0.875rem;
            border-radius: 12px;
            display: flex;
            align-items: center;
            gap: 11px;
            text-decoration: none;
            white-space: nowrap;
            overflow: hidden;
            border: 1px solid transparent;
            transition: background-color 0.18s ease, color 0.18s ease, border-color 0.18s ease;
        }

        .sidebar-nav .nav-link i,
        .mobile-nav .nav-link i {
            font-size: 1.05rem;
            width: 22px;
            text-align: center;
            flex-shrink: 0;
            color: var(--cv-muted);
            transition: color 0.18s ease;
        }

        .sidebar-nav .nav-link:hover,
        .mobile-nav .nav-link:hover {
            color: var(--cv-ink);
            background: var(--cv-surface-muted);
        }
        .sidebar-nav .nav-link:hover i,
        .mobile-nav .nav-link:hover i {
            color: var(--cv-ink);
        }

        /* Convertex signature soft-yellow gradient active pill */
        .sidebar-nav .nav-link.active,
        .mobile-nav .nav-link.active {
            color: var(--cv-ink) !important;
            font-weight: 700;
            background: #ffffff !important;
            border-color: var(--cv-border) !important;
            box-shadow: 0 1px 3px rgba(29, 30, 44, 0.06);
        }
        .sidebar-nav .nav-link.active i,
        .mobile-nav .nav-link.active i {
            color: var(--cv-ink) !important;
        }

        .sidebar-nav .nav-link.backup-link,
        .mobile-nav .nav-link.backup-link {
            color: var(--cv-danger) !important;
        }
        .sidebar-nav .nav-link.backup-link i,
        .mobile-nav .nav-link.backup-link i {
            color: var(--cv-danger) !important;
        }
        .sidebar-nav .nav-link.backup-link:hover,
        .mobile-nav .nav-link.backup-link:hover {
            background: var(--cv-danger-soft) !important;
            border-color: #fecaca !important;
        }

        /* Sidebar Footer */
        .sidebar-footer {
            flex: 0 0 auto;
            width: 100%;
            background: var(--cv-surface);
            padding: 12px;
            border-top: 1px solid var(--cv-border);
            box-sizing: border-box;
        }

        .sidebar-user-card {
            min-width: 0;
            background: #ebeff4;
            border: 1px solid var(--cv-border);
            border-radius: 12px;
            padding: 8px 10px;
        }

        .sidebar-footer .nav-link-logout {
            color: var(--cv-danger) !important;
            background: var(--cv-danger-soft);
            border: 1px solid #fecaca;
            padding: 9px 12px;
            border-radius: 12px;
            font-weight: 700;
            font-size: 0.85rem;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            text-decoration: none;
            width: 100%;
            box-sizing: border-box;
            transition: background-color 0.18s ease, color 0.18s ease, border-color 0.18s ease;
        }
        .sidebar-footer .nav-link-logout:hover {
            color: #ffffff !important;
            background: var(--cv-danger) !important;
            border-color: var(--cv-danger) !important;
        }

        /* Floating Sidebar Collapse Toggle */
        #toggleSidebar {
            position: absolute;
            right: -13px;
            top: 22px;
            width: 26px;
            height: 26px;
            z-index: 1050;
            padding: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--cv-surface);
            color: var(--cv-ink);
            border: 1px solid var(--cv-border-strong);
            border-radius: 50%;
            cursor: pointer;
            box-shadow: var(--cv-shadow-sm);
            transition: background-color 0.18s ease, transform 0.18s ease;
        }
        #toggleSidebar:hover {
            background: var(--cv-yellow-soft);
            border-color: #eab308;
        }
        #toggleIcon {
            transition: transform 0.22s ease;
            display: inline-block;
        }
        body.sidebar-collapsed #toggleIcon {
            transform: rotate(180deg);
        }

        /* ----------------------------------------
           Topbar (Convertex Clean Light Header)
           ---------------------------------------- */
        .admin-topbar {
            display: none;
        }

        @media (min-width: 992px) {
            .admin-topbar {
                display: flex;
                align-items: center;
                justify-content: flex-end;
                gap: 16px;
                height: var(--cv-topbar-h);
                padding: 0 28px;
                margin-left: var(--cv-sidebar-w);
                background: var(--cv-shell);
                border-bottom: 1px solid var(--cv-border);
                position: sticky;
                top: 0;
                z-index: 900;
                transition: margin-left 0.25s cubic-bezier(0.4, 0, 0.2, 1);
            }
        }

        .topbar-search {
            position: relative;
            width: 100%;
            max-width: 380px;
        }
        .topbar-search i {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--cv-muted);
            font-size: 0.9rem;
            pointer-events: none;
        }
        .topbar-search input {
            width: 100%;
            height: 40px;
            padding: 0 56px 0 38px;
            border-radius: 12px;
            border: 1px solid var(--cv-border);
            background: var(--cv-surface-muted);
            color: var(--cv-ink);
            font-size: 0.85rem;
            font-weight: 500;
            transition: background-color 0.18s ease, border-color 0.18s ease;
        }
        .topbar-search input::placeholder {
            color: #64748b;
        }
        .topbar-search input:focus {
            background: #ffffff;
            border-color: var(--cv-ink);
            outline: none;
        }
        .topbar-kbd {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 0.68rem;
            font-weight: 700;
            color: var(--cv-muted);
            background: #ffffff;
            border: 1px solid var(--cv-border);
            border-radius: 6px;
            padding: 2px 6px;
            pointer-events: none;
        }

        .topbar-icon-btn {
            width: 38px;
            height: 38px;
            border-radius: 11px;
            border: 1px solid var(--cv-border);
            background: #ffffff;
            color: var(--cv-ink-soft);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            transition: background-color 0.18s ease, border-color 0.18s ease, color 0.18s ease;
        }
        .topbar-icon-btn:hover {
            background: var(--cv-surface-muted);
            border-color: var(--cv-border-strong);
            color: var(--cv-ink);
        }

        /* ----------------------------------------
           Main Content Area
           ---------------------------------------- */
        .main-content {
            margin-left: var(--cv-sidebar-w);
            padding: 24px 28px 36px 28px;
            min-height: calc(100vh - var(--cv-topbar-h));
            background-color: var(--cv-bg);
            transition: margin-left 0.25s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .card-custom {
            background: var(--cv-surface);
            border: 1px solid var(--cv-border);
            border-radius: var(--cv-radius);
            padding: 24px;
            box-shadow: var(--cv-shadow-sm);
        }

        /* Mobile Header & Light Drawer */
        .navbar-mobile {
            background: var(--cv-surface);
            padding: 12px 16px;
            border-bottom: 1px solid var(--cv-border);
        }
        .offcanvas.admin-offcanvas {
            background: var(--cv-surface) !important;
            color: var(--cv-ink) !important;
            border-right: 1px solid var(--cv-border) !important;
        }

        /* Desktop Collapsed Sidebar State */
        @media (min-width: 992px) {
            body.sidebar-collapsed .sidebar {
                width: var(--cv-sidebar-collapsed-w);
            }
            body.sidebar-collapsed .sidebar-header {
                justify-content: center;
                padding: 0;
            }
            body.sidebar-collapsed .sidebar-brand-text {
                display: none !important;
            }
            body.sidebar-collapsed .nav-section-label {
                display: none !important;
            }
            body.sidebar-collapsed .sidebar-nav .nav-link {
                padding: 10px 0 !important;
                justify-content: center !important;
                gap: 0;
            }
            body.sidebar-collapsed .sidebar-nav .nav-link span {
                display: none !important;
            }
            body.sidebar-collapsed .sidebar-user-card {
                display: none !important;
            }
            body.sidebar-collapsed .sidebar-footer .nav-link-logout {
                padding: 10px 0 !important;
            }
            body.sidebar-collapsed .sidebar-footer .nav-link-logout span {
                display: none !important;
            }
            body.sidebar-collapsed .admin-topbar {
                margin-left: var(--cv-sidebar-collapsed-w);
            }
            body.sidebar-collapsed .main-content {
                margin-left: var(--cv-sidebar-collapsed-w);
            }
        }

        /* Tablet */
        @media (min-width: 992px) and (max-width: 1199.98px) {
            :root {
                --cv-sidebar-w: 236px;
            }
            .main-content {
                padding: 20px;
            }
            .admin-topbar {
                padding: 0 20px;
            }
        }

        /* Mobile & Small Tablets */
        @media (max-width: 991.98px) {
            .main-content {
                margin-left: 0 !important;
                padding: 16px;
                min-height: calc(100vh - 60px);
            }
        }
        @media (max-width: 575.98px) {
            .main-content {
                padding: 12px;
            }
        }

        /* High-contrast utility overrides inside admin */
        .text-muted {
            color: var(--cv-muted) !important;
        }
    </style>
</head>

<body>
    <a href="#main-content" class="skip-link">Loncat ke konten utama</a>

    <script>
        if (localStorage.getItem('sidebar-collapsed') === 'true') {
            document.body.classList.add('sidebar-collapsed');
        }
        function syncThemeIcons() {
            const isDark = document.documentElement.getAttribute('data-theme') === 'dark';
            document.querySelectorAll('.theme-toggle-icon').forEach(icon => {
                icon.className = isDark
                    ? 'bi bi-sun theme-toggle-icon'
                    : 'bi bi-moon-stars theme-toggle-icon';
            });
        }
        function toggleAdminTheme() {
            const isDark = document.documentElement.getAttribute('data-theme') === 'dark';
            if (isDark) {
                document.documentElement.removeAttribute('data-theme');
                try { localStorage.setItem('ymd_admin_theme', 'light'); } catch (e) {}
            } else {
                document.documentElement.setAttribute('data-theme', 'dark');
                try { localStorage.setItem('ymd_admin_theme', 'dark'); } catch (e) {}
            }
            syncThemeIcons();
        }
        document.addEventListener('DOMContentLoaded', syncThemeIcons);
    </script>

    {{-- Mobile Header --}}
    <header class="navbar navbar-mobile d-lg-none sticky-top">
        <div class="container-fluid p-0">
            <a href="{{ route('admin.dashboard.home') }}" class="d-flex align-items-center gap-2 text-decoration-none">
                <span class="brand-icon" aria-hidden="true">
                    <img src="{{ asset('images/logo-yomuda.png') }}" alt="">
                </span>
                <span class="fw-bold m-0" style="font-size: 1.05rem; color: var(--cv-ink); letter-spacing: -0.02em;">
                    YOMUDA
                </span>
            </a>
            <div class="d-flex align-items-center gap-2">
                <button type="button" class="btn border-0 p-1 topbar-icon-btn" onclick="toggleAdminTheme()" aria-label="Ganti tema terang atau gelap" title="Ganti tema">
                    <i class="bi bi-moon-stars theme-toggle-icon" aria-hidden="true"></i>
                </button>
                <button class="btn border-0 p-1 topbar-icon-btn" type="button" data-bs-toggle="offcanvas" data-bs-target="#sidebarMobile" aria-controls="sidebarMobile" aria-label="Buka menu navigasi">
                    <i class="bi bi-list fs-4"></i>
                </button>
            </div>
        </div>
    </header>

    {{-- Desktop Sidebar --}}
    <aside class="sidebar d-none d-lg-flex" aria-label="Sidebar Admin">
        <button type="button" id="toggleSidebar" title="Ciutkan atau lebarkan sidebar" aria-label="Ciutkan atau lebarkan sidebar" aria-expanded="true">
            <i class="bi bi-chevron-left" id="toggleIcon" style="font-size: 0.72rem;" aria-hidden="true"></i>
        </button>

        <div class="sidebar-header">
            <a href="{{ route('admin.dashboard.home') }}" class="sidebar-brand" aria-label="Yomuda Admin Dashboard">
                <span class="brand-icon" aria-hidden="true">
                    <img src="{{ asset('images/logo-yomuda.png') }}" alt="">
                </span>
                <span class="sidebar-brand-text d-inline-flex align-items-center gap-2">
                    <span>YOMUDA</span>
                </span>
            </a>
        </div>

        <nav class="sidebar-nav nav flex-column" aria-label="Menu utama admin">
            <div class="nav-section-label">Utama</div>

            <a href="{{ route('admin.dashboard.home') }}"
               class="nav-link {{ request()->routeIs('admin.dashboard.home') ? 'active' : '' }}"
               @if(request()->routeIs('admin.dashboard.home')) aria-current="page" @endif
               title="Dashboard"
               data-nav-label="dashboard overview home ringkasan">
                <i class="bi bi-grid-1x2" aria-hidden="true"></i> <span>Dashboard</span>
            </a>

            @if(Auth::check() && Auth::user()->hasPermission('seasons'))
            <a href="{{ route('admin.seasons') }}"
               class="nav-link {{ request()->routeIs('admin.seasons*') || request()->routeIs('admin.dashboard') || request()->routeIs('admin.season.*') || request()->routeIs('admin.solo.*') ? 'active' : '' }}"
               @if(request()->routeIs('admin.seasons*') || request()->routeIs('admin.dashboard') || request()->routeIs('admin.season.*') || request()->routeIs('admin.solo.*')) aria-current="page" @endif
               title="Daftar Season"
               data-nav-label="daftar season turnamen bracket sertifikat">
                <i class="bi bi-trophy" aria-hidden="true"></i> <span>Daftar Season</span>
            </a>
            @endif

            @if(Auth::check() && Auth::user()->hasPermission('teams'))
            <a href="{{ route('admin.teams') }}"
               class="nav-link {{ request()->routeIs('admin.teams*') ? 'active' : '' }}"
               @if(request()->routeIs('admin.teams*')) aria-current="page" @endif
               title="Daftar Team"
               data-nav-label="daftar team tim peserta">
                <i class="bi bi-people" aria-hidden="true"></i> <span>Daftar Team</span>
            </a>
            @endif

            @if(Auth::check() && Auth::user()->hasPermission('payments'))
            <a href="{{ route('admin.manual-payment') }}"
               class="nav-link {{ request()->routeIs('admin.manual-payment*') ? 'active' : '' }}"
               @if(request()->routeIs('admin.manual-payment*')) aria-current="page" @endif
               title="Pembayaran Manual"
               data-nav-label="pembayaran manual qris verifikasi">
                <i class="bi bi-qr-code-scan" aria-hidden="true"></i> <span>Pembayaran</span>
            </a>
            @endif

            @if(Auth::check() && (Auth::user()->hasPermission('notes') || Auth::user()->hasPermission('faqs') || Auth::user()->hasPermission('activity_log')))
            <div class="nav-section-label">Operasional</div>
            @endif

            @if(Auth::check() && Auth::user()->hasPermission('notes'))
            <a href="{{ route('admin.notes.index') }}"
               class="nav-link {{ request()->routeIs('admin.notes.*') ? 'active' : '' }}"
               @if(request()->routeIs('admin.notes.*')) aria-current="page" @endif
               title="Catatan Admin"
               data-nav-label="catatan admin notes">
                <i class="bi bi-sticky" aria-hidden="true"></i> <span>Catatan Admin</span>
            </a>
            @endif

            @if(Auth::check() && Auth::user()->hasPermission('faqs'))
            <a href="{{ route('admin.faqs.index') }}"
               class="nav-link {{ request()->routeIs('admin.faqs.*') ? 'active' : '' }}"
               @if(request()->routeIs('admin.faqs.*')) aria-current="page" @endif
               title="Kelola FAQ"
               data-nav-label="kelola faq pertanyaan">
                <i class="bi bi-question-circle" aria-hidden="true"></i> <span>Kelola FAQ</span>
            </a>
            @endif

            @if(Auth::check() && Auth::user()->hasPermission('activity_log'))
            <a href="{{ route('admin.activity-log') }}"
               class="nav-link {{ request()->routeIs('admin.activity-log') ? 'active' : '' }}"
               @if(request()->routeIs('admin.activity-log')) aria-current="page" @endif
               title="Log Aktivitas"
               data-nav-label="log aktivitas riwayat">
                <i class="bi bi-clock-history" aria-hidden="true"></i> <span>Log Aktivitas</span>
            </a>
            @endif

            @if(Auth::check() && (Auth::user()->hasPermission('settings') || Auth::user()->hasPermission('gateway_notifications') || Auth::user()->hasPermission('manage') || Auth::user()->hasPermission('laravel_logs') || Auth::user()->hasPermission('storage') || Auth::user()->hasPermission('backup')))
            <div class="nav-section-label">Sistem</div>
            @endif

            @if(Auth::check() && Auth::user()->hasPermission('settings'))
            <a href="{{ route('admin.settings') }}"
               class="nav-link {{ request()->routeIs('admin.settings') ? 'active' : '' }}"
               @if(request()->routeIs('admin.settings')) aria-current="page" @endif
               title="Pengaturan"
               data-nav-label="pengaturan sistem settings ipaymu tripay whatsapp">
                <i class="bi bi-gear" aria-hidden="true"></i> <span>Pengaturan</span>
            </a>
            @endif

            @if(Auth::check() && Auth::user()->hasPermission('gateway_notifications'))
            <a href="{{ route('admin.settings.gateway_notifications') }}"
               class="nav-link {{ request()->routeIs('admin.settings.gateway_notifications') ? 'active' : '' }}"
               @if(request()->routeIs('admin.settings.gateway_notifications')) aria-current="page" @endif
               title="Notifikasi Gateway"
               data-nav-label="notifikasi gateway webhook log">
                <i class="bi bi-bell" aria-hidden="true"></i> <span>Notifikasi Gateway</span>
            </a>
            @endif

            @if(Auth::check() && Auth::user()->hasPermission('manage'))
            <a href="{{ route('admin.manage') }}"
               class="nav-link {{ request()->routeIs('admin.manage*') ? 'active' : '' }}"
               @if(request()->routeIs('admin.manage*')) aria-current="page" @endif
               title="Kelola Admin"
               data-nav-label="kelola admin staff izin">
                <i class="bi bi-person-gear" aria-hidden="true"></i> <span>Kelola Admin</span>
            </a>
            @endif

            @if(Auth::check() && Auth::user()->hasPermission('laravel_logs'))
            <a href="{{ route('admin.system-logs') }}"
               class="nav-link {{ request()->routeIs('admin.system-logs') ? 'active' : '' }}"
               @if(request()->routeIs('admin.system-logs')) aria-current="page" @endif
               title="Log Laravel"
               data-nav-label="log laravel error sistem">
                <i class="bi bi-file-earmark-text" aria-hidden="true"></i> <span>Log Laravel</span>
            </a>
            @endif

            @if(Auth::check() && Auth::user()->hasPermission('storage'))
            <a href="{{ route('admin.storage') }}"
               class="nav-link {{ request()->routeIs('admin.storage*') ? 'active' : '' }}"
               @if(request()->routeIs('admin.storage*')) aria-current="page" @endif
               title="Kelola Penyimpanan"
               data-nav-label="kelola penyimpanan storage file">
                <i class="bi bi-hdd-network" aria-hidden="true"></i> <span>Penyimpanan</span>
            </a>
            @endif

            @if(Auth::check() && Auth::user()->hasPermission('backup'))
            <a href="{{ route('admin.backup') }}"
               class="nav-link backup-link {{ request()->routeIs('admin.backup') ? 'active' : '' }}"
               @if(request()->routeIs('admin.backup')) aria-current="page" @endif
               title="Backup Database"
               data-nav-label="backup database sql">
                <i class="bi bi-database-down" aria-hidden="true"></i> <span>Backup Database</span>
            </a>
            @endif
        </nav>

        <div class="sidebar-footer">
            @if(Auth::check())
            <div class="sidebar-user-card d-flex align-items-center gap-2 mb-2">
                <div class="position-relative flex-shrink-0">
                    @if(Auth::user()->avatar)
                        <img src="{{ Auth::user()->avatar }}" alt="Foto profil {{ Auth::user()->name }}" class="rounded-circle border" style="width: 34px; height: 34px; object-fit: cover; border-color: var(--cv-border-strong) !important;">
                    @else
                        <div class="rounded-circle fw-bold d-flex align-items-center justify-content-center" style="width: 34px; height: 34px; font-size: 0.85rem; background: var(--cv-yellow-soft); color: var(--cv-yellow-ink);" aria-hidden="true">
                            {{ strtoupper(substr(Auth::user()->name ?? 'A', 0, 1)) }}
                        </div>
                    @endif
                </div>
                <div class="min-w-0 flex-grow-1 text-truncate">
                    <div class="fw-bold small text-truncate d-flex align-items-center gap-1" style="font-size: 0.82rem; color: var(--cv-ink);" title="{{ Auth::user()->name }}">
                        <span class="text-truncate">{{ Auth::user()->name }}</span>
                    </div>
                    <div class="text-truncate" style="font-size: 0.7rem; color: var(--cv-muted);" title="{{ Auth::user()->email ?? ('@' . Auth::user()->username) }}">
                        {{ Auth::user()->email ?? ('@' . Auth::user()->username) }}
                    </div>
                </div>
            </div>
            @endif

            <a href="{{ route('admin.logout') }}" class="nav-link-logout" title="Keluar dari panel admin">
                <i class="bi bi-box-arrow-right" aria-hidden="true"></i> <span>Keluar</span>
            </a>
        </div>
    </aside>

    {{-- Desktop Topbar --}}
    <header class="admin-topbar">
        <div class="d-flex align-items-center gap-2">
            <button type="button" class="topbar-icon-btn" onclick="toggleAdminTheme()" title="Ganti tema (Terang / Gelap)" aria-label="Ganti tema terang atau gelap">
                <i class="bi bi-moon-stars theme-toggle-icon" aria-hidden="true"></i>
            </button>

            @if(Auth::check() && Auth::user()->hasPermission('gateway_notifications'))
            <a href="{{ route('admin.settings.gateway_notifications') }}" class="topbar-icon-btn" title="Notifikasi Gateway" aria-label="Buka Notifikasi Gateway">
                <i class="bi bi-bell" aria-hidden="true"></i>
            </a>
            @endif

            <a href="{{ route('home') }}" target="_blank" rel="noopener" class="topbar-icon-btn" title="Buka Website Publik" aria-label="Buka Website Publik di tab baru">
                <i class="bi bi-box-arrow-up-right" aria-hidden="true"></i>
            </a>

            @if(Auth::check())
            <div class="d-flex align-items-center gap-2 ps-2 ms-1" style="border-left: 1px solid var(--cv-border);">
                @if(Auth::user()->avatar)
                    <img src="{{ Auth::user()->avatar }}" alt="" class="rounded-circle border" style="width: 34px; height: 34px; object-fit: cover; border-color: var(--cv-border) !important;">
                @else
                    <div class="rounded-circle fw-bold d-flex align-items-center justify-content-center" style="width: 34px; height: 34px; font-size: 0.82rem; background: var(--cv-ink); color: #fef08a;" aria-hidden="true">
                        {{ strtoupper(substr(Auth::user()->name ?? 'A', 0, 1)) }}
                    </div>
                @endif
                <div class="d-none d-xxl-block lh-sm">
                    <div class="fw-bold" style="font-size: 0.82rem; color: var(--cv-ink);">{{ Auth::user()->name }}</div>
                    <div style="font-size: 0.7rem; color: var(--cv-muted);">{{ Auth::user()->role === 'superadmin' ? 'Super Admin' : 'Admin' }}</div>
                </div>
            </div>
            @endif
        </div>
    </header>

    {{-- Mobile Sidebar Drawer --}}
    <div class="offcanvas offcanvas-start admin-offcanvas" tabindex="-1" id="sidebarMobile" aria-labelledby="sidebarMobileLabel" style="width: 280px;">
        <div class="offcanvas-header p-3 px-4" style="border-bottom: 1px solid var(--cv-border);">
            <div class="d-flex align-items-center gap-2">
                <span class="brand-icon" aria-hidden="true">
                    <img src="{{ asset('images/logo-yomuda.png') }}" alt="">
                </span>
                <h2 class="offcanvas-title fw-bold m-0" id="sidebarMobileLabel" style="font-size: 1.05rem; color: var(--cv-ink);">YOMUDA</h2>
            </div>
            <button type="button" class="btn-close shadow-none" data-bs-dismiss="offcanvas" aria-label="Tutup menu navigasi"></button>
        </div>
        <div class="offcanvas-body p-3 d-flex flex-column h-100">
            <nav class="mobile-nav nav flex-column" style="flex: 1 1 auto; overflow-y: auto;" aria-label="Menu navigasi mobile">
                <div class="nav-section-label">Utama</div>

                <a href="{{ route('admin.dashboard.home') }}" class="nav-link {{ request()->routeIs('admin.dashboard.home') ? 'active' : '' }}" @if(request()->routeIs('admin.dashboard.home')) aria-current="page" @endif>
                    <i class="bi bi-grid-1x2" aria-hidden="true"></i> <span>Dashboard</span>
                </a>

                @if(Auth::check() && Auth::user()->hasPermission('seasons'))
                <a href="{{ route('admin.seasons') }}" class="nav-link {{ request()->routeIs('admin.seasons*') || request()->routeIs('admin.dashboard') || request()->routeIs('admin.season.*') || request()->routeIs('admin.solo.*') ? 'active' : '' }}">
                    <i class="bi bi-trophy" aria-hidden="true"></i> <span>Daftar Season</span>
                </a>
                @endif

                @if(Auth::check() && Auth::user()->hasPermission('teams'))
                <a href="{{ route('admin.teams') }}" class="nav-link {{ request()->routeIs('admin.teams') ? 'active' : '' }}">
                    <i class="bi bi-people" aria-hidden="true"></i> <span>Daftar Team</span>
                </a>
                @endif

                @if(Auth::check() && Auth::user()->hasPermission('payments'))
                <a href="{{ route('admin.manual-payment') }}" class="nav-link {{ request()->routeIs('admin.manual-payment') ? 'active' : '' }}">
                    <i class="bi bi-qr-code-scan" aria-hidden="true"></i> <span>Pembayaran</span>
                </a>
                @endif

                <div class="nav-section-label">Operasional</div>

                @if(Auth::check() && Auth::user()->hasPermission('notes'))
                <a href="{{ route('admin.notes.index') }}" class="nav-link {{ request()->routeIs('admin.notes.*') ? 'active' : '' }}">
                    <i class="bi bi-sticky" aria-hidden="true"></i> <span>Catatan Admin</span>
                </a>
                @endif

                @if(Auth::check() && Auth::user()->hasPermission('faqs'))
                <a href="{{ route('admin.faqs.index') }}" class="nav-link {{ request()->routeIs('admin.faqs.*') ? 'active' : '' }}">
                    <i class="bi bi-question-circle" aria-hidden="true"></i> <span>Kelola FAQ</span>
                </a>
                @endif

                @if(Auth::check() && Auth::user()->hasPermission('activity_log'))
                <a href="{{ route('admin.activity-log') }}" class="nav-link {{ request()->routeIs('admin.activity-log') ? 'active' : '' }}">
                    <i class="bi bi-clock-history" aria-hidden="true"></i> <span>Log Aktivitas</span>
                </a>
                @endif

                <div class="nav-section-label">Sistem</div>

                @if(Auth::check() && Auth::user()->hasPermission('settings'))
                <a href="{{ route('admin.settings') }}" class="nav-link {{ request()->routeIs('admin.settings') ? 'active' : '' }}">
                    <i class="bi bi-gear" aria-hidden="true"></i> <span>Pengaturan</span>
                </a>
                @endif

                @if(Auth::check() && Auth::user()->hasPermission('gateway_notifications'))
                <a href="{{ route('admin.settings.gateway_notifications') }}" class="nav-link {{ request()->routeIs('admin.settings.gateway_notifications') ? 'active' : '' }}">
                    <i class="bi bi-bell" aria-hidden="true"></i> <span>Notifikasi Gateway</span>
                </a>
                @endif

                @if(Auth::check() && Auth::user()->hasPermission('manage'))
                <a href="{{ route('admin.manage') }}" class="nav-link {{ request()->routeIs('admin.manage') ? 'active' : '' }}">
                    <i class="bi bi-person-gear" aria-hidden="true"></i> <span>Kelola Admin</span>
                </a>
                @endif

                @if(Auth::check() && Auth::user()->hasPermission('laravel_logs'))
                <a href="{{ route('admin.system-logs') }}" class="nav-link {{ request()->routeIs('admin.system-logs') ? 'active' : '' }}">
                    <i class="bi bi-file-earmark-text" aria-hidden="true"></i> <span>Log Laravel</span>
                </a>
                @endif

                @if(Auth::check() && Auth::user()->hasPermission('storage'))
                <a href="{{ route('admin.storage') }}" class="nav-link {{ request()->routeIs('admin.storage') ? 'active' : '' }}">
                    <i class="bi bi-hdd-network" aria-hidden="true"></i> <span>Penyimpanan</span>
                </a>
                @endif

                @if(Auth::check() && Auth::user()->hasPermission('backup'))
                <a href="{{ route('admin.backup') }}" class="nav-link backup-link {{ request()->routeIs('admin.backup') ? 'active' : '' }}">
                    <i class="bi bi-database-down" aria-hidden="true"></i> <span>Backup Database</span>
                </a>
                @endif
            </nav>

            <div class="mt-auto pt-3 w-100" style="border-top: 1px solid var(--cv-border);">
                @if(Auth::check())
                <div class="sidebar-user-card d-flex align-items-center gap-2 mb-2">
                    @if(Auth::user()->avatar)
                        <img src="{{ Auth::user()->avatar }}" alt="" class="rounded-circle border" style="width: 36px; height: 36px; object-fit: cover;">
                    @else
                        <div class="rounded-circle fw-bold d-flex align-items-center justify-content-center" style="width: 36px; height: 36px; font-size: 0.85rem; background: var(--cv-yellow-soft); color: var(--cv-yellow-ink);" aria-hidden="true">
                            {{ strtoupper(substr(Auth::user()->name ?? 'A', 0, 1)) }}
                        </div>
                    @endif
                    <div class="min-w-0 flex-grow-1 text-truncate">
                        <div class="fw-bold small text-truncate" style="color: var(--cv-ink);">{{ Auth::user()->name }}</div>
                        <div class="text-truncate" style="font-size: 0.7rem; color: var(--cv-muted);">{{ Auth::user()->email ?? ('@' . Auth::user()->username) }}</div>
                    </div>
                </div>
                @endif
                <a href="{{ route('admin.logout') }}" class="nav-link-logout" style="color: var(--cv-danger) !important; background: var(--cv-danger-soft); border: 1px solid #fecaca; padding: 10px 14px; border-radius: 12px; font-weight: 700; display: flex; align-items: center; justify-content: center; gap: 8px; text-decoration: none;">
                    <i class="bi bi-box-arrow-right" aria-hidden="true"></i> <span>Keluar</span>
                </a>
            </div>
        </div>
    </div>

    {{-- Main Page Content --}}
    <main id="main-content" class="main-content" tabindex="-1">
        @yield('content')
    </main>

    <script src="{{ asset('js/sweetalert2.all.min.js') }}"></script>
    <script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>

    {{-- Sidebar, Global Search (Cmd/Ctrl+K), Session Alerts & Live Payment Notifications --}}
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            // Session Notifications
            @if(session('success'))
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: "{{ session('success') }}",
                    toast: true,
                    position: 'top-end',
                    showConfirmButton: false,
                    timer: 4500,
                    timerProgressBar: true,
                    background: '#111827',
                    color: '#ffffff',
                    iconColor: '#22c55e'
                });
            @endif

            @if(session('error'))
                Swal.fire({
                    icon: 'error',
                    title: 'Perhatian!',
                    text: "{{ session('error') }}",
                    toast: true,
                    position: 'top-end',
                    showConfirmButton: false,
                    timer: 5500,
                    timerProgressBar: true,
                    background: '#111827',
                    color: '#ffffff',
                    iconColor: '#ef4444'
                });
            @endif

            @if(session('warning'))
                Swal.fire({
                    icon: 'warning',
                    title: 'Peringatan!',
                    text: "{{ session('warning') }}",
                    toast: true,
                    position: 'top-end',
                    showConfirmButton: false,
                    timer: 5000,
                    timerProgressBar: true,
                    background: '#111827',
                    color: '#ffffff',
                    iconColor: '#f59e0b'
                });
            @endif

            @if(session('info'))
                Swal.fire({
                    icon: 'info',
                    title: 'Informasi',
                    text: "{{ session('info') }}",
                    toast: true,
                    position: 'top-end',
                    showConfirmButton: false,
                    timer: 5000,
                    timerProgressBar: true,
                    background: '#111827',
                    color: '#ffffff',
                    iconColor: '#06b6d4'
                });
            @endif

            // Sidebar collapse toggle + aria-expanded sync
            const toggleBtn = document.getElementById('toggleSidebar');
            const toggleIcon = document.getElementById('toggleIcon');

            function syncSidebarAria() {
                const isCollapsed = document.body.classList.contains('sidebar-collapsed');
                if (toggleBtn) toggleBtn.setAttribute('aria-expanded', String(!isCollapsed));
                if (toggleIcon) {
                    toggleIcon.classList.toggle('bi-chevron-right', isCollapsed);
                    toggleIcon.classList.toggle('bi-chevron-left', !isCollapsed);
                }
            }
            syncSidebarAria();

            if (toggleBtn) {
                toggleBtn.addEventListener('click', function() {
                    const isCollapsed = document.body.classList.toggle('sidebar-collapsed');
                    localStorage.setItem('sidebar-collapsed', isCollapsed);
                    syncSidebarAria();
                });
            }

            // Accessible Global Quick Search (Cmd+K / Ctrl+K)
            const globalSearch = document.getElementById('adminGlobalSearch');
            const resultsBox = document.getElementById('globalSearchResults');
            const navLinks = Array.from(document.querySelectorAll('.sidebar-nav a.nav-link'));

            document.addEventListener('keydown', function(e) {
                if ((e.metaKey || e.ctrlKey) && e.key.toLowerCase() === 'k') {
                    e.preventDefault();
                    if (globalSearch) globalSearch.focus();
                } else if (e.key === 'Escape' && resultsBox) {
                    resultsBox.classList.add('d-none');
                }
            });

            if (globalSearch && resultsBox) {
                globalSearch.addEventListener('input', function() {
                    const q = this.value.trim().toLowerCase();
                    if (!q) {
                        resultsBox.classList.add('d-none');
                        resultsBox.innerHTML = '';
                        return;
                    }
                    const matches = navLinks.filter(link => {
                        const text = (link.textContent + ' ' + (link.dataset.navLabel || '')).toLowerCase();
                        return text.includes(q);
                    }).slice(0, 6);

                    if (matches.length === 0) {
                        resultsBox.innerHTML = `<div class="px-3 py-2 small" style="color: var(--cv-muted);">Tidak ada menu yang cocok untuk "${q}"</div>`;
                    } else {
                        resultsBox.innerHTML = matches.map(link => `
                            <a href="${link.href}" role="option" class="d-flex align-items-center gap-2 px-3 py-2 text-decoration-none border-bottom" style="color: var(--cv-ink); font-size: 0.84rem; font-weight: 600; border-color: var(--cv-border) !important;">
                                <i class="${link.querySelector('i')?.className || 'bi bi-arrow-right'}" style="color: var(--cv-yellow-ink);" aria-hidden="true"></i>
                                <span>${link.querySelector('span')?.textContent || link.title}</span>
                            </a>
                        `).join('');
                    }
                    resultsBox.classList.remove('d-none');
                });

                document.addEventListener('click', function(e) {
                    if (!globalSearch.contains(e.target) && !resultsBox.contains(e.target)) {
                        resultsBox.classList.add('d-none');
                    }
                });
            }

            // Global Live Payment Notifications for Admin
            let lastPaidTeamId = localStorage.getItem('last_paid_team_id');

            function playSuccessPaymentSound() {
                try {
                    const context = new (window.AudioContext || window.webkitAudioContext)();
                    const osc1 = context.createOscillator();
                    const gain1 = context.createGain();
                    osc1.type = 'sine';
                    osc1.frequency.setValueAtTime(1046.50, context.currentTime);
                    osc1.frequency.setValueAtTime(1318.51, context.currentTime + 0.08);
                    osc1.frequency.setValueAtTime(1567.98, context.currentTime + 0.16);
                    osc1.frequency.setValueAtTime(2093.00, context.currentTime + 0.24);
                    gain1.gain.setValueAtTime(0.12, context.currentTime);
                    gain1.gain.exponentialRampToValueAtTime(0.001, context.currentTime + 0.6);
                    osc1.connect(gain1);
                    gain1.connect(context.destination);
                    osc1.start();
                    osc1.stop(context.currentTime + 0.6);
                } catch (e) {}
            }

            function playMatchReportSound() {
                try {
                    const context = new (window.AudioContext || window.webkitAudioContext)();
                    const osc1 = context.createOscillator();
                    const gain1 = context.createGain();
                    osc1.type = 'sawtooth';
                    osc1.frequency.setValueAtTime(880.00, context.currentTime);
                    osc1.frequency.setValueAtTime(659.25, context.currentTime + 0.15);
                    osc1.frequency.setValueAtTime(880.00, context.currentTime + 0.3);
                    gain1.gain.setValueAtTime(0.15, context.currentTime);
                    gain1.gain.exponentialRampToValueAtTime(0.001, context.currentTime + 0.5);
                    osc1.connect(gain1);
                    gain1.connect(context.destination);
                    osc1.start();
                    osc1.stop(context.currentTime + 0.5);
                } catch (e) {}
            }

            function playLiveChatSound() {
                try {
                    const context = new (window.AudioContext || window.webkitAudioContext)();
                    const osc1 = context.createOscillator();
                    const gain1 = context.createGain();
                    osc1.type = 'triangle';
                    osc1.frequency.setValueAtTime(587.33, context.currentTime);
                    osc1.frequency.setValueAtTime(1174.66, context.currentTime + 0.08);
                    gain1.gain.setValueAtTime(0.15, context.currentTime);
                    gain1.gain.exponentialRampToValueAtTime(0.001, context.currentTime + 0.3);
                    osc1.connect(gain1);
                    gain1.connect(context.destination);
                    osc1.start();
                    osc1.stop(context.currentTime + 0.3);
                } catch (e) {}
            }

            let lastReportId = localStorage.getItem('last_report_id');
            let lastChatId = localStorage.getItem('last_chat_id');
            let isCheckingPayments = false;

            function checkForNewPayments() {
                if (isCheckingPayments) return;
                isCheckingPayments = true;

                const controller = new AbortController();
                const timeoutId = setTimeout(() => controller.abort(), 6000);

                fetch("{{ route('admin.payments.check-new') }}", { signal: controller.signal })
                    .then(r => r.json())
                    .then(res => {
                        if (res.success) {
                            if (res.latest_paid) {
                                const team = res.latest_paid;
                                if (!lastPaidTeamId) {
                                    localStorage.setItem('last_paid_team_id', team.id);
                                    lastPaidTeamId = team.id;
                                } else if (team.id > lastPaidTeamId) {
                                    localStorage.setItem('last_paid_team_id', team.id);
                                    lastPaidTeamId = team.id;
                                    playSuccessPaymentSound();
                                    Swal.fire({
                                        title: 'Pembayaran Sukses!',
                                        html: `Tim <b>${team.name}</b> baru saja melunasi pendaftaran.<br><small class="text-secondary">Trx ID: ${team.trx_id}</small>`,
                                        icon: 'success',
                                        toast: true,
                                        position: 'top-end',
                                        showConfirmButton: false,
                                        timer: 5000,
                                        timerProgressBar: true,
                                        background: '#111827',
                                        color: '#ffffff'
                                    });
                                }
                            }

                            if (res.latest_pending_report) {
                                const rpt = res.latest_pending_report;
                                if (!lastReportId) {
                                    localStorage.setItem('last_report_id', rpt.id);
                                    lastReportId = rpt.id;
                                } else if (rpt.id > lastReportId) {
                                    localStorage.setItem('last_report_id', rpt.id);
                                    lastReportId = rpt.id;
                                    playMatchReportSound();
                                    Swal.fire({
                                        title: 'Laporan Laga Masuk!',
                                        html: `Tim <b>${rpt.team_name}</b> melaporkan skor <b>${rpt.scores}</b> di <b>${rpt.season_name}</b>.<br><br><span class="text-warning fw-bold">Segera cek bukti screenshot & setujui pemenang!</span>`,
                                        icon: 'warning',
                                        showCancelButton: false,
                                        confirmButtonText: 'Cek Laporan Laga',
                                        confirmButtonColor: '#eab308',
                                        background: '#111827',
                                        color: '#ffffff'
                                    });
                                }
                            }

                            if (res.latest_unread_chat) {
                                const chat = res.latest_unread_chat;
                                if (!lastChatId) {
                                    localStorage.setItem('last_chat_id', chat.id);
                                    lastChatId = chat.id;
                                } else if (chat.id > lastChatId) {
                                    localStorage.setItem('last_chat_id', chat.id);
                                    lastChatId = chat.id;
                                    playLiveChatSound();
                                    Swal.fire({
                                        title: 'Live Chat Baru!',
                                        html: `Dari <b>${chat.sender}</b>:<br>"${chat.message}"`,
                                        icon: 'info',
                                        toast: true,
                                        position: 'top-end',
                                        showConfirmButton: false,
                                        timer: 6000,
                                        timerProgressBar: true,
                                        background: '#111827',
                                        color: '#ffffff'
                                    });
                                }
                            }
                        }
                    })
                    .catch(() => {})
                    .finally(() => {
                        clearTimeout(timeoutId);
                        isCheckingPayments = false;
                    });
            }

            window.addEventListener('load', function() {
                setTimeout(checkForNewPayments, 2000);
                setInterval(checkForNewPayments, 15000);
            });
        });
    </script>
    <script>
        if ('serviceWorker' in navigator) {
            navigator.serviceWorker.register('/pwa-sw.js?v=2')
                .then(reg => {
                    reg.update();
                })
                .catch(() => {});
        }
    </script>

    @stack('scripts')
</body>

</html>
