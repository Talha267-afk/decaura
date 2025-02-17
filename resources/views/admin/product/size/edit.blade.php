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
                                    <li class="breadcrumb-item"><a href="{{route('admin.category.list')}}">Size</a></li>
                                    <li class="breadcrumb-item active">Edit</li>
                                </ol>
                            </div>
                            <h4 class="page-title">Edit Size</h4>
                        </div>
                    </div>
                </div>
                <!-- end page title -->
                <div class="row">
                    <div class="col-lg-12">
                        <div class="card-box">
                            <form id="editSize">
                                @csrf
                                <div class="row">
                                    <input type="hidden" value="{{$sizeEdit->id}}" name="id">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label>Size Name</label>
                                            <input  value="{{$sizeEdit->size}}" name="size" type="text" class="form-control" p>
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
     $('#editSize').on("submit", function(e) {
            e.preventDefault();
            ajaxCall('{{ route('admin.size.update' , $sizeEdit->id) }}', $(this).serialize(), function(response) {
                if (response.success) {
                    redirectTo('{{ route('admin.size.list') }}');
                }
            }, $(this).find('button[type="submit"]'));
        });
</script>
@endsection
