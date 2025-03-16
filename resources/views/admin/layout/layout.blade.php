<!DOCTYPE html>
<html lang="en">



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


    <div id="wrapper">



        @include('admin.includes.header')

        @include('admin.includes.sidebar_bar')


        @yield('body')


        @include('admin.includes.footer')
    </div>
   
    @include('admin.includes.script')
    @yield('custom-js')

</body>



</html>
