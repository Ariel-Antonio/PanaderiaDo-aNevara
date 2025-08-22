@extends('layouts.panel')
@section('title', 'produccion/mostrar')

@section('content')
    <div class="col-xl-12 order-x1-1">
        <div class="card bg-secondary shadow">
            <div class="card-header bg-white border-0">
                <div class="row align-items-center">
                    <div class="col-8">
                        <h3 class="mb-0">
                            <i class="fas fa-newspaper">Ver produccion</i>
                        </h3>
                    </div>
                    <div class="col-4 text-right">
                        <a href="{{ route('productions.index') }}" class="btn btn-sm btn-primary">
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
                                <p>{{ $productions->name }}</p>
                            </div>
                        </div>
                    </div>

                       <div class="row">
                        <div class="col-lg-12">
                            <div class="form-group">
                                <label for="quanty_produced" class="form-control-label">
                                    <i class="fas fa-user">cantidad producida</i>
                                </label>
                                <p>{{ $productions->quanty_produced }}</p>
                            </div>
                        </div>
                    </div>


                     <div class="row">
                        <div class="col-lg-12">
                            <div class="form-group">
                                <label for="datetime" class="form-control-label">
                                    <i class="fas fa-user">fecha y hora</i>
                                </label>
                                <p>{{ $productions->datetime }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-lg-12">
                            <div class="form-group">
                                <label class="form-control-label" for=responsible>
                                    <i class="fas fa-user-graduate">nombre</i>
                                </label>
                                <p>{{ $productions->responsible->name}}</p>
                            </div>
                        </div>
                    </div>


                     <div class="row">
                        <div class="col-lg-12">
                            <div class="form-group">
                                <label class="form-control-label" for=product>
                                    <i class="fas fa-user-graduate">producto</i>
                                </label>
                                <p>{{ $productions->product->name}}</p>
                            </div>
                        </div>
                    </div>

                  <div class="row">
                     <div class="col-lg-12">
                          <div class="form-group">
                              <label class="form-control-label" for=productions>
                          <i class="fas fa-user-graduate">Fecha</i>
                         </label>
                                <p>{{ $productions->created_at->format('d-m-y')}}</p>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>

@endsection