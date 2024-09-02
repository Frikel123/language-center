<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Light Academy</title>
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('images/logo.png') }}">

    @vite(['resources/scss/app.scss', 'resources/js/app.js'])

    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}" />
</head>

<body class="bg-light">
    <!-- Sidebar -->


    <nav class="sidebar bg-dark text-white vh-100 position-fixed">
        <div class="p-4">
            <h4 class="text-uppercase mb-4">Langue</h4>
            <ul class="nav flex-column">
                <li class="nav-item mb-3">
                    <a class="nav-link text-white @if (Request::is('cours/*') || Route::is('cours.index')) active @endif"
                        href="{{ route('cours.index') }}">
                        <i class="bi bi-book me-2"></i> Cours
                    </a>
                </li>
                <li class="nav-item mb-3">
                    <a class="nav-link text-white @if (Request::is('professeurs/*') || Route::is('professeurs.index')) active @endif"
                        href="{{ route('professeurs.index') }}">
                        <i class="bi bi-person me-2"></i> Professeurs
                    </a>
                </li>
                <li class="nav-item mb-3">
                    <a class="nav-link text-white @if (Request::is('groups/*') || Route::is('groups.index')) active @endif"
                        href="{{ route('groups.index') }}">
                        <i class="bi bi-people me-2"></i> Groupes
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-white @if (Request::is('admins/*') || Route::is('admins.index')) active @endif"
                        href="{{ route('admins.index') }}">
                        <i class="bi bi-shield-lock me-2"></i> Admins
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-white @if (Request::is('etudiants/*') || Route::is('etudiants.index')) active @endif"
                        href="{{ route('etudiants.index') }}">
                        <i class="bi bi-shield-lock me-2"></i> Etudiants
                    </a>
                </li>
            </ul>
        </div>
    </nav>



    <!-- Header -->
    <header class="d-flex justify-content-between align-items-center p-3 bg-white shadow-sm"
        style="margin-left: 250px;">
        <h4 class="text-uppercase mb-0">Dashboard</h4>
        <div class="dropdown">
            <div class="d-flex align-items-center dropdown-toggle" id="adminDropdown" data-bs-toggle="dropdown"
                aria-expanded="false" style="cursor: pointer;">
                <img src="{{ asset('images/logo.png') }}" alt="Avatar" class="rounded-circle me-2" width="32"
                    height="32">
                <span>{{ Auth::user()->name }}</span>
                <i class="bi bi-chevron-down ms-2"></i>
            </div>
            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="adminDropdown">
                <li>
                    <form action="{{ route('logout') }}" method="POST" class="mb-0">
                        @csrf
                        <button class="dropdown-item" type="submit">Logout</button>
                    </form>
                </li>
            </ul>
        </div>
    </header>

    <!-- Main content section -->
    <div class="content p-4" style="margin-left: 250px;">
        <main>
            @yield('content')
        </main>
    </div>

    <!-- Footer -->
    <footer class="footer text-center py-3 bg-light text-muted" style="margin-left: 250px;">
        <p class="mb-0">&copy; 2024 Light Academy. All rights reserved.</p>
    </footer>

</body>

</html>
