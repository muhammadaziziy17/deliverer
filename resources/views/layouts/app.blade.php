<!DOCTYPE html>
<html lang="en">
    <script src="{{asset('js/jquery.js')}}"></script>
<head>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <!-- CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/simple-notify@0.5.5/dist/simple-notify.min.css" />
@yield('cdn')
<script src="https://cdn.jsdelivr.net/npm/simple-notify@0.5.5/dist/simple-notify.min.js"></script>
<!-- JS -->
  <!-- Required meta tags -->
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title>@yield('title')</title>
  <link rel="stylesheet" href="{{asset('vendors/css/vendor.bundle.base.css')}}">
  <link rel="stylesheet" href="{{asset('vendors/typicons/typicons.css')}}">
  <link rel="stylesheet" href="{{asset('vendors/mdi/css/materialdesignicons.min.css')}}">
  <!-- endinject -->
  <!-- plugin css for this page -->
  <!-- End plugin css for this page -->
  <!-- inject:css -->
  <link rel="stylesheet" href="{{asset('css/vertical-layout-light/style.css')}}">
  <!-- endinject -->
  <link rel="shortcut icon" href="images/favicon.png" />
  <style type="text/css">
    .delivery_product{
        display: grid;
        grid-template-columns: 1fr 1fr 1fr 1fr;
      }
      .monitoring-field{
        display: grid;
        grid-template-columns: 1fr 1fr;
        grid-gap: 30px;
      }
    @media (max-width: 991px){
      .delivery_product{
        display: grid;
        grid-template-columns: 1fr;
      }
      .delivery_product input{
        margin-top: 5px;
      }
      .monitoring-field{
        display: grid;
        grid-template-columns: 1fr;
        grid-gap: 5px;
      }
    }
  </style>
</head>
<body>
  <div class="container-scroller">
    <!-- partial:partials/_navbar.html -->
    <nav class="navbar col-lg-12 col-12 p-0 fixed-top d-flex flex-row">
      <div class="navbar-brand-wrapper d-flex justify-content-center">
        <div class="navbar-brand-inner-wrapper d-flex justify-content-between align-items-center">
          <a class="navbar-brand brand-logo" style="color: white;" href="/">Deliverer</a>
        </div>
      </div>
      <div class="navbar-menu-wrapper d-flex align-items-center justify-content-end">
        <ul class="navbar-nav mr-lg-2">
          <li class="nav-item nav-profile dropdown" style="display: flex;flex-direction: column;margin-top: 15px;">
            <a class="nav-link" href="#" data-toggle="dropdown" id="profileDropdown">
              <span class="nav-profile-name">{{Auth::user()->name}}</span>
            </a>
            <div class="dropdown-menu" aria-labelledby="profileDropdown">
              <a class="dropdown-item" href="{{ route('logout') }}"
                onclick="event.preventDefault();
                document.getElementById('logout-form').submit();">
                  Chiqish
              </a>
              <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                @csrf
              </form>
            </div>
          </li>
        </ul>
        <ul class="navbar-nav navbar-nav-right">
          <li class="nav-item nav-date dropdown">
            <div id="add_btn">
              @yield('btn')
            </div>
            <div id="close_btn">
              @yield('close_btn')
            </div>
          </li>
        </ul>
        <button class="navbar-toggler navbar-toggler-right d-lg-none align-self-center" type="button" data-toggle="offcanvas">
          <span class="typcn typcn-th-menu"></span>
        </button>
      </div>
    </nav>
    <div class="container-fluid page-body-wrapper">
      <!-- partial -->
      <!-- partial:partials/_sidebar.html -->
      <nav class="sidebar sidebar-offcanvas" id="sidebar" style="max-height: 1000px!important;"> 
        <ul class="nav">
          <li class="nav-item">
            <a class="nav-link" style="display: flex;justify-content: space-around;" href="{{route('markets')}}">
              <i class="mdi mdi-cart"></i>
              <span class="menu-title">Do'konlar</span>
            </a>
          </li><br>
          <li class="nav-item">
            <a class="nav-link" style="display: flex;justify-content: space-around;" href="{{route('products')}}">
              <i class="mdi mdi-truck-delivery"></i>
              <span class="menu-title">Mahsulotlar</span>
            </a>
          </li><br>
          <li class="nav-item">
            <a class="nav-link" style="display: flex;justify-content: space-around;" href="{{route('deliveries')}}">
              <i class="mdi mdi-format-horizontal-align-right"></i>
              <span class="menu-title">Yetkazish</span>
            </a>
          </li><br>
          <li class="nav-item">
            <a class="nav-link" style="display: flex;justify-content: space-around;" href="{{route('deliveriesHome')}}">
              <i class="mdi mdi-history"></i>
              <span class="menu-title">Yetkazmalar</span>
            </a>
          </li><br>
          <li class="nav-item">
            <a class="nav-link" style="display: flex;justify-content: space-around;" href="{{route('monitoring')}}">
              <i class="mdi mdi-chart-areaspline"></i>
              <span class="menu-title">Monitoring</span>
            </a>
          </li>
        </ul>
      </nav>
      <!-- partial -->
      <div class="main-panel">
        <div class="content-wrapper">
            @yield('content')
        </div>
        <!-- partial -->
      </div>
      <!-- main-panel ends -->
    </div>
    <!-- page-body-wrapper ends -->
  </div>
</body>
<script src="{{asset('vendors/js/vendor.bundle.base.js')}}"></script>
  <!-- endinject -->
  <!-- Plugin js for this page-->
  <!-- End plugin js for this page-->
  <!-- inject:js -->
  <script src="js/off-canvas.js"></script>
  <script src="js/hoverable-collapse.js"></script>
  <script src="js/template.js"></script>
  <!-- endinject -->
  <!-- Custom js for this page-->
  <script src="js/dashboard.js"></script>
</html>

