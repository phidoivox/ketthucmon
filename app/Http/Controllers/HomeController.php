<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;
use App\Models\Blog;
use App\Models\Order;
use App\Models\Contact;
use App\Models\Setting;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class HomeController extends Controller
{
    public function index()
    {
        // 1. Sản phẩm mới (Chỉ lấy sản phẩm còn hàng)
        $new_products = Product::where('status', 'active')
            ->where('quantity', '>', 0)
            ->withAvg('reviews', 'rating')
            ->withCount('reviews')
            ->latest()
            ->take(8)->get();
        
        // 2. Sản phẩm khuyến mãi (Có giá cũ > giá hiện tại và còn hàng)
        $sale_products = Product::where('status', 'active')
            ->where('quantity', '>', 0)
            ->where('old_price', '>', 0)
            ->whereRaw('old_price > price')
            ->withAvg('reviews', 'rating')
            ->withCount('reviews')
            ->take(8)->get();

        // 3. Tất cả sản phẩm (Chỉ lấy sản phẩm còn hàng)
        $all_products = Product::where('status', 'active')
            ->where('quantity', '>', 0)
            ->withAvg('reviews', 'rating')
            ->withCount('reviews')
            ->paginate(12);

        return view('index', compact('new_products', 'sale_products', 'all_products'));
    }

    public function about()
    {
        return view('pages.about');
    }

    public function contact()
    {
        return view('pages.contact');
    }

    public function contactSubmit(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'phone' => 'required',
            'email' => 'nullable|email',
            'message' => 'nullable',
            'cf-turnstile-response' => [new \App\Rules\Turnstile],
        ]);

        $contact = Contact::create([
            'name' => $request->name,
            'phone' => $request->phone,
            'email' => $request->email ?? '',
            'message' => $request->message ?? '',
            'status' => 'new'
        ]);

        // Gửi Mail thông báo (nếu có cấu hình email liên hệ)
        $settings = Setting::first();
        if ($settings && $settings->site_email_contact) {
            try {
                \Illuminate\Support\Facades\Mail::to($settings->site_email_contact)->send(new \App\Mail\ContactMail($contact));
            } catch (\Exception $e) {
                // Log lỗi hoặc bỏ qua để không làm gián đoạn quá trình gửi liên hệ của khách
                \Illuminate\Support\Facades\Log::error("Lỗi gửi mail liên hệ: " . $e->getMessage());
            }
        }

        if ($request->ajax()) {
            return response()->json(['status' => 'success']);
        }

        return back()->with('success', 'Gửi lời nhắn thành công! Chúng tôi sẽ liên hệ lại sớm nhất.');
    }

    public function business()
    {
        return view('pages.business');
    }

    public function blog(Request $request)
    {
        $query = Blog::latest();
        
        if ($request->search) {
            $query->where('title', 'LIKE', '%' . $request->search . '%')
                  ->orWhere('summary', 'LIKE', '%' . $request->search . '%');
        }

        $blogs = $query->paginate(6);
        return view('pages.blog.index', compact('blogs'));
    }

    public function blogDetail($slug)
    {
        $blog = Blog::where('slug', $slug)->firstOrFail();
        $blog->increment('views');
        return view('pages.blog.detail', compact('blog'));
    }

    public function profile()
    {
        return view('pages.user.profile');
    }

    public function profileUpdate(Request $request)
    {
        $request->validate([
            'email' => 'required|email|unique:users,email,' . auth()->id(),
        ]);

        auth()->user()->update([
            'email' => $request->email
        ]);

        return back()->with('success', 'Cập nhật thông tin thành công!');
    }

    public function changePassword()
    {
        return view('pages.user.change_password');
    }

    public function changePasswordUpdate(Request $request)
    {
        $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', Password::min(6)],
        ]);

        auth()->user()->update([
            'password' => Hash::make($request->password),
        ]);

        return back()->with('success', 'Đổi mật khẩu thành công!');
    }

    public function history(Request $request)
    {
        $search = $request->query('q');
        $query = Order::where('user_id', auth()->id());

        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('order_code', 'LIKE', '%' . $search . '%')
                  ->orWhere('items', 'LIKE', '%' . $search . '%');
            });
        }

        $orders = $query->latest()->paginate(10);
        return view('pages.user.history', compact('orders', 'search'));
    }

    public function addressStore(Request $request)
    {
        $request->validate([
            'fullname' => 'required',
            'phone' => 'required',
            'address' => 'required',
        ]);

        if ($request->is_default) {
            \App\Models\UserAddress::where('user_id', auth()->id())->update(['is_default' => 0]);
        }

        \App\Models\UserAddress::create([
            'user_id' => auth()->id(),
            'fullname' => $request->fullname,
            'phone' => $request->phone,
            'address' => $request->address,
            'is_default' => $request->is_default ? 1 : 0
        ]);

        return back()->with('success', 'Đã thêm địa chỉ mới!');
    }

    public function addressUpdate(Request $request)
    {
        $request->validate([
            'address_id' => 'required',
            'fullname' => 'required',
            'phone' => 'required',
            'address' => 'required',
        ]);

        $address = \App\Models\UserAddress::where('id', $request->address_id)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        if ($request->is_default) {
            \App\Models\UserAddress::where('user_id', auth()->id())->update(['is_default' => 0]);
        }

        $address->update([
            'fullname' => $request->fullname,
            'phone' => $request->phone,
            'address' => $request->address,
            'is_default' => $request->is_default ? 1 : 0
        ]);

        return back()->with('success', 'Đã cập nhật địa chỉ!');
    }

    public function addressDelete($id)
    {
        $address = \App\Models\UserAddress::where('id', $id)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        if ($address->is_default) {
            return back()->with('error', 'Không thể xóa địa chỉ mặc định!');
        }

        $address->delete();

        return back()->with('success', 'Đã xóa địa chỉ!');
    }
}
