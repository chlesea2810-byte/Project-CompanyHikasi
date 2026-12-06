@extends('admin.template')
@section('title', 'Edit Project')

@section('content')
<div class="d-flex justify-content-between align-items-center p-3 mb-4 rounded shadow-sm top-header">
    <h3 class="fw-bold mb-0 text-white">Edit Project</h3>
    <span class="fw-semibold" style="color: #94A3B8;">Halo, {{ Auth::user()->name }}</span>
</div>

<div class="container-fluid">
    <div class="card shadow-sm">
        <div class="card-body p-4">
            <h4 class="fw-bold text-white mb-4">Form Edit Project</h4>

            <form action="{{ route('admin.projects.update', $project->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="name" class="form-label fw-bold" style="color: #E2E8F0;">Nama Sekolah</label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $project->name) }}" required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="address" class="form-label fw-bold" style="color: #E2E8F0;">Address</label>
                        <textarea class="form-control @error('address') is-invalid @enderror" id="address" name="address" rows="2" required>{{ old('address', $project->address) }}</textarea>
                        @error('address')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="coach_name" class="form-label fw-bold" style="color: #E2E8F0;">Coach Name</label>
                        <input type="text" class="form-control @error('coach_name') is-invalid @enderror" id="coach_name" name="coach_name" value="{{ old('coach_name', $project->coach_name) }}" required>
                        @error('coach_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="member_count" class="form-label fw-bold" style="color: #E2E8F0;">Member Count</label>
                        <input type="text" class="form-control @error('member_count') is-invalid @enderror" id="member_count" name="member_count" value="{{ old('member_count', $project->member_count) }}" required>
                        @error('member_count')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="achievements" class="form-label fw-bold" style="color: #E2E8F0;">Achievements</label>
                        <textarea class="form-control @error('achievements') is-invalid @enderror" id="achievements" name="achievements" rows="3">{{ old('achievements', $project->achievements) }}</textarea>
                        @error('achievements')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="status" class="form-label fw-bold" style="color: #E2E8F0;">Status</label>
                        <select class="form-select @error('status') is-invalid @enderror" id="status" name="status" required>
                            <option value="" disabled>-- Pilih Status --</option>
                            <option value="active" {{ old('status', $project->status) == 'active' ? 'selected' : '' }}>Aktif</option>
                            <option value="inactive" {{ old('status', $project->status) == 'inactive' ? 'selected' : '' }}>Tidak Aktif</option>
                        </select>
                        @error('status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="mb-4">
                    <label for="image" class="form-label fw-bold" style="color: #E2E8F0;">Gambar</label>
                    
                    @if ($project->image_url)
                        <div class="mb-2">
                            <img src="{{ storage_path('app/public/' . $project->image_url) }}" alt="Gambar Saat Ini" class="img-thumbnail" style="width: 170px; height: auto;">
                            <div class="small mt-1" style="color: #94A3B8;">Gambar saat ini. Kosongkan jika tidak ingin mengganti gambar.</div>
                        </div>
                    @endif

                    <input type="file" class="form-control @error('image') is-invalid @enderror" id="image" name="image" accept="image/*">
                    <div class="form-text" style="color: #94A3B8;">Format yang didukung: JPG, JPEG, PNG, WEBP.</div>
                    @error('image')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex justify-content-between pt-3 border-top" style="border-color: #334155 !important;">
                    <a href="{{ route('admin.projects.index') }}" class="btn btn-outline-light">Batal</a>
                    <button type="submit" class="btn btn-primary">Update Project</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
