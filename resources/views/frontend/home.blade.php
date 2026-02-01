@extends('layouts.frontend')
@section('title', 'Trang chủ')

@section('content')
<main class="content-wrapper">

    <!-- ================== HERO SLIDER ================== -->
    <section class="container pt-3 mb-4">
        <div class="row">
            <div class="col-12">
                <div class="position-relative">

                    {{-- Nền sáng / tối tự chuyển theo theme --}}
                    <span class="position-absolute top-0 start-0 w-100 h-100 rounded-5 d-none-dark"
                        style="background:linear-gradient(90deg, #accbee 0%, #e7f0fd 100%)"></span>

                    <span class="position-absolute top-0 start-0 w-100 h-100 rounded-5 d-none d-block-dark"
                        style="background:linear-gradient(90deg, #1b273a 0%, #1f2632 100%)"></span>

                    <div class="row justify-content-center position-relative z-2">

                        {{-- Slider text (slider chính) --}}
                        <div class="col-xl-5 col-xxl-4 offset-xxl-1 d-flex align-items-center mt-xl-n3">
                            <div class="swiper px-5 pe-xl-0 ps-xxl-0 me-xl-n5"
                                data-swiper='{"spaceBetween":64,"loop":true,"speed":400,"controlSlider":"#sliderImages","autoplay":{"delay":5500},"scrollbar":{"el":".swiper-scrollbar"}}'>

                                <div class="swiper-wrapper">
                                    {{-- Slide 1 --}}
                                    <div class="swiper-slide text-center text-xl-start pt-5 py-xl-5">
                                        <p class="text-body">Dung lượng lớn, tốc độ cao</p>
                                        <h2 class="display-4 pb-2 pb-xl-4">RAM PC Kingston Fury Beast</h2>
                                        <a class="btn btn-lg btn-primary" href="#">Mua ngay</a>
                                    </div>

                                    {{-- Slide 2 --}}
                                    <div class="swiper-slide text-center text-xl-start pt-5 py-xl-5">
                                        <p class="text-body">Ưu đãi trong tuần</p>
                                        <h2 class="display-4 pb-2 pb-xl-4">Nvidia GeForce GTX 1080 Ti</h2>
                                        <a class="btn btn-lg btn-primary" href="#">Mua ngay</a>
                                    </div>

                                    {{-- Slide 3 --}}
                                    <div class="swiper-slide text-center text-xl-start pt-5 py-xl-5">
                                        <p class="text-body">Đề xuất cho bạn</p>
                                        <h2 class="display-4 pb-2 pb-xl-4">CPU AMD Ryzen 7 7700X (WOF)</h2>
                                        <a class="btn btn-lg btn-primary" href="#">Mua ngay</a>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Slider hình (linked với slider text) --}}
                        <div class="col-9 col-sm-7 col-md-6 col-lg-5 col-xl-7">
                            <div class="swiper user-select-none" id="sliderImages"
                                data-swiper='{"allowTouchMove":false,"loop":true,"effect":"fade","fadeEffect":{"crossFade":true}}'>

                                <div class="swiper-wrapper">
                                    <div class="swiper-slide d-flex justify-content-end">
                                        <div class="ratio" style="max-width:495px; --cz-aspect-ratio:108%">
                                            <img src="{{ asset('public/assets/img/slider/01-ram.png') }}" alt="">
                                        </div>
                                    </div>

                                    <div class="swiper-slide d-flex justify-content-end">
                                        <div class="ratio" style="max-width:495px; --cz-aspect-ratio:108%">
                                            <img src="{{ asset('public/assets/img/slider/02-card.png') }}" alt="">
                                        </div>
                                    </div>

                                    <div class="swiper-slide d-flex justify-content-end">
                                        <div class="ratio" style="max-width:495px; --cz-aspect-ratio:108%">
                                            <img src="{{ asset('public/assets/img/slider/03-cpu.png') }}" alt="">
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>

                    {{-- Thanh kéo slider --}}
                    <div class="row justify-content-center" data-bs-theme="dark">
                        <div class="col-xxl-10">
                            <div class="position-relative mx-5 mx-xxl-0">
                                <div class="swiper-scrollbar mb-4"></div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </section>

    <!-- ================== THƯƠNG HIỆU ================== -->
    <section class="container mb-2">
        <div class="overflow-auto" data-simplebar data-simplebar-auto-hide="false">
            <div class="row row-cols-6 g-0" style="min-width:960px">

                {{-- Lặp danh sách thương hiệu (gọn hơn) --}}
                @php
                $brands = ['amd','intel','msi','nvidia','lenovo',];
                @endphp

                @foreach($brands as $b)
                <div class="col">
                    <a class="d-flex justify-content-center py-3 px-2 px-xl-3" href="#">
                        {{-- Logo sáng --}}
                        <img src="{{ asset("public/assets/img/brands/{$b}-light-mode.svg") }}" class="d-none-dark" alt="{{ ucfirst($b) }}">
                        {{-- Logo tối --}}
                        <img src="{{ asset("public/assets/img/brands/{$b}-dark-mode.svg") }}" class="d-none d-block-dark" alt="{{ ucfirst($b) }}">
                    </a>
                </div>
                @endforeach

            </div>
        </div>
    </section>

    <!-- ================== DANH MỤC SẢN PHẨM ================== -->
    @foreach($loaisanpham as $lsp)
    <section class="container pt-2 mt-2 mb-3">

        {{-- Tiêu đề danh mục --}}
        <div class="d-flex align-items-center justify-content-between border-bottom pb-3 pb-md-4">
            <h2 class="h3 mb-0">{{ $lsp->tenloai }}</h2>

            {{-- Link "Xem tất cả" --}}
            <a class="nav-link animate-underline px-0 py-2"
                href="{{ route('frontend.sanpham.phanloai', ['tenloai_slug' => $lsp->tenloai_slug]) }}">
                Xem tất cả <i class="ci-chevron-right fs-base"></i>
            </a>
        </div>

        {{-- GRID sản phẩm --}}
        <div class="row row-cols-2 row-cols-md-3 row-cols-lg-4 g-4 pt-4">

            @foreach($lsp->SanPham as $sp)
            <div class="col">
                <div class="product-card animate-underline hover-effect-opacity bg-body rounded">

                    {{-- Ảnh + button yêu thích + so sánh --}}
                    <div class="position-relative">

                        {{-- Nút floating (chỉ hiện trên màn hình lớn) --}}
                        <div class="position-absolute top-0 end-0 z-2 hover-effect-target opacity-0 mt-3 me-3 d-none d-lg-flex flex-column gap-2">
                            <button class="btn btn-icon btn-secondary"><i class="ci-heart"></i></button>
                            <button class="btn btn-icon btn-secondary"><i class="ci-refresh-cw"></i></button>
                        </div>

                        {{-- Ảnh sản phẩm --}}
                        <a class="d-block rounded-top overflow-hidden p-3 p-sm-4"
                            href="{{ route('frontend.sanpham.chitiet', ['tenloai_slug' => $lsp->tenloai_slug, 'tensanpham_slug' => $sp->tensanpham_slug]) }}">

                            <div class="ratio" style="--cz-aspect-ratio:93%">
                                {{-- Hình sản phẩm: dùng storage/private --}}
                                <img src="{{ asset('storage/app/private/' . $sp->hinhanh) }}">
                            </div>

                            {{-- Badge "Mới" --}}
                            <span class="badge bg-info position-absolute top-0 start-0 mt-2 ms-2">
                                Mới
                            </span>
                        </a>

                    </div>

                    {{-- Thông tin sản phẩm --}}
                    <div class="w-100 px-1 pb-2 px-sm-3 pb-sm-3">

                        {{-- Đánh giá (static mẫu) --}}
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <div class="d-flex gap-1 fs-xs">
                                <i class="ci-star-filled text-warning"></i>
                                <i class="ci-star-filled text-warning"></i>
                                <i class="ci-star-filled text-warning"></i>
                                <i class="ci-star-filled text-warning"></i>
                                <i class="ci-star text-body-tertiary"></i>
                            </div>
                            <span class="text-body-tertiary fs-xs">(123)</span>
                        </div>

                        {{-- Tên sản phẩm --}}
                        <h3 class="pb-1 mb-2">
                            <a class="d-block fs-sm fw-medium text-truncate"
                                href="{{ route('frontend.sanpham.chitiet', ['tenloai_slug' => $lsp->tenloai_slug, 'tensanpham_slug' => $sp->tensanpham_slug]) }}">
                                {{ $sp->tensanpham }}
                            </a>
                        </h3>

                        {{-- Giá + nút thêm giỏ --}}
                        <div class="d-flex align-items-center justify-content-between">
                            <div class="h5 mb-0">{{ number_format($sp->dongia) }}<small>đ</small></div>

                            {{-- Quan trọng: route thêm giỏ hàng --}}
                            <a href="{{ route('frontend.giohang.them', ['tensanpham_slug' => $sp->tensanpham_slug]) }}"
                                class="btn btn-icon btn-secondary">
                                <i class="ci-shopping-cart"></i>
                            </a>
                        </div>

                    </div>

                </div>
            </div>
            @endforeach

        </div>

    </section>
    @endforeach

</main>
@endsection