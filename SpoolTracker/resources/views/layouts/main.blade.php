<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Spool Tracker</title>
    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/custom.css') }}"> 
</head>

<body>
    {{--task 1 master layout--}}

    <div class="container">
        <div class="row">
             <nav class="col-md-2 sidebar">
                <h4>🧵 Spool Tracker</h4>
                <a href="/" class="nav-link">📊 Dashboard</a>
                <a href="/filaments" class="nav-link">🎨 Spools</a>
                <a href="/designs" class="nav-link">📐 Designs</a>
                <a href="/print-jobs" class="nav-link">🖨️ Print Jobs</a>
            </nav>
            <main class="col-md-10 content">
                @yield('content')
                <p class="text-center text-muted mt-4">© 2026 Spool Tracker. All rights reserved.</p>
            </main>
        </div>
    </div>
</body>
</html>