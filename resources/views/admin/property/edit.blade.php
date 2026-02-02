<x-admin-layout title="Edit Property">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Edit Property</h1>
        <a href="{{ route('admin.properties.index') }}" class="d-none d-sm-inline-block btn btn-secondary shadow-sm">
            <i class="fas fa-arrow-left fa-sm text-white-50"></i> Kembali
        </a>
    </div>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Form Edit Property</h6>
        </div>
        <div class="card-body">
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('admin.properties.update', $property->id) }}" method="POST"
                enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="row">
                    <!-- Informasi Dasar -->
                    <div class="col-md-6">
                        <div class="card mb-4">
                            <div class="card-header">
                                <h6 class="font-weight-bold text-primary mb-0">Informasi Dasar</h6>
                            </div>
                            <div class="card-body">
                                <div class="form-group">
                                    <label for="name">Nama Property <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="name" name="name"
                                        value="{{ old('name', $property->name) }}" required>
                                </div>

                                <div class="form-group">
                                    <label for="description">Deskripsi</label>
                                    <textarea class="form-control" id="description" name="description" rows="5">{{ old('description', $property->description) }}</textarea>
                                </div>

                                <div class="form-group">
                                    <label for="type">Tipe Property <span class="text-danger">*</span></label>
                                    <select class="form-control" id="type" name="type" required>
                                        <option value="">Pilih Tipe</option>
                                        @foreach ($propertyTypes as $type)
                                            <option value="{{ $type }}"
                                                {{ old('type', $property->type) == $type ? 'selected' : '' }}>
                                                {{ $type }}</option>
                                        @endforeach
                                    </select>
                                    <small id="typeDescription" class="form-text text-muted mt-2"></small>
                                </div>

                                <div class="form-group">
                                    <label for="class_type">Kelas Property <span class="text-danger">*</span></label>
                                    <select class="form-control" id="class_type" name="class_type" required>
                                        <option value="">Pilih Kelas</option>
                                        @foreach ($classTypes as $key => $value)
                                            <option value="{{ $key }}"
                                                {{ old('class_type', $property->class_type) == $key ? 'selected' : '' }}>
                                                {{ $value }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <small class="form-text text-muted">
                                        Kelas 1: Premium/Mewah | Kelas 2: Menengah | Kelas 3: Ekonomis
                                    </small>
                                </div>

                                <div class="form-group">
                                    <label for="status">Status <span class="text-danger">*</span></label>
                                    <select class="form-control" id="status" name="status" required>
                                        <option value="">Pilih Status</option>
                                        @foreach ($availableStatuses as $status)
                                            <option value="{{ $status }}"
                                                {{ old('status', $property->status) == $status ? 'selected' : '' }}>
                                                @if ($status == 'available')
                                                    Tersedia
                                                @elseif($status == 'booked')
                                                    Disewa
                                                @elseif($status == 'maintenance')
                                                    Maintenance
                                                @else
                                                    {{ $status }}
                                                @endif
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label for="available_from">Tersedia Mulai</label>
                                    <input type="date" class="form-control" id="available_from" name="available_from"
                                        value="{{ old('available_from', $property->available_from ? date('Y-m-d', strtotime($property->available_from)) : '') }}">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Informasi Lokasi -->
                    <div class="col-md-6">
                        <div class="card mb-4">
                            <div class="card-header">
                                <h6 class="font-weight-bold text-primary mb-0">Lokasi</h6>
                            </div>
                            <div class="card-body">
                                <div class="form-group">
                                    <label for="address">Alamat <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="address" name="address"
                                        value="{{ old('address', $property->address) }}" required>
                                </div>

                                <div class="form-group">
                                    <label for="city">Kota <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="city" name="city"
                                        value="{{ old('city', $property->city) }}" required>
                                </div>

                                <div class="form-group">
                                    <label for="province">Provinsi <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="province" name="province"
                                        value="{{ old('province', $property->province) }}" required>
                                </div>

                                <div class="form-group">
                                    <label for="postal_code">Kode Pos</label>
                                    <input type="text" class="form-control" id="postal_code" name="postal_code"
                                        value="{{ old('postal_code', $property->postal_code) }}">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <!-- Informasi Spesifikasi -->
                    <div class="col-md-6">
                        <div class="card mb-4">
                            <div class="card-header">
                                <h6 class="font-weight-bold text-primary mb-0">Spesifikasi</h6>
                            </div>
                            <div class="card-body">
                                <div class="form-group">
                                    <label for="size">Luas (m²) <span class="text-danger">*</span></label>
                                    <input type="number" class="form-control" id="size" name="size"
                                        value="{{ old('size', $property->size) }}" min="1" required>
                                </div>

                                <div class="form-group">
                                    <label for="bedrooms">Jumlah Kamar Tidur <span
                                            class="text-danger">*</span></label>
                                    <input type="number" class="form-control" id="bedrooms" name="bedrooms"
                                        value="{{ old('bedrooms', $property->bedrooms) }}" min="0" required>
                                </div>

                                <div class="form-group">
                                    <label for="bathrooms">Jumlah Kamar Mandi <span
                                            class="text-danger">*</span></label>
                                    <input type="number" class="form-control" id="bathrooms" name="bathrooms"
                                        value="{{ old('bathrooms', $property->bathrooms) }}" min="0" required>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Informasi Harga - UPDATED SECTION -->
                    <div class="col-md-6">
                        <div class="card mb-4">
                            <div class="card-header">
                                <h6 class="font-weight-bold text-primary mb-0">Harga</h6>
                            </div>
                            <div class="card-body">
                                <!-- INPUT HARGA HARIAN (yang diisi admin) -->
                                <div class="form-group">
                                    <label for="daily_price">Harga Sewa Per Hari (Rp) <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text">Rp</span>
                                        </div>
                                        <input type="number"
                                               class="form-control"
                                               id="daily_price"
                                               name="daily_price"
                                               value="{{ old('daily_price', $property->daily_price ?? '') }}"
                                               min="0"
                                               step="1000"
                                               required
                                               placeholder="0">
                                    </div>
                                    <small class="text-muted">Masukkan harga sewa per hari</small>
                                </div>

                                <!-- DISPLAY HARGA BULANAN (otomatis calculate, readonly) -->
                                <div class="form-group">
                                    <label for="monthly_price_display">Harga Sewa Bulanan (30 hari)</label>
                                    <input type="text"
                                           class="form-control bg-light"
                                           id="monthly_price_display"
                                           readonly
                                           placeholder="Akan dihitung otomatis"
                                           style="font-weight: bold; color: #28a745;">
                                    <small class="text-muted">
                                        <i class="fas fa-calculator text-info"></i>
                                        Otomatis: Harga Harian × 30 hari
                                    </small>
                                </div>

                                <!-- HIDDEN INPUT untuk menyimpan monthly_price -->
                                <input type="hidden"
                                       id="monthly_price"
                                       name="monthly_price"
                                       value="{{ old('monthly_price', $property->monthly_price ?? '') }}">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <!-- Fasilitas -->
                    <div class="col-md-6">
                        <div class="card mb-4">
                            <div class="card-header">
                                <h6 class="font-weight-bold text-primary mb-0">Fasilitas Utama</h6>
                            </div>
                            <div class="card-body">
                                <div class="custom-control custom-checkbox mb-3">
                                    <input type="checkbox" class="custom-control-input" id="is_furnished"
                                        name="is_furnished"
                                        {{ old('is_furnished', $property->is_furnished) ? 'checked' : '' }}>
                                    <label class="custom-control-label" for="is_furnished">Furnished</label>
                                </div>

                                <div class="custom-control custom-checkbox mb-3">
                                    <input type="checkbox" class="custom-control-input" id="has_ac"
                                        name="has_ac" {{ old('has_ac', $property->has_ac) ? 'checked' : '' }}>
                                    <label class="custom-control-label" for="has_ac">AC</label>
                                </div>

                                <div class="custom-control custom-checkbox mb-3">
                                    <input type="checkbox" class="custom-control-input" id="has_water_heater"
                                        name="has_water_heater"
                                        {{ old('has_water_heater', $property->has_water_heater) ? 'checked' : '' }}>
                                    <label class="custom-control-label" for="has_water_heater">Water Heater</label>
                                </div>

                                <div class="custom-control custom-checkbox mb-3">
                                    <input type="checkbox" class="custom-control-input" id="has_wifi"
                                        name="has_wifi" {{ old('has_wifi', $property->has_wifi) ? 'checked' : '' }}>
                                    <label class="custom-control-label" for="has_wifi">WiFi</label>
                                </div>

                                <div class="custom-control custom-checkbox mb-3">
                                    <input type="checkbox" class="custom-control-input" id="has_parking"
                                        name="has_parking"
                                        {{ old('has_parking', $property->has_parking) ? 'checked' : '' }}>
                                    <label class="custom-control-label" for="has_parking">Parkir</label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Amenities -->
                    <div class="col-md-6">
                        <div class="card mb-4">
                            <div class="card-header">
                                <h6 class="font-weight-bold text-primary mb-0">Fasilitas Tambahan</h6>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    @foreach ($amenities as $amenity)
                                        <div class="col-md-6">
                                            <div class="custom-control custom-checkbox mb-3">
                                                <input type="checkbox" class="custom-control-input"
                                                    id="amenity_{{ $amenity->id }}" name="amenities[]"
                                                    value="{{ $amenity->id }}"
                                                    {{ in_array($amenity->id, old('amenities', $selectedAmenities)) ? 'checked' : '' }}>
                                                <label class="custom-control-label"
                                                    for="amenity_{{ $amenity->id }}">
                                                    @if ($amenity->icon)
                                                        <i class="{{ $amenity->icon }}"></i>
                                                    @endif
                                                    {{ $amenity->name }}
                                                </label>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Foto Property -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h6 class="font-weight-bold text-primary mb-0">Foto Property</h6>
                    </div>
                    <div class="card-body">
                        <!-- Current Images -->
                        <div class="mb-4">
                            <h6 class="font-weight-bold">Foto Saat Ini</h6>

                            @if ($property->images->count() > 0)
                                <div class="row">
                                    @foreach ($property->images as $image)
                                        <div class="col-md-3 mb-3">
                                            <div class="card h-100">
                                                <img src="{{ asset('storage/' . $image->image_path) }}"
                                                    class="card-img-top" style="height: 200px; object-fit: cover;">
                                                <div class="card-body">
                                                    <div class="custom-control custom-radio mb-2">
                                                        <input type="radio" id="primary_{{ $image->id }}"
                                                            name="primary_image" value="{{ $image->id }}"
                                                            class="custom-control-input"
                                                            {{ $image->is_primary ? 'checked' : '' }}>
                                                        <label class="custom-control-label"
                                                            for="primary_{{ $image->id }}">Foto Utama</label>
                                                    </div>
                                                    <div class="custom-control custom-checkbox">
                                                        <input type="checkbox" id="remove_{{ $image->id }}"
                                                            name="remove_images[]" value="{{ $image->id }}"
                                                            class="custom-control-input">
                                                        <label class="custom-control-label text-danger"
                                                            for="remove_{{ $image->id }}">Hapus Foto</label>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <p class="text-muted">Belum ada foto yang diunggah.</p>
                            @endif
                        </div>

                        <!-- Upload New Images -->
                        <div class="form-group">
                            <label for="new_images">Unggah Foto Baru (Maksimal 5 foto, ukuran maks. 2MB per
                                foto)</label>
                            <input type="file" class="form-control-file" id="new_images" name="new_images[]"
                                multiple accept="image/jpeg,image/png,image/jpg">
                            <small class="form-text text-muted">Jika tidak ada foto utama yang dipilih, foto pertama
                                yang diunggah akan menjadi foto utama.</small>
                        </div>

                        <div id="preview-container" class="row mt-3">
                            <!-- Preview images will be shown here -->
                        </div>
                    </div>
                </div>

                <div class="text-center">
                    <button type="submit" class="btn btn-primary btn-lg px-5">
                        <i class="fas fa-save mr-2"></i>Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Updated JavaScript Section -->
    <script>
        // Global function untuk real-time calculation
        function calculateMonthlyPrice() {
            const dailyPriceInput = document.getElementById('daily_price');
            const monthlyPriceDisplay = document.getElementById('monthly_price_display');
            const monthlyPriceHidden = document.getElementById('monthly_price');

            const dailyPrice = parseFloat(dailyPriceInput.value) || 0;
            const monthlyPrice = dailyPrice * 30;

            // Update display field dengan format Indonesia
            if (monthlyPrice > 0) {
                monthlyPriceDisplay.value = 'Rp ' + monthlyPrice.toLocaleString('id-ID');
                monthlyPriceDisplay.classList.remove('text-muted');
                monthlyPriceDisplay.classList.add('text-success');
            } else {
                monthlyPriceDisplay.value = 'Rp 0';
                monthlyPriceDisplay.classList.remove('text-success');
                monthlyPriceDisplay.classList.add('text-muted');
            }

            // Update hidden input untuk form submission
            monthlyPriceHidden.value = monthlyPrice;

            // Visual feedback untuk daily price input
            if (dailyPrice > 0) {
                dailyPriceInput.classList.remove('is-invalid');
                dailyPriceInput.classList.add('is-valid');
            } else {
                dailyPriceInput.classList.remove('is-valid');
            }
        }

        document.addEventListener('DOMContentLoaded', function() {
            // Initialize CKEditor for rich text description
            if (typeof ClassicEditor !== 'undefined') {
                ClassicEditor
                    .create(document.querySelector('#description'))
                    .catch(error => {
                        console.error('CKEditor Error:', error);
                    });
            }

            // Setup event listeners untuk price calculation
            const dailyPriceInput = document.getElementById('daily_price');
            if (dailyPriceInput) {
                dailyPriceInput.addEventListener('input', calculateMonthlyPrice);
                dailyPriceInput.addEventListener('keyup', calculateMonthlyPrice);
                dailyPriceInput.addEventListener('change', calculateMonthlyPrice);

                // Initial calculation pada page load dengan existing value
                calculateMonthlyPrice();
            }

            // Property type description functionality
            const typeSelect = document.getElementById('type');
            const descriptionBox = document.getElementById('typeDescription');

            const descriptions = {
                "Room": "Room – jika kamu menyewakan per kamar dalam satu rumah.",
                "House": "House – kalau kamu menyewakan satu rumah utuh ke satu penyewa.",
                "Boarding House": "Boarding House – istilah lain dari kos-kosan, cocok juga untuk kontrakan dengan beberapa kamar sewa."
            };

            function showDescription() {
                const selectedType = typeSelect.value;
                if (descriptionBox) {
                    descriptionBox.textContent = descriptions[selectedType] || '';
                }
            }

            if (typeSelect) {
                typeSelect.addEventListener('change', showDescription);
                showDescription(); // Initial call on load
            }

            // Image preview untuk foto baru
            const imageInput = document.getElementById('new_images');
            const previewContainer = document.getElementById('preview-container');

            if (imageInput && previewContainer) {
                imageInput.addEventListener('change', function() {
                    previewContainer.innerHTML = '';

                    if (this.files && this.files.length > 0) {
                        // Check file limit
                        if (this.files.length > 5) {
                            alert('Maksimal 5 foto yang dapat diupload');
                            this.value = '';
                            return;
                        }

                        [...this.files].forEach((file, index) => {
                            // Check file size (2MB)
                            if (file.size > 2 * 1024 * 1024) {
                                alert(`File ${file.name} terlalu besar. Maksimal 2MB per foto.`);
                                return;
                            }

                            if (file.type.match('image.*')) {
                                const reader = new FileReader();

                                reader.onload = function(e) {
                                    const div = document.createElement('div');
                                    div.className = 'col-md-3 mb-3';

                                    const card = document.createElement('div');
                                    card.className = 'card h-100 shadow-sm';

                                    const img = document.createElement('img');
                                    img.src = e.target.result;
                                    img.className = 'card-img-top';
                                    img.style.height = '200px';
                                    img.style.objectFit = 'cover';

                                    const cardBody = document.createElement('div');
                                    cardBody.className = 'card-body text-center p-2';

                                    const text = document.createElement('small');
                                    text.className = 'text-muted font-weight-bold';
                                    text.textContent = `Foto Baru ${index + 1}`;

                                    const fileName = document.createElement('div');
                                    fileName.className = 'text-truncate mt-1';
                                    fileName.style.fontSize = '11px';
                                    fileName.textContent = file.name;

                                    cardBody.appendChild(text);
                                    cardBody.appendChild(fileName);
                                    card.appendChild(img);
                                    card.appendChild(cardBody);
                                    div.appendChild(card);
                                    previewContainer.appendChild(div);
                                }

                                reader.readAsDataURL(file);
                            }
                        });
                    }
                });
            }

            // Konfirmasi delete ketika checking remove image
            const removeCheckboxes = document.querySelectorAll('input[name="remove_images[]"]');
            removeCheckboxes.forEach(checkbox => {
                checkbox.addEventListener('change', function() {
                    if (this.checked) {
                        const primaryRadio = document.querySelector(
                            `input[name="primary_image"][value="${this.value}"]`);
                        if (primaryRadio && primaryRadio.checked) {
                            if (!confirm(
                                    'Foto ini dipilih sebagai foto utama. Jika dihapus, foto lain akan menjadi foto utama. Lanjutkan?'
                                )) {
                                this.checked = false;
                            }
                        }
                    }
                });
            });

            // Form validation sebelum submit
            const form = document.querySelector('form');
            if (form) {
                form.addEventListener('submit', function(e) {
                    const dailyPrice = parseFloat(document.getElementById('daily_price').value);

                    if (!dailyPrice || dailyPrice <= 0) {
                        e.preventDefault();

                        // Show error styling
                        document.getElementById('daily_price').classList.add('is-invalid');

                        // Show Bootstrap alert
                        const alertHtml = `
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <strong>Error!</strong> Harga sewa per hari harus diisi dan lebih dari 0.
                                <button type="button" class="close" data-dismiss="alert">
                                    <span>&times;</span>
                                </button>
                            </div>
                        `;

                        // Insert alert at the top of the form
                        form.insertAdjacentHTML('afterbegin', alertHtml);

                        // Scroll to and focus the input
                        document.getElementById('daily_price').scrollIntoView({ behavior: 'smooth', block: 'center' });
                        document.getElementById('daily_price').focus();

                        return false;
                    }

                    // Ensure monthly price is calculated
                    calculateMonthlyPrice();
                });
            }
        });
    </script>

    <!-- Additional CSS for better visual feedback -->
    <style>
        .form-control.is-valid {
            border-color: #28a745;
            padding-right: calc(1.5em + 0.75rem);
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' width='8' height='8' viewBox='0 0 8 8'%3e%3cpath fill='%2328a745' d='m2.3 6.73.8-.8-.8-.8-1.4 1.4L3.7 9.3 8.3 4.7l-.8-.8L3.7 7.6z'/%3e%3c/svg%3e");
            background-repeat: no-repeat;
            background-position: right calc(0.375em + 0.1875rem) center;
            background-size: calc(0.75em + 0.375rem) calc(0.75em + 0.375rem);
        }

        .form-control.is-invalid {
            border-color: #dc3545;
            padding-right: calc(1.5em + 0.75rem);
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' fill='none' stroke='%23dc3545' viewBox='0 0 12 12'%3e%3ccircle cx='6' cy='6' r='4.5'/%3e%3cpath stroke-linejoin='round' d='M5.8 3.6h.4L6 6.5z'/%3e%3ccircle cx='6' cy='8.2' r='.6' fill='%23dc3545' stroke='none'/%3e%3c/svg%3e");
            background-repeat: no-repeat;
            background-position: right calc(0.375em + 0.1875rem) center;
            background-size: calc(0.75em + 0.375rem) calc(0.75em + 0.375rem);
        }

        #monthly_price_display {
            font-size: 1.1em;
            font-weight: bold;
        }

        .input-group-text {
            background-color: #f8f9fc;
            border-color: #d1d3e2;
            color: #5a5c69;
        }

        .card-img-top {
            transition: transform 0.2s;
        }

        .card-img-top:hover {
            transform: scale(1.05);
        }
    </style>

</x-admin-layout>
