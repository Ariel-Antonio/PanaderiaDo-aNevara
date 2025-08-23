@extends('layouts.panel')
@section('title', 'inventario/mostrar')

@section('content')
    <div class="col-xl-12 order-x1-1">
        <div class="card bg-secondary shadow">
            <div class="card-header bg-white border-0">
                <div class="row align-items-center">
                    <div class="col-8">
                        <h3 class="mb-0">
                            <i class="fas fa-newspaper">Ver inventario</i>
                        </h3>
                    </div>
                    <div class="col-4 text-right">
                        <a href="{{ route('inventories.index') }}" class="btn btn-sm btn-primary">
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
                                <p>{{ $inventories->name }}</p>
                            </div>
                        </div>
                    </div>

                       <div class="row">
                        <div class="col-lg-12">
                            <div class="form-group">
                                <label for="description" class="form-control-label">
                                    <i class="fas fa-user">descripcion</i>
                                </label>
                                <p>{{ $inventories->description }}</p>
                            </div>
                        </div>
                    </div>


                     <div class="row">
                        <div class="col-lg-12">
                            <div class="form-group">
                                <label for="purchase_date" class="form-control-label">
                                    <i class="fas fa-user">fecha de compra</i>
                                </label>
                                <p>{{ $inventories->purchase_date }}</p>
                            </div>
                        </div>
                    </div>


                   <div class="row">
                        <div class="col-lg-12">
                            <div class="form-group">
                                <label for="datetime" class="form-control-label">
                                    <i class="fas fa-user">fecha y hora</i>
                                </label>
                                <p>{{ $inventories->datetime }}</p>
                            </div>
                        </div>
                    </div>


                                       <div class="row">
                        <div class="col-lg-12">
                            <div class="form-group">
                                <label for="semester" class="form-control-label">
                                    <i class="fas fa-user">Cantidad</i>
                                </label>
                                <p>{{ $inventories->amount }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-lg-12">
                            <div class="form-group">
                                <label class="form-control-label" for=name>
                                    <i class="fas fa-user-graduate">Materia prima</i>
                                </label>
                                <p>{{ $inventories->raw_material->name}}</p>
                            </div>
                        </div>
                    </div>


                    <div class="row">
                        <div class="col-lg-12">
                            <div class="form-group">
                                <label class="form-control-label" for=name>
                                    <i class="fas fa-user-graduate">Product</i>
                                </label>
                                <p>{{ $inventories->product->name}}</p>
                            </div>
                        </div>
                    </div>

                                        <div class="row">
                        <div class="col-lg-12">
                            <div class="form-group">
                                <label class="form-control-label" for=name>
                                    <i class="fas fa-user-graduate">Proveedor</i>
                                </label>
                                <p>{{ $inventories->supplier->name}}</p>
                            </div>
                        </div>
                    </div>



                     <div class="row">
                        <div class="col-lg-12">
                            <div class="form-group">
                                <label class="form-control-label" for=name>
                                    <i class="fas fa-user-graduate">responsable</i>
                                </label>
                                <p>{{ $inventories->responsible->name}}</p>
                            </div>
                        </div>
                    </div>

                  <div class="row">
                     <div class="col-lg-12">
                          <div class="form-group">
                              <label class="form-control-label" for=inventories>
                          <i class="fas fa-user-graduate">Fecha</i>
                         </label>
                                <p>{{ $inventories->created_at->format('d-m-y')}}</p>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>

@endsection

