@extends('layouts.frontend')

@section('title', $sanpham->tensanpham)

@section('content')
<div class="container">
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item">
                <a href="{{ route('frontend.home') }}">Trang chủ</a>
            </li>
            <li class="breadcrumb-item">
                <a href="{{ route('frontend.sanpham') }}">Sản phẩm</a>
            </li>
            <li class="breadcrumb-item">
                <a href="{{ route('frontend.sanpham.phanloai', ['tenloai_slug' => $sanpham->loaisanpham->tenloai_slug]) }}">
                    {{ $sanpham->loaisanpham->tenloai }}
                </a>
            </li>
            <li class="breadcrumb-item">
                <a href="{{ route('frontend.sanpham.hangsanxuat', ['tenhang_slug' => $sanpham->hangsanxuat->tenhang_slug]) }}">
                    {{ $sanpham->hangsanxuat->tenhang }}
                </a>
            </li>
            <li class="breadcrumb-item active">{{ $sanpham->tensanpham }}</li>
        </ol>
    </nav>

    <!-- Chi tiết sản phẩm -->
    <div class="row">
        <!-- Ảnh sản phẩm -->
        <div class="col-lg-7 pe-lg-0">
            <div class="product-gallery">
                <div class="product-gallery-preview">
                    <div class="image-zoom shadow-sm border rounded p-3 bg-white">
                        <img src="{{ asset('storage/app/private/' . $sanpham->hinhanh) }}"
                            alt="{{ $sanpham->tensanpham }}"
                            style="width: 100%; height: 400px; object-fit: contain; transition: transform .3s ease;"
                            class="img-fluid product-image">
                    </div>
                </div>
            </div>
        </div>

        <style>
            .image-zoom {
                overflow: hidden;
                background: white;
            }

            .image-zoom:hover .product-image {
                transform: scale(1.1);
            }

            .product-image {
                display: block;
                margin: auto;
            }
        </style>

        <!-- Thông tin sản phẩm -->
        <div class="col-lg-5 pt-4 pt-lg-0">
            <div class="product-details ms-auto pb-3">
                <h1 class="h3 mb-3">{{ $sanpham->tensanpham }}</h1>
                <div class="mb-3">
                    <span class="h3 fw-normal text-accent me-1">{{ number_format($sanpham->dongia) }}đ</span>
                </div>
                <from>
                    <div class="product-details">
                        <h4>Mô tả sản phẩm</h4>
                        <p class="product-description">
                            {{ $sanpham->motasanpham }}
                        </p>
                    </div>
                </from>
                <div class="bg-white rounded-3 shadow-lg p-4 mb-4">
                    <form action="{{ route('frontend.giohang.them', ['tensanpham_slug' => $sanpham->tensanpham_slug]) }}" method="GET">
                        <div class="mb-3">
                            <label class="form-label">Số lượng:</label>
                            <div class="d-flex justify-content-start">
                                <input type="number"
                                    name="soluong"
                                    id="soluong"
                                    class="form-control text-center"
                                    value="1"
                                    min="1"
                                    max="{{ $sanpham->soluong }}"
                                    style="width:100px; -webkit-appearance: none; -moz-appearance: textfield;">
                            </div>
                            <small class="text-muted">Còn {{ $sanpham->soluong }} sản phẩm</small>
                        </div>
                        <button type="submit" class="btn btn-primary btn-shadow d-block w-100 mb-3">
                            <i class="ci-cart fs-lg me-2"></i>Thêm vào giỏ
                        </button>
                    </form>

                  
                </div>

            </div>
        </div>

        <!-- Sản phẩm liên quan -->
        <div class="pt-4 mt-4">
            <h2 class="h4 text-center pb-3">Sản phẩm liên quan</h2>
            <div class="row pt-2 mx-n2">
                @foreach($splienquan as $sp)
                <div class="col-lg-3 col-md-4 col-sm-6 px-2 mb-3">
                    <div class="card product-card h-100 border-0 shadow-sm product-hover">
                        <a href="{{ route('frontend.sanpham.chitiet', ['tenloai_slug' => $sp->loaisanpham->tenloai_slug, 'tensanpham_slug' => $sp->tensanpham_slug]) }}">
                            <img src="{{ asset('storage/app/private/' . $sp->hinhanh) }}"
                                alt="{{ $sp->tensanpham }}"
                                class="card-img-top"
                                style="height: 200px; object-fit: contain;">
                        </a>
                        <div class="card-body">
                            <h3 class="product-title fs-sm">
                                <a href="{{ route('frontend.sanpham.chitiet', ['tenloai_slug' => $sp->loaisanpham->tenloai_slug, 'tensanpham_slug' => $sp->tensanpham_slug]) }}">
                                    {{ $sp->tensanpham }}
                                </a>
                            </h3>
                            <div class="d-flex justify-content-between">
                                <div class="product-price">
                                    <span class="text-accent">{{ number_format($sp->dongia) }}đ</span>
                                </div>
                            </div>
                        </div>
                        <div class="card-footer">
                            <a href="{{ route('frontend.giohang.them', ['tensanpham_slug' => $sp->tensanpham_slug]) }}"
                                class="btn btn-primary btn-sm w-100">
                                <i class="ci-cart fs-sm me-1"></i>Thêm vào giỏ
                            </a>
                        </div>
                        
                    </div>
                </div>

                <style>
                    .product-hover {
                        transition: all 0.3s ease;
                    }

                    .product-hover:hover {
                        transform: translateY(-5px);
                        box-shadow: 0 .5rem 1rem rgba(0, 0, 0, .15) !important;
                    }
                </style>
                @endforeach
            </div>
        </div>
    </div>
    @endsection