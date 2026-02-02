<x-admin-layout title="Panduan Admin">
    <div class="container-fluid">
        <h1 class="h3 mb-4 text-gray-800">Panduan Lengkap untuk Admin</h1>

        <!-- Dashboard Overview -->
        <div class="card mb-4">
            <div class="card-header bg-primary text-white">
                <h6 class="mb-0">1. Dashboard Admin</h6>
            </div>
            <div class="card-body">
                <p>Setelah login sebagai admin, dashboard akan menampilkan ringkasan:</p>
                <ul>
                    <li>Total properti yang tersedia</li>
                    <li>Total booking aktif</li>
                    <li>Pembayaran yang pending</li>
                    <li>Revenue bulanan</li>
                    <li>Statistik pengguna</li>
                </ul>
            </div>
        </div>

        <!-- Property Management -->
        <div class="card mb-4">
            <div class="card-header bg-success text-white">
                <h6 class="mb-0">2. Manajemen Properti</h6>
            </div>
            <div class="card-body">
                <h6 class="text-primary">Menambah Properti Baru:</h6>
                <div class="row">
                    <div class="col-md-6">
                        <strong>Data Dasar:</strong>
                        <ul>
                            <li>Nama properti</li>
                            <li>Deskripsi detail</li>
                            <li>Alamat lengkap</li>
                            <li>Tipe properti (Room/House/Boarding House)</li>
                        </ul>
                    </div>
                    <div class="col-md-6">
                        <strong>Spesifikasi:</strong>
                        <ul>
                            <li>Ukuran (meter persegi)</li>
                            <li>Jumlah kamar tidur</li>
                            <li>Jumlah kamar mandi</li>
                            <li>Status furnished</li>
                        </ul>
                    </div>
                </div>

                <h6 class="text-primary mt-3">Fasilitas Properti:</h6>
                <div class="row">
                    <div class="col-md-12">
                        <span class="badge badge-info mr-2">AC</span>
                        <span class="badge badge-info mr-2">Water Heater</span>
                        <span class="badge badge-info mr-2">WiFi</span>
                        <span class="badge badge-info mr-2">Parking</span>
                        <span class="badge badge-info mr-2">Furnished</span>
                    </div>
                </div>

                <h6 class="text-primary mt-3">Upload Foto:</h6>
                <ul>
                    <li>Maximum 5 foto per properti</li>
                    <li>Pilih foto utama (primary image)</li>
                    <li>Kualitas minimal 800x600px</li>
                    <li>Format JPG/PNG</li>
                </ul>
            </div>
        </div>

        <!-- Booking Management -->
        <div class="card mb-4">
            <div class="card-header bg-warning text-white">
                <h6 class="mb-0">3. Manajemen Booking</h6>
            </div>
            <div class="card-body">
                <p>Admin dapat memantau dan mengelola booking dengan status:</p>
                <div class="row">
                    <div class="col-md-6">
                        <ul>
                            <li><span class="badge badge-warning">Pending</span> - Menunggu pembayaran</li>
                            <li><span class="badge badge-info">Menunggu Verifikasi</span> - Pembayaran masuk, perlu
                                verifikasi</li>
                        </ul>
                    </div>
                    <div class="col-md-6">
                        <ul>
                            <li><span class="badge badge-success">Terkonfirmasi</span> - Sudah diverifikasi</li>
                            <li><span class="badge badge-danger">Batal</span> - Booking dibatalkan</li>
                        </ul>
                    </div>
                </div>

                <div class="alert alert-info mt-3">
                    <strong>Penting:</strong> Prioritaskan booking dengan status "Menunggu Verifikasi" untuk diproses
                    segera.
                </div>
            </div>
        </div>

        <!-- Payment Verification -->
        <div class="card mb-4">
            <div class="card-header bg-danger text-white">
                <h6 class="mb-0">4. Verifikasi Pembayaran</h6>
            </div>
            <div class="card-body">
                <h6 class="text-primary">Proses Verifikasi:</h6>
                <ol>
                    <li><strong>Review Bukti Pembayaran:</strong>
                        <ul>
                            <li>Cek foto/scan bukti transfer</li>
                            <li>Verifikasi jumlah yang ditransfer</li>
                            <li>Cocokkan dengan rekening tujuan</li>
                            <li>Periksa tanggal pembayaran</li>
                        </ul>
                    </li>
                    <li><strong>Cross-check dengan Bank:</strong>
                        <ul>
                            <li>Login ke internet banking</li>
                            <li>Cek mutasi rekening</li>
                            <li>Pastikan dana sudah masuk</li>
                        </ul>
                    </li>
                    <li><strong>Tindakan Verifikasi:</strong>
                        <ul>
                            <li>Jika valid: Klik "Verifikasi" → Status jadi "Confirmed"</li>
                            <li>Jika tidak valid: Klik "Tolak" → Berikan alasan penolakan</li>
                        </ul>
                    </li>
                </ol>

                <div class="alert alert-warning">
                    <strong>Waktu Verifikasi:</strong> Proses verifikasi sebaiknya dilakukan dalam 1-2 hari kerja.
                </div>
            </div>
        </div>

        <!-- Payment Account Management -->
        <div class="card mb-4">
            <div class="card-header bg-info text-white">
                <h6 class="mb-0">5. Manajemen Rekening Pembayaran</h6>
            </div>
            <div class="card-body">
                <h6 class="text-primary">Mengelola Rekening Bank:</h6>
                <ul>
                    <li>Tambah detail rekening (nama bank, nomor, nama pemilik)</li>
                    <li>Set status aktif/non-aktif</li>
                    <li>Monitor statistik pembayaran per rekening</li>
                    <li>Analisis volume transaksi</li>
                </ul>

                <div class="alert alert-success">
                    <strong>Tips:</strong> Aktifkan beberapa rekening bank berbeda untuk memberikan opsi lebih banyak
                    kepada user.
                </div>
            </div>
        </div>

        <!-- Reports & Analytics -->
        <div class="card mb-4">
            <div class="card-header bg-secondary text-white">
                <h6 class="mb-0">6. Laporan & Analytics</h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h6 class="text-primary">Laporan Keuangan:</h6>
                        <ul>
                            <li>Revenue per bulan/tahun</li>
                            <li>Breakdown per properti</li>
                            <li>Analisis metode pembayaran</li>
                            <li>Outstanding payments</li>
                        </ul>
                    </div>
                    <div class="col-md-6">
                        <h6 class="text-primary">Booking Analytics:</h6>
                        <ul>
                            <li>Tren booking per bulan</li>
                            <li>Properti paling populer</li>
                            <li>Durasi booking rata-rata</li>
                            <li>Tingkat okupansi</li>
                        </ul>
                    </div>
                </div>

                <h6 class="text-primary mt-3">Export Options:</h6>
                <ul>
                    <li>PDF format untuk print</li>
                    <li>Excel/CSV untuk analisis</li>
                    <li>Custom date range</li>
                    <li>Filter berdasarkan properti/user</li>
                </ul>
            </div>
        </div>

        <!-- Review Management -->
        <div class="card mb-4">
            <div class="card-header" style="background-color: #6f42c1; color: white;">
                <h6 class="mb-0">7. Manajemen Review</h6>
            </div>
            <div class="card-body">
                <h6 class="text-primary">Kelola Review dari User:</h6>
                <ul>
                    <li>Monitor semua rating dan komentar</li>
                    <li>Moderate konten yang tidak pantas</li>
                    <li>Respond to negative reviews</li>
                    <li>Highlight positive feedback</li>
                </ul>

                <h6 class="text-primary mt-3">Aksi Review Management:</h6>
                <ul>
                    <li>Publish/unpublish reviews</li>
                    <li>Flag suspicious reviews</li>
                    <li>Export review data</li>
                    <li>Generate review statistics</li>
                </ul>
            </div>
        </div>

        <!-- User Management -->
        <div class="card mb-4">
            <div class="card-header" style="background-color: #e83e8c; color: white;">
                <h6 class="mb-0">8. Manajemen User</h6>
            </div>
            <div class="card-body">
                <h6 class="text-primary">Monitor Aktivitas User:</h6>
                <ul>
                    <li>List semua registered users</li>
                    <li>Kelengkapan profil user</li>
                    <li>Riwayat booking per user</li>
                    <li>Riwayat pembayaran</li>
                </ul>

                <h6 class="text-primary mt-3">Komunikasi Massal:</h6>
                <ul>
                    <li>Send announcements ke semua user</li>
                    <li>Targeted messaging berdasarkan segmen user</li>
                    <li>Payment reminders</li>
                    <li>Maintenance notifications</li>
                </ul>
            </div>
        </div>

        <!-- Notifications -->
        <div class="card mb-4">
            <div class="card-header" style="background-color: #20c997; color: white;">
                <h6 class="mb-0">9. Sistem Notifikasi</h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h6 class="text-primary">Notifikasi Otomatis:</h6>
                        <ul>
                            <li>Konfirmasi booking</li>
                            <li>Pengingat pembayaran</li>
                            <li>Jadwal maintenance</li>
                            <li>Update sistem</li>
                        </ul>
                    </div>
                    <div class="col-md-6">
                        <h6 class="text-primary">Notifikasi Manual:</h6>
                        <ul>
                            <li>Broadcast messages</li>
                            <li>Pesan individual</li>
                            <li>Emergency notifications</li>
                            <li>Promotional messages</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <!-- Best Practices -->
        <div class="card mb-4">
            <div class="card-header bg-dark text-white">
                <h6 class="mb-0">10. Best Practices untuk Admin</h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4">
                        <h6 class="text-primary">Tugas Harian:</h6>
                        <ul>
                            <li>Cek pending payments</li>
                            <li>Verifikasi booking baru</li>
                            <li>Respond user inquiries</li>
                            <li>Monitor system alerts</li>
                        </ul>
                    </div>
                    <div class="col-md-4">
                        <h6 class="text-primary">Tugas Mingguan:</h6>
                        <ul>
                            <li>Generate financial reports</li>
                            <li>Review property performance</li>
                            <li>Update property information</li>
                            <li>Analisis booking trends</li>
                        </ul>
                    </div>
                    <div class="col-md-4">
                        <h6 class="text-primary">Tugas Bulanan:</h6>
                        <ul>
                            <li>Comprehensive financial analysis</li>
                            <li>User satisfaction surveys</li>
                            <li>System performance review</li>
                            <li>Business strategy evaluation</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <!-- Backup & Security -->
        <div class="card mb-4">
            <div class="card-header" style="background-color: #fd7e14; color: white;">
                <h6 class="mb-0">11. Backup & Keamanan</h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h6 class="text-primary">System Backup:</h6>
                        <ul>
                            <li>Regular database backup</li>
                            <li>Download backup files</li>
                            <li>Schedule automated backups</li>
                        </ul>
                    </div>
                    <div class="col-md-6">
                        <h6 class="text-primary">Security Best Practices:</h6>
                        <ul>
                            <li>Regular password updates</li>
                            <li>Monitor suspicious activities</li>
                            <li>Secure file uploads</li>
                            <li>Regular system updates</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <!-- Troubleshooting -->
        <div class="card mb-4">
            <div class="card-header bg-danger text-white">
                <h6 class="mb-0">🚨 Troubleshooting</h6>
            </div>
            <div class="card-body">
                <h6 class="text-primary">Masalah Umum Admin:</h6>
                <ul>
                    <li><strong>Gambar tidak tampil:</strong> Cek path file dan permissions</li>
                    <li><strong>Export error:</strong> Cek memory limit dan timeout settings</li>
                    <li><strong>Email tidak terkirim:</strong> Cek konfigurasi SMTP</li>
                    <li><strong>Database error:</strong> Cek koneksi dan backup data</li>
                </ul>
            </div>
        </div>

        <!-- Contact Support -->
        <div class="card mb-5">
            <div class="card-header bg-info text-white">
                <h6 class="mb-0">📞 Kontak Support</h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <p><strong>Email:</strong> <a href="mailto:{{ setting('contact_email', 'admin@gmail.com') }}">{{
                                setting('contact_email', 'admin@gmail.com') }}</a></p>
                        <p><strong>WhatsApp:</strong> <a
                                href="https://wa.me/{{ preg_replace('/[^0-9]/', '', setting('contact_phone', '628232632892')) }}">{{ setting('contact_phone', '0823-2632-892') }}</a>
                        </p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Jam Operasional:</strong> Senin-Jumat, 09:00-17:00 WIB</p>
                        <p><strong>Emergency:</strong> WhatsApp 24/7</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-admin-layout>