<x-admin-layout title="Tambah Property Baru">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Tambah Property Baru</h1>
        <a href="{{ route('admin.properties.index') }}" class="d-none d-sm-inline-block btn btn-secondary shadow-sm">
            <i class="fas fa-arrow-left fa-sm text-white-50"></i> Kembali
        </a>
    </div>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Form Tambah Property</h6>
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

            <form action="{{ route('admin.properties.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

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
                                        value="{{ old('name') }}" required>
                                </div>

                                <div class="form-group">
                                    <label for="description">Deskripsi</label>
                                    <textarea class="form-control" id="description" name="description" rows="5">{{ old('description') }}</textarea>
                                </div>

                                <div class="form-group">
                                    <label for="type">Tipe Property <span class="text-danger">*</span></label>
                                    <select class="form-control" id="type" name="type" required
                                        onchange="showDescription()">
                                        <option value="">Pilih Tipe</option>
                                        @foreach ($propertyTypes as $type)
                                            <option value="{{ $type }}"
                                                {{ old('type') == $type ? 'selected' : '' }}>{{ $type }}
                                            </option>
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
                                                {{ old('class_type') == $key ? 'selected' : '' }}>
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
                                                {{ old('status') == $status ? 'selected' : '' }}>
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
                                        value="{{ old('available_from') }}">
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
                                        value="{{ old('address') }}" required>
                                </div>

                                <div class="form-group">
                                    <label for="city">Kota <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="city" name="city"
                                        value="{{ old('city') }}" required>
                                </div>

                                <div class="form-group">
                                    <label for="province">Provinsi <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="province" name="province"
                                        value="{{ old('province') }}" required>
                                </div>

                                <div class="form-group">
                                    <label for="postal_code">Kode Pos</label>
                                    <input type="text" class="form-control" id="postal_code" name="postal_code"
                                        value="{{ old('postal_code') }}">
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
                                        value="{{ old('size') }}" min="1" required>
                                </div>

                                <div class="form-group">
                                    <label for="bedrooms">Jumlah Kamar Tidur <span
                                            class="text-danger">*</span></label>
                                    <input type="number" class="form-control" id="bedrooms" name="bedrooms"
                                        value="{{ old('bedrooms', 1) }}" min="0" required>
                                </div>

                                <div class="form-group">
                                    <label for="bathrooms">Jumlah Kamar Mandi <span
                                            class="text-danger">*</span></label>
                                    <input type="number" class="form-control" id="bathrooms" name="bathrooms"
                                        value="{{ old('bathrooms', 1) }}" min="0" required>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Informasi Harga -->
                    <div class="col-md-6">
                        <div class="card mb-4">
                            <div class="card-header">
                                <h6 class="font-weight-bold text-primary mb-0">Harga</h6>
                            </div>
                            <div class="card-body">
                                <!-- INPUT HARGA HARIAN (yang diisi admin) -->
                                <div class="form-group">
                                    <label for="daily_price">Harga Sewa Per Hari (Rp) <span
                                            class="text-danger">*</span></label>
                                    <input type="number" class="form-control" id="daily_price" name="daily_price"
                                        value="{{ old('daily_price') }}" min="0" step="0.01" required
                                        oninput="calculateMonthlyPrice()">
                                    <small class="text-muted">Masukkan harga per hari</small>
                                </div>

                                <!-- DISPLAY HARGA BULANAN (otomatis calculate, readonly) -->
                                <div class="form-group">
                                    <label for="monthly_price_display">Harga Sewa Bulanan (30 hari)</label>
                                    <input type="text" class="form-control bg-light" id="monthly_price_display"
                                        readonly placeholder="Akan dihitung otomatis">
                                    <small class="text-muted">Otomatis: Harga Harian × 30 hari</small>
                                </div>

                                <!-- HIDDEN INPUT untuk menyimpan monthly_price -->
                                <input type="hidden" id="monthly_price" name="monthly_price"
                                    value="{{ old('monthly_price') }}">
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
                                    <input type="hidden" name="is_furnished" value="0">
                                    <input type="checkbox" class="custom-control-input" id="is_furnished"
                                        name="is_furnished" value="1"
                                        {{ old('is_furnished') ? 'checked' : '' }}>
                                    <label class="custom-control-label" for="is_furnished">Furnished</label>
                                </div>

                                <div class="custom-control custom-checkbox mb-3">
                                    <input type="hidden" name="has_ac" value="0">
                                    <input type="checkbox" class="custom-control-input" id="has_ac"
                                        name="has_ac" value="1" {{ old('has_ac') ? 'checked' : '' }}>
                                    <label class="custom-control-label" for="has_ac">AC</label>
                                </div>

                                <div class="custom-control custom-checkbox mb-3">
                                    <input type="hidden" name="has_water_heater" value="0">
                                    <input type="checkbox" class="custom-control-input" id="has_water_heater"
                                        name="has_water_heater" value="1"
                                        {{ old('has_water_heater') ? 'checked' : '' }}>
                                    <label class="custom-control-label" for="has_water_heater">Water Heater</label>
                                </div>

                                <div class="custom-control custom-checkbox mb-3">
                                    <input type="hidden" name="has_wifi" value="0">
                                    <input type="checkbox" class="custom-control-input" id="has_wifi"
                                        name="has_wifi" value="1" {{ old('has_wifi') ? 'checked' : '' }}>
                                    <label class="custom-control-label" for="has_wifi">WiFi</label>
                                </div>

                                <div class="custom-control custom-checkbox mb-3">
                                    <input type="hidden" name="has_parking" value="0">
                                    <input type="checkbox" class="custom-control-input" id="has_parking"
                                        name="has_parking" value="1" {{ old('has_parking') ? 'checked' : '' }}>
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
                                                    {{ in_array($amenity->id, old('amenities', [])) ? 'checked' : '' }}>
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
                        <div class="form-group">
                            <label for="images">Upload Foto (Maksimal 5 foto, ukuran maks. 2MB per foto)</label>
                            <input type="file" class="form-control-file" id="images" name="images[]" multiple
                                accept="image/jpeg,image/png,image/jpg">
                            <small class="form-text text-muted">Foto pertama yang diupload akan menjadi foto utama
                                property.</small>
                        </div>

                        <div id="preview-container" class="row mt-3">
                            <!-- Preview images will be shown here -->
                        </div>
                    </div>
                </div>

                <div class="text-center">
                    <button type="submit" class="btn btn-primary btn-lg px-5">
                        <i class="fas fa-save mr-2"></i>Simpan Property
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Function to calculate monthly price in real-time
        function calculateMonthlyPrice() {
            const dailyPriceInput = document.getElementById('daily_price');
            const monthlyPriceDisplay = document.getElementById('monthly_price_display');
            const monthlyPriceHidden = document.getElementById('monthly_price');

            const dailyPrice = parseFloat(dailyPriceInput.value) || 0;
            const monthlyPrice = dailyPrice * 30;

            // Format currency for display (Indonesian Rupiah format)
            if (monthlyPrice > 0) {
                monthlyPriceDisplay.value = 'Rp ' + monthlyPrice.toLocaleString('id-ID');
            } else {
                monthlyPriceDisplay.value = '';
            }

            // Update hidden input for form submission
            monthlyPriceHidden.value = monthlyPrice;
        }

        // Function to format number as currency while typing
        function formatCurrency(input) {
            // Remove all non-numeric characters except decimal point
            let value = input.value.replace(/[^0-9.]/g, '');

            // Ensure only one decimal point
            const parts = value.split('.');
            if (parts.length > 2) {
                value = parts[0] + '.' + parts.slice(1).join('');
            }

            // Update the input value
            input.value = value;

            // Trigger monthly price calculation
            calculateMonthlyPrice();
        }

        document.addEventListener('DOMContentLoaded', function() {
            const dailyPriceInput = document.getElementById('daily_price');

            // Add event listeners for real-time calculation
            if (dailyPriceInput) {
                // Calculate on input (real-time as user types)
                dailyPriceInput.addEventListener('input', function() {
                    formatCurrency(this);
                });

                // Calculate on change (when user leaves the field)
                dailyPriceInput.addEventListener('change', calculateMonthlyPrice);

                // Calculate on keyup (backup for better responsiveness)
                dailyPriceInput.addEventListener('keyup', calculateMonthlyPrice);

                // Initial calculation on page load (in case there's an old value)
                calculateMonthlyPrice();
            }

            // Initialize CKEditor for rich text description
            if (typeof ClassicEditor !== 'undefined') {
                ClassicEditor
                    .create(document.querySelector('#description'))
                    .catch(error => {
                        console.error('CKEditor Error:', error);
                    });
            }

            // Image preview functionality
            const imageInput = document.getElementById('images');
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
                            // Check file size (2MB = 2 * 1024 * 1024 bytes)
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
                                    text.className = 'text-muted';
                                    text.textContent = index === 0 ? 'Foto Utama' :
                                        `Foto ${index + 1}`;

                                    // Add file name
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

            // Form validation before submit
            const form = document.querySelector('form');
            if (form) {
                form.addEventListener('submit', function(e) {
                    const dailyPrice = parseFloat(document.getElementById('daily_price').value);

                    if (!dailyPrice || dailyPrice <= 0) {
                        e.preventDefault();
                        alert('Harga sewa per hari harus diisi dan lebih dari 0');
                        document.getElementById('daily_price').focus();
                        return false;
                    }

                    // Ensure monthly price is calculated before submit
                    calculateMonthlyPrice();
                });
            }
        });

        // Additional utility function to clear price fields
        function clearPriceFields() {
            document.getElementById('daily_price').value = '';
            document.getElementById('monthly_price_display').value = '';
            document.getElementById('monthly_price').value = '';
        }

        // Function to set daily price programmatically (useful for editing)
        function setDailyPrice(price) {
            const dailyPriceInput = document.getElementById('daily_price');
            if (dailyPriceInput) {
                dailyPriceInput.value = price;
                calculateMonthlyPrice();
            }
        }
    </script>

</x-admin-layout>
