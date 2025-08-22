<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\RawMaterial;
use App\Http\Requests\RawMaterialRequest;
use App\Models\Supplier;
use App\Models\Responsible;
use App\Exports\RawMaterials;
use Maatwebsite\Excel\Facades\Excel;
class RawMaterialController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $raw_materials = RawMaterial::with('supplier', 'responsible')->latest()->paginate(10);
        return view ('raw_materials.index', compact('raw_materials'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $raw_materials = new RawMaterial();
        $suppliers = Supplier::all();
        $responsibles = Responsible::all();
        return view('raw_materials.create', compact('raw_materials', 'suppliers', 'responsibles'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(RawMaterialRequest $request)
    {
       RawMaterial::create($request->validated());
       return redirect()->route('raw_materials.index')->with('success', 'Materia prima creada con éxito.');
    }

    /**
     * Display the specified resource.
     */
    public function show(int $id)
    {
        $raw_materials = RawMaterial::find($id);
        $suppliers = Supplier::all();
        $responsibles = Responsible::all();
        return view('raw_materials.show', compact('raw_materials', 'suppliers', 'responsibles'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(int $id)
    {
       $raw_materials = RawMaterial::find($id);
       $suppliers = Supplier::all();
       $responsibles = Responsible::all();
       return view ('raw_materials.edit', compact('raw_materials', 'suppliers', 'responsibles'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(RawMaterialRequest $request, int $id)
    {
        $raw_materials = RawMaterial::find($id);
        $raw_materials->update($request->validated());
        return redirect()->route('raw_materials.index')->with('updated', 'Materia prima actualizada con éxito.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(int $id)
    {
        $raw_materials = RawMaterial::find($id);
        $raw_materials->delete();
        return redirect()->route('raw_materials.index')->with('deleted', 'Materia prima eliminada con éxito.');
    }
    public function export()
    {
        return Excel::download(new RawMaterials, 'raw_materials.xlsx');
    }
}
