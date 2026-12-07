@extends('admin.template')
@section('title', 'Halaman Home')

@section('content')
<div class="d-flex justify-content-between align-items-center p-3 mb-4 rounded shadow-sm top-header">
    <h3 class="fw-bold mb-0 text-white">Dashboard Admin</h3>
    <span class="fw-semibold" style="color: #94A3B8;">Halo, {{ Auth::user()->name }}</span>
</div>

<div class="row">
    <div class="col-md-12 mb-4">
        <div class="card shadow-sm" style="border-left: 4px solid #3B82F6;">
            <div class="card-body p-4">
                <h4 class="fw-bold text-white mb-2">Selamat Datang di Panel Admin</h4>
                <p class="mb-3" style="color: #CBD5E1; line-height: 1.6;">
                    Ini adalah halaman utama pusat kendali sistem. Melalui dashboard ini, 
                    Anda dapat mengelola seluruh data project, memperbarui informasi tim dan pencapaian, 
                    memantau daftar pengguna, serta mencetak laporan data secara terpusat.
                </p>
                <hr style="border-color: #334155;">
                <p class="mb-0 small" style="color: #94A3B8;">
                    Silakan pilih menu <strong>Cabang Sekolah</strong> atau <strong>Users</strong> pada panel navigasi di sebelah kiri untuk mulai mengelola data.
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
