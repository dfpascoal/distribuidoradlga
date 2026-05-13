<div class="row g-3">
    <div class="col-12 col-md-8">
        <label class="form-label">Nome <span class="text-danger">*</span></label>
        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
               value="{{ old('name', $supplier->name ?? '') }}" required>
        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-12 col-md-4">
        <label class="form-label">CNPJ / CPF</label>
        <input type="text" name="document" class="form-control"
               value="{{ old('document', $supplier->document ?? '') }}">
    </div>
    <div class="col-12 col-md-4">
        <label class="form-label">Telefone</label>
        <input type="text" name="phone" class="form-control"
               value="{{ old('phone', $supplier->phone ?? '') }}">
    </div>
    <div class="col-12 col-md-8">
        <label class="form-label">E-mail</label>
        <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
               value="{{ old('email', $supplier->email ?? '') }}">
        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-12">
        <label class="form-label">Endereço</label>
        <input type="text" name="address" class="form-control"
               value="{{ old('address', $supplier->address ?? '') }}">
    </div>
    <div class="col-12 col-md-8">
        <label class="form-label">Cidade</label>
        <input type="text" name="city" class="form-control"
               value="{{ old('city', $supplier->city ?? '') }}">
    </div>
    <div class="col-12 col-md-4">
        <label class="form-label">Estado (UF)</label>
        <input type="text" name="state" class="form-control" maxlength="2"
               value="{{ old('state', $supplier->state ?? '') }}">
    </div>
    <div class="col-12">
        <label class="form-label">Observações</label>
        <textarea name="notes" class="form-control" rows="3">{{ old('notes', $supplier->notes ?? '') }}</textarea>
    </div>
</div>
