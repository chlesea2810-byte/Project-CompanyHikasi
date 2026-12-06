<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Page Login</title>
        <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet">

        <style>
            body {
                background-image: linear-gradient(rgba(0, 0, 0, 0.65), rgba(0, 0, 0, 0.65)), url('{{ asset("image/bg-hikasi.jpeg") }}');
                background-size: cover;
                background-position: center;
                background-repeat: no-repeat;
                min-height: 100vh;
                margin: 0;
                display: flex;
                justify-content: center;
                align-items: center;
            }

            .logiin {
                background-color: rgba(30, 41, 59, 0.88);
                backdrop-filter: blur(8px);
                border: 1px solid #334155;
                color: #F1F5F9;
                border-radius: 12px;
                padding: 25px;
                box-shadow: 0 10px 25px rgba(0, 0, 0, 0.45);
                width: 100%;
                max-width: 400px;
            }

            .logiin .form-label {
                color: #CBD5E1;
                font-weight: 500;
            }

            .logiin .form-control {
                background-color: rgba(15, 23, 42, 0.75);
                border: 1px solid #475569;
                color: #F1F5F9;
            }

            .logiin .form-control:focus {
                background-color: rgba(15, 23, 42, 0.95);
                border-color: #3B82F6;
                color: #FFFFFF;
                box-shadow: 0 0 0 0.25rem rgba(59, 130, 246, 0.25);
            }

            .logiin .btn-primary {
                background-color: #2563EB;
                border-color: #2563EB;
                font-weight: 600;
            }

            .logiin .btn-primary:hover {
                background-color: #1D4ED8;
                border-color: #1D4ED8;
            }
        </style>
    </head>

    <body>
        <div class="card shadow p-4 logiin mx-3">
            <h2 class="text-center fw-bold mb-4 text-white">Login Admin</h2>
            @if (session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
            @endif
            <form action="{{ route('action.login') }}" method="POST">
                @csrf
                <div class="form-group mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" class="form-control" id="email" name="email" required>
                </div>
                <div class="form-group mb-4">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" class="form-control" id="password" name="password" required>
                </div>
                <button type="submit" class="btn btn-primary w-100 py-2">Login</button>
            </form>

            <div class="mt-3 pt-3 border-top text-center" style="border-color: #334155 !important;">
                <a href="{{ route('dashboard') }}" class="btn btn-outline-light w-100 py-2">
                    Kembali ke Dashboard
                </a>
            </div>
        </div>

        <script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
    </body>
</html>
