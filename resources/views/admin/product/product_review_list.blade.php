@extends('admin.layout.layout')
@section('title', 'Products Reviews List')
@section('custom-css')
    <link href="{{ asset('admin') }}/assets/libs/datatables/dataTables.bootstrap4.min.css" rel="stylesheet" type="text/css" />
    <link href="https://gitcdn.github.io/bootstrap-toggle/2.2.2/css/bootstrap-toggle.min.css" rel="stylesheet">
    <style>
        .toggle.ios,
        .toggle-on.ios,
        .toggle-off.ios {
            border-radius: 20px;
        }

        .toggle.ios .toggle-handle {
            border-radius: 20px;
        }
    </style>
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
                                    <li class="breadcrumb-item"><a href="javascript: void(0);">Products Review</a></li>
                                    <li class="breadcrumb-item active">List</li>
                                </ol>
                            </div>
                            <h4 class="page-title">Products Reviews List</h4>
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
                                        <th>Title</th>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Stars</th>
                                        <th>Status</th>
                                        <th>Description</th>
                                        <th>Action</th>

                                    </tr>
                                </thead>

                                <tbody>
                                    @foreach ($reviews as $review)
                                        <tr>
                                            <td>{{ $review->title }}</td>
                                            <td>{{ $review->name }}</td>
                                            <td>{{ $review->email }}</td>
                                            <td>{{ $review->stars }}</td>
                                            <td>
                                                <input type="checkbox" class="toggle-status" data-id="{{ $review->id }}"
                                                    data-toggle="toggle" data-style="ios" data-on="Active"
                                                    data-off="Inactive" data-onstyle="success" data-offstyle="danger"
                                                    {{ $review->status == 1 ? 'checked' : '' }}>
                                            </td>
                                            <td>{{ Str::Limit($review->description, '70') }}</td>
                                            <td>
                                                <button onclick="deleteReview('{{$review->id}}' , $(this))" href="" class="btn btn-danger">
                                                    <i class="mdi mdi-trash-can-outline"></i>
                                                </button>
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
    <script src="https://gitcdn.github.io/bootstrap-toggle/2.2.2/js/bootstrap-toggle.min.js"></script>
    <script src="{{ asset('admin') }}/assets/libs/datatables/jquery.dataTables.min.js"></script>
    <script src="{{ asset('admin') }}/assets/libs/datatables/dataTables.bootstrap4.min.js"></script>
    <script src="{{ asset('admin') }}/assets/js/pages/datatables.init.js"></script>
    <script>
        $(document).ready(function() {
            $(".toggle-status").change(function() {
                let status = $(this).prop("checked") ? 1 : 0;
                let reviewId = $(this).data("id");

                let formData = new FormData();
                formData.append("id", reviewId);
                formData.append("status", status);
                formData.append("_token", "{{ csrf_token() }}");

                ajaxCall('{{ route('admin.product.toggle') }}', formData, function(response) {
                    if (response.success) {
                        console.log("Status updated successfully!");
                    } else {
                        alert("Failed to update status!");
                    }
                });
            });
        });

        $('#datatable').DataTable();

        function deleteReview(id) {
            Swal.fire({
                title: 'Are you sure?',
                text: "You won't be able to revert this!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, delete it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    ajaxCall('{{ route('admin.product.reviewDelete', '') }}/' + id, {
                        _token: '{{ csrf_token() }}'
                    }, function(response) {
                        if (response.success) {
                            location.reload();
                        }
                    }, false, 'DELETE');
                }
            });
        }
    </script>

@endsection
