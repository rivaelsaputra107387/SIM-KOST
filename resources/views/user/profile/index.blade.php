<x-app-layout title="Profil Saya">
    <div class="container">
        <div class="az-content-body">
            <div class="az-dashboard-one-title">
                <div>
                    <h2 class="az-dashboard-title">Profil Saya</h2>
                    <p class="az-dashboard-text">Kelola informasi pribadi dan dokumen Anda</p>
                </div>
                <div class="az-content-header-right">
                    <a href="{{ route('user.profile.change-password') }}" class="btn btn-purple">Ubah Kata Sandi</a>
                </div>
            </div><!-- az-dashboard-one-title -->

            @if (session('error') || session('success') || session('warning') || session('info'))
                <div class="row mb-3">
                    <div class="col-12">
                        @if (session('error'))
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <i class="fas fa-exclamation-triangle"></i>
                                {{ session('error') }}
                                <button type="button" class="close" data-dismiss="alert">
                                    <span>&times;</span>
                                </button>
                            </div>
                        @endif

                        @if (session('success'))
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                <i class="fas fa-check-circle"></i>
                                {{ session('success') }}
                                <button type="button" class="close" data-dismiss="alert">
                                    <span>&times;</span>
                                </button>
                            </div>
                        @endif

                        @if (session('warning'))
                            <div class="alert alert-warning alert-dismissible fade show" role="alert">
                                <i class="fas fa-exclamation-circle"></i>
                                {{ session('warning') }}
                                <button type="button" class="close" data-dismiss="alert">
                                    <span>&times;</span>
                                </button>
                            </div>
                        @endif

                        @if (session('info'))
                            <div class="alert alert-info alert-dismissible fade show" role="alert">
                                <i class="fas fa-info-circle"></i>
                                {{ session('info') }}
                                <button type="button" class="close" data-dismiss="alert">
                                    <span>&times;</span>
                                </button>
                            </div>
                        @endif
                    </div>
                </div>
            @endif

            <div class="row row-sm mg-b-20">
                <div class="col-lg-4">
                    <div class="card card-dashboard-profile">
                        <div class="card-body text-center">
                            <div class="az-img-user avatar-xl d-block mx-auto mb-3">
                                @if (isset($profile->profile_picture))
                                    <img src="{{ asset('storage/' . $profile->profile_picture) }}"
                                        class="rounded-circle" alt="Foto Profil">
                                @else
                                    <img src="{{ asset('assets/img/default-profile.png') }}" class="rounded-circle"
                                        alt="Profil Default">
                                @endif
                            </div><!-- az-img-user -->
                            <h5 class="mg-b-10">{{ $user->name }}</h5>
                            <p class="mg-b-0">{{ $user->email }}</p>
                            <p class="mg-b-0">
                                {{ isset($profile->phone_number) ? $profile->phone_number : 'Tidak ada nomor telepon' }}
                            </p>
                            <hr>
                            <div class="d-flex justify-content-between mg-b-10">
                                <span>Pemesanan:</span>
                                <strong>{{ $user->bookings->count() }}</strong>
                            </div>
                            <a href="{{ route('user.bookings.index') }}"
                                class="btn btn-outline-primary btn-sm btn-block">Lihat Riwayat Pemesanan</a>
                            <a href="{{ route('user.payments.index') }}"
                                class="btn btn-outline-info btn-sm btn-block">Lihat Riwayat Pembayaran</a>
                        </div><!-- card-body -->
                    </div><!-- card -->
                </div><!-- col -->
                <div class="col-lg-8">
                    <div class="card card-dashboard-profile">
                        <div class="card-header">
                            <h6 class="mg-b-0">Informasi Profil</h6>
                        </div><!-- card-header -->
                        <div class="card-body">
                            <form action="{{ route('user.profile.update') }}" method="post"
                                enctype="multipart/form-data">
                                @csrf
                                <div class="form-row">
                                    <div class="form-group col-md-6">
                                        <label for="name">Nama Lengkap</label>
                                        <input type="text" class="form-control @error('name') is-invalid @enderror"
                                            id="name" name="name" value="{{ old('name', $user->name) }}">
                                        @error('name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label for="phone_number">Nomor Telepon</label>
                                        <input type="text"
                                            class="form-control @error('phone_number') is-invalid @enderror"
                                            id="phone_number" name="phone_number"
                                            value="{{ old('phone_number', $profile->phone_number ?? '') }}">
                                        @error('phone_number')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label for="address">Alamat</label>
                                    <input type="text" class="form-control @error('address') is-invalid @enderror"
                                        id="address" name="address"
                                        value="{{ old('address', $profile->address ?? '') }}">
                                    @error('address')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="form-row">
                                    <div class="form-group col-md-4">
                                        <label for="city">Kota</label>
                                        <input type="text" class="form-control @error('city') is-invalid @enderror"
                                            id="city" name="city"
                                            value="{{ old('city', $profile->city ?? '') }}">
                                        @error('city')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label for="province">Provinsi</label>
                                        <input type="text"
                                            class="form-control @error('province') is-invalid @enderror" id="province"
                                            name="province" value="{{ old('province', $profile->province ?? '') }}">
                                        @error('province')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label for="postal_code">Kode Pos</label>
                                        <input type="text"
                                            class="form-control @error('postal_code') is-invalid @enderror"
                                            id="postal_code" name="postal_code"
                                            value="{{ old('postal_code', $profile->postal_code ?? '') }}">
                                        @error('postal_code')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="form-row">
                                    <div class="form-group col-md-6">
                                        <label for="emergency_contact_name">Nama Kontak Darurat</label>
                                        <input type="text"
                                            class="form-control @error('emergency_contact_name') is-invalid @enderror"
                                            id="emergency_contact_name" name="emergency_contact_name"
                                            value="{{ old('emergency_contact_name', $profile->emergency_contact_name ?? '') }}">
                                        @error('emergency_contact_name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label for="emergency_contact_phone">Telepon Kontak Darurat</label>
                                        <input type="text"
                                            class="form-control @error('emergency_contact_phone') is-invalid @enderror"
                                            id="emergency_contact_phone" name="emergency_contact_phone"
                                            value="{{ old('emergency_contact_phone', $profile->emergency_contact_phone ?? '') }}">
                                        @error('emergency_contact_phone')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="form-row">
                                    <div class="form-group col-md-6">
                                        <label for="id_card_number">Nomor Kartu Identitas (KTP)</label>
                                        <input type="text"
                                            class="form-control @error('id_card_number') is-invalid @enderror"
                                            id="id_card_number" name="id_card_number"
                                            value="{{ old('id_card_number', $profile->id_card_number ?? '') }}">
                                        @error('id_card_number')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label for="id_card_image">Foto Kartu Identitas</label>
                                        <div class="custom-file">
                                            <input type="file"
                                                class="custom-file-input @error('id_card_image') is-invalid @enderror"
                                                id="id_card_image" name="id_card_image">
                                            <label class="custom-file-label" for="id_card_image">Pilih file</label>
                                            @error('id_card_image')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        @if (isset($profile->id_card_image))
                                            <div class="mt-2">
                                                <img src="{{ asset('storage/' . $profile->id_card_image) }}"
                                                    alt="Kartu Identitas" class="img-thumbnail"
                                                    style="max-height: 100px">
                                            </div>
                                        @endif


                                    </div>
                                </div>
                                <div class="form-group">
                                    <label for="profile_picture">Foto Profil</label>
                                    <div class="custom-file">
                                        <input type="file"
                                            class="custom-file-input @error('profile_picture') is-invalid @enderror"
                                            id="profile_picture" name="profile_picture">
                                        <label class="custom-file-label" for="profile_picture">Pilih file</label>
                                        @error('profile_picture')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label for="notes">Catatan Tambahan</label>
                                    <textarea class="form-control" id="notes" name="notes" rows="3">{{ old('notes', $profile->notes ?? '') }}</textarea>
                                </div>
                                <button type="submit" class="btn btn-primary btn-block">Perbarui Profil</button>
                            </form>
                        </div><!-- card-body -->
                    </div><!-- card -->
                </div><!-- col -->
            </div><!-- row -->
        </div><!-- az-content-body -->
    </div>
</x-app-layout>
