@extends('layouts.app')
@section('title','Pedidos')
@section('page-title','Pedidos')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="mb-0">Lista de Pedidos</h5>
    <a href="{{ route('orders.create') }}" class="btn btn-primary btn-sm">
        <i class="bi bi-plus-lg me-1"></i> Novo Pedido
    </a>
</div>

<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Escola</th>
                    <th class="d-none d-md-table-cell">Data</th>
                    <th>Status</th>
                    <th class="d-none d-md-table-cell text-end">Total</th>
                    <th class="text-end">Ações</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($orders as $order)
                <tr>
                    <td>{{ $order->id }}</td>
                    <td>{{ $order->school->name }}</td>
                    <td class="d-none d-md-table-cell">{{ $order->order_date->format('d/m/Y') }}</td>
                    <td>
                        <span class="badge bg-{{ \App\Models\Order::statusColor($order->status) }}">
                            {{ \App\Models\Order::statusLabel($order->status) }}
                        </span>
                    </td>
                    <td class="d-none d-md-table-cell text-end">R$ {{ number_format($order->total_amount, 2, ',', '.') }}</td>
                    <td class="text-end">
                        <a href="{{ route('orders.show', $order) }}" class="btn btn-sm btn-outline-info">
                            <i class="bi bi-eye"></i>
                        </a>
                        <a href="{{ route('orders.edit', $order) }}" class="btn btn-sm btn-outline-secondary">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <a href="{{ route('orders.receipt', $order) }}" class="btn btn-sm btn-outline-dark" target="_blank">
                            <i class="bi bi-printer"></i>
                        </a>
                        <form action="{{ route('orders.destroy', $order) }}" method="POST" class="d-inline"
                              onsubmit="return confirm('Excluir este pedido?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center text-muted py-4">Nenhum pedido registrado.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $orders->links() }}</div>
@endsection
