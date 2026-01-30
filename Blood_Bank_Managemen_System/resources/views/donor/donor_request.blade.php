@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-12">
            @if (session('success'))
            <div class="alert alert-success mx-auto" role="alert">
                {{ session('success') }}
            </div>
            @endif

            @if (session('error'))
            <div class="alert alert-danger mx-auto">
                {{ session('error') }}
            </div>
            @endif

            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span>{{ __('Donor Request') }}</span>
                    <a class="btn btn-secondary" href="{{ route('home') }}">Back</a>
                </div>

                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Donor Name</th>
                                    <th>Contact Number</th>
                                    <th>Blood Type</th>
                                    <th>Appointment Date</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($donors as $donation)
                                <tr>
                                    <td>{{ $donation->donor_name }}</td>
                                    <td>{{ $donation->contact_number }}</td>
                                    <td>{{ $donation->blood_type }}</td>
                                    <td>{{ $donation->appointment_date?->format('Y-m-d') ?? 'N/A' }}</td>
                                    <td>
                                        <span class="badge fs-6 px-3 py-2 bg-warning">
                                            {{ $donation->approval_status }}
                                        </span>
                                    </td>
                                    <td>
                                        <a href="{{ route('donor.show',  $donation) }}" class="btn btn-warning btn-sm">show</a>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="text-center">No Donation found.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="px-3">
                    {{$donors->links('pagination::bootstrap-5') }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection