@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-sm border-0 text-center">
                <div class="card-body py-4 px-4">
                    <div class="mb-4">
                        <span class="material-icons text-muted" style="font-size: 80px;">heart_broken</span>
                    </div>
                    <h2 class="fw-bold mb-4">No Donation History Found</h2>

                    <p class="text-muted mb-2">You are not a donor yet.</p>
                    <p class="text-muted mb-4">Click on "Donate Now" to become a life-saving hero!</p>

                    <div class="d-flex flex-column gap-3 mt-4">
                        <a href="{{ route('donor.create') }}" class="btn btn-danger btn-lg">
                            <span class="material-icons align-middle me-2" style="font-size: 20px;">volunteer_activism</span>
                            Donate Now
                        </a>

                        <a href="{{ route('home') }}" class="btn btn-outline-secondary btn-lg">
                            <span class="material-icons align-middle me-2" style="font-size: 20px;">arrow_back</span>
                            Back to Home
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection