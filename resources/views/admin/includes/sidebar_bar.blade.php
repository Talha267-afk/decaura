<div class="left-side-menu">

    <div class="slimscroll-menu">

        <!--- Sidemenu -->
        <div id="sidebar-menu">

            <ul class="metismenu" id="side-menu">

                <li class="menu-title">Navigation</li>

                <li>
                    <a href="{{route('admin.dashboard')}}" class="waves-effect waves-light">
                        <i class="mdi mdi-view-dashboard"></i>
                        <span> Dashboard </span>
                    </a>

                </li>

                <li>
                    <a href="javascript: void(0);" class="waves-effect waves-light">
                        <i class=" fas fa-home"></i>
                        <span> Home</span>
                        <span class="menu-arrow"></span>
                    </a>
                    <ul class="nav-second-level" aria-expanded="false">
                        <li><a href="{{route('admin.banner.list')}}">Banner</a></li>
                        <li><a href="{{route('admin.testimonial.list')}}">Testimonial</a></li>
                        <li><a href="{{route('admin.socialLinks.add')}}">Social Links</a></li>

                    </ul>
                </li>

                <li>
                    <a href="javascript: void(0);" class="waves-effect waves-light">
                        <i class="  fab fa-product-hunt"></i>
                        <span> Shop</span>
                        <span class="menu-arrow"></span>
                    </a>
                    <ul class="nav-second-level" aria-expanded="false">
                        <li><a href="{{route('admin.category.list')}}">Categories</a></li>
                        <li><a href="{{route('admin.size.list')}}">Sizes</a></li>
                        <li><a href="{{route('admin.product.list')}}">Product</a></li>
                        <li><a href="{{route('admin.product.reviewList')}}">Product Reviews</a></li>


                    </ul>
                </li>
                <li>
                    <a href="{{route('admin.order.list')}}" class="waves-effect waves-light">
                        <i class="  mdi mdi-border-all"></i>
                        <span> Orders </span>
                    </a>
                </li>
                <li>
                    <a href="{{route('admin.contactInfo.add')}}" class="waves-effect waves-light">
                        <i class=" typcn typcn-contacts"></i>
                        <span> Contact Info </span>
                    </a>
                </li>

                <li>
                    <a href="{{route('admin.subscription.list')}}" class="waves-effect waves-light">
                        <i class=" mdi mdi-newspaper"></i>
                        <span> Subscriptions </span>
                    </a>
                </li>

                <li>
                    <a href="{{route('admin.saleBar.add')}}" class="waves-effect waves-light">
                        <i class=" mdi mdi-sale"></i>
                        <span> Sale Bar </span>
                    </a>
                </li>

                <li>
                    <a href="{{route('admin.userMessage.list')}}" class="waves-effect waves-light">
                        <i class=" mdi mdi-message-processing-outline"></i>
                        <span> User Message </span>
                    </a>

                </li>





            </ul>

        </div>
        <!-- End Sidebar -->

        <div class="clearfix"></div>

        <div class="help-box">
            <h5 class="text-muted mt-0">For Help ?</h5>
            <p class=""><span class="text-info">Email:</span>
                <br /> support@support.com
            </p>
            <p class="mb-0"><span class="text-info">Call:</span>
                <br /> (+123) 123 456 789
            </p>
        </div>

    </div>
    <!-- Sidebar -left -->

</div>
