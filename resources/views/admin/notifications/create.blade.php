<x-admin-layout title="Create Notification">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Create Notification</h1>
        <a href="{{ route('admin.notifications.index') }}" class="d-none d-sm-inline-block btn btn-secondary shadow-sm">
            <i class="fas fa-arrow-left fa-sm text-white-50"></i> Back to Notifications
        </a>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <strong>Error!</strong> Please correct the following issues:
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Create Individual Notification</h6>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.notifications.store') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label for="users">Select Users <span class="text-danger">*</span></label>
                    <select name="users[]" id="users" class="form-control @error('users') is-invalid @enderror" multiple required>
                        @foreach($users as $user)
                            <option value="{{ $user->id }}">
                                {{ $user->name }} ({{ $user->email }}) - {{ $user->role }}
                            </option>
                        @endforeach
                    </select>
                    @error('users')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="title">Title <span class="text-danger">*</span></label>
                    <input type="text" class="form-control @error('title') is-invalid @enderror"
                           id="title" name="title" value="{{ old('title') }}" required
                           maxlength="255">
                    @error('title')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="message">Message <span class="text-danger">*</span></label>
                    <textarea class="form-control @error('message') is-invalid @enderror"
                              id="message" name="message" rows="4" required
                              maxlength="1000">{{ old('message') }}</textarea>
                    @error('message')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="type">Notification Type <span class="text-danger">*</span></label>
                    <select name="type" id="type" class="form-control @error('type') is-invalid @enderror" required>
                        <option value="info" {{ old('type') == 'info' ? 'selected' : '' }}>Info</option>
                        <option value="warning" {{ old('type') == 'warning' ? 'selected' : '' }}>Warning</option>
                        <option value="success" {{ old('type') == 'success' ? 'selected' : '' }}>Success</option>
                        <option value="danger" {{ old('type') == 'danger' ? 'selected' : '' }}>Danger</option>
                    </select>
                    @error('type')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="link">Related Link (Optional)</label>
                    <input type="url" class="form-control @error('link') is-invalid @enderror"
                           id="link" name="link" value="{{ old('link') }}"
                           placeholder="https://example.com">
                    @error('link')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="mt-4">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-paper-plane"></i> Send Notification
                    </button>
                    <a href="{{ route('admin.notifications.index') }}" class="btn btn-secondary">
                        <i class="fas fa-times"></i> Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Bulk Notification</h6>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.notifications.bulk-notify') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label for="user_type">User Type <span class="text-danger">*</span></label>
                    <select name="user_type" id="user_type" class="form-control @error('user_type') is-invalid @enderror" required>
                        <option value="all" {{ old('user_type') == 'all' ? 'selected' : '' }}>All Users</option>
                        <option value="admin" {{ old('user_type') == 'admin' ? 'selected' : '' }}>Admins</option>
                        <option value="user" {{ old('user_type') == 'user' ? 'selected' : '' }}>Regular Users</option>
                    </select>
                    @error('user_type')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="bulk_title">Title <span class="text-danger">*</span></label>
                    <input type="text" class="form-control @error('title') is-invalid @enderror"
                           id="bulk_title" name="title" value="{{ old('title') }}" required
                           maxlength="255">
                    @error('title')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="bulk_message">Message <span class="text-danger">*</span></label>
                    <textarea class="form-control @error('message') is-invalid @enderror"
                              id="bulk_message" name="message" rows="4" required
                              maxlength="1000">{{ old('message') }}</textarea>
                    @error('message')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="bulk_type">Notification Type <span class="text-danger">*</span></label>
                    <select name="type" id="bulk_type" class="form-control @error('type') is-invalid @enderror" required>
                        <option value="info" {{ old('type') == 'info' ? 'selected' : '' }}>Info</option>
                        <option value="warning" {{ old('type') == 'warning' ? 'selected' : '' }}>Warning</option>
                        <option value="success" {{ old('type') == 'success' ? 'selected' : '' }}>Success</option>
                        <option value="danger" {{ old('type') == 'danger' ? 'selected' : '' }}>Danger</option>
                    </select>
                    @error('type')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="bulk_link">Related Link (Optional)</label>
                    <input type="url" class="form-control @error('link') is-invalid @enderror"
                           id="bulk_link" name="link" value="{{ old('link') }}"
                           placeholder="https://example.com">
                    @error('link')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="mt-4">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-paper-plane"></i> Send Bulk Notification
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Initialize select2 for multiple user selection
            $('#users').select2({
                placeholder: 'Select users',
                allowClear: true
            });
        });
    </script>
</x-admin-layout>
