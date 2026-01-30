@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-body text-center py-4">
                    <h2 class="card-title mb-2">
                        <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" fill="currentColor" class="bi bi-droplet-fill text-danger me-2" viewBox="0 0 16 16">
                            <path d="M8 16a6 6 0 0 0 6-6c0-1.655-1.122-2.904-2.432-4.362C10.254 4.176 8.75 2.503 8 0c0 0-6 5.686-6 10a6 6 0 0 0 6 6ZM6.646 4.646l.708.708c-.29.29-1.128 1.311-1.907 2.87l-.894-.448c.82-1.641 1.717-2.753 2.093-3.13Z" />
                        </svg>
                        Add Blood Inventory
                    </h2>
                    <p class="text-muted mb-0">Record new blood donation to inventory</p>
                </div>
            </div>

            @if (session('success'))
            <div class="alert alert-success alert-dismissible" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            @endif

            @if (session('error'))
            <div class="alert alert-danger alert-dismissible" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            @endif
            <div class="card shadow-sm border-0">
                <div class="card-body p-4">
                    <form method="POST" action="{{ route('inventory.store') }}">
                        @csrf

                        <div class="mb-4">
                            <label for="donor_id" class="form-label fw-semibold">Donor ID</label>
                            <input
                                type="number"
                                class="form-control form-control-lg @error('donor_id') is-invalid @enderror"
                                id="donor_id"
                                name="donor_id"
                                placeholder="Enter donor ID number"
                                value="{{ old('donor_id') }}">
                            @error('donor_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="form-text text-muted">Enter the unique ID of the donor</small>
                        </div>

                        <div class="mb-4">
                            <label for="blood_type" class="form-label fw-semibold">Blood Type</label>
                            <select
                                class="form-select form-select-lg @error('blood_type') is-invalid @enderror"
                                id="blood_type"
                                name="blood_type">
                                <option value="" disabled selected>Select blood type</option>
                                <option value="O+" {{ old('blood_type') == 'O+' ? 'selected' : '' }}>O+ (O Positive)</option>
                                <option value="O-" {{ old('blood_type') == 'O-' ? 'selected' : '' }}>O- (O Negative)</option>
                                <option value="A+" {{ old('blood_type') == 'A+' ? 'selected' : '' }}>A+ (A Positive)</option>
                                <option value="A-" {{ old('blood_type') == 'A-' ? 'selected' : '' }}>A- (A Negative)</option>
                                <option value="B+" {{ old('blood_type') == 'B+' ? 'selected' : '' }}>B+ (B Positive)</option>
                                <option value="B-" {{ old('blood_type') == 'B-' ? 'selected' : '' }}>B- (B Negative)</option>
                                <option value="AB+" {{ old('blood_type') == 'AB+' ? 'selected' : '' }}>AB+ (AB Positive)</option>
                                <option value="AB-" {{ old('blood_type') == 'AB-' ? 'selected' : '' }}>AB- (AB Negative)</option>
                            </select>
                            @error('blood_type')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="quantity" class="form-label fw-semibold">Quantity (Unit)</label>
                            <input
                                type="number"
                                class="form-control form-control-lg @error('quantity') is-invalid @enderror"
                                id="quantity"
                                name="quantity"
                                placeholder="Enter number of units"
                                min="1"
                                value="{{ old('quantity') }}"> 
                            @error('quantity')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <p class="text-muted small mb-1">Usually 1 unit is safe to donate.</p>
                        </div>
                        <div class="d-grid gap-2 mb-3">
                            <button type="submit" class="btn btn-danger btn-lg">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" class="bi bi-check-circle me-2" viewBox="0 0 16 16">
                                    <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14zm0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16z" />
                                    <path d="M10.97 4.97a.235.235 0 0 0-.02.022L7.477 9.417 5.384 7.323a.75.75 0 0 0-1.06 1.06L6.97 11.03a.75.75 0 0 0 1.079-.02l3.992-4.99a.75.75 0 0 0-1.071-1.05z" />
                                </svg>
                                Add to Inventory
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="d-flex gap-3 justify-content-between mt-4">
                <a href="{{ route('home') }}" class="btn btn-outline-secondary btn-lg flex-fill">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-house-door me-2" viewBox="0 0 16 16">
                        <path d="M8.354 1.146a.5.5 0 0 0-.708 0l-6 6A.5.5 0 0 0 1.5 7.5v7a.5.5 0 0 0 .5.5h4.5a.5.5 0 0 0 .5-.5v-4h2v4a.5.5 0 0 0 .5.5H14a.5.5 0 0 0 .5-.5v-7a.5.5 0 0 0-.146-.354L13 5.793V2.5a.5.5 0 0 0-.5-.5h-1a.5.5 0 0 0-.5.5v1.293L8.354 1.146zM2.5 14V7.707l5.5-5.5 5.5 5.5V14H10v-4a.5.5 0 0 0-.5-.5h-3a.5.5 0 0 0-.5.5v4H2.5z" />
                    </svg>
                    Home
                </a>
                <a href="{{ route('inventory.index')}}" class="btn btn-outline-primary btn-lg flex-fill">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-archive me-2" viewBox="0 0 16 16">
                        <path d="M0 2a1 1 0 0 1 1-1h14a1 1 0 0 1 1 1v2a1 1 0 0 1-1 1v7.5a2.5 2.5 0 0 1-2.5 2.5h-9A2.5 2.5 0 0 1 1 12.5V5a1 1 0 0 1-1-1V2zm2 3v7.5A1.5 1.5 0 0 0 3.5 14h9a1.5 1.5 0 0 0 1.5-1.5V5H2zm13-3H1v2h14V2zM5 7.5a.5.5 0 0 1 .5-.5h5a.5.5 0 0 1 0 1h-5a.5.5 0 0 1-.5-.5z" />
                    </svg>
                    View Inventory
                </a>
            </div>
        </div>
    </div>
</div>
@endsection