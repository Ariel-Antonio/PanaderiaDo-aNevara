@extends('layouts.panel')
@section('title', 'produccion/mostrar')

@section('content')
    <div class="row">
        <div class="col">
            <div class="card shadow">
                <div class="card-header border-0">
                    <div class="d-flex justify-content-between align-items-center">
                        <h3 class="mb-0">Produccion</h3>
                        <a href="{{ route('productions.export') }}" class="btn btn-success me-2">
                        <i class="fas fa-file-excel me-1"></i>exportar Excel
                        </a>
                        <a href="{{ route('productions.create') }}" class="btn btn-primary">
                            <i class="fas fa-plus">Agregar Produccion</i>
                        </a>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table align-items-center table-flush">
                        <thead class="thead-light">
                            <tr>
                                <th scope="col">Nombre</th>
                                <th scope="col">cantidad producida</th>
                                <th scope="col">fecha y hora de produccion</th>
                                <th scope="col">responsable</th>
                                <th scope="col">producto</th>
                                <th scope="col">Acciones</th>

                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($productions as $production)
                                <tr>
                                    <td>{{ $production->name }}</td>
                                    <td>{{ $production->quanty_produced }}</td>
                                    <td>{{ $production->datetime }}</td>
                                    <span class= "badge badge-pill badge-primary">{{$production->id}}</span>
                                    <td>
                                    {{$production->responsible->name}}
                                    </td>
                                     <td>
                                    {{$production->product->name}}
                                    </td>
                                    <td style="white-space: nowrap; display: flex; align-items: center;">
                                        <a href="{{ route('productions.show', $production->id) }}"
                                            class="btn btn-primary btn-sm" style="margin-right: 5px;">
                                            <i class="fas fa-eye">Mostrar</i>
                                        </a>
                                        <a href="{{ route('productions.edit', $production->id) }}" class="btn btn-info btn-sm"
                                            style="margin-right: 5px">
                                            <i class="fas fa-edit">Editar</i>
                                        </a>
                                        <form action="{{ route('productions.destroy', $production->id) }}" method="POST"
                                            style="display: inline-block; margin: 0; display: flex; align-items: center;"
                                            onsubmit="return confirm('¿Está seguro que desea eliminar esta materia prima? ¡Esta acción no se puede deshacer.!')">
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
                        {{ $productions->links() }}
                    </nav>
                </div>
            </div>
        </div>
    </div>


@endsection
