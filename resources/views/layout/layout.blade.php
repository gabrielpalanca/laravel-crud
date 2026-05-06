<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <title>{{config('app.name')}}</title>
</head>
<body>
    @include('navbar')

    <div class="container mt-4">
        @yield('content')
    </div>

    <footer class="footer bg-light mt-4">
        <div class="container text-center">
            <span class="text-muted">@copyright {{ date('Y') }}</span>
        </div>
    </footer>
</body>
</html>
