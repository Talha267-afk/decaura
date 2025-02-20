@extends('admin.layout.layout')
@section('title', 'Add Banner')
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
                                    <li class="breadcrumb-item active">Add</li>
                                </ol>
                            </div>
                            <h4 class="page-title">Add Banner </h4>
                        </div>
                    </div>
                </div>
                <!-- end page title -->

                <div class="row">


                    <div class="col-lg-12">
                        <div class="card-box">

                            <form id="storeBanner">
                                @csrf
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Title</label>
                                            <input  name="title" type="text" class="form-control" placeholder="Enter Banner Title">
                                        </div>
                                        <div class="form-group">
                                            <label>Description</label>
                                            <input  name="description" type="text" class="form-control"
                                                placeholder="Enter Short Title Description">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Button Text</label>
                                            <input name="text"  type="text" class="form-control" placeholder="Enter Button Text">
                                        </div>
                                        <div class="form-group">
                                            <label>Image</label>
                                            <input name="image"  type="file" class="form-control">
                                        </div>
                                    </div>
                                </div>
                        </div>
                        <!-- end card-box -->
                    </div>
                    <!-- end col -->
                </div>
                <!-- end row -->
                <button type="submit" class="btn btn-secondary float-right mb-3">Save</button>
            </form>
            </div>
            <!-- end container-fluid -->
        </div>
        <!-- end content -->
    </div>
@endsection
@section('custom-js')
<script>
     $('#storeBanner').on("submit", function (e) {
            e.preventDefault();
            const formData = new FormData($(this)[0]);
            ajaxCall('{{ route('admin.banner.store') }}', formData, function (response) {
                if (response.success) {
                    redirectTo('{{ route('admin.banner.list') }}');
                }
            }, $(this).find('button[type="submit"]'));
        });
</script>
@endsection
