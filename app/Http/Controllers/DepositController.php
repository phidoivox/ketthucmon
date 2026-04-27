<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Deposit;
use Illuminate\Support\Str;

class DepositController extends Controller
{
    public function index()
    {
        $pendingDeposit = Deposit::where('username', auth()->user()->username)
            ->where('status', 'pending')
            ->where('expires_at', '>', now())
            ->latest()
            ->first();

        $recentDeposits = Deposit::where('username', auth()->user()->username)
            ->latest()
            ->take(10)
            ->get();

        return view('pages.user.deposit', compact('pendingDeposit', 'recentDeposits'));
    }

    public function create(Request $request)
    {
        $amount = intval(str_replace(['.', ','], '', $request->amount ?? 0));
        $min = 10000;
        $max = 50000000;

        if ($amount < $min || $amount > $max) {
            return back()->with('error', "Số tiền nạp không hợp lệ (Min: " . number_format($min) . "đ, Max: " . number_format($max) . "đ)");
        }

        $depositCode = 'NAP' . strtoupper(Str::random(6));
        $transferContent = "QUATET NAP " . auth()->user()->username . " " . $depositCode;

        Deposit::create([
            'user_id' => auth()->id(),
            'username' => auth()->user()->username,
            'deposit_code' => $depositCode,
            'amount' => $amount,
            'transfer_content' => $transferContent,
            'status' => 'pending',
            'expires_at' => now()->addMinutes(15),
            'ip_address' => $request->ip(),
        ]);

        return back()->with('success', 'Tạo đơn nạp tiền thành công!');
    }

    public function cancel(Request $request)
    {
        $deposit = Deposit::where('deposit_code', $request->deposit_code)
            ->where('username', auth()->user()->username)
            ->where('status', 'pending')
            ->firstOrFail();

        $deposit->update([
            'status' => 'cancelled',
            'note' => 'Người dùng tự hủy giao dịch'
        ]);

        return back()->with('success', 'Đã hủy giao dịch.');
    }
}
