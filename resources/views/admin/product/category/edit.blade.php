@extends('admin.layout.layout')
@section('title', 'Edit Category')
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
                                    <li class="breadcrumb-item"><a href="javascript: void(0);">Decaura</a></li>
                                    <li class="breadcrumb-item"><a href="{{route('admin.category.list')}}">Category</a></li>
                                    <li class="breadcrumb-item active">Edit</li>
                                </ol>
                            </div>
                            <h4 class="page-title">Edit Category</h4>
                        </div>
                    </div>
                </div>
                <!-- end page title -->
                <div class="row">
                    <div class="col-lg-12">
                        <div class="card-box">
                            <form id="editCategory">
                                @csrf
                                <div class="row">
                                    <input type="hidden" value="{{$categoryEdit->id}}" name="id">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Category</label>
                                            <input  value="{{$categoryEdit->category}}" name="category" type="text" class="form-control" placeholder="Enter Category Name">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Image</label>
                                            <input value="{{$categoryEdit->image}}" name="image"  type="file" class="form-control">
                                        </div>
                                    </div>
                                </div>
                        </div>
                        <!-- end card-box -->
                    </div>
                    <!-- end col -->
                </div>
                <!-- end row -->
                <button type="submit" class="btn btn-secondary float-right">Save</button>
            </form>
            </div>
            <!-- end container-fluid -->
        </div>
        <!-- end content -->
    </div>
@endsection
@section('custom-js')
<script>
     $('#editCategory').on("submit", function (e) {
            e.preventDefault();
            const formData = new FormData($(this)[0]);
            ajaxCall('{{ route('admin.category.update' , $categoryEdit->id) }}', formData, function (response) {
                if (response.success) {
                    redirectTo('{{ route('admin.category.list') }}');
                }
            }, $(this).find('button[type="submit"]'));
        });
</script>
@endsection
