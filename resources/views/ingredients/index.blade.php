@extends('layouts.panel')
@section('title', 'ingredientes')

@section('content')
    <div class="row">
        <div class="col">
            <div class="card shadow">
                <div class="card-header border-0">
                    <div class="d-flex justify-content-between align-items-center">
                        <h3 class="mb-0">ingredientes</h3>
                         <a href="{{ route('ingredients.export') }}" class="btn btn-success me-2">
                         <i class="fas fa-file-excel me-1"></i>exportar Excel
                         </a>
                        <a href="{{ route('ingredients.create') }}" class="btn btn-primary">
                            <i class="fas fa-plus">Nuevo ingrediente</i>
                        </a>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table align-items-center table-flush">
                        <thead class="thead-light">
                            <tr>
                                <th scope="col">Nombre</th>
                                <th scope="col">fecha de expiracion</th>
                                <th scope="col">cantegoria</th>
                                <th scope="col">unidad de medida</th>
                                <th scope="col">cantidad</th>
                                <th scope="col">materia prima</th>
                                <th scope="col">proveedor</th>
                                <th scope="col">Acciones</th>

                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($ingredients as $ingredient)
                                <tr>
                                    <td>{{ $ingredient->name }}</td>
                                    <td>{{ $ingredient->expiration_date }}</td>
                                    <td>{{ $ingredient->categories }}</td>
                                    <td>{{ $ingredient->unit_measurement }}</td>
                                    <td>{{ $ingredient->amount }}</td>
                                    <span class= "badge badge-pill badge-primary">{{$ingredient->id}}</span>
                                    <td>
                                    {{$ingredient->raw_material->name}}
                                    </td>
                                    <td>
                                    {{$ingredient->supplier->name}}
                                    <td style="white-space: nowrap; display: flex; align-items: center;">
                                        <a href="{{ route('ingredients.show', $ingredient->id) }}"
                                            class="btn btn-primary btn-sm" style="margin-right: 5px;">
                                            <i class="fas fa-eye">Mostrar</i>
                                        <a href="{{ route('ingredients.edit', $ingredient->id) }}" class="btn btn-info btn-sm"
                                            style="margin-right: 5px">
                                            <i class="fas fa-edit">Editar</i>
                                        </a>
                                        <form action="{{ route('ingredients.destroy', $ingredient->id) }}" method="POST"
                                            style="display: inline-block; margin: 0; display: flex; align-items: center;"
                                            onsubmit="return confirm('¿Está seguro que desea eliminar este ingrediente? ¡Esta acción no se puede deshacer.!')">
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
                        {{ $ingredients->links() }}
                    </nav>
                </div>
            </div>
        </div>
    </div>


@endsection
