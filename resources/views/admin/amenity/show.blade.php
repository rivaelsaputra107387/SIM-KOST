<x-admin-layout title="Detail Fasilitas">
    @push('styles')
    <style>
        .amenity-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 15px;
            padding: 2rem;
            color: white;
            margin-bottom: 2rem;
            box-shadow: 0 10px 30px rgba(102, 126, 234, 0.3);
        }

        .amenity-icon-container {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            border-radius: 20px;
            padding: 3rem;
            text-align: center;
            box-shadow: 0 15px 35px rgba(245, 87, 108, 0.3);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .amenity-icon-container::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
            animation: pulse 3s ease-in-out infinite;
        }

        @keyframes pulse {
            0%, 100% { transform: scale(1); opacity: 0.5; }
            50% { transform: scale(1.1); opacity: 0.8; }
        }

        .amenity-icon-container:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(245, 87, 108, 0.4);
        }

        .amenity-icon-container img {
            max-height: 180px;
            filter: drop-shadow(0 10px 20px rgba(0,0,0,0.2));
            position: relative;
            z-index: 1;
        }

        .amenity-icon-container .no-icon {
            position: relative;
            z-index: 1;
        }

        .stat-card {
            background: white;
            border-radius: 15px;
            padding: 1.5rem;
            box-shadow: 0 5px 20px rgba(0,0,0,0.08);
            transition: all 0.3s ease;
            border: none;
            margin-bottom: 1.5rem;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.15);
        }

        .stat-icon {
            width: 60px;
            height: 60px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            color: white;
            margin-bottom: 1rem;
        }

        .stat-icon.primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }

        .stat-icon.success {
            background: linear-gradient(135deg, #56ab2f 0%, #a8e063 100%);
        }

        .stat-icon.info {
            background: linear-gradient(135deg, #2193b0 0%, #6dd5ed 100%);
        }

        .stat-icon.warning {
            background: linear-gradient(135deg, #f2994a 0%, #f2c94c 100%);
        }

        .info-table {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 20px rgba(0,0,0,0.08);
        }

        .info-table th {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            font-weight: 600;
            padding: 1rem;
            border: none;
        }

        .info-table td {
            padding: 1rem;
            border-bottom: 1px solid #f0f0f0;
        }

        .info-table tr:last-child td {
            border-bottom: none;
        }

        .property-card {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 20px rgba(0,0,0,0.08);
            transition: all 0.3s ease;
            margin-bottom: 1.5rem;
        }

        .property-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.15);
        }

        .property-image {
            width: 100%;
            height: 200px;
            object-fit: cover;
            transition: transform 0.3s ease;
        }

        .property-card:hover .property-image {
            transform: scale(1.1);
        }

        .property-image-container {
            overflow: hidden;
            position: relative;
        }

        .property-badge {
            position: absolute;
            top: 10px;
            right: 10px;
            z-index: 1;
        }

        .btn-gradient-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            color: white;
            padding: 0.75rem 1.5rem;
            border-radius: 10px;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.3);
        }

        .btn-gradient-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(102, 126, 234, 0.4);
            color: white;
        }

        .btn-gradient-danger {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            border: none;
            color: white;
            padding: 0.75rem 1.5rem;
            border-radius: 10px;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 5px 15px rgba(245, 87, 108, 0.3);
        }

        .btn-gradient-danger:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(245, 87, 108, 0.4);
            color: white;
        }

        .btn-gradient-secondary {
            background: linear-gradient(135deg, #868f96 0%, #596164 100%);
            border: none;
            color: white;
            padding: 0.75rem 1.5rem;
            border-radius: 10px;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 5px 15px rgba(134, 143, 150, 0.3);
        }

        .btn-gradient-secondary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(134, 143, 150, 0.4);
            color: white;
        }

        .section-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: #2d3748;
            margin-bottom: 1.5rem;
            position: relative;
            padding-left: 1rem;
        }

        .section-title::before {
            content: '';
            position: absolute;
            left: 0;
            top: 50%;
            transform: translateY(-50%);
            width: 4px;
            height: 70%;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 2px;
        }

        .empty-state {
            text-align: center;
            padding: 4rem 2rem;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            border-radius: 15px;
        }

        .empty-state i {
            font-size: 5rem;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 1rem;
        }

        .badge-custom {
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-weight: 600;
            font-size: 0.875rem;
        }

        .property-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 1.5rem;
        }

        .property-info {
            padding: 1.5rem;
        }

        .property-title {
            font-size: 1.25rem;
            font-weight: 700;
            color: #2d3748;
            margin-bottom: 0.5rem;
        }

        .property-location {
            color: #718096;
            font-size: 0.875rem;
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .property-meta {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 1rem;
            padding-top: 1rem;
            border-top: 1px solid #e2e8f0;
        }
    </style>
    @endpush

    <!-- Header Section -->
    <div class="amenity-header">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h1 class="h2 mb-2 font-weight-bold">
                    <i class="fas fa-star mr-2"></i>Detail Fasilitas
                </h1>
                <p class="mb-0 opacity-75">Informasi lengkap tentang fasilitas {{ $amenity->name }}</p>
            </div>
            <div>
                <a href="{{ route('admin.amenities.edit', $amenity->id) }}" class="btn btn-light btn-gradient-primary mr-2">
                    <i class="fas fa-edit mr-1"></i> Edit
                </a>
                <a href="{{ route('admin.amenities.index') }}" class="btn btn-light btn-gradient-secondary">
                    <i class="fas fa-arrow-left mr-1"></i> Kembali
                </a>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Left Column - Amenity Info -->
        <div class="col-lg-4">
            <!-- Icon Display -->
            <div class="amenity-icon-container mb-4">
                @if ($amenity->icon)
                    <img src="{{ asset('storage/' . $amenity->icon) }}" alt="{{ $amenity->name }}" class="img-fluid">
                @else
                    <div class="no-icon text-white py-4">
                        <i class="fas fa-image fa-5x mb-3"></i>
                        <p class="h5 mb-0">Tidak ada icon tersedia</p>
                    </div>
                @endif
            </div>

            <!-- Statistics Cards -->
            <div class="stat-card">
                <div class="stat-icon success">
                    <i class="fas fa-home"></i>
                </div>
                <h3 class="h2 font-weight-bold mb-1">{{ $amenity->properties->count() }}</h3>
                <p class="text-muted mb-0">Total Properti</p>
            </div>

            <div class="stat-card">
                <div class="stat-icon info">
                    <i class="fas fa-calendar-alt"></i>
                </div>
                <h6 class="font-weight-bold mb-1">Dibuat Pada</h6>
                <p class="text-muted mb-0">{{ $amenity->created_at->format('d M Y, H:i') }}</p>
            </div>

            <div class="stat-card">
                <div class="stat-icon warning">
                    <i class="fas fa-clock"></i>
                </div>
                <h6 class="font-weight-bold mb-1">Terakhir Diperbarui</h6>
                <p class="text-muted mb-0">{{ $amenity->updated_at->format('d M Y, H:i') }}</p>
            </div>

            <!-- Information Table -->
            <div class="info-table mb-4">
                <table class="table mb-0">
                    <tr>
                        <th style="width: 40%;">ID Fasilitas</th>
                        <td><span class="badge badge-custom badge-primary">#{{ $amenity->id }}</span></td>
                    </tr>
                    <tr>
                        <th>Nama Fasilitas</th>
                        <td><strong>{{ $amenity->name }}</strong></td>
                    </tr>
                </table>
            </div>

            <!-- Delete Button -->
            <form action="{{ route('admin.amenities.destroy', $amenity->id) }}" method="POST" class="w-100">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-gradient-danger btn-block" 
                    onclick="return confirm('Apakah Anda yakin ingin menghapus fasilitas ini?')">
                    <i class="fas fa-trash mr-2"></i> Hapus Fasilitas
                </button>
            </form>
        </div>

        <!-- Right Column - Related Properties -->
        <div class="col-lg-8">
            <h2 class="section-title">Properti Terkait</h2>
            
            @if ($amenity->properties->count() > 0)
                <div class="property-grid">
                    @foreach ($amenity->properties as $property)
                        <div class="property-card">
                            <div class="property-image-container">
                                @if ($property->images->where('is_primary', true)->first())
                                    <img src="{{ asset('storage/' . $property->images->where('is_primary', true)->first()->image_path) }}" 
                                         alt="{{ $property->name }}" 
                                         class="property-image">
                                @else
                                    <div class="property-image d-flex align-items-center justify-content-center bg-light">
                                        <i class="fas fa-image fa-3x text-muted"></i>
                                    </div>
                                @endif
                                
                                <div class="property-badge">
                                    @if ($property->status == 'available')
                                        <span class="badge badge-success badge-custom">Tersedia</span>
                                    @elseif($property->status == 'booked')
                                        <span class="badge badge-warning badge-custom">Disewa</span>
                                    @elseif($property->status == 'maintenance')
                                        <span class="badge badge-danger badge-custom">Maintenance</span>
                                    @endif
                                </div>
                            </div>
                            
                            <div class="property-info">
                                <h3 class="property-title">{{ $property->name }}</h3>
                                <div class="property-location">
                                    <i class="fas fa-map-marker-alt"></i>
                                    <span>{{ $property->city }}, {{ $property->province }}</span>
                                </div>
                                
                                <div class="property-meta">
                                    <span class="badge badge-custom badge-info">{{ $property->type }}</span>
                                    <a href="{{ route('admin.properties.show', $property->id) }}" 
                                       class="btn btn-sm btn-gradient-primary">
                                        <i class="fas fa-eye mr-1"></i> Detail
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="empty-state">
                    <i class="fas fa-home"></i>
                    <h4 class="font-weight-bold mb-2">Belum Ada Properti</h4>
                    <p class="text-muted mb-0">Belum ada properti yang menggunakan fasilitas ini</p>
                </div>
            @endif
        </div>
    </div>
</x-admin-layout>
