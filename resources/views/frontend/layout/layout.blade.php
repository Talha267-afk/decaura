
<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="en-US" lang="en-US">
<head>
    <meta charset="utf-8">
    <title>@yield('title')</title>

    <meta name="author" content="themesflat.com">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
    <meta name="description" content="Themesflat Modave, Multipurpose eCommerce Template">

  @include('frontend.includes.head')
  @yield('custom-css')

</head>

<body class="preload-wrapper popup-loader">

    @include('frontend.includes.wp_button')
    <!-- Scroll Top -->
    @include('frontend.includes.scroll')

    <!-- preload -->
    @include('frontend.includes.loader')
    <!-- /preload -->

    <div id="wrapper">
        <!-- Top Bar-->
        @include('frontend.includes.header')
        <!-- /Header -->
        <!-- Slider -->
        @yield('body')
        <!-- /Iconbox -->
        <!-- Footer -->
       @include('frontend.includes.footer')
        <!-- /Footer -->



    </div>

    <!-- auto popup  -->
    @include('frontend.includes.modal')
    <!-- /quickAdd -->

    <!-- Javascript -->
    @include('frontend.includes.script')
    @yield('custom-js')
</body>


</html>
