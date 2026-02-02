<x-guest-layout title="Panduan User">
    <div class="container" style="margin-top: 90px">
        <div class="az-content-body">
            <div class="az-dashboard-one-title">
                <h2 class="az-dashboard-title">Panduan Lengkap Sistem Kontrakan</h2>
                <p class="az-dashboard-text">Ikuti panduan lengkap ini untuk menggunakan sistem kontrakan dengan mudah
                    dan efektif.</p>
            </div>

            <!-- Step 1: Registration & Login -->
            <div class="card mt-4 rounded-lg">
                <div class="card-header" style="background-color: #ffb603; color: white;">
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
                <div class="card-header" style="background-color: #ffb603; color: white;">
                    <h5 class="mb-0">👤 2. Melengkapi Profil (WAJIB)</h5>
                </div>
                <div class="card-body">
                    <div class="alert alert-warning">
                        <strong>Penting!</strong> Sebelum melakukan booking, Anda WAJIB melengkapi profil terlebih
                        dahulu.
                        <a href="{{ route('user.profile.index') }}" class="btn btn-sm rounded btn-danger ml-2">Lengkapi
                            Profil
                            Sekarang</a>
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
                <div class="card-header" style="background-color: #ffb603; color: white;">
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
                <div class="card-header" style="background-color: #ffb603; color: white;">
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
                <div class="card-header" style="background-color: #ffb603; color: white;">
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
                <div class="card-header" style="background-color: #ffb603; color: white;">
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
                <div class="card-header" style="background-color: #ffb603; color: white;">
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
                <div class="card-header" style="background-color: #ffb603; color: white;">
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
                <div class="card-header" style="background-color: #ffb603; color: white;">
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
                <div class="card-header" style="background-color: #ffb603; color: white;">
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
                <div class="card-header" style="background-color: #ffb603; color: white;">
                    <h5 class="mb-0">📞 11. Bantuan & Kontak</h5>
                </div>
                <div class="card-body">
                    <p><strong>Jika Mengalami Kendala:</strong></p>
                    <ul>
                        <li>Email: <a href="mailto:admin@gmail.com">admin@gmail.com</a></li>
                        <li>Whats: <a href="https://wa.me/628232632892">0823-2632-892</a></li>
                        <li>Lihat FAQ di halaman bantuan</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</x-guest-layout>
