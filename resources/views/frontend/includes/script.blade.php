<script type="text/javascript" src="{{ asset('frontend') }}/js/bootstrap.min.js"></script>
<script type="text/javascript" src="{{ asset('frontend') }}/js/jquery.min.js"></script>
<script type="text/javascript" src="{{ asset('frontend') }}/js/swiper-bundle.min.js"></script>
<script type="text/javascript" src="{{ asset('frontend') }}/js/carousel.js"></script>
<script type="text/javascript" src="{{ asset('frontend') }}/js/bootstrap-select.min.js"></script>
<script type="text/javascript" src="{{ asset('frontend') }}/js/lazysize.min.js"></script>
<script type="text/javascript" src="{{ asset('frontend') }}/js/count-down.js"></script>
<script type="text/javascript" src="{{ asset('frontend') }}/js/wow.min.js"></script>
<script type="text/javascript" src="{{ asset('frontend') }}/js/multiple-modal.js"></script>
<script type="text/javascript" src="{{ asset('frontend') }}/js/main.js"></script>
<script type="text/javascript" src="{{ asset('frontend') }}/js/popup.js"></script>

<script src="{{ asset('admin') }}/assets/js/jquery.growl.js"></script>
<script src="{{ asset('admin') }}/assets/js/ajax.js"></script>
{{-- <script src="{{asset('frontend')}}/js/sibforms.js"></script> --}}
<script>
    $('#addSubscription').on("submit", function(e) {
        e.preventDefault();
        const form = $(this);
        const submitButton = form.find('button[type="submit"]');

        ajaxCall('{{ route('subscription') }}', form.serialize(), function(response) {
            if (response.success) {
                form[0].reset();

            }
        }, submitButton);
    });
</script>
<script>
    $('#subscriptionAdd').on("submit", function(e) {
        e.preventDefault();
        const form = $(this);
        const submitButton = form.find('button[type="submit"]');

        ajaxCall('{{ route('subscription') }}', form.serialize(), function(response) {
            if (response.success) {
                form[0].reset();

            }
        }, submitButton);
    });
</script>
<script>
    window.REQUIRED_CODE_ERROR_MESSAGE = 'Please choose a country code';
    window.LOCALE = 'en';
    window.EMAIL_INVALID_MESSAGE = window.SMS_INVALID_MESSAGE =
        "The information provided is invalid. Please review the field format and try again.";

    window.REQUIRED_ERROR_MESSAGE = "This field cannot be left blank. ";

    window.GENERIC_INVALID_MESSAGE =
        "The information provided is invalid. Please review the field format and try again.";

    window.translation = {
        common: {
            selectedList: '{quantity} list selected',
            selectedLists: '{quantity} lists selected'
        }
    };

    var AUTOHIDE = Boolean(0);
</script>
<script>
    document.querySelectorAll(".box-nav-ul .menu-item a").forEach(link => {
        if (link.href === window.location.href) {
            document.querySelector(".box-nav-ul .active")?.classList.remove("active");
            link.parentElement.classList.add("active");
        }
    });
</script>

<script>


$(document).ready(function() {
    $(".cart-btn").on("click", function() {
        let button = $(this);
        let productId = button.data("product-id");

        // Check if it's a remove action
        let isRemoveAction = button.hasClass("remove");

        let selectedSize = isRemoveAction ? button.data("product-size") : $("input[name='size1']:checked").val();
        let quantity = isRemoveAction ? 1 : $("input[name='quantity']").val(); // Quantity isn't needed when removing
        let selectedPrice = this.getAttribute('data-price');


        // If adding to cart, ensure size is selected
        if (!selectedSize && !isRemoveAction) {
            $.growl.warning({ message: "Please select a size!" });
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
                if (response.success === 'true') {
                    $.growl.notice({ message: "Added to Cart!" });
                } else if (response.success === 'false') {
                    $.growl.warning({ message: "Removed from Cart!" });
                    button.closest(".cart-item").remove(); // Remove item from UI if needed
                }
            },
            error: function() {
                $.growl.error({ message: "Something went wrong!" });
            }
        });
    });
});






$(document).ready(function() {
    $(".wishlist-btn").on("click", function() {
        let button = $(this);
        let productId = button.data("product-id");

        $.ajax({
            url: "{{ route('wishlistPost') }}",
            type: "POST",
            data: {
                product_id: productId,
                _token: "{{ csrf_token() }}"
            },
            success: function(response) {
                if (response.message === "Wishlist Added") {
                    button.addClass("selected");
                    $.growl.notice({ message: "Added to Wishlist!" });

                } else if (response.message === "Wishlist Removed") {
                    button.removeClass("selected");
                    $.growl.warning({ message: "Removed from Wishlist!" });

                }
            },
            error: function() {
                $.growl.error({ message: "Something went wrong!" });
            }
        });
    });
});

</script>
