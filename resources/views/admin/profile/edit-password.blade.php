<x-admin-layout title="Ubah Password">
    <div class="container mt-4">
        <div class="card shadow-lg rounded-lg border-0">
            <div class="card-body p-5">
                <h1 class="text-center mb-5 fw-bold text-primary">Ubah Password</h1>
                <form method="POST" action="{{ route('profile.password.update') }}">
                    @csrf
                    @method('PUT')

                    <div class="mb-4">
                        <!-- Input untuk password lama -->
                        <div class="mb-3 position-relative">
                            <label for="current_password" class="form-label fw-bold">Password Lama</label>
                            <input type="password" name="current_password" id="current_password" class="form-control"
                                placeholder="Masukkan password lama" required>
                            <span class="position-absolute top-50 end-0 translate-middle-y me-3"
                                onclick="togglePassword('current_password', this)" style="cursor:pointer;">
                                <i class="fas fa-eye text-secondary"></i>
                            </span>
                            @error('current_password')
                                <div class="text-danger mt-2">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Input untuk password baru -->
                        <div class="mb-3 position-relative">
                            <label for="password" class="form-label fw-bold">Password Baru</label>
                            <input type="password" name="password" id="password" class="form-control"
                                placeholder="Masukkan password baru" required>
                            <span class="position-absolute top-50 end-0 translate-middle-y me-3"
                                onclick="togglePassword('password', this)" style="cursor:pointer;">
                                <i class="fas fa-eye text-secondary"></i>
                            </span>
                            @error('password')
                                <div class="text-danger mt-2">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Input untuk konfirmasi password baru -->
                        <div class="mb-3 position-relative">
                            <label for="password_confirmation" class="form-label fw-bold">Konfirmasi Password
                                Baru</label>
                            <input type="password" name="password_confirmation" id="password_confirmation"
                                class="form-control" placeholder="Konfirmasi password baru" required>
                            <span class="position-absolute top-50 end-0 translate-middle-y me-3"
                                onclick="togglePassword('password_confirmation', this)" style="cursor:pointer;">
                                <i class="fas fa-eye text-secondary"></i>
                            </span>
                        </div>
                    </div>


                    <!-- Tombol Simpan -->
                    <div class="text-center">
                        <button type="submit" class="btn btn-primary px-5 py-2">
                            Ubah Password
                        </button>
                        <a href="{{ route('admin.profile.show') }}">
                            <div class="btn btn-warning mx-3">
                                Kembali
                            </div>
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <script>
        function togglePassword(id, el) {
            const input = document.getElementById(id);
            const icon = el.querySelector('i');
            if (input.type === "password") {
                input.type = "text";
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                input.type = "password";
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        }
    </script>

</x-admin-layout>
