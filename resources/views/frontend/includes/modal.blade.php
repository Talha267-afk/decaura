<div class="modal modalCentered fade auto-popup modal-newleter">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-top">
                <img class="lazyload" data-src="{{ asset('frontend') }}/images/section/newsletter.jpg"
                    src="{{ asset('frontend') }}/images/section/newsletter.jpg" alt="{{ asset('frontend') }}/images">
                <span class="icon icon-close btn-hide-popup" data-bs-dismiss="modal"></span>
            </div>
            <div class="modal-bottom text-center">
                <p class="text-btn-uppercase fw-4 font-2">Subscribe To Our Newletter!</p>
                <div class="sib-form">
                    <div id="sib-form-container" class="sib-form-container">
                        <div id="error-message" class="sib-form-message-panel">
                            <div class="sib-form-message-panel__text sib-form-message-panel__text--center">
                                <span class="sib-form-message-panel__inner-text">
                                    Your subscription could not be saved. Please try again.
                                </span>
                            </div>
                        </div>
                        <div id="success-message" class="sib-form-message-panel">
                            <div class="sib-form-message-panel__text sib-form-message-panel__text--center">
                                <span class="sib-form-message-panel__inner-text">
                                    Your subscription has been successful.
                                </span>
                            </div>
                        </div>
                        <form id="subscriptionAdd">
                            @csrf
                            <div>
                                <div class="form__label-row ">
                                    <div class="entry__field">
                                        <input class="input" type="text" name="email"
                                            placeholder="Enter Your Email..." data-required="true" />
                                    </div>
                                </div>
                                </label>
                            </div>
                            <div>
                            </div>
                            <div>
                                <div class="sib-form-block">
                                                                          <button class=" btn-style-2 radius-12 w-100 justify-content-center" type="submit">                                        <span class="text text-btn-uppercase">SUBSCRIBE</span>
                                     </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
                @php
                    $links = App\Models\SocialLink::first();
                @endphp
                <ul class="tf-social-icon style-default justify-content-center">
                    <li><a href="{{ $links->facebook ?? '' }}" class="social-facebook"><i class="icon icon-fb"></i></a>
                    </li>
                    <li><a href="{{ $links->instagram ?? '' }}" class="social-instagram"><i
                                class="icon icon-instagram"></i></a></li>
                    <li><a href="{{ $links->tiktok ?? '' }}" class="social-tiktok"><i class="icon icon-tiktok"></i></a>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>
<!-- /auto popup  -->

<!-- search -->

<!-- /search -->



<!-- mobile menu -->
<div class="offcanvas offcanvas-start canvas-mb" id="mobileMenu">
    <span class="icon-close icon-close-popup" data-bs-dismiss="offcanvas" aria-label="Close"></span>
    <div class="mb-canvas-content">
        <div class="mb-body">
            <div class="mb-content-top">
                <form class="form-search">
                    <fieldset class="text">
                        <input type="text" placeholder="What are you looking for?" class="" name="text"
                            tabindex="0" value="" aria-required="true" required="">
                    </fieldset>
                    <button class="" type="submit">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
                            xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M11 19C15.4183 19 19 15.4183 19 11C19 6.58172 15.4183 3 11 3C6.58172 3 3 6.58172 3 11C3 15.4183 6.58172 19 11 19Z"
                                stroke="#181818" stroke-linecap="round" stroke-linejoin="round" />
                            <path d="M20.9984 20.9999L16.6484 16.6499" stroke="#181818" stroke-linecap="round"
                                stroke-linejoin="round" />
                        </svg>
                    </button>
                </form>
                <ul class="nav-ul-mb" id="wrapper-menu-navigation">
                    <li class="nav-mb-item active">
                        <a href="{{ route('home') }}" class="collapsed mb-menu-link" data-bs-toggle="collapse"
                            aria-expanded="true" aria-controls="dropdown-menu-one">
                            <span>Home</span>
                        </a>
                    </li>
                    <li class="nav-mb-item active">
                        <a href="{{ route('customize') }}" class="collapsed mb-menu-link" data-bs-toggle="collapse"
                            aria-expanded="true" aria-controls="dropdown-menu-one">
                            <span>Customization</span>
                        </a>
                    </li>
                    <li class="nav-mb-item active">
                        <a href="{{ route('product.shop') }}" class="collapsed mb-menu-link"
                            data-bs-toggle="collapse" aria-expanded="true" aria-controls="dropdown-menu-one">
                            <span>Shop</span>
                        </a>
                    </li>
                    @php
                        $newArrivals = App\Models\Product::where('new_arrival', 1)->get();
                $bestSellers = App\Models\Product::where('best_seller', 1)->get();
                $onSales = App\Models\Product::where('on_sale', 1)->get();
                    @endphp

                        @if ($newArrivals->isNotEmpty())
                        <li class="nav-mb-item active">
                            <a href="{{ route('product.shop', 'new-arrival') }}" class="collapsed mb-menu-link"
                            data-bs-toggle="collapse" aria-expanded="true" aria-controls="dropdown-menu-one">
                            <span>New Arrivals</span>
                        </a>
                    </li>
                        @endif

                        @if ($bestSellers->isNotEmpty())
                        <li class="nav-mb-item active">
                            <a href="{{ route('product.shop', 'new-arrival') }}" class="collapsed mb-menu-link"
                            data-bs-toggle="collapse" aria-expanded="true" aria-controls="dropdown-menu-one">
                            <span>Best Seller</span>
                        </a>
                    </li>
                        @endif
                    </li>
                    @if ($onSales->isNotEmpty())
                        <li class="nav-mb-item active">
                            <a href="{{ route('product.shop', 'on-sale') }}" class="collapsed mb-menu-link"
                            data-bs-toggle="collapse" aria-expanded="true" aria-controls="dropdown-menu-one">
                            <span>On Sale</span>
                        </a>
                    </li>
                        @endif
                    @php
                        $categories = App\Models\Category::get();
                    @endphp
                    <li class="nav-mb-item">
                        <a href="#dropdown-menu-two" class="collapsed mb-menu-link" data-bs-toggle="collapse"
                            aria-expanded="true" aria-controls="dropdown-menu-two">
                            <span>Categories</span>
                            <span class="btn-open-sub"></span>
                        </a>
                        <div id="dropdown-menu-two" class="collapse">
                            <ul class="sub-nav-menu">
                                @foreach ($categories as $category)
                                    <li><a href="{{ route('product.shop', $category->slug) }}"
                                            class="sub-nav-link collapsed" data-bs-toggle="collapse"
                                            aria-expanded="true" aria-controls="sub-shop-one">
                                            {{ $category->category }}
                                        </a>
                                    </li>
                                @endforeach


                            </ul>
                        </div>
                    </li>
                    <li class="nav-mb-item active">
                        <a href="{{ route('contactUs') }}" class="collapsed mb-menu-link" data-bs-toggle="collapse"
                            aria-expanded="true" aria-controls="dropdown-menu-one">
                            <span>Contact Us</span>
                        </a>
                    </li>

                </ul>
            </div>
            <div class="mb-other-content">
                <div class="group-icon">
                    @if(Auth::check())
                    <a href="{{ route('wishlist') }}" class="site-nav-icon">
                        <svg class="icon" width="18" height="18" viewBox="0 0 24 24" fill="none"
                            xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M20.8401 4.60987C20.3294 4.09888 19.7229 3.69352 19.0555 3.41696C18.388 3.14039 17.6726 2.99805 16.9501 2.99805C16.2276 2.99805 15.5122 3.14039 14.8448 3.41696C14.1773 3.69352 13.5709 4.09888 13.0601 4.60987L12.0001 5.66987L10.9401 4.60987C9.90843 3.57818 8.50915 2.99858 7.05012 2.99858C5.59109 2.99858 4.19181 3.57818 3.16012 4.60987C2.12843 5.64156 1.54883 7.04084 1.54883 8.49987C1.54883 9.95891 2.12843 11.3582 3.16012 12.3899L4.22012 13.4499L12.0001 21.2299L19.7801 13.4499L20.8401 12.3899C21.3511 11.8791 21.7565 11.2727 22.033 10.6052C22.3096 9.93777 22.4519 9.22236 22.4519 8.49987C22.4519 7.77738 22.3096 7.06198 22.033 6.39452C21.7565 5.72706 21.3511 5.12063 20.8401 4.60987V4.60987Z"
                                stroke="#181818" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                        Wishlist
                    </a>
                    @endif
                    @if(!Auth::check())
                    <a href="{{ route('login') }}" class="site-nav-icon">
                        <svg class="icon" width="18" height="18" viewBox="0 0 24 24" fill="none"
                            xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M20 21V19C20 17.9391 19.5786 16.9217 18.8284 16.1716C18.0783 15.4214 17.0609 15 16 15H8C6.93913 15 5.92172 15.4214 5.17157 16.1716C4.42143 16.9217 4 17.9391 4 19V21"
                                stroke="#181818" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                            <path
                                d="M12 11C14.2091 11 16 9.20914 16 7C16 4.79086 14.2091 3 12 3C9.79086 3 8 4.79086 8 7C8 9.20914 9.79086 11 12 11Z"
                                stroke="#181818" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                        Login
                    </a>
                    @endif

                </div>
                @php
                    $contact=App\Models\Contact::first();
                @endphp
                <div class="mb-notice">
                    <a href="{{ route('contactUs') }}" class="text-need">Need Help?</a>
                </div>
                <div class="mb-contact">
                    <p class="text-caption-1">{{ $contact->address }}</p>
                    <a href="{{ route('contactUs') }}" class="tf-btn-default text-btn-uppercase">GET DIRECTION<i
                            class="icon-arrowUpRight"></i></a>
                </div>
                <ul class="mb-info">
                    <li>
                        <i class="icon icon-mail"></i>
                        <p>{{ $contact->email }}</p>
                    </li>
                    <li>
                        <i class="icon icon-phone"></i>
                        <p>{{ $contact->phone }}</p>
                    </li>
                </ul>
            </div>
        </div>

    </div>
</div>
<!-- /mobile menu -->

<!-- Categories -->
{{-- <div class="offcanvas offcanvas-start canvas-filter canvas-categories" id="shopCategories">
    <div class="canvas-wrapper">
        <div class="canvas-header">
            <span class="icon-left icon-filter"></span>
            <h5>Categories</h5>
            <span class="icon-close icon-close-popup" data-bs-dismiss="offcanvas" aria-label="Close"></span>
        </div>
        <div class="canvas-body">
            <div class="wd-facet-categories">
                <div role="dialog" class="facet-title collapsed" data-bs-target="#forWomen"
                    data-bs-toggle="collapse" aria-expanded="true" aria-controls="forWomen">
                    <img class="avt" src="{{ asset('frontend') }}/images/avatar/women.jpg" alt="avt">
                    <span class="title">For Women</span>
                    <span class="icon icon-arrow-down"></span>
                </div>
                <div id="forWomen" class="collapse">
                    <ul class="facet-body">
                        <li>
                            <a href="#" class="item link"><img class="avt"
                                    src="{{ asset('frontend') }}/images/avatar/new-in.jpg" alt="avt"><span
                                    class="title-sub text-caption-1 text-secondary">New in</span></a>
                        </li>
                        <li>
                            <a href="#" class="item link"><img class="avt"
                                    src="{{ asset('frontend') }}/images/avatar/promotion.jpg" alt="avt"><span
                                    class="title-sub text-caption-1 text-secondary">Promotion</span></a>
                        </li>
                        <li>
                            <a href="#" class="item link"><img class="avt"
                                    src="{{ asset('frontend') }}/images/avatar/clothing.jpg" alt="avt"><span
                                    class="title-sub text-caption-1 text-secondary">Clothing</span></a>
                        </li>
                        <li>
                            <a href="#" class="item link"><img class="avt"
                                    src="{{ asset('frontend') }}/images/avatar/shoes.jpg" alt="avt"><span
                                    class="title-sub text-caption-1 text-secondary">Shoes</span></a>
                        </li>
                        <li>
                            <a href="#" class="item link"><img class="avt"
                                    src="{{ asset('frontend') }}/images/avatar/bags.jpg" alt="avt"><span
                                    class="title-sub text-caption-1 text-secondary">Bags</span></a>
                        </li>
                        <li>
                            <a href="#" class="item link"><img class="avt"
                                    src="{{ asset('frontend') }}/images/avatar/accessories.jpg"
                                    alt="avt"><span
                                    class="title-sub text-caption-1 text-secondary">Accessories</span></a>
                        </li>
                        <li>
                            <a href="#" class="item link"><img class="avt"
                                    src="{{ asset('frontend') }}/images/avatar/jewelry.jpg" alt="avt"><span
                                    class="title-sub text-caption-1 text-secondary">Jewelry</span></a>
                        </li>
                    </ul>
                </div>
            </div>
            <div class="wd-facet-categories">
                <div role="dialog" class="facet-title collapsed" data-bs-target="#forMen"
                    data-bs-toggle="collapse" aria-expanded="true" aria-controls="forMen">
                    <img class="avt" src="{{ asset('frontend') }}/images/avatar/men.jpg" alt="avt">
                    <span class="title">For Men</span>
                    <span class="icon icon-arrow-down"></span>
                </div>
                <div id="forMen" class="collapse">
                    <ul class="facet-body">
                        <li>
                            <a href="#" class="item link"><img class="avt"
                                    src="{{ asset('frontend') }}/images/avatar/men.jpg" alt="avt"><span
                                    class="title-sub text-caption-1 text-secondary">Men</span></a>
                        </li>
                        <li>
                            <a href="#" class="item link"><img class="avt"
                                    src="{{ asset('frontend') }}/images/avatar/men.jpg" alt="avt"><span
                                    class="title-sub text-caption-1 text-secondary">Men</span></a>
                        </li>
                    </ul>
                </div>
            </div>
            <div class="wd-facet-categories">
                <div role="dialog" class="facet-title collapsed" data-bs-target="#forKid"
                    data-bs-toggle="collapse" aria-expanded="true" aria-controls="forKid">
                    <img class="avt" src="{{ asset('frontend') }}/images/avatar/kid.jpg" alt="avt">
                    <span class="title">For Kid</span>
                    <span class="icon icon-arrow-down"></span>
                </div>
                <div id="forKid" class="collapse">
                    <ul class="facet-body">
                        <li>
                            <a href="#" class="item link"><img class="avt"
                                    src="{{ asset('frontend') }}/images/avatar/kid.jpg" alt="avt"><span
                                    class="title-sub text-caption-1 text-secondary">Kid</span></a>
                        </li>
                        <li>
                            <a href="#" class="item link"><img class="avt"
                                    src="{{ asset('frontend') }}/images/avatar/kid.jpg" alt="avt"><span
                                    class="title-sub text-caption-1 text-secondary">Kid</span></a>
                        </li>
                    </ul>
                </div>
            </div>
            <div class="wd-facet-categories">
                <div role="dialog" class="facet-title collapsed" data-bs-target="#accessories"
                    data-bs-toggle="collapse" aria-expanded="true" aria-controls="accessories">
                    <img class="avt" src="{{ asset('frontend') }}/images/avatar/accessories.jpg"
                        alt="avt">
                    <span class="title">Accessories</span>
                    <span class="icon icon-arrow-down"></span>
                </div>
                <div id="accessories" class="collapse">
                    <ul class="facet-body">
                        <li>
                            <a href="#" class="item link"><img class="avt"
                                    src="{{ asset('frontend') }}/images/avatar/accessories.jpg"
                                    alt="avt"><span
                                    class="title-sub text-caption-1 text-secondary">Accessories</span></a>
                        </li>
                        <li>
                            <a href="#" class="item link"><img class="avt"
                                    src="{{ asset('frontend') }}/images/avatar/accessories.jpg"
                                    alt="avt"><span
                                    class="title-sub text-caption-1 text-secondary">Accessories</span></a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div> --}}
<!-- /Categories -->


<!-- quickView -->
<div class="modal fullRight fade modal-quick-view" id="quickView">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="tf-quick-view-image">
                <div class="wrap-quick-view wrapper-scroll-quickview">
                    <div class="quickView-item item-scroll-quickview" data-scroll-quickview="beige">
                        <img class="lazyload" data-src="{{ asset('frontend') }}/images/products/womens/women-1.jpg"
                            src="{{ asset('frontend') }}/images/products/womens/women-1.jpg" alt="">
                    </div>
                    <div class="quickView-item item-scroll-quickview" data-scroll-quickview="beige">
                        <img class="lazyload" data-src="{{ asset('frontend') }}/images/products/womens/women-2.jpg"
                            src="{{ asset('frontend') }}/images/products/womens/women-2.jpg" alt="">
                    </div>
                    <div class="quickView-item item-scroll-quickview" data-scroll-quickview="gray">
                        <img class="lazyload" data-src="{{ asset('frontend') }}/images/products/womens/women-3.jpg"
                            src="{{ asset('frontend') }}/images/products/womens/women-3.jpg" alt="">
                    </div>
                    <div class="quickView-item item-scroll-quickview" data-scroll-quickview="gray">
                        <img class="lazyload" data-src="{{ asset('frontend') }}/images/products/womens/women-4.jpg"
                            src="{{ asset('frontend') }}/images/products/womens/women-4.jpg" alt="">
                    </div>
                    <div class="quickView-item item-scroll-quickview" data-scroll-quickview="grey">
                        <img class="lazyload" data-src="{{ asset('frontend') }}/images/products/womens/women-19.jpg"
                            src="{{ asset('frontend') }}/images/products/womens/women-19.jpg" alt="">
                    </div>
                    <div class="quickView-item item-scroll-quickview" data-scroll-quickview="grey">
                        <img class="lazyload" data-src="{{ asset('frontend') }}/images/products/womens/women-20.jpg"
                            src="{{ asset('frontend') }}/images/products/womens/women-20.jpg" alt="">
                    </div>
                </div>
            </div>
            <div class="wrap">
                <div class="header">
                    <h5 class="title">Quick View</h5>
                    <span class="icon-close icon-close-popup" data-bs-dismiss="modal"></span>
                </div>
                <div class="tf-product-info-list">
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
                                <h5 class="price-on-sale font-2">$79.99</h5>
                                <div class="compare-at-price font-2">$98.99</div>
                                <div class="badges-on-sale text-btn-uppercase">
                                    -25%
                                </div>
                            </div>
                            <p>The garments labelled as Committed are products that have been produced using sustainable
                                fibres or processes, reducing their environmental impact.</p>
                            <div class="tf-product-info-liveview">
                                <i class="icon icon-eye"></i>
                                <p class="text-caption-1"><span class="liveview-count">28</span> people are viewing
                                    this right now</p>
                            </div>
                        </div>
                    </div>
                    <div class="tf-product-info-choose-option">
                        <div class="variant-picker-item">
                            <div class="variant-picker-label mb_12">
                                Colors:<span class="text-title variant-picker-label-value">Beige</span>
                            </div>
                            <div class="variant-picker-values">
                                <input id="values-beige1" type="radio" name="color2" checked>
                                <label
                                    class="hover-tooltip tooltip-bot radius-60 color-btn btn-scroll-quickview active"
                                    data-slide="0" data-price="79.99" for="values-beige1" data-value="Beige"
                                    data-scroll-quickview="beige">
                                    <span class="btn-checkbox bg-color-beige1"></span>
                                    <span class="tooltip">Beige</span>
                                </label>
                                <input id="values-gray1" type="radio" name="color2">
                                <label class="hover-tooltip tooltip-bot radius-60 color-btn btn-scroll-quickview"
                                    data-slide="1" data-price="79.99" for="values-gray1" data-value="Gray"
                                    data-scroll-quickview="gray">
                                    <span class="btn-checkbox bg-color-gray"></span>
                                    <span class="tooltip">Gray</span>
                                </label>
                                <input id="values-grey1" type="radio" name="color2">
                                <label class="hover-tooltip tooltip-bot radius-60 color-btn btn-scroll-quickview"
                                    data-slide="2" data-price="89.99" for="values-grey1" data-value="Grey"
                                    data-scroll-quickview="grey">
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
                                <a class="size-guide text-title link show-size-guide">Size Guide</a>
                            </div>
                            <div class="variant-picker-values gap12">
                                <input type="radio" name="size2" id="values-s1">
                                <label class="style-text size-btn" for="values-s1" data-value="S">
                                    <span class="text-title">S</span>
                                </label>
                                <input type="radio" name="size2" id="values-m1">
                                <label class="style-text size-btn" for="values-m1" data-value="M">
                                    <span class="text-title">M</span>
                                </label>
                                <input type="radio" name="size2" id="values-l1" checked>
                                <label class="style-text size-btn" for="values-l1" data-value="L"
                                    data-price="89.99">
                                    <span class="text-title">L</span>
                                </label>
                                <input type="radio" name="size2" id="values-xl1">
                                <label class="style-text size-btn" for="values-xl1" data-value="XL"
                                    data-price="89.99">
                                    <span class="text-title">XL</span>
                                </label>
                            </div>
                        </div>
                        <div class="tf-product-info-quantity">
                            <div class="title mb_12">Quantity:</div>
                            <div class="wg-quantity">
                                <span class="btn-quantity btn-decrease">-</span>
                                <input class="quantity-product" type="text" name="number" value="1">
                                <span class="btn-quantity btn-increase">+</span>
                            </div>
                        </div>
                        <div>
                            <div class="tf-product-info-by-btn mb_10">
                                <a class="btn-style-2 flex-grow-1 text-btn-uppercase fw-6 show-shopping-cart"><span>Add
                                        to cart -&nbsp;</span><span class="tf-qty-price total-price">$79.99</span></a>
                                <a href="#compare" data-bs-toggle="offcanvas" aria-controls="compare"
                                    class="box-icon hover-tooltip compare btn-icon-action show-compare">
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
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>
<!-- /quickView -->

<!-- shoppingCart -->
<div class="modal fullRight fade modal-shopping-cart" id="shoppingCart">
    <div class="modal-dialog">
        <div class="modal-content">

            <div class="d-flex flex-column flex-grow-1 h-100">
                <div class="header">
                    <h5 class="title">Shopping Cart</h5>
                    <span class="icon-close icon-close-popup" data-bs-dismiss="modal"></span>
                </div>
                @php
    $cartItems = collect(session('cart', []));
           @endphp
                <div class="wrap">
                    @if($cartItems->isNotEmpty())
                    <div class="tf-mini-cart-threshold">
                        <div class="tf-progress-bar">
                            <div class="value" style="width: 0%;" data-progress="75">
                                <i class="icon icon-shipping"></i>
                            </div>
                        </div>
                        <div class="text-caption-1">
                            Congratulations! You've got free shipping!
                        </div>
                    </div>
                    @endif
                    <div class="tf-mini-cart-wrap">
                        <div class="tf-mini-cart-main">
                            <div class="tf-mini-cart-sroll">
                                <div class="tf-mini-cart-items">
                                    @if($cartItems->isNotEmpty())

                                    @php
                                     $grandTotal = 0;
                                   @endphp
                                    @foreach($cartItems as $item)
                                    @php
                                    $quantity = $item['quantity'];
                                    $price = $item['price'];
                                    $totalPrice = $quantity * $price;
                                    $grandTotal += $totalPrice;
                                @endphp
                                     <div class="tf-mini-cart-item file-delete">
                                        <div class="tf-mini-cart-image">
                                            <img class="lazyload"
                                                data-src="{{ asset('storage/'. $item['image_1']) }}"
                                                src="{{ asset('storage/'. $item['image_2']) }}"
                                                alt="">
                                        </div>
                                        <div class="tf-mini-cart-info flex-grow-1">
                                            <div
                                                class="mb_12 d-flex align-items-center justify-content-between flex-wrap gap-12">
                                                <div class="text-title"><a href="{{ route('product.details',$item['slug']) }}"
                                                        class="link text-line-clamp-1">{{ $item['name'] }}</a></div>
                                                <div class="text-button tf-btn-remove remove cart-btn"
                                                data-product-id="{{ $item['product_id'] }}"
                                                data-product-size="{{$item['size']}}">Remove</div>
                                            </div>
                                            <div
                                                class="d-flex align-items-center justify-content-between flex-wrap gap-12">
                                                <div class="text-secondary-2">{{ $item['size'] }}</div>

                                                <div class="text-button">{{ $item['quantity'] }}X{{ $item['price'] }}PKR</div>
                                            </div>
                                        </div>
                                    </div>
                                    @endforeach
                                    @else
                                    <h5 class="d-flex justify-content-center">No Cart Added</h5>
                                    @endif
                                </div>
                            </div>
                        </div>
                        <div class="tf-mini-cart-bottom">

                            <div class="tf-mini-cart-bottom-wrap">
                                <div class="tf-cart-totals-discounts">
                                    <h5>Subtotal</h5>
                                    <h5 class="tf-totals-total-value">Rs.{{ $grandTotal ?? '0'}}</h5>
                                </div>
                                @if(session()->has('cart') && !empty(session('cart')))

                                <div class="tf-cart-checkbox">
                                    <div class="tf-checkbox-wrapp">
                                        <input class="" type="checkbox" id="CartDrawer-Form_agree"
                                            name="agree_checkbox" checked>
                                        <div>
                                            <i class="icon-check"></i>
                                        </div>
                                    </div>
                                    <label for="CartDrawer-Form_agree">
                                        I agree with
                                        <a href="#" title="Terms of Service">Terms & Conditions</a>
                                    </label>
                                </div>
                                <div class="tf-mini-cart-view-checkout">
                                    <a href="{{ route('shoppingCart') }}"
                                        class="tf-btn w-100 btn-white radius-4 has-border"><span class="text">View
                                            cart</span></a>
                                    <a href="{{ route('checkout') }}" class="tf-btn w-100 btn-fill radius-4"><span
                                            class="text">Check Out</span></a>
                                </div>
                                <div class="text-center">
                                    <a class="link text-btn-uppercase" href="{{ route('product.shop') }}">Or continue
                                        shopping</a>
                                </div>
                                @endif
                            </div>
                        </div>


                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- /shoppingCart -->

<!-- wishlist -->

<!-- /wishlist -->

<!-- size-guide -->
<div class="modal fade modal-size-guide" id="size-guide">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content widget-tabs style-2">
            <div class="header d-flex justify-content-between align-items-center p-3">
                <ul class="widget-menu-tab list-unstyled mb-0 d-flex">
                    <li class="item-title active">
                        <span class="inner text-button">Size Guide</span>
                    </li>
                </ul>
                <span class="icon-close icon-close-popup" data-bs-dismiss="modal"></span>
            </div>
            <div class="wrap p-3">
                <div class="widget-content-tab">
                    <div class="widget-content-inner active">
                        <div class="tab-size text-center">
                            <img src="{{asset('frontend/size_guide.jpg')}}" alt="Size Guide" class="img-fluid rounded shadow">
                        </div>
                    </div>
                </div>
            </div>
        </div>


    </div>
</div>
<!-- /size-guide -->

<!-- compare -->

<!-- /compare -->

<!-- quickAdd -->

