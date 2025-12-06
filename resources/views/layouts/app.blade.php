<!doctype html>
<html>
<head>
    <title>@yield('title') - App</title>
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>

<body class="container py-4">

<div class="row">
    <aside class="col-3">
        @section('sidebar')
            <h4>Sidebar</h4>
            <ul class="list-unstyled">
                <li><a href="{{ route('users.index') }}">Users</a></li>
            </ul>
        @show
    </aside>

    <main class="col-9">
        @yield('content')
    </main>
</div>

@stack('scripts')

</body>
</html>
