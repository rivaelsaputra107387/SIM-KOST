<x-app-layout title="Notifikasi">
    <div class="container">
        <div class="az-content-body">
            <div class="az-dashboard-one-title">
                <div class="d-lg-flex align-items-center justify-content-between">
                    <div>
                        <h2 class="az-dashboard-title">Notifikasi Saya</h2>
                        <p class="az-dashboard-text">Lihat dan kelola notifikasi Anda</p>
                    </div>
                    @if ($notifications->count() > 0)
                        <div class="az-content-header-right">
                            <form action="{{ route('user.notifications.mark-all-read') }}" method="POST"
                                class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-outline-primary">
                                    <i class="typcn typcn-tick"></i> Tandai Semua Sudah Dibaca
                                </button>
                            </form>
                        </div>
                    @endif
                </div>
            </div>


            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger">
                    {{ session('error') }}
                </div>
            @endif

            <div class="az-content-body">
                @if ($notifications->count() > 0)
                    <div class="card">
                        <div class="card-body">
                            <div class="az-notification-list">
                                @foreach ($notifications as $notification)
                                    <div class="az-notification-item {{ $notification->is_read ? 'read' : 'unread' }}">
                                        <div class="az-notification-content">
                                            <div class="az-notification-header">
                                                <h5 class="az-notification-title">{{ $notification->title }}</h5>
                                                <span class="az-notification-time">
                                                    {{ $notification->created_at->diffForHumans() }}
                                                </span>
                                            </div>
                                            <p class="az-notification-text">{{ $notification->message }}</p>

                                            <div class="az-notification-actions">
                                                @if (!$notification->is_read)
                                                    <form
                                                        action="{{ route('user.notifications.mark-as-read', $notification->id) }}"
                                                        method="POST" class="d-inline">
                                                        @csrf
                                                        <button type="submit"
                                                            class="btn btn-sm btn-outline-secondary mr-2">
                                                            Tandai Sudah Dibaca
                                                        </button>
                                                    </form>
                                                @endif

                                                @if ($notification->link)
                                                    <a href="{{ route('user.notifications.show', $notification->id) }}"
                                                        class="btn btn-sm btn-primary">
                                                        Lihat Detail
                                                    </a>
                                                @endif

                                                <form
                                                    action="{{ route('user.notifications.destroy', $notification->id) }}"
                                                    method="POST" class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-outline-danger ml-2">
                                                        Hapus
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            <div class="d-flex justify-content-center mt-4">
                                {{ $notifications->links() }}
                            </div>
                        </div>
                    </div>
                @else
                    <div class="alert alert-info text-center" role="alert">
                        <i class="typcn typcn-bell-outline"></i>
                        <p class="mt-2">Tidak ada notifikasi ditemukan.</p>
                        <p>Anda sudah mengetahui semua informasi!</p>
                    </div>
                @endif
            </div>
        </div>
    </div>


    @section('css')
        <style>
            .az-notification-item {
                border-bottom: 1px solid #e1e5eb;
                padding: 15px 0;
            }

            .az-notification-item.unread {
                background-color: #f1f4ff;
            }

            .az-notification-header {
                display: flex;
                justify-content: space-between;
                align-items: center;
                margin-bottom: 10px;
            }

            .az-notification-title {
                margin: 0;
                font-size: 16px;
                font-weight: 600;
            }

            .az-notification-time {
                color: #8f9195;
                font-size: 12px;
            }

            .az-notification-text {
                color: #5b6572;
                margin-bottom: 15px;
            }

            .az-notification-actions {
                display: flex;
                align-items: center;
            }
        </style>
    @endsection

    @section('js')
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                // Optional: Add any client-side notification interactions
                const notificationItems = document.querySelectorAll('.az-notification-item');

                notificationItems.forEach(item => {
                    item.addEventListener('click', function() {
                        // Optional: Add click interactions
                        this.classList.remove('unread');
                    });
                });
            });
        </script>
    @endsection
</x-app-layout>
