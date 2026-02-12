<x-layout-guests :company="$company">
    <!-- page-title -->
    <div class="page-title" style="background-image: url(images/section/page-title.jpg);">
        <div class="container-full">
            <div class="row">
                <div class="col-12">
                    <h3 class="heading text-center">Produk</h3>
                    <ul class="breadcrumbs d-flex align-items-center justify-content-center">
                        <li>
                            <a class="link" href="/">Homepage</a>
                        </li>
                        <li>
                            <i class="icon-arrRight"></i>
                        </li>
                        <li>
                            Produk
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <!-- /page-title -->
    <!-- Section product -->
    <section class="flat-spacing">
        <div class="container">
            <div class="tf-shop-control">
                <div class="tf-control-filter">
                    <a href="#filterShop" data-bs-toggle="offcanvas" aria-controls="filterShop"
                        class="tf-btn-filter"><span class="icon icon-filter"></span><span
                            class="text">Filters</span></a>
                    <div class="d-none d-lg-flex shop-sale-text">
                        <i class="icon icon-checkCircle"></i>
                        <p class="text-caption-1">Shop sale items only</p>
                    </div>
                </div>
                <ul class="tf-control-layout">
                    <li class="tf-view-layout-switch sw-layout-list list-layout" data-value-layout="list">
                        <div class="item">
                            <svg class="icon" width="20" height="20" viewbox="0 0 20 20" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <circle cx="3" cy="6" r="2.5" stroke="#181818"></circle>
                                <rect x="7.5" y="3.5" width="12" height="5" rx="2.5" stroke="#181818">
                                </rect>
                                <circle cx="3" cy="14" r="2.5" stroke="#181818"></circle>
                                <rect x="7.5" y="11.5" width="12" height="5" rx="2.5" stroke="#181818">
                                </rect>
                            </svg>
                        </div>
                    </li>
                    <li class="tf-view-layout-switch sw-layout-2" data-value-layout="tf-col-2">
                        <div class="item">
                            <svg class="icon" width="20" height="20" viewbox="0 0 20 20" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <circle cx="6" cy="6" r="2.5" stroke="#181818"></circle>
                                <circle cx="14" cy="6" r="2.5" stroke="#181818"></circle>
                                <circle cx="6" cy="14" r="2.5" stroke="#181818"></circle>
                                <circle cx="14" cy="14" r="2.5" stroke="#181818"></circle>
                            </svg>
                        </div>
                    </li>
                    <li class="tf-view-layout-switch sw-layout-3" data-value-layout="tf-col-3">
                        <div class="item">
                            <svg class="icon" width="22" height="20" viewbox="0 0 22 20" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <circle cx="3" cy="6" r="2.5" stroke="#181818"></circle>
                                <circle cx="11" cy="6" r="2.5" stroke="#181818"></circle>
                                <circle cx="19" cy="6" r="2.5" stroke="#181818"></circle>
                                <circle cx="3" cy="14" r="2.5" stroke="#181818"></circle>
                                <circle cx="11" cy="14" r="2.5" stroke="#181818"></circle>
                                <circle cx="19" cy="14" r="2.5" stroke="#181818"></circle>
                            </svg>
                        </div>
                    </li>
                    <li class="tf-view-layout-switch sw-layout-4 active" data-value-layout="tf-col-4">
                        <div class="item">
                            <svg class="icon" width="30" height="20" viewbox="0 0 30 20" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <circle cx="3" cy="6" r="2.5" stroke="#181818"></circle>
                                <circle cx="11" cy="6" r="2.5" stroke="#181818"></circle>
                                <circle cx="19" cy="6" r="2.5" stroke="#181818"></circle>
                                <circle cx="27" cy="6" r="2.5" stroke="#181818"></circle>
                                <circle cx="3" cy="14" r="2.5" stroke="#181818"></circle>
                                <circle cx="11" cy="14" r="2.5" stroke="#181818"></circle>
                                <circle cx="19" cy="14" r="2.5" stroke="#181818"></circle>
                                <circle cx="27" cy="14" r="2.5" stroke="#181818"></circle>
                            </svg>
                        </div>
                    </li>
                    <li class="tf-view-layout-switch sw-layout-5" data-value-layout="tf-col-5">
                        <div class="item">
                            <svg class="icon" width="38" height="20" viewbox="0 0 38 20" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <circle cx="3" cy="6" r="2.5" stroke="#181818"></circle>
                                <circle cx="11" cy="6" r="2.5" stroke="#181818"></circle>
                                <circle cx="19" cy="6" r="2.5" stroke="#181818"></circle>
                                <circle cx="27" cy="6" r="2.5" stroke="#181818"></circle>
                                <circle cx="35" cy="6" r="2.5" stroke="#181818"></circle>
                                <circle cx="3" cy="14" r="2.5" stroke="#181818"></circle>
                                <circle cx="11" cy="14" r="2.5" stroke="#181818"></circle>
                                <circle cx="19" cy="14" r="2.5" stroke="#181818"></circle>
                                <circle cx="27" cy="14" r="2.5" stroke="#181818"></circle>
                                <circle cx="35" cy="14" r="2.5" stroke="#181818"></circle>
                            </svg>
                        </div>
                    </li>
                </ul>
                <div class="tf-control-sorting">
                    <p class="d-none d-lg-block text-caption-1">Sort by:</p>
                    <div class="tf-dropdown-sort" data-bs-toggle="dropdown">
                        <div class="btn-select">
                            <span class="text-sort-value">Best selling</span>
                            <span class="icon icon-arrow-down"></span>
                        </div>
                        <div class="dropdown-menu">
                            <div class="select-item" data-sort-value="best-selling">
                                <span class="text-value-item">Best selling</span>
                            </div>
                            <div class="select-item" data-sort-value="a-z">
                                <span class="text-value-item">Alphabetically, A-Z</span>
                            </div>
                            <div class="select-item" data-sort-value="z-a">
                                <span class="text-value-item">Alphabetically, Z-A</span>
                            </div>
                            <div class="select-item" data-sort-value="price-low-high">
                                <span class="text-value-item">Price, low to high</span>
                            </div>
                            <div class="select-item" data-sort-value="price-high-low">
                                <span class="text-value-item">Price, high to low</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="wrapper-control-shop">
                <div class="meta-filter-shop">
                    <div id="product-count-grid" class="count-text"></div>
                    <div id="product-count-list" class="count-text"></div>
                    <div id="applied-filters"></div>
                    <button id="remove-all" class="remove-all-filters text-btn-uppercase"
                        style="display: none;">REMOVE ALL <i class="icon icon-close"></i></button>
                </div>
                <div class="tf-list-layout wrapper-shop" id="listLayout">
                    @forelse ($products as $item)
                        <!-- card product list 1 -->
                        <div class="card-product style-list" data-availability="Out of stock" data-brand="adidas">
                            <div class="card-product-wrapper">
                                <a href="product-detail.html" class="product-img">
                                    <img class="lazyload img-product"
                                        data-src="{{ asset('storage/' . $item->image_url) }}"
                                        src="{{ asset('storage/' . $item->image_url) }}" alt="image-product">
                                    <img class="lazyload img-hover"
                                        data-src="{{ asset('storage/' . $item->image_url) }}"
                                        src="{{ asset('storage/' . $item->image_url) }}" alt="image-product">
                                </a>
                            </div>
                            <div class="card-product-info">
                                <a href="product-detail.html" class="title link">{{ $item->name }}</a>
                                {{-- <div class="price"><span class="old-price">$98.00</span> <span
                                        class="current-price">$219.99</span></div> --}}
                                <p class="description text-secondary text-line-clamp-2">{!! \Illuminate\Support\Str::limit(strip_tags($item->description), 100, '...') !!}</p>
                                <div class="variant-wrap-list">
                                    {{-- <ul class="list-color-product">
                                        <li class="list-color-item color-swatch active line">
                                            <span class="d-none text-capitalize color-filter">Green</span>
                                            <span class="swatch-value bg-light-green"></span>
                                            <img class="lazyload" data-src="images/products/womens/women-19.jpg"
                                                src="images/products/womens/women-19.jpg" alt="image-product">
                                        </li>
                                        <li class="list-color-item color-swatch">
                                            <span class="d-none text-capitalize color-filter">Grey</span>
                                            <span class="swatch-value bg-grey-2"></span>
                                            <img class="lazyload" data-src="images/products/womens/women-1.jpg"
                                                src="images/products/womens/women-1.jpg" alt="image-product">
                                        </li>
                                        <li class="list-color-item color-swatch line">
                                            <span class="d-none text-capitalize color-filter">White</span>
                                            <span class="swatch-value bg-white"></span>
                                            <img class="lazyload" data-src="images/products/womens/women-8.jpg"
                                                src="images/products/womens/women-8.jpg" alt="image-product">
                                        </li>
                                    </ul>
                                    <div class="size-box list-product-btn">
                                        <span class="size-item box-icon">S</span>
                                        <span class="size-item box-icon">M</span>
                                        <span class="size-item box-icon active">L</span>
                                        <span class="size-item box-icon">XL</span>
                                        <span class="size-item box-icon disable">XXL</span>
                                    </div> --}}
                                    <div class="list-product-btn">
                                        <a href="#shoppingCart" data-bs-toggle="modal" class="btn-main-product">Lihat
                                            Detail</a>
                                        {{-- <a href="javascript:void(0);" class="box-icon wishlist btn-icon-action">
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
                                        </a> --}}
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                    @endforelse

                    <!-- pagination -->
                    <ul class="wg-pagination">
                        <li><a href="#" class="pagination-item text-button">1</a></li>
                        <li class="active">
                            <div class="pagination-item text-button">2</div>
                        </li>
                        <li><a href="#" class="pagination-item text-button">3</a></li>
                        <li><a href="#" class="pagination-item text-button"><i class="icon-arrRight"></i></a>
                        </li>
                    </ul>
                </div>
                <div class="tf-grid-layout wrapper-shop tf-col-4" id="gridLayout">
                    @forelse ($products as $item)
                        <!-- card product 1 -->
                        <div class="card-product grid" data-availability="Out of stock" data-brand="adidas">
                            <div class="card-product-wrapper">
                                <a href="product-detail.html" class="product-img">
                                    <img class="lazyload img-product"
                                        data-src="{{ asset('storage/' . $item->image_url) }}"
                                        src="{{ asset('storage/' . $item->image_url) }}" alt="image-product">
                                    <img class="lazyload img-hover"
                                        data-src="{{ asset('storage/' . $item->image_url) }}"
                                        src="{{ asset('storage/' . $item->image_url) }}" alt="image-product">
                                </a>
                                {{-- <div class="list-product-btn">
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
                                </div> --}}
                                <div class="list-btn-main">
                                    <a href="#shoppingCart" data-bs-toggle="modal" class="btn-main-product">Lihat
                                        Detail</a>
                                </div>
                            </div>
                            <div class="card-product-info">
                                <a href="product-detail.html" class="title link">{{ $item->name }}</a>
                                {{-- <span class="price current-price">$59.99</span> --}}
                            </div>
                        </div>
                    @empty
                    @endforelse
                    <!-- pagination -->
                    <ul class="wg-pagination justify-content-center">
                        <li><a href="#" class="pagination-item text-button">1</a></li>
                        <li class="active">
                            <div class="pagination-item text-button">2</div>
                        </li>
                        <li><a href="#" class="pagination-item text-button">3</a></li>
                        <li><a href="#" class="pagination-item text-button"><i class="icon-arrRight"></i></a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </section>
    <!-- /Section product -->
    <!-- tf-has-purchased -->
    <div class="tf-has-purchased d-none d-lg-block">
        <i class="icon icon-close tf-has-purchased-close"></i>
        <div class="tf-has-purchased-product">
            <div class="image">
                <img class="lazyload" data-src="images/products/womens/women-3.jpg" alt=""
                    src="images/products/womens/women-3.jpg">
            </div>
            <div class="content flex-grow-1">
                <p class="text-caption-1 mb_4">John Smith has purchased!</p>
                <a class="link text-title mb_12" href="product-detail.html">Ribbed cotton-blend top</a>
                <div class="d-flex align-items-center justify-content-between w-100">
                    <div class="d-flex align-items-center gap-4">
                        <svg width="12" height="12" viewbox="0 0 12 12" fill="none"
                            xmlns="http://www.w3.org/2000/svg">
                            <g clip-path="url(#clip0_15839_21584)">
                                <path
                                    d="M6 11C8.76142 11 11 8.76142 11 6C11 3.23858 8.76142 1 6 1C3.23858 1 1 3.23858 1 6C1 8.76142 3.23858 11 6 11Z"
                                    stroke="#A0A0A0" stroke-width="0.8" stroke-linecap="round"
                                    stroke-linejoin="round"></path>
                                <path d="M6 3V6L8 7" stroke="#A0A0A0" stroke-width="0.8" stroke-linecap="round"
                                    stroke-linejoin="round"></path>
                            </g>
                            <defs>
                                <clippath id="clip0_15839_21584">
                                    <rect width="12" height="12" fill="white"></rect>
                                </clippath>
                            </defs>
                        </svg>
                        <p class="text-caption-1 text-secondary-2">12 mins ago</p>
                    </div>
                    <a href="product-detail.html" class="text-caption-1 fw-6 line-under link">View Products</a>
                </div>
            </div>
        </div>
    </div>
    <!-- /tf-has-purchased -->
</x-layout-guests>
