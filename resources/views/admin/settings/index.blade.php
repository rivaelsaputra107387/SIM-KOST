<x-admin-layout title="Pengaturan Sistem">
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <div>
            <h1 class="h3 mb-2 text-gray-800">Pengaturan Sistem</h1>
            <p class="mb-0 text-gray-600">Kustomisasi informasi aplikasi, kontak, dan konfigurasi lainnya.</p>
        </div>
    </div>

    <!-- Success Alert -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle mr-2"></i>
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    <!-- Settings Card -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">
                <i class="fas fa-cogs mr-2"></i>Konfigurasi Aplikasi
            </h6>
        </div>
        <div class="card-body">
            <div class="row">
                <!-- Sidebar Navigation -->
                <div class="col-lg-3 col-md-4 mb-4 mb-md-0">
                    <div class="nav flex-column nav-pills" id="v-pills-tab" role="tablist" aria-orientation="vertical">
                        <a class="nav-link active" id="v-pills-general-tab" data-toggle="pill" href="#v-pills-general" role="tab" aria-controls="v-pills-general" aria-selected="true">
                            <i class="fas fa-cog mr-2"></i>Umum
                        </a>
                        <a class="nav-link" id="v-pills-contact-tab" data-toggle="pill" href="#v-pills-contact" role="tab" aria-controls="v-pills-contact" aria-selected="false">
                            <i class="fas fa-envelope mr-2"></i>Kontak
                        </a>
                        <a class="nav-link" id="v-pills-booking-tab" data-toggle="pill" href="#v-pills-booking" role="tab" aria-controls="v-pills-booking" aria-selected="false">
                            <i class="fas fa-calendar-alt mr-2"></i>Sewa & Booking
                        </a>
                        <a class="nav-link" id="v-pills-payment-tab" data-toggle="pill" href="#v-pills-payment" role="tab" aria-controls="v-pills-payment" aria-selected="false">
                            <i class="fas fa-credit-card mr-2"></i>Pembayaran
                        </a>
                    </div>
                </div>

                <!-- Tab Content -->
                <div class="col-lg-9 col-md-8">
                    <div class="tab-content" id="v-pills-tabContent">
                        <!-- General Settings -->
                        <div class="tab-pane fade show active" id="v-pills-general" role="tabpanel" aria-labelledby="v-pills-general-tab">
                            <h5 class="mb-3 text-gray-800">
                                <i class="fas fa-cog text-primary mr-2"></i>Pengaturan Umum
                            </h5>
                            <hr>
                            <form action="{{ route('admin.settings.update-general') }}" method="POST">
                                @csrf
                                <div class="form-group">
                                    <label class="font-weight-bold">
                                        Nama Situs <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" name="site_name" class="form-control"
                                        value="{{ $settings['general']['site_name']['value'] ?? setting('site_name') }}"
                                        placeholder="Masukkan nama situs"
                                        required>
                                    <small class="form-text text-muted">
                                        <i class="fas fa-info-circle mr-1"></i>Nama yang akan muncul di header, footer, dan email.
                                    </small>
                                </div>
                                <div class="form-group">
                                    <label class="font-weight-bold">Deskripsi Situs</label>
                                    <textarea name="site_description" rows="4" class="form-control"
                                        placeholder="Masukkan deskripsi situs">{{ $settings['general']['site_description']['value'] ?? setting('site_description') }}</textarea>
                                    <small class="form-text text-muted">
                                        <i class="fas fa-info-circle mr-1"></i>Deskripsi singkat untuk SEO dan footer.
                                    </small>
                                </div>
                                <button type="submit" class="btn btn-primary btn-icon-split">
                                    <span class="icon text-white-50">
                                        <i class="fas fa-save"></i>
                                    </span>
                                    <span class="text">Simpan Perubahan</span>
                                </button>
                            </form>
                        </div>

                        <!-- Contact Settings -->
                        <div class="tab-pane fade" id="v-pills-contact" role="tabpanel" aria-labelledby="v-pills-contact-tab">
                            <h5 class="mb-3 text-gray-800">
                                <i class="fas fa-envelope text-primary mr-2"></i>Informasi Kontak
                            </h5>
                            <hr>
                            <form action="{{ route('admin.settings.update-general') }}" method="POST">
                                @csrf
                                <div class="form-group">
                                    <label class="font-weight-bold">
                                        Email Kontak <span class="text-danger">*</span>
                                    </label>
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                                        </div>
                                        <input type="email" name="contact_email" class="form-control"
                                            value="{{ $settings['contact']['contact_email']['value'] ?? setting('contact_email') }}"
                                            placeholder="email@domain.com"
                                            required>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="font-weight-bold">Nomor Telepon</label>
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text"><i class="fas fa-phone"></i></span>
                                        </div>
                                        <input type="text" name="contact_phone" class="form-control"
                                            value="{{ $settings['contact']['contact_phone']['value'] ?? setting('contact_phone') }}"
                                            placeholder="+62 xxx xxxx xxxx">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="font-weight-bold">Alamat</label>
                                    <textarea name="address" rows="4" class="form-control"
                                        placeholder="Masukkan alamat lengkap">{{ $settings['contact']['address']['value'] ?? setting('address') }}</textarea>
                                </div>
                                <!-- Hidden fields -->
                                <input type="hidden" name="site_name" value="{{ setting('site_name') }}">
                                <button type="submit" class="btn btn-primary btn-icon-split">
                                    <span class="icon text-white-50">
                                        <i class="fas fa-save"></i>
                                    </span>
                                    <span class="text">Simpan Kontak</span>
                                </button>
                            </form>
                        </div>

                        <!-- Booking Settings -->
                        <div class="tab-pane fade" id="v-pills-booking" role="tabpanel" aria-labelledby="v-pills-booking-tab">
                            <h5 class="mb-3 text-gray-800">
                                <i class="fas fa-calendar-alt text-primary mr-2"></i>Pengaturan Sewa & Booking
                            </h5>
                            <hr>
                            <form action="{{ route('admin.settings.update-booking') }}" method="POST">
                                @csrf
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="font-weight-bold">
                                                Min. Durasi Sewa (Bulan) <span class="text-danger">*</span>
                                            </label>
                                            <input type="number" name="min_booking_duration" class="form-control"
                                                value="{{ $settings['booking']['min_booking_duration']['value'] ?? setting('min_booking_duration') }}"
                                                required min="1" placeholder="1">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="font-weight-bold">
                                                Max. Durasi Sewa (Bulan) <span class="text-danger">*</span>
                                            </label>
                                            <input type="number" name="max_booking_duration" class="form-control"
                                                value="{{ $settings['booking']['max_booking_duration']['value'] ?? setting('max_booking_duration') }}"
                                                required min="1" placeholder="12">
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="font-weight-bold">
                                        Batas Konfirmasi (Jam) <span class="text-danger">*</span>
                                    </label>
                                    <input type="number" name="booking_confirmation_time" class="form-control"
                                        value="{{ $settings['booking']['booking_confirmation_time']['value'] ?? setting('booking_confirmation_time') }}"
                                        required min="1" placeholder="24">
                                    <small class="form-text text-muted">
                                        <i class="fas fa-info-circle mr-1"></i>Lama waktu (dalam jam) bagi user untuk melakukan pembayaran sebelum booking dibatalkan otomatis.
                                    </small>
                                </div>
                                <div class="form-group">
                                    <label class="font-weight-bold">Instruksi Booking</label>
                                    <textarea name="booking_instructions" rows="4" class="form-control"
                                        placeholder="Masukkan instruksi untuk proses booking">{{ $settings['booking']['booking_instructions']['value'] ?? setting('booking_instructions') }}</textarea>
                                </div>
                                <button type="submit" class="btn btn-primary btn-icon-split">
                                    <span class="icon text-white-50">
                                        <i class="fas fa-save"></i>
                                    </span>
                                    <span class="text">Simpan Pengaturan Booking</span>
                                </button>
                            </form>
                        </div>

                        <!-- Payment Settings -->
                        <div class="tab-pane fade" id="v-pills-payment" role="tabpanel" aria-labelledby="v-pills-payment-tab">
                            <h5 class="mb-3 text-gray-800">
                                <i class="fas fa-credit-card text-primary mr-2"></i>Pengaturan Pembayaran
                            </h5>
                            <hr>
                            <div class="alert alert-info border-left-info">
                                <i class="fas fa-info-circle mr-2"></i>
                                Pengaturan akun bank untuk metode Transfer Manual.
                            </div>
                            <form action="{{ route('admin.settings.update-payment') }}" method="POST">
                                @csrf
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="font-weight-bold">
                                                Nama Bank <span class="text-danger">*</span>
                                            </label>
                                            <input type="text" name="bank_name" class="form-control"
                                                value="{{ $settings['payment']['bank_name']['value'] ?? setting('bank_name') }}"
                                                placeholder="Contoh: Bank BCA"
                                                required>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="font-weight-bold">
                                                Nomor Rekening <span class="text-danger">*</span>
                                            </label>
                                            <input type="text" name="account_number" class="form-control"
                                                value="{{ $settings['payment']['account_number']['value'] ?? setting('account_number') }}"
                                                placeholder="1234567890"
                                                required>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="font-weight-bold">
                                                Atas Nama <span class="text-danger">*</span>
                                            </label>
                                            <input type="text" name="account_name" class="form-control"
                                                value="{{ $settings['payment']['account_name']['value'] ?? setting('account_name') }}"
                                                placeholder="Nama Pemilik Rekening"
                                                required>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="font-weight-bold">
                                                Waktu Verifikasi (Jam) <span class="text-danger">*</span>
                                            </label>
                                            <input type="number" name="payment_verification_time" class="form-control"
                                                value="{{ $settings['payment']['payment_verification_time']['value'] ?? setting('payment_verification_time') }}"
                                                required min="1" placeholder="24">
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="font-weight-bold">Instruksi Pembayaran</label>
                                    <textarea name="payment_instructions" rows="4" class="form-control"
                                        placeholder="Masukkan instruksi untuk proses pembayaran">{{ $settings['payment']['payment_instructions']['value'] ?? setting('payment_instructions') }}</textarea>
                                </div>
                                <button type="submit" class="btn btn-primary btn-icon-split">
                                    <span class="icon text-white-50">
                                        <i class="fas fa-save"></i>
                                    </span>
                                    <span class="text">Simpan Pengaturan Pembayaran</span>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-admin-layout>