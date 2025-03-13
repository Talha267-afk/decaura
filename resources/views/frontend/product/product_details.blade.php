@extends('frontend.layout.layout')
@section('title', 'Product Details')
@section('custom-css')
    <link rel="stylesheet" href="{{ 'frontend' }}/css/photoswipe.css">
    {{-- <link rel="stylesheet" href="{{ 'frontend' }}/css/drift-basic.min.css"> --}}
@endsection
@section('body')
    <style>
        .wishlist-btn .icon-heart {
            color: rgb(141, 33, 33);
            transition: color 0.3s ease;
        }

        .wishlist-btn.selected .icon-heart {
            color: red;
        }
    </style>



    <!-- /breadcrumb -->

    <!-- tf-add-cart-success -->
    {{-- <div class="tf-add-cart-success">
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
    </div> --}}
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
                                                    data-src="{{ asset('storage/' . $productInfo->image_1 ?? '') }}"
                                                    src="{{ asset('storage/' . $productInfo->image_1 ?? '') }}"
                                                    alt="">
                                            </div>
                                        </div>
                                        <div class="swiper-slide stagger-item" data-color="gray">
                                            <div class="item">
                                                <img class="lazyload"
                                                    data-src=" {{ asset('storage/' . $productInfo->image_2 ?? '') }} "
                                                    src="{{ asset('storage/' . $productInfo->image_2 ?? '') }}"
                                                    alt="">
                                            </div>
                                        </div>

                                        @if ($productInfo->image_3)
                                            <div class="swiper-slide stagger-item" data-color="gray">
                                                <div class="item">
                                                    <img class="lazyload"
                                                        data-src="{{ asset('storage/' . $productInfo->image_3) }}"
                                                        src="{{ asset('storage/' . $productInfo->image_3) }}"
                                                        alt="">
                                                </div>
                                            </div>
                                        @else
                                        @endif
                                        @if ($productInfo->image_4)
                                            <div class="swiper-slide stagger-item" data-color="gray">
                                                <div class="item">
                                                    <img class="lazyload"
                                                        data-src="{{ asset('storage/' . $productInfo->image_4) }}"
                                                        src="{{ asset('storage/' . $productInfo->image_4) }}"
                                                        alt="">
                                                </div>
                                            </div>
                                        @else
                                        @endif
                                    </div>
                                </div>

                                <div dir="ltr" class="swiper tf-product-media-main" id="gallery-swiper-started">
                                    <div class="swiper-wrapper">
                                        <div class="swiper-slide" data-color="gray">
                                            <a href="{{ asset('storage/' . $productInfo->image_1) }}" target="_blank"
                                                class="item" data-pswp-width="600px" data-pswp-height="800px">
                                                <img class="tf-image-zoom lazyload"
                                                    data-zoom="{{ asset('storage/' . $productInfo->image_1) }}"
                                                    data-src="{{ asset('storage/' . $productInfo->image_1) }}"
                                                    src="{{ asset('storage/' . $productInfo->image_1) }}" alt="">
                                            </a>
                                        </div>
                                        <div class="swiper-slide" data-color="gray">
                                            <a href="{{ asset('storage/' . $productInfo->image_2) }}" target="_blank"
                                                class="item" data-pswp-width="600px" data-pswp-height="800px">
                                                <img class="tf-image-zoom lazyload"
                                                    data-zoom="{{ asset('storage/' . $productInfo->image_2) }}"
                                                    data-src="{{ asset('storage/' . $productInfo->image_2) }}"
                                                    src="{{ asset('storage/' . $productInfo->image_2) }}" alt="">
                                            </a>
                                        </div>
                                        <div class="swiper-slide" data-color="gray">
                                            <a href="{{ asset('storage/' . $productInfo->image_3) }}" target="_blank"
                                                class="item" data-pswp-width="600px" data-pswp-height="800px">
                                                <img class="tf-image-zoom lazyload"
                                                    data-zoom="{{ asset('storage/' . $productInfo->image_3) }}"
                                                    data-src="{{ asset('storage/' . $productInfo->image_3) }}"
                                                    src="{{ asset('storage/' . $productInfo->image_3) }}" alt="">
                                            </a>
                                        </div>
                                        <div class="swiper-slide" data-color="gray">
                                            <a href="{{ asset('storage/' . $productInfo->image_4) }}" target="_blank"
                                                class="item" data-pswp-width="600px" data-pswp-height="800px">
                                                <img class="tf-image-zoom lazyload"
                                                    data-zoom="{{ asset('storage/' . $productInfo->image_4) }}"
                                                    data-src="{{ asset('storage/' . $productInfo->image_4) }}"
                                                    src="{{ asset('storage/' . $productInfo->image_4) }}" alt="">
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
                                        <div class="text text-btn-uppercase">{{ $productInfo->category->category ?? '' }}
                                        </div>
                                        <h3 class="name">{{ $productInfo->name ?? '' }}</h3>
                                        <div class="sub">
                                            <div class="tf-product-info-rate">
                                                @for ($i = 1; $i <= floor($productInfo->stars); $i++)
                                                    <img src="{{ asset('frontend') }}/images/stars/star.png"
                                                        style="height: 35px" class="img-fluid">
                                                @endfor

                                                @if ($productInfo->stars - floor($productInfo->stars) == 0.5)
                                                    <img style="height: 35px"
                                                        src="{{ asset('frontend') }}/images/stars/half-star.png"
                                                        class="img-fluid">
                                                @endif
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
                                            @php
                                                $newPrice = json_decode($productInfo->new_price, true);
                                                $price = json_decode($productInfo->price, true);
                                                $secondValue = collect($price)->first();
                                                $size = json_decode($productInfo->size, true);
                                                $newSize = collect($size)->first();

                                            @endphp

                                            @if ($productInfo->sale)
                                                <h5 class="price-on-sale font-2">Rs.<span
                                                        id="dynamic-price">{{ $newPrice[0] }}</span></h5>
                                            @else
                                                <h5 class="price-on-sale font-2">Rs.{{ $secondValue }}</h5>
                                            @endif
                                            @if ($productInfo->sale)
                                                <h5 class="compare-at-price font-2">Rs.{{ $secondValue }}</h5>
                                            @else
                                            @endif
                                            <div class="badges-on-sale text-btn-uppercase">
                                                @if ($productInfo->sale)
                                                    -{{ $productInfo->sale }}%
                                                @else
                                                @endif
                                            </div>

                                        </div>
                                        <div class="tf-product-info-liveview">
                                            <i class="icon icon-eye"></i>
                                            <p class="text-caption-1"><span class="liveview-count">28</span> people are
                                                viewing this right now</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="tf-product-info-choose-option">

                                    <div class="variant-picker-item">
                                        <div class="d-flex justify-content-between mb_12">
                                            <div class="variant-picker-label">
                                                Size:<span
                                                    class="text-title variant-picker-label-value">{{ $newSize }}</span>
                                            </div>
                                            <a href="#size-guide" data-bs-toggle="modal"
                                                class="size-guide text-title link">Size Guide</a>
                                        </div>
                                        <div class="variant-picker-values gap12">


                                            @foreach ($sizes as $index => $size)
                                                @php
                                                    $sizeId = 'size-' . $index;
                                                @endphp
                                                <input type="radio" name="size1" id="{{ $sizeId }}"
                                                    value="{{ $size->size }}">
                                                <label class="style-text size-btn" for="{{ $sizeId }}"
                                                    data-value="{{ $size->size }}"
                                                    data-price="{{ $newPrice[$index] }}">
                                                    <span class="text-title">{{ $size->size }}</span>
                                                </label>
                                            @endforeach
                                            <input type="hidden" id="selectedPrice" name="selected_price"
                                                value="">




                                        </div>

                                    </div>

                                    <div class="tf-product-info-quantity">
                                        <div class="title mb_12">Quantity:</div>
                                        <div class="wg-quantity">
                                            <span class="btn-quantity btn-decrease">-</span>
                                            <input class="quantity-product" type="text" name="quantity"
                                                value="1">
                                            <span class="btn-quantity btn-increase">+</span>
                                        </div>
                                    </div>
                                    <div>
                                        <div class="tf-product-info-by-btn mb_10">
                                            @if ($productInfo->availaiblity == 'Instock')
                                                <a href="#" data-bs-toggle="modal"
                                                    class="btn-style-2 flex-grow-1 text-btn-uppercase fw-6 btn-add-to-cart cart-btn"
                                                    data-product-id="{{ $productInfo->id }}" data-size=""
                                                    data-price="">
                                                    <span>
                                                        {{ collect(session('cart', []))->contains(fn($item) => $item['product_id'] == $productInfo->id) ? 'Remove from Cart' : 'Add to Cart' }}
                                                    </span>
                                                    <span class="tf-qty-price total-price"></span>
                                                </a>
                                            @elseif ($productInfo->availaiblity == 'Outstock')
                                                <a href="#shoppingCart"
                                                    class="btn-style-2 flex-grow-1 text-btn-uppercase fw-6 btn-add-to-cart"><span>Out
                                                        of Stock</span>
                                                </a>
                                            @endif



                                            @if (Auth::check())
                                                <a href="javascript:void(0);"
                                                    class="box-icon hover-tooltip text-caption-2  btn-icon-action wishlist-btn {{ $productInfo->isInWishlist() ? 'selected' : '' }}"
                                                    data-product-id="{{ $productInfo->id }}">
                                                    <span class="icon icon-heart"></span>
                                                    <span class="tooltip text-caption-2">Wishlist</span>
                                                </a>
                                            @endif
                                        </div>
                                        @if ($productInfo->availaiblity == 'Instock')
                                            <a class="btn-style-3 text-btn-uppercase buyItNow"
                                                data-product-id="{{ $productInfo->id }}" data-size=""
                                                data-price="">Buy it now</a>
                                        @else
                                        @endif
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
                                            <p class="text-caption-1">Estimated
                                                Delivery:&nbsp;&nbsp;<span>{{ $productInfo->days }}
                                                    days</p>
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
                                            <p class="text-caption-1 text-1">{{ $productInfo->availaiblity }}</p>
                                        </li>
                                        <li>
                                            <p class="text-caption-1">Category:</p>
                                            <p class="text-caption-1"><a
                                                    href="{{ route('product.shop', $productInfo->category->slug) }}"
                                                    class="text-1 link">{{ $productInfo->category->category }}</a>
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

    </section>
    <!-- /Product_Main -->

    <!-- Product_Description_Tabs -->
    <section class="">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="widget-tabs style-1">
                        <ul class="widget-menu-tab">
                            <li class="item-title ">
                                <span class="inner">Description</span>
                            </li>
                            <li class="item-title active">
                                <span class="inner">Customer Reviews</span>
                            </li>

                        </ul>
                        <div class="widget-content-tab">
                            <div class="widget-content-inner ">
                                <div class="tab-description">
                                    <div class="right">
                                        <div class="letter-1 text-btn-uppercase mb_12">{{ $productInfo->name }}</div>
                                        <p class="mb_12 text-secondary">{{ $productInfo->description }}.</p>

                                    </div>

                                </div>
                            </div>
                            <div class="widget-content-inner active">
                                <div class="tab-reviews write-cancel-review-wrap">
                                    <div class="tab-reviews-heading">
                                        <div class="top">
                                            <div class="text-center">
                                                <div class="number title-display">{{ number_format($averageRating, 1) }}
                                                </div>
                                                <div class="list-star">
                                                    @for ($i = 1; $i <= 5; $i++)
                                                        <i
                                                            class="icon icon-star {{ $i <= $averageRating ? 'filled' : '' }}"></i>
                                                    @endfor
                                                </div>
                                                <p>({{ $totalRatings }} Ratings)</p>
                                            </div>
                                            <div class="rating-score">
                                                @foreach ($ratingsCount as $star => $count)
                                                    <div class="item">
                                                        <div class="number-1 text-caption-1">{{ $star }}</div>
                                                        <i class="icon icon-star"></i>
                                                        <div class="line-bg">
                                                            <div style="width: {{ $ratingsPercentage[$star] }}%;"></div>
                                                        </div>
                                                        <div class="number-2 text-caption-1">{{ $count }}</div>
                                                    </div>
                                                @endforeach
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
                                            <h4 class="">{{ $comments }} Comments</h4>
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
                                            @foreach ($productReviews as $productReview)
                                                <div class="reply-comment-item">
                                                    <div class="user">
                                                        <div class="image">
                                                            <img src="{{ asset('frontend') }}/images/avatar/user-default.jpg"
                                                                alt="">
                                                        </div>
                                                        <div>
                                                            <h6>
                                                                <a href="#"
                                                                    class="link">{{ $productReview->title }}</a>
                                                            </h6>
                                                            <div class="day text-secondary-2 text-caption-1">1 days ago
                                                                &nbsp;&nbsp;&nbsp;-</div>
                                                        </div>
                                                    </div>
                                                    <p class="text-secondary">{{ $productReview->description }}</p>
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
                                                        about Modave is how much it empowers store owners like yourself to
                                                        build
                                                        a beautiful website without having to hire a developer :) Thank you
                                                        for
                                                        this fantastic review!</p>
                                                </div>
                                            @endforeach


                                        </div>
                                    </div>
                                    <form class="form-write-review write-review-wrap" id="customerReview">
                                        @csrf
                                        <div class="heading">
                                            <h4>Write a review:</h4>
                                            <input type="hidden" name="stars" value="1">

                                            <div class="list-rating-check">
                                                <input type="radio" id="star5" name="stars" value="5">
                                                <label for="star5" title="5 stars"></label>

                                                <input type="radio" id="star4" name="stars" value="4">
                                                <label for="star4" title="4 stars"></label>

                                                <input type="radio" id="star3" name="stars" value="3">
                                                <label for="star3" title="3 stars"></label>

                                                <input type="radio" id="star2" name="stars" value="2">
                                                <label for="star2" title="2 stars"></label>

                                                <input type="radio" id="star1" name="stars" value="1">
                                                <label for="star1" title="1 star"></label>
                                            </div>
                                        </div>
                                        <div class="mb_32">
                                            <div class="mb_8">Review Title</div>
                                            <fieldset class="mb_20">
                                                <input class="" type="text"
                                                    placeholder="Give your review a title" name="title" tabindex="2"
                                                    value="" aria-required="true">
                                            </fieldset>
                                            <div class="mb_8">Review</div>
                                            <fieldset class="d-flex mb_20">
                                                <textarea name="description" class="" rows="4" placeholder="Write your comment here" tabindex="2"
                                                    aria-required="true"></textarea>
                                            </fieldset>
                                            <div class="cols mb_20">
                                                <fieldset class="">
                                                    <input name="name" class="" type="text"
                                                        placeholder="You Name (Public)" name="text" tabindex="2"
                                                        value="" aria-required="true">
                                                </fieldset>
                                                <fieldset class="">
                                                    <input class="" name="email" type="email"
                                                        placeholder="Your email (private)" name="email" tabindex="2"
                                                        value="" aria-required="true">
                                                </fieldset>
                                            </div>
                                        </div>
                                        <div class="button-submit">
                                            <button class="text-btn-uppercase" type="submit">Submit Review</button>
                                        </div>
                                    </form>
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
                        <li><a href="#" class="box-icon social-facebook bg_line"><i class="icon icon-fb"></i></a>
                        </li>
                        <li><a href="#" class="box-icon social-twiter bg_line"><i class="icon icon-x"></i></a>
                        </li>
                        <li><a href="#" class="box-icon social-instagram bg_line"><i
                                    class="icon icon-instagram"></i></a></li>
                        <li><a href="#" class="box-icon social-tiktok bg_line"><i class="icon icon-tiktok"></i></a>
                        </li>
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
    <script type="module" src="{{ asset('frontend') }}/js/model-viewer.min.js"></script>
    <script>
        $(document).ready(function() {
            $('.size-btn').click(function() {
                var newPrice = $(this).data('price');
                $('#dynamic-price').text(newPrice);
            });
        });
    </script>

    <script>
        //ask question ajax
        $('#askQuestion').on("submit", function(e) {
            e.preventDefault();
            const form = $(this);
            const submitButton = form.find('button[type="submit"]');

            ajaxCall('{{ route('store') }}', form.serialize(), function(response) {
                if (response.success) {
                    redirectTo('{{ route('product.details', $productInfo->slug) }}');

                }
            }, submitButton);
        });

        //customer review ajax
        $('#customerReview').on("submit", function(e) {
            e.preventDefault();
            const form = $(this);
            const submitButton = form.find('button[type="submit"]');

            ajaxCall('{{ route('product.review', $productInfo->id) }}', form.serialize(), function(response) {
                if (response.success) {
                    form[0].reset();
                }
            }, submitButton);
        });


        $(document).ready(function() {
            $(".buyItNow").on("click", function() {
                let button = $(this);
                let productId = button.data("product-id");

                let selectedSize = $("input[name='size1']:checked").val();
                let quantity = $("input[name='quantity']").val();
                let selectedPrice = $(".buyItNow").attr("data-price");

                if (!selectedSize) {
                    $.growl.warning({
                        message: "Please select a size!"
                    });
                    return;
                }

                $.ajax({
                    url: "{{ route('cart') }}",
                    type: "POST",
                    data: {
                        product_id: productId,
                        size: selectedSize,
                        quantity: quantity,
                        price: selectedPrice,
                        _token: "{{ csrf_token() }}"
                    },
                    success: function(response) {
                        redirectTo('{{ route('shoppingCart') }}')
                    },
                    error: function() {
                        $.growl.error({
                            message: "Something went wrong!"
                        });
                    }
                });
            });
        });
        //         $(document).ready(function() {
        //     $(".buyItNow, .cart-btn").on("click", function(event) {
        //         event.preventDefault(); // Prevent default anchor behavior

        //         let button = $(this);
        //         let productId = button.data("product-id");

        //         // Buy It Now functionality
        //         if (button.hasClass("buyItNow")) {
        //             let selectedSize = $("input[name='size1']:checked").val();
        //             let quantity = $("input[name='quantity']").val();
        //             let selectedPrice = $(".buyItNow").attr("data-price");

        //             if (!selectedSize) {
        //                 $.growl.warning({ message: "Please select a size!" });
        //                 return;
        //             }

        //             $.ajax({
        //                 url: "{{ route('cart') }}",
        //                 type: "POST",
        //                 data: {
        //                     product_id: productId,
        //                     size: selectedSize,
        //                     quantity: quantity,
        //                     price: selectedPrice, // Now storing price
        //                     _token: "{{ csrf_token() }}"
        //                 },
        //                 success: function(response) {
        //                     window.location.href = "{{ route('shoppingCart') }}"; // Redirect to shopping cart
        //                 },
        //                 error: function() {
        //                     $.growl.error({ message: "Something went wrong!" });
        //                 }
        //             });
        //         }

        //         // Add to Cart / Remove from Cart functionality
        //         else if (button.hasClass("cart-btn")) {
        //             let isRemoveAction = button.hasClass("remove");

        //             let selectedSize = isRemoveAction ? button.data("product-size") : $("input[name='size1']:checked").val();
        //             let quantity = isRemoveAction ? 1 : $("input[name='quantity']").val();
        //             let selectedPrice = button.attr('data-price');

        //             if (!selectedSize && !isRemoveAction) {
        //                 $.growl.warning({ message: "Please select a size!" });
        //                 return;
        //             }

        //             $.ajax({
        //                 url: "{{ route('cart') }}",
        //                 type: "POST",
        //                 data: {
        //                     product_id: productId,
        //                     size: selectedSize,
        //                     quantity: quantity,
        //                     price: selectedPrice,
        //                     _token: "{{ csrf_token() }}"
        //                 },
        //                 success: function(response) {
        //                     if (response.success === 'true') {
        //                         $.growl.notice({ message: "Added to Cart!" });
        //                     } else if (response.success === 'false') {
        //                         $.growl.warning({ message: "Removed from Cart!" });
        //                         button.closest(".cart-item").remove();
        //                     }
        //                 },
        //                 error: function() {
        //                     $.growl.error({ message: "Something went wrong!" });
        //                 }
        //             });
        //         }
        //     });
        // });




        $(document).ready(function() {
            $(".size-btn").on("click", function() {
                let selectedPrice = $(this).data("price");

                // Update hidden input
                $("#selectedPrice").val(selectedPrice);

                // Update Add to Cart button
                $(".btn-add-to-cart").attr("data-price", selectedPrice);
                $(".btn-add-to-cart .total-price").text("Rs" + selectedPrice);

                // Update Buy It Now button
                $(".buyItNow").attr("data-price", selectedPrice);

            });
        });
    </script>
@endsection
