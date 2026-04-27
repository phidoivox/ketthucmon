<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Deposit;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class DepositController extends Controller
{
    public function index(Request $request)
    {
        $query = Deposit::with('user');

        // Filters
        if ($request->search) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('deposit_code', 'like', "%$search%")
                  ->orWhereHas('user', function($qu) use ($search) {
                      $qu->where('username', 'like', "%$search%");
                  });
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $deposits = $query->latest()->paginate(20)->withQueryString();

        // Stats
        $stats = [
            'total_amount' => Deposit::where('status', 'completed')->sum('amount'),
            'pending' => Deposit::where('status', 'pending')->count(),
            'completed' => Deposit::where('status', 'completed')->count(),
            'cancelled' => Deposit::whereIn('status', ['cancelled', 'expired'])->count(),
        ];

        return view('admin.deposits.index', compact('deposits', 'stats'));
    }

    public function show(Deposit $deposit)
    {
        if (request()->ajax()) {
            return response()->json([
                'success' => true,
                'deposit' => $deposit->load('user')
            ]);
        }
        return abort(404);
    }

    public function update(Request $request, Deposit $deposit)
    {
        if ($request->ajax()) {
            $request->validate(['status' => 'required']);
            
            $newStatus = $request->status;
            
            if ($newStatus === 'completed' && $deposit->status !== 'completed') {
                DB::transaction(function() use ($deposit) {
                    $user = $deposit->user;
                    $user->increment('money', $deposit->amount);
                    $deposit->update([
                        'status' => 'completed',
                        'completed_at' => now()
                    ]);
                });
                return response()->json(['success' => true, 'message' => 'Duyệt nạp tiền thành công!']);
            }

            $deposit->update(['status' => $newStatus]);
            return response()->json(['success' => true, 'message' => 'Cập nhật trạng thái thành công!']);
        }
        return abort(404);
    }

    public function destroy(Deposit $deposit)
    {
        $deposit->delete();
        if (request()->ajax()) {
            return response()->json(['success' => true, 'message' => 'Đã xóa giao dịch.']);
        }
        return back()->with('success', 'Đã xóa giao dịch.');
    }
}
