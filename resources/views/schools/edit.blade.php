@extends('layouts.app')
@section('title','Editar Escola')
@section('page-title','Editar Escola')

@section('content')
<div class="card border-0 shadow-sm" style="max-width:720px">
    <div class="card-body">
        <form action="{{ route('schools.update', $school) }}" method="POST">
            @csrf @method('PUT')
            @include('schools._form')
            <div class="d-flex gap-2 mt-3">
                <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i> Atualizar</button>
                <a href="{{ route('schools.index') }}" class="btn btn-outline-secondary">Cancelar</a>
            </div>
        </form>
    </div>
</div>
@endsection
