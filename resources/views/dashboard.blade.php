@extends('layouts.app')

@section('content')
<div class="hero-fullscreen text-center d-flex align-items-center justify-content-center">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-8 text-white">
                
                <div class="mb-4">
                    <img src="{{ asset('image/Logo2.jpeg') }}" alt="Logo Perguruan" class="img-fluid rounded-circle shadow-lg" style="max-height: 150px; background: white; padding: 0px;">
                </div>

                <h1 class="fw-bold text-shadow display-5 mb-2">Selamat Datang di Portal Resmi</h1>
                <h3 class="text-warning fw-bold text-shadow mb-3">Hikasi Pusaka Satria Nusantara</h3>
                <p class="lead text-light text-shadow mb-4">Wadah informasi resmi mengenai profil perguruan, susunan organisasi, serta persebaran ekskul silat dan capaian prestasi di berbagai sekolah.</p>
                
                <hr class="my-4 border-light w-50 mx-auto">
                
                <a class="btn btn-warning text-dark fw-bold btn-lg px-5 shadow-lg rounded-pill" href="{{ route('project') }}" role="button">Lihat Cabang Ekskul</a>
            
            </div>
        </div>
    </div>
</div>

<style>
    main.py-4 {
        padding-top: 0 !important;
        padding-bottom: 0 !important;
    }

    .hero-fullscreen {
        background-image: linear-gradient(rgba(0, 0, 0, 0.65), rgba(0, 0, 0, 0.65)), url('{{ asset("image/bg-hikasi.jpeg") }}');
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
        min-height: calc(100vh - 70px); 
        width: 100vw;
        position: relative;
        left: 50%;
        right: 50%;
        margin-left: -50vw;
        margin-right: -50vw;
        margin-top: -0.1rem;
    }
    .text-shadow {
        text-shadow: 2px 2px 6px rgba(0, 0, 0, 0.8);
    }
</style>
@endsection