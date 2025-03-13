@extends('admin.layout.layout')
@section('title', 'Orders List')
@section('custom-css')
    <link href="{{ asset('admin') }}/assets/libs/datatables/dataTables.bootstrap4.min.css" rel="stylesheet" type="text/css" />
@endsection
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
                                    <li class="breadcrumb-item"><a href="javascript: void(0);">Orders</a></li>
                                    <li class="breadcrumb-item active">List</li>
                                </ol>
                            </div>
                            <h4 class="page-title">Orders List</h4>
                        </div>
                    </div>
                </div>
                <!-- end page title -->

                <div class="row">
                    <div class="col-sm-12">
                        <div class="card-box table-responsive">
                            <table id="datatable" class="table table-striped table-bordered dt-responsive nowrap"
                                style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                                <thead>
                                    <tr>
                                        <th>order Id</th>
                                        <th>Name</th>
                                        <th>City</th>
                                        <th>Phone</th>
                                        <th>Total Price</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @foreach ($orders as $order)
                                        <tr>
                                            <td>{{ $order->order_id }}</td>
                                            <td>{{ $order->first_name }}&nbsp;{{ $order->last_name }}</td>
                                            <td>{{ $order->city }}</td>
                                            <td>{{ $order->number }}</td>
                                            <td>{{ $order->total_price  }}</td>

                                            <td>
                                                @if ($order->status == 0)
                                                    <span class="badge bg-warning">Pending</span>
                                                @elseif($order->status == 1)
                                                    <span class="badge bg-success">Approved</span>
                                                @elseif($order->status == 2)
                                                    <span class="badge bg-danger">Rejected</span>
                                                @endif

                                            </td>
                                            <td>
                                                @if($order->status == 0)
                                                <button class="btn btn-success btn-sm updateStatus"
                                                    data-id="{{ $order->id }}" data-status="1">
                                                    <i class="fas fa-check"></i>
                                                </button>

                                                <button class="btn btn-danger btn-sm updateStatus"
                                                    data-id="{{ $order->id }}" data-status="2">
                                                    <i class="fas fa-times"></i>
                                                </button>
                                                @endif
                                                <a href="{{ route('admin.order.view', $order->id) }}"
                                                    class="btn btn-dark btn-sm"><i class="fas fa-eye"></i></a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <!-- end container-fluid -->
        </div>
        <!-- end content -->
    </div>
@endsection
@section('custom-js')
    <script src="{{ asset('admin') }}/assets/libs/datatables/jquery.dataTables.min.js"></script>
    <script src="{{ asset('admin') }}/assets/libs/datatables/dataTables.bootstrap4.min.js"></script>
    <script src="{{ asset('admin') }}/assets/js/pages/datatables.init.js"></script>

    <script>
        $(document).ready(function() {
            $('.updateStatus').on("click", function() {
                let orderId = $(this).data('id');
                let status = $(this).data('status');
                let button = $(this);

                let formData = new FormData();
                formData.append('id', orderId); // Use "id" instead of "order_id"
                formData.append('status', status);
                formData.append('_token', '{{ csrf_token() }}');

                ajaxCall('{{ route('admin.order.status') }}', formData, function(response) {
                    if (response.success) {
                        location.reload();
                    }
                }, button);
            });
        });
    </script>

@endsection
