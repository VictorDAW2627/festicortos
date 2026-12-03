<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="{{ asset('assets/css/styles.css') }}">
    <title>
        @yield('titulo')
    </title>
</head>

<body>
    @include("_partials.header")
    <main class="container">
        @yield('contenido')
    </main>
    @include("_partials.pie")
</body>

</html>