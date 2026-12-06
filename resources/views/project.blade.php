@extends('layouts.app')
@section('title', 'Cabang Sekolah')
@section('content')

<div class="container py-4">
    <h2 class="mb-4 fw-bold">Daftar Cabang Ekskul Pencak Silat</h2>

    <div class="row g-4">
        @forelse ($projects as $project)
        <div class="col-md-4">
            <div class="card h-100 shadow-sm border-0">
                <img src="{{ asset($project->image_url) }}" 
                     class="card-img-top" 
                     alt="{{ $project->name }}" 
                     style="height: 200px; object-fit: cover;"
                     onerror="this.onerror=null;this.src='https://via.placeholder.com/600x400?text=No+Image';">
                
                <div class="card-body">
                    <span class="badge bg-success mb-2">
                        Anggota: {{ $project->member_count }} Siswa
                    </span>

                    <h5 class="card-title fw-bold">{{ $project->name }}</h5>
                    <p class="card-text text-muted mb-1"><small><strong>Alamat:</strong> {{ $project->address }}</small></p>
                    <p class="card-text text-muted mb-1"><small><strong>Pelatih:</strong> {{ $project->coach_name }}</small></p>
                    <p class="card-text text-secondary mt-2"><small>{{ Str::limit($project->achievements, 80) }}</small></p>
                </div>

                <div class="card-footer bg-white border-0 pb-3">
                    <a href="{{ route('schools.show', $project->id) }}" class="btn btn-primary w-100">Lihat Detail</a>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12 text-center py-5">
            <h4 class="text-muted">Belum ada data cabang sekolah.</h4>
        </div>
        @endforelse
    </div>
</div>

@endsection