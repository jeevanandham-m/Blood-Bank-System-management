@extends('layouts.app')

@section('content')
<div class="hero-section">
    <div class="hero-content">
        <div class="hero-image">
            <img src="{{ asset('images/main.png') }}" alt="Blood donation campaign">
            <div class="h1-div">
                <h1>It starts with One donor</h1>
                <h1>per household to save lives</h1>
            </div>
            <div>
                <p>Calling students, professionals, creators, gamers, and changemakers from Gen Alpha to Gen Z, No matter who you are. you have the power to keep our blood banks stocked. Join Blood Buddy and be part of a life-saving movement.</p>
            </div>
        </div>

    </div>
    <div class="div-block">
        @auth
        @role('user')
        <a class="btn-user" href="{{ route('donor.history') }}">Donation History</a>
        <a class="btn-user" href="{{ route('donor.application_status') }}">Application Status</a>
        <a class="btn-user" href="{{ route('blood-request.history') }}">Request History</a>
        @endrole
        @role('admin')
        <a class="btn-user" href="{{ route('inventory.create') }}">Add Inventory</a>
        <a class="btn-user" href="{{ route('inventory.index') }}">View Inventory</a>
        @endrole
        @endauth
    </div>

    <footer class="div-block">
        <p class="mb-0">
            &copy {{ date('Y') }} Blood Bank Management System.
            All Rights Reserved.
        </p>
        <small>
            Developed by jeevanandham
        </small>
    </footer>

</div>
<style>
    .hero-section {
        background-image: url("{{ asset('images/main-bg.jpg') }}");
    }

    .hero-content {
        text-align: center;
        max-width: 99%;
        margin: 0 auto;
        display: flex;
        flex-direction: column;
    }

    .hero-image img {
        margin-top: 2rem;
        max-width: 100%;
        height: auto;
        max-height: 700px;
        object-fit: contain;
    }

    .h1-div {
        margin-top: -4rem;
    }

    .hero-content h1 {
        font-size: 2rem;
        font-weight: bolder;
        color: #000;
        display: block;
        bottom: 500px;
        line-height: 0.8;
    }

    .hero-content p {
        font-size: large;
        font-weight: 500;
        color: #333;
        line-height: 1.8;
        margin-top: 2rem;
        max-width: 700px;
        margin-left: auto;
        margin-right: auto;
        padding-bottom: 1rem;
    }

    @media (max-width: 768px) {
        .hero-content h1 {
            font-size: 1.8rem;
        }

        .hero-content p {
            font-size: 0.95rem;
        }

        .hero-section {
            padding: 2rem 0;
        }
    }

    .div-block {
        width: 100%;
        text-align: center;
        padding-bottom: 2rem;
    }

    .btn-user {
        background-color: #dc3545;
        border-radius: 8px;
        padding: 8px 24px;
        margin: 8px;
        text-decoration: none;
        color: #ffffff;
        cursor: pointer;
        font-size: 16px;
        font-weight: 500;
        transition: all 0.3s ease;
        display: inline-block;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    }

    .btn-user:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.15);
    }
</style>
@endsection