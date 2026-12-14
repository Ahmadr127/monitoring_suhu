<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title>@yield('title', 'Argon Dashboard')</title>
  <!-- Favicon -->
  <link href="{{ asset('img/favicon_azra.png') }}" rel="icon" type="image/png">
  <!-- Fonts -->
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700" rel="stylesheet">
  <!-- Icons -->
  <link href="{{ asset('argon-dashboard-1.0.0/assets/js/plugins/nucleo/css/nucleo.css') }}" rel="stylesheet" />
  <link href="{{ asset('argon-dashboard-1.0.0/assets/js/plugins/@fortawesome/fontawesome-free/css/all.min.css') }}" rel="stylesheet" />
  <!-- CSS Files -->
  <!-- CSS Files -->
  <link href="{{ asset('argon-dashboard-1.0.0/assets/css/argon-dashboard.css') }}" rel="stylesheet" />
  <!-- Vite Assets (Custom Theme & JS) -->
  @vite(['resources/css/app.css', 'resources/js/app.js'])
  @stack('styles')
</head>

<body class="bg-default">
  <div class="main-content">

    @yield('content')
  </div>

  <!--   Core   -->
  <script src="{{ asset('argon-dashboard-1.0.0/assets/js/plugins/jquery/dist/jquery.min.js') }}"></script>
  <script src="{{ asset('argon-dashboard-1.0.0/assets/js/plugins/bootstrap/dist/js/bootstrap.bundle.min.js') }}"></script>
  <!--   Argon JS   -->
  <script src="{{ asset('argon-dashboard-1.0.0/assets/js/argon-dashboard.min.js') }}"></script>
  @stack('scripts')
</body>

</html>
