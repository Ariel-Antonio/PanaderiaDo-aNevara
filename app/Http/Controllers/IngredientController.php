<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ingredient;
use App\Http\Requests\IngredientRequest;
use App\Models\RawMaterial;
use App\Models\Supplier;
use app\Exports\IngredientsExport;
use Maatwebsite\Excel\Facades\Excel;
class IngredientController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $ingredients = Ingredient::with('raw_material')->paginate(10);
        return view ('ingredients.index', compact('ingredients'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $ingredients = new Ingredient();
        $raw_materials = RawMaterial::all();
        $suppliers = Supplier::all();
        return view('ingredients.create', compact('ingredients', 'raw_materials', 'suppliers'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(IngredientRequest $request)
    {
       Ingredient::create($request->validated());
       return redirect()->route('ingredients.index')->with('success', 'Ingrediente creada con éxito.');
    }

    /**
     * Display the specified resource.
     */
    public function show(int $id)
    {
        $ingredients = Ingredient::find($id);
        $raw_materials = RawMaterial::all();
        $suppliers = Supplier::all();
        return view('ingredients.show', compact('ingredients', 'raw_materials', 'suppliers'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(int $id)
    {
       $ingredients = Ingredient::find($id);
       $raw_materials = RawMaterial::all();
        $suppliers = Supplier::all();
       return view ('ingredients.edit', compact('ingredients', 'raw_materials', 'suppliers'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(IngredientRequest $request, int $id)
    {
        $ingredients = Ingredient::find($id);
        $ingredients->update($request->validated());
        return redirect()->route('ingredients.index')->with('updated', 'ingrediente actualizada con éxito.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(int $id)
    {
        $ingredients = Ingredient::find($id);
        $ingredients->delete();
        return redirect()->route('ingredients.index')->with('deleted', 'Ingrediente eliminada con éxito.');
    }
    public function export()
    {
        return Excel::download(new Ingredient, 'ingredients.xlsx');
    }
}
