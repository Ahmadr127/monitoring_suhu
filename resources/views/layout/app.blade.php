<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SI Suhu - Azra')</title>
    <!-- Favicon -->
    <link href="{{ asset('img/favicon_azra.png') }}" rel="icon" type="image/png">
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700" rel="stylesheet">
    <!-- Icons -->
    <link href="{{ asset('argon-dashboard-1.0.0/assets/js/plugins/nucleo/css/nucleo.css') }}" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css"
        integrity="sha512-1ycn6IcaQQ40/MKBW2W4Rhis/DbILU74C1vSrLJxCq57o941Ym01SwNsOMqvEBFlcgUa6xLiPY/NS5R+E6ztJQ=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <!-- CSS Files -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <!-- CSS Files -->
    <link href="https://cdn.jsdelivr.net/npm/choices.js/public/assets/styles/choices.min.css" rel="stylesheet">
    <link href="{{ asset('argon-dashboard-1.0.0/assets/css/argon-dashboard.css') }}" rel="stylesheet" />
    <!-- Vite Assets (Custom Theme & JS) -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link rel="stylesheet" href="{{ asset('css/custom.css') }}">
    @stack('styles')
</head>

<body class="">
    <div id="page-loader">
        <div class="spinner-border" role="status">
            <span class="sr-only">Loading...</span>
        </div>
    </div>
    @include('layout.partials.sidebar')
    <div class="main-content">
        @include('layout.partials.navbar')
        <div class="flex-grow-1">
            @yield('content')
        </div>
        <div class="container-fluid">
            @include('layout.partials.footer')
        </div>
    </div>
    <!--   Core   -->
    <script src="{{ asset('argon-dashboard-1.0.0/assets/js/plugins/jquery/dist/jquery.min.js') }}"></script>
    <script src="{{ asset('argon-dashboard-1.0.0/assets/js/plugins/bootstrap/dist/js/bootstrap.bundle.min.js') }}"></script>
    <!--   Optional JS   -->
    <script src="{{ asset('argon-dashboard-1.0.0/assets/js/plugins/chart.js/dist/Chart.min.js') }}"></script>
    <script src="{{ asset('argon-dashboard-1.0.0/assets/js/plugins/chart.js/dist/Chart.extension.js') }}"></script>
    <!--   Argon JS   -->
    <script src="{{ asset('argon-dashboard-1.0.0/assets/js/argon-dashboard.min.js') }}"></script>
    <!-- Choices.js -->
    <script src="https://cdn.jsdelivr.net/npm/choices.js/public/assets/scripts/choices.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const selects = document.querySelectorAll('select.form-control:not(.choices-multi)');
            selects.forEach(select => {
                new Choices(select, {
                    searchEnabled: false,
                    itemSelectText: '',
                    shouldSort: false,
                    position: 'bottom',
                    classNames: {
                        containerInner: 'choices__inner form-control form-control-sm',
                    }
                });
            });

            // Handle Page Loader on Form Submit (Filters)
            $('form').on('submit', function() {
                $('#page-loader').css('display', 'flex').hide().fadeIn(200);
            });
        });
    </script>
    @stack('scripts')
</body>

</html>
