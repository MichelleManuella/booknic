<style>
    @media (max-width: 1100px) {
        .welcome-banner {
            flex-direction: column;
            align-items: flex-start;
            gap: 16px;
        }

        .stats-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .history-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .bottom-grid,
        .rekomendasi-grid,
        .detail-shell,
        .page-hero {
            grid-template-columns: 1fr;
        }

        .filter-form {
            grid-template-columns: 1fr 1fr;
        }

        .meta-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 900px) {
        body {
            display: block;
            overflow-x: hidden;
        }

        .sidebar {
            display: flex;
            flex-direction: column;
            position: relative;
            top: auto;
            left: auto;
            width: 100%;
            min-height: auto;
            height: auto;
        }

        .sidebar-logo {
            padding: 20px 18px;
        }

        .sidebar-nav {
            max-height: none;
            overflow: visible;
            padding: 16px 12px 12px;
        }

        .sidebar-user {
            position: static;
            bottom: auto;
            width: 100%;
            margin-top: auto;
        }

        .main {
            margin-left: 0;
            width: 100%;
            min-height: auto;
        }

        .topbar,
        .content {
            padding-left: 20px;
            padding-right: 20px;
        }

        .welcome-banner {
            padding: 24px;
        }

        .welcome-text p {
            max-width: none;
        }

        .welcome-banner,
        .detail-shell,
        .page-hero {
            grid-template-columns: 1fr;
        }

        .stats-grid,
        .history-grid,
        .bottom-grid,
        .rekomendasi-grid,
        .meta-grid,
        .buku-grid {
            grid-template-columns: 1fr;
        }

        .filter-form {
            display: flex;
            flex-direction: column;
            align-items: stretch;
        }

        .filter-input,
        .filter-select {
            width: 100%;
            min-width: 0;
        }

        .page-hero-title {
            font-size: 28px;
        }

        .detail-toolbar,
        .page-actions,
        .action-row,
        .row-options {
            flex-direction: column;
            align-items: stretch;
        }

        .filter-actions {
            width: 100%;
        }

        .filter-btn,
        .filter-reset {
            flex: 1;
        }

        .table-container {
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }

        .table-container table {
            min-width: 720px;
        }

        .cover-panel {
            position: static;
        }
    }

    @media (max-width: 640px) {

        .topbar,
        .content {
            padding-left: 16px;
            padding-right: 16px;
        }

        .page-title h2,
        .history-title,
        .card-title,
        .section-title {
            font-size: 18px;
        }

        .welcome-banner {
            padding: 20px;
        }

        .welcome-text h3,
        .page-hero-title,
        .book-title {
            font-size: 24px;
        }

        .welcome-action,
        .action-link,
        .detail-link,
        .filter-btn,
        .filter-reset,
        .btn-submit {
            width: 100%;
            justify-content: center;
        }

        .stat-card,
        .detail-panel,
        .filter-panel,
        .card {
            padding: 16px;
        }

        .cover-panel {
            padding: 14px;
        }

        .cover-frame {
            min-height: 280px;
        }

        .stats-grid,
        .history-grid,
        .rekomendasi-grid,
        .buku-grid {
            grid-template-columns: 1fr;
        }

        .topbar-right {
            width: 100%;
            flex-wrap: wrap;
            justify-content: flex-start;
        }

        .date-chip {
            width: 100%;
        }
    }
</style>
