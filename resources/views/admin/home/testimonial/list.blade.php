@extends('admin.layout.layout')
@section('title', 'Testimonials List')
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
                                    <li class="breadcrumb-item"><a href="javascript: void(0);">Testimonials</a></li>
                                    <li class="breadcrumb-item active">List</li>
                                </ol>
                                <a href="{{route('admin.testimonial.add')}}" class="offset-3 btn btn-primary waves-effect waves-light mb-3">Add Testimonial&nbsp; +</a>

                            </div>
                            <h4 class="page-title">Testimonials List</h4>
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
                                        <th>Description</th>
                                        <th>Reviews</th>
                                        <th>Product image</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @foreach ($testimonials as $testimonial)
                                    <tr>
                                        <td>{{$testimonial->name}}</td>
                                        <td>{{Str::limit($testimonial->description , '100')}}</td>
                                        <td>{{$testimonial->review}}</td>
                                        <td>
                                            <img src="{{ asset('storage/' . $testimonial->image) }}"
                                            style="border-radius: 15px; width:30px;height:30px" alt="">
                                        </td>
                                        <td>
                                            <button onclick="deleteTestimonial('{{$testimonial->id}}' , $(this))" href="" class="btn btn-danger">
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
<script src="{{asset('admin')}}/assets/libs/datatables/jquery.dataTables.min.js"></script>
<script src="{{asset('admin')}}/assets/libs/datatables/dataTables.bootstrap4.min.js"></script>
<script src="{{asset('admin')}}/assets/js/pages/datatables.init.js"></script>

<script>
        $('#datatable').DataTable();

     function deleteTestimonial(id) {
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
                ajaxCall('{{ route('admin.testimonial.delete', '') }}/' + id, {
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
