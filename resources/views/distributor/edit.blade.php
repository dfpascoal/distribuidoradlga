@extends('layouts.app')
@section('title','Editar Distribuidora')
@section('page-title','Editar Distribuidora')

@section('content')
<div class="card border-0 shadow-sm" style="max-width:720px">
    <div class="card-body">
        <form action="{{ route('distributor.update') }}" method="POST" enctype="multipart/form-data">
            @csrf @method('PUT')
            <div class="row g-3">
                <div class="col-12 col-md-8">
                    <label class="form-label">Nome <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                           value="{{ old('name', $distributor->name ?? '') }}" required>
                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-12 col-md-4">
                    <label class="form-label">CNPJ</label>
                    <input type="text" name="document" class="form-control"
                           value="{{ old('document', $distributor->document ?? '') }}">
                </div>
                <div class="col-12 col-md-4">
                    <label class="form-label">Telefone</label>
                    <input type="text" name="phone" class="form-control"
                           value="{{ old('phone', $distributor->phone ?? '') }}">
                </div>
                <div class="col-12 col-md-8">
                    <label class="form-label">E-mail</label>
                    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                           value="{{ old('email', $distributor->email ?? '') }}">
                    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-12">
                    <label class="form-label">Endereço</label>
                    <input type="text" name="address" class="form-control"
                           value="{{ old('address', $distributor->address ?? '') }}">
                </div>
                <div class="col-12 col-md-8">
                    <label class="form-label">Cidade</label>
                    <input type="text" name="city" class="form-control"
                           value="{{ old('city', $distributor->city ?? '') }}">
                </div>
                <div class="col-12 col-md-4">
                    <label class="form-label">Estado (UF)</label>
                    <input type="text" name="state" class="form-control" maxlength="2"
                           value="{{ old('state', $distributor->state ?? '') }}">
                </div>
                <div class="col-12">
                    <label class="form-label">Logo (opcional)</label>
                    <input type="file" name="logo" class="form-control @error('logo') is-invalid @enderror" accept="image/*">
                    @error('logo')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-12">
                    <label class="form-label">Observações</label>
                    <textarea name="notes" class="form-control" rows="3">{{ old('notes', $distributor->notes ?? '') }}</textarea>
                </div>
            </div>
            <div class="d-flex gap-2 mt-3">
                <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i> Salvar</button>
                <a href="{{ route('distributor.index') }}" class="btn btn-outline-secondary">Cancelar</a>
            </div>
        </form>
    </div>
</div>
@endsection
