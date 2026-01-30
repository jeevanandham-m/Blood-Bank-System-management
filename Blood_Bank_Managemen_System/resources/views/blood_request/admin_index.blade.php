@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-12">

            @if (session('error'))
            <div class="alert alert-danger" role="alert">
                {{ session('error') }}
            </div>
            @elseif (session('success'))
            <div class="alert alert-success" role="alert">
                {{ session('success')}}
            </div>
            @endif

            <div class="card">
                <div class="card-header d-flex  align-items-center">
                    <span class="fw-semibold">{{ __('Blood Requests Management') }}</span>
                </div>

                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Requester</th>
                                    <th>Blood Type</th>
                                    <th>Quantity</th>
                                    <th>Location</th>
                                    <th>Status</th>
                                    <th>Request Date</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($requests as $request)
                                <tr>
                                    <td>{{ $request->user->name ?? 'N/A' }}</td>
                                    <td>{{ $request->requested_blood_type }}</td>
                                    <td>{{ $request->quantity }} {{ $request->quantity == 1 ? 'Unit' : 'Units' }}</td>
                                    <td>{{ $request->location }}</td>
                                    <td><span class="badge bg-warning text-dark">{{ $request->request_status }} </span></td>
                                    <td>{{ $request->created_at->format('Y-m-d') }}</td>
                                    <td>
                                        <div class="justify-content-between" role="group">
                                            <form method="POST" action="{{ route('blood-requests.approve', $request) }}" class="d-inline">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="btn btn-success btn-sm" onclick="return confirm('Are you sure you want to approve this request?')">
                                                    Approve
                                                </button>
                                            </form>

                                            <form method="POST" action="{{ route('blood-requests.reject', $request) }}" class="d-inline">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to reject this request?')">
                                                    Reject
                                                </button>
                                            </form>
                                        </div>

                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="8" class="text-center">No blood requests found.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="px-3">
                    {{ $requests->links('pagination::bootstrap-5') }}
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