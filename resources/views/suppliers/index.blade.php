@extends('layouts.app')
@section('title','Fornecedores')
@section('page-title','Fornecedores')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="mb-0">Lista de Fornecedores</h5>
    <a href="{{ route('suppliers.create') }}" class="btn btn-primary btn-sm">
        <i class="bi bi-plus-lg me-1"></i> Novo Fornecedor
    </a>
</div>

<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>Nome</th>
                    <th class="d-none d-md-table-cell">CNPJ/CPF</th>
                    <th class="d-none d-md-table-cell">Telefone</th>
                    <th class="d-none d-md-table-cell">Cidade/UF</th>
                    <th class="text-end">Ações</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($suppliers as $supplier)
                <tr>
                    <td>{{ $supplier->name }}</td>
                    <td class="d-none d-md-table-cell">{{ $supplier->document ?? '—' }}</td>
                    <td class="d-none d-md-table-cell">{{ $supplier->phone ?? '—' }}</td>
                    <td class="d-none d-md-table-cell">{{ $supplier->city }}{{ $supplier->state ? '/'.$supplier->state : '' }}</td>
                    <td class="text-end">
                        <a href="{{ route('suppliers.edit', $supplier) }}" class="btn btn-sm btn-outline-secondary">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <form action="{{ route('suppliers.destroy', $supplier) }}" method="POST" class="d-inline"
                              onsubmit="return confirm('Excluir este fornecedor?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="text-center text-muted py-4">Nenhum fornecedor cadastrado.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $suppliers->links() }}</div>
@endsection
