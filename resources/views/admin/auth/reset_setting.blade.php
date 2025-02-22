@extends('admin.layout.layout')
@section('title', 'Change Settings')
@section('body')
    <div class="account-pages mt-5 mb-5">

        <div class="container">
            <div class="row justify-content-center">

                <div class="col-md-8 col-lg-6 col-xl-5 offset-1 mt-4">
                    <div class="container-fluid">
                        <div class="row">
                            <div class="col-12">
                                <div class="page-title-box">
                                    <h4 class="page-title">Change Password</h4>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card p-2 ">
                        <div class="card-body">
                            <form id="resetPassword">
                                @csrf
                                <div class="form-group">
                                    <label>E-mail</label>
                                    <input class="form-control" value="" name="email" type="text"
                                        id="username"  placeholder="Enter Your current E-mail">
                                </div>

                                <div class="form-group">
                                    <label>Password</label>
                                    <input class="form-control" value="" name="password" type="password"
                                         id="password" placeholder="Enter New Password">
                                </div>
                                <div class="form-group">
                                    <label>Confirm Password</label>
                                    <input class="form-control" value="" name="password_confirmation" type="password"
                                         id="password" placeholder="Re-Enter Password">
                                </div>
                                <div class="form-group account-btn text-center mt-2">
                                    <div class="col-12">
                                        <button class="btn width-md btn-bordered btn-secondary waves-effect waves-light"
                                            type="submit">Save</button>
                                    </div>
                                </div>
                            </form>

                        </div>
                        <!-- end card-body -->
                    </div>
                    <!-- end card -->
                </div>
                <!-- end col -->
            </div>
            <!-- end row -->
        </div>
        <!-- end container -->
    </div>
@endsection
@section('custom-js')

    <script>

        $('#resetPassword').on("submit", function (e) {
            e.preventDefault();
            const formData = new FormData($(this)[0]);
            ajaxCall('{{ route('admin.resetSettings') }}', formData, function (response) {
                if (response.success) {
                    redirectTo('{{ route('admin.login.get') }}');
                }
            }, $(this).find('button[type="submit"]'));
        });

    </script>
@endsection
