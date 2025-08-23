@extends('layouts.panel')
@section('title', 'ingredientes/mostrar')

@section('content')
    <div class="col-xl-12 order-x1-1">
        <div class="card bg-secondary shadow">
            <div class="card-header bg-white border-0">
                <div class="row align-items-center">
                    <div class="col-8">
                        <h3 class="mb-0">
                            <i class="fas fa-newspaper">Ver ingrediente</i>
                        </h3>
                    </div>
                    <div class="col-4 text-right">
                        <a href="{{ route('ingredients.index') }}" class="btn btn-sm btn-primary">
                            <i class="fas fa list"></i> Volver
                        </a>
                    </div>
                </div>
            </div>

            <div class="card-body">
                <h6 class="heading-small text-muted mb-4">Nombre</h6>
                <div class="pl-lg-4">

                    <div class="row">
                        <div class="col-lg-12">
                            <div class="form-group">
                                <label for="name" class="form-control-label">
                                    <i class="fas fa-user">nombre</i>
                                </label>
                                <p>{{ $ingredients->name }}</p>
                            </div>
                        </div>
                    </div>

                       <div class="row">
                        <div class="col-lg-12">
                            <div class="form-group">
                                <label for="expiration_date" class="form-control-label">
                                    <i class="fas fa-user">fecha de expiracion</i>
                                </label>
                                <p>{{ $ingredients->expiration_date }}</p>
                            </div>
                        </div>
                    </div>


                     <div class="row">
                        <div class="col-lg-12">
                            <div class="form-group">
                                <label for="categories" class="form-control-label">
                                    <i class="fas fa-user">categoria</i>
                                </label>
                                <p>{{ $ingredients->categories }}</p>
                            </div>
                        </div>
                    </div>


                   <div class="row">
                        <div class="col-lg-12">
                            <div class="form-group">
                                <label for="unit_measurement" class="form-control-label">
                                    <i class="fas fa-user">unidad de medida</i>
                                </label>
                                <p>{{ $ingredients->unit_measurement }}</p>
                            </div>
                        </div>
                    </div>


                                       <div class="row">
                        <div class="col-lg-12">
                            <div class="form-group">
                                <label for="amount" class="form-control-label">
                                    <i class="fas fa-user">Cantidad</i>
                                </label>
                                <p>{{ $ingredients->amount }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-lg-12">
                            <div class="form-group">
                                <label class="form-control-label" for=name>
                                    <i class="fas fa-user-graduate">materia prima</i>
                                </label>
                                <p>{{ $ingredients->raw_material->name}}</p>
                            </div>
                        </div>
                    </div>

                     <div class="row">
                        <div class="col-lg-12">
                            <div class="form-group">
                                <label class="form-control-label" for=name>
                                    <i class="fas fa-user-graduate">Proveedor</i>
                                </label>
                                <p>{{ $ingredients->supplier->name}}</p>
                            </div>
                        </div>
                    </div>

                  <div class="row">
                     <div class="col-lg-12">
                          <div class="form-group">
                              <label class="form-control-label" for=ingredient>
                          <i class="fas fa-user-graduate">Fecha</i>
                         </label>
                                <p>{{ $ingredients->created_at->format('d-m-y')}}</p>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>

@endsection
