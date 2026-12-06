<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Project - Admin Dashboard</title>
    <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('DataTables/datatables.min.css') }}">
    <script src="{{ asset('DataTables/jquery-3.6.1.js') }}"></script>
    <script src="{{ asset('DataTables/datatables.min.js') }}"></script>
    <style>
        body {
            background-color: #1E293B;
            color: #F1F5F9;
        }

        .admin-sidebar {
            width: 250px;
            position: fixed;
            top: 0;
            bottom: 0;
            left: 0;
            z-index: 100;
            padding: 20px 0;
            background-color: #0F172A;
            border-right: 1px solid #334155;
            color: #F1F5F9;
        }

        .admin-sidebar .nav-link {
            color: #94A3B8;
            padding: 10px 20px;
            font-weight: 500;
            border-radius: 6px;
            margin: 2px 12px;
            transition: all 0.2s;
        }

        .admin-sidebar .nav-link:hover,
        .admin-sidebar .nav-link.active {
            color: #FFFFFF;
            background-color: #2563EB;
        }

        .admin-content {
            margin-left: 250px;
            padding: 30px;
            background-color: #1E293B;
            min-height: 100vh;
        }

        /* Header Bar Atas */
        .top-header {
            background-color: #273549;
            border: 1px solid #334155 !important;
        }

        /* Card Form */
        .card-slate {
            background-color: #273549;
            border: 1px solid #334155;
            color: #F1F5F9;
        }

        /* Styling Form Input, Textarea, & Select agar Teduh */
        .form-label {
            color: #E2E8F0;
        }

        .form-control,
        .form-select {
            background-color: #1E293B;
            border: 1px solid #334155;
            color: #F1F5F9;
        }

        .form-control:focus,
        .form-select:focus {
            background-color: #1E293B;
            color: #F1F5F9;
            border-color: #3B82F6;
            box-shadow: 0 0 0 0.25rem rgba(59, 130, 246, 0.25);
        }

        .form-control::file-selector-button {
            background-color: #334155;
            color: #F1F5F9;
            border: none;
            margin-right: 12px;
            transition: background-color 0.2s;
        }

        .form-control::file-selector-button:hover {
            background-color: #475569;
        }

        .form-text {
            color: #94A3B8;
        }

        @media (max-width: 768px) {
            .admin-sidebar {
                width: 100%;
                position: relative;
                height: auto;
            }

            .admin-content {
                margin-left: 0;
            }
        }
    </style>
</head>

<body>
    <div class="admin-sidebar shadow">
        <h4 class="text-center fw-bold text-white pb-3 border-bottom border-secondary">Admin Panel</h4>
        <ul class="nav flex-column mt-3">
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('admin.home') ? 'active' : '' }}" href="{{ route('admin.home') }}">Home</a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('admin.projects.*') ? 'active' : '' }}" href="{{ route('admin.projects.index') }}">Project</a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}" href="{{ route('admin.users.index') }}">Users</a>
            </li>
        </ul>
    </div>

    <div class="admin-content">
        <div class="d-flex justify-content-between align-items-center p-3 mb-4 rounded shadow-sm top-header">
            <h3 class="fw-bold mb-0 text-white">Tambah Project Baru</h3>
            <span class="fw-semibold" style="color: #94A3B8;">Halo, Admin</span>
        </div>

        {{-- KONTEN FORM TAMBAH PROJECT --}}
        <div class="container-fluid">
            <div class="card card-slate shadow-sm">
                <div class="card-body p-4">
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    <form action="{{ route('admin.projects.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="name" class="form-label fw-bold">Nama Sekolah</label>
                                <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name') }}" required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3 col-md-6">
                                <label for="address" class="form-label fw-bold">Address</label>
                                <textarea class="form-control @error('address') is-invalid @enderror" id="address" name="address" rows="2" required>{{ old('address') }}</textarea>
                                @error('address')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="coach_name" class="form-label fw-bold">Coach Name</label>
                                <input type="text" class="form-control @error('coach_name') is-invalid @enderror" id="coach_name" name="coach_name" value="{{ old('coach_name') }}" required>
                                @error('coach_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="member_count" class="form-label fw-bold">Member Count</label>
                                <input type="number" class="form-control @error('member_count') is-invalid @enderror" id="member_count" name="member_count" value="{{ old('member_count') }}" required>
                                @error('member_count')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3 col-md-6">
                                <label for="achievements" class="form-label fw-bold">Achievements</label>
                                <textarea class="form-control @error('achievements') is-invalid @enderror" id="achievements" name="achievements" rows="3">{{ old('achievements') }}</textarea>
                                @error('achievements')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="status" class="form-label fw-bold">Status</label>
                                <select class="form-select @error('status') is-invalid @enderror" id="status" name="status" required>
                                    <option value="" disabled {{ old('status') ? '' : 'selected' }}>-- Pilih Status --</option>
                                    <option value="active" {{ old('status') == 'active' ? 'selected' : '' }}>Aktif</option>
                                    <option value="inactive" {{ old('status') == 'inactive' ? 'selected' : '' }}>Tidak Aktif</option>
                                </select>
                                @error('status')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="image" class="form-label fw-bold">Gambar</label>
                            <input type="file" class="form-control @error('image') is-invalid @enderror" id="image" name="image" accept="image/*">
                            <div class="form-text">Format yang didukung: JPG, JPEG, PNG, WEBP.</div>
                            @error('image')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex justify-content-between pt-2 border-top" style="border-color: #334155 !important;">
                            <a href="{{ route('admin.projects.index') }}" class="btn btn-outline-light">Kembali</a>
                            <button type="submit" class="btn btn-primary">Simpan Project</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
</body>

</html>
