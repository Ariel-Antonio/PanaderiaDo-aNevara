<div class="pl-lg-4">

    <div class="row">
        <div class="col-lg-6">
            <div class="form-group">
                <label class="form-control-label" for="name">Nombre de inventario</label>
                <input type="text" id="name" name="name" class="form-control form-control-alternative"
                placeholder="Nombre de Inventario"
                value="{{ old('name', $inventories->name)}}">
                 </select>
            </div>
        </div>
    </div>


    <div class="row">
        <div class="col-lg-6">
            <div class="form-group">
                <label class="form-control-label" for="description">descripcion</label>
                <input type="text" id="description" name="description" class="form-control form-control-alternative"
                placeholder="descripcion"
                value="{{ old('description', $inventories->description)}}">
                 </select>
            </div>
        </div>
    </div>



     <div class="row">
        <div class="col-lg-6">
            <div class="form-group">
                <label class="form-control-label" for="purchase_date">Fecha de compra</label>
                <input type="date" id="purchase_date" name="purchase_date" class="form-control form-control-alternative"
                placeholder="Fecha de compra"
                value="{{ old('purchase_date', $inventories->purchase_date)}}">
                 </select>
            </div>
        </div>
    </div>


  <div class="row">
        <div class="col-lg-6">
            <div class="form-group">
                <label class="form-control-label" for="datetime">Fecha y hora</label>
                <input type="date" id="datetime" name="datetime" class="form-control form-control-alternative"
                placeholder="Fecha y hora"
                value="{{ old('purchase_date', $inventories->datetime)}}">
                 </select>
            </div>
        </div>
    </div>

      <div class="row">
        <div class="col-lg-6">
            <div class="form-group">
                <label class="form-control-label" for="type">tipo</label>
                <input type="text" id="type" name="type" class="form-control form-control-alternative"
                placeholder="tipo"
                value="{{ old('type', $inventories->type)}}">
                 </select>
            </div>
        </div>
    </div>
    
      <div class="row">
        <div class="col-lg-6">
            <div class="form-group">
                <label class="form-control-label" for="amount">cantidad</label>
                <input type="amount" id="amount" name="amount" class="form-control form-control-alternative"
                placeholder="cantidad"
                value="{{ old('amount', $inventories->amount)}}">
                 </select>
            </div>
        </div>
    </div>



    <div class= "col-lg-6">
        <div class="form-group">
            <label class= "form-control-label" for=raw_material_id>
                <i class = "fas fa-user-graduate"></i> Seleccionar materia prima
                     </label>
                     <select name="raw_material_id" id="raw_material_id" class="form-control form-control-alternative">
                        <option disable selected->Seleccionar responsable</option>
                        @foreach ($raw_materials as $raw_material)
                        <option value=" {{ $raw_material->id }}"
                        {{ old('raw_material_id', $inventories->raw_material_id ?? '')== $raw_material->id ? 'selected' : ""}}>
                        {{ $raw_material->name}}
                  </option>
                @endforeach
           </select>
           </div>
        </div>

    <div class= "col-lg-6">
        <div class="form-group">
            <label class= "form-control-label" for=product_id>
                <i class = "fas fa-user-graduate"></i> Seleccionar producto
                     </label>
                     <select name="product_id" id="product_id" class="form-control form-control-alternative">
                        <option disable selected->Seleccionar producto</option>
                        @foreach ($products as $product)
                        <option value=" {{ $product->id }}"
                        {{ old('product_id', $inventories->product_id ?? '')== $product->id ? 'selected' : ""}}>
                        {{ $product->name}}
                  </option>
                @endforeach
           </select>
           </div>
        </div>


     <div class= "col-lg-6">
        <div class="form-group">
            <label class= "form-control-label" for=supplier_id>
                <i class = "fas fa-user-graduate"></i> Seleccionar proveedor
                     </label>
                     <select name="supplier_id" id="supplier_id" class="form-control form-control-alternative">
                        <option disable selected->Seleccionar producto</option>
                        @foreach ($suppliers as $supplier)
                        <option value=" {{ $supplier->id }}"
                        {{ old('supplier_id', $inventories->supplier_id ?? '')== $product->id ? 'selected' : ""}}>
                        {{ $supplier->name}}
                  </option>
                @endforeach
           </select>
           </div>
        </div>


     <div class= "col-lg-6">
        <div class="form-group">
            <label class= "form-control-label" for=responsible_id>
                <i class = "fas fa-user-graduate"></i> Seleccionar responsable
                     </label>
                     <select name="responsible_id" id="responsible_id" class="form-control form-control-alternative">
                        <option disable selected->Seleccionar responsable</option>
                        @foreach ($responsibles as $responsible)
                        <option value=" {{ $responsible->id }}"
                        {{ old('responsible_id', $inventories->responsible_id ?? '')== $responsible->id ? 'selected' : ""}}>
                        {{ $responsible->name}}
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
            <i class="fas fa-save"></i>Guardar produccion
        </button>
    </div>
</div>
