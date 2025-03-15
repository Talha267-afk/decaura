@extends('frontend.layout.layout')
@section('body')
    <div class="page-title" style="background-image: url({{ asset('frontend/images') }}/section/page-title.jpg);">
        <div class="container">
            <h3 class="heading text-center">Check Out</h3>
            <ul class="breadcrumbs d-flex align-items-center justify-content-center">
                <li><a class="link" href="index.html">Homepage</a></li>
                <li><i class="icon-arrRight"></i></li>
                <li><a class="link" href="shop-default-grid.html">Shop</a></li>
                <li><i class="icon-arrRight"></i></li>
                <li>View Cart</li>
            </ul>
        </div>
    </div>
    <!-- /page-title -->
    <!-- Section checkout -->
    @php
    $cartItems = collect(session('cart', []));

    $subTotal = $cartItems->sum(function ($item) {
        return $item['price'] * $item['quantity'];
    });
    $quantity = $cartItems->pluck('quantity')->all(); // Extract all 'quantity' values as an array
@endphp
    <section>
        <div class="container">
            <div class="row">
                <div class="col-xl-6">
                    <div class="flat-spacing tf-page-checkout">
                        @if (!Auth::user())
                            <div class="wrap">
                                <div class="title-login">
                                    <p>Already have an account?</p>
                                    <a href="{{ route('login') }}" class="text-button">Login here</a>
                                </div>
                                <form class="login-box">
                                    <div class="grid-2">
                                        <input type="text" placeholder="Your name/Email">
                                        <input type="password" placeholder="Password">
                                    </div>
                                    <button class="tf-btn" type="submit"><span class="text">Login</span></button>
                                </form>
                            </div>
                        @endif
                        <div class="wrap">
                            <h5 class="title">Information</h5>
                            <form class="info-box" id="checkout">
                                @csrf
                                <input type="hidden" name="total_price" value="{{ $subTotal ?? '' }}">
                                    <input type="hidden" name="quantity" value="{{ implode(',', $quantity) }}">
                                <div class="grid-2">
                                    <input type="text" placeholder="First Name*" name="first_name">
                                    <input type="text" placeholder="Last Name*" name="last_name">
                                </div>
                                <div class="grid-2">
                                    <input type="email" placeholder="Email Address*" name="email">
                                    <input type="number" placeholder="Phone Number*" name="number">
                                </div>

                                <div class="grid-2">
                                    <input type="text" placeholder="Town/City*" name="city">
                                    <input type="text" placeholder="Street,..." name="street">
                                </div>

                                <textarea placeholder="Address..." name="address"></textarea>
                                <button type="submit" class="tf-btn btn-reset">Proceed to Checkout</button>
                            </form>
                        </div>
                        {{-- <div class="wrap">
                        <h5 class="title">Choose payment Option:</h5>
                        <form class="form-payment">
                            <div class="payment-box" id="payment-box">
                                <div class="payment-item payment-choose-card ">
                                    <label for="credit-card-method" class="payment-header" data-bs-toggle="collapse" data-bs-target="#credit-card-payment" aria-controls="credit-card-payment">
                                        <input type="radio" name="payment-method" class="tf-check-rounded" id="credit-card-method" checked>
                                        <span class="text-title">Credit Card</span>
                                    </label>
                                    <div id="credit-card-payment" class="collapse show" data-bs-parent="#payment-box">
                                        <div class="payment-body">
                                            <p class="text-secondary">Make your payment directly into our bank account. Your order will not be shipped until the funds have cleared in our account.</p>
                                            <div class="input-payment-box">
                                                <input type="text" placeholder="Name On Card*">
                                                <div class="ip-card">
                                                    <input type="text" placeholder="Card Numbers*">
                                                    <div class="list-card">
                                                        <img src="{{asset('frontend/images')}}/payment/img-7.png" width="48" height="16" alt="card">
                                                        <img src="{{asset('frontend/images')}}/payment/img-8.png" width="21" height="16" alt="card">
                                                        <img src="{{asset('frontend/images')}}/payment/img-9.png" width="22" height="16" alt="card">
                                                        <img src="{{asset('frontend/images')}}/payment/img-10.png" width="24" height="16" alt="card">
                                                    </div>
                                                </div>
                                                <div class="grid-2">
                                                    <input type="date" >
                                                    <input type="text" placeholder="CVV*">
                                                </div>
                                            </div>
                                            <div class="check-save">
                                                <input type="checkbox" class="tf-check" id="check-card" >
                                                <label for="check-card">Save Card Details</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="payment-item active">
                                    <label for="delivery-method" class="payment-header collapsed" data-bs-toggle="collapse" data-bs-target="#delivery-payment" aria-controls="delivery-payment">
                                        <input type="radio" name="payment-method" class="tf-check-rounded" id="delivery-method" checked>
                                        <span class="text-title">Cash on delivery</span>
                                    </label>
                                    <div id="delivery-payment" class="collapse" data-bs-parent="#payment-box"></div>
                                </div>

                            </div>
                            <button class="tf-btn btn-reset">Payment</button>
                        </form>
                    </div> --}}
                    </div>
                </div>
                <div class="col-xl-1">
                    <div class="line-separation"></div>
                </div>
                <div class="col-xl-5">
                    <div class="flat-spacing flat-sidebar-checkout">
                        <div class="sidebar-checkout-content">
                            <h5 class="title">Shopping Cart</h5>
                            <div class="list-product">

                                @foreach ($cartItems as $item)
                                    <div class="item-product">
                                        <a href="product-detail.html" class="img-product">
                                            <img src="{{ asset('storage/' . $item['image_1']) }}" alt="img-product">
                                        </a>
                                        <div class="content-box">
                                            <div class="info">
                                                <a href="product-detail.html"
                                                    class="name-product link text-title">{{ $item['name'] }}</a>
                                                <div class="variant text-caption-1 text-secondary"><span
                                                        class="size">Size:</span><span
                                                        class="color">{{ $item['size'] }}</span></div>
                                            </div>
                                            @php
                                                $quantity = $item['quantity'];
                                                $price = $item['price'];
                                                $totalPrice = $quantity * $price;
                                            @endphp
                                            <div class="total-price text-button"><span
                                                    class="count">{{ $item['quantity'] }}</span>X<span
                                                    class="price">Rs.{{ $price }}</span></div>
                                        </div>
                                    </div>
                                @endforeach
                                {{-- <div class="item-product">
                                <a href="product-detail.html" class="img-product">
                                    <img src="{{asset('frontend/images')}}/products/womens/women-1.jpg" alt="img-product">
                                </a>
                                <div class="content-box">
                                    <div class="info">
                                        <a href="product-detail.html" class="name-product link text-title">Polarized sunglasses</a>
                                        <div class="variant text-caption-1 text-secondary"><span class="size">XL</span>/<span class="color">Blue</span></div>
                                    </div>
                                    <div class="total-price text-button"><span class="count">1</span>X<span class="price">$60.00</span></div>
                                </div>
                            </div>
                            <div class="item-product">
                                <a href="product-detail.html" class="img-product">
                                    <img src="{{asset('frontend/images')}}/products/womens/women-29.jpg" alt="img-product">
                                </a>
                                <div class="content-box">
                                    <div class="info">
                                        <a href="product-detail.html" class="name-product link text-title">Ramie shirt with pockets </a>
                                        <div class="variant text-caption-1 text-secondary"><span class="size">XL</span>/<span class="color">Blue</span></div>
                                    </div>
                                    <div class="total-price text-button"><span class="count">1</span>X<span class="price">$60.00</span></div>
                                </div>
                            </div> --}}
                            </div>
                            {{-- <div class="sec-discount">
                            <div dir="ltr" class="swiper tf-sw-categories" data-preview="2.25" data-tablet="3" data-mobile-sm="2.5" data-mobile="1.2" data-space-lg="20" data-space-md="20" data-space="15" data-pagination="1" data-pagination-md="1" data-pagination-lg="1">
                                <div class="swiper-wrapper">
                                    <div class="swiper-slide">
                                        <div class="box-discount">
                                            <div class="discount-top">
                                                <div class="discount-off">
                                                    <div class="text-caption-1">Discount</div>
                                                    <span class="sale-off text-btn-uppercase">10% OFF</span>
                                                </div>
                                                <div class="discount-from">
                                                    <p class="text-caption-1">For all orders <br> from 200$</p>
                                                </div>
                                            </div>
                                            <div class="discount-bot">
                                                <span class="text-btn-uppercase">Mo234231</span>
                                                <button class="tf-btn"><span class="text">Apply Code</span></button>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="swiper-slide">
                                        <div class="box-discount active">
                                            <div class="discount-top">
                                                <div class="discount-off">
                                                    <div class="text-caption-1">Discount</div>
                                                    <span class="sale-off text-btn-uppercase">10% OFF</span>
                                                </div>
                                                <div class="discount-from">
                                                    <p class="text-caption-1">For all orders <br> from 200$</p>
                                                </div>
                                            </div>
                                            <div class="discount-bot">
                                                <span class="text-btn-uppercase">Mo234231</span>
                                                <button class="tf-btn"><span class="text">Apply Code</span></button>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="swiper-slide">
                                        <div class="box-discount">
                                            <div class="discount-top">
                                                <div class="discount-off">
                                                    <div class="text-caption-1">Discount</div>
                                                    <span class="sale-off text-btn-uppercase">10% OFF</span>
                                                </div>
                                                <div class="discount-from">
                                                    <p class="text-caption-1">For all orders <br> from 200$</p>
                                                </div>
                                            </div>
                                            <div class="discount-bot">
                                                <span class="text-btn-uppercase">Mo234231</span>
                                                <button class="tf-btn"><span class="text">Apply Code</span></button>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </div>
                            <div class="ip-discount-code">
                                <input type="text" placeholder="Add voucher discount">
                                <button class="tf-btn"><span class="text">Apply Code</span></button>
                            </div>
                            <p>Discount code is only used for orders with a total value of products over $500.00</p>
                        </div> --}}
                            <div class="sec-total-price">
                                <div class="top">
                                    <div class="item d-flex align-items-center justify-content-between text-button">
                                        <span>Shipping</span>
                                        <span>Free</span>
                                    </div>
                                    <div class="item d-flex align-items-center justify-content-between text-button">
                                        <span>Discounts</span>
                                        <span>-$80.00</span>
                                    </div>
                                </div>
                                <div class="bottom">
                                    <h5 class="d-flex justify-content-between">
                                        <span>Total</span>
                                        <span class="total-price-checkout">Rs.{{ $subTotal }}</span>
                                    </h5>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>



            </div>
        </div>
    </section>
@endsection
@section('custom-js')
    <script>
        $('#checkout').on("submit", function(e) {
            e.preventDefault();
            ajaxCall('{{ route('checkoutPost') }}', $(this).serialize(), function(response) {
                if (response.success) {

                    redirectTo('{{ route('home') }}');
                }
            }, $(this).find('button[type="submit"]'));
        });
    </script>
@endsection
