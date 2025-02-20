@extends('frontend.layout.layout')
@section('title', 'Product Details')
@section('custom-css')
    <link rel="stylesheet" href="{{ 'frontend' }}/css/photoswipe.css">
    <link rel="stylesheet" href="{{ 'frontend' }}css/drift-basic.min.css">
@endsection
@section('body')






    <!-- breadcrumb -->
    <div class="tf-breadcrumb">
        <div class="container">
            <div class="tf-breadcrumb-wrap">
                <div class="tf-breadcrumb-list">
                    <a href="index.html" class="text text-caption-1">Homepage</a>
                    <i class="icon icon-arrRight"></i>
                    <a href="#" class="text text-caption-1">Women</a>
                    <i class="icon icon-arrRight"></i>
                    <span class="text text-caption-1">Leather boots with tall leg</span>
                </div>
                <div class="tf-breadcrumb-prev-next">
                    <a href="product-bottom-thumbnails.html" class="tf-breadcrumb-prev">
                        <i class="icon icon-arrLeft"></i>
                    </a>
                    <a href="product-bottom-thumbnails.html" class="tf-breadcrumb-back">
                        <i class="icon icon-squares-four"></i>
                    </a>
                    <a href="product-bottom-thumbnails.html" class="tf-breadcrumb-next">
                        <i class="icon icon-arrRight"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
    <!-- /breadcrumb -->

    <!-- tf-add-cart-success -->
    <div class="tf-add-cart-success">
        <div class="tf-add-cart-heading">
            <h5>Shopping Cart</h5>
            <i class="icon icon-close tf-add-cart-close"></i>
        </div>
        <div class="tf-add-cart-product">
            <div class="image">
                <img class=" ls-is-cached lazyloaded" data-src="{{ asset('frontend') }}/images/products/womens/women-3.jpg"
                    alt="" src="{{ asset('frontend') }}/images/products/womens/women-3.jpg">
            </div>
            <div class="content">
                <div class="text-title">
                    <a class="link" href="product-detail.html">Biker-style leggings</a>
                </div>
                <div class="text-caption-1 text-secondary-2">Green, XS, Cotton</div>
                <div class="text-title">$68.00</div>
            </div>
        </div>
        <a href="shopping-cart.html" class="tf-btn w-100 btn-fill radius-4"><span class="text text-btn-uppercase">View
                cart</span></a>
    </div>
    <!-- /tf-add-cart-success -->



    <!-- Product_Main -->
    <section class="flat-spacing">
        <div class="tf-main-product section-image-zoom">
            <div class="container">
                <div class="row">
                    <!-- Product default -->
                    <div class="col-md-6">
                        <div class="tf-product-media-wrap sticky-top">
                            <div class="thumbs-slider">
                                <div dir="ltr" class="swiper tf-product-media-thumbs other-image-zoom"
                                    data-direction="vertical">
                                    <div class="swiper-wrapper stagger-wrap">
                                        <div class="swiper-slide stagger-item" data-color="gray">
                                            <div class="item">
                                                <img class="lazyload"
                                                    data-src="{{ asset('frontend') }}/images/products/womens/women-3.jpg"
                                                    src="{{ asset('frontend') }}/images/products/womens/women-3.jpg"
                                                    alt="">
                                            </div>
                                        </div>
                                        <div class="swiper-slide stagger-item" data-color="gray">
                                            <div class="item">
                                                <img class="lazyload"
                                                    data-src="{{ asset('frontend') }}/images/products/womens/women-1.jpg"
                                                    src="{{ asset('frontend') }}/images/products/womens/women-1.jpg"
                                                    alt="">
                                            </div>
                                        </div>
                                        <div class="swiper-slide stagger-item" data-color="gray">
                                            <div class="item">
                                                <img class="lazyload"
                                                    data-src="{{ asset('frontend') }}/images/products/womens/women-2.jpg"
                                                    src="{{ asset('frontend') }}/images/products/womens/women-2.jpg"
                                                    alt="">
                                            </div>
                                        </div>
                                        <div class="swiper-slide stagger-item" data-color="gray">
                                            <div class="item">
                                                <img class="lazyload"
                                                    data-src="{{ asset('frontend') }}/images/products/womens/women-5.jpg"
                                                    src="{{ asset('frontend') }}/images/products/womens/women-5.jpg"
                                                    alt="">
                                            </div>
                                        </div>
                                        <div class="swiper-slide stagger-item" data-color="beige">
                                            <div class="item">
                                                <img class="lazyload"
                                                    data-src="{{ asset('frontend') }}/images/products/womens/women-6.jpg"
                                                    src="{{ asset('frontend') }}/images/products/womens/women-6.jpg"
                                                    alt="">
                                            </div>
                                        </div>
                                        <div class="swiper-slide stagger-item" data-color="beige">
                                            <div class="item">
                                                <img class="lazyload"
                                                    data-src="{{ asset('frontend') }}/images/products/womens/women-7.jpg"
                                                    src="{{ asset('frontend') }}/images/products/womens/women-7.jpg"
                                                    alt="">
                                            </div>
                                        </div>
                                        <div class="swiper-slide stagger-item" data-color="beige">
                                            <div class="item">
                                                <img class="lazyload"
                                                    data-src="{{ asset('frontend') }}/images/products/womens/women-7.jpg"
                                                    src="{{ asset('frontend') }}/images/products/womens/women-7.jpg"
                                                    alt="">
                                            </div>
                                        </div>
                                        <div class="swiper-slide stagger-item" data-color="grey">
                                            <div class="item">
                                                <img class="lazyload"
                                                    data-src="{{ asset('frontend') }}/images/products/womens/women-23.jpg"
                                                    src="{{ asset('frontend') }}/images/products/womens/women-23.jpg"
                                                    alt="">
                                            </div>
                                        </div>
                                        <div class="swiper-slide stagger-item" data-color="grey">
                                            <div class="item">
                                                <img class="lazyload"
                                                    data-src="{{ asset('frontend') }}/images/products/womens/women-24.jpg"
                                                    src="{{ asset('frontend') }}/images/products/womens/women-24.jpg"
                                                    alt="">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div dir="ltr" class="swiper tf-product-media-main" id="gallery-swiper-started">
                                    <div class="swiper-wrapper">
                                        <div class="swiper-slide" data-color="gray">
                                            <a href="{{ asset('frontend') }}/images/products/womens/women-3.jpg"
                                                target="_blank" class="item" data-pswp-width="600px"
                                                data-pswp-height="800px">
                                                <img class="tf-image-zoom lazyload"
                                                    data-zoom="{{ asset('frontend') }}/images/products/womens/women-3.jpg"
                                                    data-src="{{ asset('frontend') }}/images/products/womens/women-3.jpg"
                                                    src="{{ asset('frontend') }}/images/products/womens/women-3.jpg"
                                                    alt="">
                                            </a>
                                        </div>
                                        <div class="swiper-slide" data-color="gray">
                                            <a href="{{ asset('frontend') }}/images/products/womens/women-1.jpg"
                                                target="_blank" class="item" data-pswp-width="600px"
                                                data-pswp-height="800px">
                                                <img class="tf-image-zoom lazyload"
                                                    data-zoom="{{ asset('frontend') }}/images/products/womens/women-1.jpg"
                                                    data-src="{{ asset('frontend') }}/images/products/womens/women-1.jpg"
                                                    src="{{ asset('frontend') }}/images/products/womens/women-1.jpg"
                                                    alt="">
                                            </a>
                                        </div>
                                        <div class="swiper-slide" data-color="gray">
                                            <a href="{{ asset('frontend') }}/images/products/womens/women-2.jpg"
                                                target="_blank" class="item" data-pswp-width="600px"
                                                data-pswp-height="800px">
                                                <img class="tf-image-zoom lazyload"
                                                    data-zoom="{{ asset('frontend') }}/images/products/womens/women-2.jpg"
                                                    data-src="{{ asset('frontend') }}/images/products/womens/women-2.jpg"
                                                    src="{{ asset('frontend') }}/images/products/womens/women-2.jpg"
                                                    alt="">
                                            </a>
                                        </div>
                                        <div class="swiper-slide" data-color="gray">
                                            <a href="{{ asset('frontend') }}/images/products/womens/women-5.jpg"
                                                target="_blank" class="item" data-pswp-width="600px"
                                                data-pswp-height="800px">
                                                <img class="tf-image-zoom lazyload"
                                                    data-zoom="{{ asset('frontend') }}/images/products/womens/women-5.jpg"
                                                    data-src="{{ asset('frontend') }}/images/products/womens/women-5.jpg"
                                                    src="{{ asset('frontend') }}/images/products/womens/women-5.jpg"
                                                    alt="">
                                            </a>
                                        </div>
                                        <div class="swiper-slide" data-color="beige">
                                            <a href="{{ asset('frontend') }}/images/products/womens/women-6.jpg"
                                                target="_blank" class="item" data-pswp-width="600px"
                                                data-pswp-height="800px">
                                                <img class="tf-image-zoom lazyload"
                                                    data-zoom="{{ asset('frontend') }}/images/products/womens/women-6.jpg"
                                                    data-src="{{ asset('frontend') }}/images/products/womens/women-6.jpg"
                                                    src="{{ asset('frontend') }}/images/products/womens/women-6.jpg"
                                                    alt="">
                                            </a>
                                        </div>
                                        <div class="swiper-slide" data-color="beige">
                                            <a href="{{ asset('frontend') }}/images/products/womens/women-7.jpg"
                                                target="_blank" class="item" data-pswp-width="600px"
                                                data-pswp-height="800px">
                                                <img class="tf-image-zoom lazyload"
                                                    data-zoom="{{ asset('frontend') }}/images/products/womens/women-7.jpg"
                                                    data-src="{{ asset('frontend') }}/images/products/womens/women-7.jpg"
                                                    src="{{ asset('frontend') }}/images/products/womens/women-7.jpg"
                                                    alt="">
                                            </a>
                                        </div>
                                        <div class="swiper-slide" data-color="beige">
                                            <a href="{{ asset('frontend') }}/images/products/womens/women-7.jpg"
                                                target="_blank" class="item" data-pswp-width="600px"
                                                data-pswp-height="800px">
                                                <img class="tf-image-zoom lazyload"
                                                    data-zoom="{{ asset('frontend') }}/images/products/womens/women-7.jpg"
                                                    data-src="{{ asset('frontend') }}/images/products/womens/women-7.jpg"
                                                    src="{{ asset('frontend') }}/images/products/womens/women-7.jpg"
                                                    alt="">
                                            </a>
                                        </div>
                                        <div class="swiper-slide" data-color="grey">
                                            <a href="{{ asset('frontend') }}/images/products/womens/women-23.jpg"
                                                target="_blank" class="item" data-pswp-width="600px"
                                                data-pswp-height="800px">
                                                <img class="tf-image-zoom lazyload"
                                                    data-zoom="{{ asset('frontend') }}/images/products/womens/women-23.jpg"
                                                    data-src="{{ asset('frontend') }}/images/products/womens/women-23.jpg"
                                                    src="{{ asset('frontend') }}/images/products/womens/women-23.jpg"
                                                    alt="">
                                            </a>
                                        </div>
                                        <div class="swiper-slide" data-color="grey">
                                            <a href="{{ asset('frontend') }}/images/products/womens/women-24.jpg"
                                                target="_blank" class="item" data-pswp-width="600px"
                                                data-pswp-height="800px">
                                                <img class="tf-image-zoom lazyload"
                                                    data-zoom="{{ asset('frontend') }}/images/products/womens/women-24.jpg"
                                                    data-src="{{ asset('frontend') }}/images/products/womens/women-24.jpg"
                                                    src="{{ asset('frontend') }}/images/products/womens/women-24.jpg"
                                                    alt="">
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- /Product default -->
                    <!-- tf-product-info-list -->
                    <div class="col-md-6">
                        <div class="tf-product-info-wrap position-relative">
                            <div class="tf-zoom-main"></div>
                            <div class="tf-product-info-list other-image-zoom">
                                <div class="tf-product-info-heading">
                                    <div class="tf-product-info-name">
                                        <div class="text text-btn-uppercase">Clothing</div>
                                        <h3 class="name">Stretch Strap Top</h3>
                                        <div class="sub">
                                            <div class="tf-product-info-rate">
                                                <div class="list-star">
                                                    <i class="icon icon-star"></i>
                                                    <i class="icon icon-star"></i>
                                                    <i class="icon icon-star"></i>
                                                    <i class="icon icon-star"></i>
                                                    <i class="icon icon-star"></i>
                                                </div>
                                                <div class="text text-caption-1">(134 reviews)</div>
                                            </div>
                                            <div class="tf-product-info-sold">
                                                <i class="icon icon-lightning"></i>
                                                <div class="text text-caption-1">18 sold in last 32 hours</div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="tf-product-info-desc">
                                        <div class="tf-product-info-price">
                                            <h5 class="price-on-sale font-2">PKR 79.99</h5>
                                            <div class="compare-at-price font-2">PKR 98.99</div>
                                            <div class="badges-on-sale text-btn-uppercase">
                                                -25%
                                            </div>
                                        </div>
                                        <p>The garments labelled as Committed are products that have been produced using
                                            sustainable fibres or processes, reducing their environmental impact.</p>
                                        <div class="tf-product-info-liveview">
                                            <i class="icon icon-eye"></i>
                                            <p class="text-caption-1"><span class="liveview-count">28</span> people are
                                                viewing this right now</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="tf-product-info-choose-option">
                                    <div class="variant-picker-item">
                                        <div class="variant-picker-label mb_12">
                                            Colors:<span
                                                class="text-title variant-picker-label-value value-currentColor">Gray</span>
                                        </div>
                                        <div class="variant-picker-values">
                                            <input id="values-beige" type="radio" name="color1">
                                            <label class="hover-tooltip tooltip-bot radius-60 color-btn"
                                                for="values-beige" data-value="Beige" data-color="beige">
                                                <span class="btn-checkbox bg-color-beige1"></span>
                                                <span class="tooltip">Beige</span>
                                            </label>
                                            <input id="values-gray" type="radio" name="color1" checked>
                                            <label class="hover-tooltip tooltip-bot radius-60 color-btn"
                                                data-price="79.99" for="values-gray" data-value="Gray"
                                                data-color="gray">
                                                <span class="btn-checkbox bg-color-gray"></span>
                                                <span class="tooltip">Gray</span>
                                            </label>
                                            <input id="values-grey" type="radio" name="color1">
                                            <label class="hover-tooltip tooltip-bot radius-60 color-btn"
                                                data-price="89.99" for="values-grey" data-value="Grey"
                                                data-color="grey">
                                                <span class="btn-checkbox bg-color-grey"></span>
                                                <span class="tooltip">Grey</span>
                                            </label>
                                        </div>
                                    </div>
                                    <div class="variant-picker-item">
                                        <div class="d-flex justify-content-between mb_12">
                                            <div class="variant-picker-label">
                                                Size:<span class="text-title variant-picker-label-value">L</span>
                                            </div>
                                            <a href="#size-guide" data-bs-toggle="modal"
                                                class="size-guide text-title link">Size Guide</a>
                                        </div>
                                        <div class="variant-picker-values gap12">
                                            <input type="radio" name="size1" id="values-s">
                                            <label class="style-text size-btn" for="values-s" data-value="S"
                                                data-price="79.99">
                                                <span class="text-title">S</span>
                                            </label>
                                            <input type="radio" name="size1" id="values-m">
                                            <label class="style-text size-btn" for="values-m" data-value="M"
                                                data-price="79.99">
                                                <span class="text-title">M</span>
                                            </label>
                                            <input type="radio" name="size1" id="values-l" checked>
                                            <label class="style-text size-btn" for="values-l" data-value="L"
                                                data-price="89.99">
                                                <span class="text-title">L</span>
                                            </label>
                                            <input type="radio" name="size1" id="values-xl">
                                            <label class="style-text size-btn" for="values-xl" data-value="XL"
                                                data-price="89.99">
                                                <span class="text-title">XL</span>
                                            </label>
                                            <input type="radio" name="size1" id="values-xxl">
                                            <label class="style-text size-btn type-disable" for="values-xxl"
                                                data-value="XXL" data-price="89.99">
                                                <span class="text-title">XXL</span>
                                            </label>
                                        </div>
                                    </div>

                                    <div class="tf-product-info-quantity">
                                        <div class="title mb_12">Quantity:</div>
                                        <div class="wg-quantity">
                                            <span class="btn-quantity btn-decrease">-</span>
                                            <input class="quantity-product" type="text" name="number"
                                                value="1">
                                            <span class="btn-quantity btn-increase">+</span>
                                        </div>
                                    </div>
                                    <div>
                                        <div class="tf-product-info-by-btn mb_10">
                                            <a href="#shoppingCart" data-bs-toggle="modal"
                                                class="btn-style-2 flex-grow-1 text-btn-uppercase fw-6 btn-add-to-cart"><span>Add
                                                    to cart -&nbsp;</span><span
                                                    class="tf-qty-price total-price">$79.99</span></a>
                                            <a href="#compare" data-bs-toggle="offcanvas" aria-controls="compare"
                                                class="box-icon hover-tooltip compare btn-icon-action">
                                                <span class="icon icon-gitDiff"></span>
                                                <span class="tooltip text-caption-2">Compare</span>
                                            </a>
                                            <a href="javascript:void(0);"
                                                class="box-icon hover-tooltip text-caption-2 wishlist btn-icon-action">
                                                <span class="icon icon-heart"></span>
                                                <span class="tooltip text-caption-2">Wishlist</span>
                                            </a>
                                        </div>
                                        <a href="#" class="btn-style-3 text-btn-uppercase">Buy it now</a>
                                    </div>
                                    <div class="tf-product-info-help">
                                        <div class="tf-product-info-extra-link">
                                            <a href="#delivery_return" data-bs-toggle="modal"
                                                class="tf-product-extra-icon">
                                                <div class="icon">
                                                    <i class="icon-shipping"></i>
                                                </div>
                                                <p class="text-caption-1">Delivery & Return</p>
                                            </a>
                                            <a href="#ask_question" data-bs-toggle="modal" class="tf-product-extra-icon">
                                                <div class="icon">
                                                    <i class="icon-question"></i>
                                                </div>
                                                <p class="text-caption-1">Ask A Question</p>
                                            </a>
                                            <a href="#share_social" data-bs-toggle="modal" class="tf-product-extra-icon">
                                                <div class="icon">
                                                    <i class="icon-share"></i>
                                                </div>
                                                <p class="text-caption-1">Share</p>
                                            </a>
                                        </div>
                                        <div class="tf-product-info-time">
                                            <div class="icon">
                                                <i class="icon-timer"></i>
                                            </div>
                                            <p class="text-caption-1">Estimated Delivery:&nbsp;&nbsp;<span>12-26
                                                    days</span> (International), <span>3-6 days</span> (United States)</p>
                                        </div>
                                        <div class="tf-product-info-return">
                                            <div class="icon">
                                                <i class="icon-arrowClockwise"></i>
                                            </div>
                                            <p class="text-caption-1">Return within <span>45 days</span> of purchase.
                                                Duties & taxes are non-refundable.</p>
                                        </div>
                                        <div class="dropdown dropdown-store-location">
                                            <div class="dropdown-title dropdown-backdrop" data-bs-toggle="dropdown"
                                                aria-haspopup="true">
                                                <div class="tf-product-info-view link">
                                                    <div class="icon">
                                                        <i class="icon-map-pin"></i>
                                                    </div>
                                                    <span>View Store Information</span>
                                                </div>
                                            </div>
                                            <div class="dropdown-menu dropdown-menu-end">
                                                <div class="dropdown-content">
                                                    <div class="dropdown-content-heading">
                                                        <h5>Store Location</h5>
                                                        <i class="icon icon-close"></i>
                                                    </div>
                                                    <div class="line-bt"></div>
                                                    <div>
                                                        <h6>Fashion Modave</h6>
                                                        <p>Pickup available. Usually ready in 24 hours</p>
                                                    </div>
                                                    <div>
                                                        <p>766 Rosalinda Forges Suite 044,</p>
                                                        <p>Gracielahaven, Oregon</p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <ul class="tf-product-info-sku">
                                        <li>
                                            <p class="text-caption-1">Vendor:</p>
                                            <p class="text-caption-1 text-1">Decaura</p>
                                        </li>
                                        <li>
                                            <p class="text-caption-1">Available:</p>
                                            <p class="text-caption-1 text-1">Instock</p>
                                        </li>
                                        <li>
                                            <p class="text-caption-1">Category:</p>
                                            <p class="text-caption-1"><a href="#" class="text-1 link">Clothes</a>,
                                                <a href="#" class="text-1 link">women</a>, <a href="#"
                                                    class="text-1 link">T-shirt</a></p>
                                        </li>
                                    </ul>
                                </div>

                            </div>
                        </div>
                    </div>
                    <!-- /tf-product-info-list -->
                </div>
            </div>
        </div>
        <div class="tf-sticky-btn-atc">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <form class="form-sticky-atc">
                            <div class="tf-sticky-atc-product">
                                <div class="image">
                                    <img class="lazyload"
                                        data-src="{{ asset('frontend') }}/images/products/womens/women-3.jpg"
                                        alt="" src="{{ asset('frontend') }}/images/products/womens/women-3.jpg">
                                </div>
                                <div class="content">
                                    <div class="text-title">
                                        Biker-style leggings
                                    </div>
                                    <div class="text-caption-1 text-secondary-2">Green, XS, Cotton</div>
                                    <div class="text-title">$68.00</div>
                                </div>
                            </div>
                            <div class="tf-sticky-atc-infos">
                                <div class="tf-sticky-atc-size d-flex gap-12 align-items-center">
                                    <div class="tf-sticky-atc-infos-title text-title">Size:</div>
                                    <div class="tf-dropdown-sort style-2" data-bs-toggle="dropdown">
                                        <div class="btn-select">
                                            <span class="text-sort-value font-2">M</span>
                                            <span class="icon icon-arrow-down"></span>
                                        </div>
                                        <div class="dropdown-menu">
                                            <div class="select-item">
                                                <span class="text-value-item">S</span>
                                            </div>
                                            <div class="select-item active">
                                                <span class="text-value-item">M</span>
                                            </div>
                                            <div class="select-item">
                                                <span class="text-value-item">L</span>
                                            </div>
                                            <div class="select-item">
                                                <span class="text-value-item">XL</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="tf-sticky-atc-quantity d-flex gap-12 align-items-center">
                                    <div class="tf-sticky-atc-infos-title text-title">Quantity:</div>
                                    <div class="wg-quantity style-1">
                                        <span class="btn-quantity minus-btn">-</span>
                                        <input type="text" name="number" value="1">
                                        <span class="btn-quantity plus-btn">+</span>
                                    </div>
                                </div>
                                <div class="tf-sticky-atc-btns">
                                    <a href="#shoppingCart" data-bs-toggle="modal"
                                        class="tf-btn w-100 btn-reset radius-4 btn-add-to-cart"><span
                                            class="text text-btn-uppercase">Add To Cart</span></a>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- /Product_Main -->

    <!-- Product_Description_Tabs -->
    <section class="">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="widget-tabs style-1">
                        <ul class="widget-menu-tab">
                            <li class="item-title active">
                                <span class="inner">Description</span>
                            </li>
                            <li class="item-title">
                                <span class="inner">Customer Reviews</span>
                            </li>
                            <li class="item-title">
                                <span class="inner">Shipping & Returns</span>
                            </li>
                            <li class="item-title">
                                <span class="inner">Return Policies</span>
                            </li>
                        </ul>
                        <div class="widget-content-tab">
                            <div class="widget-content-inner active">
                                <div class="tab-description">
                                    <div class="right">
                                        <div class="letter-1 text-btn-uppercase mb_12">Stretch strap top</div>
                                        <p class="mb_12 text-secondary">Nodding to retro styles, this Hyperbola T-shirt is
                                            defined by its off-the-shoulder design. It's spun from a green stretch cotton
                                            jersey and adorned with an embroidered AC logo on the front, a brand's
                                            signature.</p>
                                        <p class="text-secondary">Thick knitted fabric. Short design. Straight design.
                                            Rounded neck. Sleeveless. Straps. Unclosed. Cable knit finish. Co-ord.</p>
                                    </div>

                                </div>
                            </div>
                            <div class="widget-content-inner">
                                <div class="tab-reviews write-cancel-review-wrap">
                                    <div class="tab-reviews-heading">
                                        <div class="top">
                                            <div class="text-center">
                                                <div class="number title-display">4.9</div>
                                                <div class="list-star">
                                                    <i class="icon icon-star"></i>
                                                    <i class="icon icon-star"></i>
                                                    <i class="icon icon-star"></i>
                                                    <i class="icon icon-star"></i>
                                                    <i class="icon icon-star"></i>
                                                </div>
                                                <p>(168 Ratings)</p>
                                            </div>
                                            <div class="rating-score">
                                                <div class="item">
                                                    <div class="number-1 text-caption-1">5</div>
                                                    <i class="icon icon-star"></i>
                                                    <div class="line-bg">
                                                        <div style="width: 94.67%;"></div>
                                                    </div>
                                                    <div class="number-2 text-caption-1">59</div>
                                                </div>
                                                <div class="item">
                                                    <div class="number-1 text-caption-1">4</div>
                                                    <i class="icon icon-star"></i>
                                                    <div class="line-bg">
                                                        <div style="width: 60%;"></div>
                                                    </div>
                                                    <div class="number-2 text-caption-1">46</div>
                                                </div>
                                                <div class="item">
                                                    <div class="number-1 text-caption-1">3</div>
                                                    <i class="icon icon-star"></i>
                                                    <div class="line-bg">
                                                        <div style="width: 0%;"></div>
                                                    </div>
                                                    <div class="number-2 text-caption-1">0</div>
                                                </div>
                                                <div class="item">
                                                    <div class="number-1 text-caption-1">2</div>
                                                    <i class="icon icon-star"></i>
                                                    <div class="line-bg">
                                                        <div style="width: 0%;"></div>
                                                    </div>
                                                    <div class="number-2 text-caption-1">0</div>
                                                </div>
                                                <div class="item">
                                                    <div class="number-1 text-caption-1">1</div>
                                                    <i class="icon icon-star"></i>
                                                    <div class="line-bg">
                                                        <div style="width: 0%;"></div>
                                                    </div>
                                                    <div class="number-2 text-caption-1">0</div>
                                                </div>
                                            </div>
                                        </div>
                                        <div>
                                            <div
                                                class="btn-style-4 text-btn-uppercase letter-1 btn-comment-review btn-cancel-review">
                                                Cancel Review</div>
                                            <div
                                                class="btn-style-4 text-btn-uppercase letter-1 btn-comment-review btn-write-review">
                                                Write a review</div>
                                        </div>
                                    </div>
                                    <div class="reply-comment style-1 cancel-review-wrap">
                                        <div
                                            class="d-flex mb_24 gap-20 align-items-center justify-content-between flex-wrap">
                                            <h4 class="">03 Comments</h4>
                                            <div class="d-flex align-items-center gap-12">
                                                <div class="text-caption-1">Sort by:</div>
                                                <div class="tf-dropdown-sort" data-bs-toggle="dropdown">
                                                    <div class="btn-select">
                                                        <span class="text-sort-value">Most Recent</span>
                                                        <span class="icon icon-arrow-down"></span>
                                                    </div>
                                                    <div class="dropdown-menu">
                                                        <div class="select-item active">
                                                            <span class="text-value-item">Most Recent</span>
                                                        </div>
                                                        <div class="select-item">
                                                            <span class="text-value-item">Oldest</span>
                                                        </div>
                                                        <div class="select-item">
                                                            <span class="text-value-item">Most Popular</span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="reply-comment-wrap">
                                            <div class="reply-comment-item">
                                                <div class="user">
                                                    <div class="image">
                                                        <img src="{{ asset('frontend') }}/images/avatar/user-default.jpg"
                                                            alt="">
                                                    </div>
                                                    <div>
                                                        <h6>
                                                            <a href="#" class="link">Superb quality apparel that
                                                                exceeds expectations</a>
                                                        </h6>
                                                        <div class="day text-secondary-2 text-caption-1">1 days ago
                                                            &nbsp;&nbsp;&nbsp;-</div>
                                                    </div>
                                                </div>
                                                <p class="text-secondary">Great theme - we were looking for a theme with
                                                    lots of built in features and flexibility and this was perfect. We
                                                    expected to need to employ a developer to add a few finishing touches.
                                                    But we actually managed to do everything ourselves. We did have one
                                                    small query and the support given was swift and helpful.</p>
                                            </div>
                                            <div class="reply-comment-item type-reply">
                                                <div class="user">
                                                    <div class="image">
                                                        <img src="{{ asset('frontend') }}/images/avatar/user-modave.jpg"
                                                            alt="">
                                                    </div>
                                                    <div>
                                                        <h6>
                                                            <a href="#" class="link">Reply from Modave</a>
                                                        </h6>
                                                        <div class="day text-secondary-2 text-caption-1">1 days ago
                                                            &nbsp;&nbsp;&nbsp;-</div>
                                                    </div>
                                                </div>
                                                <p class="text-secondary">We love to hear it! Part of what we love most
                                                    about Modave is how much it empowers store owners like yourself to build
                                                    a beautiful website without having to hire a developer :) Thank you for
                                                    this fantastic review!</p>
                                            </div>
                                            <div class="reply-comment-item">
                                                <div class="user">
                                                    <div class="image">
                                                        <img src="{{ asset('frontend') }}/images/avatar/user-default.jpg"
                                                            alt="">
                                                    </div>
                                                    <div>
                                                        <h6>
                                                            <a href="#" class="link">Superb quality apparel that
                                                                exceeds expectations</a>
                                                        </h6>
                                                        <div class="day text-secondary-2 text-caption-1">1 days ago
                                                            &nbsp;&nbsp;&nbsp;-</div>
                                                    </div>
                                                </div>
                                                <p class="text-secondary">Great theme - we were looking for a theme with
                                                    lots of built in features and flexibility and this was perfect. We
                                                    expected to need to employ a developer to add a few finishing touches.
                                                    But we actually managed to do everything ourselves. We did have one
                                                    small query and the support given was swift and helpful.</p>
                                            </div>
                                        </div>
                                    </div>
                                    <form class="form-write-review write-review-wrap">
                                        <div class="heading">
                                            <h4>Write a review:</h4>
                                            <div class="list-rating-check">
                                                <input type="radio" id="star5" name="rate" value="5">
                                                <label for="star5" title="text"></label>
                                                <input type="radio" id="star4" name="rate" value="4">
                                                <label for="star4" title="text"></label>
                                                <input type="radio" id="star3" name="rate" value="3">
                                                <label for="star3" title="text"></label>
                                                <input type="radio" id="star2" name="rate" value="2">
                                                <label for="star2" title="text"></label>
                                                <input type="radio" id="star1" name="rate" value="1">
                                                <label for="star1" title="text"></label>
                                            </div>
                                        </div>
                                        <div class="mb_32">
                                            <div class="mb_8">Review Title</div>
                                            <fieldset class="mb_20">
                                                <input class="" type="text"
                                                    placeholder="Give your review a title" name="text" tabindex="2"
                                                    value="" aria-required="true" required="">
                                            </fieldset>
                                            <div class="mb_8">Review</div>
                                            <fieldset class="d-flex mb_20">
                                                <textarea class="" rows="4" placeholder="Write your comment here" tabindex="2" aria-required="true"
                                                    required=""></textarea>
                                            </fieldset>
                                            <div class="cols mb_20">
                                                <fieldset class="">
                                                    <input class="" type="text" placeholder="You Name (Public)"
                                                        name="text" tabindex="2" value=""
                                                        aria-required="true" required="">
                                                </fieldset>
                                                <fieldset class="">
                                                    <input class="" type="email"
                                                        placeholder="Your email (private)" name="email" tabindex="2"
                                                        value="" aria-required="true" required="">
                                                </fieldset>
                                            </div>
                                            <div class="d-flex align-items-center check-save">
                                                <input type="checkbox" name="availability" class="tf-check"
                                                    id="check1">
                                                <label class="text-secondary text-caption-1" for="check1">Save my name,
                                                    email, and website in this browser for the next time I comment.</label>
                                            </div>
                                        </div>
                                        <div class="button-submit">
                                            <button class="text-btn-uppercase" type="submit">Submit Reviews</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                            <div class="widget-content-inner">
                                <div class="tab-shipping">
                                    <div class="w-100">
                                        <div class="text-btn-uppercase mb_12">We've got your back</div>
                                        <p class="mb_12">One delivery fee to most locations (check our Orders & Delivery
                                            page)</p>
                                        <p class="">Free returns within 14 days (excludes final sale and
                                            made-to-order items, face masks and certain products containing hazardous or
                                            flammable materials, such as fragrances and aerosols)</p>
                                    </div>
                                    <div class="w-100">
                                        <div class="text-btn-uppercase mb_12">Import duties information</div>
                                        <p>Let us handle the legwork. Delivery duties are included in the item price when
                                            shipping to all EU countries (excluding the Canary Islands), plus The United
                                            Kingdom, USA, Canada, China Mainland, Australia, New Zealand, Puerto Rico,
                                            Switzerland, Singapore, Republic Of Korea, Kuwait, Mexico, Qatar, India, Norway,
                                            Saudi Arabia, Taiwan Region, Thailand, U.A.E., Japan, Brazil, Isle of Man, San
                                            Marino, Colombia, Chile, Argentina, Egypt, Lebanon, Hong Kong SAR, Bahrain and
                                            Turkey. All import duties are included in your order – the price you see is the
                                            price you pay.</p>
                                    </div>
                                    <div class="w-100">
                                        <div class="text-btn-uppercase mb_12">Estimated delivery</div>
                                        <p class="mb_6 font-2">Express: May 10 - May 17</p>
                                        <p class="font-2">Sending from USA</p>
                                    </div>
                                    <div class="w-100">
                                        <div class="text-btn-uppercase mb_12">Need more information?</div>
                                        <div>
                                            <a href="#"
                                                class="link text-secondary text-decoration-underline mb_6 font-2">Orders &
                                                delivery</a>
                                        </div>
                                        <div>
                                            <a href="#"
                                                class="link text-secondary text-decoration-underline mb_6 font-2">Returns &
                                                refunds</a>
                                        </div>
                                        <div>
                                            <a href="#"
                                                class="link text-secondary text-decoration-underline font-2">Duties &
                                                taxes</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="widget-content-inner">
                                <div class="tab-policies">
                                    <div class="text-btn-uppercase mb_12">Return Policies</div>
                                    <p class="mb_12 text-secondary">At Modave, we stand behind the quality of our products.
                                        If you're not completely satisfied with your purchase, we offer hassle-free returns
                                        within 30 days of delivery.</p>
                                    <div class="text-btn-uppercase mb_12">Easy Exchanges or Refunds</div>
                                    <ul class="list-text type-disc mb_12 gap-6">
                                        <li class="text-secondary font-2">Exchange your item for a different size, color,
                                            or style, or receive a full refund.</li>
                                        <li class="text-secondary font-2">All returned items must be unworn, in their
                                            original packaging, and with tags attached.</li>
                                    </ul>
                                    <div class="text-btn-uppercase mb_12">Simple Process</div>
                                    <ul class="list-text type-number">
                                        <li class="text-secondary font-2">Initiate your return online or contact our
                                            customer service team for assistance.</li>
                                        <li class="text-secondary font-2">Pack your item securely and include the original
                                            packing slip.</li>
                                        <li class="text-secondary font-2">Ship your return back to us using our prepaid
                                            shipping label.</li>
                                        <li class="text-secondary font-2">Once received, your refund will be processed
                                            promptly.</li>
                                    </ul>
                                    <p class="text-secondary font-2">For any questions or concerns regarding returns, don't
                                        hesitate to reach out to our dedicated customer service team. Your satisfaction is
                                        our priority.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- /Product_Description_Tabs -->

    <!-- Ralated Products -->
    <section class="flat-spacing">
        <div class="container flat-animate-tab">
            <ul class="tab-product justify-content-sm-center wow fadeInUp" data-wow-delay="0s" role="tablist">
                <li class="nav-tab-item" role="presentation">
                    <a href="#ralatedProducts" class="active" data-bs-toggle="tab">Ralated Products</a>
                </li>
                <li class="nav-tab-item" role="presentation">
                    <a href="#recentlyViewed" data-bs-toggle="tab">Recently Viewed</a>
                </li>
            </ul>
            <div class="tab-content">
                <div class="tab-pane active show" id="ralatedProducts" role="tabpanel">
                    <div dir="ltr" class="swiper tf-sw-latest" data-preview="4" data-tablet="3" data-mobile="2"
                        data-space-lg="30" data-space-md="30" data-space="15" data-pagination="1"
                        data-pagination-md="1" data-pagination-lg="1">
                        <div class="swiper-wrapper">
                            <div class="swiper-slide">
                                <div class="card-product">
                                    <div class="card-product-wrapper">
                                        <a href="product-detail.html" class="product-img">
                                            <img class="lazyload img-product"
                                                data-src="{{ asset('frontend') }}/images/products/womens/women-19.jpg"
                                                src="{{ asset('frontend') }}/images/products/womens/women-19.jpg"
                                                alt="image-product">
                                            <img class="lazyload img-hover"
                                                data-src="{{ asset('frontend') }}/images/products/womens/women-20.jpg"
                                                src="{{ asset('frontend') }}/images/products/womens/women-20.jpg"
                                                alt="image-product">
                                        </a>
                                        <div class="list-product-btn">
                                            <a href="javascript:void(0);" class="box-icon wishlist btn-icon-action">
                                                <span class="icon icon-heart"></span>
                                                <span class="tooltip">Wishlist</span>
                                            </a>
                                            <a href="#compare" data-bs-toggle="offcanvas" aria-controls="compare"
                                                class="box-icon compare btn-icon-action">
                                                <span class="icon icon-gitDiff"></span>
                                                <span class="tooltip">Compare</span>
                                            </a>
                                            <a href="#quickView" data-bs-toggle="modal"
                                                class="box-icon quickview tf-btn-loading">
                                                <span class="icon icon-eye"></span>
                                                <span class="tooltip">Quick View</span>
                                            </a>
                                        </div>
                                        <div class="list-btn-main">
                                            <a href="#shoppingCart" data-bs-toggle="modal" class="btn-main-product">Add
                                                To cart</a>
                                        </div>
                                    </div>
                                    <div class="card-product-info">
                                        <a href="product-detail.html" class="title link">V-neck cotton T-shirt</a>
                                        <span class="price">$59.99</span>

                                    </div>
                                </div>
                            </div>

                        </div>
                        <div class="sw-pagination-latest sw-dots type-circle justify-content-center"></div>
                    </div>
                </div>
                <div class="tab-pane" id="recentlyViewed" role="tabpanel">
                    <div dir="ltr" class="swiper tf-sw-recent" data-preview="4" data-tablet="3" data-mobile="2"
                        data-space-lg="30" data-space-md="30" data-space="15" data-pagination="1"
                        data-pagination-md="1" data-pagination-lg="1">
                        <div class="swiper-wrapper">
                            <div class="swiper-slide">
                                <div class="card-product">
                                    <div class="card-product-wrapper">
                                        <a href="product-detail.html" class="product-img">
                                            <img class="lazyload img-product"
                                                data-src="{{ asset('frontend') }}/images/products/womens/women-19.jpg"
                                                src="{{ asset('frontend') }}/images/products/womens/women-19.jpg"
                                                alt="image-product">
                                            <img class="lazyload img-hover"
                                                data-src="{{ asset('frontend') }}/images/products/womens/women-20.jpg"
                                                src="{{ asset('frontend') }}/images/products/womens/women-20.jpg"
                                                alt="image-product">
                                        </a>
                                        <div class="list-product-btn">
                                            <a href="javascript:void(0);" class="box-icon wishlist btn-icon-action">
                                                <span class="icon icon-heart"></span>
                                                <span class="tooltip">Wishlist</span>
                                            </a>
                                            <a href="#compare" data-bs-toggle="offcanvas" aria-controls="compare"
                                                class="box-icon compare btn-icon-action">
                                                <span class="icon icon-gitDiff"></span>
                                                <span class="tooltip">Compare</span>
                                            </a>
                                            <a href="#quickView" data-bs-toggle="modal"
                                                class="box-icon quickview tf-btn-loading">
                                                <span class="icon icon-eye"></span>
                                                <span class="tooltip">Quick View</span>
                                            </a>
                                        </div>
                                        <div class="list-btn-main">
                                            <a href="#shoppingCart" data-bs-toggle="modal" class="btn-main-product">Add
                                                To cart</a>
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
            </div>

        </div>
    </section>
    <!-- /Ralated Products -->





    <!-- modal ask_question -->
    <div class="modal modalCentered fade tf-product-modal modal-part-content" id="ask_question">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="header">
                    <div class="demo-title">Ask a question</div>
                    <span class="icon-close icon-close-popup" data-bs-dismiss="modal"></span>
                </div>
                <div class="overflow-y-auto">
                    <form id="askQuestion">
                        @csrf
                        <fieldset class="">
                            <label>Name *</label>
                            <input type="text" name="name">
                        </fieldset>
                        <fieldset class="">
                            <label>Email *</label>
                            <input type="email" name="email">
                        </fieldset>
                        <fieldset class="">
                            <label>Message</label>
                            <textarea name="message" rows="4"></textarea>
                        </fieldset>
                        <button type="submit" class="btn-style-2 w-100"><span class="text">Send</span></button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- /modal ask_question -->

    <!-- modal delivery_return -->
    <div class="modal modalCentered fade tf-product-modal modal-part-content" id="delivery_return">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="header">
                    <div class="demo-title">Shipping & Delivery</div>
                    <span class="icon-close icon-close-popup" data-bs-dismiss="modal"></span>
                </div>
                <div class="overflow-y-auto">
                    <div class="tf-product-popup-delivery">
                        <div class="title">Delivery</div>
                        <p class="text-paragraph">All orders shipped with UPS Express.</p>
                        <p class="text-paragraph">Always free shipping for orders over US $250.</p>
                        <p class="text-paragraph">All orders are shipped with a UPS tracking number.</p>
                    </div>
                    <div class="tf-product-popup-delivery">
                        <div class="title">Returns</div>
                        <p class="text-paragraph">Items returned within 14 days of their original shipment date in same
                            as new condition will be eligible for a full refund or store credit.</p>
                        <p class="text-paragraph">Refunds will be charged back to the original form of payment used for
                            purchase.</p>
                        <p class="text-paragraph">Customer is responsible for shipping charges when making returns and
                            shipping/handling fees of original purchase is non-refundable.</p>
                        <p class="text-paragraph">All sale items are final purchases.</p>
                    </div>
                    <div class="tf-product-popup-delivery">
                        <div class="title">Help</div>
                        <p class="text-paragraph">Give us a shout if you have any other questions and/or concerns.</p>
                        <p class="text-paragraph">Email: <a href="mailto:contact@domain.com"><span
                                    class="__cf_email__">contact@domain.com</span></a></p>
                        <p class="text-paragraph mb-0">Phone: +1 (23) 456 789</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- /modal delivery_return -->

    <!-- modal share social -->
    <div class="modal modalCentered fade tf-product-modal modal-part-content" id="share_social">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="header">
                    <div class="demo-title">Share</div>
                    <span class="icon-close icon-close-popup" data-bs-dismiss="modal"></span>
                </div>
                <div class="overflow-y-auto">
                    <ul class="tf-social-icon d-flex gap-10">
                        <li><a href="#" class="box-icon social-facebook bg_line"><i
                                    class="icon icon-fb"></i></a></li>
                        <li><a href="#" class="box-icon social-twiter bg_line"><i class="icon icon-x"></i></a>
                        </li>
                        <li><a href="#" class="box-icon social-instagram bg_line"><i
                                    class="icon icon-instagram"></i></a></li>
                        <li><a href="#" class="box-icon social-tiktok bg_line"><i
                                    class="icon icon-tiktok"></i></a></li>
                        <li><a href="#" class="box-icon social-pinterest bg_line"><i
                                    class="icon icon-pinterest"></i></a></li>
                    </ul>
                    <form class="form-share" method="post" accept-charset="utf-8">
                        <fieldset>
                            <input type="text" value="https://themesflat.co/html/modave/" tabindex="0"
                                aria-required="true">
                        </fieldset>
                        <div class="button-submit">
                            <button class="tf-btn radius-4 btn-fill" type="button"><span
                                    class="text">Copy</span></button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- /modal share social -->


@endsection
@section('custom-js')
    <script type="module" src="{{ 'frontend' }}js/model-viewer.min.js"></script>
    <script type="module" src="{{ 'frontend' }}js/zoom.js"></script>
    <script>
        $('#askQuestion').on("submit", function(e) {
            e.preventDefault();
            const form = $(this);
            const submitButton = form.find('button[type="submit"]');

            ajaxCall('{{ route('store') }}', form.serialize(), function(response) {
                if (response.success) {
                    redirectTo('{{ route('product.details') }}');
                }
            }, submitButton);
        });
    </script>
@endsection
