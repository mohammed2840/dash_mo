<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    
    /**
     * عرض قائمة المنتجات (مسموح للجميع).
     */
    public function index()
    {
        $products = Product::latest()->paginate(10);
        return view('products.index', compact('products'));
    }

    /**
     * صفحة إنشاء منتج جديد (محمي).
     */
    public function create()
    {
        return view('products.create');
    }

    /**
     * حفظ منتج جديد (محمي).
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'name'        => ['required','string','min:3'],
            'price'       => ['required','numeric','gt:0'],
            'description' => ['required','string','min:10'],
            'status'      => ['required','in:active,inactive'],
        ]);

        Product::create($data);

        return redirect()
            ->route('products.index')
            ->with('ok', 'تمت الإضافة');
    }

    /**
     * عرض منتج واحد (مسموح للجميع).
     */
    public function show(Product $product)
    {
        return view('products.show', compact('product'));
    }

    /**
     * صفحة تعديل منتج (محمي).
     */
    public function edit(Product $product)
    {
        return view('products.edit', compact('product'));
    }

    /**
     * تحديث بيانات منتج (محمي).
     */
    public function update(Request $request, Product $product)
    {
        $data = $request->validate([
            'name'        => ['required','string','min:3'],
            'price'       => ['required','numeric','gt:0'],
            'description' => ['required','string','min:10'],
            'status'      => ['required','in:active,inactive'],
        ]);

        $product->update($data);

        return redirect()
            ->route('products.index')
            ->with('ok', 'تم التعديل');
    }

    /**
     * حذف منتج (محمي).
     */
    public function destroy(Product $product)
    {
        $product->delete();

        return redirect()
            ->route('products.index')
            ->with('ok', 'تم الحذف');
    }
}
