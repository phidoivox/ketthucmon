<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\RegisterRequest;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use App\Mail\ResetPasswordMail;
use App\Mail\WelcomeMail;
use Carbon\Carbon;

class AuthController extends Controller
{
    public function login()
    {
        if (Auth::check()) {
            return redirect()->route('home');
        }
        return view('auth.login');
    }

    public function loginPost(LoginRequest $request)
    {
        $user = User::where('username', $request->username)->first();

        if ($user) {
            // Kiểm tra trạng thái tài khoản trước khi đăng nhập
            if ($user->active == 'false' || $user->active == '0') {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Tài khoản của bạn chưa được kích hoạt.'
                ]);
            }

            if ($user->ban == 1) {
                $reason = $user->lydo_ban ? ": " . $user->lydo_ban : ".";
                return response()->json([
                    'status' => 'error',
                    'message' => 'Tài khoản của bạn đã bị khóa' . $reason
                ]);
            }
        }

        if (Auth::attempt(['username' => $request->username, 'password' => $request->password], $request->has('remember'))) {
            $request->session()->regenerate();
            return response()->json([
                'status' => 'success',
                'message' => 'Đăng nhập thành công!',
                'redirect' => route('home')
            ]);
        }

        return response()->json([
            'status' => 'error',
            'message' => 'Tên đăng nhập hoặc mật khẩu không chính xác!'
        ]);
    }

    public function register()
    {
        if (Auth::check()) {
            return redirect()->route('home');
        }
        return view('auth.register');
    }

    public function registerPost(RegisterRequest $request)
    {
        $user = User::create([
            'username' => $request->username,
            'email' => $request->email ?? $request->username . '@tota.vn',
            'password' => Hash::make($request->password),
            'money' => 0,
            'level' => 0,
            'active' => 'true',
            'ip' => $request->ip(),
        ]);

        try {
            Mail::to($user->email)->send(new WelcomeMail($user));
        } catch (\Exception $e) {
            \Log::error('Welcome Email Error: ' . $e->getMessage());
        }

        Auth::login($user);

        return response()->json([
            'status' => 'success',
            'message' => 'Đăng ký tài khoản thành công!',
            'redirect' => route('home')
        ]);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('home')->with('success', 'Đã đăng xuất.');
    }

    public function forgotPassword()
    {
        return view('auth.forgot-password');
    }

    public function forgotPasswordPost(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
            'cf-turnstile-response' => [new \App\Rules\Turnstile],
        ], [
            'email.required' => 'Vui lòng nhập email.',
            'email.email' => 'Email không đúng định dạng.',
            'email.exists' => 'Email này chưa được đăng ký trong hệ thống.'
        ]);

        $token = bin2hex(random_bytes(32));

        DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $request->email],
            [
                'email' => $request->email,
                'token' => Hash::make($token),
                'created_at' => Carbon::now()
            ]
        );

        $user = User::where('email', $request->email)->first();
        $resetUrl = route('password.reset', ['token' => $token]) . '?email=' . urlencode($request->email);

        try {
            Mail::to($request->email)->send(new ResetPasswordMail($user, $resetUrl));
            return response()->json([
                'status' => 'success',
                'message' => 'Email khôi phục đã được gửi! Vui lòng kiểm tra hộp thư.'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Không thể gửi email lúc này. Vui lòng thử lại sau!'
            ]);
        }
    }

    public function resetPassword($token)
    {
        return view('auth.reset-password', ['token' => $token, 'email' => request()->email]);
    }

    public function resetPasswordPost(Request $request)
    {
        $request->validate([
            'token' => 'required',
            'email' => 'required|email|exists:users,email',
            'password' => 'required|min:6|confirmed',
        ], [
            'password.required' => 'Vui lòng nhập mật khẩu mới.',
            'password.min' => 'Mật khẩu phải từ 6 ký tự.',
            'password.confirmed' => 'Mật khẩu xác nhận không khớp.'
        ]);

        $reset = DB::table('password_reset_tokens')->where('email', $request->email)->first();

        if (!$reset || !Hash::check($request->token, $reset->token)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Token không hợp lệ hoặc đã hết hạn.'
            ]);
        }

        // Check expiry (60 mins)
        if (Carbon::parse($reset->created_at)->addMinutes(60)->isPast()) {
             return response()->json([
                'status' => 'error',
                'message' => 'Token đã hết hạn.'
            ]);
        }

        $user = User::where('email', $request->email)->first();
        $user->update([
            'password' => Hash::make($request->password),
            'token' => null 
        ]);

        DB::table('password_reset_tokens')->where('email', $request->email)->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Mật khẩu đã được cập nhật thành công!',
            'redirect' => route('login')
        ]);
    }
}
