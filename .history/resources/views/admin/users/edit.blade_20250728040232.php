{{-- <x-admin-layout title="Edit User">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Edit User</h1>
        <a href="{{ route('admin.users.index') }}" class="d-none d-sm-inline-block btn btn-secondary shadow-sm">
            <i class="fas fa-arrow-left fa-sm text-white-50"></i> Back to Users
        </a>
    </div>

    <!-- Alert Messages -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    <!-- User Edit Form -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">User Information</h6>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.users.update', $user->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="row">
                    <!-- Basic User Information -->
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="name">Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="name" name="name" value="{{ old('name', $user->name) }}" required>
                        </div>

                        <div class="form-group">
                            <label for="email">Email <span class="text-danger">*</span></label>
                            <input type="email" class="form-control" id="email" name="email" value="{{ old('email', $user->email) }}" required>
                        </div>

                        <div class="form-group">
                            <label for="password">Password (leave blank to keep current)</label>
                            <input type="password" class="form-control" id="password" name="password">
                        </div>

                        <div class="form-group">
                            <label for="password_confirmation">Confirm Password</label>
                            <input type="password" class="form-control" id="password_confirmation" name="password_confirmation">
                        </div>
                    </div>

                    <!-- Contact Information -->
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="phone_number">Phone Number</label>
                            <input type="text" class="form-control" id="phone_number" name="phone_number" value="{{ old('phone_number', $user->profile->phone_number ?? '') }}">
                        </div>

                        <div class="form-group">
                            <label for="address">Address</label>
                            <textarea class="form-control" id="address" name="address" rows="2">{{ old('address', $user->profile->address ?? '') }}</textarea>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="city">City</label>
                                    <input type="text" class="form-control" id="city" name="city" value="{{ old('city', $user->profile->city ?? '') }}">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="province">Province</label>
                                    <input type="text" class="form-control" id="province" name="province" value="{{ old('province', $user->profile->province ?? '') }}">
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="postal_code">Postal Code</label>
                            <input type="text" class="form-control" id="postal_code" name="postal_code" value="{{ old('postal_code', $user->profile->postal_code ?? '') }}">
                        </div>
                    </div>
                </div>

                <hr>

                <!-- Emergency Contact Information -->
                <h5 class="mb-3">Emergency Contact Information</h5>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="emergency_contact_name">Emergency Contact Name</label>
                            <input type="text" class="form-control" id="emergency_contact_name" name="emergency_contact_name" value="{{ old('emergency_contact_name', $user->profile->emergency_contact_name ?? '') }}">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="emergency_contact_phone">Emergency Contact Phone</label>
                            <input type="text" class="form-control" id="emergency_contact_phone" name="emergency_contact_phone" value="{{ old('emergency_contact_phone', $user->profile->emergency_contact_phone ?? '') }}">
                        </div>
                    </div>
                </div>

                <hr>

                <!-- ID Card Information -->
                <h5 class="mb-3">Identification</h5>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="id_card_number">ID Card Number (KTP)</label>
                            <input type="text" class="form-control" id="id_card_number" name="id_card_number" value="{{ old('id_card_number', $user->profile->id_card_number ?? '') }}">
                        </div>

                        <div class="form-group">
                            <label for="id_card_image">ID Card Image</label>
                            <input type="file" class="form-control-file" id="id_card_image" name="id_card_image">
                            @if(isset($user->profile) && $user->profile->id_card_image)
                                <div class="mt-2">
                                    <img src="{{ asset('storage/' . $user->profile->id_card_image) }}" alt="ID Card" class="img-thumbnail" style="max-height: 150px;">
                                </div>
                            @endif
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="profile_picture">Profile Picture</label>
                            <input type="file" class="form-control-file" id="profile_picture" name="profile_picture">
                            @if(isset($user->profile) && $user->profile->profile_picture)
                                <div class="mt-2">
                                    <img src="{{ asset('storage/' . $user->profile->profile_picture) }}" alt="Profile Picture" class="img-thumbnail" style="max-height: 150px;">
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <hr>

                <!-- Additional Notes -->
                <div class="form-group">
                    <label for="notes">Additional Notes</label>
                    <textarea class="form-control" id="notes" name="notes" rows="3">{{ old('notes', $user->profile->notes ?? '') }}</textarea>
                </div>

                <div class="d-flex justify-content-between">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save mr-1"></i> Update User
                    </button>
                    <a href="{{ route('admin.users.show', $user->id) }}" class="btn btn-info">
                        <i class="fas fa-eye mr-1"></i> View User
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- Send Message Card -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Send Message to User</h6>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.users.send-message', $user->id) }}" method="POST">
                @csrf
                <div class="form-group">
                    <label for="title">Title</label>
                    <input type="text" class="form-control" id="title" name="title" required>
                </div>
                <div class="form-group">
                    <label for="message">Message</label>
                    <textarea class="form-control" id="message" name="message" rows="3" required></textarea>
                </div>
                <button type="submit" class="btn btn-success">
                    <i class="fas fa-paper-plane mr-1"></i> Send Message
                </button>
            </form>
        </div>
    </div>

    <!-- Payment Reminder Card -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Payment Reminder</h6>
        </div>
        <div class="card-body">
            <p>Send a reminder to this user about pending payments within the next 7 days.</p>
            <form action="{{ route('admin.users.send-reminder', $user->id) }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-warning">
                    <i class="fas fa-bell mr-1"></i> Send Payment Reminder
                </button>
            </form>
        </div>
    </div>
</x-admin-layout> --}}
