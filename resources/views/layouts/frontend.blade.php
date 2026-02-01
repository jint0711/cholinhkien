<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-bs-theme="light" data-pwa="true">

<head>
    <meta charset="utf-8" />

    <!-- Viewport -->
    <meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1, maximum-scale=1, viewport-fit=cover" />

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}" />

    <!-- Title -->
    <title>@yield('title', 'Trang chủ') - {{ config('app.name', 'Laravel') }}</title>

    <!-- Favicon / App icons -->
    <link rel="icon" type="image/png" href="{{ asset('public/assets/img/app-icons/icon-32x32.jpg') }}" sizes="32x32" />
    <link rel="apple-touch-icon" href="{{ asset('public/assets/img/app-icons/icon-180x180.jpg') }}" />

    <!-- Theme switcher (color modes) -->
    <script src="{{ asset('public/assets/js/theme-switcher.js') }}"></script>

    <!-- Preloaded local web font (Inter) -->
    <link rel="preload" href="{{ asset('public/assets/fonts/inter-variable-latin.woff2') }}" as="font" type="font/woff2" crossorigin />

    <!-- Font icons -->
    <link rel="preload" href="{{ asset('public/assets/icons/cartzilla-icons.woff2') }}" as="font" type="font/woff2" crossorigin />
    <link rel="stylesheet" href="{{ asset('public/assets/icons/cartzilla-icons.min.css') }}" />

    <!-- Vendor styles -->
    <link rel="stylesheet" href="{{ asset('public/assets/vendor/swiper/swiper-bundle.min.css') }}">
    <link rel="stylesheet" href="{{ asset('public/assets/vendor/simplebar/simplebar.min.css') }}">
    <link rel="stylesheet" href="{{ asset('public/assets/vendor/choices.js/choices.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('public/assets/vendor/flatpickr/flatpickr.min.css') }}" />

    <!-- Bootstrap + Theme styles -->
    <link rel="preload" href="{{ asset('public/assets/css/theme.min.css') }}" as="style" />
    <link rel="stylesheet" href="{{ asset('public/assets/css/theme.min.css') }}" id="theme-styles" />
    @yield('css')

</head>

<body>
    <!-- Search offcanvas -->
    <div class="offcanvas offcanvas-top" id="searchBox" data-bs-backdrop="static" tabindex="-1">
        <div class="offcanvas-header border-bottom p-0 py-lg-1">
            <form class="container d-flex align-items-center">
                <input type="search" class="form-control form-control-lg fs-lg border-0 rounded-0 py-3 ps-0" placeholder="Bạn muốn tìm gì?" data-autofocus="offcanvas" />
                <button type="reset" class="btn-close fs-lg" data-bs-dismiss="offcanvas"></button>
            </form>
        </div>
        <div class="offcanvas-body px-0">
            <div class="container text-center">
                <img src="{{ asset('public/assets/img/icons/search.svg') }}" class="text-body-tertiary opacity-60 mb-4" alt="Search" />
                <h6 class="mb-2">Kết quả tìm kiếm của bạn sẽ xuất hiện ở đây</h6>
                <p class="fs-sm mb-0">Bắt đầu nhập vào trường tìm kiếm ở trên để xem kết quả tìm kiếm ngay lập tức.</p>
            </div>
        </div>
    </div>

    <!-- Shopping cart offcanvas -->
    <div class="offcanvas offcanvas-end pb-sm-2 px-sm-2" id="shoppingCart" tabindex="-1" style="width:500px">
        <!-- Header -->
        <div class="offcanvas-header flex-column align-items-start py-3 pt-lg-4">
            <div class="d-flex align-items-center justify-content-between w-100">
                <h4 class="offcanvas-title" id="shoppingCartLabel">Giỏ hàng ({{ Cart::count() ?? 0 }})</h4>
                <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
            </div>
        </div>

        @if(Cart::count() > 0)
        <!-- Items -->
        <div class="offcanvas-body d-flex flex-column gap-4 pt-2">
            <!-- Item -->
            @foreach(Cart::content() as $value)
            <div class="d-flex align-items-center">
                <a class="flex-sm-shrink-0" href="#" style="width:142px">
                    <div class="ratio bg-body-tertiary rounded overflow-hidden" style="--cz-aspect-ratio:calc(110 / 142 * 100%)">
                        <img src="{{ asset('storage/app/private/' . $value->options->image ) }}" alt="Thumbnail" />
                    </div>
                </a>
                <div class="w-100 min-w-0 ps-3">
                    <h5 class="d-flex animate-underline mb-2">
                        <a class="d-block fs-sm fw-medium text-truncate animate-target" href="#">{{ $value->name }}</a>
                    </h5>
                    <div class="d-flex align-items-center justify-content-between gap-1">
                        <div class="h6 mt-1 mb-0">{{ number_format($value->price, 0, ',', '.') }}<small>đ</small></div>
                        <a href="{{ route('frontend.giohang.xoa', ['row_id' => $value->rowId]) }}" class="btn btn-icon btn-sm flex-shrink-0 fs-sm" data-bs-toggle="tooltip" data-bs-custom-class="tooltip-sm" data-bs-title="Xóa khỏi giỏ">
                            <i class="ci-trash fs-base"></i>
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <!-- Footer -->
        <div class="offcanvas-header flex-column align-items-start">
            <div class="d-flex align-items-center justify-content-between w-100 mb-3 mb-md-4">
                <span class="text-light-emphasis">Tổng tiền:</span>
                <span class="h6 mb-0">{{ Cart::priceTotal() }}<small>đ</small></span>
            </div>
            <a class="btn btn-lg btn-dark w-100 rounded-pill" href="{{ route('frontend.giohang') }}">Giỏ hàng</a>
        </div>
        @else
        <div class="offcanvas-body text-center">
            <svg class="d-block mx-auto mb-4" xmlns="http://www.w3.org/2000/svg" width="60" viewBox="0 0 29.5 30">
                <path class="text-body-tertiary"
                    d="M17.8 4c.4 0 .8-.3.8-.8v-2c0-.4-.3-.8-.8-.8-.4 0-.8.3-.8.8v2c0 .4.3.8.8.8zm3.2.6c.4.2.8 0 1-.4l.4-.9c.2-.4 0-.8-.4-1s-.8 0-1 .4l-.4.9c-.2.4 0 .9.4 1zm7.5-.4c.2.4.6.6 1 .4s.6-.6.4-1l-.4-.9c-.2-.4-.6-.6-1-.4s-.6.6-.4 1l.4.9z" fill="currentColor" />
                <path class="text-body-emphasis" d="M10.7 24.5c-1.5 0-2.8
1.2-2.8 2.8S9.2 30 10.7 30s2.8-1.2 2.8-2.8-1.2-2.7-2.8-2.7zm0 4c-.7 0-1.2-.6-1.2-1.2s.6-1.2 1.2-1.2 1.2.6 1.2 1.2-.5 1.2-1.2 1.2zm11.1-4c-1.5 0-2.8 1.2-2.8
2.8a2.73 2.73 0 0 0 2.8 2.8 2.73 2.73 0 0 0 2.8-2.8c0-1.6-1.3-2.8-2.8-2.8zm0 4c-.7 0-1.2-.6-1.2-1.2s.6-1.2 1.2-1.2 1.2.6 1.2 1.2-.6 1.2-1.2 1.2zM8.7
18h16c.3 0 .6-.2.7-.5l4-10c.2-.5-.2-1-.7-1H9.3c-.4 0-.8.3-.8.8s.4.7.8.7h18.3l-3.4 8.5H9.3L5.5 1C5.4.7 5.1.5 4.8.5h-4c-.5 0-.8.3-.8.7s.3.8.8.8h3.4l3.7
14.6a3.24 3.24 0 0 0-2.3 3.1C5.5 21.5 7 23 8.7 23h16c.4 0 .8-.3.8-.8s-.3-.8-.8-.8h-16a1.79 1.79 0 0 1-1.8-1.8c0-1 .9-1.6 1.8-1.6z"
                    fill="currentColor" />
            </svg>
            <h6 class="mb-2">Giỏ hàng của bạn hiện đang trống!</h6>
            <p class="fs-sm mb-4">Khám phá nhiều mặt hàng của chúng tôi và thêm sản phẩm vào giỏ hàng.</p>
            <a class="btn btn-dark rounded-pill" href="{{ route('frontend.home') }}">Tiếp tục mua sắm</a>
        </div>
        @endif

    </div>

    <!-- Navigation bar (Page header) -->
    <header class="navbar navbar-expand-lg bg-body navbar-sticky sticky-top z-fixed px-0" data-sticky-element>
        <div class="container flex-nowrap">
            <!-- Mobile toggler -->
            <button type="button" class="navbar-toggler me-4 me-lg-0" data-bs-toggle="offcanvas" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <!-- Navbar brand (Logo) -->
            <a class="navbar-brand py-1 py-md-2 py-xl-1" href="{{ route('frontend.home') }}">
                <span class="d-none d-sm-flex flex-shrink-0 me-2">
                    <img src="{{ asset('public/assets/img/app-icons/icon.jpg') }}" alt="Logo" style="height: 36px;">
                </span>
                {{ config('app.name', 'Laravel') }}
            </a>

            <!-- Main navigation -->
            <nav class="offcanvas offcanvas-start" id="navbarNav" tabindex="-1">
                <div class="offcanvas-header py-3">
                    <h5 class="offcanvas-title" id="navbarNavLabel">{{ config('app.name', 'Laravel') }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
                </div>
                <div class="offcanvas-body pt-3 pb-4 py-lg-0 mx-lg-auto">
                    <ul class="navbar-nav position-relative">
                        <li class="nav-item py-lg-2 me-lg-n2 me-xl-0">
                            <a class="nav-link" href="{{ route('frontend.home') }}"><i class="ci-home me-2"></i>Trang chủ</a>
                        </li>      
                        <li class="nav-item dropdown py-lg-2 me-lg-n1 me-xl-0">
                            <a class="nav-link dropdown-toggle" href="#"
                                role="button"
                                data-bs-toggle="dropdown"
                                data-bs-trigger="hover"
                                data-bs-auto-close="outside">
                                <i class="ci-gift me-2"></i>Sản phẩm
                            </a>
                            <ul class="dropdown-menu">
                                @foreach($loaisanpham as $loai)
                                <li>
                                    <a class="dropdown-item"
                                        href="{{ route('frontend.sanpham.phanloai', ['tenloai_slug' => $loai->tenloai_slug]) }}">
                                        {{ $loai->tenloai }}
                                    </a>
                                </li>
                                @endforeach
                            </ul>
                        </li>
                        <li class="nav-item dropdown py-lg-2 me-lg-n2 me-xl-0">
                            <a class="nav-link dropdown-toggle"
                                href="#"
                                role="button"
                                data-bs-toggle="dropdown"
                                data-bs-trigger="hover"
                                data-bs-auto-close="outside">
                                <i class="ci-globe me-2"></i>Tin tức
                            </a>
                            <ul class="dropdown-menu">
                                @foreach($chude as $cd)
                                <li>
                                    <a class="dropdown-item"
                                        href="{{ route('frontend.baiviet.chude', $cd->tenchude_slug) }}">
                                        {{ $cd->tenchude }}
                                    </a>
                                </li>
                                @endforeach
                            </ul>
                        </li>
                        <li class="nav-item py-lg-2 me-lg-n2 me-xl-0">
                            <a class="nav-link" href="{{ route('frontend.tuyendung') }}"><i class="ci-target me-2"></i>Tuyển dụng</a>
                        </li>
                        <li class="nav-item py-lg-2 me-lg-n2 me-xl-0">
                            <a class="nav-link"
                            href="https://www.tiktok.com/@cholinhkien?_r=1&_t=ZS-931ppoDQNqD"
                            target="_blank"
                            rel="noopener">
                                <i class="ci-chat me-2"></i>Liên hệ
                            </a>
                        </li>

                    </ul>
                </div>
                <div class="offcanvas-header nav border-top px-0 py-3 mt-3 d-md-none">
                    <a class="nav-link justify-content-center w-100" href="{{ route('user.home') }}">
                        <i class="ci-user fs-lg opacity-60 ms-n2 me-2"></i>
                        Tài khoản
                    </a>
                </div>
            </nav>

            <!-- Button group -->
            <div class="d-flex align-items-center">
                <!-- Theme switcher (light/dark/auto) -->
                <div class="dropdown">
                    <button type="button" class="theme-switcher btn btn-icon btn-lg btn-outline-secondary fs-lg border-0 rounded-circle animate-scale" data-bs-toggle="dropdown">
                        <span class="theme-icon-active d-flex animate-target">
                            <i class="ci-sun"></i>
                        </span>
                    </button>
                    <ul class="dropdown-menu" style="--cz-dropdown-min-width:9rem">
                        <li>
                            <button type="button" class="dropdown-item active" data-bs-theme-value="light">
                                <span class="theme-icon d-flex fs-base me-2"><i class="ci-sun"></i></span>
                                <span class="theme-label">Sáng</span>
                                <i class="item-active-indicator ci-check ms-auto"></i>
                            </button>
                        </li>
                        <li>
                            <button type="button" class="dropdown-item" data-bs-theme-value="dark">
                                <span class="theme-icon d-flex fs-base me-2"><i class="ci-moon"></i></span>
                                <span class="theme-label">Tối</span>
                                <i class="item-active-indicator ci-check ms-auto"></i>
                            </button>
                        </li>
                        <li>
                            <button type="button" class="dropdown-item" data-bs-theme-value="auto">
                                <span class="theme-icon d-flex fs-base me-2"><i class="ci-auto"></i></span>
                                <span class="theme-label">Tự động</span>
                                <i class="item-active-indicator ci-check ms-auto"></i>
                            </button>
                        </li>
                    </ul>
                </div>

                <!-- Search toggle button -->
                <button type="button" class="btn btn-icon btn-lg fs-xl btn-outline-secondary border-0 rounded-circle animate-shake" data-bs-toggle="offcanvas" data-bs-target="#searchBox">
                    <i class="ci-search animate-target"></i>
                </button>

                <!-- Account button visible on screens > 768px wide (md breakpoint) -->
                <a class="btn btn-icon btn-lg fs-lg btn-outline-secondary border-0 rounded-circle animate-shake d-none d-md-inline-flex" href="{{ route('user.home') }}">
                    <i class="ci-user animate-target"></i>
                    <span class="visually-hidden">Tài khoản</span>
                </a>

                <!-- Cart button -->
                <button type="button" class="btn btn-icon btn-lg fs-xl btn-outline-secondary position-relative border-0 rounded-circle animate-scale" data-bs-toggle="offcanvas" data-bs-target="#shoppingCart">
                    <span class="position-absolute top-0 start-100 badge fs-xs text-bg-primary rounded-pill mt-1 ms-n4 z-2" style="--cz-badge-padding-y:.25em; --cz-badge-padding-x:.42em">{{ Cart::count() ?? 0 }}</span>
                    <i class="ci-shopping-bag animate-target me-1"></i>
                </button>
            </div>
        </div>
    </header>

    <!-- Page content -->
    @yield('content')

    <!-- Page footer -->
    <footer class="footer pb-4">
        <div class="container pt-sm-2 pt-md-3 pt-lg-4">
            <div class="d-lg-flex align-items-center border-top pt-4 mt-3">
                <div class="d-flex gap-2 gap-sm-3 justify-content-center ms-lg-auto mb-3 mb-md-4 mb-lg-0 order-lg-2">
                    <div>
                        <img src="{{ asset('public/assets/img/payment-methods/visa-light-mode.svg') }}" class="d-none-dark" alt="Visa" />
                        <img src="{{ asset('public/assets/img/payment-methods/visa-dark-mode.svg') }}" class="d-none d-block-dark" alt="Visa" />
                    </div>
                    <div>
                        <img src="{{ asset('public/assets/img/payment-methods/paypal-light-mode.svg') }}" class="d-none-dark" alt="PayPal" />
                        <img src="{{ asset('public/assets/img/payment-methods/paypal-dark-mode.svg') }}" class="d-none d-block-dark" alt="PayPal" />
                    </div>
                    <div>
                        <img src="{{ asset('public/assets/img/payment-methods/mastercard.svg') }}" alt="Mastercard" />
                    </div>
                    <div>
                        <img src="{{ asset('public/assets/img/payment-methods/google-pay-light-mode.svg') }}" class="d-none-dark" alt="Google Pay" />
                        <img src="{{ asset('public/assets/img/payment-methods/google-pay-dark-mode.svg') }}" class="d-none d-block-dark" alt="Google Pay" />
                    </div>
                    <div>
                        <img src="{{ asset('public/assets/img/payment-methods/apple-pay-light-mode.svg') }}" class="d-none-dark" alt="Apple Pay" />
                        <img src="{{ asset('public/assets/img/payment-methods/apple-pay-dark-mode.svg') }}" class="d-none d-block-dark" alt="Apple Pay" />
                    </div>
                </div>
                <div class="d-md-flex justify-content-center order-lg-1">
                    <ul class="nav justify-content-center gap-4 order-md-3 mb-4 mb-md-0">
                        <li class="animate-underline">
                            <a class="nav-link fs-xs fw-normal p-0 animate-target" href="#">Chính sách</a>
                        </li>
                        <li class="animate-underline">
                            <a class="nav-link fs-xs fw-normal p-0 animate-target" href="#">Điều khoản sử dụng</a>
                        </li>
                        <li class="animate-underline">
                            <a class="nav-link fs-xs fw-normal p-0 animate-target" href="#">Hợp tác quảng cáo</a>
                        </li>
                    </ul>
                    <div class="vr text-body-secondary opacity-25 mx-4 d-none d-md-inline-block order-md-2"></div>
                    <p class="fs-xs text-center text-lg-start mb-0 order-md-1">
                        Bản quyền &copy; bởi <span class="animate-underline"><a class="animate-target text-dark-emphasis text-decoration-none" href="#" target="_blank">{{ config('app.name', 'Laravel') }}</a></span>.
                    </p>
                </div>
            </div>
        </div>
    </footer>

    <!-- Back to top button -->
    <div class="floating-buttons position-fixed top-50 end-0 z-sticky me-3 me-xl-4 pb-4">
        <a class="btn-scroll-top btn btn-sm bg-body border-0 rounded-pill shadow animate-slide-end" href="#top">
            Top
            <i class="ci-arrow-right fs-base ms-1 me-n1 animate-target"></i>
            <span class="position-absolute top-0 start-0 w-100 h-100 border rounded-pill z-0"></span>
            <svg class="position-absolute top-0 start-0 w-100 h-100 z-1" viewBox="0 0 62 32" fill="none" xmlns="http://www.w3.org/2000/svg">
                <rect x=".75" y=".75" width="60.5" height="30.5" rx="15.25" stroke="currentColor" stroke-width="1.5" stroke-miterlimit="10" />
            </svg>
        </a>
    </div>

    @yield('floating-button')

    <!-- Vendor scripts -->
    <script src="{{ asset('public/assets/vendor/swiper/swiper-bundle.min.js') }}"></script>
    <script src="{{ asset('public/assets/vendor/simplebar/simplebar.min.js') }}"></script>
    <script src="{{ asset('public/assets/vendor/choices.js/choices.min.js') }}"></script>
    <script src="{{ asset('public/assets/vendor/flatpickr/flatpickr.min.js') }}"></script>
    <script src="{{ asset('public/assets/vendor/cleave.js/cleave.min.js') }}"></script>
    @yield('javascript')

    <!-- Bootstrap + Theme scripts -->
    <script src="{{ asset('public/assets/js/theme.min.js') }}"></script>
</body>

</html>