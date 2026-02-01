<?php

namespace App\Http\Controllers;

use App\Models\NguoiDung;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;
use App\Models\LoaiSanPham;
use App\Models\HangSanXuat;
use App\Models\SanPham;
use Gloudemans\Shoppingcart\Facades\Cart;
use Illuminate\Support\Facades\Mail;
use App\Models\DonHang;
use App\Models\DonHang_ChiTiet;
use App\Mail\DatHangThanhCongEmail;
use App\Models\ChuDe;
use App\Models\BaiViet;
use GuzzleHttp\Client;
use App\Mail\LienHeThanhCongEmail;




class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */

    public function __construct()
    {
        //$this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function getHome()
    {
        $loaisanpham = LoaiSanPham::orderBy('tenloai')->get();
        $hangsanxuat = HangSanXuat::orderBy('tenhang')->get();
        return view('frontend.home', compact('loaisanpham', 'hangsanxuat'));
    }
    public function getSanPham($tenloai_slug = '')
    {
       /* // Bổ sung code tại đây
        $loaisanpham = LoaiSanPham::where('tenloai_slug', $tenloai_slug)->firstOrFail();
        $sanpham=SanPham::where('loaisanpham_id',$loaisanpham->id)->paginate(8);
        $tenloai=$loaisanpham->tenloai;
        return view('frontend.sanpham',compact('sanpham','tenloai')); */
        if ($tenloai_slug) {
            $loai = LoaiSanPham::where('tenloai_slug', $tenloai_slug)->firstOrFail();

            // Đổi tên biến để khớp với tên muốn truyền vào view
            $sanpham = SanPham::where('loaisanpham_id', $loai->id)
                ->paginate(12);

            return view('frontend.sanpham', compact('sanpham', 'loai'));
        }

        $sanpham = SanPham::paginate(12);
        return view('frontend.sanpham', compact('sanpham'));
    }
    public function getSanPham_TimKiem( Request $request)
    {
        $this->validate($request, [
            'tukhoa' => ['required', 'string', 'max:255'],
        ]);
        $tukhoa = $request->tukhoa;
        $sanpham_timkiem = SanPham::where('tensanpham', 'LIKE', "%$tukhoa%")->paginate(8)->appends(['tukhoa' => $tukhoa]);
        return view('frontend.sanpham_timkiem', compact('sanpham_timkiem', 'tukhoa'));
    }
   

    public function getBaiViet($tenchude_slug = '')
    {
        // Bổ sung code tại đây
        if (empty($tenchude_slug)) {
            $title = 'Tin tức';
            $baiviet = BaiViet::where('kichhoat', 1)
                ->where('kiemduyet', 1)
                ->orderBy('created_at', 'desc')
                ->paginate(20);
        } else {
            $chude = ChuDe::where('tenchude_slug', $tenchude_slug)
                ->firstOrFail();
            $title = $chude->tenchude;
            $baiviet = BaiViet::where('kichhoat', 1)
                ->where('kiemduyet', 1)
                ->where('chude_id', $chude->id)
                ->orderBy('created_at', 'desc')
                ->paginate(20);
        }

        return view('frontend.baiviet', compact('title', 'baiviet'));
    }

    public function getBaiViet_ChiTiet($tenchude_slug = '', $tieude_slug = '')
    {
        // Bổ sung code tại đây
        $tieude_id = explode('.', $tieude_slug);
        $tieude = explode('-', $tieude_id[0]);
        $baiviet_id = $tieude[count($tieude) - 1];

        $baiviet = BaiViet::where('kichhoat', 1)
            ->where('kiemduyet', 1)
            ->where('id', $baiviet_id)
            ->firstOrFail();

        if (!$baiviet) abort(404);

        // Cập nhật lượt xem
        $daxem = 'BV' . $baiviet_id;
        if (!session()->has($daxem)) {
            $orm = BaiViet::find($baiviet_id);
            $orm->luotxem = $baiviet->luotxem + 1;
            $orm->save();
            session()->put($daxem, 1);
        }

        $baivietcungchuyemuc = BaiViet::where('kichhoat', 1)
            ->where('kiemduyet', 1)
            ->where('chude_id', $baiviet->chude_id)
            ->where('id', '!=', $baiviet_id)
            ->orderBy('created_at', 'desc')
            ->take(4)->get();

        return view('frontend.baiviet_chitiet', compact('baiviet', 'baivietcungchuyemuc', 'baiviet_id'));
    }
    public function getGioHang()
    {
        // Bổ sung code tại đây
        if (Cart::count() > 0)
            return view('frontend.giohang');
        else
            return view('frontend.giohangrong');
    }
    public function getGioHang_Them($tensanpham_slug = '',Request $request)
    {
        // Bổ sung code tại đây
        $sanpham = SanPham::where('tensanpham_slug', $tensanpham_slug)->first();
        $soluong=$request->soluong;
        Cart::add([
            'id' => $sanpham->id,
            'name' => $sanpham->tensanpham,
            'price' => $sanpham->dongia,
            'qty' => $request->query('soluong',1),
            'weight' => 0,
            'options' => [
                'image' => $sanpham->hinhanh
            ]
        ]);

        return redirect()->route('frontend.home');
    }

    public function getGioHang_Xoa($row_id)
    {
        // Bổ sung code tại đây
        Cart::remove($row_id);

        return redirect()->route('frontend.giohang');
    }

    public function getGioHang_Giam($row_id)
    {
        // Bổ sung code tại đây
        $row = Cart::get($row_id);

        // Nếu số lượng là 1 thì không giảm được nữa
        if ($row->qty > 1) {
            Cart::update($row_id, $row->qty - 1);
        }

        return redirect()->route('frontend.giohang');
    }

    public function getGioHang_Tang($row_id)
    {
        // Bổ sung code tại đây
        $row = Cart::get($row_id);

        // Không được tăng vượt quá 10 sản phẩm
        if ($row->qty < 10) {
            Cart::update($row_id, $row->qty + 1);
        }

        return redirect()->route('frontend.giohang');
    }

    public function postGioHang_CapNhat(Request $request)
    {
        // Bổ sung code tại đây
        foreach ($request->qty as $row_id => $quantity) {
            if ($quantity <= 0)
                Cart::update($row_id, 1);
            else if ($quantity > 10)
                Cart::update($row_id, 10);
            else
                Cart::update($row_id, $quantity);
        }

        return redirect()->route('frontend.giohang');
    }

   

    public function getLienHe()
    {
        return view('frontend.lienhe');
    }

    // Trang đăng ký dành cho khách hàng
    public function getDangKy()
    {
        return view('user.dangky');
    }
    // Trang đăng nhập dành cho khách hàng
    public function getDangNhap()
    {
        if (Auth::check())
            return redirect()->route('user.home');
        else
            return view('user.dangnhap');
    }
    // Chuyển tới màn hình Đăng nhập bằng Google
 public function getGoogleLogin()
 {
 return Socialite::driver('google')->redirect();
 }

    // Xử lý phản hồi sau khi đăng nhập thành công ở Google
    public function getGoogleCallback()
    {
        try
        {
            $user = Socialite::driver('google')
                ->setHttpClient(new \GuzzleHttp\Client(['verify' => false]))
                ->stateless()
                ->user();
        }
        catch(Exception $e)
        {
            return redirect()->route('user.dangnhap')->with('warning', 'Lỗi xác thực. Xin vui lòng thử lại!');
        }

        $existingUser = User::where('email', $user->email)->first();
        if($existingUser)
        {
            // Nếu người dùng đã tồn tại thì đăng nhập
            Auth::login($existingUser, true);
            return redirect()->route('user.home');
        }
        else
        {
            // Nếu chưa tồn tại người dùng thì thêm mới
            $newUser = User::create([
                'name' => $user->name,
                'email' => $user->email,
                'username' => Str::before($user->email, '@'),
                'password' => Hash::make('larashop@2025'), // Gán mật khẩu tự do
            ]);

            // Sau đó đăng nhập
            Auth::login($newUser, true);
            return redirect()->route('user.home');
        }
    }
    public function getSanPhamTheoHang($tenhang_slug)
    {
        
            // Tìm hãng theo slug
            $hang = HangSanXuat::where('tenhang_slug', $tenhang_slug)->firstOrFail();
           
            // Lấy sản phẩm của hãng
            $sanpham = SanPham::where('hangsanxuat_id', $hang->id)
                ->orderBy('tensanpham')
                ->paginate(12);

            return view('frontend.sanpham_theohang', compact('sanpham', 'hang'));
    }
    public function postLienHe(Request $request) 
    {
        $request->validate([
            'HoVaTen' => ['required', 'string', 'max:255'],
            'Email' => ['required', 'email'],
            'DienThoai' => ['required', 'string', 'max:20'],
            'ChuDe' => ['required', 'string'],
            'NoiDung' => ['required', 'string'],
        ]);

        Mail::to("quanminh1783@gmail.com")->send(new LienHeThanhCongEmail($request));

        return redirect()->route('frontend.lienhethanhcong');
    }
    public function getLienHeThanhCong() 
    {
        
        return view('frontend.lienhethanhcong'); 
    } 
    public function getTuyenDung()
    {

        $baiviet = BaiViet::where('kichhoat', 1)
            ->where('kiemduyet', 1)
            ->where('chude_id', 2)
            ->orderBy('created_at', 'desc')
            ->firstOrFail();

        if (!$baiviet) abort(404);

        $baiviet_id = $baiviet->id;
        // Cập nhật lượt xem
        $daxem = 'BV' . $baiviet_id;
        if (!session()->has($daxem)) {
            $orm = BaiViet::find($baiviet_id);
            $orm->luotxem = $baiviet->luotxem + 1;
            $orm->save();
            session()->put($daxem, 1);
        }

        $baivietcungchuyemuc = BaiViet::where('kichhoat', 1)
            ->where('kiemduyet', 1)
            ->where('chude_id', $baiviet->chude_id)
            ->where('id', '!=', $baiviet_id)
            ->orderBy('created_at', 'desc')
            ->take(4)->get();

        return view('frontend.tuyendung', compact('baiviet', 'baivietcungchuyemuc', 'baiviet_id'));
    }   
    public function getSanPham_ChiTiet($tenloai_slug = '', $tensanpham_slug = '')
    {
        $sanpham = SanPham::where('tensanpham_slug', $tensanpham_slug)->firstOrFail();

        // Lấy sản phẩm liên quan cùng loại
        $splienquan = SanPham::where('loaisanpham_id', $sanpham->loaisanpham_id)
            ->where('id', '!=', $sanpham->id)
            ->limit(4)
            ->get();

        return view('frontend.sanpham_chitiet', compact('sanpham', 'splienquan'));
    }
}