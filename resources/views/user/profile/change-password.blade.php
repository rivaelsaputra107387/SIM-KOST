<x-app-layout title="Ubah Kata Sandi">
    <div class="container">
        <div class="az-content-body">
            <div class="az-dashboard-one-title">
                <div>
                    <h2 class="az-dashboard-title">Ubah Kata Sandi</h2>
                    <p class="az-dashboard-text">Perbarui kata sandi akun Anda</p>
                </div>
                <div class="az-content-header-right">
                    <a href="{{ route('user.profile.index') }}" class="btn btn-secondary">Kembali ke Profil</a>
                </div>
            </div><!-- az-dashboard-one-title -->

            @if(session('success'))
                <div class="alert alert-success" role="alert">
                    {{ session('success') }}
                </div>
            @endif

            <div class="row row-sm">
                <div class="col-lg-6 mx-auto">
                    <div class="card card-dashboard-profile">
                        <div class="card-body">
                            <form action="{{ route('user.profile.update-password') }}" method="post">
                                @csrf
                                <div class="form-group">
                                    <label for="current_password">Kata Sandi Saat Ini</label>
                                    <input type="password" class="form-control @error('current_password') is-invalid @enderror" id="current_password" name="current_password">
                                    @error('current_password')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="form-group">
                                    <label for="password">Kata Sandi Baru</label>
                                    <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password">
                                    @error('password')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="form-group">
                                    <label for="password_confirmation">Konfirmasi Kata Sandi Baru</label>
                                    <input type="password" class="form-control" id="password_confirmation" name="password_confirmation">
                                </div>
                                <div class="form-group">
                                    <ul class="password-rules text-muted small">
                                        <li>Kata sandi harus minimal 8 karakter</li>
                                        <li>Gunakan kombinasi huruf, angka, dan simbol untuk keamanan yang lebih kuat</li>
                                        <li>Jangan gunakan informasi yang mudah ditebak seperti tanggal lahir</li>
                                    </ul>
                                </div>
                                <button type="submit" class="btn btn-primary btn-block">Perbarui Kata Sandi</button>
                            </form>
                        </div><!-- card-body -->
                    </div><!-- card -->
                </div><!-- col -->
            </div><!-- row -->
        </div><!-- az-content-body -->
    </div>
</x-app-layout>
