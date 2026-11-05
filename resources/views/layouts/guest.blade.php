<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <title>Login & Register</title>
</head>
<body>
    <div class="w-screen h-screen">
    @yield('content')
    </div>
</body>
</html>