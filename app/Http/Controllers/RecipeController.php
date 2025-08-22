<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Recipe;
use App\Http\Requests\RecipeRequest;
use App\Exports\Recipes;
use Maatwebsite\Excel\Facades\Excel;

class RecipeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $recipes = Recipe::latest()->paginate(10);
        return view('recipes.index',compact('recipes'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $recipes = new Recipe();
        return view('recipes.create', compact('recipes')); 
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(RecipeRequest $request)
    {
        Recipe::create($request->validated());
        return redirect()->route('recipes.index')->with('success', 'receta creado con exito.');
    }

    /**
     * Display the specified resource.
     */
    public function show(int $id)
    {
        $recipes = Recipe::find($id);
        return view('recipes.show',compact('recipes'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(int $id)
    {
        $recipes = Recipe::find($id);
        return view ('recipes.edit', compact('recipes'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(RecipeRequest $request, int $id)
    {
        $recipes = Recipe::find($id);
        $recipes->update($request->validated());

        return redirect()->route('recipes.index')->with('updated', 'receta actualizado con exito');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(int $id)
    {
        $recipes = Recipe::find($id);
        $recipes->delete();
        return redirect()->route('recipes.index')->with('deleted', 'receta eliminado con exito');
    }

    public function export()
    {
        return Excel::download(new Recipes, 'recipes.xlsx');
    }
}
?>
<?php
