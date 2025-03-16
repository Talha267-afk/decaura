@extends('frontend.layout.layout')
@section('title' , 'Customization')
@section('body')
<div class="blog-detail-wrap">
    <div class="image"></div>
    <div class="inner">
        <div class="heading">
            <ul class="list-tags has-bg justify-content-center">
                <li>
                    <a href="#" class="link">Customized Canvas</a>
                </li>
            </ul>
            <h3 class="fw-5">"Customize Your Canvas to Suit Your Unique Preferences and Workflow"</h3>
            <div class="meta justify-content-center">

                <div class="meta-item gap-8">
                    <div class="icon">
                        <i class="icon-user"></i>
                    </div>
                    <p class="body-text-1">by <a class="link" href="{{route('home')}}">DecoAura</a></p>
                </div>
            </div>
        </div>
        <div class="content">
            <p class="body-text-1 mb_12">We offer full customization of the canvas to match your specific requirements. Whether you need a tailored layout, unique design elements, or specific features, we can adjust everything to suit your needs. Our goal is to provide a seamless and user-friendly experience that enhances your workflow. Let us know your preferences, and we’ll ensure the canvas is designed just the way you want it!</p>
        </div>
        <div class="group-image d-flex gap-20">
            <div>
                <img src="{{asset('frontend')}}/images/blog/blog-details-3.jpg" alt="">
            </div>
            <div>
                <img src="{{asset('frontend')}}/images/blog/blog-details-4.jpg" alt="">
            </div>
        </div>
        <div class="content">
            <h3 class="fw-5 mb_16">For Customized Product Click on the Button </h3>
        </div>

        <div class="col-md-5 offset-3">
            <a target="_blank" href="https://wa.me/923128810884?text=Hello%20there!%20I%20would%20like%20to%20customize%20the%20Canvas." class="tf-btn w-100 btn-fill rounded-5 mb-5"><span
                class="text">Contact on Whatsapp</span></a>
        </div>

    </div>
</div>
@endsection
