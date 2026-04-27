<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;

class Order extends Model
{
    protected $fillable = [
        'order_code', 'user_id', 'fullname', 'phone', 'email', 
        'address', 'note', 'payment_method', 'items', 'total', 'shipping_fee', 'status',
        'coupon_code', 'discount_amount'
    ];

    protected $casts = [
        'items' => 'array',
    ];

    // Accessor: Định dạng tổng tiền
    protected function formattedTotal(): Attribute
    {
        return Attribute::make(
            get: fn () => number_format($this->total) . 'đ',
        );
    }

    // Accessor: Nhãn trạng thái tiếng Việt
    protected function statusLabel(): Attribute
    {
        return Attribute::make(
            get: function () {
                return [
                    'pending' => 'Chờ xác nhận',
                    'paid' => 'Đã thanh toán',
                    'processing' => 'Đang xử lý',
                    'shipping' => 'Đang giao hàng',
                    'completed' => 'Hoàn thành',
                    'cancelled' => 'Đã hủy'
                ][$this->status] ?? $this->status;
            },
        );
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
