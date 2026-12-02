@php
    \App\Helpers\SiteHelper::loadSettings();
@endphp
@extends('layouts.app')
@section('title', 'Page Not Found | Yanzzo')
@section('keywords', 'Yanzzo, 404, used machinery')
@section('description', 'The requested page could not be found on Yanzzo.')
@section('canonical', url()->current())
@section('content')
    <section class="breadcrumb breadcrumb-list mb-0" style="background-image: url({{ asset('image/innerbanner.jpg') }});">
        <div class="container">
            <h1 class="text-white">Page Not Found</h1>
            <ul>
                <li><a href="{{ url('/') }}">Home</a></li>
                <li>404</li>
            </ul>
        </div>
    </section>

    <div class="content py-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-7 text-center py-5">
                    <div class="mb-3" style="font-size: 72px; font-weight: 800; color: #2d4487; line-height: 1;">404</div>
                    <h2 class="mb-3 fw-bold">Sorry, We Couldn't Find That Page</h2>
                    <p class="text-muted mb-4">
                        The machine listing, article, or page you are looking for may have been moved, sold, or removed.
                    </p>
                    <div class="d-flex justify-content-center gap-3 flex-wrap">
                        <a href="{{ url('/') }}" class="btn btn-secondary">
                            <i class="feather-home me-2"></i>Back to Home
                        </a>
                        <a href="{{ route('machines') }}" class="btn btn-primary">
                            <i class="feather-box me-2"></i>Browse Machines
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
