<x-layout-guests :company="$company">
    <!-- Slider -->
    <div class="tf-slideshow slider-default slider-effect-fade">
        <div dir="ltr" class="swiper tf-sw-slideshow" data-effect="fade" data-preview="1" data-tablet="1" data-mobile="1"
            data-centered="false" data-space="0" data-space-mb="0" data-loop="true" data-auto-play="false">
            <div class="swiper-wrapper">
                <div class="swiper-slide">
                    <div class="wrap-slider">
                        <img src="{{ asset('storage/' . $billboard->image_url) }}" alt="fashion-slideshow">
                        <div class="box-content">
                            <div class="content-slider">
                                <div class="box-title-slider">
                                    {{-- <p class="fade-item fade-item-1 subheading text-btn-uppercase2">Fresh & Bold!</p> --}}
                                    <div class="fade-item fade-item-2 heading title-display">{{ $billboard->title }}
                                    </div>
                                </div>
                                <div class="fade-item fade-item-3 box-btn-slider">
                                    <a href="shop-default-grid.html" class="tf-btn btn-fill"><span
                                            class="text">Explore Collection</span><i
                                            class="icon icon-arrowUpRight"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                {{-- <div class="swiper-slide">
                    <div class="wrap-slider">
                        <img src="{{ asset('guest_assets/images/slider/slider-fashion-classyCove2.jpg') }}"
                            alt="fashion-slideshow">
                        <div class="box-content">
                            <div class="content-slider">
                                <div class="box-title-slider">
                                    <p class="fade-item fade-item-1 subheading text-btn-uppercase2">Fresh & Bold!</p>
                                    <div class="fade-item fade-item-2 heading title-display">Stylist’s Top <br> Picks
                                    </div>
                                </div>
                                <div class="fade-item fade-item-3 box-btn-slider">
                                    <a href="shop-default-grid.html" class="tf-btn btn-fill"><span class="text">Shop
                                            New</span><i class="icon icon-arrowUpRight"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="wrap-slider">
                        <img src="{{ asset('guest_assets/images/slider/slider-fashion-classyCove3.jpg') }}"
                            alt="fashion-slideshow">
                        <div class="box-content">
                            <div class="content-slider">
                                <div class="box-title-slider">
                                    <p class="fade-item fade-item-1 subheading text-btn-uppercase2">Fresh & Bold!</p>
                                    <div class="fade-item fade-item-2 heading title-display">Summer 2024 <br> Trends
                                    </div>
                                </div>
                                <div class="fade-item fade-item-3 box-btn-slider">
                                    <a href="shop-default-grid.html" class="tf-btn btn-fill"><span class="text">Shop
                                            Sale</span><i class="icon icon-arrowUpRight"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div> --}}
            </div>
        </div>
        <div class="wrap-pagination">
            <div class="container">
                <div class="sw-dots sw-pagination-slider type-circle justify-content-center"></div>
            </div>
        </div>
    </div>
    <!-- /Slider -->
    <!-- Categories -->
    <section class="flat-spacing">
        <div class="container">
            <div class="heading-section-2 wow fadeInUp">
                <h3 class="heading">Explore Collections</h3>
                <a href="shop-collection.html" class="btn-line">View All Collection</a>
            </div>
        </div>
        <div class="container-full slider-layout-right wow fadeInUp" data-wow-delay="0.1s">
            <div dir="ltr" class="swiper tf-sw-categories" data-preview="6.2" data-tablet="3.2" data-mobile="2.2"
                data-space-lg="20" data-space-md="20" data-space="15" data-pagination="1" data-pagination-md="1"
                data-pagination-lg="1">
                <div class="swiper-wrapper">
                    <!-- 1 -->
                    @forelse ($categories as $item)
                        <div class="swiper-slide">
                            <div class="collection-position-2 hover-img">
                                <a class="img-style">
                                    <img class="lazyload" data-src="{{ asset('storage/' . $item->image_url) }}"
                                        src="{{ asset('storage/' . $item->image_url) }}" alt="banner-cls">
                                </a>
                                <div class="content">
                                    <a href="shop-collection.html" class="cls-btn">
                                        <h6 class="text">{{ $item->name }}</h6><i
                                            class="icon icon-arrowUpRight"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    @empty
                    @endforelse
                    {{-- <div class="swiper-slide">
                        <div class="collection-position-2 hover-img">
                            <a class="img-style">
                                <img class="lazyload" data-src="{{ asset('guest_assets/images/collections/cls1.jpg') }}"
                                    src="{{ asset('guest_assets/images/collections/cls1.jpg') }}" alt="banner-cls">
                            </a>
                            <div class="content">
                                <a href="shop-collection.html" class="cls-btn">
                                    <h6 class="text">New in</h6><i class="icon icon-arrowUpRight"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                    <!-- 2 -->
                    <div class="swiper-slide">
                        <div class="collection-position-2 hover-img">
                            <a class="img-style">
                                <img class="lazyload" data-src="{{ asset('guest_assets/images/collections/cls2.jpg') }}"
                                    src="{{ asset('guest_assets/images/collections/cls2.jpg') }}" alt="banner-cls">
                            </a>
                            <div class="content">
                                <a href="shop-collection.html" class="cls-btn">
                                    <h6 class="text">Promotion</h6><i class="icon icon-arrowUpRight"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                    <!-- 3 -->
                    <div class="swiper-slide">
                        <div class="collection-position-2 hover-img">
                            <a class="img-style">
                                <img class="lazyload" data-src="{{ asset('guest_assets/images/collections/cls3.jpg') }}"
                                    src="{{ asset('guest_assets/images/collections/cls3.jpg') }}" alt="banner-cls">
                            </a>
                            <div class="content">
                                <a href="shop-collection.html" class="cls-btn">
                                    <h6 class="text">Clothing</h6><i class="icon icon-arrowUpRight"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                    <!-- 4 -->
                    <div class="swiper-slide">
                        <div class="collection-position-2 hover-img">
                            <a class="img-style">
                                <img class="lazyload"
                                    data-src="{{ asset('guest_assets/images/collections/cls4.jpg') }}"
                                    src="{{ asset('guest_assets/images/collections/cls4.jpg') }}" alt="banner-cls">
                            </a>
                            <div class="content">
                                <a href="shop-collection.html" class="cls-btn">
                                    <h6 class="text">Shoes</h6><i class="icon icon-arrowUpRight"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                    <!-- 5 -->
                    <div class="swiper-slide">
                        <div class="collection-position-2 hover-img">
                            <a class="img-style">
                                <img class="lazyload"
                                    data-src="{{ asset('guest_assets/images/collections/cls5.jpg') }}"
                                    src="{{ asset('guest_assets/images/collections/cls5.jpg') }}" alt="banner-cls">
                            </a>
                            <div class="content">
                                <a href="shop-collection.html" class="cls-btn">
                                    <h6 class="text">Bags</h6><i class="icon icon-arrowUpRight"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                    <!-- 6 -->
                    <div class="swiper-slide">
                        <div class="collection-position-2 hover-img">
                            <a class="img-style">
                                <img class="lazyload"
                                    data-src="{{ asset('guest_assets/images/collections/cls6.jpg') }}"
                                    src="{{ asset('guest_assets/images/collections/cls6.jpg') }}" alt="banner-cls">
                            </a>
                            <div class="content">
                                <a href="shop-collection.html" class="cls-btn">
                                    <h6 class="text">Accessories</h6><i class="icon icon-arrowUpRight"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                    <!-- 7 -->
                    <div class="swiper-slide">
                        <div class="collection-position-2 hover-img">
                            <a class="img-style">
                                <img class="lazyload"
                                    data-src="{{ asset('guest_assets/images/collections/cls1.jpg') }}"
                                    src="{{ asset('guest_assets/images/collections/cls1.jpg') }}" alt="banner-cls">
                            </a>
                            <div class="content">
                                <a href="shop-collection.html" class="cls-btn">
                                    <h6 class="text">New in</h6><i class="icon icon-arrowUpRight"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                    <!-- 8 -->
                    <div class="swiper-slide">
                        <div class="collection-position-2 hover-img">
                            <a class="img-style">
                                <img class="lazyload"
                                    data-src="{{ asset('guest_assets/images/collections/cls5.jpg') }}"
                                    src="{{ asset('guest_assets/images/collections/cls5.jpg') }}" alt="banner-cls">
                            </a>
                            <div class="content">
                                <a href="shop-collection.html" class="cls-btn">
                                    <h6 class="text">Bags</h6><i class="icon icon-arrowUpRight"></i>
                                </a>
                            </div>
                        </div>
                    </div> --}}
                </div>
            </div>
        </div>
    </section>
    <!-- /Categories -->
    <!-- Top Picks -->
    <section class="flat-spacing-3 pt-0">
        <div class="container">
            <div class="heading-section text-center wow fadeInUp">
                <h3>Today's Top Picks</h3>
                <ul class="tab-product-v2 justify-content-sm-center" role="tablist">
                    <li class="nav-tab-item" role="presentation">
                        <a href="#popular" class="active" data-bs-toggle="tab">Popular</a>
                    </li>
                    <li class="nav-tab-item" role="presentation">
                        <a href="#best-seller" data-bs-toggle="tab">Best Seller</a>
                    </li>
                    <li class="nav-tab-item" role="presentation">
                        <a href="#new-arrival" data-bs-toggle="tab">New Arrival</a>
                    </li>
                </ul>
            </div>
            <div class="flat-animate-tab">
                <div class="tab-content">
                    <div class="tab-pane active show" id="popular" role="tabpanel">
                        <div class="tf-grid-layout tf-col-2 lg-col-3 xl-col-4">
                            @forelse ($popularProducts as $item)
                                <!-- card product 2 -->
                                <div class="card-product wow fadeInUp" data-wow-delay="0.1s">
                                    <div class="card-product-wrapper">
                                        <a href="product-detail.html" class="product-img">
                                            <img class="lazyload img-product"
                                                data-src="{{ asset('storage/' . $item->image_url) }}"
                                                src="{{ asset('storage/' . $item->image_url) }}" alt="image-product">
                                            <img class="lazyload img-hover"
                                                data-src="{{ asset('storage/' . $item->image_url) }}"
                                                src="{{ asset('storage/' . $item->image_url) }}" alt="image-product">
                                        </a>
                                        <div class="on-sale-wrap"><span class="on-sale-item">-25%</span></div>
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
                                            <a href="#shoppingCart" data-bs-toggle="modal"
                                                class="btn-main-product">Add
                                                To cart</a>
                                        </div>
                                    </div>
                                    <div class="card-product-info">
                                        <a href="product-detail.html" class="title link">{{ $item->name }}</a>
                                        {{-- <span class="price"><span class="old-price">$98.00</span> $79.99</span> --}}
                                    </div>
                                </div>
                            @empty
                            @endforelse
                        </div>
                        <div class="sec-btn text-center">
                            <a href="shop-default-grid.html" class="btn-line">View All Products</a>
                        </div>
                    </div>
                    <div class="tab-pane" id="best-seller" role="tabpanel">
                        <div class="tf-grid-layout tf-col-2 lg-col-3 xl-col-4">
                            @forelse ($recommendedProducts as $item)
                                <!-- card product 2 -->
                                <div class="card-product wow fadeInUp" data-wow-delay="0.1s">
                                    <div class="card-product-wrapper">
                                        <a href="product-detail.html" class="product-img">
                                            <img class="lazyload img-product"
                                                data-src="{{ asset('storage/' . $item->image_url) }}"
                                                src="{{ asset('storage/' . $item->image_url) }}" alt="image-product">
                                            <img class="lazyload img-hover"
                                                data-src="{{ asset('storage/' . $item->image_url) }}"
                                                src="{{ asset('storage/' . $item->image_url) }}" alt="image-product">
                                        </a>
                                        <div class="on-sale-wrap"><span class="on-sale-item">-25%</span></div>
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
                                            <a href="#shoppingCart" data-bs-toggle="modal"
                                                class="btn-main-product">Add
                                                To cart</a>
                                        </div>
                                    </div>
                                    <div class="card-product-info">
                                        <a href="product-detail.html" class="title link">{{ $item->name }}</a>
                                        {{-- <span class="price"><span class="old-price">$98.00</span> $79.99</span> --}}
                                    </div>
                                </div>
                            @empty
                            @endforelse
                        </div>
                        <div class="sec-btn text-center">
                            <a href="shop-default-grid.html" class="btn-line">View All Products</a>
                        </div>
                    </div>
                    <div class="tab-pane" id="new-arrival" role="tabpanel">
                        <div class="tf-grid-layout tf-col-2 lg-col-3 xl-col-4">
                            @forelse ($products as $item)
                                <!-- card product 2 -->
                                <div class="card-product wow fadeInUp" data-wow-delay="0.1s">
                                    <div class="card-product-wrapper">
                                        <a href="product-detail.html" class="product-img">
                                            <img class="lazyload img-product"
                                                data-src="{{ asset('storage/' . $item->image_url) }}"
                                                src="{{ asset('storage/' . $item->image_url) }}" alt="image-product">
                                            <img class="lazyload img-hover"
                                                data-src="{{ asset('storage/' . $item->image_url) }}"
                                                src="{{ asset('storage/' . $item->image_url) }}" alt="image-product">
                                        </a>
                                        <div class="on-sale-wrap"><span class="on-sale-item">-25%</span></div>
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
                                            <a href="#shoppingCart" data-bs-toggle="modal"
                                                class="btn-main-product">Add
                                                To cart</a>
                                        </div>
                                    </div>
                                    <div class="card-product-info">
                                        <a href="product-detail.html" class="title link">{{ $item->name }}</a>
                                        {{-- <span class="price"><span class="old-price">$98.00</span> $79.99</span> --}}
                                    </div>
                                </div>
                            @empty
                            @endforelse
                        </div>
                        <div class="sec-btn text-center">
                            <a href="shop-default-grid.html" class="btn-line">View All Products</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- /Top Picks -->
    <!-- Iconbox -->
    <section class="flat-spacing">
        <div class="container">
            <div dir="ltr" class="swiper tf-sw-iconbox" data-preview="4" data-tablet="3" data-mobile-sm="2"
                data-mobile="1" data-space-lg="30" data-space-md="30" data-space="15" data-pagination="1"
                data-pagination-sm="2" data-pagination-md="3" data-pagination-lg="4">
                <div class="swiper-wrapper">
                    @forelse ($strenghts as $item)
                        <div class="swiper-slide">
                            <div class="tf-icon-box">
                                <div class="icon-box"><span class="{{ $item->icon }}"></span></div>
                                <div class="content text-center">
                                    <h6>{{ $item->title }}</h6>
                                    <p class="text-secondary">{{ $item->description }}</p>
                                </div>
                            </div>
                        </div>
                    @empty
                    @endforelse
                </div>
                <div class="sw-pagination-iconbox sw-dots type-circle justify-content-center"></div>
            </div>
        </div>
    </section>
    <!-- /Iconbox -->
    <!-- Testimonial -->
    <section class="flat-spacing pt-0">
        <div class="container">
            <div class="heading-section text-center wow fadeInUp">
                <h3 class="heading">Customer Say!</h3>
                <p class="subheading">Our customers adore our products, and we constantly aim to delight them.</p>
            </div>
            <div dir="ltr" class="swiper tf-sw-testimonial wow fadeInUp" data-wow-delay="0.1s" data-preview="2"
                data-tablet="1.3" data-mobile="1" data-space-lg="30" data-space-md="30" data-space="15"
                data-pagination="1" data-pagination-md="1" data-pagination-lg="1">
                <div class="swiper-wrapper">
                    @forelse ($feedbacks as $item)
                        <div class="swiper-slide">
                            <div class="testimonial-item hover-img">
                                <div class="img-style">
                                    <img data-src="{{ asset('storage/' . $item->image_pic) }}"
                                        src="{{ asset('storage/' . $item->image_pic) }}" alt="img-testimonial">
                                    <a href="#quickView" data-bs-toggle="modal"
                                        class="box-icon hover-tooltip center">
                                        <span class="icon icon-eye"></span>
                                        <span class="tooltip">Quick View</span>
                                    </a>
                                </div>
                                <div class="content">
                                    <div class="content-top">
                                        <p class="text-secondary">"{{ $item->feedback }}"</p>
                                        <div class="box-author">
                                            <div class="text-title author">{{ $item->pic_name }}</div>
                                            {{-- <svg class="icon" width="20" height="21" viewbox="0 0 20 21"
                                                fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <g clip-path="url(#clip0_15758_14563)">
                                                    <path d="M6.875 11.6255L8.75 13.5005L13.125 9.12549"
                                                        stroke="#3DAB25" stroke-width="1.5" stroke-linecap="round"
                                                        stroke-linejoin="round"></path>
                                                    <path
                                                        d="M10 18.5005C14.1421 18.5005 17.5 15.1426 17.5 11.0005C17.5 6.85835 14.1421 3.50049 10 3.50049C5.85786 3.50049 2.5 6.85835 2.5 11.0005C2.5 15.1426 5.85786 18.5005 10 18.5005Z"
                                                        stroke="#3DAB25" stroke-width="1.5" stroke-linecap="round"
                                                        stroke-linejoin="round"></path>
                                                </g>
                                                <defs>
                                                    <clippath id="clip0_15758_14563">
                                                        <rect width="20" height="20" fill="white"
                                                            transform="translate(0 0.684082)"></rect>
                                                    </clippath>
                                                </defs>
                                            </svg> --}}
                                        </div>
                                    </div>
                                    <div class="box-avt">
                                        <div class="avatar avt-60 round">
                                            <img src="{{ asset('storage/' . $item->image_client) }}" alt="avt">
                                        </div>
                                        <div class="box-price">
                                            <p class="text-title text-line-clamp-1">{{ $item->company_name }}
                                            </p>
                                            {{-- <div class="text-button price">$60.00</div> --}}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                    @endforelse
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
                <p class="subheading text-secondary wow fadeInUp">Browse our Top Trending: the hottest picks loved by
                    all.</p>
            </div>
            <div dir="ltr" class="swiper tf-sw-recent" data-preview="3" data-tablet="2" data-mobile="1"
                data-space-lg="30" data-space-md="30" data-space="15" data-pagination="1" data-pagination-md="1"
                data-pagination-lg="1">
                <div class="swiper-wrapper">
                    @forelse ($articles as $item)
                        <div class="swiper-slide">
                            <div class="wg-blog style-1 hover-image wow fadeInUp">
                                <div class="image">
                                    <img class="lazyload" data-src="{{ asset('storage/' . $item->image_url) }}"
                                        src="{{ asset('storage/' . $item->image_url) }}" alt="">
                                </div>
                                <div class="content">
                                    <p class="text-btn-uppercase text-secondary-2">{{ $item->created_at }}</p>
                                    <div>
                                        <h6 class="title fw-5">
                                            <a class="link" href="blog-detail.html">{{ $item->title }}</a>
                                        </h6>
                                        <div class="body-text">{!! $item->description !!}</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                    @endforelse
                    <div class="swiper-slide">
                        <div class="wg-blog style-1 hover-image wow fadeInUp" data-wow-delay="0.2s">
                            <div class="image">
                                <img class="lazyload"
                                    data-src="{{ asset('guest_assets/images/blog/blog-grid-6.jpg') }}"
                                    src="{{ asset('guest_assets/images/blog/blog-grid-6.jpg') }}" alt="">
                            </div>
                            <div class="content">
                                <p class="text-btn-uppercase text-secondary-2">13 August</p>

                                <div>
                                    <h6 class="title fw-5">
                                        <a class="link" href="blog-detail.html">Sustainable Fashion: Eco-Friendly
                                            Brands to Watch This Year</a>
                                    </h6>
                                    <div class="body-text">Lorem ipsum dolor sit amet, consectetur adipiscing elit. In
                                        sed vulputate massa.</div>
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
</x-layout-guests>
