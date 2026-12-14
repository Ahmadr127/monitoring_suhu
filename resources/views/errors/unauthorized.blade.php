@extends('layout.app')

@section('title', 'Akses Ditolak')

@section('content')
<div class="header bg-gradient-primary pb-8 pt-5 pt-md-8">
    <div class="container-fluid">
        <div class="header-body text-center mb-7">
            <div class="row justify-content-center">
                <div class="col-lg-5 col-md-6">
                    <h1 class="text-white">Akses Terbatas!</h1>
                    <p class="text-lead text-white font-weight-bold">Maaf, Anda tidak memiliki izin untuk mengakses halaman ini.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="container mt--8 pb-5">
    <div class="row justify-content-center">
        <div class="col-lg-6 col-md-8">
            <div class="card bg-secondary shadow border-0">
                <div class="card-body px-lg-5 py-lg-5 text-center">
                    <div class="mb-4">
                        <i class="fas fa-exclamation-triangle text-warning fa-5x"></i>
                    </div>
                    <h2 class="text-dark mb-4">403 - Forbidden</h2>
                    <p class="text-muted mb-4">
                        Izin akses untuk rute <code>{{ request()->path() }}</code> ditolak untuk role Anda. 
                        Jika Anda merasa ini adalah kesalahan, silakan hubungi Administrator sistem.
                    </p>
                    <a href="{{ route('dashboard') }}" class="btn btn-primary mt-4">
                        <i class="fas fa-home mr-2"></i> Kembali ke Dashboard
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
