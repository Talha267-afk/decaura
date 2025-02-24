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
                        <h4 class="mb_8">Reset your password</h4>
                        <p>We will send you an email to reset your password</p>
                    </div>
                    <form action="#" class="form-login">
                        <div class="wrap">
                            <fieldset class="">
                                <input class="" type="email" placeholder="Username or email address*" name="email" tabindex="2" value="" aria-required="true" required="">
                            </fieldset>
                        </div>
                        <div class="button-submit">
                            <button class="tf-btn btn-fill" type="submit">
                                <span class="text text-button">Submit</span>
                            </button>
                        </div>
                    </form>
                </div>
                <div class="right">
                    <h4 class="mb_8">New Customer</h4>
                    <p class="text-secondary">Be part of our growing family of new customers! Join us today and unlock a world of exclusive benefits, offers, and personalized experiences.</p>
                    <a href="{{ route('signup') }}" class="tf-btn btn-fill"><span class="text text-button">Register</span></a>
                </div>
            </div>
        </div>
    </section>
    
</body>
@include('frontend.includes.script')

</html>