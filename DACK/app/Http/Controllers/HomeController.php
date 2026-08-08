<?php
namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::query();

        // CHỨC NĂNG TÌM KIẾM THEO TÊN
        if ($request->has('search') && $request->search != '') {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        // CHỨC NĂNG LỌC THEO DANH MỤC
        if ($request->has('category_id') && $request->category_id != '') {
            $query->where('category_id', $request->category_id);
        }

        // PHÂN TRANG 8 SẢN PHẨM/TRANG (withQueryString để giữ lại tham số tìm kiếm khi chuyển trang)
        $products   = $query->paginate(8)->appends($request->all());
        $categories = Category::all();

        return view('client.home', compact('products', 'categories'));
    }
}
