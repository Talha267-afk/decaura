@extends('admin.layout.layout')
@section('title', 'Add Contact Info')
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
                                    <li class="breadcrumb-item"><a href="javascript: void(0);">Contact Info</a></li>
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
                            <form id="addContactInfo">
                                @csrf
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>E-mail</label>
                                            <input value="{{$contact->email ?? ''}}"  name="email" type="text" class="form-control"
                                                placeholder="Enter your E-mail">
                                        </div>
                                        <div class="form-group">
                                            <label>Twitter Link</label>
                                            <input value="{{$contact->phone ?? ''}}"  name="phone" type="text" class="form-control"
                                                placeholder="Enter Your Phone No.">
                                        </div>

                                        <div class="form-group">
                                            <label>Address</label>
                                            <textarea rows="3"  value="" name="address" type="text" class="form-control" placeholder="Enter Your Address">{{$contact->address ?? ''}}</textarea>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Start Time</label>
                                            <input value="{{$contact->time ?? ''}}"  name="time" type="time" class="form-control" >
                                        </div>
                                        <div class="form-group">
                                            <label>End Time</label>
                                            <input value="{{$contact->endtime ?? ''}}"  name="endtime" type="time" class="form-control" >
                                        </div>
                                        <div class="form-group">
                                            <label>Map</label>
                                            <textarea rows="3"  name="map" type="text" class="form-control" placeholder="Enter Map Location">{{$contact->map ?? ''}}</textarea>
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
        $('#addContactInfo').on("submit", function(e) {
            e.preventDefault();
            const formData = new FormData($(this)[0]);
            ajaxCall('{{ route('admin.contactInfo.store') }}', formData, function(response) {
                if (response.success) {
                    redirectTo('{{ route('admin.contactInfo.add') }}');
                }
            }, $(this).find('button[type="submit"]'));
        });
    </script>
@endsection
