<x-admin-layout>
    <x-slot name="title">Search Results for "{{ $query }}"</x-slot>

    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Search Results</h1>
    </div>

    <div class="row">
        <div class="col-12 mb-4">
            <div class="card shadow">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-search fa-sm"></i>
                        Search Results for: "{{ $query }}"
                    </h6>
                    <span class="badge badge-info">{{ $total }} results found</span>
                </div>
                <div class="card-body">
                    @if ($total > 0)
                        <!-- Search Form at the top of results -->
                        <div class="mb-4">
                            <form action="{{ route('search') }}" method="GET">
                                <div class="input-group">
                                    <input type="text" class="form-control" name="query"
                                        placeholder="Search again..." value="{{ $query }}">
                                    <div class="input-group-append">
                                        <button class="btn btn-primary" type="submit">
                                            <i class="fas fa-search"></i> Search
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>

                        <!-- Properties Results -->
                        @if ($results['properties']->count() > 0)
                            <div class="search-section mb-4">
                                <h5 class="border-bottom pb-2">
                                    <i class="fas fa-building"></i> Properties ({{ $results['properties']->count() }})
                                </h5>
                                <div class="list-group">
                                    @foreach ($results['properties'] as $property)
                                        <a href="{{ route('admin.properties.show', $property->id) }}"
                                            class="list-group-item list-group-item-action">
                                            <div class="d-flex w-100 justify-content-between">
                                                <h6 class="mb-1"><strong>{{ $property->name }}</strong></h6>
                                                <span
                                                    class="badge badge-{{ $property->status == 'available' ? 'success' : 'warning' }}">
                                                    {{ ucfirst($property->status) }}
                                                </span>
                                            </div>
                                            <p class="mb-1">{{ $property->address }}, {{ $property->city }}</p>
                                            <small>{{ $property->type }} • {{ $property->bedrooms }} Bed •
                                                {{ $property->bathrooms }} Bath • {{ number_format($property->size) }}
                                                m²</small>
                                        </a>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        <!-- Bookings Results -->
                        @if ($results['bookings']->count() > 0)
                            <div class="search-section mb-4">
                                <h5 class="border-bottom pb-2">
                                    <i class="fas fa-calendar-check"></i> Bookings
                                    ({{ $results['bookings']->count() }})
                                </h5>
                                <div class="list-group">
                                    @foreach ($results['bookings'] as $booking)
                                        <a href="{{ route('admin.bookings.show', $booking->id) }}"
                                            class="list-group-item list-group-item-action">
                                            <div class="d-flex w-100 justify-content-between">
                                                <h6 class="mb-1"><strong>{{ $booking->booking_code }}</strong></h6>
                                                <span
                                                    class="badge badge-{{ $booking->status == 'confirmed'
                                                        ? 'success'
                                                        : ($booking->status == 'pending'
                                                            ? 'warning'
                                                            : ($booking->status == 'cancelled'
                                                                ? 'danger'
                                                                : 'info')) }}">
                                                    {{ ucfirst($booking->status) }}
                                                </span>
                                            </div>
                                            <p class="mb-1">{{ $booking->property->name ?? 'Unknown Property' }}
                                                ({{ $booking->user->name ?? 'Unknown User' }})</p>
                                            <small>{{ $booking->start_date }} to {{ $booking->end_date }} •
                                                {{ $booking->duration_months }} month(s)</small>
                                        </a>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        <!-- Users Results -->
                        @if ($results['users']->count() > 0)
                            <div class="search-section mb-4">
                                <h5 class="border-bottom pb-2">
                                    <i class="fas fa-users"></i> Users ({{ $results['users']->count() }})
                                </h5>
                                <div class="list-group">
                                    @foreach ($results['users'] as $user)
                                        <a href="{{ route('admin.users.show', $user->id) }}"
                                            class="list-group-item list-group-item-action">
                                            <div class="d-flex w-100 justify-content-between">
                                                <h6 class="mb-1"><strong>{{ $user->name }}</strong></h6>
                                                <span class="badge badge-info">{{ $user->role }}</span>
                                            </div>
                                            <p class="mb-1">{{ $user->email }}</p>
                                            <small>Joined: {{ $user->created_at->format('d M Y') }}</small>
                                        </a>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        <!-- Payments Results -->
                        @if ($results['payments']->count() > 0)
                            <div class="search-section mb-4">
                                <h5 class="border-bottom pb-2">
                                    <i class="fas fa-money-bill-wave"></i> Payments
                                    ({{ $results['payments']->count() }})
                                </h5>
                                <div class="list-group">
                                    @foreach ($results['payments'] as $payment)
                                        <a href="{{ route('admin.payments.show', $payment->id) }}"
                                            class="list-group-item list-group-item-action">
                                            <div class="d-flex w-100 justify-content-between">
                                                <h6 class="mb-1"><strong>{{ $payment->payment_code }}</strong></h6>
                                                <span
                                                    class="badge badge-{{ $payment->status == 'verified' ? 'success' : ($payment->status == 'pending' ? 'warning' : 'danger') }}">
                                                    {{ ucfirst($payment->status) }}
                                                </span>
                                            </div>
                                            <p class="mb-1">Rp {{ number_format($payment->amount) }} •
                                                {{ $payment->payment_method }}</p>
                                            <small>Payment Date: {{ $payment->payment_date }}
                                        </a>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    @else
                        <div class="text-center py-5">
                            <i class="fas fa-search fa-4x text-gray-300 mb-3"></i>
                            <h5>No results found for "{{ $query }}"</h5>
                            <p class="text-muted">Try different keywords or check your spelling</p>

                            <!-- Search form for new search -->
                            <div class="col-md-6 mx-auto mt-4">
                                <form action="{{ route('search') }}" method="GET">
                                    <div class="input-group">
                                        <input type="text" class="form-control" name="query"
                                            placeholder="Search again...">
                                        <div class="input-group-append">
                                            <button class="btn btn-primary" type="submit">
                                                <i class="fas fa-search"></i> Search
                                            </button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-admin-layout>
