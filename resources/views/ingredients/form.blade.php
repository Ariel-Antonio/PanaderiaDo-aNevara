<div class="pl-lg-4">

    <div class="row">
        <div class="col-lg-6">
            <div class="form-group">
                <label class="form-control-label" for="name">Nombre de ingrediente</label>
                <input type="text" id="name" name="name" class="form-control form-control-alternative"
                placeholder="Nombre de ingrediente"
                value="{{ old('name', $ingredients->name)}}">
                 </select>
            </div>
        </div>
    </div>


     <div class="row">
        <div class="col-lg-6">
            <div class="form-group">
                <label class="form-control-label" for="name">fecha de expiracion</label>
                <input type="date" id="expiration_date" name="expiration_date" class="form-control form-control-alternative"
                placeholder="fecha de expiracion"
                value="{{ old('expiration_date', $ingredients->expiration_date)}}">
                 </select>
            </div>
        </div>
    </div>



     <div class="row">
        <div class="col-lg-6">
            <div class="form-group">
                <label class="form-control-label" for="Categories">Categoria </label>
                <input type="text" id="Categories" name="Categories" class="form-control form-control-alternative"
                placeholder="Categoria"
                value="{{ old('categories', $ingredients->categories)}}">
                 </select>
            </div>
        </div>
    </div>

         <div class="row">
        <div class="col-lg-6">
            <div class="form-group">
                <label class="form-control-label" for="unit_measurement">Unidad de medida </label>
                <input type="text" id="unit_measurement" name="unit_measurement" class="form-control form-control-alternative"
                placeholder="Unidad de medida"
                value="{{ old('unit_measurement', $ingredients->unit_measurement)}}">
                 </select>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-6">
            <div class="form-group">
                <label class="form-control-label" for="amount">Cantidad</label>
                <input type="number" id="amount" name="amount" class="form-control form-control-alternative"
                placeholder="cantidad"
                value="{{ old('amount', $ingredients->amount)}}">
                 </select>
            </div>
        </div>
    </div>


    
    <div class= "col-lg-6">
        <div class="form-group">
            <label class= "form-control-label" for=raw_material_id>
                <i class = "fas fa-user-graduate"></i> Seleccionar Materia Prima
                     </label>
                     <select name="raw_material_id" id="raw_material_id" class="form-control form-control-alternative">
                        <option disable selected->Seleccionar materia prima</option>
                        @foreach ($raw_materials as $raw_material)
                        <option value=" {{ $raw_material->id }}"
                        {{ old('raw_material_id', $ingredients->raw_material_id ?? '')== $raw_material->id ? 'selected' : ""}}>
                        {{ $raw_material->name}}
                  </option>
                @endforeach
           </select>
           </div>
        </div>


     <div class= "col-lg-6">
        <div class="form-group">
            <label class= "form-control-label" for=supplier_id>
                <i class = "fas fa-user-graduate"></i> Seleccionar Proveedor
                     </label>
                     <select name="supplier_id" id="supplier_id" class="form-control form-control-alternative">
                        <option disable selected->Seleccionar Proveedor</option>
                        @foreach ($suppliers as $supplier)
                        <option value=" {{ $supplier->id }}"
                        {{ old('supplier_id', $ingredients->supplier_id ?? '')== $raw_material->id ? 'selected' : ""}}>
                        {{ $supplier->name}}
                  </option>
                @endforeach
           </select>
           </div>
        </div>


    </div>

<hr class="my-4"/>

<h6 class="heading-small text-muted mb-4">Guardar</h6>

<div class="pl-lg-4">
    <div class="form-group">
        <button type="submit" class="btn btn-primary">
            <i class="fas fa-save"></i>Guardar ingrediente
        </button>
    </div>
</div>

