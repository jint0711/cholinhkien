@extends('layouts.frontend')

@section('title', isset($loai) ? $loai->tenloai : 'Sản phẩm')

@section('content')
<div class="container">
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('frontend.home') }}">Trang chủ</a></li>
            <li class="breadcrumb-item"><a href="{{ route('frontend.sanpham') }}">Sản phẩm</a></li>
            @if(isset($loai))
            <li class="breadcrumb-item active">{{ $loai->tenloai }}</li>
            @endif
            @if(isset($hang))
            <li class="breadcrumb-item active">{{ $hang->tenhang }}</li>
            @endif
        </ol>
    </nav>


    <!-- Danh sách sản phẩm -->
    <div class="row pt-2 mx-n2">
        @foreach($sanpham as $sp)
        <div class="col-lg-3 col-md-4 col-sm-6 px-2 mb-4">
            <div class="card product-card h-100">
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
        @endforeach
    </div>

    <!-- Phân trang -->
    <div class="d-flex justify-content-center mt-4">
        {{ $sanpham->links() }}
    </div>
</div>
@endsection