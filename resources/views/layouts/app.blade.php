<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Website Absensi</title>
    <link rel="stylesheet" href="/build/assets/app-1IbSciUf.css " />
    @vite('resources/css/app.css')
</head>

<body class="bg-gray-100 text-gray-800">
    @include('layouts.navigation')
    <main class="p-8">
        @yield('content')
    </main>
</body>

</html>
