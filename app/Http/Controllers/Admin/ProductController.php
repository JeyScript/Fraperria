<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Topping;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ProductController extends Controller
{
    public function index()
    {
        return Inertia::render('Admin/Products', [
            'products' => Product::orderBy('category')->orderBy('name')->get(),
            'toppings' => Topping::orderBy('name')->get(),
        ]);
    }

    public function storeProduct(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:120',
            'category' => 'required|in:frappe,chamoyada,tostinacho,refresco',
            'price_chico' => 'required|numeric|min:0',
            'price_mediano' => 'required|numeric|min:0',
            'price_grande' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'available' => 'boolean',
        ]);

        $data['available'] = $data['available'] ?? true;
        Product::create($data);

        return back();
    }

    public function updateProduct(Request $request, Product $product)
    {
        $data = $request->validate([
            'name' => 'required|string|max:120',
            'category' => 'required|in:frappe,chamoyada,tostinacho,refresco',
            'price_chico' => 'required|numeric|min:0',
            'price_mediano' => 'required|numeric|min:0',
            'price_grande' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'available' => 'boolean',
        ]);

        $product->update($data);

        return back();
    }

    public function destroyProduct(Product $product)
    {
        $product->delete();

        return back();
    }

    public function storeTopping(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
        ]);

        Topping::create($data);

        return back();
    }

    public function destroyTopping(Topping $topping)
    {
        $topping->delete();

        return back();
    }
}