@extends('admin.layout.layout')
@section('title', 'Change Settings')
@section('body')
    <div class="account-pages mt-5 mb-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-8 col-lg-6 col-xl-5 mt-3">
                    <div class="card mt-5">



                        <div class="card-body">

                            <form id="resetPassword">
                                @csrf

                                <div class="form-group">
                                    <label>E-mail</label>
                                    <input class="form-control" value="{{ $setting->email }}" name="email" type="text"
                                        id="username" required="" placeholder="Enter Your E-mail">
                                </div>

                                <div class="form-group">
                                    <label>Password</label>
                                    <input class="form-control" value="**********" name="password" type="password"
                                        required="" id="password" placeholder="Enter Your Password">
                                </div>
                                <div class="form-group account-btn text-center mt-5">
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
