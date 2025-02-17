@extends('frontend.layout.layout')
@section('title' , 'Home')
@section('body')
<section class="tf-slideshow slider-default slider-effect-fade">
    <div dir="ltr" class="swiper tf-sw-slideshow" data-effect="fade" data-preview="1" data-tablet="1" data-mobile="1" data-centered="false" data-space="0" data-space-mb="0" data-loop="true" data-auto-play="true">
        <div class="swiper-wrapper">
           @foreach ($sliders as $slider)

           <div class="swiper-slide">

            <div class="wrap-slider">
                <img src="{{ asset('storage/' . $slider['image']) }} " alt="fashion-slideshow">
                <div class="box-content">
                    <div class="content-slider">
                        <div class="box-title-slider">
                            <p class="fade-item fade-item-1 subheading text-btn-uppercase text-white">{{$slider->title ?? ''}}</p>
                            <div class="fade-item fade-item-2 heading text-white title-display">{{$slider->description ?? ''}}</div>
                        </div>
                        <div class="fade-item fade-item-3 box-btn-slider">
                            <a href="shop-default-grid.html" class="tf-btn btn-fill btn-white"><span class="text">{{$slider->text ?? ''}}</span><i class="icon icon-arrowUpRight"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
           @endforeach
        </div>
    </div>
    <div class="wrap-pagination">
        <div class="container">
            <div class="sw-dots sw-pagination-slider type-circle white-circle justify-content-center"></div>
        </div>
    </div>
</section>
<!-- /Slider -->
<!-- collection -->
<section class="flat-spacing-2 pb_0">
    <div class="container">
        <div class="heading-section-2 wow fadeInUp">
            <h3>Categories you might like</h3>
            <a href="shop-collection.html" class="btn-line">View All Collection</a>
        </div>
        <div class="flat-collection-circle wow fadeInUp" data-wow-delay="0.1s">
            <div dir="ltr" class="swiper tf-sw-collection" data-preview="5" data-tablet="3" data-mobile="2" data-space-lg="20" data-space-md="20" data-space="15" data-pagination="1" data-pagination-md="1" data-pagination-lg="1">
                <div class="swiper-wrapper">
                    <!-- item 1 -->
                    <div class="swiper-slide">
                        <div class="collection-circle hover-img">
                            <a href="shop-collection.html" class="img-style">
                                <img class="lazyload" data-src="{{asset('frontend')}}/images/collections/collection-circle/cls-circle1.jpg" src="{{asset('frontend')}}/images/collections/collection-circle/cls-circle1.jpg" alt="collection-img">
                            </a>
                            <div class="collection-content text-center">
                                <div>
                                    <a href="shop-collection.html" class="cls-title">
                                        <h6 class="text">New in</h6>
                                        <i class="icon icon-arrowUpRight"></i>
                                    </a>
                                </div>
                                <div class="count text-secondary">12 items</div>
                            </div>
                        </div>
                    </div>
                    <!-- item 2 -->
                    <div class="swiper-slide">
                        <div class="collection-circle hover-img">
                            <a href="shop-collection.html" class="img-style">
                                <img class="lazyload" data-src="{{asset('frontend')}}/images/collections/collection-circle/cls-circle2.jpg" src="{{asset('frontend')}}/images/collections/collection-circle/cls-circle2.jpg" alt="collection-img">
                            </a>
                            <div class="collection-content text-center">
                                <div>
                                    <a href="shop-collection.html" class="cls-title">
                                        <h6 class="text">Promotion</h6>
                                        <i class="icon icon-arrowUpRight"></i>
                                    </a>
                                </div>
                                <div class="count text-secondary">12 items</div>
                            </div>
                        </div>
                    </div>
                    <!-- item 3 -->
                    <div class="swiper-slide">
                        <div class="collection-circle hover-img">
                            <a href="shop-collection.html" class="img-style">
                                <img class="lazyload" data-src="{{asset('frontend')}}/images/collections/collection-circle/cls-circle3.jpg" src="{{asset('frontend')}}/images/collections/collection-circle/cls-circle3.jpg" alt="collection-img">
                            </a>
                            <div class="collection-content text-center">
                                <div>
                                    <a href="shop-collection.html" class="cls-title">
                                        <h6 class="text">Clothing</h6>
                                        <i class="icon icon-arrowUpRight"></i>
                                    </a>
                                </div>
                                <div class="count text-secondary">12 items</div>
                            </div>
                        </div>
                    </div>
                    <!-- item 4 -->
                    <div class="swiper-slide">
                        <div class="collection-circle hover-img">
                            <a href="shop-collection.html" class="img-style">
                                <img class="lazyload" data-src="{{asset('frontend')}}/images/collections/collection-circle/cls-circle4.jpg" src="{{asset('frontend')}}/images/collections/collection-circle/cls-circle4.jpg" alt="collection-img">
                            </a>
                            <div class="collection-content text-center">
                                <div>
                                    <a href="shop-collection.html" class="cls-title">
                                        <h6 class="text">Shoes</h6>
                                        <i class="icon icon-arrowUpRight"></i>
                                    </a>
                                </div>
                                <div class="count text-secondary">12 items</div>
                            </div>
                        </div>
                    </div>
                    <!-- item 5 -->
                    <div class="swiper-slide">
                        <div class="collection-circle hover-img">
                            <a href="shop-collection.html" class="img-style">
                                <img class="lazyload" data-src="{{asset('frontend')}}/images/collections/collection-circle/cls-circle5.jpg" src="{{asset('frontend')}}/images/collections/collection-circle/cls-circle5.jpg" alt="collection-img">
                            </a>
                            <div class="collection-content text-center">
                                <div>
                                    <a href="shop-collection.html" class="cls-title">
                                        <h6 class="text">Bags</h6>
                                        <i class="icon icon-arrowUpRight"></i>
                                    </a>
                                </div>
                                <div class="count text-secondary">12 items</div>
                            </div>
                        </div>
                    </div>
                    <!-- item 6 -->
                    <div class="swiper-slide">
                        <div class="collection-circle hover-img">
                            <a href="shop-collection.html" class="img-style">
                                <img class="lazyload" data-src="{{asset('frontend')}}/images/collections/collection-circle/cls-circle1.jpg" src="{{asset('frontend')}}/images/collections/collection-circle/cls-circle1.jpg" alt="collection-img">
                            </a>
                            <div class="collection-content text-center">
                                <div>
                                    <a href="shop-collection.html" class="cls-title">
                                        <h6 class="text">New in</h6>
                                        <i class="icon icon-arrowUpRight"></i>
                                    </a>
                                </div>

                                <div class="count text-secondary">12 items</div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="d-flex d-lg-none sw-pagination-collection sw-dots type-circle justify-content-center"></div>
            </div>
            <div class="nav-prev-collection d-none d-lg-flex nav-sw style-line nav-sw-left"><i class="icon icon-arrLeft"></i></div>
            <div class="nav-next-collection d-none d-lg-flex nav-sw style-line nav-sw-right"><i class="icon icon-arrRight"></i></div>
        </div>
    </div>
</section>
<!-- /collection -->
<!-- Seller -->
<section class="flat-spacing-3">
    <div class="container">
        <div class="flat-animate-tab">
            <ul class="tab-product justify-content-sm-center" role="tablist">
                <li class="nav-tab-item" role="presentation">
                    <a href="#newArrivals" class="active" data-bs-toggle="tab">New Arrivals</a>
                </li>
                <li class="nav-tab-item" role="presentation">
                    <a href="#bestSeller" data-bs-toggle="tab">Best Seller</a>
                </li>
                <li class="nav-tab-item" role="presentation">
                    <a href="#onSale" data-bs-toggle="tab">On Sale</a>
                </li>
            </ul>
            <div class="tab-content">
                <div class="tab-pane active show" id="newArrivals" role="tabpanel">
                    <div class="tf-grid-layout tf-col-2 lg-col-3 xl-col-4">
                        <!-- card product 1 -->
                        <div class="card-product wow fadeInUp">
                            <div class="card-product-wrapper">
                                <a href="product-detail.html" class="product-img">
                                    <img class="lazyload img-product" data-src="{{asset('frontend')}}/images/products/womens/women-19.jpg" src="{{asset('frontend')}}/images/products/womens/women-19.jpg" alt="image-product">
                                    <img class="lazyload img-hover" data-src="{{asset('frontend')}}/images/products/womens/women-20.jpg" src="{{asset('frontend')}}/images/products/womens/women-20.jpg" alt="image-product">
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
                    <div class="sec-btn text-center">
                        <a href="shop-default-grid.html" class="btn-line">View All Products</a>
                    </div>
                </div>
                <div class="tab-pane" id="bestSeller" role="tabpanel">
                    <div class="tf-grid-layout tf-col-2 lg-col-3 xl-col-4">
                        <!-- card product 1 -->
                        <div class="card-product">
                            <div class="card-product-wrapper">
                                <a href="product-detail.html" class="product-img">
                                    <img class="lazyload img-product" data-src="{{asset('frontend')}}/images/products/womens/women-19.jpg" src="{{asset('frontend')}}/images/products/womens/women-19.jpg" alt="image-product">
                                    <img class="lazyload img-hover" data-src="{{asset('frontend')}}/images/products/womens/women-20.jpg" src="{{asset('frontend')}}/images/products/womens/women-20.jpg" alt="image-product">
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
                        <!-- card product 2 -->
                        <div class="card-product">
                            <div class="card-product-wrapper">
                                <a href="product-detail.html" class="product-img">
                                    <img class="lazyload img-product" data-src="{{asset('frontend')}}/images/products/womens/women-176.jpg" src="{{asset('frontend')}}/images/products/womens/women-176.jpg" alt="image-product">
                                    <img class="lazyload img-hover" data-src="{{asset('frontend')}}/images/products/womens/women-179.jpg" src="{{asset('frontend')}}/images/products/womens/women-179.jpg" alt="image-product">
                                </a>
                                <div class="on-sale-wrap"><span class="on-sale-item">-25%</span></div>
                                <div class="marquee-product bg-main">
                                    <div class="marquee-wrapper">
                                        <div class="initial-child-container">
                                            <div class="marquee-child-item">
                                                <p class="font-2 text-btn-uppercase fw-6 text-white">Hot Sale 25% OFF</p>
                                            </div>
                                            <div class="marquee-child-item">
                                                <span class="icon icon-lightning text-critical"></span>
                                            </div>
                                            <div class="marquee-child-item">
                                                <p class="font-2 text-btn-uppercase fw-6 text-white">Hot Sale 25% OFF</p>
                                            </div>
                                            <div class="marquee-child-item">
                                                <span class="icon icon-lightning text-critical"></span>
                                            </div>
                                            <div class="marquee-child-item">
                                                <p class="font-2 text-btn-uppercase fw-6 text-white">Hot Sale 25% OFF</p>
                                            </div>
                                            <div class="marquee-child-item">
                                                <span class="icon icon-lightning text-critical"></span>
                                            </div>
                                            <div class="marquee-child-item">
                                                <p class="font-2 text-btn-uppercase fw-6 text-white">Hot Sale 25% OFF</p>
                                            </div>
                                            <div class="marquee-child-item">
                                                <span class="icon icon-lightning text-critical"></span>
                                            </div>
                                            <div class="marquee-child-item">
                                                <p class="font-2 text-btn-uppercase fw-6 text-white">Hot Sale 25% OFF</p>
                                            </div>
                                            <div class="marquee-child-item">
                                                <span class="icon icon-lightning text-critical"></span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="marquee-wrapper">
                                        <div class="initial-child-container">
                                            <div class="marquee-child-item">
                                                <p class="font-2 text-btn-uppercase fw-6 text-white">Hot Sale 25% OFF</p>
                                            </div>
                                            <div class="marquee-child-item">
                                                <span class="icon icon-lightning text-critical"></span>
                                            </div>
                                            <div class="marquee-child-item">
                                                <p class="font-2 text-btn-uppercase fw-6 text-white">Hot Sale 25% OFF</p>
                                            </div>
                                            <div class="marquee-child-item">
                                                <span class="icon icon-lightning text-critical"></span>
                                            </div>
                                            <div class="marquee-child-item">
                                                <p class="font-2 text-btn-uppercase fw-6 text-white">Hot Sale 25% OFF</p>
                                            </div>
                                            <div class="marquee-child-item">
                                                <span class="icon icon-lightning text-critical"></span>
                                            </div>
                                            <div class="marquee-child-item">
                                                <p class="font-2 text-btn-uppercase fw-6 text-white">Hot Sale 25% OFF</p>
                                            </div>
                                            <div class="marquee-child-item">
                                                <span class="icon icon-lightning text-critical"></span>
                                            </div>
                                            <div class="marquee-child-item">
                                                <p class="font-2 text-btn-uppercase fw-6 text-white">Hot Sale 25% OFF</p>
                                            </div>
                                            <div class="marquee-child-item">
                                                <span class="icon icon-lightning text-critical"></span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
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
                                <a href="product-detail.html" class="title link">Polarized sunglasses</a>
                                <span class="price"><span class="old-price">$98.00</span> $79.99</span>
                                <ul class="list-color-product">
                                    <li class="list-color-item color-swatch active line">
                                        <span class="swatch-value bg-light-blue"></span>
                                        <img class="lazyload" data-src="{{asset('frontend')}}/images/products/womens/women-176.jpg" src="{{asset('frontend')}}/images/products/womens/women-176.jpg" alt="image-product">
                                    </li>
                                    <li class="list-color-item color-swatch">
                                        <span class="swatch-value bg-light-blue-2"></span>
                                        <img class="lazyload" data-src="{{asset('frontend')}}/images/products/womens/women-177.jpg" src="{{asset('frontend')}}/images/products/womens/women-177.jpg" alt="image-product">
                                    </li>
                                </ul>
                            </div>
                        </div>
                        <!-- card product 3 -->
                        <div class="card-product card-product-size">
                            <div class="card-product-wrapper">
                                <a href="product-detail.html" class="product-img">
                                    <img class="lazyload img-product" data-src="{{asset('frontend')}}/images/products/womens/women-29.jpg" src="{{asset('frontend')}}/images/products/womens/women-29.jpg" alt="image-product">
                                    <img class="lazyload img-hover" data-src="{{asset('frontend')}}/images/products/womens/women-30.jpg" src="{{asset('frontend')}}/images/products/womens/women-30.jpg" alt="image-product">
                                </a>
                                <div class="variant-wrap size-list">
                                    <ul class="variant-box">
                                        <li class="size-item">S</li>
                                        <li class="size-item">M</li>
                                        <li class="size-item">L</li>
                                        <li class="size-item">XL</li>
                                    </ul>
                                </div>
                                <div class="variant-wrap countdown-wrap">
                                    <div class="variant-box">
                                        <div class="js-countdown" data-timer="1007500" data-labels="D :,H :,M :,S"></div>
                                    </div>
                                </div>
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
                                    <a href="#quickAdd" data-bs-toggle="modal" class="btn-main-product">Quick Add</a>
                                </div>
                            </div>
                            <div class="card-product-info">
                                <a href="product-detail.html" class="title link">Ramie shirt with pockets </a>
                                <span class="price"><span class="old-price">$98.00</span> $89.99</span>
                                <ul class="list-color-product">
                                    <li class="list-color-item color-swatch active line">
                                        <span class="swatch-value bg-light-orange"></span>
                                        <img class="lazyload" data-src="{{asset('frontend')}}/images/products/womens/women-29.jpg" src="{{asset('frontend')}}/images/products/womens/women-29.jpg" alt="image-product">
                                    </li>
                                    <li class="list-color-item color-swatch">
                                        <span class="swatch-value bg-light-grey"></span>
                                        <img class="lazyload" data-src="{{asset('frontend')}}/images/products/womens/women-33.jpg" src="{{asset('frontend')}}/images/products/womens/women-33.jpg" alt="image-product">
                                    </li>

                                </ul>
                            </div>
                        </div>
                        <!-- card product 4 -->
                        <div class="card-product">
                            <div class="card-product-wrapper">
                                <a href="product-detail.html" class="product-img">
                                    <img class="lazyload img-product" data-src="{{asset('frontend')}}/images/products/womens/women-1.jpg" src="{{asset('frontend')}}/images/products/womens/women-1.jpg" alt="image-product">
                                    <img class="lazyload img-hover" data-src="{{asset('frontend')}}/images/products/womens/women-2.jpg" src="{{asset('frontend')}}/images/products/womens/women-2.jpg" alt="image-product">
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
                                <a href="product-detail.html" class="title link">Ribbed cotton-blend top</a>
                                <span class="price">$69.99</span>
                                <ul class="list-color-product">
                                    <li class="list-color-item color-swatch active line">
                                        <span class="swatch-value bg-dark-grey"></span>
                                        <img class="lazyload" data-src="{{asset('frontend')}}/images/products/womens/women-1.jpg" src="{{asset('frontend')}}/images/products/womens/women-1.jpg" alt="image-product">
                                    </li>
                                    <li class="list-color-item color-swatch">
                                        <span class="swatch-value bg-light-pink"></span>
                                        <img class="lazyload" data-src="{{asset('frontend')}}/images/products/womens/women-2.jpg" src="{{asset('frontend')}}/images/products/womens/women-2.jpg" alt="image-product">
                                    </li>
                                    <li class="list-color-item color-swatch">
                                        <span class="swatch-value bg-dark-grey-2"></span>
                                        <img class="lazyload" data-src="{{asset('frontend')}}/images/products/womens/women-3.jpg" src="{{asset('frontend')}}/images/products/womens/women-3.jpg" alt="image-product">
                                    </li>
                                </ul>
                            </div>
                        </div>
                        <!-- card product 5 -->
                        <div class="card-product card-product-size">
                            <div class="card-product-wrapper">
                                <a href="product-detail.html" class="product-img">
                                    <img class="lazyload img-product" data-src="{{asset('frontend')}}/images/products/womens/women-8.jpg" src="{{asset('frontend')}}/images/products/womens/women-8.jpg" alt="image-product">
                                    <img class="lazyload img-hover" data-src="{{asset('frontend')}}/images/products/womens/women-9.jpg" src="{{asset('frontend')}}/images/products/womens/women-9.jpg" alt="image-product">
                                </a>
                                <div class="variant-wrap size-list">
                                    <ul class="variant-box">
                                        <li class="size-item">S</li>
                                        <li class="size-item">M</li>
                                        <li class="size-item">L</li>
                                        <li class="size-item">XL</li>
                                    </ul>
                                </div>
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
                                    <a href="#quickAdd" data-bs-toggle="modal" class="btn-main-product">Quick Add</a>
                                </div>
                            </div>
                            <div class="card-product-info">
                                <a href="product-detail.html" class="title link">Ribbed cotton-blend top</a>
                                <span class="price">$39.99</span>
                            </div>
                        </div>
                        <!-- card product 6 -->
                        <div class="card-product">
                            <div class="card-product-wrapper">
                                <a href="product-detail.html" class="product-img">
                                    <img class="lazyload img-product" data-src="{{asset('frontend')}}/images/products/womens/women-171.jpg" src="{{asset('frontend')}}/images/products/womens/women-171.jpg" alt="image-product">
                                    <img class="lazyload img-hover" data-src="{{asset('frontend')}}/images/products/womens/women-172.jpg" src="{{asset('frontend')}}/images/products/womens/women-172.jpg" alt="image-product">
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
                                    <a href="#quickAdd" data-bs-toggle="modal" class="btn-main-product">Quick Add</a>
                                </div>
                            </div>
                            <div class="card-product-info">
                                <a href="product-detail.html" class="title link">Faux-leather trousers</a>
                                <span class="price">$79.99</span>
                                <ul class="list-color-product">
                                    <li class="list-color-item color-swatch active">
                                        <span class="swatch-value bg-orange"></span>
                                        <img class="lazyload" data-src="{{asset('frontend')}}/images/products/womens/women-171.jpg" src="{{asset('frontend')}}/images/products/womens/women-171.jpg" alt="image-product">
                                    </li>
                                    <li class="list-color-item color-swatch">
                                        <span class="swatch-value bg-dark-pink"></span>
                                        <img class="lazyload" data-src="{{asset('frontend')}}/images/products/womens/women-172.jpg" src="{{asset('frontend')}}/images/products/womens/women-172.jpg" alt="image-product">
                                    </li>
                                </ul>
                            </div>
                        </div>
                        <!-- card product 7 -->
                        <div class="card-product card-product-size">
                            <div class="card-product-wrapper">
                                <a href="product-detail.html" class="product-img">
                                    <img class="lazyload img-product" data-src="{{asset('frontend')}}/images/products/womens/women-83.jpg" src="{{asset('frontend')}}/images/products/womens/women-83.jpg" alt="image-product">
                                    <img class="lazyload img-hover" data-src="{{asset('frontend')}}/images/products/womens/women-84.jpg" src="{{asset('frontend')}}/images/products/womens/women-84.jpg" alt="image-product">
                                </a>
                                <div class="on-sale-wrap"><span class="on-sale-item">-25%</span></div>
                                <div class="variant-wrap size-list">
                                    <ul class="variant-box">
                                        <li class="size-item">S</li>
                                        <li class="size-item">M</li>
                                        <li class="size-item">L</li>
                                        <li class="size-item">XL</li>
                                    </ul>
                                </div>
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
                                    <a href="#quickAdd" data-bs-toggle="modal" class="btn-main-product">Quick Add</a>
                                </div>
                            </div>
                            <div class="card-product-info">
                                <a href="product-detail.html" class="title link">Belt wrap dress</a>
                                <span class="price"><span class="old-price">$98.00</span>$129.99</span>
                                <ul class="list-color-product">
                                    <li class="list-color-item color-swatch active">
                                        <span class="swatch-value bg-light-green"></span>
                                        <img class="lazyload" data-src="{{asset('frontend')}}/images/products/womens/women-83.jpg" src="{{asset('frontend')}}/images/products/womens/women-83.jpg" alt="image-product">
                                    </li>
                                    <li class="list-color-item color-swatch">
                                        <span class="swatch-value bg-grey"></span>
                                        <img class="lazyload" data-src="{{asset('frontend')}}/images/products/womens/women-94.jpg" src="{{asset('frontend')}}/images/products/womens/women-94.jpg" alt="image-product">
                                    </li>
                                    <li class="list-color-item color-swatch line">
                                        <span class="swatch-value bg-white"></span>
                                        <img class="lazyload" data-src="{{asset('frontend')}}/images/products/womens/women-87.jpg" src="{{asset('frontend')}}/images/products/womens/women-87.jpg" alt="image-product">
                                    </li>
                                </ul>
                            </div>
                        </div>
                        <!-- card product 8 -->
                        <div class="card-product card-product-size">
                            <div class="card-product-wrapper">
                                <a href="product-detail.html" class="product-img">
                                    <img class="lazyload img-product" data-src="{{asset('frontend')}}/images/products/womens/women-102.jpg" src="{{asset('frontend')}}/images/products/womens/women-102.jpg" alt="image-product">
                                    <img class="lazyload img-hover" data-src="{{asset('frontend')}}/images/products/womens/women-103.jpg" src="{{asset('frontend')}}/images/products/womens/women-103.jpg" alt="image-product">
                                </a>
                                <div class="on-sale-wrap"><span class="on-sale-item">-25%</span></div>
                                <div class="variant-wrap size-list">
                                    <ul class="variant-box">
                                        <li class="size-item">S</li>
                                        <li class="size-item">M</li>
                                        <li class="size-item">L</li>
                                        <li class="size-item">XL</li>
                                    </ul>
                                </div>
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
                                    <a href="#quickAdd" data-bs-toggle="modal" class="btn-main-product">Quick Add</a>
                                </div>
                            </div>
                            <div class="card-product-info">
                                <a href="product-detail.html" class="title link">Double-button trench coat</a>
                                <span class="price"><span class="old-price">$98.00</span>$219.99</span>
                                <ul class="list-color-product">
                                    <li class="list-color-item color-swatch active">
                                        <span class="swatch-value bg-grey-2"></span>
                                        <img class="lazyload" data-src="{{asset('frontend')}}/images/products/womens/women-102.jpg" src="{{asset('frontend')}}/images/products/womens/women-102.jpg" alt="image-product">
                                    </li>
                                    <li class="list-color-item color-swatch">
                                        <span class="swatch-value bg-light-orange"></span>
                                        <img class="lazyload" data-src="{{asset('frontend')}}/images/products/womens/women-111.jpg" src="{{asset('frontend')}}/images/products/womens/women-111.jpg" alt="image-product">
                                    </li>
                                    <li class="list-color-item color-swatch line">
                                        <span class="swatch-value bg-white"></span>
                                        <img class="lazyload" data-src="{{asset('frontend')}}/images/products/womens/women-104.jpg" src="{{asset('frontend')}}/images/products/womens/women-104.jpg" alt="image-product">
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="sec-btn text-center">
                        <a href="shop-default-grid.html" class="btn-line">View All Products</a>
                    </div>
                </div>
                <div class="tab-pane" id="onSale" role="tabpanel">
                    <div class="tf-grid-layout tf-col-2 lg-col-3 xl-col-4">
                        <!-- card product 1 -->
                        <div class="card-product">
                            <div class="card-product-wrapper">
                                <a href="product-detail.html" class="product-img">
                                    <img class="lazyload img-product" data-src="{{asset('frontend')}}/images/products/womens/women-19.jpg" src="{{asset('frontend')}}/images/products/womens/women-19.jpg" alt="image-product">
                                    <img class="lazyload img-hover" data-src="{{asset('frontend')}}/images/products/womens/women-20.jpg" src="{{asset('frontend')}}/images/products/womens/women-20.jpg" alt="image-product">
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
                        <!-- card product 2 -->
                        <div class="card-product">
                            <div class="card-product-wrapper">
                                <a href="product-detail.html" class="product-img">
                                    <img class="lazyload img-product" data-src="{{asset('frontend')}}/images/products/womens/women-176.jpg" src="{{asset('frontend')}}/images/products/womens/women-176.jpg" alt="image-product">
                                    <img class="lazyload img-hover" data-src="{{asset('frontend')}}/images/products/womens/women-179.jpg" src="{{asset('frontend')}}/images/products/womens/women-179.jpg" alt="image-product">
                                </a>
                                <div class="on-sale-wrap"><span class="on-sale-item">-25%</span></div>
                                <div class="marquee-product bg-main">
                                    <div class="marquee-wrapper">
                                        <div class="initial-child-container">
                                            <div class="marquee-child-item">
                                                <p class="font-2 text-btn-uppercase fw-6 text-white">Hot Sale 25% OFF</p>
                                            </div>
                                            <div class="marquee-child-item">
                                                <span class="icon icon-lightning text-critical"></span>
                                            </div>
                                            <div class="marquee-child-item">
                                                <p class="font-2 text-btn-uppercase fw-6 text-white">Hot Sale 25% OFF</p>
                                            </div>
                                            <div class="marquee-child-item">
                                                <span class="icon icon-lightning text-critical"></span>
                                            </div>
                                            <div class="marquee-child-item">
                                                <p class="font-2 text-btn-uppercase fw-6 text-white">Hot Sale 25% OFF</p>
                                            </div>
                                            <div class="marquee-child-item">
                                                <span class="icon icon-lightning text-critical"></span>
                                            </div>
                                            <div class="marquee-child-item">
                                                <p class="font-2 text-btn-uppercase fw-6 text-white">Hot Sale 25% OFF</p>
                                            </div>
                                            <div class="marquee-child-item">
                                                <span class="icon icon-lightning text-critical"></span>
                                            </div>
                                            <div class="marquee-child-item">
                                                <p class="font-2 text-btn-uppercase fw-6 text-white">Hot Sale 25% OFF</p>
                                            </div>
                                            <div class="marquee-child-item">
                                                <span class="icon icon-lightning text-critical"></span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="marquee-wrapper">
                                        <div class="initial-child-container">
                                            <div class="marquee-child-item">
                                                <p class="font-2 text-btn-uppercase fw-6 text-white">Hot Sale 25% OFF</p>
                                            </div>
                                            <div class="marquee-child-item">
                                                <span class="icon icon-lightning text-critical"></span>
                                            </div>
                                            <div class="marquee-child-item">
                                                <p class="font-2 text-btn-uppercase fw-6 text-white">Hot Sale 25% OFF</p>
                                            </div>
                                            <div class="marquee-child-item">
                                                <span class="icon icon-lightning text-critical"></span>
                                            </div>
                                            <div class="marquee-child-item">
                                                <p class="font-2 text-btn-uppercase fw-6 text-white">Hot Sale 25% OFF</p>
                                            </div>
                                            <div class="marquee-child-item">
                                                <span class="icon icon-lightning text-critical"></span>
                                            </div>
                                            <div class="marquee-child-item">
                                                <p class="font-2 text-btn-uppercase fw-6 text-white">Hot Sale 25% OFF</p>
                                            </div>
                                            <div class="marquee-child-item">
                                                <span class="icon icon-lightning text-critical"></span>
                                            </div>
                                            <div class="marquee-child-item">
                                                <p class="font-2 text-btn-uppercase fw-6 text-white">Hot Sale 25% OFF</p>
                                            </div>
                                            <div class="marquee-child-item">
                                                <span class="icon icon-lightning text-critical"></span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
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
                                <a href="product-detail.html" class="title link">Polarized sunglasses</a>
                                <span class="price"><span class="old-price">$98.00</span> $79.99</span>
                                <ul class="list-color-product">
                                    <li class="list-color-item color-swatch active line">
                                        <span class="swatch-value bg-light-blue"></span>
                                        <img class="lazyload" data-src="{{asset('frontend')}}/images/products/womens/women-176.jpg" src="{{asset('frontend')}}/images/products/womens/women-176.jpg" alt="image-product">
                                    </li>
                                    <li class="list-color-item color-swatch">
                                        <span class="swatch-value bg-light-blue-2"></span>
                                        <img class="lazyload" data-src="{{asset('frontend')}}/images/products/womens/women-177.jpg" src="{{asset('frontend')}}/images/products/womens/women-177.jpg" alt="image-product">
                                    </li>
                                </ul>
                            </div>
                        </div>
                        <!-- card product 3 -->
                        <div class="card-product card-product-size">
                            <div class="card-product-wrapper">
                                <a href="product-detail.html" class="product-img">
                                    <img class="lazyload img-product" data-src="{{asset('frontend')}}/images/products/womens/women-29.jpg" src="{{asset('frontend')}}/images/products/womens/women-29.jpg" alt="image-product">
                                    <img class="lazyload img-hover" data-src="{{asset('frontend')}}/images/products/womens/women-30.jpg" src="{{asset('frontend')}}/images/products/womens/women-30.jpg" alt="image-product">
                                </a>
                                <div class="variant-wrap size-list">
                                    <ul class="variant-box">
                                        <li class="size-item">S</li>
                                        <li class="size-item">M</li>
                                        <li class="size-item">L</li>
                                        <li class="size-item">XL</li>
                                    </ul>
                                </div>
                                <div class="variant-wrap countdown-wrap">
                                    <div class="variant-box">
                                        <div class="js-countdown" data-timer="1007500" data-labels="D :,H :,M :,S"></div>
                                    </div>
                                </div>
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
                                    <a href="#quickAdd" data-bs-toggle="modal" class="btn-main-product">Quick Add</a>
                                </div>
                            </div>
                            <div class="card-product-info">
                                <a href="product-detail.html" class="title link">Ramie shirt with pockets </a>
                                <span class="price"><span class="old-price">$98.00</span> $89.99</span>
                                <ul class="list-color-product">
                                    <li class="list-color-item color-swatch active line">
                                        <span class="swatch-value bg-light-orange"></span>
                                        <img class="lazyload" data-src="{{asset('frontend')}}/images/products/womens/women-29.jpg" src="{{asset('frontend')}}/images/products/womens/women-29.jpg" alt="image-product">
                                    </li>
                                    <li class="list-color-item color-swatch">
                                        <span class="swatch-value bg-light-grey"></span>
                                        <img class="lazyload" data-src="{{asset('frontend')}}/images/products/womens/women-33.jpg" src="{{asset('frontend')}}/images/products/womens/women-33.jpg" alt="image-product">
                                    </li>

                                </ul>
                            </div>
                        </div>
                        <!-- card product 4 -->
                        <div class="card-product">
                            <div class="card-product-wrapper">
                                <a href="product-detail.html" class="product-img">
                                    <img class="lazyload img-product" data-src="{{asset('frontend')}}/images/products/womens/women-1.jpg" src="{{asset('frontend')}}/images/products/womens/women-1.jpg" alt="image-product">
                                    <img class="lazyload img-hover" data-src="{{asset('frontend')}}/images/products/womens/women-2.jpg" src="{{asset('frontend')}}/images/products/womens/women-2.jpg" alt="image-product">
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
                                <a href="product-detail.html" class="title link">Ribbed cotton-blend top</a>
                                <span class="price">$69.99</span>
                                <ul class="list-color-product">
                                    <li class="list-color-item color-swatch active line">
                                        <span class="swatch-value bg-dark-grey"></span>
                                        <img class="lazyload" data-src="{{asset('frontend')}}/images/products/womens/women-1.jpg" src="{{asset('frontend')}}/images/products/womens/women-1.jpg" alt="image-product">
                                    </li>
                                    <li class="list-color-item color-swatch">
                                        <span class="swatch-value bg-light-pink"></span>
                                        <img class="lazyload" data-src="{{asset('frontend')}}/images/products/womens/women-2.jpg" src="{{asset('frontend')}}/images/products/womens/women-2.jpg" alt="image-product">
                                    </li>
                                    <li class="list-color-item color-swatch">
                                        <span class="swatch-value bg-dark-grey-2"></span>
                                        <img class="lazyload" data-src="{{asset('frontend')}}/images/products/womens/women-3.jpg" src="{{asset('frontend')}}/images/products/womens/women-3.jpg" alt="image-product">
                                    </li>
                                </ul>
                            </div>
                        </div>
                        <!-- card product 5 -->
                        <div class="card-product card-product-size">
                            <div class="card-product-wrapper">
                                <a href="product-detail.html" class="product-img">
                                    <img class="lazyload img-product" data-src="{{asset('frontend')}}/images/products/womens/women-8.jpg" src="{{asset('frontend')}}/images/products/womens/women-8.jpg" alt="image-product">
                                    <img class="lazyload img-hover" data-src="{{asset('frontend')}}/images/products/womens/women-9.jpg" src="{{asset('frontend')}}/images/products/womens/women-9.jpg" alt="image-product">
                                </a>
                                <div class="variant-wrap size-list">
                                    <ul class="variant-box">
                                        <li class="size-item">S</li>
                                        <li class="size-item">M</li>
                                        <li class="size-item">L</li>
                                        <li class="size-item">XL</li>
                                    </ul>
                                </div>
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
                                    <a href="#quickAdd" data-bs-toggle="modal" class="btn-main-product">Quick Add</a>
                                </div>
                            </div>
                            <div class="card-product-info">
                                <a href="product-detail.html" class="title link">Ribbed cotton-blend top</a>
                                <span class="price">$39.99</span>
                            </div>
                        </div>
                        <!-- card product 6 -->
                        <div class="card-product">
                            <div class="card-product-wrapper">
                                <a href="product-detail.html" class="product-img">
                                    <img class="lazyload img-product" data-src="{{asset('frontend')}}/images/products/womens/women-171.jpg" src="{{asset('frontend')}}/images/products/womens/women-171.jpg" alt="image-product">
                                    <img class="lazyload img-hover" data-src="{{asset('frontend')}}/images/products/womens/women-172.jpg" src="{{asset('frontend')}}/images/products/womens/women-172.jpg" alt="image-product">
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
                                    <a href="#quickAdd" data-bs-toggle="modal" class="btn-main-product">Quick Add</a>
                                </div>
                            </div>
                            <div class="card-product-info">
                                <a href="product-detail.html" class="title link">Faux-leather trousers</a>
                                <span class="price">$79.99</span>
                                <ul class="list-color-product">
                                    <li class="list-color-item color-swatch active">
                                        <span class="swatch-value bg-orange"></span>
                                        <img class="lazyload" data-src="{{asset('frontend')}}/images/products/womens/women-171.jpg" src="{{asset('frontend')}}/images/products/womens/women-171.jpg" alt="image-product">
                                    </li>
                                    <li class="list-color-item color-swatch">
                                        <span class="swatch-value bg-dark-pink"></span>
                                        <img class="lazyload" data-src="{{asset('frontend')}}/images/products/womens/women-172.jpg" src="{{asset('frontend')}}/images/products/womens/women-172.jpg" alt="image-product">
                                    </li>
                                </ul>
                            </div>
                        </div>
                        <!-- card product 7 -->
                        <div class="card-product card-product-size">
                            <div class="card-product-wrapper">
                                <a href="product-detail.html" class="product-img">
                                    <img class="lazyload img-product" data-src="{{asset('frontend')}}/images/products/womens/women-83.jpg" src="{{asset('frontend')}}/images/products/womens/women-83.jpg" alt="image-product">
                                    <img class="lazyload img-hover" data-src="{{asset('frontend')}}/images/products/womens/women-84.jpg" src="{{asset('frontend')}}/images/products/womens/women-84.jpg" alt="image-product">
                                </a>
                                <div class="on-sale-wrap"><span class="on-sale-item">-25%</span></div>
                                <div class="variant-wrap size-list">
                                    <ul class="variant-box">
                                        <li class="size-item">S</li>
                                        <li class="size-item">M</li>
                                        <li class="size-item">L</li>
                                        <li class="size-item">XL</li>
                                    </ul>
                                </div>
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
                                    <a href="#quickAdd" data-bs-toggle="modal" class="btn-main-product">Quick Add</a>
                                </div>
                            </div>
                            <div class="card-product-info">
                                <a href="product-detail.html" class="title link">Belt wrap dress</a>
                                <span class="price"><span class="old-price">$98.00</span>$129.99</span>
                                <ul class="list-color-product">
                                    <li class="list-color-item color-swatch active">
                                        <span class="swatch-value bg-light-green"></span>
                                        <img class="lazyload" data-src="{{asset('frontend')}}/images/products/womens/women-83.jpg" src="{{asset('frontend')}}/images/products/womens/women-83.jpg" alt="image-product">
                                    </li>
                                    <li class="list-color-item color-swatch">
                                        <span class="swatch-value bg-grey"></span>
                                        <img class="lazyload" data-src="{{asset('frontend')}}/images/products/womens/women-94.jpg" src="{{asset('frontend')}}/images/products/womens/women-94.jpg" alt="image-product">
                                    </li>
                                    <li class="list-color-item color-swatch line">
                                        <span class="swatch-value bg-white"></span>
                                        <img class="lazyload" data-src="{{asset('frontend')}}/images/products/womens/women-87.jpg" src="{{asset('frontend')}}/images/products/womens/women-87.jpg" alt="image-product">
                                    </li>
                                </ul>
                            </div>
                        </div>
                        <!-- card product 8 -->
                        <div class="card-product card-product-size">
                            <div class="card-product-wrapper">
                                <a href="product-detail.html" class="product-img">
                                    <img class="lazyload img-product" data-src="{{asset('frontend')}}/images/products/womens/women-102.jpg" src="{{asset('frontend')}}/images/products/womens/women-102.jpg" alt="image-product">
                                    <img class="lazyload img-hover" data-src="{{asset('frontend')}}/images/products/womens/women-103.jpg" src="{{asset('frontend')}}/images/products/womens/women-103.jpg" alt="image-product">
                                </a>
                                <div class="on-sale-wrap"><span class="on-sale-item">-25%</span></div>
                                <div class="variant-wrap size-list">
                                    <ul class="variant-box">
                                        <li class="size-item">S</li>
                                        <li class="size-item">M</li>
                                        <li class="size-item">L</li>
                                        <li class="size-item">XL</li>
                                    </ul>
                                </div>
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
                                    <a href="#quickAdd" data-bs-toggle="modal" class="btn-main-product">Quick Add</a>
                                </div>
                            </div>
                            <div class="card-product-info">
                                <a href="product-detail.html" class="title link">Double-button trench coat</a>
                                <span class="price"><span class="old-price">$98.00</span>$219.99</span>
                                <ul class="list-color-product">
                                    <li class="list-color-item color-swatch active">
                                        <span class="swatch-value bg-grey-2"></span>
                                        <img class="lazyload" data-src="{{asset('frontend')}}/images/products/womens/women-102.jpg" src="{{asset('frontend')}}/images/products/womens/women-102.jpg" alt="image-product">
                                    </li>
                                    <li class="list-color-item color-swatch">
                                        <span class="swatch-value bg-light-orange"></span>
                                        <img class="lazyload" data-src="{{asset('frontend')}}/images/products/womens/women-111.jpg" src="{{asset('frontend')}}/images/products/womens/women-111.jpg" alt="image-product">
                                    </li>
                                    <li class="list-color-item color-swatch line">
                                        <span class="swatch-value bg-white"></span>
                                        <img class="lazyload" data-src="{{asset('frontend')}}/images/products/womens/women-104.jpg" src="{{asset('frontend')}}/images/products/womens/women-104.jpg" alt="image-product">
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="sec-btn text-center">
                        <a href="shop-default-grid.html" class="btn-line">View All Products</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- /Seller -->
<!-- Banner collection -->
<section class="flat-spacing pt-0">
    <div class="container">
        <div class="tf-grid-layout md-col-2">
            <div class="collection-default hover-img">
                <a class="img-style">
                    <img class="lazyload" data-src="{{asset('frontend')}}/images/collections/banner-collection/banner-cls1.jpg" src="{{asset('frontend')}}/images/collections/banner-collection/banner-cls1.jpg" alt="banner-cls">
                </a>
                <div class="content">
                    <h3 class="title wow fadeInUp"><a href="shop-collection.html" class="link">Crossbody bag</a></h3>
                    <p class="desc wow fadeInUp">From beach to party: Perfect styles for every occasion.</p>
                    <div class="wow fadeInUp">
                        <a href="shop-collection.html" class="btn-line">Shop Now</a>
                    </div>
                </div>
            </div>
            <div class="collection-position hover-img">
                <a class="img-style">
                    <img class="lazyload" data-src="{{asset('frontend')}}/images/collections/banner-collection/banner-cls2.jpg" src="{{asset('frontend')}}/images/collections/banner-collection/banner-cls2.jpg" alt="banner-cls">
                </a>
                <div class="content">
                    <h3 class="title"><a href="shop-collection.html" class="link text-white wow fadeInUp">Capsule Collection</a></h3>
                    <p class="desc text-white wow fadeInUp">Reserved for special occasions</p>
                    <div class=" wow fadeInUp">
                        <a href="shop-collection.html" class="btn-line style-white">Shop Now</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- /Banner collection -->
<!-- Banner countdown -->
<section class="bg-surface flat-spacing flat-countdown-banner">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-5">
                <div class="banner-left">
                    <div class="box-title">
                        <h3 class="wow fadeInUp">Limited-Time Deals On!</h3>
                        <p class="text-secondary wow fadeInUp">Up to 50% Off Selected Styles. Don't Miss Out.</p>
                    </div>
                    <div class="btn-banner wow fadeInUp">
                        <a href="shop-default-grid.html" class="tf-btn btn-fill"><span class="text">Shop Now</span><i class="icon icon-arrowUpRight"></i></a>
                    </div>
                </div>
            </div>
            <div class="col-lg-2">
                <div class="banner-img">
                    <img class="lazyload" data-src="{{asset('frontend')}}/images/banner/img-countdown1.png" src="{{asset('frontend')}}/images/banner/img-countdown1.png" alt="banner">
                </div>
            </div>
            <div class="col-lg-5">
                <div class="banner-right">
                    <div class="tf-countdown-lg">
                        <div class="js-countdown" data-timer="1007500" data-labels="Days,Hours,Mins,Secs"></div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>
<!-- /Banner countdown -->
<!-- Testimonial -->
<section class="flat-spacing">
    <div class="container">
        <div class="heading-section text-center">
            <h3 class="heading wow fadeInUp">Customer Say!</h3>
            <p class="subheading wow fadeInUp">Our customers adore our products, and we constantly aim to delight them.</p>
        </div>
        <div dir="ltr" class="swiper tf-sw-testimonial" data-preview="2" data-tablet="1.3" data-mobile="1" data-space-lg="30" data-space-md="30" data-space="15" data-pagination="1" data-pagination-md="1" data-pagination-lg="1">
            <div class="swiper-wrapper">
                @foreach ($testimonials as $testimonial)

                <div class="swiper-slide">
                    <div class="testimonial-item hover-img">
                        <div class="img-style">
                            <img  data-src="{{ asset('storage/' . $testimonial->image) }}" src="{{ asset('storage/' . $testimonial->image) }}" style="width: 232px; height: 251px; object-fit:cover" alt="img-testimonial">

                        </div>
                        <div class="content">
                            <div class="content-top ">
                                <div class="list-star-default">
                                    @for ($i = 1; $i <= floor($testimonial->review); $i++)
                                        <img src="{{ asset('frontend') }}/images/star.png" style="height: 17px" class="img-fluid">
                                    @endfor

                                    @if ($testimonial->review - floor($testimonial->review) == 0.5)
                                        <img style="height: 17px" src="{{ asset('frontend') }}/images/half-star.png" class="img-fluid">
                                    @endif
                                </div>

                                <p class="text-secondary">"{{Str::limit($testimonial->description, '115')}}"</p>
                                <div class="box-author">
                                    <div class="text-title author">{{$testimonial->name}}</div>
                                    <svg class="icon" width="20" height="21" viewBox="0 0 20 21" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <g clip-path="url(#clip0_15758_14563)">
                                        <path d="M6.875 11.6255L8.75 13.5005L13.125 9.12549" stroke="#3DAB25" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                        <path d="M10 18.5005C14.1421 18.5005 17.5 15.1426 17.5 11.0005C17.5 6.85835 14.1421 3.50049 10 3.50049C5.85786 3.50049 2.5 6.85835 2.5 11.0005C2.5 15.1426 5.85786 18.5005 10 18.5005Z" stroke="#3DAB25" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                        </g>
                                        <defs>
                                        <clipPath id="clip0_15758_14563">
                                        <rect width="20" height="20" fill="white" transform="translate(0 0.684082)"/>
                                        </clipPath>
                                        </defs>
                                    </svg>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
                @endforeach

            </div>
            <div class="sw-pagination-testimonial sw-dots type-circle d-flex justify-content-center"></div>
        </div>
    </div>
</section>
<!-- /Testimonial -->
<!-- Latest new -->
<section class="flat-spacing pt-0">
    <div class="container">
        <div class="heading-section text-center">
            <h3 class="heading wow fadeInUp">News insight</h3>
            <p class="subheading text-secondary wow fadeInUp">Browse our Top Trending: the hottest picks loved by all.</p>
        </div>
        <div dir="ltr" class="swiper tf-sw-recent" data-preview="3" data-tablet="2" data-mobile="1" data-space-lg="30" data-space-md="30" data-space="15" data-pagination="1" data-pagination-md="1" data-pagination-lg="1">
            <div class="swiper-wrapper">
                <div class="swiper-slide">
                    <div class="wg-blog style-1 hover-image wow fadeInUp">
                        <div class="image">
                            <img class="lazyload" data-src="{{asset('frontend')}}/images/blog/blog-grid-1.jpg" src="{{asset('frontend')}}/images/blog/blog-grid-1.jpg" alt="">
                        </div>
                        <div class="content">
                            <p class="text-btn-uppercase text-secondary-2">13 August</p>
                            <div>
                                <h6 class="title fw-5">
                                    <a class="link" href="blog-detail.html">Top 10 Summer Fashion Trends You Can't Miss in 2024</a>
                                </h6>
                                <div class="body-text">Lorem ipsum dolor sit amet, consectetur adipiscing elit. In sed vulputate massa.</div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
            <div class="sw-pagination-recent sw-dots type-circle justify-content-center"></div>
        </div>
    </div>
</section>
<!-- /Latest new -->
<!-- Gallery shop gram -->
<section>
    <div class="container">
        <div class="heading-section text-center">
            <h3 class="heading wow fadeInUp">Shop Instagram</h3>
            <p class="subheading text-secondary wow fadeInUp">Elevate your wardrobe with fresh finds today!</p>
        </div>
        <div dir="ltr" class="swiper tf-sw-shop-gallery" data-preview="5" data-tablet="3" data-mobile="2" data-space-lg="10" data-space-md="10" data-space="8" data-pagination="2" data-pagination-md="3" data-pagination-lg="1">
            <div class="swiper-wrapper">
                <div class="swiper-slide">
                    <div class="gallery-item hover-overlay hover-img wow fadeInUp" data-wow-delay=".1s">
                        <div class="img-style">
                            <img class="lazyload img-hover" data-src="{{asset('frontend')}}/images/gallery/gallery-1.jpg" src="{{asset('frontend')}}/images/gallery/gallery-1.jpg" alt="image-gallery">
                        </div>
                        <a href="product-detail.html" class="box-icon hover-tooltip"><span class="icon icon-eye"></span> <span class="tooltip">View Product</span></a>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="gallery-item hover-overlay hover-img wow fadeInUp" data-wow-delay=".2s">
                        <div class="img-style">
                            <img class="lazyload img-hover" data-src="{{asset('frontend')}}/images/gallery/gallery-2.jpg" src="{{asset('frontend')}}/images/gallery/gallery-2.jpg" alt="image-gallery">
                        </div>
                        <a href="product-detail.html" class="box-icon hover-tooltip"><span class="icon icon-eye"></span> <span class="tooltip">View Product</span></a>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="gallery-item hover-overlay hover-img wow fadeInUp" data-wow-delay=".3s">
                        <div class="img-style">
                            <img class="lazyload img-hover" data-src="{{asset('frontend')}}/images/gallery/gallery-3.jpg" src="{{asset('frontend')}}/images/gallery/gallery-3.jpg" alt="image-gallery">
                        </div>
                        <a href="product-detail.html" class="box-icon hover-tooltip"><span class="icon icon-eye"></span> <span class="tooltip">View Product</span></a>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="gallery-item hover-overlay hover-img wow fadeInUp" data-wow-delay=".4s">
                        <div class="img-style">
                            <img class="lazyload img-hover" data-src="{{asset('frontend')}}/images/gallery/gallery-4.jpg" src="{{asset('frontend')}}/images/gallery/gallery-4.jpg" alt="image-gallery">
                        </div>
                        <a href="product-detail.html" class="box-icon hover-tooltip"><span class="icon icon-eye"></span> <span class="tooltip">View Product</span></a>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="gallery-item hover-overlay hover-img wow fadeInUp" data-wow-delay=".5s">
                        <div class="img-style">
                            <img class="lazyload img-hover" data-src="{{asset('frontend')}}/images/gallery/gallery-5.jpg" src="{{asset('frontend')}}/images/gallery/gallery-5.jpg" alt="image-gallery">
                        </div>
                        <a href="product-detail.html" class="box-icon hover-tooltip"><span class="icon icon-eye"></span> <span class="tooltip">View Product</span></a>
                    </div>
                </div>
            </div>
            <div class="sw-pagination-gallery sw-dots type-circle justify-content-center"></div>
        </div>
    </div>
</section>
<!-- /Gallery shop gram -->
<!-- Iconbox -->
<section class="flat-spacing">
    <div class="container">
        <div dir="ltr" class="swiper tf-sw-iconbox" data-preview="4" data-tablet="3" data-mobile-sm="2" data-mobile="1" data-space-lg="30" data-space-md="30" data-space="15" data-pagination="1" data-pagination-sm="2" data-pagination-md="3" data-pagination-lg="4">
            <div class="swiper-wrapper">
                <div class="swiper-slide">
                    <div class="tf-icon-box">
                        <div class="icon-box"><span class="icon icon-return"></span></div>
                        <div class="content text-center">
                            <h6>14-Day Returns</h6>
                            <p class="text-secondary">Risk-free shopping with easy returns.</p>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="tf-icon-box">
                        <div class="icon-box"><span class="icon icon-shipping"></span></div>
                        <div class="content text-center">
                            <h6>Free Shipping</h6>
                            <p class="text-secondary">No extra costs, just the price you see.</p>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="tf-icon-box">
                        <div class="icon-box"><span class="icon icon-headset"></span></div>
                        <div class="content text-center">
                            <h6>24/7 Support</h6>
                            <p class="text-secondary">24/7 support, always here just for you</p>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="tf-icon-box">
                        <div class="icon-box"><span class="icon icon-sealCheck"></span></div>
                        <div class="content text-center">
                            <h6>Member Discounts</h6>
                            <p class="text-secondary">Special prices for our loyal customers.</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="sw-pagination-iconbox sw-dots type-circle justify-content-center"></div>
        </div>
    </div>
</section>
@endsection
