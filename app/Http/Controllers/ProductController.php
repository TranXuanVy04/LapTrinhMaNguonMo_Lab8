<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        // Lấy danh sách sản phẩm kèm category và phân trang 10 sản phẩm/trang
        $products = Product::with('category')->paginate(10);

        // Trả về view kèm biến $products
        return view('products.index', compact('products'));
    }
}