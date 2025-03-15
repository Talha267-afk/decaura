@extends('admin.layout.layout')
@section('title' , 'Dashboard')
@section('body')
<div class="content-page">
    <div class="content">

        <!-- Start Content-->
        <div class="container-fluid">
            <!-- start page title -->
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box">
                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="{{route('admin.dashboard')}}">Decaura</a></li>
                                <li class="breadcrumb-item"><a href="{{route('admin.dashboard')}}">Dashboard </a></li>
                                <li class="breadcrumb-item active">Dashboard</li>
                            </ol>
                        </div>
                        <h4 class="page-title">Dashboard</h4>
                    </div>
                </div>
            </div>
            <!-- end page title -->

            <div class="row">
                <div class="col-lg-6 col-xl-3">
                    <div class="card widget-box-three">
                        <div class="card-body">
                            <div class="float-right mt-2">
                                <i class=" fab fa-product-hunt display-3 m-0"></i>
                            </div>
                            <div class="overflow-hidden">
                                <p class="text-uppercase font-weight-medium text-truncate mb-2">Products</p>
                                <h2 class="mb-0"><span data-plugin="counterup">{{$products ?? ''}}</span> <i class="mdi mdi-arrow-up text-success font-24"></i></h2>
                                {{-- <p class="text-muted mt-2 m-0"><span class="font-weight-medium">Last:</span> 30.4k</p> --}}
                            </div>
                        </div>
                    </div>
                </div>
                <!-- end col -->

                <div class="col-lg-6 col-xl-3">
                    <div class="card widget-box-three">
                        <div class="card-body">
                            <div class="float-right mt-2">
                                <i class="fas fa-th-large display-3 m-0"></i>
                            </div>
                            <div class="overflow-hidden">
                                <p class="text-uppercase font-weight-medium text-truncate mb-2">Categories</p>
                                <h2 class="mb-0"><span data-plugin="counterup">{{$categories ?? ''}}</span> <i class="mdi mdi-arrow-up text-success font-24"></i></h2>
                                {{-- <p class="text-muted mt-2 m-0"><span class="font-weight-medium">Last:</span> 1250</p> --}}
                            </div>

                        </div>
                    </div>
                </div>
                <!-- end col -->

                <div class="col-lg-6 col-xl-3">
                    <div class="card widget-box-three">
                        <div class="card-body">
                            <div class="float-right mt-2">
                                <i class="fas fa-ruler display-3 m-0"></i>
                            </div>
                            <div class="overflow-hidden">
                                <p class="text-uppercase font-weight-medium text-truncate mb-2">Sizes</p>
                                <h2 class="mb-0"><span data-plugin="counterup">{{$size}}</span> <i class="mdi mdi-arrow-up text-success font-24"></i></h2>
                                {{-- <p class="text-muted mt-2 m-0"><span class="font-weight-medium">Last:</span> 956</p> --}}
                            </div>
                        </div>
                    </div>
                </div>
                <!-- end col -->

                <div class="col-lg-6 col-xl-3">
                    <div class="card widget-box-three">
                        <div class="card-body">
                            <div class="float-right mt-2">
                                <i class="fas fa-clipboard-list display-3 m-0"></i>
                            </div>
                            <div class="overflow-hidden">
                                <p class="text-uppercase font-weight-medium text-truncate mb-2">Orders</p>
                                <h2 class="mb-0"><span data-plugin="counterup">{{$orders ?? ''}}</span><i class="mdi mdi-arrow-up text-success font-24"></i></h2>
                                {{-- <p class="text-muted mt-2 m-0"><span class="font-weight-medium">Last:</span> 40.33k</p> --}}
                            </div>
                        </div>
                    </div>
                </div>
                <!-- end col -->

                <!-- end col -->

                <div class="col-lg-6 col-xl-3">
                    <div class="card widget-box-three">
                        <div class="card-body">
                            <div class="float-right mt-2">
                                <i class="fas fa-clipboard-check display-3 m-0"></i>
                            </div>
                            <div class="overflow-hidden">
                                <p class="text-uppercase font-weight-medium text-truncate mb-2">Accepted Orders</p>
                                <h2 class="mb-0"><span data-plugin="counterup">{{$acceptedOrders ?? ''}}</span> <i class="mdi mdi-arrow-up text-success font-24"></i></h2>
                                {{-- <p class="text-muted mt-2 m-0"><span class="font-weight-medium">Last:</span> 956</p> --}}
                            </div>

                        </div>
                    </div>
                </div>
                <!-- end col -->

                <div class="col-lg-6 col-xl-3">
                    <div class="card widget-box-three">
                        <div class="card-body">
                            <div class="float-right mt-2">
                                <i class="fas fa-times-circle display-3 m-0"></i>
                            </div>
                            <div class="overflow-hidden">
                                <p class="text-uppercase font-weight-medium text-truncate mb-2">Rejected Orders</p>
                                <h2 class="mb-0"><span data-plugin="counterup">{{$rejectedOrders ?? ''}}</span> <i class="mdi mdi-arrow-up text-success font-24"></i></h2>
                                {{-- <p class="text-muted mt-2 m-0"><span class="font-weight-medium">Last:</span> 956</p> --}}
                            </div>
                        </div>
                    </div>
                </div>
                <!-- end col -->

                <div class="col-lg-6 col-xl-3">
                    <div class="card widget-box-three">
                        <div class="card-body">
                            <div class="float-right mt-2">
                                <i class="fas fa-hourglass-half display-3 m-0"></i>
                            </div>
                            <div class="overflow-hidden">
                                <p class="text-uppercase font-weight-medium text-truncate mb-2">Pending Orders</p>
                                <h2 class="mb-0"><span data-plugin="counterup">{{$pendingOrders ?? ''}}</span> <i class="mdi mdi-arrow-up text-success font-24"></i></h2>
                                {{-- <p class="text-muted mt-2 m-0"><span class="font-weight-medium">Last:</span> 956</p> --}}
                            </div>
                        </div>
                    </div>
                </div>


                <div class="col-lg-6 col-xl-3">
                    <div class="card widget-box-three">
                        <div class="card-body">
                            <div class="float-right mt-2">
                                <i class="fas fa-user-plus display-3 m-0"></i>
                            </div>
                            <div class="overflow-hidden">
                                <p class="text-uppercase font-weight-medium text-truncate mb-2">Registered Users</p>
                                <h2 class="mb-0"><span data-plugin="counterup">{{$user ?? ''}}</span> <i class="mdi mdi-arrow-up text-success font-24"></i></h2>
                                {{-- <p class="text-muted mt-2 m-0"><span class="font-weight-medium">Last:</span> 956</p> --}}
                            </div>
                        </div>
                    </div>
                </div>
                <!-- end col -->
            </div>
            <!-- end row -->
{{-- 
            <div class="row">
                <div class="col-xl-4">
                    <div class="card-box">

                        <h4 class="header-title mb-4">Daily Sales</h4>

                        <div class="widget-chart text-center">
                            <div id="morris-donut-example" class="morris-charts" style="height: 245px;"></div>
                            <ul class="list-inline chart-detail-list mb-0">
                                <li class="list-inline-item">
                                    <h6 class="text-danger"><i class="fa fa-circle mr-2"></i>Series A</h6>
                                </li>
                                <li class="list-inline-item">
                                    <h6 class="text-success"><i class="fa fa-circle mr-2"></i>Series B</h6>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
                <!-- end col -->

                <div class="col-xl-4">
                    <div class="card-box">

                        <h4 class="header-title mb-4">Statistics</h4>
                        <div id="morris-bar-example" class="text-center morris-charts" style="height: 280px;"></div>
                    </div>
                </div>
                <!-- end col -->

                <div class="col-xl-4">
                    <div class="card-box">

                        <h4 class="header-title mb-4">Total Revenue</h4>
                        <div id="morris-line-example" class="text-center morris-charts" style="height: 280px;"></div>
                    </div>
                </div>
                <!-- end col -->

            </div> --}}
            <!-- end row -->



        </div>
        <!-- end container-fluid -->

    </div>
    <!-- end content -->
</div>

@endsection
@section('custom-js')
<script src="{{asset('admin')}}/assets/js/pages/dashboard.init.js"></script>

@endsection

