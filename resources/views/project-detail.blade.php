@extends('layouts.app')
@section('title', 'Detail ' . $project->name)
@section('content')

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <a href="{{ url('/cabang-ekskul') }}" class="btn btn-secondary mb-4">
                &larr; Kembali ke Daftar Cabang
            </a>

            <div class="card shadow-sm border-0">
                <img src="{{ asset(str_replace('public/', '', $project->image_url)) }}" 
                     class="card-img-top" 
                     alt="{{ $project->name }}" 
                     style="height: 350px; object-fit: cover;"
                     onerror="this.onerror=null;this.src='https://via.placeholder.com/800x400?text=No+Image';">
                
                <div class="card-body p-4">
                    <span class="badge bg-success mb-3 fs-6">
                        Jumlah Anggota: {{ $project->member_count }} Siswa
                    </span>

                    <h2 class="fw-bold mb-3">{{ $project->name }}</h2>
                    
                    <hr>

                    <div class="mb-3">
                        <h5 class="fw-bold text-dark">Alamat Sekolah:</h5>
                        <p class="text-muted fs-5">{{ $project->address }}</p>
                    </div>

                    <div class="mb-3">
                        <h5 class="fw-bold text-dark">Pelatih:</h5>
                        <p class="text-muted fs-5">{{ $project->coach_name }}</p>
                    </div>

                    <div class="mb-3">
                        <h5 class="fw-bold text-dark">Daftar Prestasi:</h5>
                        <p class="text-secondary bg-light p-3 rounded fs-6">{{ $project->achievements }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection