<?php
namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    /**
     * Hiển thị trang Checkout
     */
    public function index(Request $request)
    {
        $cart = session()->get('cart', []);

        // Kiểm tra giỏ hàng
        if (empty($cart)) {
            return redirect()->back()
                ->with('error', 'Giỏ hàng đang trống.');
        }

        // Tính tổng tiền
        $total = 0;

        foreach ($cart as $item) {
            $total += (float) $item['price'] * (int) $item['quantity'];
        }

        return view('checkout.index', compact('cart', 'total'));
    }

    /**
     * Xử lý thanh toán
     */
    public function process(Request $request)
    {
        // Lấy user đang đăng nhập
        $user = User::find(auth()->id());

        // Kiểm tra user
        if (! $user) {
            return redirect()->back()
                ->with('error', 'Không tìm thấy tài khoản.');
        }

        // Lấy Cart từ Session
        $cart = session()->get('cart', []);

        // Kiểm tra Cart
        if (empty($cart)) {
            return redirect()->back()
                ->with('error', 'Giỏ hàng đang trống.');
        }

        // Tính tổng tiền
        $total = 0;

        foreach ($cart as $item) {
            $total += (float) $item['price'] * (int) $item['quantity'];
        }

        // Kiểm tra số dư
        if ((float) $user->balance < $total) {
            return redirect()->back()
                ->with(
                    'error',
                    'Số dư tài khoản không đủ để thanh toán.'
                );
        }

        try {

            DB::transaction(function () use ($user, $cart, $total) {

                /*
                 * 1. Tạo Order
                 */
                $order = Order::create([
                    'user_id'      => $user->id,
                    'total_amount' => $total,
                    'status'       => 'paid',
                ]);

                /*
                 * 2. Tạo OrderItem
                 * 3. Kiểm tra và trừ tồn kho
                 */
                foreach ($cart as $item) {

                    // Tìm sản phẩm
                    $product = Product::findOrFail(
                        $item['product_id']
                    );

                    // Số lượng khách mua
                    $quantity = (int) $item['quantity'];

                    // Kiểm tra tồn kho
                    if ($product->quantity < $quantity) {
                        throw new \Exception(
                            'Sản phẩm "' .
                            $product->name .
                            '" không đủ số lượng.'
                        );
                    }

                    /*
                     * Tạo OrderItem
                     */
                    OrderItem::create([
                        'order_id'   => $order->id,
                        'product_id' => $product->id,
                        'quantity'   => $quantity,
                        'price'      => $product->price,
                    ]);

                    /*
                     * Trừ tồn kho
                     */
                    $product->quantity =
                    $product->quantity - $quantity;

                    $product->save();
                }

                /*
                 * 4. Trừ Balance
                 */
                $user->balance =
                (float) $user->balance - (float) $total;

                $user->save();
            });

            /*
             * 5. Thanh toán thành công
             * Xóa Cart Session
             */
            session()->forget('cart');

            return redirect('/')
                ->with(
                    'success',
                    'Thanh toán thành công!'
                );

        } catch (\Exception $e) {

            return redirect()->back()
                ->with(
                    'error',
                    $e->getMessage()
                );
        }
    }
}
