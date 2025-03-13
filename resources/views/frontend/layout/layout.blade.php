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
    @include('frontend.includes.scroll')
    @include('frontend.includes.loader')

    <div id="wrapper">
        @include('frontend.includes.header')
        @yield('body')
        @include('frontend.includes.footer')
    </div>

    @include('frontend.includes.modal')

   <!-- Fake Sales Popup -->
<div class="sales-popup" id="salesPopup">
    <button class="close-btn" id="closePopup">&times;</button> <!-- Small Close Button -->
    <img id="salesPopupImg" src="" alt="Product Image">
    <div class="sales-popup-content">
        <p><span class="buyer-name" id="buyerName"></span> just purchased a <span id="salesPopupText"></span>!</p>
        <small id="timeAgo"></small>
    </div>
</div>

    @include('frontend.includes.script')
    @yield('custom-js')

    <script>
        var productImages = {!! json_encode([
            asset('frontend/images/products/popup/1.jpg'),
            asset('frontend/images/products/popup/2.jpg'),
            asset('frontend/images/products/popup/3.jpg'),
            asset('frontend/images/products/popup/4.jpg'),
            asset('frontend/images/products/popup/5.jpg')
        ]) !!};
    </script>
</body>
</html>
