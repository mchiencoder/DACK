<?php
namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;

class OrderController extends Controller
{
    // Xem danh sách lịch sử mua hàng của user hiện tại
    public function history()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        $orders = $user->orders()->orderBy('created_at', 'desc')->get();
        return view('client.orders.history', compact('orders'));
    }

    // Xem chi tiết đơn hàng (Cần bảo vệ chặn ID ảo)
    public function show(Order $order)
    {
        // Thay $this->authorize bằng Gate::authorize để hết báo đỏ
        Gate::authorize('view', $order);

        $order->load('orderItems.product'); // Tải dữ liệu kèm theo
        return view('client.orders.show', compact('order'));
    }
}
