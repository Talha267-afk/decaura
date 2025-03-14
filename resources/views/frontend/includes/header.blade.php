@php
    $contactInfo = App\Models\Contact::first();
    $saleBar = App\Models\SaleBar::first();
@endphp
<style>
    .menu-item .item-link:hover,
    .menu-item.active .item-link {
        color: #747474 !important;
    }
    .sale-bar{
        font-weight:600;
        font-size:18px;
        color: #FFFFFF;
        background-color: #181818;
        word-spacing: 3px;
        letter-spacing: 1px;
    }
</style>
@if ($saleBar->title ?? '')
    <marquee scrollamount="10" class="py-1 text-uppercase sale-bar">{{ $saleBar->title ?? '' }}</marquee>
@else
@endif
{{-- <div class="tf-topbar bg-main">
    <div class="container">
        <div class="tf-topbar_wrap d-flex align-items-center justify-content-center justify-content-xl-between">
            <ul class="topbar-left">
                <li><a class="text-caption-1 text-white"
                    href="tel:{{ $contactInfo->phone ?? '' }}">{{ $contactInfo->phone ?? '' }}</a></li>
                <li>
                    <a class="text-caption-1 text-white" href="mailto:{{ $contactInfo->email ?? '' }}">
                        {{ $contactInfo->email ?? '' }}
                    </a>
                </li>
            </ul>
        </div>
    </div>
</div> --}}
<!-- /Top Bar -->
<!-- Header -->
<header id="header" class="header-default">
    <div class="container">
        <div class="row wrapper-header align-items-center">
            <div class="col-md-4 col-3 d-xl-none">
                <a href="#mobileMenu" class="mobile-menu" data-bs-toggle="offcanvas" aria-controls="mobileMenu">
                    <i class="icon icon-categories"></i>
                </a>
            </div>
            <div class="col-xl-3 col-md-4 col-6">
                <a href="{{ route('home') }}">
                    <img src="{{ asset('frontend') }}/images/logo/logo.png" alt="logo" style="height: 50px">
                </a>
            </div>

            {{-- @php
                $productNewArrival = App\Models\Category::whereHas('category', function ($query) {
            $query->where('category', 'New Arrival');
        })->with('category')->limit(8)->get();

        $productBestSeller = App\Models\Product::whereHas('category', function ($query) {
            $query->where('category', 'Best Seller');
        })->with('category')->limit(8)->get();

        $productOnSale = App\Models\Product::whereHas('category', function ($query) {
            $query->where('category', 'On Sale');
        })->with('category')->limit(8)->get();
            @endphp --}}
            @php
                $newArrivals = App\Models\Product::where('new_arrival', 1)->get();
                $bestSellers = App\Models\Product::where('best_seller', 1)->get();
                $onSales = App\Models\Product::where('on_sale', 1)->get();
            @endphp
            <div class="col-xl-6 d-none d-xl-block">
                <nav class="box-navigation text-center">
                    <ul class="box-nav-ul d-flex align-items-center justify-content-center">
                        <li class="menu-item active">
                            <a href="{{ route('home') }}" class="item-link">Home</a>
                        </li>
                        @if ($newArrivals->isNotEmpty())
                            <li class="menu-item">
                                <a href="{{ route('product.shop', 'new-arrival') }}" class="item-link">
                                    New Arrival
                                </a>
                            </li>
                        @endif

                        @if ($bestSellers->isNotEmpty())
                            <li class="menu-item">
                                <a href="{{ route('product.shop', 'best-seller') }}" class="item-link">
                                    Best Seller
                                </a>
                            </li>
                        @endif

                        @if ($onSales->isNotEmpty())
                            <li class="menu-item">
                                <a href="{{ route('product.shop', 'on-sale') }}" class="item-link">
                                    On Sale
                                </a>
                            </li>
                        @endif
                        @php
                            $categories = App\Models\Category::get();
                        @endphp <li class="menu-item">
                            <a href="#" class="item-link">Categories<i class="icon icon-arrow-down"></i></a>
                            <div class="sub-menu">
                                <div class="container">
                                    <div class="row">
                                        <div class="col-lg-12">
                                            <div class="mega-menu-item">
                                                <div class="menu-heading">Canvas</div>
                                                <ul class="menu-list">
                                                    @foreach ($categories as $category)
                                                        <li><a href="{{ route('product.shop', $category->slug) }}"
                                                                class="menu-link-text">{{ $category->category ?? '' }}</a>
                                                        </li>
                                                    @endforeach
                                                </ul>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </div>
                        </li>

                        <li class="menu-item">
                            <a href="{{ route('product.shop') }}" class="item-link">Shop</a>
                        </li>
                        <li class="menu-item">
                            <a href="{{ route('contactUs') }}" class="item-link">Contact Us</a>
                        </li>


                    </ul>
                </nav>
            </div>
            <div class="col-xl-3 col-md-4 col-3">
                <ul class="nav-icon d-flex justify-content-end align-items-center">
                    {{-- <li class="nav-search"><a href="#search" data-bs-toggle="modal" class="nav-icon-item">
                            <svg class="icon" width="24" height="24" viewBox="0 0 24 24" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M11 19C15.4183 19 19 15.4183 19 11C19 6.58172 15.4183 3 11 3C6.58172 3 3 6.58172 3 11C3 15.4183 6.58172 19 11 19Z"
                                    stroke="#181818" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                <path d="M21.35 21.0004L17 16.6504" stroke="#181818" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </a>
                    </li> --}}
                    <li class="nav-account">
                        <a href="#" class="nav-icon-item">
                            <svg class="icon" width="24" height="24" viewBox="0 0 24 24" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M20 21V19C20 17.9391 19.5786 16.9217 18.8284 16.1716C18.0783 15.4214 17.0609 15 16 15H8C6.93913 15 5.92172 15.4214 5.17157 16.1716C4.42143 16.9217 4 17.9391 4 19V21"
                                    stroke="#181818" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                <path
                                    d="M12 11C14.2091 11 16 9.20914 16 7C16 4.79086 14.2091 3 12 3C9.79086 3 8 4.79086 8 7C8 9.20914 9.79086 11 12 11Z"
                                    stroke="#181818" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </a>
                        <div class="dropdown-account dropdown-login">
                            <div class="sub-top">
                                @if (Auth::user())
                                    <a href="{{ route('logout') }}" class="tf-btn btn-reset">Logout</a>
                                @else
                                    <a href="{{ route('login') }}" class="tf-btn btn-reset">Login</a>
                                @endif
                                <p class="text-center text-secondary-2">Don’t have an account? <a
                                        href="{{ route('signup') }}">Register</a></p>
                            </div>

                        </div>
                    </li>
                    @if(Auth::check())
                    <li class="nav-wishlist"><a href="{{ route('wishlist') }}" class="nav-icon-item">
                            <svg class="icon" width="24" height="24" viewBox="0 0 24 24" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M20.8401 4.60987C20.3294 4.09888 19.7229 3.69352 19.0555 3.41696C18.388 3.14039 17.6726 2.99805 16.9501 2.99805C16.2276 2.99805 15.5122 3.14039 14.8448 3.41696C14.1773 3.69352 13.5709 4.09888 13.0601 4.60987L12.0001 5.66987L10.9401 4.60987C9.90843 3.57818 8.50915 2.99858 7.05012 2.99858C5.59109 2.99858 4.19181 3.57818 3.16012 4.60987C2.12843 5.64156 1.54883 7.04084 1.54883 8.49987C1.54883 9.95891 2.12843 11.3582 3.16012 12.3899L4.22012 13.4499L12.0001 21.2299L19.7801 13.4499L20.8401 12.3899C21.3511 11.8791 21.7565 11.2727 22.033 10.6052C22.3096 9.93777 22.4519 9.22236 22.4519 8.49987C22.4519 7.77738 22.3096 7.06198 22.033 6.39452C21.7565 5.72706 21.3511 5.12063 20.8401 4.60987V4.60987Z"
                                    stroke="#181818" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" />
                            </svg>
                        </a>
                    </li>
                    @endif
                    @php
                       $cartItems = collect(session('cart', []));
                       $count = $cartItems->count();

                    @endphp
                    <li class="nav-cart"><a href="#shoppingCart" data-bs-toggle="modal" class="nav-icon-item">
                            <svg class="icon" width="24" height="24" viewBox="0 0 24 24" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M16.5078 10.8734V6.36686C16.5078 5.17166 16.033 4.02541 15.1879 3.18028C14.3428 2.33514 13.1965 1.86035 12.0013 1.86035C10.8061 1.86035 9.65985 2.33514 8.81472 3.18028C7.96958 4.02541 7.49479 5.17166 7.49479 6.36686V10.8734M4.11491 8.62012H19.8877L21.0143 22.1396H2.98828L4.11491 8.62012Z"
                                    stroke="#181818" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" />
                            </svg>
                            <span class="count-box">{{ $count }}</span></a>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</header>
