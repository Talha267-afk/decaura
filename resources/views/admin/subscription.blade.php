@extends('admin.layout.layout')
@section('title', 'Subscriptions List')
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
                                    <li class="breadcrumb-item"><a href="javascript: void(0);">Subscriptions</a></li>
                                    <li class="breadcrumb-item active">List</li>
                                </ol>
                                <button class="btn btn-primary waves-effect waves-light mb-3 offset-4 " data-toggle="modal"
                                    data-target="#sendMail">&nbsp;&nbsp;Send Message&nbsp;&nbsp;</button>
                            </div>
                            <h4 class="page-title">Subcription List</h4>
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
                                        <th>E-mail</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @foreach ($subscriptions as $subscription)
                                        <tr>


                                            <td>{{ $subscription->email }}</td>
                                            <td>
                                                <button onclick="deleteSubscription('{{ $subscription->id }}' , $(this))"
                                                    href="" class="btn btn-danger">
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
    {{-- send message modal --}}
    <!-- Button trigger modal -->

    <!-- Modal -->
    <div class="modal fade" id="sendMail" data-backdrop="static" tabindex="-1" role="dialog"
        aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="staticBackdropLabel">Send Mail</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form id="sendMessage">
                        @csrf
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="mt-4 mt-lg-0">
                                <div class="mb-4">
                                    <label class="form-label" for="input-repeat">Message</label>
                                    <textarea name="message" rows="5" placeholder="Enter Message" id="input-repeat" class="form-control input-mask"></textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Submit</button>
                </div>
            </form>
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

        //delete subscription ajax
        function deleteSubscription(id) {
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
                    ajaxCall('{{ route('admin.subscription.delete', '') }}/' + id, {
                        _token: '{{ csrf_token() }}'
                    }, function(response) {
                        if (response.success) {
                            location.reload();
                        }
                    }, false, 'DELETE');
                }
            });
        }

        //ajax to send message
        $('#sendMessage').on("submit", function(e) {
        e.preventDefault();
        ajaxCall('{{ route('admin.subscription.message') }}', $(this).serialize(), function(response) {
            if (response.success) {
                $('#sendMail').modal('hide');

                redirectTo('{{ route('admin.subscription.list') }}');
            }
        }, $(this).find('button[type="submit"]'));
    });
    </script>

@endsection
