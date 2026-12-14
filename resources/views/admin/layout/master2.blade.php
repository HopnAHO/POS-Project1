<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>POS Admin Dashboard</title>

    <!-- Custom fonts for this template-->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
        integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link
        href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">

    <!-- Custom styles for this template-->
    <link href="{{asset('admin2/css/sb-admin-2.min.css')}}" rel="stylesheet">
     {{-- <link href="https://cdn.lineicons.com/5.1/line/lineicons.css" rel="stylesheet"/> --}}
      <!-- ========== All CSS files linkup ========= -->
    <link rel="stylesheet" href="{{asset('admin/css/bootstrap.min.css')}}" />
    <link rel="stylesheet" href="{{asset('admin/css/lineicons.css')}}" rel="stylesheet" type="text/css" />
    <link rel="stylesheet" href="{{asset('admin/css/materialdesignicons.min.css')}}" rel="stylesheet" type="text/css" />
    <link rel="stylesheet" href="{{asset('admin/css/fullcalendar.css')}}" />
    <link rel="stylesheet" href="{{asset('admin/css/fullcalendar.css')}}" />
    <link rel="stylesheet" href="{{asset('admin/css/main.css')}}" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">
    <link href="https://cdn.lineicons.com/5.1/line/lineicons.css" rel="stylesheet"/>
    <link rel="stylesheet" href="{{asset('admin2/css/responsive.css')}}">
</head>

<body id="page-top">

    <!-- Page Wrapper -->
    <div id="wrapper">


        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">

            <!-- Main Content -->
            <div id="content">

                <!-- Topbar -->
                <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">



                    <!-- Sidebar toggle (shows only under 1200px) -->
                    <button type="button" id="menu-toggle" class="btn btn-light d-xl-none" aria-label="Toggle sidebar">
                        <i class="fa-solid fa-bars"></i>
                    </button>

                    <!-- Topbar Navbar -->
                    <ul class="navbar-nav ml-auto">
                        <!-- Nav Item - User Information -->
                        <li class="nav-item dropdown no-arrow">
                            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <span class="mr-2 d-none d-lg-inline text-gray-600 small">{{ auth()->user()->name }}</span>
                                <img class="img-profile rounded-circle" src="{{ asset(auth()->user()->profile == null ? 'admin/images/profile/profile-image.png' : 'profile/'.auth()->user()->profile) }}">
                            </a>
                            <!-- Dropdown - User Information -->
                            <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in"
                                aria-labelledby="userDropdown">
                                <a class="dropdown-item" href="{{route('adminHome')}}">
                                    <i class="fa-solid fa-house-chimney mr-2 text-gray-400"></i>
                                    Home
                                </a>
                                <a class="dropdown-item" href="{{route('profile#Page')}}">
                                    <i class="fas fa-user fa-sm fa-fw mr-2 text-gray-400"></i>
                                    Profile
                                </a>

                                @if (Auth::user()->role == 'superadmin' )
                                    <a class="dropdown-item" href="{{ route('addNewAdminPage') }}">
                                        <i class="fas fa-cogs fa-sm fa-fw mr-2 text-gray-400"></i>
                                        Add New Admin Account
                                    </a>
                                    <a class="dropdown-item" href="{{route('admin#list#page')}}">
                                        <i class="fas fa-users fa-sm fa-fw mr-2 text-gray-400"></i>
                                        Admin List
                                    </a>

                                    <a class="dropdown-item" href="{{route('user#List#Page')}}">
                                        <i class="fas fa-cogs fa-sm fa-fw mr-2 text-gray-400"></i>
                                        User List
                                    </a>
                                @endif

                                <a class="dropdown-item" href="{{route('changePasswordPage')}}">
                                    <i class="fa-solid fa-lock fa-sm fa-fw mr-2 text-gray-400"></i></i></i>
                                    Change Password
                                </a>
                                <div class="dropdown-divider"></div>
                                <span class="dropdown-item" data-toggle="modal" data-target="#logoutModal">
                                    <form action="{{ route('logout') }}" method="post">
                                        @csrf
                                        <input type="submit" class="btn btn-dark text-white w-100" value="Logout">
                                    </form>
                                </span>
                            </div>
                        </li>

                    </ul>

                </nav>
                <!-- End of Topbar -->

                <!-- ======== sidebar-nav start =========== -->
                <aside class="sidebar-nav-wrapper">
                <div class="navbar-logo">
                    @if (Auth::user()->role == 'superadmin')
                        <h3><b><i>SUPERADMIN</i></b></h3>
                    @elseif (Auth::user()->role == 'admin')
                        <h3><b><i>ADMIN</i></b></h3>
                    @endif
                </div>
                <nav class="sidebar-nav">
                    <ul>
                    <li class="nav-item nav-item-has-children">
                        <a
                        href="#0"
                        data-bs-toggle="collapse"
                        data-bs-target="#ddmenu_1"
                        data-toggle="collapse"
                        data-target="#ddmenu_1"
                        aria-controls="ddmenu_1"
                        aria-expanded="false"
                        aria-label="Toggle navigation"
                        >
                        <span class="icon">
                            <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M8.74999 18.3333C12.2376 18.3333 15.1364 15.8128 15.7244 12.4941C15.8448 11.8143 15.2737 11.25 14.5833 11.25H9.99999C9.30966 11.25 8.74999 10.6903 8.74999 10V5.41666C8.74999 4.7263 8.18563 4.15512 7.50586 4.27556C4.18711 4.86357 1.66666 7.76243 1.66666 11.25C1.66666 15.162 4.83797 18.3333 8.74999 18.3333Z" />
                            <path
                                d="M17.0833 10C17.7737 10 18.3432 9.43708 18.2408 8.75433C17.7005 5.14918 14.8508 2.29947 11.2457 1.75912C10.5629 1.6568 10 2.2263 10 2.91665V9.16666C10 9.62691 10.3731 10 10.8333 10H17.0833Z" />
                            </svg>
                        </span>
                        <span class="text">Dashboard</span>
                        </a>
                        <ul id="ddmenu_1" class="collapse show dropdown-nav">
                        <li>
                            <a href="{{ route('adminHome') }}" class="active"> Home </a>
                        </li>
                        <li>
                            <a href="{{ route('category#list') }}" class="active"> Category </a>
                        </li>
                        @if (Auth::user()->role == 'superadmin')
                                <li>
                                    <a href="{{ route('paymentPage') }}" class="active"> Payment Method </a>
                                </li>
                        @endif
                        <li>
                            <a href="{{route('add#Product#Page')}}" class="active"> Add Prodect </a>
                        </li>
                        <li>
                            <a href="{{route('product#List#Page')}}" class="active"> Prodect List </a>
                        </li>
                        <li>
                            <a href="{{route('order#List#Page')}}" class="active"> Order Board</a>
                        </li>
                        <li>
                            <a href="{{route('sale#Info')}}" class="active"> Sale Information</a>
                        </li>
                        <li>
                            <a href="{{route('contact#Page')}}" class="active"> Contact </a>
                        </li>
                        <li class="nav-item">
                            <span class="text" >
                                <form action="{{ route('logout') }}" method="post">
                                    @csrf
                                    <button type="submit" class="btn btn-sm p-1">Logout</button>
                                </form>
                            </span>
                        </li>
                        </ul>
                    </li>
                    </ul>
                </nav>
                <div class="promo-box">
                    <div class="promo-icon">
                    {{-- <img class="mx-auto" src="./assets/images/logo/logo-icon-big.svg" alt="Logo"> --}}
                    </div>
                    <h3>Upgrade to PRO</h3>
                    <p>Improve your development process and start doing more with PlainAdmin PRO!</p>
                    <a href="https://plainadmin.com/pro" target="_blank" rel="nofollow" class="main-btn primary-btn btn-hover">
                    Upgrade to PRO
                    </a>
                </div>
                </aside>
                <div class="overlay"></div>
                <!-- ======== sidebar-nav end =========== -->

                <!-- Begin Page Content -->
                @yield('container2')
                @include('sweetalert::alert')
                <!-- /.container-fluid -->

                <!-- Bootstrap core JavaScript-->
                {{-- <script src="{{ asset('admin2/vendor/jquery/jquery.min.js') }}"></script> --}}
                <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"
                    integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g=="
                    crossorigin="anonymous" referrerpolicy="no-referrer"></script>
                <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
                <script src="{{ asset('admin2/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>

                <!-- Core plugin JavaScript-->
                <script src="{{ asset('admin2/vendor/jquery-easing/jquery.easing.min.js') }}"></script>

                <!-- Custom scripts for all pages-->
                <script src="{{ asset('admin2/js/sb-admin-2.min.js') }}"></script>

                <!-- Sidebar open/close (under 1200px) -->
                <script>
                    document.addEventListener('DOMContentLoaded', function () {
                        var sidebar = document.querySelector('.sidebar-nav-wrapper');
                        var overlay = document.querySelector('.overlay');
                        var btn = document.getElementById('menu-toggle');
                        if (!sidebar || !overlay || !btn) return;

                        function setOpen(open) {
                            sidebar.classList.toggle('active', open);
                            overlay.classList.toggle('active', open);
                            document.body.classList.toggle('sidebar-open', open);
                        }
                        btn.addEventListener('click', function () {
                            setOpen(!sidebar.classList.contains('active'));
                        });
                        overlay.addEventListener('click', function () { setOpen(false); });
                        window.addEventListener('resize', function () {
                            if (window.innerWidth >= 1200) setOpen(false);
                        });
                    });
                </script>

                @yield('scriptSource')

</body>

    {{-- <script>
        function loadfile(event){
            var reader = new FileReader();
            reader.onload = function(){
                var output = document.getElementById('output');
                output.src = reader.result;
            }
            reader.readAsDataURL(event.target.files[0]);
        }
    </script> --}}
    @stack('loadImgScript')

</html>
