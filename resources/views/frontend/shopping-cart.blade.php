@extends('frontend.layout.layout')
@section('body')
<div class="page-title" style="background-image: url({{asset('frontend/images')}}/section/page-title.jpg);">
    <div class="container">
        <h3 class="heading text-center">Shopping Cart</h3>
        <ul class="breadcrumbs d-flex align-items-center justify-content-center">
            <li><a class="link" href="index.html">Homepage</a></li>
            <li><i class="icon-arrRight"></i></li>
            <li><a class="link" href="shop-default-grid.html">Shop</a></li>
            <li><i class="icon-arrRight"></i></li>
            <li>Shopping Cart</li>
        </ul>
    </div>
</div>
<!-- /page-title -->
<!-- Section cart -->
<section class="flat-spacing">
    <div class="container">
        <div class="row">
            <div class="col-xl-8">
                <div class="tf-cart-sold">
                    <div class="notification-sold bg-surface">
                        <img class="icon" src="{{asset('frontend/images')}}/logo/icon-fire.png" alt="img">
                        <div class="count-text">Your cart will expire in <div class="js-countdown time-count" data-timer="600" data-labels=":,:,:,"></div> minutes! Please checkout now before your items sell out!</div>
                    </div>
                    <div class="notification-progress">
                        <div class="text">Buy <span class="fw-semibold text-primary">$70.00</span> more to get <span class="fw-semibold">Freeship</span></div>
                        <div class="progress-cart">
                            <div class="value" style="width: 0%;" data-progress="50">
                                <span class="round"></span>
                            </div>
                        </div>
                    </div>
                </div>
                <form>
                    <table class="tf-table-page-cart">
                        <thead>
                            <tr>
                                <th>Products</th>
                                <th>Price</th>
                                <th>Quantity</th>
                                <th>Size</th>
                                <th>Total price</th>

                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                            $cartItems = collect(session('cart', []));

                               $subTotal = $cartItems->sum(function ($item) {
                                   return $item['price'] * $item['quantity'];
                               });
                            //    @dd($cartItems);
                               @endphp

                            @foreach ($cartItems as $item)

                            <tr class="tf-cart-item file-delete">
                                <td class="tf-cart-item_product">
                                    <a href="{{ route('product.details',$item['product_id']) }}" class="img-box">
                                        <img src="{{asset('storage/' . $item['image_1'])}}" alt="product">
                                    </a>
                                    <div class="cart-info">
                                        <a href="{{ route('product.details',$item['product_id']) }}" class="cart-title link">{{ $item['name'] }}</a>

                                    </div>
                                </td>
                                <td data-cart-title="Price" class="tf-cart-item_price text-center">
                                    <div class="cart-price text-button price-on-sale">Rs.{{ $item['price'] }}</div>
                                </td>

                                <td data-cart-title="Quantity" class="tf-cart-item_quantity">
                                    <div class="wg-quantity">
                                        <input type="text"  name="quantity" value="x{{ $item['quantity'] }}">
                                    </div>
                                </td>
                                <td data-cart-title="Total" class="tf-cart-item_total text-center">
                                    <div class="cart-total text-button total-price">{{ $item['size'] }}</div>
                                </td>
                                {{-- <td data-cart-title="Remove" class="remove-cart">
                                    <span class="remove icon icon-close"></span>
                                </td> --}}

                                   @php
                                $quantity=$item['quantity'];
                                $price=$item['price'];
                                $totalPrice=$quantity*$price;

                                    @endphp

                                <td data-cart-title="Price" class="tf-cart-item_price text-center">
                                    <div class="cart-price text-button price-on-sale">Rs.{{ $totalPrice }}</div>
                                </td>
                                <td data-cart-title="Remove" class="remove-cart">
                                    <div class="text-button tf-btn-remove remove cart-btn " data-product-id="{{ $item['product_id'] }}"
                                        style="color: red; cursor: pointer;">
                                        Remove

                                    </div>
                                </td>
                            </tr>
                            @endforeach


                        </tbody>
                    </table>


                </form>
            </div>
            <div class="col-xl-4">
                <div class="fl-sidebar-cart">
                    <div class="box-order bg-surface">
                        <h5 class="title">Order Summary</h5>
                        <div class="subtotal text-button d-flex justify-content-between align-items-center">
                            <span>Subtotal</span>
                            <span class="total">Rs.{{ $subTotal }}</span>
                        </div>
                        <div class="discount text-button d-flex justify-content-between align-items-center">
                            <span>Discounts</span>
                            <span class="total">-$80.00</span>
                        </div>
                        <div class="ship">
                            <span class="text-button">Shipping</span>
                            <div class="flex-grow-1">
                                <fieldset class="ship-item">
                                    <input type="radio" name="ship-check" class="tf-check-rounded" id="free" checked>
                                    <label for="free">
                                        <span>Free Shipping</span>
                                        <span class="price">Rs.0</span>
                                    </label>
                                </fieldset>
                                <fieldset class="ship-item">
                                    <input type="radio" name="ship-check" class="tf-check-rounded" id="local">
                                    <label for="local">
                                        <span>Local:</span>
                                        <span class="price">Rs.0</span>
                                    </label>
                                </fieldset>
                                <fieldset class="ship-item">
                                    <input type="radio" name="ship-check" class="tf-check-rounded" id="rate">
                                    <label for="rate">
                                        <span>Flat Rate:</span>
                                        <span class="price">Rs.0</span>
                                    </label>
                                </fieldset>
                            </div>
                        </div>
                        <h5 class="total-order d-flex justify-content-between align-items-center">
                            <span>Total</span>
                            <span class="total">Rs.{{$subTotal}}</span>
                        </h5>
                        <div class="box-progress-checkout">
                            <fieldset class="check-agree">
                                <input type="checkbox" id="check-agree" class="tf-check-rounded" checked>
                                <label for="check-agree">
                                    I agree with the <a href="term-of-use.html">terms and conditions</a>
                                </label>
                            </fieldset>
                            <a href="{{ route('checkout') }}" class="tf-btn btn-reset">Process To Checkout</a>
                            <p class="text-button text-center">Or continue shopping</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- /Section cart -->
<!-- Recent product -->
<section class="flat-spacing pt-0">
    <div class="container">
        <div class="heading-section text-center wow fadeInUp">
            <h4 class="heading">You may also like</h4>
        </div>
        <div dir="ltr" class="swiper tf-sw-recent" data-preview="4" data-tablet="3" data-mobile="2" data-space-lg="30" data-space-md="30" data-space="15" data-pagination="1" data-pagination-md="1" data-pagination-lg="1">
            <div class="swiper-wrapper">
                <div class="swiper-slide">
                    <div class="card-product wow fadeInUp" data-wow-delay="0s">
                        <div class="card-product-wrapper">
                            <a href="product-detail.html" class="product-img">
                                <img class="lazyload img-product" data-src="{{asset('frontend/images')}}/products/womens/women-19.jpg" src="{{asset('frontend/images')}}/products/womens/women-19.jpg" alt="image-product">
                                <img class="lazyload img-hover" data-src="{{asset('frontend/images')}}/products/womens/women-20.jpg" src="{{asset('frontend/images')}}/products/womens/women-20.jpg" alt="image-product">
                            </a>
                            <div class="list-product-btn">
                                <a href="javascript:void(0);" class="box-icon wishlist btn-icon-action">
                                    <span class="icon icon-heart"></span>
                                    <span class="tooltip">Wishlist</span>
                                </a>
                                <a href="#compare" data-bs-toggle="offcanvas" aria-controls="compare" class="box-icon compare btn-icon-action">
                                    <span class="icon icon-gitDiff"></span>
                                    <span class="tooltip">Compare</span>
                                </a>
                                <a href="#quickView" data-bs-toggle="modal" class="box-icon quickview tf-btn-loading">
                                    <span class="icon icon-eye"></span>
                                    <span class="tooltip">Quick View</span>
                                </a>
                            </div>
                            <div class="list-btn-main">
                                <a href="#shoppingCart" data-bs-toggle="modal" class="btn-main-product">Add To cart</a>
                            </div>
                        </div>
                        <div class="card-product-info">
                            <a href="product-detail.html" class="title link">V-neck cotton T-shirt</a>
                            <span class="price">$59.99</span>
                        </div>
                    </div>
                </div>

            </div>
            <div class="sw-pagination-recent sw-dots type-circle justify-content-center"></div>
        </div>
    </div>
</section>


@endsection
@section('custom-js')
<script>
  $(document).ready(function () {
    $(".btn-quantity").click(function () {
        let $input = $(this).siblings(".quantity-product");
        let $row = $(this).closest("tr");
        let price = parseFloat($row.find(".cart-price").text().replace("Rs.", "").trim());

        let quantity = parseInt($input.val()) || 1; // Ensure valid integer

        if ($(this).hasClass("btn-increase")) {
            quantity += 1;
        } else if ($(this).hasClass("btn-decrease") && quantity > 1) {
            quantity -= 1;
        }

        $input.val(quantity);
        $row.find(".total-price").text("Rs." + (price * quantity).toFixed(2));
    });

    // Prevent non-numeric inputs
    $(".quantity-product").on("input", function () {
        this.value = this.value.replace(/[^0-9]/g, '') || 1;
    });
});






</script>

@endsection
