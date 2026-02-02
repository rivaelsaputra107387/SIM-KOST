<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pemesanan</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/4.6.0/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-color: #071658;
            --secondary-color: #ffb603;
            --accent-light: #f8f9ff;
            --text-light: #6c757d;
            --border-color: #e9ecef;
        }

        body {
            background-color: #f5f6fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .container {
            max-width: 1200px;
        }

        /* Header Styles */
        .page-header {
            background: linear-gradient(135deg, var(--primary-color) 0%, #0a1d7a 100%);
            color: white;
            padding: 2rem 0;
            margin-bottom: 2rem;
            border-radius: 0 0 20px 20px;
        }

        .page-header h2 {
            font-weight: 700;
            margin-bottom: 0.5rem;
        }

        .booking-code {
            color: var(--secondary-color);
            font-weight: 600;
        }

        /* Button Styles */
        .btn-primary {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            background-color: #0a1d7a;
            border-color: #0a1d7a;
            transform: translateY(-2px);
        }

        .btn-secondary {
            background-color: var(--secondary-color);
            border-color: var(--secondary-color);
            color: var(--primary-color);
            font-weight: 600;
        }

        .btn-secondary:hover {
            background-color: #e6a303;
            border-color: #e6a303;
            color: var(--primary-color);
        }

        .btn-success {
            background-color: #28a745;
            border-color: #28a745;
        }

        .btn-info {
            background-color: var(--secondary-color);
            border-color: var(--secondary-color);
            color: var(--primary-color);
        }

        /* Card Styles */
        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 4px 20px rgba(7, 22, 88, 0.1);
            margin-bottom: 2rem;
            overflow: hidden;
        }

        .card-header {
            background: linear-gradient(135deg, var(--primary-color) 0%, #0a1d7a 100%);
            color: white;
            border-bottom: none;
            padding: 1.5rem;
            font-weight: 600;
        }

        .card-body {
            padding: 2rem;
        }

        .card-title {
            color: var(--primary-color);
            font-weight: 700;
            margin-bottom: 1.5rem;
        }

        /* Badge Styles */
        .badge-success {
            background-color: #28a745;
        }

        .badge-warning {
            background-color: var(--secondary-color);
            color: var(--primary-color);
        }

        .badge-danger {
            background-color: #dc3545;
        }

        .badge-info {
            background-color: var(--primary-color);
        }

        .badge-secondary {
            background-color: #6c757d;
        }

        /* Table Styles */
        .table {
            margin-bottom: 0;
        }

        .table thead th {
            background-color: var(--accent-light);
            color: var(--primary-color);
            font-weight: 600;
            border-bottom: 2px solid var(--primary-color);
        }

        .table-hover tbody tr:hover {
            background-color: var(--accent-light);
        }

        /* Timeline Styles */
        .timeline-activity {
            position: relative;
            padding-left: 30px;
        }

        .timeline-activity::before {
            content: '';
            position: absolute;
            left: 10px;
            top: 0;
            bottom: 0;
            width: 2px;
            background-color: var(--secondary-color);
        }

        .timeline-item {
            position: relative;
            margin-bottom: 2rem;
        }

        .timeline-item::before {
            content: '';
            position: absolute;
            left: -25px;
            top: 5px;
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background-color: var(--secondary-color);
            border: 3px solid white;
            box-shadow: 0 0 0 2px var(--secondary-color);
        }

        .timeline-time {
            color: var(--text-light);
            font-size: 0.875rem;
            margin-bottom: 0.5rem;
        }

        /* Alert Styles */
        .alert-success {
            background-color: #d4edda;
            border-color: #c3e6cb;
            color: #155724;
        }

        .alert-danger {
            background-color: #f8d7da;
            border-color: #f5c6cb;
            color: #721c24;
        }

        .alert-info {
            background-color: rgba(255, 182, 3, 0.1);
            border: 1px solid var(--secondary-color);
            color: var(--primary-color);
        }

        .alert-warning {
            background-color: rgba(255, 182, 3, 0.15);
            border: 1px solid var(--secondary-color);
            color: var(--primary-color);
        }

        /* Property Image */
        .property-image {
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }

        /* Modal Styles */
        .modal-header {
            background: linear-gradient(135deg, var(--primary-color) 0%, #0a1d7a 100%);
            color: white;
            border-bottom: none;
        }

        .modal-title {
            font-weight: 600;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .page-header {
                text-align: center;
            }
            
            .btn-sm {
                margin-bottom: 0.5rem;
                width: 100%;
            }
            
            .card-body {
                padding: 1.5rem;
            }
        }

        /* Status Icons */
        .status-icon {
            margin-right: 0.5rem;
        }

        /* Hover Effects */
        .card:hover {
            transform: translateY(-5px);
            transition: all 0.3s ease;
        }

        .table-responsive {
            border-radius: 10px;
            overflow: hidden;
        }
    </style>
</head>
<body>
    <div class="page-header">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h2><i class="fas fa-clipboard-list me-2"></i>Detail Pemesanan</h2>
                    <p class="booking-code mb-0">Kode Pemesanan: <strong>BK001234567</strong></p>
                </div>
                <div class="col-md-4 text-md-right mt-3 mt-md-0">
                    <a href="#" class="btn btn-secondary btn-sm me-2">
                        <i class="fas fa-arrow-left"></i> Kembali ke Pemesanan
                    </a>
                    <a href="#" class="btn btn-primary btn-sm">
                        <i class="fas fa-credit-card"></i> Lakukan Pembayaran
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="container">
        <!-- Success Alert -->
        <div class="alert alert-success" role="alert">
            <i class="fas fa-check-circle status-icon"></i>
            Pembayaran berhasil diverifikasi!
        </div>

        <div class="row">
            <div class="col-lg-8">
                <!-- Booking Information Card -->
                <div class="card">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <h5 class="card-title">
                                    <i class="fas fa-info-circle status-icon"></i>Informasi Pemesanan
                                </h5>
                                <p><strong>Status:</strong>
                                    <span class="badge badge-success">
                                        <i class="fas fa-check"></i> Confirmed
                                    </span>
                                </p>
                                <p><strong>Tanggal Mulai:</strong> 15 Jan 2025</p>
                                <p><strong>Tanggal Selesai:</strong> 15 Jul 2025</p>
                                <p><strong>Durasi:</strong> 6 bulan</p>
                                <p><strong>Dibuat Pada:</strong> 10 Jan 2025 14:30</p>
                            </div>
                            <div class="col-md-6">
                                <h5 class="card-title">
                                    <i class="fas fa-money-bill-wave status-icon"></i>Detail Pembayaran
                                </h5>
                                <p><strong>Total Harga:</strong> Rp 30.000.000</p>
                                <p><strong>Status Pembayaran:</strong>
                                    <span class="badge badge-success">
                                        <i class="fas fa-check"></i> Paid
                                    </span>
                                </p>
                                <p><strong>Jumlah Dibayar:</strong> Rp 30.000.000</p>
                            </div>
                        </div>

                        <hr>
                        <h5 class="card-title">
                            <i class="fas fa-sticky-note status-icon"></i>Catatan
                        </h5>
                        <p>Mohon pastikan properti dalam kondisi bersih saat check-in. Terima kasih.</p>
                    </div>
                </div>

                <!-- Payment History Card -->
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="fas fa-history me-2"></i>Riwayat Pembayaran
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Tanggal</th>
                                        <th>Kode Pembayaran</th>
                                        <th>Jumlah</th>
                                        <th>Tipe</th>
                                        <th>Metode</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>12 Jan 2025</td>
                                        <td>PAY001234</td>
                                        <td>Rp 30.000.000</td>
                                        <td>Full Payment</td>
                                        <td>Bank Transfer</td>
                                        <td>
                                            <span class="badge badge-success">
                                                <i class="fas fa-check"></i> Verified
                                            </span>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Timeline Card -->
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="fas fa-timeline me-2"></i>Timeline Pemesanan
                        </h5>
                    </div>
                    <div class="card-body">
                        <ul class="list-unstyled timeline-activity">
                            <li class="timeline-item">
                                <div class="timeline-time">12 Jan 2025 16:45</div>
                                <div class="timeline-body">
                                    <p class="mb-1"><strong>Pembayaran Diverifikasi</strong></p>
                                    <p class="text-muted mb-1">Jumlah: Rp 30.000.000</p>
                                    <span class="badge badge-success">Confirmed</span>
                                </div>
                            </li>
                            <li class="timeline-item">
                                <div class="timeline-time">12 Jan 2025 14:30</div>
                                <div class="timeline-body">
                                    <p class="mb-1"><strong>Pembayaran Diterima</strong></p>
                                    <p class="text-muted mb-1">Jumlah: Rp 30.000.000</p>
                                    <span class="badge badge-warning">Pending</span>
                                </div>
                            </li>
                            <li class="timeline-item">
                                <div class="timeline-time">10 Jan 2025 14:30</div>
                                <div class="timeline-body">
                                    <p class="mb-1"><strong>Pemesanan Dibuat</strong></p>
                                    <span class="badge badge-info">Created</span>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <!-- Property Information Card -->
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="fas fa-home me-2"></i>Informasi Properti
                        </h5>
                    </div>
                    <div class="card-body">
                        <img src="https://images.unsplash.com/photo-1564013799919-ab600027ffc6?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80" 
                             class="img-fluid property-image mb-3" alt="Property Image">

                        <h5>Apartemen Modern Downtown</h5>
                        <p><strong>Tipe:</strong> Apartemen</p>
                        <p><strong>Alamat:</strong> Jl. Sudirman No. 123, Jakarta Pusat, DKI Jakarta</p>
                        <p><strong>Ukuran:</strong> 75 m²</p>
                        <p><strong>Kamar Tidur:</strong> 2</p>
                        <p><strong>Kamar Mandi:</strong> 1</p>
                        <p><strong>Harga Bulanan:</strong> Rp 5.000.000</p>

                        <h6 class="mt-4 mb-3">Fasilitas</h6>
                        <div class="d-flex flex-wrap">
                            <span class="badge badge-info me-2 mb-2">WiFi</span>
                            <span class="badge badge-info me-2 mb-2">AC</span>
                            <span class="badge badge-info me-2 mb-2">Parking</span>
                            <span class="badge badge-info me-2 mb-2">Security</span>
                            <span class="badge badge-info me-2 mb-2">Furnished</span>
                        </div>

                        <div class="mt-4">
                            <a href="#" class="btn btn-primary btn-block">
                                <i class="fas fa-eye"></i> Lihat Detail Properti
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Payment Information Card -->
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="fas fa-file-invoice me-2"></i>Informasi Invoice
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered mb-0">
                                <tbody>
                                    <tr>
                                        <th>Nomor Invoice</th>
                                        <td>INV-001234</td>
                                    </tr>
                                    <tr>
                                        <th>Total Jumlah</th>
                                        <td>Rp 30.000.000</td>
                                    </tr>
                                    <tr>
                                        <th>Tanggal Jatuh Tempo</th>
                                        <td>14 Jan 2025</td>
                                    </tr>
                                    <tr>
                                        <th>Status</th>
                                        <td>
                                            <span class="badge badge-success">
                                                <i class="fas fa-check"></i> Lunas
                                            </span>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Cancel Booking Modal -->
    <div class="modal fade" id="cancelBookingModal" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="fas fa-exclamation-triangle me-2"></i>Batalkan Pemesanan
                    </h5>
                    <button type="button" class="close text-white" data-dismiss="modal">
                        <span>&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <p>Apakah Anda yakin ingin membatalkan pemesanan ini?</p>
                    <p class="text-danger">
                        <i class="fas fa-warning"></i> Tindakan ini tidak dapat dibatalkan.
                    </p>

                    <div class="alert alert-warning">
                        <p><strong>Kebijakan Pembatalan:</strong></p>
                        <ul class="mb-0">
                            <li>Pembatalan dalam 7 hari dari tanggal mulai tidak diperbolehkan</li>
                        </ul>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
                    <button type="button" class="btn btn-danger">
                        <i class="fas fa-times"></i> Batalkan Pemesanan
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/4.6.0/js/bootstrap.bundle.min.js"></script>
</body>
</html>