<?php

namespace App\Http\Controllers;

use App\Models\SanPham;
use App\Models\LoaiSanPham;
use App\Models\HangSanXuat;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;
use App\Imports\SanPhamImport;
// Excel
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\SanPhamExport;


class SanPhamController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function getDanhSach()
    {
        $sanpham = SanPham::paginate(20);
        return view('admin.sanpham.danhsach', compact('sanpham'));
    }
    public function getThem()
    {
        $loaisanphamlist = LoaiSanPham::all();
        $hangsanxuatlist = HangSanXuat::all();

        return view('admin.sanpham.them', compact('loaisanphamlist', 'hangsanxuatlist'));
    }
    public function postThem(Request $request)
    {
        // Kiểm tra dữ liệu đầu vào (tránh lỗi SQL jection)
        //Không kiểm tra có thể dẫn đến việc dữ liệu không chính xác được lưu vào database(hangsanxuat_id, loaisanpham_id)
        $request->validate([
            'loaisanpham_id' => 'required|exists:loaisanpham,id',
            'hangsanxuat_id' => 'required|exists:hangsanxuat,id',
            'tensanpham' => 'required|string|max:255|unique:sanpham,tensanpham,',
            'soluong' => 'required|integer|min:1',
            'dongia' => 'required|numeric|min:0',
            'hinhanh' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);
        $orm = new SanPham();
        $orm->loaisanpham_id = $request->loaisanpham_id;
        $orm->hangsanxuat_id = $request->hangsanxuat_id;
        $orm->tensanpham = $request->tensanpham;
        $orm->tensanpham_slug = Str::slug($request->tensanpham, '-');
        $orm->soluong = $request->soluong;
        $orm->dongia = $request->dongia;
        $orm->motasanpham = $request->motasanpham;

        $path = null;
        if ($request->hasFile('hinhanh')) {
            // Tạo thư mục nếu chưa có
            $lsp = LoaiSanPham::find($request->loaisanpham_id);
            Storage::exists($lsp->tenloai_slug) or Storage::makeDirectory($lsp->tenloai_slug, 0775);

            // Xác định tên tập tin
            $extension = $request->file('hinhanh')->extension();
            $filename = Str::slug($request->tensanpham, '-') . '.' . $extension;

            // Upload vào thư mục và trả về đường dẫn
            $path = Storage::putFileAs($lsp->tenloai_slug, $request->file('hinhanh'), $filename);
        }
        $orm->hinhanh = $path ?? null;

        $orm->save();
        return redirect()->route('admin.sanpham')->with('success', 'Thêm thành công');
    }

    public function getSua($id)
    {
        $sanpham = SanPham::find($id);

        $loaisanphamlist = LoaiSanPham::all();
        $hangsanxuatlist = HangSanXuat::all();

        return view('admin.sanpham.sua', compact('sanpham', 'loaisanphamlist', 'hangsanxuatlist'));
    }
    public function postSua(Request $request, $id)
    {
        $request->validate([
            'loaisanpham_id' => 'required|exists:loaisanpham,id',
            'hangsanxuat_id' => 'required|exists:hangsanxuat,id',
            'tensanpham' => 'required|string|max:255|unique:sanpham,tensanpham,' . $id,
            'soluong' => 'required|integer|min:1',
            'dongia' => 'required|numeric|min:0',
            'hinhanh' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // Upload hình ảnh
        $path = null;
        if ($request->hasFile('hinhanh')) {
            // Xóa tập tin cũ
            $sp = SanPham::find($id);
            if (!empty($sp->hinhanh)) Storage::delete($sp->hinhanh);

            // Xác định tên tập tin mới
            $extension = $request->file('hinhanh')->extension();
            $filename = Str::slug($request->tensanpham, '-') . '.' . $extension;

            // Upload vào thư mục và trả về đường dẫn
            $lsp = LoaiSanPham::find($request->loaisanpham_id);
            $path = Storage::putFileAs($lsp->tenloai_slug, $request->file('hinhanh'), $filename);
        }


        // Tìm sản phẩm theo ID
        $orm = SanPham::find($id);

        $orm->loaisanpham_id = $request->loaisanpham_id;
        $orm->hangsanxuat_id = $request->hangsanxuat_id;
        $orm->tensanpham = $request->tensanpham;
        $orm->tensanpham_slug = Str::slug($request->tensanpham, '-');
        $orm->soluong = $request->soluong;
        $orm->dongia = $request->dongia;
        $orm->motasanpham = $request->motasanpham;
        $orm->hinhanh = $path ?? $orm->hinhanh ?? null;

        $orm->save();
        return redirect()->route('admin.sanpham')->with('success', 'Cập nhật thành công');
    }
    public function getXoa($id)
    {
        $orm = SanPham::find($id);
        $orm->delete();
        if (!empty($orm->hinhanh)) Storage::delete($orm->hinhanh);
        return redirect()->route('admin.sanpham');
    }

    // Nhập từ Excel
    public function postNhap(Request $request)
    {
        $request->validate([
            'file_excel' => 'required|file|mimes:xlsx,xls|max:2048',
        ]);

        Excel::import(new SanPhamImport, $request->file('file_excel'));
        return redirect()->route('admin.sanpham');
    }

    // Xuất ra Excel
    public function getXuat()
    {
        return Excel::download(new SanPhamExport, 'danh-sach-san-pham.xlsx');
    }
}
