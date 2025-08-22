<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Responsible;
use App\Http\Requests\ResponsibleRequest;
use App\Exports\Responsibles;
use Maatwebsite\Excel\Facades\Excel;

class ResponsibleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $responsibles = Responsible::latest()->paginate(10);
        return view('responsibles.index',compact('responsibles'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $responsibles = new Responsible();
        return view('responsibles.create', compact('responsibles')); 
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ResponsibleRequest $request)
    {
        Responsible::create($request->validated());
        return redirect()->route('responsibles.index')->with('success', 'Responsable creado con exito.');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $responsibles = Responsible::find($id);
        return view('responsibles.show',compact('responsibles'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(int $id)
    {
        $responsibles = Responsible::find($id);
        return view ('responsibles.edit', compact('responsibles'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(ResponsibleRequest $request, int $id)
    {
        $responsibles = Responsible::find($id);
        $responsibles->update($request->validated());

        return redirect()->route('responsibles.index')->with('updated', 'Responsable actualizado con exito');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(int $id)
    {
        $responsibles = Responsible::find($id);
        $responsibles->delete();
        return redirect()->route('responsibles.index')->with('deleted', 'Responsable eliminado con exito');
    }

        public function export()
   {
        return Excel::download(new Responsibles, 'responsables.xlsx');
      }
}