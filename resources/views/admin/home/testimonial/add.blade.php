@extends('admin.layout.layout')
@section('title', 'Add Testimonials')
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
                                    <li class="breadcrumb-item"><a href="javascript: void(0);">Testimonials</a></li>
                                    <li class="breadcrumb-item active">Add</li>
                                </ol>
                            </div>
                            <h4 class="page-title">Add Testimonials </h4>
                        </div>
                    </div>
                </div>
                <!-- end page title -->

                <div class="row">


                    <div class="col-lg-12">
                        <div class="card-box">

                            <form id="addTestimonial">
                                @csrf
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Name</label>
                                            <input  name="name" type="text" class="form-control" placeholder="Enter Reviewer Name">
                                        </div>
                                        <div class="form-group">
                                            <label>Description</label>
                                            <input  name="description" type="text" class="form-control"
                                                placeholder="Enter Review Description">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Reviews Stars</label>
                                            <input name="review"  type="number" step="0.5" min="0.5" max="5" class="form-control" placeholder="Enter Reviews Stars">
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
     $('#addTestimonial').on("submit", function (e) {
            e.preventDefault();
            const formData = new FormData($(this)[0]);
            ajaxCall('{{ route('admin.testimonial.store') }}', formData, function (response) {
                if (response.success) {
                    redirectTo('{{ route('admin.testimonial.list') }}');
                }
            }, $(this).find('button[type="submit"]'));
        });
</script>
@endsection
