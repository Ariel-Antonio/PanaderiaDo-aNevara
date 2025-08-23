<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Http\Requests\ProductRequest;
use App\Models\Recipe;
use App\Exports\Products;
use Maatwebsite\Excel\Facades\Excel;
class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $products = Product::with('recipe')->paginate(10);
        return view ('products.index', compact('products'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $products = new Product();
        $recipes = Recipe::all();
        return view('products.create', compact('products', 'recipes'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ProductRequest $request)
    {
       Product::create($request->validated());
       return redirect()->route('products.index')->with('success', 'producto creado con éxito.');
    }

    /**
     * Display the specified resource.
     */
    public function show(int $id)
    {
        $products = Product::find($id);
        $recipes = Recipe::all();
        return view('products.show', compact('products', 'recipes'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(int $id)
    {
       $products = Product::find($id);
       $recipes = Recipe::all();
       return view ('products.edit', compact('products', 'recipes'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(ProductRequest $request, int $id)
    {
        $products = Product::find($id);
        $products->update($request->validated());
        return redirect()->route('products.index')->with('updated', 'producto actualizado con éxito.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(int $id)
    {
        $products = Product::find($id);
        $products->delete();
        return redirect()->route('products.index')->with('deleted', 'producto eliminada con éxito.');
    }
    public function export()
    {
        return Excel::download(new Products, 'products.xlsx');
    }
}