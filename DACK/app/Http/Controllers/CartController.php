<?php
namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CartController extends Controller
{
    // 1. Xem giỏ hàng
    public function index()
    {
        $cart = session()->get('cart', []);
        return view('client.cart', compact('cart')); // Bạn tự tạo file giao diện cart.blade.php
    }

    // 2. Thêm vào giỏ
    public function add(Request $request)
    {
        $product = Product::findOrFail($request->product_id);
        $cart    = session()->get('cart', []);

        if (isset($cart[$product->id])) {
            $cart[$product->id]['quantity']++;
        } else {
            $cart[$product->id] = [
                "name"     => $product->name,
                "quantity" => 1,
                "price"    => $product->price,
                "image"    => $product->image,
            ];
        }
        session()->put('cart', $cart);
        return redirect()->back()->with('success', 'Đã thêm vào giỏ hàng!');
    }

    // 3. Xử lý Thanh toán (STT 6)
    public function checkout()
    {
        $cart = session()->get('cart');
        /** @var \App\Models\User $user */
        $user = Auth::user();

        if (! $cart) {
            return redirect()->back()->with('error', 'Giỏ hàng trống!');
        }

        $totalAmount = 0;
        foreach ($cart as $item) {
            $totalAmount += $item['price'] * $item['quantity'];
        }

        if ($user->balance < $totalAmount) {
            return redirect()->back()->with('error', 'Số dư tài khoản không đủ để thanh toán!');
        }

        // Bắt đầu Transaction để đảm bảo tính toàn vẹn dữ liệu
        DB::beginTransaction();
        try {
            // Trừ tiền khách hàng
            $user->balance -= $totalAmount;
            $user->save();

            // Tạo đơn hàng mới
            $order = Order::create([
                'user_id'      => $user->id,
                'total_amount' => $totalAmount,
                'status'       => 'pending',
            ]);

            // Lưu chi tiết đơn hàng
            foreach ($cart as $id => $item) {
                OrderItem::create([
                    'order_id'   => $order->id,
                    'product_id' => $id,
                    'quantity'   => $item['quantity'],
                    'price'      => $item['price'],
                ]);
            }

            // Xóa giỏ hàng Session sau khi mua xong
            session()->forget('cart');

            DB::commit();
            return redirect()->route('home')->with('success', 'Đặt hàng thành công!');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Có lỗi xảy ra khi thanh toán.');
        }
    }
    // Hàm xóa sản phẩm khỏi giỏ hàng
    public function remove(Request $request)
    {
        if ($request->id) {
            $cart = session()->get('cart');

            // Tìm và xóa phần tử khỏi mảng session
            if (isset($cart[$request->id])) {
                unset($cart[$request->id]);
                session()->put('cart', $cart);
            }

            return redirect()->back()->with('success', 'Đã xóa sản phẩm khỏi giỏ hàng!');
        }
    }
}
