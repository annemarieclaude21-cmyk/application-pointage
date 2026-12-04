<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pointage des employés</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
</head>
<body>
    <nav class="topbar navbar navbar-expand mb-4">
        <div class="container">
            <a class="navbar-brand" href="{{ route('pointage.index') }}">Pointage</a>
            <div class="navbar-nav">
                <a class="nav-link {{ request()->routeIs('pointage.index') ? 'active' : '' }}"
                   href="{{ route('pointage.index') }}">Pointer</a>
                <a class="nav-link {{ request()->routeIs('pointage.historique') ? 'active' : '' }}"
                   href="{{ route('pointage.historique') }}">Historique</a>
                <a class="nav-link {{ request()->routeIs('employees.*') ? 'active' : '' }}"
                   href="{{ route('employees.index') }}">Employés</a>
            </div>
        </div>
    </nav>

    <main class="container pb-5">
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        @yield('content')
    </main>
</body>
</html>