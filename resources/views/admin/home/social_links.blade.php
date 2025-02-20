@extends('admin.layout.layout')
@section('title', 'Add Social Links')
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
                                    <li class="breadcrumb-item"><a href="javascript: void(0);">Social Links</a></li>
                                    <li class="breadcrumb-item active">Add</li>
                                </ol>
                            </div>
                            <h4 class="page-title">Add Social Links </h4>
                        </div>
                    </div>
                </div>
                <!-- end page title -->
                <div class="row">
                    <div class="col-lg-12">
                        <div class="card-box">
                            <form id="addSocialink">
                                @csrf
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Facebook Link</label>
                                            <input value="{{$social->facebook ?? ''}}"  name="facebook" type="text" class="form-control"
                                                placeholder="Enter Facebook Link">
                                        </div>
                                        <div class="form-group">
                                            <label>Twitter Link</label>
                                            <input value="{{$social->twitter ?? ''}}"  name="twitter" type="text" class="form-control"
                                                placeholder="Enter Twitter Link">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Instagram Link</label>
                                            <input  value="{{$social->instagram ?? ''}}" name="instagram" type="text" class="form-control" placeholder="Enter Instagram Link">
                                        </div>
                                        <div class="form-group">
                                            <label>Tiktok Link</label>
                                            <input value="{{$social->tiktok ?? ''}}"  name="tiktok" type="text" class="form-control" placeholder="Enter Tiktok Link">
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
        $('#addSocialink').on("submit", function(e) {
            e.preventDefault();
            const formData = new FormData($(this)[0]);
            ajaxCall('{{ route('admin.socialLinks.store') }}', formData, function(response) {
                if (response.success) {
                    redirectTo('{{ route('admin.socialLinks.add') }}');
                }
            }, $(this).find('button[type="submit"]'));
        });
    </script>
@endsection
