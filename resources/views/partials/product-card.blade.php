<style>
    .wishlist-btn .icon-heart {
        color: rgb(141, 33, 33);
        transition: color 0.3s ease;
}

.wishlist-btn.selected .icon-heart {
    color: red;
}


</style>
@foreach ($products as $product)
    <div class="card-product wow fadeInUp">
        <div class="card-product-wrapper">
            <a href="{{ route('product.details', $product->slug) }}" class="product-img">
                <img class="lazyload img-product" data-src="{{ asset('storage/' . $product->image_1) }}"
                    src="{{ asset('storage/' . $product->image_1) }}" alt="image-product">
                <img class="lazyload img-hover" data-src="{{ asset('storage/' . $product->image_2) }}"
                    src="{{ asset('storage/' . $product->image_2) }}" alt="image-product">
            </a>
            <div class="list-product-btn">
                @if(Auth::check())
                <a href="javascript:void(0);" class="box-icon btn-icon-action wishlist-btn {{ $product->isInWishlist() ? 'selected' : '' }}"
                    data-product-id="{{ $product->id }}">
                    <span class="icon icon-heart"></span>
                    <span class="tooltip">Wishlist</span>
                </a>
                <a href="javascript:void(0);"
                                        class="box-icon btn-icon-action wishlist-btn {{ $productList->isInWishlist() ? 'selected' : '' }}"
                                        data-product-id="{{ $productList->id }}">
                                         <span class="icon icon-heart"></span>
                                         <span class="tooltip">Wishlist</span>
                                     </a>
                                     @endif

                                     @php
                                                    $cart = auth()->check() ? App\Models\Cart::where('user_id', auth()->id())->pluck('product_id')->toArray() : [];

                                     @endphp
                {{-- <a href="#quickView" data-bs-toggle="modal" class="box-icon quickview tf-btn-loading">
                    <span class="icon icon-eye"></span>
                    <span class="tooltip">Quick View</span>
                </a> --}}
            </div>
            <div class="list-btn-main" >
                <a href="{{ route('product.details',$product->slug) }}"  class="btn-main-product">View Product</a>
            </div>
            {{-- <div class="list-btn-main cart-btn" data-product-id="{{ $productList->id }}">
                <a href="javascript:void(0);" class="btn-main-product toggle-cart">
                    {{ in_array($productList->id, $cart) ? 'Remove from Cart' : 'Add to Cart' }}
                </a>
            </div> --}}
        </div>
        <div class="card-product-info">
            <a href="{{ route('product.details', $product->slug) }}" class="title link">{{ $product->name }}</a>
            <div class="tf-product-info-price">
                @if ($product->sale)
                    <p style="font-size: 17px; font-weight:600" class="price-on-sale font-2">PKR {{ $product->new_price }}</p>
                    <h5 class="compare-at-price font-2">PKR {{ $product->price }}</h5>
                    <div class="badges-on-sale text-btn-uppercase">-{{ $product->sale }}%</div>
                @else
                    <p style="font-size: 17px; font-weight:600" class="price-on-sale font-2">PKR {{ $product->price }}</p>
                @endif
            </div>
        </div>
    </div>
@endforeach
