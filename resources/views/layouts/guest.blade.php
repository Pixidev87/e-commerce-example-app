<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Laravel') }}</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    @vite(['resources/scss/bootstrap.scss'])
    @stack('styles')
</head>
<body>
    <header class="mb-2 border">
        <x-topmenu />
    </header>
    <div class="container mx-auto">
        <div class="row">
            <div class="col-12">
                <h1>{{-- __('home.welcome') --}}</h1>
                <p>{{-- __('home.goodbye') --}}</p>
                @yield('content')
            </div>
        </div>
    </div>
    @vite(['resources/js/app.js'])
    @stack('scripts')
</body>
</html>