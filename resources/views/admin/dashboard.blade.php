<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> Light Academy </title>
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('images/logo.png') }}">
    
     @vite(['resources/scss/app.scss', 'resources/js/app.js'])

    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}" />
</head>

<body>
    <!-- Sidebar -->
    <nav class="sidebar">
        <div class="p-3">
            <h4>langue</h4>
            <br>
            <br><br><br>
            <ul class="nav flex-column">
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('cours.index') }}">cours</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('professeurs.index') }}">proffesseur</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#">groupe</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('admin.index') }}">admin</a>
                </li>
            </ul>
        </div>
    </nav>

    <!-- Content -->
    <div class="content">
        <header class="d-flex justify-content-between align-items-center p-3 border-bottom">
            <div>
                <form class="form-inline">
                    <input class="form-control mr-sm-2" type="search" placeholder="Search" aria-label="Search">
                    <button class="btn btn-outline-success my-2 my-sm-0" type="submit">Search</button>
                </form>
            </div>
            <div>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button class="btn btn-danger">Logout</button>
                </form>
            </div>
        </header>

        <!-- Main content section -->
        <main>
            @yield('content')
        </main>
    </div>

    <!-- Footer -->
    <footer class="footer">
        <p>&copy; 2024 Your Company</p>
    </footer>


</body>

</html>
