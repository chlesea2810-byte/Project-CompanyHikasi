<nav class="navbar navbar-expand-lg navbar-dark shadow-sm" style="background-color: #cd0000;">
    <div class="container">
        <a class="navbar-brand fw-bold text-warning" href="#">
            HIKASI PUSAKA SATRIA NUSANTARA
        </a>
        
        <button class="navbar-toggler" type="button" onclick="toggleMenu()">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse d-lg-flex justify-content-end" id="navbarNav">
            <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link px-3 rounded" href="{{ url('/dashboard') }}">Dashboard</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link px-3 rounded" href="{{ url('/profil') }}">Profil Perguruan</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link px-3 rounded" href="{{ url('/organisasi') }}">Organisasi</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link px-3 rounded" href="{{ url('/cabang-ekskul') }}">Cabang Ekskul</a>
                </li>
               <li class="nav-item">
                    <a class="nav-link px-3 rounded" href="{{ auth()->check() ? 
                    route('admin.home') : route('login') }}">Admin</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<style>
    .navbar-nav .nav-link:hover {
        background-color: rgba(0, 0, 0, 0.25);
        color: #ffc107 !important;        
        transition: background-color 0.2s ease-in-out;
    }

    @media (max-width: 991.98px) {
        .navbar-collapse.show {
            background-color: #cd0000;
            padding: 1rem;
            margin-top: 0.5rem;
            border-radius: 0.375rem;
        }
    }
</style>

<script>
function toggleMenu() {
    const nav = document.getElementById('navbarNav');
    nav.classList.toggle('show');
}
</script>