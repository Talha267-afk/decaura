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
                <a href="javascript:void(0);" class="box-icon wishlist btn-icon-action">
                    <span class="icon icon-heart"></span>
                    <span class="tooltip">Wishlist</span>
                </a>
                <a href="#quickView" data-bs-toggle="modal" class="box-icon quickview tf-btn-loading">
                    <span class="icon icon-eye"></span>
                    <span class="tooltip">Quick View</span>
                </a>
            </div>
            <div class="list-btn-main">
                <a href="#shoppingCart" data-bs-toggle="modal" class="btn-main-product">Add To Cart</a>
            </div>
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
