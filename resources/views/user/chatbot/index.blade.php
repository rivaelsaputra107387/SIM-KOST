<x-app-layout title="Notifikasi WhatsApp">
    @section('css')
        <style>
            :root {
                --primary-dark: #ffb603;
                --primary-gold: #ffb603;
                --gold-hover: #e6a302;
                --light-bg: #f8f9fc;
                --text-dark: #071658;
                --text-muted: #6c757d;
                --border-light: rgba(7, 22, 88, 0.1);
                --shadow-light: rgba(7, 22, 88, 0.08);
            }

            /* Custom styles for the notification cards */
            .notification-card {
                transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
                border: 1px solid var(--border-light);
                box-shadow: 0 4px 20px var(--shadow-light);
                border-radius: 12px;
                overflow: hidden;
                background: white;
                margin-bottom: 20px;
            }

            .notification-card:hover {
                transform: translateY(-2px);
                box-shadow: 0 8px 30px rgba(7, 22, 88, 0.12);
                border-color: var(--primary-gold);
            }

            .card-header {
                background: linear-gradient(135deg, var(--primary-dark) 0%, #0d2470 100%);
                border-bottom: none;
                padding: 18px 24px;
                color: white;
            }

            .card-header .card-title {
                color: white;
                font-weight: 600;
                font-size: 16px;
                letter-spacing: 0.5px;
                margin-bottom: 0;
            }

            .notification-content {
                padding: 24px;
            }

            .notification-meta {
                background: linear-gradient(135deg, var(--light-bg) 0%, #f1f3f8 100%);
                border-radius: 10px;
                padding: 20px;
                border: 1px solid var(--border-light);
                margin-bottom: 20px;
            }

            .meta-item {
                display: flex;
                justify-content: space-between;
                align-items: center;
                margin-bottom: 12px;
            }

            .meta-item:last-child {
                margin-bottom: 0;
            }

            .meta-label {
                font-size: 13px;
                color: var(--text-muted);
                font-weight: 600;
                text-transform: uppercase;
                letter-spacing: 0.5px;
                display: flex;
                align-items: center;
            }

            .meta-label i {
                margin-right: 8px;
                color: var(--primary-gold);
                width: 16px;
            }

            .meta-value {
                font-weight: 700;
                color: var(--text-dark);
                font-size: 14px;
            }

            .message-content {
                background: white;
                border: 2px solid var(--border-light);
                border-radius: 12px;
                padding: 20px;
                font-family: 'Courier New', monospace;
                font-size: 14px;
                line-height: 1.6;
                color: var(--text-dark);
                white-space: pre-wrap;
                word-wrap: break-word;
            }

            .az-dashboard-one-title {
                display: flex;
                align-items: center;
                justify-content: space-between;
                margin-bottom: 30px;
                padding: 25px;
                background: linear-gradient(135deg, var(--primary-dark) 0%, #0d2470 100%);
                border-radius: 16px;
                color: white;
                box-shadow: 0 8px 32px rgba(7, 22, 88, 0.2);
            }

            .az-dashboard-title {
                color: white;
                font-weight: 700;
                font-size: 28px;
                margin-bottom: 8px;
            }

            .az-dashboard-text {
                color: rgba(255, 255, 255, 0.8);
                margin-bottom: 0;
                font-size: 16px;
            }

            /* Status badges */
            .badge-pill {
                padding: 6px 12px;
                font-size: 12px;
                font-weight: 600;
                border-radius: 20px;
            }

            .badge-success {
                background-color: #10b981;
                color: white;
            }

            .badge-warning {
                background-color: var(--primary-gold);
                color: var(--text-dark);
            }

            .badge-danger {
                background-color: #ef4444;
                color: white;
            }

            /* Message type badges */
            .message-type-badge {
                display: inline-flex;
                align-items: center;
                padding: 6px 12px;
                border-radius: 20px;
                font-size: 12px;
                font-weight: 600;
                margin-bottom: 12px;
            }

            .type-reminder {
                background-color: rgba(59, 130, 246, 0.1);
                color: #1e40af;
                border: 1px solid rgba(59, 130, 246, 0.2);
            }

            .type-confirmation {
                background-color: rgba(16, 185, 129, 0.1);
                color: #065f46;
                border: 1px solid rgba(16, 185, 129, 0.2);
            }

            .type-notification {
                background-color: rgba(245, 158, 11, 0.1);
                color: #92400e;
                border: 1px solid rgba(245, 158, 11, 0.2);
            }

            /* Alert Styles */
            .alert {
                border-radius: 10px;
                border: none;
                padding: 16px 20px;
                font-weight: 500;
                margin-bottom: 20px;
            }

            .alert-success {
                background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%);
                color: #064e3b;
                border-left: 4px solid #10b981;
            }

            .alert-info {
                background: linear-gradient(135deg, #dbeafe 0%, #bfdbfe 100%);
                color: #1e3a8a;
                border-left: 4px solid #3b82f6;
            }

            /* Empty State */
            .empty-state {
                padding: 60px 40px;
                text-align: center;
            }

            .empty-state img {
                width: 200px;
                margin-bottom: 20px;
                opacity: 0.8;
            }

            .empty-state h4 {
                color: var(--text-dark);
                font-weight: 700;
                margin-bottom: 12px;
                font-size: 22px;
            }

            .empty-state .text-muted {
                color: var(--text-muted);
                font-size: 16px;
                margin-bottom: 30px;
            }

            /* Property info section */
            .property-info {
                background: rgba(255, 182, 3, 0.05);
                border: 1px solid rgba(255, 182, 3, 0.2);
                border-radius: 10px;
                padding: 16px;
                margin-bottom: 20px;
            }

            .property-name {
                font-weight: 700;
                color: var(--text-dark);
                font-size: 16px;
                margin-bottom: 8px;
                display: flex;
                align-items: center;
            }

            .property-name i {
                margin-right: 8px;
                color: var(--primary-gold);
            }

            .booking-code {
                font-size: 13px;
                color: var(--text-muted);
                font-weight: 600;
                font-family: 'Courier New', monospace;
            }

            /* Responsive Design */
            @media (max-width: 767px) {
                .az-dashboard-one-title {
                    flex-direction: column;
                    align-items: flex-start;
                    text-align: left;
                    padding: 20px;
                }

                .az-dashboard-title {
                    font-size: 24px;
                }

                .notification-content {
                    padding: 20px;
                }

                .notification-meta {
                    padding: 16px;
                }

                .meta-item {
                    flex-direction: column;
                    align-items: flex-start;
                    gap: 6px;
                }

                .message-content {
                    padding: 16px;
                    font-size: 13px;
                }
            }

            /* Pagination styling */
            .pagination {
                margin-top: 30px;
            }

            .pagination .page-link {
                color: var(--primary-dark);
                border-color: var(--border-light);
                padding: 10px 16px;
                font-weight: 500;
                border-radius: 8px;
                margin: 0 2px;
            }

            .pagination .page-link:hover {
                background-color: rgba(255, 182, 3, 0.1);
                border-color: var(--primary-gold);
                color: var(--primary-dark);
            }

            .pagination .page-item.active .page-link {
                background-color: var(--primary-dark);
                border-color: var(--primary-dark);
                color: white;
            }

            /* WhatsApp message styling */
            .whatsapp-message {
                position: relative;
                padding-left: 40px;
            }

            .whatsapp-message::before {
                content: "\f232";
                font-family: "Font Awesome 5 Brands";
                position: absolute;
                left: 0;
                top: 0;
                color: #25d366;
                font-size: 24px;
            }
        </style>
    @endsection

    <div class="container">
        <div class="az-content-body">
            <div class="az-dashboard-one-title">
                <div>
                    <h2 class="az-dashboard-title">Notifikasi WhatsApp</h2>
                    <p class="az-dashboard-text">Riwayat notifikasi WhatsApp untuk pemesanan Anda</p>
                </div>
            </div>

            <!-- Info Alert -->
            <div class="alert alert-info" role="alert">
                <i class="fa fa-info-circle me-2"></i>
                <strong>Info:</strong> Halaman ini menampilkan riwayat notifikasi WhatsApp yang dikirim terkait dengan pemesanan properti Anda.
            </div>

            <!-- Main Content -->
            @if ($notifications->count() > 0)
                @foreach ($notifications as $notification)
                    <div class="notification-card">
                        <!-- Card Header -->
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h6 class="card-title">
                                <i class="fab fa-whatsapp me-2"></i>
                                Notifikasi WhatsApp
                            </h6>
                            <div>
                                @if ($notification->status == 'sent')
                                    <span class="badge badge-success badge-pill">
                                        <i class="fa fa-check"></i> Terkirim
                                    </span>
                                @elseif($notification->status == 'pending')
                                    <span class="badge badge-warning badge-pill">
                                        <i class="fa fa-clock"></i> Pending
                                    </span>
                                @elseif($notification->status == 'failed')
                                    <span class="badge badge-danger badge-pill">
                                        <i class="fa fa-times"></i> Gagal
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="notification-content">
                            <!-- Message Type Badge -->
                            <div>
                                @if ($notification->message_type == 'booking_reminder')
                                    <span class="message-type-badge type-reminder">
                                        <i class="fa fa-bell me-1"></i>
                                        Pengingat Booking
                                    </span>
                                @elseif($notification->message_type == 'booking_confirmed')
                                    <span class="message-type-badge type-confirmation">
                                        <i class="fa fa-check-circle me-1"></i>
                                        Konfirmasi Booking
                                    </span>
                                @else
                                    <span class="message-type-badge type-notification">
                                        <i class="fa fa-info-circle me-1"></i>
                                        Notifikasi
                                    </span>
                                @endif
                            </div>

                            <!-- Property Info -->
                            @if ($notification->booking && $notification->booking->property)
                                <div class="property-info">
                                    <div class="property-name">
                                        <i class="fa fa-home"></i>
                                        {{ $notification->booking->property->name }}
                                    </div>
                                    <div class="booking-code">
                                        Kode Booking: #{{ $notification->booking->booking_code }}
                                    </div>
                                </div>
                            @endif

                            <!-- Notification Meta -->
                            <div class="notification-meta">
                                <div class="meta-item">
                                    <span class="meta-label">
                                        <i class="fa fa-phone"></i>
                                        Nomor Tujuan
                                    </span>
                                    <span class="meta-value">{{ $notification->phone_number }}</span>
                                </div>
                                <div class="meta-item">
                                    <span class="meta-label">
                                        <i class="fa fa-calendar"></i>
                                        Waktu Dibuat
                                    </span>
                                    <span class="meta-value">
                                        {{ \Carbon\Carbon::parse($notification->created_at)->format('d M Y, H:i') }}
                                    </span>
                                </div>
                                @if ($notification->sent_at)
                                    <div class="meta-item">
                                        <span class="meta-label">
                                            <i class="fa fa-paper-plane"></i>
                                            Waktu Terkirim
                                        </span>
                                        <span class="meta-value">
                                            {{ \Carbon\Carbon::parse($notification->sent_at)->format('d M Y, H:i') }}
                                        </span>
                                    </div>
                                @endif
                                @if ($notification->status == 'failed' && $notification->error_message)
                                    <div class="meta-item">
                                        <span class="meta-label">
                                            <i class="fa fa-exclamation-triangle"></i>
                                            Error
                                        </span>
                                        <span class="meta-value text-danger">{{ $notification->error_message }}</span>
                                    </div>
                                @endif
                            </div>

                            <!-- Message Content -->
                            <div>
                                <h6 style="color: var(--text-dark); font-weight: 600; margin-bottom: 12px;">
                                    <i class="fab fa-whatsapp" style="color: #25d366; margin-right: 8px;"></i>
                                    Isi Pesan:
                                </h6>
                                <div class="message-content whatsapp-message">{{ $notification->message }}</div>
                            </div>
                        </div>
                    </div>
                @endforeach

                <!-- Pagination -->
                @if ($notifications->hasPages())
                    <div class="d-flex justify-content-center">
                        {{ $notifications->links() }}
                    </div>
                @endif
            @else
                <!-- Empty State -->
                <div class="notification-card">
                    <div class="card-body empty-state">
                        <img src="{{ asset('notfound.png') }}" alt="No Notifications">
                        <h4>Belum Ada Notifikasi</h4>
                        <p class="text-muted">
                            Anda belum menerima notifikasi WhatsApp apa pun.<br>
                            Notifikasi akan muncul ketika ada pembaruan terkait pemesanan Anda.
                        </p>
                        <a href="{{ route('user.bookings.index') }}" class="btn btn-outline-primary">
                            <i class="fa fa-eye"></i> Lihat Pemesanan Saya
                        </a>
                    </div>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
