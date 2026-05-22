@extends('layouts.adminlte4')
@section('title', 'Dashboard')
@section('content')

<!--begin::Container-->
<div class="container-fluid py-4">
    <!--begin::Row-->
    <div class="row justify-content-center">
        <div class="col-12 col-md-10 col-lg-8 col-xl-6">
            <!--begin::Card-->
            <div class="card card-outline card-success shadow-sm">
                <div class="card-header text-center">
                    <h3 class="card-title mb-0">
                        <i class="bi bi-heart-fill me-2"></i>Welcome to VitaGuard
                    </h3>
                </div>
                <div class="card-body text-center">
                    <p class="text-muted mb-3">Health Service App</p>
                    <div class="border-bottom mb-3"></div>
                    <p class="mb-2">Temukan layanan kesehatan terbaik untuk Anda.</p>
                    <p class="mb-2">Konsultasikan kesehatan Anda dengan dokter terpercaya.</p>
                    <p class="mb-3">Buat janji temu kapan saja dan di mana saja.</p>
                    <div class="border-bottom mb-3"></div>
                    <a href="{{ route('services.index') }}" class="btn btn-success btn-sm me-2">Lihat Layanan</a>
                    <a href="{{ route('doctors.index') }}" class="btn btn-outline-success btn-sm">Temukan Dokter</a>
                </div>
            </div>
            <!--end::Card-->
        </div>
    </div>
    <!--end::Row-->
</div>
<!--end::Container-->

@endsection