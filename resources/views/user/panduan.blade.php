<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panduan User</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/4.6.0/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-color: #071658;
            --secondary-color: #ffb603;
            --primary-light: rgba(7, 22, 88, 0.1);
            --secondary-light: rgba(255, 182, 3, 0.1);
            --primary-dark: #051147;
            --secondary-dark: #e6a302;
        }

        body {
            background: linear-gradient(135deg, #f8f9fc 0%, #e3f2fd 100%);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }

        .az-content-body {
            background: white;
            border-radius: 1rem;
            padding: 2rem;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            margin-bottom: 2rem;
        }

        .az-dashboard-one-title {
            text-align: center;
            margin-bottom: 3rem;
            padding: 2rem;
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%);
            color: white;
            border-radius: 1rem;
            position: relative;
            overflow: hidden;
        }

        .az-dashboard-one-title::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -20%;
            width: 300px;
            height: 300px;
            background: var(--secondary-color);
            border-radius: 50%;
            opacity: 0.1;
        }

        .az-dashboard-title {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 1rem;
            position: relative;
            z-index: 2;
        }

        .az-dashboard-text {
            font-size: 1.2rem;
            opacity: 0.9;
            position: relative;
            z-index: 2;
            margin-bottom: 0;
        }

        .card {
            border: none;
            border-radius: 1rem;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease;
            overflow: hidden;
            margin-bottom: 2rem;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.12);
        }

        .card-header {
            background: linear-gradient(135deg, var(--secondary-color) 0%, var(--secondary-dark) 100%);
            color: var(--primary-color);
            border-bottom: none;
            padding: 1.5rem;
            position: relative;
            overflow: hidden;
        }

        .card-header::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -10%;
            width: 200px;
            height: 200px;
            background: var(--primary-color);
            border-radius: 50%;
            opacity: 0.1;
        }

        .card-header h5 {
            font-size: 1.3rem;
            font-weight: 700;
            margin-bottom: 0;
            position: relative;
            z-index: 2;
            text-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        }

        .card-body {
            padding: 2rem;
            background: white;
        }

        .text-primary {
            color: var(--primary-color) !important;
        }

        h6.text-primary {
            font-weight: 600;
            font-size: 1.1rem;
            margin-bottom: 1rem;
            padding-bottom: 0.5rem;
            border-bottom: 2px solid var(--secondary-light);
            position: relative;
        }

        h6.text-primary::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 0;
            width: 50px;
            height: 2px;
            background: var(--secondary-color);
        }

        .text-success {
            color: #28a745 !important;
        }

        .text-warning {
            color: #ffc107 !important;
        }

        ul,
        ol {
            padding-left: 1.5rem;
        }

        li {
            margin-bottom: 0.5rem;
            color: #555;
        }

        li strong {
            color: var(--primary-color);
            font-weight: 600;
        }

        .alert {
            border: none;
            border-radius: 0.75rem;
            padding: 1.5rem;
            margin: 1.5rem 0;
            border-left: 4px solid;
        }

        .alert-warning {
            background: linear-gradient(135deg, #fff3cd 0%, #ffeaa7 100%);
            border-left-color: var(--secondary-color);
            color: var(--primary-color);
        }

        .alert-success {
            background: linear-gradient(135deg, #d4edda 0%, #a8e6cf 100%);
            border-left-color: #28a745;
            color: #155724;
        }

        .alert-info {
            background: linear-gradient(135deg, #cce7ff 0%, #b3d9ff 100%);
            border-left-color: var(--primary-color);
            color: var(--primary-color);
        }

        .btn {
            border-radius: 0.5rem;
            font-weight: 600;
            padding: 0.5rem 1rem;
            transition: all 0.3s ease;
            text-decoration: none;
        }

        .btn-primary {
            background: var(--secondary-color);
            border-color: var(--secondary-color);
            color: var(--primary-color);
        }

        .btn-primary:hover {
            background: var(--secondary-dark);
            border-color: var(--secondary-dark);
            color: var(--primary-color);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(255, 182, 3, 0.3);
        }

        .btn-danger {
            background: #dc3545;
            border-color: #dc3545;
            color: white;
        }

        .btn-danger:hover {
            background: #c82333;
            border-color: #bd2130;
            color: white;
            transform: translateY(-2px);
        }

        .badge {
            padding: 0.5rem 0.75rem;
            font-size: 0.8rem;
            font-weight: 500;
            border-radius: 0.5rem;
        }

        .badge-success {
            background: #28a745;
            color: white;
        }

        .badge-danger {
            background: #dc3545;
            color: white;
        }

        /* Enhanced styling for step cards */
        .card:nth-child(odd) .card-header {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%);
            color: white;
        }

        .card:nth-child(odd) .card-header::before {
            background: var(--secondary-color);
        }

        /* Responsive design */
        @media (max-width: 768px) {
            .az-dashboard-title {
                font-size: 2rem;
            }

            .az-dashboard-text {
                font-size: 1rem;
            }

            .card-body {
                padding: 1.5rem;
            }

            .az-content-body {
                padding: 1.5rem;
            }
        }

        /* Smooth scrolling */
        html {
            scroll-behavior: smooth;
        }

        /* Animation for cards */
        .card {
            animation: fadeInUp 0.6s ease forwards;
        }

        @keyframes fadeInUp {
            0% {
                opacity: 0;
                transform: translateY(30px);
            }

            100% {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Delay animation for each card */
        .card:nth-child(1) {
            animation-delay: 0.1s;
        }

        .card:nth-child(2) {
            animation-delay: 0.2s;
        }

        .card:nth-child(3) {
            animation-delay: 0.3s;
        }

        .card:nth-child(4) {
            animation-delay: 0.4s;
        }

        .card:nth-child(5) {
            animation-delay: 0.5s;
        }

        .card:nth-child(6) {
            animation-delay: 0.6s;
        }

        .card:nth-child(7) {
            animation-delay: 0.7s;
        }

        .card:nth-child(8) {
            animation-delay: 0.8s;
        }

        .card:nth-child(9) {
            animation-delay: 0.9s;
        }

        .card:nth-child(10) {
            animation-delay: 1.0s;
        }

        .card:nth-child(11) {
            animation-delay: 1.1s;
        }

        .card:nth-child(12) {
            animation-delay: 1.2s;
        }

        /* Links styling */
        a {
            color: var(--primary-color);
            text-decoration: none;
        }

        a:hover {
            color: var(--secondary-color);
            text-decoration: underline;
        }

        /* Table of contents (if needed) */
        .toc {
            background: var(--primary-light);
            border-radius: 0.75rem;
            padding: 1.5rem;
            margin-bottom: 2rem;
            border-left: 4px solid var(--primary-color);
        }

        .toc h6 {
            color: var(--primary-color);
            font-weight: 700;
            margin-bottom: 1rem;
        }

        .toc ul {
            list-style: none;
            padding-left: 0;
        }

        .toc li {
            padding: 0.25rem 0;
        }

        .toc a {
            color: var(--primary-color);
            font-weight: 500;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="az-content-body">
            <div class="az-dashboard-one-title">
                <h2 class="az-dashboard-title">Panduan Lengkap Sistem Kontrakan</h2>
                <p class="az-dashboard-text">Ikuti panduan lengkap ini untuk menggunakan sistem kontrakan dengan mudah
                    dan efektif.</p>
            </div>

            <!-- Step 1: Registration & Login -->
            <div class="card mt-4 rounded-lg">
                <div class="card-header">
                    <h5 class="mb-0">🚀 1. Registrasi & Login</h5>
                </div>
                <div class="card-body">
                    <h6 class="text-primary">Langkah Pertama:</h6>
                    <ul>
                        <li>Kunjungi halaman registrasi sistem (Login jika sudah punya akun)</li>
                        <li>Isi form registrasi dengan lengkap (nama, email, password)</li>
                        <li>Verifikasi email jika diperlukan</li>
                        <li>Login menggunakan kredensial yang sudah dibuat</li>
                    </ul>
                </div>
            </div>

            <!-- Step 2: Complete Profile -->
            <div class="card mt-4 rounded-lg">
                <div class="card-header">
                    <h5 class="mb-0">👤 2. Melengkapi Profil (WAJIB)</h5>
                </div>
                <div class="card-body">
                    <div class="alert alert-warning">
                        <strong>Penting!</strong> Sebelum melakukan booking, Anda WAJIB melengkapi profil terlebih
                        dahulu.
                        <a href="#" class="btn btn-sm rounded btn-danger ml-2">Lengkapi Profil Sekarang</a>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <h6 class="text-primary">Data Pribadi yang Harus Diisi:</h6>
                            <ul>
                                <li>Nama lengkap sesuai KTP</li>
                                <li>Nomor telepon aktif</li>
                                <li>Alamat domisili lengkap</li>
                                <li>Nomor KTP/identitas</li>
                                <li>Upload foto KTP (JPG/PNG, max 2MB)</li>
                                <li>Upload foto profil (opsional)</li>
                            </ul>
                        </div>
                        <div class="col-md-6">
                            <h6 class="text-primary">Kontak Darurat:</h6>
                            <ul>
                                <li>Nama kontak darurat</li>
                                <li>Nomor telepon kontak darurat</li>
                                <li>Catatan tambahan (jika ada)</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Step 3: Browse Properties -->
            <div class="card mt-4 rounded-lg">
                <div class="card-header">
                    <h5 class="mb-0">🏠 3. Mencari & Menjelajahi Properti</h5>
                </div>
                <div class="card-body">
                    <h6 class="text-primary">Fitur Pencarian Tersedia:</h6>
                    <div class="row">
                        <div class="col-md-6">
                            <ul>
                                <li><strong>Pencarian Dasar:</strong> Berdasarkan lokasi (kota/provinsi)</li>
                                <li><strong>Filter Harga:</strong> Range harga sewa per bulan</li>
                                <li><strong>Filter Tipe:</strong> Room, House, Boarding House</li>
                            </ul>
                        </div>
                        <div class="col-md-6">
                            <ul>
                                <li><strong>Filter Fasilitas:</strong> AC, WiFi, Water Heater, Parking, Furnished</li>
                                <li><strong>Filter Ukuran:</strong> Jumlah kamar tidur dan kamar mandi</li>
                                <li><strong>Quick Search:</strong> Pencarian cepat berdasarkan kata kunci</li>
                            </ul>
                        </div>
                    </div>

                    <h6 class="text-primary mt-3">Informasi Detail Properti:</h6>
                    <div class="row">
                        <div class="col-md-6">
                            <ul>
                                <li>Galeri foto properti (multiple images)</li>
                                <li>Deskripsi lengkap properti</li>
                                <li>Alamat detail dan peta lokasi</li>
                                <li>Ukuran properti (m²)</li>
                            </ul>
                        </div>
                        <div class="col-md-6">
                            <ul>
                                <li>Daftar fasilitas yang tersedia</li>
                                <li>Harga sewa per bulan</li>
                                <li>Rating dan review dari penyewa sebelumnya</li>
                                <li>Tanggal mulai tersedia</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Step 4: Booking Process -->
            <div class="card mt-4 rounded-lg">
                <div class="card-header">
                    <h5 class="mb-0">📅 4. Proses Booking Properti</h5>
                </div>
                <div class="card-body">
                    <h6 class="text-primary">Langkah-langkah Booking:</h6>
                    <ol>
                        <li><strong>Pilih Properti:</strong> Klik tombol "Booking" pada properti yang diinginkan</li>
                        <li><strong>Isi Form Booking:</strong>
                            <ul>
                                <li>Tanggal mulai sewa</li>
                                <li>Tanggal akhir sewa</li>
                                <li>Durasi sewa (dalam bulan)</li>
                                <li>Catatan tambahan (jika ada)</li>
                            </ul>
                        </li>
                        <li><strong>Review Detail:</strong>
                            <ul>
                                <li>Pastikan tanggal dan durasi sudah benar</li>
                                <li>Cek total biaya (harga bulanan × durasi)</li>
                                <li>Baca syarat dan ketentuan</li>
                            </ul>
                        </li>
                        <li><strong>Submit Booking:</strong> Klik "Konfirmasi Booking"</li>
                    </ol>

                    <div class="alert alert-success">
                        <strong>Setelah Booking Berhasil:</strong>
                        <ul class="mb-0">
                            <li>Sistem akan generate kode booking unik</li>
                            <li>Status booking: "Pending" (menunggu pembayaran)</li>
                            <li>Anda menerima notifikasi dengan detail booking</li>
                            <li>Properti akan ter-reserve untuk Anda</li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Step 5: Payment Process -->
            <div class="card mt-4 rounded-lg">
                <div class="card-header">
                    <h5 class="mb-0">💳 5. Proses Pembayaran</h5>
                </div>
                <div class="card-body">
                    <h6 class="text-primary">Metode Pembayaran:</h6>
                    <ul>
                        <li>Transfer bank ke rekening yang disediakan</li>
                        <li>Cash (langsung ke admin)</li>
                        <li>Pembayaran dilakukan sekaligus (full payment)</li>
                    </ul>

                    <h6 class="text-primary mt-3">Langkah Pembayaran:</h6>
                    <ol>
                        <li><strong>Akses Halaman Pembayaran:</strong>
                            <ul>
                                <li>Dari dashboard, klik "Booking Saya"</li>
                                <li>Pilih booking yang akan dibayar</li>
                                <li>Klik "Bayar Sekarang"</li>
                            </ul>
                        </li>
                        <li><strong>Pilih Rekening Tujuan:</strong>
                            <ul>
                                <li>Sistem akan menampilkan daftar rekening bank yang aktif</li>
                                <li>Pilih rekening yang sesuai dengan bank Anda</li>
                            </ul>
                        </li>
                        <li><strong>Lakukan Transfer:</strong>
                            <ul>
                                <li>Transfer sesuai jumlah yang tertera</li>
                                <li>Catat kode pembayaran untuk referensi</li>
                            </ul>
                        </li>
                        <li><strong>Upload Bukti Pembayaran:</strong>
                            <ul>
                                <li>Upload foto/scan bukti transfer</li>
                                <li>Isi detail transfer (nama bank, nomor rekening, nama pengirim)</li>
                                <li>Masukkan tanggal pembayaran</li>
                                <li>Tambahkan catatan jika diperlukan</li>
                            </ul>
                        </li>
                    </ol>
                </div>
            </div>

            <!-- Step 6: Verification -->
            <div class="card mt-4 rounded-lg">
                <div class="card-header">
                    <h5 class="mb-0">✅ 6. Verifikasi & Konfirmasi</h5>
                </div>
                <div class="card-body">
                    <h6 class="text-primary">Proses Verifikasi Admin:</h6>
                    <ul>
                        <li>Admin akan mengecek bukti pembayaran (1-2 hari kerja)</li>
                        <li>Jika valid: Status berubah menjadi <span class="badge badge-success">"Terkonfirmasi"</span>
                        </li>
                        <li>Jika tidak valid: Status berubah menjadi <span class="badge badge-danger">"Ditolak"</span>
                            dengan alasan</li>
                    </ul>

                    <div class="alert alert-info">
                        <strong>Setelah Booking Terkonfirmasi:</strong>
                        <ul class="mb-0">
                            <li>Anda menerima notifikasi konfirmasi</li>
                            <li>Invoice akan di-generate otomatis</li>
                            <li>Anda dapat download invoice dan receipt</li>
                            <li>Kontrakan siap ditempati sesuai tanggal mulai</li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Step 7: During Rental -->
            <div class="card mt-4 rounded-lg">
                <div class="card-header">
                    <h5 class="mb-0">🏡 7. Selama Masa Sewa</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h6 class="text-success">Hak Anda:</h6>
                            <ul>
                                <li>Menempati kontrakan sesuai fasilitas yang dijanjikan</li>
                                <li>Mendapat pelayanan sesuai yang tertera</li>
                                <li>Meminta perbaikan jika ada kerusakan</li>
                            </ul>
                        </div>
                        <div class="col-md-6">
                            <h6 class="text-warning">Kewajiban Anda:</h6>
                            <ul>
                                <li>Menjaga properti dengan baik</li>
                                <li>Mematuhi aturan yang berlaku</li>
                                <li>Membayar sewa tepat waktu</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Step 8: Memberikan Review -->
            <div class="card mt-4 rounded-lg">
                <div class="card-header">
                    <h5 class="mb-0">⭐ 8. Memberikan Review & Rating</h5>
                </div>
                <div class="card-body">
                    <p><strong>Kapan Bisa Memberikan Review:</strong></p>
                    <ul>
                        <li>Setelah masa sewa berakhir</li>
                        <li>Booking dengan status "Completed"</li>
                    </ul>
                    <p><strong>Cara Memberikan Review:</strong></p>
                    <ol>
                        <li>Masuk ke menu "Booking"</li>
                        <li>Pilih booking yang sudah completed (selesai)</li>
                        <li>Klik "Berikan Review"</li>
                        <li>Isi form review:
                            <ul>
                                <li>Rating (1-5 bintang)</li>
                                <li>Ulasan tertulis</li>
                                <li>Penilaian fasilitas</li>
                            </ul>
                        </li>
                        <li>Submit review</li>
                        <li>Riwayat review tersedia di menu Myreview</li>
                    </ol>
                </div>
            </div>

            <!-- Step 9: Mengelola Notifikasi -->
            <div class="card mt-4 rounded-lg">
                <div class="card-header">
                    <h5 class="mb-0">🔔 9. Mengelola Notifikasi</h5>
                </div>
                <div class="card-body">
                    <p><strong>Jenis Notifikasi:</strong></p>
                    <ul>
                        <li>Konfirmasi booking</li>
                        <li>Status pembayaran</li>
                        <li>Pengingat pembayaran</li>
                        <li>Informasi maintenance</li>
                        <li>Update sistem</li>
                    </ul>
                    <p><strong>Cara Mengelola:</strong></p>
                    <ul>
                        <li>Akses menu "Notifikasi"</li>
                        <li>Klik notifikasi untuk membaca detail</li>
                        <li>"Mark as read" untuk menandai sudah dibaca</li>
                        <li>Hapus notifikasi yang tidak diperlukan</li>
                    </ul>
                </div>
            </div>

            <!-- Step 10: Riwayat & Laporan -->
            <div class="card mt-4 rounded-lg">
                <div class="card-header">
                    <h5 class="mb-0">📊 10. Riwayat & Laporan</h5>
                </div>
                <div class="card-body">
                    <ul>
                        <li>Riwayat booking lengkap</li>
                        <li>Riwayat pembayaran</li>
                        <li>Download invoice dan receipt</li>
                        <li>Riwayat review yang diberikan</li>
                    </ul>
                </div>
            </div>

            <!-- Step 11: Bantuan & Kontak -->
            <div class="card mt-4 rounded-lg">
                <div class="card-header">
                    <h5 class="mb-0">📞 11. Bantuan & Kontak</h5>
                </div>
                <div class="card-body">
                    <p><strong>Jika Mengalami Kendala:</strong></p>
                    <ul>
                        <li>Email: <a href="mailto:{{ setting('contact_email', 'admin@gmail.com') }}">{{
                                setting('contact_email', 'admin@gmail.com') }}</a></li>
                        <li>WhatsApp: <a
                                href="https://wa.me/{{ preg_replace('/[^0-9]/', '', setting('contact_phone', '628232632892')) }}">{{ setting('contact_phone', '0823-2632-892') }}</a>
                        </li>
                        <li>Lihat FAQ di halaman bantuan</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/4.6.0/js/bootstrap.bundle.min.js"></script>
    <script>
        // Smooth scrolling for any internal links
        $(document).ready(function () {
            $('a[href^="#"]').on('click', function (event) {
                var target = $(this.getAttribute('href'));
                if (target.length) {
                    event.preventDefault();
                    $('html, body').stop().animate({
                        scrollTop: target.offset().top - 100
                    }, 1000);
                }
            });

            // Add hover effects to cards
            $('.card').hover(
                function () {
                    $(this).find('.card-header').css('transform', 'scale(1.02)');
                },
                function () {
                    $(this).find('.card-header').css('transform', 'scale(1)');
                }
            );
        });
    </script>
</body>

</html>