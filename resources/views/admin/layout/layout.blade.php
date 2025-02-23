<!DOCTYPE html>
<html lang="en">


<!-- Mirrored from coderthemes.com/zircos/layouts/vertical/index.html by HTTrack Website Copier/3.x [XR&CO'2014], Mon, 23 Sep 2024 14:00:21 GMT -->

<head>
    <meta charset="utf-8" />
    <title>@yield('title')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta content="Responsive bootstrap 4 admin template" name="description" />
    <meta content="Coderthemes" name="author" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    @include('admin.includes.head')

    @yield('custom-css')


</head>

<body>
    

    <!-- Begin page -->
    <div id="wrapper">



        <!-- Topbar Start -->
        @include('admin.includes.header')
        <!-- end Topbar -->

        <!-- ========== Left Sidebar Start ========== -->
        @include('admin.includes.sidebar_bar')
        <!-- Left Sidebar End -->

        <!-- ============================================================== -->
        <!-- Start Page Content here -->
        <!-- ============================================================== -->

        @yield('body')

        <!-- ============================================================== -->
        <!-- End Page content -->
        <!-- ============================================================== -->
        @include('admin.includes.footer')
    </div>
    <!-- END wrapper -->



    <!-- Vendor js -->
    @include('admin.includes.script')
    @yield('custom-js')

</body>


<!-- Mirrored from coderthemes.com/zircos/layouts/vertical/index.html by HTTrack Website Copier/3.x [XR&CO'2014], Mon, 23 Sep 2024 14:02:09 GMT -->

</html>
