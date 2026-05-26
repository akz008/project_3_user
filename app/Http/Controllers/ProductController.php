<?php
namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    // getAllProducts()
    public function index() {
        return response()->json(Product::orderBy('name')->get());
    }

    // getProductById()
    public function show($id) {
        $product = Product::find($id);
        if (!$product) return response()->json(['message' => 'Produk tidak ditemukan'], 404);
        return response()->json($product);
    }

    // getProductsByCategory()
    public function byCategory($category) {
        return response()->json(Product::where('category', $category)->get());
    }

    // searchProducts()
    public function search(Request $request) {
        $keyword = $request->query('q', '');
        return response()->json(
            Product::where('name', 'LIKE', "%$keyword%")
                   ->orWhere('category', 'LIKE', "%$keyword%")
                   ->get()
        );
    }
}