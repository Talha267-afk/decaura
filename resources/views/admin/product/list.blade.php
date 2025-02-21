@extends('admin.layout.layout')
@section('title', 'Products List')
@section('custom-css')
    <link href="{{asset('admin')}}/assets/libs/datatables/dataTables.bootstrap4.min.css" rel="stylesheet" type="text/css" />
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
                                    <li class="breadcrumb-item"><a href="{{route('admin.dashboard')}}">Decaura</a></li>
                                    <li class="breadcrumb-item"><a href="javascript: void(0);">Products</a></li>
                                    <li class="breadcrumb-item active">List</li>
                                </ol>
                                <a href="{{route('admin.product.add')}}" class="offset-3 btn btn-primary waves-effect waves-light mb-3">Add Product &nbsp;&nbsp; +</a>

                            </div>
                            <h4 class="page-title">Products List</h4>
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
                                        <th>Name</th>
                                        <th>Category</th>
                                        <th>Availaibility</th>
                                        <th>Price</th>
                                        <th>Image</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @foreach ($products as $product)
                                    <tr>
                                        <td>{{$product->name}}</td>
                                        <td>{{$product->category->category}}</td>
                                        <td>{{$product->availaiblity}}</td>
                                        <td>{{$product->price}}</td>
                                        <td> <img src="{{ asset('storage/' . $product->image_1) }}"
                                            style="border-radius: 15px; width:30px;height:30px" alt=""></td>
                                        <td>
                                            <button onclick="deleteProduct('{{$product->id}}' , $(this))" href="" class="btn btn-danger">
                                                <i class="mdi mdi-trash-can-outline"></i>
                                            </button>
                                            <a href="{{route('admin.product.edit' , $product->id)}}" class="btn btn-primary"><i class="mdi mdi-pencil-outline"></i></a>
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
<script src="{{asset('admin')}}/assets/libs/datatables/jquery.dataTables.min.js"></script>
<script src="{{asset('admin')}}/assets/libs/datatables/dataTables.bootstrap4.min.js"></script>
<script src="{{asset('admin')}}/assets/js/pages/datatables.init.js"></script>

<script>
        $('#datatable').DataTable();

     function deleteProduct(id) {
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
                ajaxCall('{{ route('admin.product.delete', '') }}/' + id, {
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
