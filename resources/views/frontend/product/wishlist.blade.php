@extends('frontend.layout.layout')
@section('title','My Wishlists')
@section('body')
<style>
    .wishlist-btn .icon-heart {
    color: white;
    transition: color 0.3s ease;
}

.wishlist-btn.selected .icon-heart {
    color: red;
}


</style>
<div class="page-title" style="background-image: url({{asset('frontend/images/')}}/section/page-title.jpg);">
    <div class="container">
        <h3 class="heading text-center">Your Wishlist</h3>
        <ul class="breadcrumbs d-flex align-items-center justify-content-center">
            <li><a class="link" href="index.html">Homepage</a></li>
            <li><i class="icon-arrRight"></i></li>
            <li><a class="link" href="shop-default-grid.html">Shop</a></li>
            <li><i class="icon-arrRight"></i></li>
            <li>Wishlist</li>
        </ul>
    </div>
</div>
<!-- /page-title -->
<!-- Section product -->
<section class="flat-spacing">
    <div class="container">
        <div class="tf-grid-layout tf-col-2 md-col-3 xl-col-4">
            <!-- card product 1 -->

            @if($wishlistItems->isNotEmpty())
            @foreach($wishlistItems as $item)
            @php
            $newPrice = json_decode($item->product->new_price, true);
            // @dd($newPrice);
                   $firstValue = collect($newPrice)->first();
            $price = json_decode($item->product->price, true);
            $secondValue=collect($price)->first();


   @endphp
            <div class="card-product wow fadeInUp" data-wow-delay="0s" data-availability="Out of stock" data-brand="adidas">
                <div class="card-product-wrapper">
                    <a href="{{ route('product.details',$item->product->slug) }}" class="product-img">
                        <img class="lazyload img-product"
                         data-src="{{asset('storage/'. $item->product->image_1)}}"
                         src="{{asset('storage/'. $item->product->image_1)}}" alt="image-product">
                        <img class="lazyload img-hover"
                        data-src="{{asset('storage/'. $item->product->image_2)}}"
                        src="{{asset('storage/'. $item->product->image_2)}}" alt="image-product">
                    </a>
                    <div class="list-product-btn">

                        <a href="javascript:void(0);"
   class="box-icon btn-icon-action wishlist-btn {{ $item->product->isInWishlist() ? 'selected' : '' }}"
   data-product-id="{{ $item->product->id }}">
    <span class="icon icon-heart"></span>
    <span class="tooltip">Wishlist</span>
</a>
                    </div>
                    <div class="list-btn-main">
                        <a href="{{ route('product.details',$item->product->slug) }}"  class="btn-main-product">View Product</a>
                                       </div>
               </div>

               <div class="card-product-info">
                    <a href="{{ route('product.details', $item->product->slug) }}" class="title link">{{$item->product->name}}</a>
                    <div class="tf-product-info-desc">
                        <div class="tf-product-info-price">
                            @if ($item->product->price)
                            <p style="font-size: 17px; font-weight:600" class="price-on-sale font-2 ">PKR {{$firstValue}}</p>
                            @else
                            <p class="price-on-sale font-2">PKR {{$secondValue}}</p>
                            @endif


                            @if ($item->product->sale)
                            <p class="compare-at-price font-2">PKR {{$secondValue}}</>
                            @else
                            @endif
                            <div class="badges-on-sale text-btn-uppercase">
                                @if ($item->product->sale)
                                -{{$item->product->sale}}%
                                @else
                                @endif
                            </div>
                        </div>
                    </div>

                </div>
            </div>
            @endforeach
            @else
            <div class="d-flex justify-content-center">
                <h3 >No Wishlist Found</h3>

            </div>
            @endif



            <!-- pagination -->
            <ul class="wg-pagination justify-content-center">
                <li><a href="#" class="pagination-item text-button">1</a></li>
                <li class="active"><div class="pagination-item text-button">2</div></li>
                <li><a href="#" class="pagination-item text-button">3</a></li>
                <li><a href="#" class="pagination-item text-button"><i class="icon-arrRight"></i></a></li>
            </ul>
        </div>
    </div>
</section>
@endsection
