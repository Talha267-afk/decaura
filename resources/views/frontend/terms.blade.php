@extends('frontend.layout.layout')
@section('title', 'Terms and Conditions')
@section('body')
    <!-- page-title -->
    <div class="page-title" style="background-image: url({{ asset('frontend/images/section/page-title.jpg') }});">
        <div class="container-full">
            <div class="row">
                <div class="col-12">
                    <h3 class="heading text-center">Terms of use</h3>
                    <ul class="breadcrumbs d-flex align-items-center justify-content-center">
                        <li>
                            <a class="link" href="{{ Route('home') }}">Home</a>
                        </li>
                        <li>
                            <i class="icon-arrRight"></i>
                        </li>

                        <li>
                            Terms of use
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <!-- /page-title -->

    <!-- Terms of use -->
    <section class="flat-spacing">
        <div class="container">
            <div class="terms-of-use-wrap">
                <div class="left sticky-top">
                    <h6 class="btn-scroll-target" data-scroll="revisions-and-errata">1. About Us</h6>
                    <h6 class="btn-scroll-target" data-scroll="site-terms">2. Our Story</h6>
                    <h6 class="btn-scroll-target active" data-scroll="terms">3. Terms and Conditions</h6>
                    <h6 class="btn-scroll-target" data-scroll="limitations">4. Privacy Policy</h6>
                    <h6 class="btn-scroll-target" data-scroll="risks">5. Shipping Policy</h6>
                    <h6 class="btn-scroll-target" data-scroll="risks">6. Refund Policy</h6>
                    <h6 class="btn-scroll-target" data-scroll="risks">7. FAQ's</h6>


                </div>
                <div class="right">
                    <h4 class="heading">Terms of use</h4>
                    <div class="terms-of-use-item item-scroll-target" data-scroll="revisions-and-errata">
                        <h5 class="terms-of-use-title">1. About Us</h5>
                        <div class="terms-of-use-content">
                            <p>DecoAura was started by a passionate student from Pakistan who turned his love for design
                                into a business. With a background in graphic design , we bring high-quality art canvases to
                                life, helping people decorate their spaces with unique designs.
                            </p>
                        </div>
                    </div>
                    <div class="terms-of-use-item item-scroll-target" data-scroll="site-terms">
                        <h5 class="terms-of-use-title">2. Our Story</h5>
                        <div class="terms-of-use-content">
                            <p>As a graphic designer , we always wanted to create something that brings art into everyday
                                life. That’s how DecoAura was born —turning digital designs into real-life art pieces. What
                                started as a passion has now become a brand dedicated to making walls more
                                artistic and inspiring.</p>
                        </div>
                    </div>
                    <div class="terms-of-use-item item-scroll-target" data-scroll="terms">
                        <h5 class="terms-of-use-title">3. Terms and Conditions</h5>
                        <div class="terms-of-use-content">
                            <a>* Orders are processed only after full confirmation.
                            </a>
                            <a>* Delivery takes 5-6 working days (custom designs may take longer).
                            </a>
                            <a>* Customers must inspect parcels at delivery; damaged or opened packages must be reported
                                immediately.
                            </a>
                            <a>* No refunds for change of mind after placing an order.
                            </a>
                            <a>* We reserve the right to update these terms at any time.
                            </a>
                        </div>
                    </div>
                    <div class="terms-of-use-item item-scroll-target" data-scroll="limitations">
                        <h5 class="terms-of-use-title">4. Privacy Policy</h5>
                        <div class="terms-of-use-content">
                            <a>* We collect basic customer details (name, phone number, address) for order processing.
                            </a>
                            <a>* Your data is never shared with third parties.
                            </a>
                            <a>* Payments are processed securely</a>
                            <a>* By using our website, you agree to our privacy terms.
                            </a>
                        </div>
                    </div>

                    <div class="terms-of-use-item item-scroll-target" data-scroll="risks">
                        <h5 class="terms-of-use-title">5. Shipping Policy</h5>
                        <div class="terms-of-use-content">
                            <p>We deliver across Pakistan in 5 to 6 working days . For custom designs, please allow 1-2
                                extra days for production. We ensure secure packaging and timely delivery.
                            </p>
                        </div>
                    </div>
                    <div class="terms-of-use-item item-scroll-target" data-scroll="risks">
                        <h5 class="terms-of-use-title">6. Refund Policy</h5>
                        <div class="terms-of-use-content">
                            <a>* If your parcel is damaged or opened upon delivery, you can claim a refund by contacting us
                                with proof.
                            </a>
                            <a>* No refunds will be provided if you simply don’t like the product, as all orders are printed
                                on demand.
                            </a>
                        </div>
                    </div>
                    <div class="terms-of-use-item item-scroll-target" data-scroll="risks">
                        <h5 class="terms-of-use-title">7. FAQ's</h5>
                        <div class="terms-of-use-content">
                            <!-- FAQ 1 - Bootstrap Brain Component -->
                            <section>
                                <div class="container-fluid">
                                    <div class="row gy-5 gy-lg-0 align-items-lg-center">
                                        <div class="col-12 col-lg-12">
                                            <div class="row ">
                                                <div class="col-12 col-xl-11">
                                                    <div class="accordion accordion-flush" id="accordionExample">
                                                        <div class="accordion-item">
                                                            <h2 class="accordion-header" id="headingOne">
                                                                <button class="accordion-button" type="button"
                                                                    data-bs-toggle="collapse" data-bs-target="#collapseOne"
                                                                    aria-expanded="true" aria-controls="collapseOne">
                                                                    1. How long does delivery take?
                                                                </button>
                                                            </h2>
                                                            <div id="collapseOne" class="accordion-collapse collapse show"
                                                                aria-labelledby="headingOne"
                                                                data-bs-parent="#accordionExample">
                                                                <div class="accordion-body">
                                                                    <p>Delivery takes 5-6 working days. Custom designs may
                                                                        take 1-2 extra days.
                                                                    </p>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="accordion-item">
                                                            <h2 class="accordion-header" id="headingTwo">
                                                                <button class="accordion-button collapsed" type="button"
                                                                    data-bs-toggle="collapse" data-bs-target="#collapseTwo"
                                                                    aria-expanded="false" aria-controls="collapseTwo">
                                                                    2. Do you offer cash on delivery (COD)?
                                                                </button>
                                                            </h2>
                                                            <div id="collapseTwo" class="accordion-collapse collapse"
                                                                aria-labelledby="headingTwo"
                                                                data-bs-parent="#accordionExample">
                                                                <div class="accordion-body">
                                                                    Yes, we offer COD across Pakistan.
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="accordion-item">
                                                            <h2 class="accordion-header" id="headingThree">
                                                                <button class="accordion-button collapsed" type="button"
                                                                    data-bs-toggle="collapse"
                                                                    data-bs-target="#collapseThree" aria-expanded="false"
                                                                    aria-controls="collapseThree">
                                                                    3. Can I cancel my order?

                                                                </button>
                                                            </h2>
                                                            <div id="collapseThree" class="accordion-collapse collapse"
                                                                aria-labelledby="headingThree"
                                                                data-bs-parent="#accordionExample">
                                                                <div class="accordion-body">
                                                                    <p>Orders can only be canceled within 24 hours of
                                                                        placement.
                                                                    </p>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="accordion-item">
                                                            <h2 class="accordion-header" id="heading">
                                                                <button class="accordion-button collapsed" type="button"
                                                                    data-bs-toggle="collapse"
                                                                    data-bs-target="#collapseFour" aria-expanded="false"
                                                                    aria-controls="collapseFour">

                                                                    4. Do you offer custom designs?

                                                                </button>
                                                            </h2>
                                                            <div id="collapseFour" class="accordion-collapse collapse"
                                                                aria-labelledby="headingFour"
                                                                data-bs-parent="#accordionExample">
                                                                <div class="accordion-body">
                                                                    <p>Yes! You can provide your design, and we'll print it
                                                                        on our premium canvases
                                                                    </p>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="accordion-item">
                                                            <h2 class="accordion-header" id="headingFive">
                                                                <button class="accordion-button collapsed" type="button"
                                                                    data-bs-toggle="collapse"
                                                                    data-bs-target="#collapseFive" aria-expanded="false"
                                                                    aria-controls="collapseFive">


                                                                    5. What if my order arrives damaged?

                                                                </button>
                                                            </h2>
                                                            <div id="collapseFive" class="accordion-collapse collapse"
                                                                aria-labelledby="headingFive"
                                                                data-bs-parent="#accordionExample">
                                                                <div class="accordion-body">
                                                                    <p>If your parcel is damaged or open upon arrival,
                                                                        contact us with proof, and we will process a refund
                                                                        or replacement.

                                                                    </p>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </section>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- /Terms of use -->
@endsection
