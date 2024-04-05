<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.3.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="{{ asset('style.css') }}">
    <title>@yield('page.title', config('app.name'))</title>
</head>
<body>
    <div class="d-flex flex-column justify-content-between min-vh-100">
        
        @include('includes.header.guest')

        <main class="flex-grow-1 py-3">
            @yield('content')
        </main>

        @include('includes.footer.guest')
        
    </div>
    

    <script src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.3.2/js/bootstrap.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/5.1.3/js/bootstrap.bundle.min.js"></script>
</body>
</html>
