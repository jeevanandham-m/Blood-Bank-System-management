@extends('layouts.app')

@section('content')

<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span class="fw-semibold">{{ __('View Inventories') }}</span>

                    <form class="d-flex gap-2" method="GET" action="{{ route('inventory.index') }}">
                        <div style="min-width: 150px;">
                            <select name="blood_type" class="form-select" onchange="this.form.submit()">
                                <option value="">Blood Type</option>
                                <option value="A+" {{ request('blood_type') == 'A+' ? 'selected' : '' }}>A+</option>
                                <option value="A-" {{ request('blood_type') == 'A-' ? 'selected' : '' }}>A-</option>
                                <option value="B+" {{ request('blood_type') == 'B+' ? 'selected' : '' }}>B+</option>
                                <option value="B-" {{ request('blood_type') == 'B-' ? 'selected' : '' }}>B-</option>
                                <option value="AB+" {{ request('blood_type') == 'AB+' ? 'selected' : '' }}>AB+</option>
                                <option value="AB-" {{ request('blood_type') == 'AB-' ? 'selected' : '' }}>AB-</option>
                                <option value="O+" {{ request('blood_type') == 'O+' ? 'selected' : '' }}>O+</option>
                                <option value="O-" {{ request('blood_type') == 'O-' ? 'selected' : '' }}>O-</option>
                            </select>
                        </div>
                        <div style="min-width: 150px;">
                            <select name="status" class="form-select" onchange="this.form.submit()">
                                <option value="">Status</option>
                                <option value="available" {{ request('status') == 'available' ? 'selected' : '' }}>Available</option>
                                <option value="used" {{ request('status') == 'used' ? 'selected' : '' }}>Used</option>
                                <option value="expired" {{ request('status') == 'expired' ? 'selected' : '' }}>Expired</option>
                            </select>
                        </div>
                    </form>
                </div>

                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Blood Type</th>
                                    <th>Quantity</th>
                                    <th>Donated At</th>
                                    <th>Expires in Days</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($inventories as $donation)
                                <tr>
                                    <td>{{ $donation->blood_type }}</td>
                                    <td>{{ $donation->quantity }}</td>
                                    <td>{{ $donation->donated_at->format('Y-m-d') }}</td>
                                    <td>{{ now()->greaterThan($donation->expires_at)?0:now()->startOfDay()->diffInDay($donation->expires_at)}}</td>
                                    <td>
                                        <span class=" badge fs-6 px-3 py-2
                                        {{ $donation->status === 'available' ? 'bg-success' : 
                                        ($donation->status=== 'expired'? 'bg-danger' : 'bg-warning') }}">
                                            {{ $donation->status }}
                                        </span>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="text-center">No Inventory found.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="px-3">
                    {{ $inventories->links('pagination::bootstrap-5')}}
                </div>
                <div class="d-flex justify-content-start mx-3 mb-3">

                    <a href="{{ route('home') }}" class="btn btn-outline-secondary btn-lg px-3">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-house-door me-2" viewBox="0 0 16 16">
                            <path d="M8.354 1.146a.5.5 0 0 0-.708 0l-6 6A.5.5 0 0 0 1.5 7.5v7a.5.5 0 0 0 .5.5h4.5a.5.5 0 0 0 .5-.5v-4h2v4a.5.5 0 0 0 .5.5H14a.5.5 0 0 0 .5-.5v-7a.5.5 0 0 0-.146-.354L13 5.793V2.5a.5.5 0 0 0-.5-.5h-1a.5.5 0 0 0-.5.5v1.293L8.354 1.146zM2.5 14V7.707l5.5-5.5 5.5 5.5V14H10v-4a.5.5 0 0 0-.5-.5h-3a.5.5 0 0 0-.5.5v4H2.5z" />
                        </svg>
                        Return to Home
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection