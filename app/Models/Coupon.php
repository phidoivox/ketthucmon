<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Coupon extends Model
{
    protected $fillable = [
        'code', 'type', 'value', 'min_order_value', 'max_discount', 
        'quantity', 'used_count', 'start_date', 'end_date', 'status'
    ];

    /**
     * Kiểm tra mã giảm giá có hợp lệ hay không
     */
    public function isValid($totalAmount)
    {
        if ($this->status !== 'active') return false;
        if ($this->quantity > 0 && $this->used_count >= $this->quantity) return false;
        
        $now = Carbon::now();
        if ($this->start_date && $now->lt($this->start_date)) return false;
        if ($this->end_date && $now->gt($this->end_date)) return false;
        
        if ($totalAmount < $this->min_order_value) return false;

        return true;
    }

    /**
     * Tính toán số tiền được giảm
     */
    public function calculateDiscount($totalAmount)
    {
        $discount = 0;
        if ($this->type === 'fixed') {
            $discount = $this->value;
        } else {
            $discount = ($totalAmount * $this->value) / 100;
            if ($this->max_discount && $discount > $this->max_discount) {
                $discount = $this->max_discount;
            }
        }
        
        return min($discount, $totalAmount); // Không giảm quá tổng tiền
    }
}
