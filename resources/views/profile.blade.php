@extends('layouts.app')

@section('content')
    <div class="container mt-4">
        <h4>{{ $pageTitle ?? 'Profile' }}</h4>
        <hr>
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow-sm">
                    <div class="card-body p-4 text-center">
                        <i class="bi-person-circle fs-1 text-primary"></i>
                        <h5 class="card-title mt-2 mb-1">{{ Auth::user()->name }}</h5>
                        <p class="text-muted mb-3">{{ Auth::user()->email }}</p>
                        <hr>
                        <div class="text-start">
                            <p class="mb-1"><strong>ID Pengguna:</strong> {{ Auth::user()->id }}</p>
                            <p class="mb-0"><strong>Terdaftar Sejak:</strong> {{ Auth::user()->created_at->format('d M Y') }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
