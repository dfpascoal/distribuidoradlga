@extends('layouts.app')
@section('title','Editar Fornecedor')
@section('page-title','Editar Fornecedor')

@section('content')
<div class="card border-0 shadow-sm" style="max-width:720px">
    <div class="card-body">
        <form action="{{ route('suppliers.update', $supplier) }}" method="POST">
            @csrf @method('PUT')
            @include('suppliers._form')
            <div class="d-flex gap-2 mt-3">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-lg me-1"></i> Atualizar
                </button>
                <a href="{{ route('suppliers.index') }}" class="btn btn-outline-secondary">Cancelar</a>
            </div>
        </form>
    </div>
</div>
@endsection
