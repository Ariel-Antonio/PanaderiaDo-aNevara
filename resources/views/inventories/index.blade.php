@extends('layouts.panel')
@section('title', 'inventario')

@section('content')
    <div class="row">
        <div class="col">
            <div class="card shadow">
                <div class="card-header border-0">
                    <div class="d-flex justify-content-between align-items-center">
                        <h3 class="mb-0">inventario</h3>
                        <a href="{{ route('inventories.export') }}" class="btn btn-success me-2">
                        <i class="fas fa-file-excel me-1"></i>exportar Excel
                        </a>
                        <a href="{{ route('inventories.create') }}" class="btn btn-primary">
                            <i class="fas fa-plus">Nuevo inventario</i>
                        </a>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table align-items-center table-flush">
                        <thead class="thead-light">
                            <tr>
                                <th scope="col">Nombre</th>
                                <th scope="col">descripcion</th>
                                <th scope="col">fecha de compra</th>
                                <th scope="col">fecha y hora</th>
                                <th scope="col">tipo</th>
                                <th scope="col">cantidad</th>
                                <th scope="col">materia prima</th>
                                <th scope="col">producto</th>
                                <th scope="col">proveedor</th>
                                <th scope="col">responsable</th>
                                <th scope="col">Acciones</th>

                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($inventories as $inventory)
                                <tr>
                                    <td>{{ $inventory->name }}</td>
                                    <td>{{ $inventory->description }}</td>
                                    <td>{{ $inventory->purchase_date }}</td>
                                    <td>{{ $inventory->datetime }}</td>
                                    <td>{{ $inventory->type }}</td>
                                    <td>{{ $inventory->amount }}</td>
                                    <span class= "badge badge-pill badge-primary">{{$inventory->id}}</span>
                                    <td>
                                    {{$inventory->raw_material->name}}
                                    </td>
                                    <td>
                                    {{$inventory->product->name}}
                                    </td>
                                    <td>
                                    {{$inventory->supplier->name}}
                                    </td>
                                    <td>
                                    {{$inventory->responsible->name}}
                                    </td>

                                    <td style="white-space: nowrap; display: flex; align-items: center;">
                                        <a href="{{ route('inventories.show', $inventory->id) }}"
                                            class="btn btn-primary btn-sm" style="margin-right: 5px;">
                                            <i class="fas fa-eye">Mostrar</i>
                                        </a>
                                        <a href="{{ route('inventories.edit', $inventory->id) }}" class="btn btn-info btn-sm"
                                            style="margin-right: 5px">
                                            <i class="fas fa-edit">Editar</i>
                                        </a>
                                        <form action="{{ route('inventories.destroy', $inventory->id) }}" method="POST"
                                            style="display: inline-block; margin: 0; display: flex; align-items: center;"
                                            onsubmit="return confirm('¿Está seguro que desea eliminar este inventario? ¡Esta acción no se puede deshacer.!')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm">
                                                <i class="fas fa-trash">Eliminar</i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="card-footer py-4">
                    <nav aria-label="..." class="d-flex flex-wrap justify-content-center justify-content-lg-start">
                        {{ $inventories->links() }}
                    </nav>
                </div>
            </div>
        </div>
    </div>


@endsection
