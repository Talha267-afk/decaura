<!DOCTYPE html>
<html lang="en">


<!-- Mirrored from coderthemes.com/zircos/layouts/vertical/page-login.html by HTTrack Website Copier/3.x [XR&CO'2014], Mon, 23 Sep 2024 14:08:37 GMT -->

<head>
    <meta charset="utf-8" />
    <title>Login</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta content="Responsive bootstrap 4 admin template" name="description" />
    <meta content="Coderthemes" name="author" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    @include('admin.includes.head')

</head>

<body>

    <div class="account-pages mt-5 mb-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-8 col-lg-6 col-xl-5 mt-3">
                    <div class="card mt-5">

                        <div class="text-center account-logo-box">
                            <div class="mt-2 mb-2">
                                <a href="index.html" class="text-success">
                                    <span><img src="assets/images/logo.png" alt="" height="150"></span>
                                </a>
                            </div>
                        </div>

                        <div class="card-body">

                            <form id="authLogin">
                                @csrf

                                <div class="form-group">
                                    <label>E-mail</label>
                                    <input class="form-control" name="email" type="text" id="username"
                                        placeholder="Enter Your E-mail">
                                </div>

                                <div class="form-group pb-4">
                                    <div class="form-group pb-4">
                                        <label>Password</label>
                                        <div class="input-group">
                                            <input class="form-control" name="password" type="password" id="password" placeholder="Enter Your Password">
                                            <span class="input-group-text bg-light " id="togglePassword" style="cursor: pointer;">
                                                <i class="bi bi-eye-slash"></i>
                                            </span>
                                        </div>
                                    </div>
                                </div>

                                <div class="form-group account-btn text-center ">
                                    <div class="col-12">
                                        <button class="btn width-md  btn-secondary waves-effect waves-light"
                                            type="submit">Log In</button>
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
    <!-- end page -->

    <script src="{{ asset('admin') }}/assets/js/vendor.min.js"></script>
    <script src="{{ asset('admin') }}/assets/js/app.min.js"></script>
    <script src="{{ asset('admin') }}/assets/js/jquery.growl.js"></script>
    <script src="{{ asset('admin') }}/assets/js/ajax.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">


    <script>
        document.getElementById("togglePassword").addEventListener("click", function() {
            var passwordField = document.getElementById("password");
            var icon = this.querySelector("i");

            if (passwordField.type === "password") {
                passwordField.type = "text";
                icon.classList.remove("bi-eye-slash");
                icon.classList.add("bi-eye");
            } else {
                passwordField.type = "password";
                icon.classList.remove("bi-eye");
                icon.classList.add("bi-eye-slash");
            }
        });

        $('#authLogin').on("submit", function(e) {
            e.preventDefault();
            ajaxCall('{{ route('admin.login') }}', $(this).serialize(), function(response) {
                if (response.success) {
                    redirectTo('{{ route('admin.dashboard') }}');
                }
            }, $(this).find('button[type="submit"]'));
        });
    </script>
</body>


</html>
