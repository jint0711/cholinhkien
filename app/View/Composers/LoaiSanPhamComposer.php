<?php

namespace App\View\Composers;

use App\Models\LoaiSanPham;
use Illuminate\View\View;

class LoaiSanPhamComposer
{
    public function compose(View $view): void
    {
        $view->with('loaisanpham', LoaiSanPham::orderBy('tenloai')->get());
    }
}
