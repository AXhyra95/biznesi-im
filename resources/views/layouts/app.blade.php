<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no" name="viewport">
        <link rel="shortcut icon" type="image/x-icon" href="{{ asset('public/img/favicon.jpg') }}">

        <!-- CSRF Token -->
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>Biznesi im</title>

        <!-- Stilet -->
        <link rel="stylesheet" href="{{ asset('css/app.min.css') }} ">
        <link rel="stylesheet" href="{{ asset('css/style.css') }}">
        <link rel="stylesheet" href="{{ asset('css/components.css') }}">
        <link rel="stylesheet" href="{{ asset('css/custom.css') }}"> 

        {{-- Librari shtese --}}
        <link rel="stylesheet" href="{{ asset('bundles/fontawesome/css/all.min.css') }}">
        <link rel="stylesheet" href="{{ asset('bundles/datatables/datatables.min.css') }}">        
        <link rel="stylesheet" href="{{ asset('bundles/izitoast/iziToast.min.css') }}">
        {{-- <link rel="stylesheet" href="{{ asset('bundles/bootstrap-select/css/bootstrap-select.min.css') }}"> --}}
        {{-- Select2 --}}
        <link rel="stylesheet" href="{{ asset('bundles/select2/dist/css/select2.min.css') }}"/>
        <link rel="stylesheet" href="{{ asset('bundles/ttskch/select2-bootstrap4-theme/dist/select2-bootstrap4.min.css') }}"/>
        {{-- daterangepicker --}}
        <link rel="stylesheet" type="text/css" href="{{ asset('bundles/daterangepicker/daterangepicker.css') }}" />
        {{-- checkboxes ne datatable --}}
        <link rel="stylesheet" type="text/css" href="{{ asset('bundles/datatables-checkboxes/checkboxes.css') }}" />

        {{-- Linqe per kalendarin --}}
        <link rel="stylesheet" type="text/css" href="{{ asset('bundles/fullcalendar-scheduler/main.min.css') }}" />

        {{-- Date picker --}}
        <link rel="stylesheet" type="text/css" href="{{ asset('bundles/bootstrap-datepicker/1.8.0/bootstrap-datepicker.css') }}" />

        <style>
            #overlay {
              position: fixed;
              display: none;
              width: 100%;
              height: 100%;
              top: 0;
              left: 0;
              right: 0;
              bottom: 0;
              background-color: rgba(32, 32, 32, 0.5);
              z-index: 9999999;
            }

            #spinner{
                position: absolute;
                top: 50%;
                left: 50%;
                color: white;
                
            }

            #btn-back-to-top {
                position: fixed;
                bottom: 20px;
                right: 20px;
                display: none;
                z-index: 999999999999999;
            }
        </style>

    </head>

    <body class="light light-sidebar theme-white">
        {{-- Butoni me shigjete qe te dergon ne krye te faqes. --}}
        <button type="button" class="btn btn-primary btn-floating" id="btn-back-to-top">
            <i class="fas fa-arrow-up"></i>
        </button>
        {{-- Kur bejme reload. --}}
        <div id="overlay">
            <div id="spinner" style="width: 3rem; height: 3rem;" class="spinner-border text-light" role="status">
            </div>
        </div>
        {{-- Permbajtja e faqes. --}}
        <div id="app">
            <div class="main-wrapper main-wrapper-1">
                <div class="navbar-bg"></div>
                @include('includes.navbar')
                @include('includes.sidebar')
                <div class="main-content">
                    @yield('content')
                </div>             
            </div>
        </div>

        {{-- Skriptet --}}
        <script src="{{ asset('js/app.min.js') }}"></script>   
        <script src="{{ asset('js/scripts.js') }}"></script>

        {{-- Librari shtese --}}
        <script src="{{ asset('bundles/fontawesome/js/all.min.js') }}"></script>
        <script src="{{ asset('bundles/datatables/datatables.min.js') }}"></script>
        <script src="{{ asset('bundles/izitoast/iziToast.min.js') }}"></script>
        <script src="{{ asset('bundles/sweetalert/sweetalert.min.js') }}"></script>
        <script src="{{ asset('bundles/select2/dist/js/select2.min.js') }}"></script>
        <script src="{{ asset('bundles/daterangepicker/daterangepicker.js') }}"></script>
        <script src="{{ asset('bundles/datatables-checkboxes/checkboxes.js') }}"></script>

        {{-- Date picker --}}
        <script src="{{ asset('bundles/bootstrap-datepicker/1.8.0/bootstrap-datepicker.js') }}" defer=""></script>
        {{-- Qrcode --}}
        <script src="{{ asset('bundles/qrcodejs/qrcode.min.js') }}" defer=""></script>
        {{-- schedulerLicenseKey: '0078504969-fcs-1579852989', --}}

        @yield('scripts')

        <script>

            $(document).ready(function() {

                $('body').tooltip({selector: '[data-toggle="tooltip"]'});

                //Get the button
                let mybutton = document.getElementById("btn-back-to-top");

                // When the user scrolls down 20px from the top of the document, show the button
                window.onscroll = function () {
                    scrollFunction();
                };

                function scrollFunction() {
                    if (
                        document.body.scrollTop > 20 ||
                        document.documentElement.scrollTop > 20
                    ) {
                        mybutton.style.display = "block";
                    } else {
                        mybutton.style.display = "none";
                    }
                }
                // When the user clicks on the button, scroll to the top of the document
                mybutton.addEventListener("click", backToTop);

                function backToTop() {
                    document.body.scrollTop = 0;
                    document.documentElement.scrollTop = 0;
                }
            });

            @if (Session::has('mesazh'))
                var alermessage = "@php echo Session::get('mesazh'); @endphp";

                iziToast.success({
                    title: alermessage,
                    position: 'topRight',
                    backgroundColor: '#54ca68',
                    theme: 'dark',
                    color: '#ffffff',
                });                 
            @elseif (Session::has('gabim'))
                var alermessage = "@php echo Session::get('gabim'); @endphp";
                iziToast.error({
                    title: alermessage,
                    position: 'topRight',
                    backgroundColor: '#fc544b',
                    theme: 'dark',
                    color: '#ffffff',
                });
            @elseif (Session::has('info'))
                var alermessage = "@php echo Session::get('info'); @endphp";
                iziToast.error({
                    title: alermessage,
                    position: 'topRight',
                    backgroundColor: '#17a2b8',
                    theme: 'dark',
                    color: '#ffffff',
                });
            @endif

            // Formaton shumat.
            function formatPrice(x) {
                return parseFloat(x).toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2});
            }

            // Hap new window per te gjeneruar faturen ne pdf.
            async function openWindow (url, name, props) {
                let windowRef = null;
                windowRef = window.open(url, name, props);
                if (!windowRef.opener) {
                    windowRef.opener = self;
                }
                windowRef.focus();
                return windowRef;
            }

            // Marrim tektet e perkthyera per menyren e identifikimit.
            function menyraIdentifikimitText(value) {

                let marrimTekstin = "";
                switch (value) {
                    case 'NUIS':
                        marrimTekstin = "{{ __('perkthime.nuismenyreidentifikimi') }}";
                        break;
                    case 'ID':
                        marrimTekstin = "{{ __('perkthime.idmenyreidentifikimi') }}";
                        break;
                    case 'PASS':
                        marrimTekstin = "{{ __('perkthime.passmenyreidentifikimi') }}";
                        break;
                    case 'VAT':
                        marrimTekstin = "{{ __('perkthime.vatmenyreidentifikimi') }}";
                        break;
                    case 'TAX':
                        marrimTekstin = "{{ __('perkthime.taxmenyreidentifikimi') }}";
                        break;
                    case 'SOC':
                        marrimTekstin = "{{ __('perkthime.socmenyreidentifikimi') }}";
                        break;
                }
                return marrimTekstin;
            }

        </script>
        {{-- @include('notifications.chat') --}}

    </body>
</html>