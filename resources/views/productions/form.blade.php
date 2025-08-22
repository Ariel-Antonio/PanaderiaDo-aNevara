<div class="pl-lg-4">

    <div class="row">
        <div class="col-lg-6">
            <div class="form-group">
                <label class="form-control-label" for="name">Nombre de produccion</label>
                <input type="text" id="name" name="name" class="form-control form-control-alternative"
                placeholder="Nombre de produccion"
                value="{{ old('name', $productions->name)}}">
                 </select>
            </div>
        </div>
    </div>


    <div class="row">
        <div class="col-lg-6">
            <div class="form-group">
                <label class="form-control-label" for="quanty_produced">Cantidad producida</label>
                <input type="text" id="quanty_produced" name="quanty_produced" class="form-control form-control-alternative"
                placeholder="cantidad producida"
                value="{{ old('quanty_produced', $productions->quanty_produced)}}">
                 </select>
            </div>
        </div>
    </div>



     <div class="row">
        <div class="col-lg-6">
            <div class="form-group">
                <label class="form-control-label" for="datetime">Fecha y hora </label>
                <input type="text" id="datetime" name="datetime" class="form-control form-control-alternative"
                placeholder="Fecha y hora"
                value="{{ old('datetime', $productions->datetime)}}">
                 </select>
            </div>
        </div>
    </div>


    
    <div class= "col-lg-6">
        <div class="form-group">
            <label class= "form-control-label" for=responsible_id>
                <i class = "fas fa-user-graduate"></i> Seleccionar Responsible

                     </label>
                     <select name="responsible_id" id="responsible_id" class="form-control form-control-alternative">
                        <option disable selected->Seleccionar responsable</option>
                        @foreach ($responsibles as $responsible)
                        <option value=" {{ $responsible->id }}"
                        {{ old('responsible_id', $productions->responsible_id ?? '')== $responsible->id ? 'selected' : ""}}>
                        {{ $responsible->name}}
                  </option>
                @endforeach
           </select>
           </div>
        </div>

    <div class= "col-lg-6">
        <div class="form-group">
            <label class= "form-control-label" for=subject_id>
                <i class = "fas fa-user-graduate"></i> Seleccionar producto
                     </label>
                     <select name="responsible_id" id="responsible_id" class="form-control form-control-alternative">
                        <option disable selected->Seleccionar producto</option>
                        @foreach ($products as $product)
                        <option value=" {{ $product->id }}"
                        {{ old('product_id', $productions->product_id ?? '')== $product->id ? 'selected' : ""}}>
                        {{ $product->name}}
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
