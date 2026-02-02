<style>
    :root {
        --primary-color: #ffb603;      /* emas */
        --secondary-color: #071658;    /* biru gelap */
        --accent-color: #34d399;       /* hijau toska */
        --dark-color: #1f2937;
        --light-color: #f8fafc;
    }

    body {
        font-family: 'Inter', sans-serif;
        background-color: var(--light-color);
    }

    .hero-section {
        background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
        color: white;
        padding: 4rem 0;
        position: relative;
        overflow: hidden;
    }

    .hero-section::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grain" width="100" height="100" patternUnits="userSpaceOnUse"><circle cx="50" cy="50" r="1" fill="white" opacity="0.1"/></pattern></defs><rect width="100" height="100" fill="url(%23grain)"/></svg>');
        opacity: 0.2;
    }

    .btn-primary {
        background: var(--primary-color);
        color: var(--secondary-color);
        border: none;
        border-radius: 12px;
        padding: 0.75rem 1.5rem;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .btn-primary:hover {
        background: #e6a800;
        transform: translateY(-2px);
    }

    .btn-outline-primary {
        border: 2px solid var(--primary-color);
        color: var(--primary-color);
        border-radius: 12px;
        padding: 0.75rem 1.5rem;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .btn-outline-primary:hover {
        background: var(--primary-color);
        color: var(--secondary-color);
        transform: translateY(-2px);
    }

    .navbar-brand {
        color: var(--primary-color) !important;
    }

    .property-badge {
        background: var(--accent-color);
    }

    .rating-badge {
        background: #fef3c7;
        color: #d97706;
    }

    .amenity-tag {
        background: #e0f2fe;
        color: #0277bd;
    }

    .section-title {
        color: var(--secondary-color);
    }

    footer.bg-dark {
        background: var(--secondary-color) !important;
        color: white;
    }

    .pagination .page-link {
        color: var(--primary-color);
    }

    .pagination .page-item.active .page-link {
        background: var(--primary-color);
        color: var(--secondary-color);
    }

    .modal-header .btn-close {
        filter: invert(1);
    }

    .stars {
        color: #fbbf24;
    }

    /* Tambahkan CSS lain yang sesuai jika ada */
</style>
