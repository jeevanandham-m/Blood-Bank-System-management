    @extends('layouts.app')

    @section('content')
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow-sm">
                    <div class="card-header bg-light p-3">
                        <h5 class="mb-0">{{ __('Donation Details') }}</h5>
                    </div>
                    @if ($donor)
                    <div class="card-body p-8">
                        <div class="mb-4">
                            <label class="form-label text-muted">{{ __('Donor Name') }}</label>
                            <div class="border-bottom pb-2">
                                <p class="mb-0 fs-5 fw-500">{{ $donor->donor_name }}</p>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label text-muted">{{ __('Contact Number') }}</label>
                            <div class="border-bottom pb-2">
                                <p class="mb-0 fs-5 fw-500">{{ $donor->contact_number }}</p>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label text-muted">{{ __('Blood Type') }}</label>
                            <div class="border-bottom pb-2">
                                <p class="mb-0 fs-5">{{ $donor->blood_type }}</p>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label text-muted">{{ __('Location') }}</label>
                            <div class="border-bottom pb-2">
                                <p class="mb-0 fs-5">{{ $donor->location }}</p>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label text-muted">{{ __('Health Assessment') }}</label>
                            <div class="border-bottom pb-2">
                                @if(is_array($donor->health_assessment) && count($donor->health_assessment))
                                <ul class="mb-0 ps-3">
                                    @foreach($donor->health_assessment as $item)
                                    <li>{{ucfirst(str_replace('_', ' ',$item)) }}</li>
                                    @endforeach
                                </ul>
                                @endif
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label text-muted">{{ __('Appointment Date') }}</label>
                            <div class="border-bottom pb-2">
                                <p class="mb-0 fs-5">{{ $donor->appointment_date->format('Y-m-d') }}</p>
                            </div>
                        </div>

                        @role('user')
                        <div class="mb-4">
                            <label class="form-label text-muted">{{ __('Last Donation Date') }}</label>
                            <div class="border-bottom pb-2">
                                <p class="mb-0 fs-5">{{ $donor->last_donation_date?->format('Y-m-d') ?? 'Not Applicable'}}</p>
                            </div>
                        </div>
                        @endrole

                        <div class="mb-4">
                            <label class="form-label text-muted">{{ __('Status') }}</label>
                            <div class="border-bottom pb-2">
                                <span class=" badge fs-6 px-3 py-2
                                            {{ $donor->approval_status === 'approved' ? 'bg-success' : 
                                            ($donor->approval_status === 'rejected' ? 'bg-danger' : 'bg-warning') }}">
                                    {{ $donor->approval_status }}
                                </span>
                            </div>
                        </div>
                        @role('user')
                        <div class="d-flex justify-content-end pt-2">
                            <a href="{{ route('home') }}" class="btn btn-secondary">{{ __('Back') }}</a>
                        </div>
                        @endrole
                        @role('admin')
                        <div class="pt-2 d-flex gap-2">
                            <form method="POST" action="{{ route('donor.approve', $donor) }}">
                                @csrf
                                @method('PUT')
                                <button class="btn btn-success" type="submit">
                                    <span class="material-icons align-middle me-1" style="font-size: 18px;">check_circle</span>
                                    {{ __('Approve') }}
                                </button>
                            </form>
                            <form method="POST" action="{{ route('donor.reject', $donor) }}">
                                @csrf
                                @method('PUT')
                                <button class="btn btn-danger" type="submit">
                                    <span class="material-icons align-middle me-1" style="font-size: 18px;">cancel</span>
                                    {{ __('Reject') }}
                                </button>
                            </form>
                        </div>
                        @endrole
                    </div>
                    @else
                    <div class="card-body p-8">
                        <div class="mb-6 pb-2">
                            <p class="fs-4 fw-500 pt-2">No Application found. </p>
                            <div class="pt-2">
                                <a href="{{ route('home') }}" class="btn btn-secondary">{{ __('Back') }}</a>
                            </div>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
    @endsection