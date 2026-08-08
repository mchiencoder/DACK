<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index()
    {
        // Lấy sản phẩm kèm theo thông tin danh mục (Eager Loading)
        $products = Product::with('category')->paginate(10);
        return view('admin.products.index', compact('products'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('admin.products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'        => 'required',
            'category_id' => 'required',
            'price'       => 'required|numeric',
            'image'       => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $data = $request->all();
        // Xử lý upload ảnh
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        Product::create($data);
        return redirect()->route('admin.products.index')->with('success', 'Thêm nội thất thành công!');
    }

    // Giao diện chỉnh sửa sản phẩm
    public function edit(Product $product)
    {
        // Lấy toàn bộ danh mục để đưa vào thẻ <select>
        $categories = Category::all();

        // Trả về view edit kèm theo dữ liệu của sản phẩm hiện tại
        return view('admin.products.edit', compact('product', 'categories'));
    }

    // Xử lý lưu dữ liệu cập nhật
    public function update(Request $request, Product $product)
    {
        // 1. Validate dữ liệu đầu vào
        $request->validate([
            'name'        => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'price'       => 'required|numeric|min:0',
            'quantity'    => 'required|integer|min:0',
            'image'       => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $data = $request->all();

        // 2. Xử lý ảnh nếu Admin có chọn tải ảnh mới lên
        if ($request->hasFile('image')) {
            // Kiểm tra xem sản phẩm có ảnh cũ không, nếu có thì xóa khỏi storage
            if ($product->image && Storage::disk('public')->exists($product->image)) {
                Storage::disk('public')->delete($product->image);
            }
            // Lưu ảnh mới
            $data['image'] = $request->file('image')->store('products', 'public');
        } else {
            // Nếu không upload ảnh mới, giữ nguyên đường dẫn ảnh cũ để không bị ghi đè thành null
            $data['image'] = $product->image;
        }

        // 3. Cập nhật dữ liệu vào database
        $product->update($data);

        // 4. Chuyển hướng về trang danh sách kèm thông báo
        return redirect()->route('admin.products.index')->with('success', 'Cập nhật nội thất thành công!');
    }

    // Xóa sản phẩm
    public function destroy(Product $product)
    {
        // 1. Kiểm tra và xóa file ảnh vật lý trong thư mục storage trước
        if ($product->image && Storage::disk('public')->exists($product->image)) {
            Storage::disk('public')->delete($product->image);
        }

        // 2. Xóa bản ghi trong database
        $product->delete();

        // 3. Chuyển hướng về trang danh sách
        return redirect()->route('admin.products.index')->with('success', 'Đã xóa sản phẩm thành công!');
    }
    // Lưu ý ở hàm update và destroy: Nhớ kiểm tra và xóa ảnh cũ trong thư mục Storage nếu cập nhật ảnh mới hoặc xóa SP.
}
