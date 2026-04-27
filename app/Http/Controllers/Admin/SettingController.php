<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Setting;

class SettingController extends Controller
{
    public function index()
    {
        $settings = Setting::first() ?: new Setting();
        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $settings = Setting::first() ?: new Setting();
        
        $data = $request->except(['_token']);
        
        // Handle checkboxes
        $data['baotri'] = $request->has('baotri') ? 1 : 0;
        $data['turnstile_enabled'] = $request->has('turnstile_enabled') ? 1 : 0;

        // Lọc bỏ các giá trị null để tránh lỗi Integrity constraint violation
        // Hoặc có thể dùng array_filter($data, fn($value) => !is_null($value))
        $data = array_map(function($value) {
            return is_null($value) ? '' : $value;
        }, $data);

        $settings->fill($data);
        $settings->save();

        return back()->with('success', 'Cập nhật cấu hình website thành công!');
    }
}
