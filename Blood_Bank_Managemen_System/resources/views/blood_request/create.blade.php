@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-body text-center py-4">
                    <h2 class="card-title mb-2">
                        <span class="material-icons text-danger align-middle" style="font-size: 36px;">medical_services</span>
                        Request Blood
                    </h2>
                    <p class="text-muted mb-0">Submit your blood requirement request</p>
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
                    <form method="POST" action="{{ route('blood-request.store') }}">
                        @csrf

                        <div class="mb-4">
                            <label for="requested_blood_type" class="form-label fw-semibold">
                                Blood Type
                            </label>
                            <select 
                                class="form-select form-select-lg @error('requested_blood_type') is-invalid @enderror" 
                                id="requested_blood_type"
                                name="requested_blood_type" 
                                required>
                                <option value="" disabled selected>Select required blood type</option>
                                <option value="O+" {{ old('requested_blood_type') == 'O+' ? 'selected' : '' }}>O+ (O Positive)</option>
                                <option value="O-" {{ old('requested_blood_type') == 'O-' ? 'selected' : '' }}>O- (O Negative)</option>
                                <option value="A+" {{ old('requested_blood_type') == 'A+' ? 'selected' : '' }}>A+ (A Positive)</option>
                                <option value="A-" {{ old('requested_blood_type') == 'A-' ? 'selected' : '' }}>A- (A Negative)</option>
                                <option value="B+" {{ old('requested_blood_type') == 'B+' ? 'selected' : '' }}>B+ (B Positive)</option>
                                <option value="B-" {{ old('requested_blood_type') == 'B-' ? 'selected' : '' }}>B- (B Negative)</option>
                                <option value="AB+" {{ old('requested_blood_type') == 'AB+' ? 'selected' : '' }}>AB+ (AB Positive)</option>
                                <option value="AB-" {{ old('requested_blood_type') == 'AB-' ? 'selected' : '' }}>AB- (AB Negative)</option>
                            </select>
                            @error('requested_blood_type')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="form-text text-muted">Select the blood type you need</small>
                        </div>

                        <div class="mb-4">
                            <label for="quantity" class="form-label fw-semibold">
                                Quantity (Units)
                            </label>
                            <input 
                                type="number" 
                                class="form-control form-control-lg @error('quantity') is-invalid @enderror" 
                                id="quantity"
                                name="quantity" 
                                placeholder="Enter number of units required" 
                                min="1"
                                step="1"
                                value="{{ old('quantity') }}">
                            @error('quantity')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="form-text text-muted">How many units do you need?</small>
                        </div>

                        <div class="mb-4">
                            <label for="location" class="form-label fw-semibold">
                                Location
                            </label>
                            <input 
                                type="text" 
                                class="form-control form-control-lg @error('location') is-invalid @enderror" 
                                id="location"
                                name="location" 
                                placeholder="Enter hospital or delivery location" 
                                value="{{ old('location') }}">
                            @error('location')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="form-text text-muted">city, or full address</small>
                        </div>

                        <div class="d-grid gap-2 mb-3">
                            <button type="submit" class="btn btn-danger btn-lg">
                                <span class="material-icons align-middle me-2" style="font-size: 20px;">send</span>
                                Submit Blood Request
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="d-flex gap-3 justify-content-between mt-4">
                <a href="{{ route('home') }}" class="btn btn-outline-secondary btn-lg flex-fill">
                    <span class="material-icons align-middle me-2" style="font-size: 18px;">arrow_back</span>
                    Back to Home
                </a>
                <a href="{{ route('blood-request.history') }}" class="btn btn-outline-primary btn-lg flex-fill">
                    <span class="material-icons align-middle me-2" style="font-size: 18px;">list</span>
                    My Requests
                </a>
            </div>
        </div>
    </div>
</div>
@endsection