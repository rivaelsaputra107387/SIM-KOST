<x-admin-layout title="Chatbot Notifications">
    <!-- Content Header -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Chatbot Notifications</h1>

    </div>

    <!-- Stats Cards -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Total Notifications
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800" id="total-notifications">
                                {{ $notifications->total() }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-comments fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Pending</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800" id="pending-notifications">
                                {{ $notifications->where('status', 'pending')->count() }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-clock fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Sent</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800" id="sent-notifications">
                                {{ $notifications->where('status', 'sent')->count() }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-check fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-danger shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">Failed</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800" id="failed-notifications">
                                {{ $notifications->where('status', 'failed')->count() }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-times fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Action Buttons -->
    {{-- <div class="row mb-3">
        <div class="col-12">
            <button type="button" class="btn btn-primary" onclick="processAllPending()">
                <i class="fas fa-paper-plane"></i> Process All Pending
            </button>
            <button type="button" class="btn btn-info" data-toggle="modal" data-target="#testMessageModal">
                <i class="fas fa-flask"></i> Test Message
            </button>
        </div>
    </div> --}}

    <!-- Filters -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Filter & Search</h6>
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('admin.chatbot.index') }}" class="row">
                <div class="col-md-3">
                    <select name="status" class="form-control">
                        <option value="">All Status</option>
                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="sent" {{ request('status') == 'sent' ? 'selected' : '' }}>Sent</option>
                        <option value="failed" {{ request('status') == 'failed' ? 'selected' : '' }}>Failed</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <select name="message_type" class="form-control">
                        <option value="">All Message Types</option>
                        <option value="booking_reminder"
                            {{ request('message_type') == 'booking_reminder' ? 'selected' : '' }}>Booking Reminder
                        </option>
                        <option value="booking_confirmed"
                            {{ request('message_type') == 'booking_confirmed' ? 'selected' : '' }}>Booking Confirmed
                        </option>
                        <option value="payment_due" {{ request('message_type') == 'payment_due' ? 'selected' : '' }}>
                            Payment Due</option>
                        <option value="booking_expired"
                            {{ request('message_type') == 'booking_expired' ? 'selected' : '' }}>Booking Expired
                        </option>
                    </select>
                </div>
                <div class="col-md-4">
                    <input type="text" name="search" class="form-control"
                        placeholder="Search by user or property name..." value="{{ request('search') }}">
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary btn-block">
                        <i class="fas fa-search"></i> Filter
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Notifications Table -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Notifications List</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>User</th>
                            <th>Property</th>
                            <th>Phone</th>
                            <th>Type</th>
                            <th>Status</th>
                            <th>Scheduled</th>
                            <th>Sent</th>
                            <th>Retry</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($notifications as $notification)
                            <tr>
                                <td>{{ $notification->id }}</td>
                                <td>
                                    <strong>{{ $notification->booking->user->name }}</strong><br>
                                    <small class="text-muted">{{ $notification->booking->booking_code }}</small>
                                </td>
                                <td>{{ Str::limit($notification->booking->property->name, 20) }}</td>
                                <td>{{ $notification->phone_number }}</td>
                                <td>
                                    @php
                                        $typeColors = [
                                            'booking_reminder' => 'warning',
                                            'booking_confirmed' => 'success',
                                            'payment_due' => 'danger',
                                            'booking_expired' => 'secondary',
                                        ];
                                    @endphp
                                    <span
                                        class="badge badge-{{ $typeColors[$notification->message_type] ?? 'primary' }}">
                                        {{ ucwords(str_replace('_', ' ', $notification->message_type)) }}
                                    </span>
                                </td>
                                <td>
                                    @if ($notification->status == 'sent')
                                        <span class="badge badge-success">
                                            <i class="fas fa-check"></i> Sent
                                        </span>
                                    @elseif($notification->status == 'pending')
                                        <span class="badge badge-warning">
                                            <i class="fas fa-clock"></i> Pending
                                        </span>
                                    @else
                                        <span class="badge badge-danger">
                                            <i class="fas fa-times"></i> Failed
                                        </span>
                                    @endif
                                </td>
                                <td>
                                    <small>{{ $notification->scheduled_at ? $notification->scheduled_at->format('d/m/Y H:i') : '-' }}</small>
                                </td>
                                <td>
                                    <small>{{ $notification->sent_at ? $notification->sent_at->format('d/m/Y H:i') : '-' }}</small>
                                </td>
                                <td>
                                    @if ($notification->retry_count > 0)
                                        <span class="badge badge-info">{{ $notification->retry_count }}</span>
                                    @else
                                        -
                                    @endif
                                </td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <button type="button" class="btn btn-sm btn-outline-info"
                                            onclick="viewMessage({{ $notification->id }})" title="View Message">
                                            <i class="fas fa-eye"></i>
                                        </button>

                                        @if ($notification->status != 'sent')
                                            <button type="button" class="btn btn-sm btn-outline-warning"
                                                onclick="resendNotification({{ $notification->id }})" title="Resend">
                                                <i class="fas fa-paper-plane"></i>
                                            </button>
                                        @endif

                                        @if (
                                            $notification->booking &&
                                                $notification->booking->user->profile &&
                                                $notification->booking->user->profile->phone_number)
                                            <button type="button" class="btn btn-sm btn-whatsapp"
                                                onclick="openManualWhatsApp({{ $notification->booking->id }})"
                                                title="Kirim WhatsApp Manual">
                                                <i class="fab fa-whatsapp"></i>
                                            </button>
                                        @else
                                            <button type="button" class="btn btn-sm btn-outline-secondary" disabled
                                                title="User tidak memiliki nomor telepon">
                                                <i class="fab fa-whatsapp"></i>
                                            </button>
                                        @endif

                                        <button type="button" class="btn btn-sm btn-outline-danger"
                                            onclick="deleteNotification({{ $notification->id }})" title="Delete">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="text-center py-4">
                                    <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                                    <p class="text-muted">Belum ada notifications</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="d-flex justify-content-center">
                {{ $notifications->links() }}
            </div>
        </div>
    </div>

    <!-- Test Message Modal -->
    <div class="modal fade" id="testMessageModal" tabindex="-1" role="dialog"
        aria-labelledby="testMessageModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="testMessageModalLabel">Test WhatsApp Message</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="testMessageForm">
                    <div class="modal-body">
                        <div class="form-group">
                            <label for="testPhone">Phone Number</label>
                            <input type="text" class="form-control" id="testPhone" placeholder="628123456789"
                                required>
                            <small class="form-text text-muted">Format: 628xxxxxxxxxx</small>
                        </div>
                        <div class="form-group">
                            <label for="testMessage">Message</label>
                            <textarea class="form-control" id="testMessage" rows="4" placeholder="Type your test message here..."
                                required></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-paper-plane"></i> Send Test Message
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- View Message Modal -->
    <div class="modal fade" id="viewMessageModal" tabindex="-1" role="dialog"
        aria-labelledby="viewMessageModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="viewMessageModalLabel">View Message</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <strong>Phone:</strong>
                            <p id="viewPhone" class="text-muted"></p>
                        </div>
                        <div class="col-md-6">
                            <strong>Type:</strong>
                            <p id="viewType" class="text-muted"></p>
                        </div>
                    </div>
                    <div class="form-group">
                        <strong>Message:</strong>
                        <div class="bg-light p-3 rounded mt-2">
                            <pre id="viewMessage" style="white-space: pre-wrap; margin-bottom: 0;"></pre>
                        </div>
                    </div>
                    <div class="row" id="responseSection" style="display: none;">
                        <div class="col-12">
                            <strong>WABLAS Response:</strong>
                            <div class="bg-light p-3 rounded mt-2">
                                <pre id="viewResponse" style="white-space: pre-wrap; margin-bottom: 0; font-size: 12px;"></pre>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Manual WhatsApp Modal -->
    <div class="modal fade" id="manualWhatsAppModal" tabindex="-1" role="dialog"
        aria-labelledby="manualWhatsAppModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="manualWhatsAppModalLabel">
                        <i class="fab fa-whatsapp text-success"></i>
                        Kirim WhatsApp Manual
                    </h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label><strong>Nomor Telepon:</strong></label>
                        <p id="wa-phone-number" class="text-success"></p>
                    </div>

                    <div class="form-group">
                        <label><strong>Pesan yang akan dikirim:</strong></label>
                        <div class="bg-light p-3 rounded border">
                            <pre id="wa-message-preview" style="white-space: pre-wrap; margin: 0; font-family: inherit;"></pre>
                        </div>
                    </div>

                    <div class="alert alert-info">
                        <i class="fas fa-info-circle"></i>
                        <strong>Cara penggunaan:</strong>
                        <ol class="mb-0 mt-2">
                            <li>Klik tombol "Buka WhatsApp" di bawah</li>
                            <li>WhatsApp Web/Desktop akan terbuka</li>
                            <li>Pesan sudah disiapkan, tinggal klik kirim</li>
                        </ol>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">
                        <i class="fas fa-times"></i> Batal
                    </button>
                    <button type="button" id="open-whatsapp-btn" class="btn btn-success">
                        <i class="fab fa-whatsapp"></i> Buka WhatsApp
                    </button>
                </div>
            </div>
        </div>
    </div>

    @push('styles')
        <style>
            .btn-whatsapp {
                background-color: #25D366 !important;
                border-color: #25D366 !important;
                color: white !important;
            }

            .btn-whatsapp:hover {
                background-color: #128C7E !important;
                border-color: #128C7E !important;
                color: white !important;
            }

            .btn-whatsapp:focus,
            .btn-whatsapp:active {
                background-color: #128C7E !important;
                border-color: #128C7E !important;
                color: white !important;
                box-shadow: 0 0 0 0.2rem rgba(37, 211, 102, 0.25) !important;
            }

            .btn-group .btn {
                margin-right: 2px;
            }

            .btn-group .btn:last-child {
                margin-right: 0;
            }
        </style>
    @endpush

    @push('scripts')
        <script>
            // Wait for document ready
            $(document).ready(function() {
                console.log('Chatbot notifications page loaded');

                // Setup CSRF token for all AJAX requests
                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });
            });

            // Process all pending notifications
            function processAllPending() {
                if (confirm('Process all pending notifications?')) {
                    $.post('{{ route('admin.chatbot.process-pending') }}', {
                            _token: '{{ csrf_token() }}'
                        })
                        .done(function(response) {
                            if (typeof toastr !== 'undefined') {
                                toastr.success('Success: ' + response.message);
                            } else {
                                alert('Success: ' + response.message);
                            }
                            setTimeout(function() {
                                location.reload();
                            }, 1500);
                        })
                        .fail(function(xhr) {
                            const message = xhr.responseJSON?.message || 'An error occurred';
                            if (typeof toastr !== 'undefined') {
                                toastr.error('Error: ' + message);
                            } else {
                                alert('Error: ' + message);
                            }
                        });
                }
            }

            // Test message form
            $('#testMessageForm').on('submit', function(e) {
                e.preventDefault();

                const phone = $('#testPhone').val();
                const message = $('#testMessage').val();

                // Disable submit button to prevent double submission
                const submitBtn = $(this).find('button[type="submit"]');
                submitBtn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Sending...');

                $.post('{{ route('admin.chatbot.test-message') }}', {
                        _token: '{{ csrf_token() }}',
                        phone: phone,
                        message: message
                    })
                    .done(function(response) {
                        if (typeof toastr !== 'undefined') {
                            toastr.success('Success: ' + response.message);
                        } else {
                            alert('Success: ' + response.message);
                        }
                        $('#testMessageModal').modal('hide');
                        $('#testMessageForm')[0].reset();
                    })
                    .fail(function(xhr) {
                        const message = xhr.responseJSON?.message || 'An error occurred';
                        if (typeof toastr !== 'undefined') {
                            toastr.error('Error: ' + message);
                        } else {
                            alert('Error: ' + message);
                        }
                    })
                    .always(function() {
                        // Re-enable submit button
                        submitBtn.prop('disabled', false).html(
                            '<i class="fas fa-paper-plane"></i> Send Test Message');
                    });
            });

            // View message
            function viewMessage(id) {
                const notifications = @json($notifications->items());
                const notification = notifications.find(n => n.id === id);

                if (notification) {
                    $('#viewPhone').text(notification.phone_number);
                    $('#viewType').text(notification.message_type.replace(/_/g, ' ').replace(/\b\w/g, l => l.toUpperCase()));
                    $('#viewMessage').text(notification.message);

                    if (notification.wablas_response) {
                        $('#viewResponse').text(JSON.stringify(notification.wablas_response, null, 2));
                        $('#responseSection').show();
                    } else {
                        $('#responseSection').hide();
                    }

                    $('#viewMessageModal').modal('show');
                } else {
                    if (typeof toastr !== 'undefined') {
                        toastr.error('Notification not found');
                    } else {
                        alert('Notification not found');
                    }
                }
            }

            // Resend notification
            function resendNotification(id) {
                if (confirm('Resend this notification?')) {
                    $.post('{{ route('admin.chatbot.resend') }}', {
                            _token: '{{ csrf_token() }}',
                            notification_id: id
                        })
                        .done(function(response) {
                            if (typeof toastr !== 'undefined') {
                                toastr.success('Success: ' + response.message);
                            } else {
                                alert('Success: ' + response.message);
                            }
                            setTimeout(function() {
                                location.reload();
                            }, 1500);
                        })
                        .fail(function(xhr) {
                            const message = xhr.responseJSON?.message || 'An error occurred';
                            if (typeof toastr !== 'undefined') {
                                toastr.error('Error: ' + message);
                            } else {
                                alert('Error: ' + message);
                            }
                        });
                }
            }

            // Delete notification
            function deleteNotification(id) {
                if (confirm('Delete this notification? This action cannot be undone.')) {
                    const form = document.createElement('form');
                    form.method = 'POST';
                    form.action = '{{ route('admin.chatbot.delete', ':id') }}'.replace(':id', id);
                    form.innerHTML = `
            <input type="hidden" name="_token" value="{{ csrf_token() }}">
            <input type="hidden" name="_method" value="DELETE">
        `;
                    document.body.appendChild(form);
                    form.submit();
                }
            }

            // Function untuk membuka modal WhatsApp
            function openManualWhatsApp(bookingId) {
                console.log('Opening WhatsApp modal for booking:', bookingId);

                // Show modal immediately
                $('#manualWhatsAppModal').modal('show');

                // Show loading state
                $('#wa-phone-number').html('<i class="fas fa-spinner fa-spin"></i> Memuat...');
                $('#wa-message-preview').text('Memuat pesan...');
                $('#open-whatsapp-btn').prop('disabled', true);

                // Request data dari server
                $.ajax({
                    url: '{{ route('admin.chatbot.manual-whatsapp') }}',
                    method: 'POST',
                    data: {
                        booking_id: bookingId,
                        _token: $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(response) {
                        console.log('WhatsApp data received:', response);

                        if (response.success) {
                            $('#wa-phone-number').html(
                                '<span class="text-success">+' + response.phone_number + '</span>'
                            );
                            $('#wa-message-preview').text(response.message);
                            $('#open-whatsapp-btn').prop('disabled', false);

                            // Set action untuk tombol buka WhatsApp
                            $('#open-whatsapp-btn').off('click').on('click', function() {
                                console.log('Opening WhatsApp URL:', response.whatsapp_url);
                                window.open(response.whatsapp_url, '_blank');

                                // Tampilkan notifikasi sukses
                                if (typeof toastr !== 'undefined') {
                                    toastr.success(
                                        'WhatsApp telah dibuka! Silakan kirim pesan dari aplikasi WhatsApp.'
                                        );
                                } else {
                                    alert(
                                        'WhatsApp telah dibuka! Silakan kirim pesan dari aplikasi WhatsApp.');
                                }

                                // Tutup modal setelah 2 detik
                                setTimeout(function() {
                                    $('#manualWhatsAppModal').modal('hide');
                                }, 2000);
                            });
                        } else {
                            const errorMsg = response.message || 'Gagal memuat data WhatsApp';
                            if (typeof toastr !== 'undefined') {
                                toastr.error(errorMsg);
                            } else {
                                alert('Error: ' + errorMsg);
                            }
                            $('#manualWhatsAppModal').modal('hide');
                        }
                    },
                    error: function(xhr) {
                        console.error('WhatsApp AJAX error:', xhr);
                        let errorMsg = 'Terjadi kesalahan saat memuat data';

                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            errorMsg = xhr.responseJSON.message;
                        } else if (xhr.status === 404) {
                            errorMsg = 'Route tidak ditemukan. Pastikan route sudah benar.';
                        } else if (xhr.status === 500) {
                            errorMsg = 'Server error. Cek log server.';
                        }

                        if (typeof toastr !== 'undefined') {
                            toastr.error(errorMsg);
                        } else {
                            alert('Error: ' + errorMsg);
                        }
                        $('#manualWhatsAppModal').modal('hide');
                    }
                });
            }
        </script>
    @endpush
</x-admin-layout>
