<?php

namespace App\Listeners;

use App\Events\PaymentReceived;
use App\Models\Deposit;
use App\Models\User;
use App\Models\SepayWebhookLog;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class HandlePaymentReceived
{
    public function handle(PaymentReceived $event): void
    {
        $data = $event->paymentData;

        // Ghi log webhook
        SepayWebhookLog::create([
            'sepay_id' => $data['id'] ?? null,
            'gateway' => $data['gateway'] ?? null,
            'transaction_date' => $data['transactionDate'] ?? null,
            'account_number' => $data['accountNumber'] ?? null,
            'sub_account' => $data['subAccount'] ?? null,
            'amount_in' => $data['amountIn'] ?? 0,
            'amount_out' => $data['amountOut'] ?? 0,
            'accumulated_balance' => $data['accumulatedBalance'] ?? 0,
            'content' => $data['content'] ?? null,
            'reference_number' => $data['referenceNumber'] ?? null,
            'description' => $data['description'] ?? null,
            'raw_data' => json_encode($data),
        ]);

        $amount = (int) ($data['amountIn'] ?? 0);
        $content = $data['content'] ?? '';

        if ($amount <= 0) return;

        // Tìm giao dịch nạp tiền
        $deposit = $this->findDeposit($content, $amount);

        if ($deposit) {
            DB::transaction(function () use ($deposit, $amount) {
                $deposit->update([
                    'status' => 'completed',
                    'completed_at' => now(),
                    'note' => 'Thanh toán tự động qua SePay'
                ]);

                $user = User::find($deposit->user_id);
                if ($user) {
                    $user->increment('money', $amount);
                    Log::info("Payment Success: Added $amount to user {$user->username}");
                }
            });
        }
    }

    protected function findDeposit($content, $amount)
    {
        // 1. Tìm theo mã giao dịch trong nội dung
        if (preg_match('/NAP(\d+)/i', $content, $matches)) {
            $depositId = $matches[1];
            return Deposit::where('id', $depositId)->where('status', 'pending')->first();
        }

        // 2. Tìm theo mã nạp (deposit_code)
        if (preg_match('/TOTA(\w+)/i', $content, $matches)) {
            $code = 'TOTA' . $matches[1];
            return Deposit::where('deposit_code', $code)->where('status', 'pending')->first();
        }

        // 3. Fallback: Tìm theo số tiền và thời gian
        return Deposit::where('status', 'pending')
            ->where('amount', $amount)
            ->where('created_at', '>', now()->subMinutes(60))
            ->latest()
            ->first();
    }
}
