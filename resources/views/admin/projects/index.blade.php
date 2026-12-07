<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar School - Admin Dashboard</title>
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
            display: flex;
            flex-direction: column;
            justify-content: space-between;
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

        /* Card Pembungkus Tabel */
        .card-slate {
            background-color: #273549;
            border: 1px solid #334155;
            color: #F1F5F9;
        }

        /* Styling Tabel & DataTables agar Teduh */
        .table-slate {
            color: #F1F5F9 !important;
            border-color: #334155 !important;
        }

        .table-slate thead th {
            background-color: #1E293B !important;
            color: #CBD5E1 !important;
            border-color: #334155 !important;
        }

        .table-slate tbody tr:nth-of-type(odd) td {
            background-color: #273549 !important;
            color: #F1F5F9 !important;
            border-color: #334155 !important;
        }

        .table-slate tbody tr:nth-of-type(even) td {
            background-color: #233042 !important;
            color: #F1F5F9 !important;
            border-color: #334155 !important;
        }

        .table-slate tbody tr:hover td {
            background-color: #334155 !important;
            color: #FFFFFF !important;
        }

        /* Penyesuaian Input Search & Dropdown DataTables */
        .dataTables_wrapper .dataTables_length select,
        .dataTables_wrapper .dataTables_filter input {
            background-color: #1E293B !important;
            color: #F1F5F9 !important;
            border: 1px solid #334155 !important;
            border-radius: 4px;
            padding: 4px 8px;
        }

        .dataTables_wrapper .dataTables_info,
        .dataTables_wrapper .dataTables_length,
        .dataTables_wrapper .dataTables_filter {
            color: #94A3B8 !important;
            margin-bottom: 10px;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button {
            color: #CBD5E1 !important;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button.current {
            background: #2563EB !important;
            color: #FFFFFF !important;
            border: 1px solid #2563EB !important;
        }

        /* Thumbnail Gambar */
        .img-thumbnail-dark {
            background-color: #1E293B;
            border-color: #475569;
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
        <div>
            <h4 class="text-center fw-bold text-white pb-3 border-bottom border-secondary">Admin Panel</h4>
            <ul class="nav flex-column mt-3">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admin.home') ? 'active' : '' }}" href="{{ route('admin.home') }}">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admin.projects.*') ? 'active' : '' }}" href="{{ route('admin.projects.index') }}">Cabang Sekolah</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}" href="{{ route('admin.users.index') }}">Users</a>
                </li>
            </ul>
        </div>
        <div class="p-3 border-top border-secondary">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn btn-outline-danger w-100">Logout</button>
            </form>
        </div>
    </div>
    

    <div class="admin-content">
        <div class="d-flex justify-content-between align-items-center p-3 mb-4 
        rounded shadow-sm top-header">
            <h3 class="fw-bold mb-0 text-white">Daftar Cabang Sekolah</h3>
            <span class="fw-semibold" style="color: #94A3B8;">Halo, {{ Auth::user()->name }}</span>
        </div>
        
        {{-- ISI KONTEN TABEL PROJECT --}}
        <div class="container-fluid">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h4 class="text-white">Data Project</h4>
                <div class="d-flex gap-2">
                    <a href="{{ route('admin.projects.pdf') }}" class="btn btn-outline-light" target="_blank">Export PDF</a>
                    <a href="{{ route('admin.projects.create') }}" class="btn btn-primary">Tambah Data</a>
                </div>
                
            </div>

            <div class="card card-slate shadow-sm">
                <div class="card-body">
                    <table class="table table-bordered table-slate align-middle" id="projectsTable">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Gambar</th>
                                <th>Nama</th>
                                <th>Address</th>
                                <th>Coach Name</th>
                                <th>member count</th>
                                <th>Achievement</th>
                                <th width="15%">Status</th>
                                <th width="15%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($projects as $index => $project)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>
                                    @if ($project->image_url)
                                        @php
                                            $imgSrc = \Illuminate\Support\Str::startsWith($project->image_url, ['http://', 'https://'])
                                                ? $project->image_url
                                                : asset('storage/' . $project->image_url);
                                        @endphp
                                        <img src="{{ $imgSrc }}" alt="{{ $project->name }}"
                                            class="img-thumbnail img-thumbnail-dark" style="width: 170px; height: auto;">
                                    @else
                                        <span style="color: #94A3B8;">Tidak ada gambar</span>
                                    @endif
                                </td>
                                <td>{{ $project->name }}</td>
                                <td>{{ $project->address }}</td>
                                <td>{{ $project->coach_name }}</td>
                                <td>{{ $project->member_count }}</td>
                                <td>{{ $project->achievements }}</td>
                                <td>{{ $project->status }}</td>
                                <td>
                                    <a href="{{ route('admin.projects.edit', $project->id) }}" class="btn btn-warning btn-sm">Edit</a>
                                    
                                    <form action="{{ route('admin.projects.destroy', $project->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>

    <script>
        $(document).ready(function() {
            $('#projectsTable').DataTable();
        });
    </script>
</body>

</html>
