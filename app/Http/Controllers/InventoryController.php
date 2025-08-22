<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Inventory;
use App\Models\RawMaterial;
use App\Models\Product;
use App\Models\Supplier;
use App\Models\Responsible;
use App\Http\Requests\InventaryRequest;
use App\Exports\InventoriesExport;
use Maatwebsite\Excel\Facades\Excel;
class InventoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $inventory = Inventory::with('inventory', 'raw_material', 'product', 'supplier', 'responsible')->paginate(10);
        return view('inventories.index', compact('inventories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $inventory = new Inventory();
        $raw_materials = RawMaterial::all();
        $products = Product::all();
        $suppliers = Supplier::all();
        $responsibles = Responsible::all();
        return view('inventories.create', compact('inventory', 'raw_materials', 'products', 'suppliers', 'responsibles'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(InventoryRequest $request)
    {
        Inventory::create($request->all());
        return redirect()->route('inventories.index')->with('success', 'Inventario creado con éxito.');
    }

    /**
     * Display the specified resource.
     */
    public function show(int $id)
    {
        $inventory = Inventory::find($id);
        $raw_materials = RawMaterial::all();
        $products = Product::all();
        $suppliers = Supplier::all();
        $responsibles = Responsible::all();
        return view('inventories.show', compact('inventories', 'raw_materials', 'products', 'suppliers', 'responsibles'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(int $id)
    {
        $inventory = Inventory::find($id);
        $raw_materials = RawMaterial::all();
        $products = Product::all();
        $suppliers = Supplier::all();
        $responsibles = Responsible::all();
        return view('inventories.edit', compact('inventories', 'raw_materials', 'products', 'suppliers', 'responsibles'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(InventoryRequest $request, string $id)
    {
        $inventory = Inventory::find($id);
        $inventory->update($request->all());
        return redirect()->route('inventories.index')->with('updated', 'Inventario actualizado con éxito.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(int $id)
    {
        $inventory = Inventary::find($id);
        $inventory->delete();
        return redirect()->route('inventories.index')->with('deleted', 'Inventario eliminado con éxito.');
    }
}
