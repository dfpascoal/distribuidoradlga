@extends('layouts.app')
@section('title','Distribuidora')
@section('page-title','Dados da Distribuidora')

@section('content')
<div class="card border-0 shadow-sm" style="max-width:720px">
    <div class="card-body">
        @if ($distributor)
            @if ($distributor->logo)
                <img src="{{ Storage::url($distributor->logo) }}" alt="Logo" class="mb-3" style="max-height:80px">
            @endif
            <dl class="row mb-0">
                <dt class="col-sm-4">Nome</dt>         <dd class="col-sm-8">{{ $distributor->name }}</dd>
                <dt class="col-sm-4">CNPJ</dt>         <dd class="col-sm-8">{{ $distributor->document ?? '—' }}</dd>
                <dt class="col-sm-4">Telefone</dt>     <dd class="col-sm-8">{{ $distributor->phone ?? '—' }}</dd>
                <dt class="col-sm-4">E-mail</dt>       <dd class="col-sm-8">{{ $distributor->email ?? '—' }}</dd>
                <dt class="col-sm-4">Endereço</dt>     <dd class="col-sm-8">{{ $distributor->address ?? '—' }}</dd>
                <dt class="col-sm-4">Cidade/UF</dt>    <dd class="col-sm-8">{{ $distributor->city }}{{ $distributor->state ? '/'.$distributor->state : '' }}</dd>
                <dt class="col-sm-4">Observações</dt>  <dd class="col-sm-8">{{ $distributor->notes ?? '—' }}</dd>
            </dl>
        @else
            <p class="text-muted">Nenhum dado cadastrado ainda.</p>
        @endif
        <a href="{{ route('distributor.edit') }}" class="btn btn-primary mt-3">
            <i class="bi bi-pencil me-1"></i> Editar Dados
        </a>
    </div>
</div>
@endsection
