@extends('layouts.app')

@section('content')
<div class="container">
    <div class="card shadow-sm border-0 my-4">
        <div class="card-body p-4">
            <h2 class="fw-bold text-danger mb-3">Profil Perguruan</h2>
            
            <div class="text-center mb-4">
                <img src="{{ asset('image/Logo.jpeg') }}" alt="Logo Perguruan" class="img-fluid" style="max-height: 180px;">
            </div>

            <p>Perguruan Pencak Silat kami didirikan dengan misi mulia untuk mendidik generasi muda yang berkarakter, memiliki ketahanan mental-fisik yang kuat, serta menjunjung tinggi nilai-nilai sportivitas dan kebudayaan Indonesia.</p>
            <h5 class="fw-bold text-dark mt-4">Visi</h5>
            <p>Menjadi perguruan pencak silat unggulan yang mencetak atlet berprestasi internasional berlandaskan akhlak mulia.</p>
            <h5 class="fw-bold text-dark">Misi</h5>
            <ul>
                <li>Mengembangkan seni bela diri pencak silat secara profesional di lingkungan lembaga pendidikan.</li>
                <li>Melatih fisik, mental, dan spiritual anggota untuk membentuk kepribadian yang luhur.</li>
            </ul>
        </div>
    </div>
</div>
@endsection