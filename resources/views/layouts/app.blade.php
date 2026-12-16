<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>UThank</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <nav class="navbar navbar-expand navbar-dark bg-dark mb-4">
        <div class="container">
            <a class="navbar-brand" href="/">UThank</a>
            <div class="navbar-nav">
                <a class="nav-link" href="{{ route('debtor.index') }}">Debtors</a>
                <a class="nav-link" href="{{ route('loans.index') }}">Loans</a>
                <a class="nav-link" href="{{ route('reports.daily-collection') }}">Daily Collection</a>
            </div>
        </div>
    </nav>

    <main class="container">
        @yield('content')
    </main>
</body>
</html>