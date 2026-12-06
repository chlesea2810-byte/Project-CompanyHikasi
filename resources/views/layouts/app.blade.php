<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>HIKASI-PSN</title>
        <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
        
        <style>
            body { 
                display: flex; 
                flex-direction: column; 
                min-height: 100vh; 
            }
        </style>
    </head>
    <body class="bg-light">

        @include('partials.header')

        <main class="py-4">
            @yield('content')
        </main>

        @include('partials.footer')

        <script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
    </body>
    
</html>