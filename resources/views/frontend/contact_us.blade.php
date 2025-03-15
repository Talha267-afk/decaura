@extends('frontend.layout.layout')
@section('title', 'Contact Us')
@section('custom-css')
    <link rel="stylesheet" href="{{ asset('frontend') }}/css/drift-basic.min.css">
    <link rel="stylesheet" href="{{ asset('frontend') }}/css/photoswipe.css">
    <style>
        .bg-img{
            color: white;
        }

    </style>
@endsection
@section('body')
    <!-- page-title -->
    <div class="page-title" style="background-image: url({{ asset('frontend') }}/images/section/page-title.jpg);">
        <div class="container-full">
            <div class="row">
                <div class="col-12">
                    <h3 class="heading text-center bg-img">Contact Us</h3>
                    <ul class="breadcrumbs d-flex align-items-center justify-content-center">
                        <li>
                            <a class="link bg-img" href="{{ route('home') }}">Home</a>
                        </li>


                        <li>
                            <i class="icon-arrRight"></i>
                        </li>
                        <li>
                            Contact Us
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <!-- /page-title -->

    <!-- Store locations -->
    <section class="flat-spacing">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="contact-us-map">
                        <div class="wrap-map">
                            <iframe src="{{ $contactInfo->map ?? '' }}" width="850" height="500" style="border:0;"
                                allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                        </div>
                        <div class="right">
                            <h4>Information</h4>
                            <div class="mb_20">
                                <div class="text-title mb_8">Phone:</div>
                                <p class="text-secondary">{{ $contactInfo->phone ?? '' }}</p>
                            </div>
                            <div class="mb_20">
                                <div class="text-title mb_8">Email:</div>
                                <p class="text-secondary">{{ $contactInfo->email ?? '' }}</p>
                            </div>
                            <div class="mb_20">
                                <div class="text-title mb_8">Address:</div>
                                <p class="text-secondary">{{ $contactInfo->address ?? '' }}</p>
                            </div>
                            <div>
                                <div class="text-title mb_8">Open Time:</div>
                                <p class="mb_4 open-time">
                                    <span class="text-secondary">Mon - Sat:</span> {{ $contactInfo->time ?? '' }} -
                                    {{ $contactInfo->endtime ?? '' }}
                                </p>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- /Store locations -->

    <!-- Get In Touch -->
    <section class="flat-spacing pt-0">
        <div class="container">
            <div class="heading-section text-center">
                <h3 class="heading">Get In Touch</h3>
                <p class="subheading">Use the form below to get in touch with the sales team</p>
            </div>
            <form id="contactUs">
                @csrf
                <div class="wrap">
                    <div class="cols">
                        <fieldset class="">
                            <input name="name" class="" type="text" placeholder="Your Name*" name="name"
                                id="name">
                        </fieldset>
                        <fieldset class="">
                            <input name="email" class="" type="email" placeholder="Your Email*" name="email">
                        </fieldset>
                    </div>
                    <fieldset class="">
                        <textarea name="message" class="mt-4" name="message" id="message" rows="4" placeholder="Your Message*"></textarea>
                    </fieldset>
                </div>
                <div class="button-submit send-wrap">
                    <button class="tf-btn btn-fill mt-3" type="submit">
                        <span class="text text-button">Send message</span>
                    </button>
                </div>
            </form>
        </div>
    </section>
    <!-- /Get In Touch -->
@endsection
@section('custom-js')
    <script type="text/javascript" src="{{ asset('frontend') }}/js/jquery-validate.js"></script>
    <script>
        $('#contactUs').on("submit", function(e) {
            e.preventDefault();
            const form = $(this);
            const submitButton = form.find('button[type="submit"]');

            ajaxCall('{{ route('store') }}', form.serialize(), function(response) {
                if (response.success) {
                    form[0].reset();
                }
            }, submitButton);
        });
    </script>
@endsection
