<?php

namespace App\Traits;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

trait BalanceManager
{
    /**
     * Cộng tiền cho người dùng
     */
    public function deposit(int $amount, string $note = ''): bool
    {
        if ($amount <= 0) return false;

        return DB::transaction(function () use ($amount, $note) {
            $this->increment('money', $amount);
            
            Log::info("Balance Added: +$amount to user {$this->username}. Note: $note");
            
            return true;
        });
    }

    /**
     * Trừ tiền người dùng (Thanh toán)
     */
    public function withdraw(int $amount, string $note = ''): bool
    {
        if ($amount <= 0) return false;

        return DB::transaction(function () use ($amount, $note) {
            // Khóa bản ghi user để lấy số tiền chính xác nhất
            $user = DB::table('users')->where('id', $this->id)->lockForUpdate()->first();

            if ($user->money < $amount) {
                return false;
            }

            // Thực hiện trừ tiền
            DB::table('users')->where('id', $this->id)->decrement('money', $amount);
            
            // Làm mới dữ liệu cho object hiện tại
            $this->refresh();

            Log::info("Balance Deduced: -$amount from user {$this->username}. Note: $note");
            
            return true;
        });
    }
}
