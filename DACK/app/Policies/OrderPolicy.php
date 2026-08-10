<?php
namespace App\Policies;

use App\Models\Order;
use App\Models\User;

class OrderPolicy
{
    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Order $order): bool
    {
        // Trả về true nếu đơn hàng này thuộc về người dùng đang đăng nhập
        return $user->id === $order->user_id;
    }
}
