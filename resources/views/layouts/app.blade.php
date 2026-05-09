<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="icon" type="image/png" href="https://upload.wikimedia.org/wikipedia/commons/8/87/PDF_file_icon.svg">

    
    <title>@yield('title', 'Admin')</title>
    @vite('resources/css/app.css')
</head>

<body class="dark-body">

<div class="layout-wrapper">

    @include('layouts.partials.sidebar')

    <div class="main-content">
        @include('layouts.partials.header')

        <div class="page-content">
            @yield('content')
        </div>
    </div>

</div>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

</body>
</html>
