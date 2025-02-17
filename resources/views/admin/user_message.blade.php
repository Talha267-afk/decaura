@extends('admin.layout.layout')
@section('title', 'User Message List')
@section('custom-css')
    <link href="{{ asset('admin') }}/assets/libs/datatables/dataTables.bootstrap4.min.css" rel="stylesheet" type="text/css" />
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
                                    <li class="breadcrumb-item"><a href="javascript: void(0);">User Message</a></li>
                                    <li class="breadcrumb-item active">List</li>
                                </ol>

                            </div>
                            <h4 class="page-title">User Message List</h4>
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
                                        <th>E-mail</th>
                                        <th>Message</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @foreach ($messages as $message)
                                        <tr>


                                            <td>{{$message->name ?? ''}}</td>
                                            <td>{{$message->email ?? ''}}</td>
                                            <td>{{Str::Limit($message->message ?? '' , '20')}}</td>
                                            <td>
                                                <button onclick="userMessage('{{ $message->id }}' , $(this))"
                                                    href="" class="btn btn-danger">
                                                    <i class="mdi mdi-trash-can-outline"></i>
                                                </button>
                                                <a onclick="viewValues('{{$message->id}}' , '{{$message->name}}' , '{{$message->email}}' , '{{$message->message}}')" data-toggle="modal"
                                                data-target="#viewMessage" href="" class="btn btn-success">
                                                    <i class=" far fa-eye"></i>
                                                </a>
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
    {{-- send message modal --}}
    <!-- Button trigger modal -->

    <div class="modal fade" id="viewMessage" data-backdrop="static" tabindex="-1" role="dialog"
    aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="staticBackdropLabel">View User Message</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="mt-4 mt-lg-0">
                            <input type="hidden" id="id">
                            <div class="mb-4">
                                <label class="form-label" for="name">Name</label>
                                <input id="name" class="form-control input-mask">
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-12">
                        <div class="mt-4 mt-lg-0">
                            <div class="mb-4">
                                <label class="form-label" for="email">Message</label>
                                <input  id="email" class="form-control input-mask">
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-12">
                        <div class="mt-4 mt-lg-0">
                            <div class="mb-4">
                                <label class="form-label" for="input-repeat">Message</label>
                                <textarea rows="5" placeholder="Enter Message" id="message" class="form-control input-mask"></textarea>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary">Submit</button>
            </div>
        </div>
    </div>
</div>
@endsection
@section('custom-js')
    <script src="{{ asset('admin') }}/assets/libs/datatables/jquery.dataTables.min.js"></script>
    <script src="{{ asset('admin') }}/assets/libs/datatables/dataTables.bootstrap4.min.js"></script>
    <script src="{{ asset('admin') }}/assets/js/pages/datatables.init.js"></script>

    <script>
        $('#datatable').DataTable();

        //delete usermessage ajax
        function userMessage(id) {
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
                    ajaxCall('{{ route('admin.userMessage.delete', '') }}/' + id, {
                        _token: '{{ csrf_token() }}'
                    }, function(response) {
                        if (response.success) {
                            location.reload();
                        }
                    }, false, 'DELETE');
                }
            });
        }

        function viewValues(id , name , email , message){
            $('#id').val(id);
            $('#name').val(name);
            $('#email').val(email);
            $('#message').val(message);
        }
    </script>

@endsection
