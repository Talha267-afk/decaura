<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    @include('frontend.includes.head')
</head>
<body>
    <section class="flat-spacing">
        <div class="container">
            <div class="login-wrap">
                <div class="left">
                    <div class="heading">
                        <h4>Register</h4>
                    </div>
                    <form  class="form-login form-has-password" id="register">
                        @csrf
                        <div class="wrap">
                            <fieldset class="">
                                <input class="" type="text" placeholder="Name*" name="name" tabindex="2" value="" aria-required="true">
                            </fieldset>
                            <fieldset class="">
                                <input class="" type="email" placeholder="email address*" name="email" tabindex="2" value="" aria-required="true">
                            </fieldset>
                            <fieldset class="position-relative password-item">
                                <input class="input-password" type="password" placeholder="Password*" name="password" tabindex="2" value="" aria-required="true">
                                <span class="toggle-password unshow">
                                    <i class="icon-eye-hide-line"></i>
                                </span>
                            </fieldset>
                            <fieldset class="position-relative password-item">
                                <input class="input-password" type="password" placeholder="Confirm Password*" name="password_confirmation" tabindex="2" value="" aria-required="true">
                                <span class="toggle-password unshow">
                                    <i class="icon-eye-hide-line"></i>
                                </span>
                            </fieldset>


                            {{-- <fieldset class="">
                                <input class="" type="number" placeholder="Enter Code*" name="code" tabindex="2" value="" aria-required="true">
                            </fieldset> --}}
                            
                            <div class="d-flex align-items-center">
                                <div class="tf-cart-checkbox">
                                    <div class="tf-checkbox-wrapp">
                                        <input checked class="" type="checkbox" id="login-form_agree" name="agree_checkbox">
                                        <div>
                                            <i class="icon-check"></i>
                                        </div>
                                    </div>
                                    <label class="text-secondary-2" for="login-form_agree">
                                        I agree to the&nbsp;
                                    </label>
                                </div>
                                <a href="term-of-use.html" title="Terms of Service"> Terms of User</a>
                            </div>
                        </div>
                        <div class="button-submit">
                            <button class="tf-btn btn-fill" type="submit">
                                <span class="text text-button">Register</span>
                            </button>
                        </div>
                    </form>
                </div>
                <div class="right">
                    <h4 class="mb_8">Already have an account?</h4>
                    <p class="text-secondary">Welcome back. Sign in to access your personalized experience, saved preferences, and more. We're thrilled to have you with us again!</p>
                    <a href="{{ route('login') }}" class="tf-btn btn-fill"><span class="text text-button">Login</span></a>
                </div>
            </div>
        </div>
    </section>

</body>
@include('frontend.includes.script')
<script>
     $('#register').on("submit", function (e) {
        e.preventDefault();
        const form = $(this);
        const submitButton = form.find('button[type="submit"]');

        ajaxCall('{{ route('register') }}', form.serialize(), function (response) {
            if (response.success) {
                window.location.href = '{{ route("login") }}';      
            }
        }, submitButton);
    });
</script>

</html>
