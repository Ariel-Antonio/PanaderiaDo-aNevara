<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Supplier;
use App\Http\Requests\SupplierRequest;
Use App\Exports\Suppliers;
use Maatwebsite\Excel\Facades\Excel;

class SupplierController extends Controller
{
    public function index()
    {
        $suppliers = Supplier::latest()->paginate(10);
        return view('suppliers.index', compact('suppliers'));
    }

    public function create()
    {
        $suppliers = new Supplier();
        return view('suppliers.create', compact('suppliers'));
    }

    public function store(SupplierRequest $request)
    {
        Supplier::create($request->validated());
        return redirect()->route('suppliers.index')
        ->with('success', 'Proveedor creado con éxito.');
    }

    public function show(int $id)
    {
        $suppliers = Supplier::find($id);
        return view('suppliers.show', compact('suppliers'));
    }
    public function edit(int $id)
    {
        $suppliers = Supplier::find($id);
        return view('suppliers.edit', compact('suppliers'));
    }

    public function update(SupplierRequest $request, int $id)

    {   $suppliers = Supplier::find($id);
        $suppliers->updated($request->validated());
        return redirect()->route('suppliers.index')
         ->with('success', 'Proveedor actualizado con éxito.');
    }

    public function destroy(int $id)
    {
        $suppliers = Supplier::find($id);
        $suppliers->delete();
        return redirect()->route('suppliers.index')
        ->with('success', 'Proveedor eliminado con éxito.');
    }

    public function export()
    {
        return Excel::download(new Suppliers, 'suppliers.xlsx');
    }
}
