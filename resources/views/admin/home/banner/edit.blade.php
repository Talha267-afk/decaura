@extends('admin.layout.layout')
@section('title', 'Edit Banner')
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
                                    <li class="breadcrumb-item"><a href="javascript: void(0);">Banner</a></li>
                                    <li class="breadcrumb-item active">Edit</li>
                                </ol>
                            </div>
                            <h4 class="page-title">Edit Banner </h4>
                        </div>
                    </div>
                </div>
                <!-- end page title -->

                <div class="row">


                    <div class="col-lg-12">
                        <div class="card-box">

                            <form id="editBanner">
                                @csrf
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Title</label>
                                            <input value="{{$bannerEdit->title}}"  name="title" type="text" class="form-control" placeholder="Enter Banner Title">
                                        </div>
                                        <div class="form-group">
                                            <label>Description</label>
                                            <input value="{{$bannerEdit->description}}"  name="description" type="text" class="form-control"
                                                placeholder="Enter Short Title Description">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Button Text</label>
                                            <input value="{{$bannerEdit->text}}" name="text"  type="text" class="form-control" placeholder="Enter Button Text">
                                        </div>
                                        <div class="form-group">
                                            <label>Image</label>
                                            <input value="{{$bannerEdit->image}}" name="image"  type="file" class="form-control">
                                        </div>
                                    </div>
                                </div>
                        </div>
                        <!-- end card-box -->
                    </div>
                    <!-- end col -->
                </div>
                <!-- end row -->
                <button type="submit" class="btn btn-secondary float-right mx-2 mb-3">Save</button>
                <a href="{{route('admin.banner.add')}}" type="submit" class="btn btn-danger float-right me-2 mb-3">Back</a>

            </form>
            </div>
            <!-- end container-fluid -->
        </div>
        <!-- end content -->
    </div>
@endsection
@section('custom-js')
<script>
     $('#editBanner').on("submit", function (e) {
            e.preventDefault();
            const formData = new FormData($(this)[0]);
            ajaxCall('{{ route('admin.banner.update' , $bannerEdit->id) }}', formData, function (response) {
                if (response.success) {
                    redirectTo('{{ route('admin.banner.list' ) }}');
                }
            }, $(this).find('button[type="submit"]'));
        });
</script>
@endsection
