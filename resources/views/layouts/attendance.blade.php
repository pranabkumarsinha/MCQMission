<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>The Complete MCQ IT Solutions - MCQMission</title>

    <meta name="description" content="The Complete MCQ IT Solutions" />
    <meta name="keywords" content="Online Test, Computer Science, Information Technology, MCQ Solutions, CSE Question bank, IT Question bank" />

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'MCQ Mission') }}</title>

    <!-- Scripts -->
    <script src="{{ asset('js/app.js') }}" defer></script>

    <!-- Fonts -->
    <link rel="dns-prefetch" href="//fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css?family=Nunito" rel="stylesheet">

    <!-- Styles -->
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">

    <title>MCQ Mission</title>

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700&display=swap" rel="stylesheet">

    <!-- Custom styles for this template -->
<!--link href="{{ asset('assets/css/small-business.css') }}" rel="stylesheet"-->

    <style>
        body {
            font-family: 'Nunito', sans-serif;
        }

        .card-title {
            color: #fff;
        }

        .card-header {
            color: darkblue;
        }
    </style>
    @yield('css')
</head>
<body>

<div id="app">
    <!-- Navigation -->
    <div class="container-fluid">
        <div class="jumbotron">
            <h1 class="display-8 text-center">Register Attendance</h1>
        </div>
    </div>
    <main class="py-4">
        @yield('content')
    </main>
</div>
<!-- Footer -->
<footer class="py-5 bg-dark">
    <div class="container">
        <p class="m-0 text-center text-white">Copyright &copy; Pranab Sinha 2025</p>
    </div>
    <!-- /.container -->
</footer>
@yield('javascript')
</body>
</html>


