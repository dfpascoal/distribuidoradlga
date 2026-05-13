@extends('layouts.app')
@section('title','Produtos')
@section('page-title','Produtos')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="mb-0">Lista de Produtos</h5>
    <a href="{{ route('products.create') }}" class="btn btn-primary btn-sm">
        <i class="bi bi-plus-lg me-1"></i> Novo Produto
    </a>
</div>

<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>Nome</th>
                    <th class="d-none d-md-table-cell">Fornecedor</th>
                    <th class="d-none d-md-table-cell">Preço Venda</th>
                    <th>Estoque</th>
                    <th class="text-end">Ações</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($products as $product)
                <tr>
                    <td>
                        {{ $product->name }}
                        @if ($product->isLowStock())
                            <span class="badge bg-danger ms-1">Estoque Baixo</span>
                        @endif
                    </td>
                    <td class="d-none d-md-table-cell">{{ $product->supplier->name ?? '—' }}</td>
                    <td class="d-none d-md-table-cell">R$ {{ number_format($product->sale_price, 2, ',', '.') }}</td>
                    <td>
                        <span class="{{ $product->isLowStock() ? 'text-danger fw-bold' : '' }}">
                            {{ $product->stock_quantity }} {{ $product->unit }}
                        </span>
                    </td>
                    <td class="text-end">
                        <a href="{{ route('products.edit', $product) }}" class="btn btn-sm btn-outline-secondary">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <form action="{{ route('products.destroy', $product) }}" method="POST" class="d-inline"
                              onsubmit="return confirm('Excluir este produto?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="text-center text-muted py-4">Nenhum produto cadastrado.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $products->links() }}</div>
@endsection
