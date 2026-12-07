<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="api-token" content="{{ session('api_token', '') }}">
    <title>@yield('title', 'Admin Dashboard')</title>

    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('DataTables/datatables.min.css') }}">
    <link rel="stylesheet" href="{{ asset('toastr/toastr.min.css') }}">

    <script>
        const API_TOKEN = @json(session('api_token', ''));
    </script>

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
            z-index: 1000;
            padding: 20px 0;
            background-color: #0F172A;
            border-right: 1px solid #334155;
            color: #F1F5F9;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .admin-sidebar ul {
            list-style: none;
            padding-left: 0;
        }

        .admin-sidebar .nav-link {
            color: #94A3B8;
            padding: 10px 20px;
            margin: 2px 12px;
            border-radius: 6px;
            font-weight: 500;
            display: block;
            text-decoration: none;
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

        .top-header {
            background-color: #273549;
            border: 1px solid #334155 !important;
        }

        .card, .card-slate {
            background-color: #273549;
            border: 1px solid #334155;
            color: #F1F5F9;
        }

        .form-control, .form-select {
            background-color: #1E293B;
            border-color: #334155;
            color: #F1F5F9;
        }

        .form-control:focus, .form-select:focus {
            background-color: #1E293B;
            color: #F1F5F9;
            border-color: #3B82F6;
            box-shadow: 0 0 0 0.25rem rgba(59, 130, 246, 0.25);
        }

        .table, .table-slate {
            color: #F1F5F9 !important;
            border-color: #334155 !important;
        }

        .table thead th, .table-slate thead th {
            background-color: #1E293B !important;
            color: #CBD5E1 !important;
            border-color: #334155 !important;
        }

        .table tbody tr:nth-of-type(odd) td,
        .table-slate tbody tr:nth-of-type(odd) td {
            background-color: #273549 !important;
            color: #F1F5F9 !important;
            border-color: #334155 !important;
        }

        .table tbody tr:nth-of-type(even) td,
        .table-slate tbody tr:nth-of-type(even) td {
            background-color: #233042 !important;
            color: #F1F5F9 !important;
            border-color: #334155 !important;
        }

        .table tbody tr:hover td,
        .table-slate tbody tr:hover td {
            background-color: #334155 !important;
            color: #FFFFFF !important;
        }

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

        .img-thumbnail {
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
                <button type="submit" class="btn btn-outline-danger w-100 btn-sm">Logout</button>
            </form>
        </div>
    </div>

    <main class="admin-content">
        @yield('content')
    </main>

    @stack('modals')

    <script src="{{ asset('DataTables/jquery-3.6.1.js') }}"></script>
    <script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('DataTables/datatables.min.js') }}"></script>
    <script src="{{ asset('toastr/toastr.min.js') }}"></script>

    <script>
        window.AppAjax = window.AppAjax || {
            clearErrors($form) {
                $form.find('.is-invalid').removeClass('is-invalid');
                $form.find('.invalid-feedback').remove();
            },
            showErrors($form, errors = {}) {
                this.clearErrors($form);
                Object.entries(errors).forEach(([field, messages]) => {
                    const $input = $form.find(`[name="${field}"]`);
                    if ($input.length) {
                        $input.addClass('is-invalid');
                        $input.after(`<div class="invalid-feedback">${Array.isArray(messages) ? messages[0] : messages}</div>`);
                    }
                });
            },
            toastError(xhr) {
                const msg = xhr?.responseJSON?.message || `Request gagal (${xhr?.status || 'Error'})`;
                toastr.error(msg);
            },
            destroy(url, options = {}) {
                const deferred = $.Deferred();
                if (!confirm(options.confirmText || 'Yakin hapus data ini?')) {
                    return deferred.reject().promise();
                }
                const $btn = options.button;
                if ($btn && $btn.length) {
                    $btn.prop('disabled', true);
                }
                $.ajax({
                    url: url.startsWith('http') || url.startsWith('/') ? url : `/${url}`,
                    method: 'DELETE',
                    headers: Object.assign({
                        'Authorization': 'Bearer ' + API_TOKEN,
                        'Accept': 'application/json'
                    }, options.headers || {}),
                    dataType: 'json'
                }).done(function (res) {
                    toastr.success(res.message || 'Data berhasil dihapus.');
                    deferred.resolve(res);
                }).fail(function (xhr) {
                    AppAjax.toastError(xhr);
                    deferred.reject(xhr);
                }).always(function () {
                    if ($btn && $btn.length) {
                        $btn.prop('disabled', false);
                    }
                });
                return deferred.promise();
            }
        };

        toastr.options = {
            closeButton: true,
            progressBar: true,
            positionClass: 'toast-top-right',
            timeOut: 3000
        };

        @if(session('success'))
            toastr.success(@json(session('success')));
        @endif

        @if(session('error'))
            toastr.error(@json(session('error')));
        @endif
    </script>

    @stack('scripts')
</body>

</html>