@extends('layouts.app')

@section('content')

<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">{{__('Donate Now')}}</div>

                <div class="card-body">

                    @if (session('error'))
                    <div class="alert alert-danger" role="alert">
                        {{ session('error') }}
                    </div>
                    @endif

                    <form method="POST" action="{{ route('donor.store') }}">
                        @csrf

                        <!-- Donor Name -->
                        <div class="mb-3">
                            <label for="donor_name" class="form-label">Donor Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('donor_name') is-invalid @enderror"
                                id="donor_name" name="donor_name" value="{{ old('donor_name', $donor->donor_name ?? '') }}" required>
                            @error('donor_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Contact Number -->
                        <div class="mb-3">
                            <label for="contact_number" class="form-label">Contact Number <span class="text-danger">*</span></label>
                            <input type="tel" class="form-control @error('contact_number') is-invalid @enderror"
                                id="contact_number" name="contact_number" value="{{ old('contact_number', $donor->contact_number ?? '') }}" required>
                            @error('contact_number')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Blood Type -->
                        <div class="mb-3">
                            <label for="blood_type" class="form-label">Blood Type <span class="text-danger">*</span></label>
                            <select class="form-select @error('blood_type') is-invalid @enderror"
                                id="blood_type" name="blood_type" required>
                                <option value="">Select Blood Type</option>
                                @php
                                $selectedblood = old('blood_type', $donor->blood_type ?? '')
                                @endphp
                                <option value="A-" {{ $selectedblood == 'A-' ? 'selected' : '' }}>A-</option>
                                <option value="B+" {{ $selectedblood == 'B+' ? 'selected' : '' }}>B+</option>
                                <option value="B-" {{ $selectedblood == 'B-' ? 'selected' : '' }}>B-</option>
                                <option value="AB+" {{ $selectedblood == 'AB+' ? 'selected' : '' }}>AB+</option>
                                <option value="AB-" {{ $selectedblood == 'AB-' ? 'selected' : '' }}>AB-</option>
                                <option value="O+" {{ $selectedblood == 'O+' ? 'selected' : '' }}>O+</option>
                                <option value="O-" {{ $selectedblood == 'O-' ? 'selected' : '' }}>O-</option>
                                <option value="A+" {{ $selectedblood == 'A+' ? 'selected' : '' }}>A+</option>
                            </select>
                            @error('blood_type')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Location -->
                        <div class="mb-3">
                            <label for="location" class="form-label">Location <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('location') is-invalid @enderror"
                                id="location" name="location" value="{{ old('location', $donor->location ?? '')}}"
                                placeholder="City, State" required>
                            @error('location')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Health Assessment -->
                        <div class="mb-3">
                            <label class="form-label">Health Assessment <span class="text-danger">*</span></label>
                            <p class="text-muted small">Please confirm the following:</p>

                            <div class="form-check mb-2">
                                <input class="form-check-input @error('health_assessment') is-invalid @enderror"
                                    type="checkbox" name="health_assessment[]" value="age_eligible"
                                    id="age_eligible" {{ is_array(old('health_assessment')) && in_array('age_eligible', old('health_assessment')) ? 'checked' : '' }}>
                                <label class="form-check-label" for="age_eligible">
                                    I am between 18-65 years of age
                                </label>
                            </div>

                            <div class="form-check mb-2">
                                <input class="form-check-input" type="checkbox" name="health_assessment[]"
                                    value="weight_eligible" id="weight_eligible"
                                    {{ is_array(old('health_assessment')) && in_array('weight_eligible', old('health_assessment')) ? 'checked' : '' }}>
                                <label class="form-check-label" for="weight_eligible">
                                    I weigh at least 50 kg
                                </label>
                            </div>

                            <div class="form-check mb-2">
                                <input class="form-check-input" type="checkbox" name="health_assessment[]"
                                    value="good_health" id="good_health"
                                    {{ is_array(old('health_assessment')) && in_array('good_health', old('health_assessment')) ? 'checked' : '' }}>
                                <label class="form-check-label" for="good_health">
                                    I am in good general health
                                </label>
                            </div>

                            <div class="form-check mb-2">
                                <input class="form-check-input" type="checkbox" name="health_assessment[]"
                                    value="no_illness" id="no_illness"
                                    {{ is_array(old('health_assessment')) && in_array('no_illness', old('health_assessment')) ? 'checked' : '' }}>
                                <label class="form-check-label" for="no_illness">
                                    I have not had any cold, flu, or infection in the past week
                                </label>
                            </div>

                            <div class="form-check mb-2">
                                <input class="form-check-input" type="checkbox" name="health_assessment[]"
                                    value="no_chronic_disease" id="no_chronic_disease"
                                    {{ is_array(old('health_assessment')) && in_array('no_chronic_disease', old('health_assessment')) ? 'checked' : '' }}>
                                <label class="form-check-label" for="no_chronic_disease">
                                    I do not have any chronic diseases (diabetes, heart disease, etc.)
                                </label>
                            </div>

                            <div class="form-check mb-2">
                                <input class="form-check-input" type="checkbox" name="health_assessment[]"
                                    value="not_pregnant" id="not_pregnant"
                                    {{ is_array(old('health_assessment')) && in_array('not_pregnant', old('health_assessment')) ? 'checked' : '' }}>
                                <label class="form-check-label" for="not_pregnant">
                                    I am not pregnant or breastfeeding
                                </label>
                            </div>

                            @error('health_assessment')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Appointment Date -->
                        <div class="mb-3">
                            <label for="appointment_date" class="form-label">Preferred Appointment Date <span class="text-danger">*</span></label>
                            <input type="date" class="form-control @error('appointment_date') is-invalid @enderror"
                                id="appointment_date" name="appointment_date"
                                value="{{ old('appointment_date') }}"
                                min="{{ date('Y-m-d') }}" required>
                            @error('appointment_date')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Submit Button -->
                        <div class="d-grid gap-3">
                            <button type="submit" class="btn btn-primary">Submit Donation Request</button>
                        </div>
                    </form>
                    <div class="mt-3 text-center">
                        <a href="{{ route('home') }}" class="btn btn-outline-secondary btn-lg flex-fill">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-house-door me-2" viewBox="0 0 16 16">
                                <path d="M8.354 1.146a.5.5 0 0 0-.708 0l-6 6A.5.5 0 0 0 1.5 7.5v7a.5.5 0 0 0 .5.5h4.5a.5.5 0 0 0 .5-.5v-4h2v4a.5.5 0 0 0 .5.5H14a.5.5 0 0 0 .5-.5v-7a.5.5 0 0 0-.146-.354L13 5.793V2.5a.5.5 0 0 0-.5-.5h-1a.5.5 0 0 0-.5.5v1.293L8.354 1.146zM2.5 14V7.707l5.5-5.5 5.5 5.5V14H10v-4a.5.5 0 0 0-.5-.5h-3a.5.5 0 0 0-.5.5v4H2.5z" />
                            </svg>
                            Back to Home
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection