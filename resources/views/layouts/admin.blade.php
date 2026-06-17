<!doctype html>
<html lang="id" class="semi-dark">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>SPK Magang - Dinkominfotik Brebes</title>

    <link href="{{ asset('assets/plugins/simplebar/css/simplebar.css') }}" rel="stylesheet" />
    <link href="{{ asset('assets/plugins/perfect-scrollbar/css/perfect-scrollbar.css') }}" rel="stylesheet" />
    <link href="{{ asset('assets/plugins/metismenu/css/metisMenu.min.css') }}" rel="stylesheet" />

    <link href="{{ asset('assets/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/bootstrap-extended.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/style.css') }}" rel="stylesheet"> 
    <link href="{{ asset('assets/css/icons.css') }}" rel="stylesheet">

    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500&display=swap" rel="stylesheet">
    <link href="{{ asset('assets/css/dark-theme.css') }}" rel="stylesheet" />
    <link href="{{ asset('assets/css/semi-dark.css') }}" rel="stylesheet" />
    <link href="{{ asset('assets/css/header-colors.css') }}" rel="stylesheet" />
</head>

<body>
    <div class="wrapper">
        
        @include('layouts.sidebar')
        
        @include('layouts.header')
        
        <div class="page-wrapper">
            <div class="page-content">
                @yield('content')
            </div>
        </div>
        
        <footer class="page-footer">
            <p class="mb-0">Copyright © {{ date('Y') }} Dinkominfotik Brebes. All right reserved.</p>
        </footer>
    </div>

    <script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/js/jquery.min.js') }}"></script>
    <script src="{{ asset('assets/plugins/simplebar/js/simplebar.min.js') }}"></script>
    <script src="{{ asset('assets/plugins/metismenu/js/metisMenu.min.js') }}"></script>
    <script src="{{ asset('assets/plugins/perfect-scrollbar/js/perfect-scrollbar.js') }}"></script>
    <script src="{{ asset('assets/js/app.js') }}"></script>
    
    @stack('scripts')

    <script>
        $(document).ready(function() {
            "use strict";

            // Reset event click lama agar tidak bentrok
            $(".toggle-icon").off("click");
            $(".mobile-toggle-menu").off("click");

            // 1. Tombol Panah (Sidebar) & Hamburger (Header)
            $(".toggle-icon, .mobile-toggle-menu").on("click", function() {
                // Tambah/Hapus class 'toggled' pada wrapper
                $(".wrapper").toggleClass("toggled");

                // Ubah ikon panah (Kiri <-> Kanan)
                if ($(".wrapper").hasClass("toggled")) {
                    $(".toggle-icon i").removeClass("bx-arrow-to-left").addClass("bx-arrow-to-right");
                } else {
                    $(".toggle-icon i").removeClass("bx-arrow-to-right").addClass("bx-arrow-to-left");
                }
            });

            // 2. Efek Hover saat Sidebar Tertutup (Mode Icon Saja)
            $(".sidebar-wrapper").hover(
                function() {
                    // Mouse Masuk
                    if ($(".wrapper").hasClass("toggled")) {
                        $(".wrapper").addClass("sidebar-hovered");
                    }
                }, 
                function() {
                    // Mouse Keluar
                    if ($(".wrapper").hasClass("toggled")) {
                        $(".wrapper").removeClass("sidebar-hovered");
                    }
                }
            );
        });
    </script>
</body>
</html>