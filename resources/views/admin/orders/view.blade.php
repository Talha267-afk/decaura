@extends('admin.layout.layout')
@section('title', 'Order View')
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
                                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Decaura</a></li>
                                    <li class="breadcrumb-item"><a href="javascript: void(0);">Order</a></li>
                                    <li class="breadcrumb-item active">View</li>
                                </ol>
                            </div>
                            <h4 class="page-title">Add Products</h4>
                        </div>
                    </div>
                </div>
                <!-- end page title -->

                <div class="row">
                    <div class="col-12">
                        <div class="card-box">
                            <div class="row">
                                <div class="col-lg-6 ">
                                    <form id="addProduct">
                                        @csrf
                                        <div class="form-group">
                                            <label>First Name</label>
                                            <input disabled value="{{$viewProduct->first_name ?? ''}}"  type="text" name="name" class="form-control" />
                                        </div>
                                        <div class="form-group">
                                            <label>E-mail</label>
                                            <input disabled  value="{{$viewProduct->email ?? ''}}" type="text" name="name" class="form-control" />
                                        </div>
                                        <div class="form-group">
                                            @php
                                            $productNames = App\Models\Product::whereIn('id', $viewProduct->product_id)->pluck('name')->toArray();
                                            $productNamesString = implode(', ', $productNames);
                                        @endphp

                                            <label>Product Name</label>
                                            <input disabled value="{{ $productNamesString }}"
                                                   type="text" name="name" class="form-control" />
                                        </div>
                                        <div class="form-group">
                                            <label>Product Size</label>
                                            <input disabled value="{{ is_array($viewProduct->size) ? implode(', ', $viewProduct->size) : $viewProduct->size }}"
                                                   type="text" name="name" class="form-control" />
                                        </div>
                                        <div class="form-group">
                                            <label>Street</label>
                                            <input  disabled value="{{$viewProduct->street ?? ''}}" type="text" name="name" class="form-control" />
                                        </div>
                                        <div class="form-group">
                                            <label>Total Price</label>
                                            <input  disabled value="{{$viewProduct->total_price    ?? ''}}" type="text" name="name" class="form-control" />
                                        </div>

                                </div>
                                <div class="col-lg-6 ">
                                    <div class="form-group">
                                        <label>Last Name</label>
                                        <input disabled  value="{{$viewProduct->last_name ?? ''}}" name="price" type="integer" class="form-control" />
                                    </div>
                                    <div class="form-group">
                                        <label>Phone Number</label>
                                        <input  disabled value="{{$viewProduct->number ?? ''}}" type="text" name="name" class="form-control" />
                                    </div>
                                    <div class="form-group">
                                        <label>Quantity</label>
                                        <input disabled value="{{$viewProduct->quantity ?? ''}}"  type="text" name="name" class="form-control" />
                                    </div>
                                    <div class="form-group">
                                        <label>Order Id</label>
                                        <input disabled value="{{$viewProduct->order_id ?? ''}}"  type="text" name="name" class="form-control" />
                                    </div>
                                    <div class="form-group">
                                        <label>City</label>
                                        <input disabled value="{{$viewProduct->city ?? ''}}"  type="text" name="name" class="form-control" />
                                    </div>

                                </div>
                                <div class="col-lg-12">
                                    <div class="form-group">
                                        <label>Address</label>
                                        <textarea disabled   rows="3" type="text" name="name" class="form-control">{{$viewProduct->address ?? ''}}</textarea>
                                    </div>
                                </div>
                            </div>

                        </div>
                        <div>
                        </div>
                        <!-- end card-box -->
                    </div>
                    <!-- end col-->
                </div>
                <!-- end row -->
            </div>
            <!-- end container-fluid -->
        </div>
    </div>
@endsection
