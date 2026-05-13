@extends('layouts.app')
@section('title','Pedido #{{ $order->id }}')
@section('page-title','Detalhes do Pedido')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-body">
        <div class="row mb-3">
            <div class="col-md-6">
                <p class="mb-1"><strong>Escola:</strong> {{ $order->school->name }}</p>
                <p class="mb-1"><strong>Data:</strong> {{ $order->order_date->format('d/m/Y') }}</p>
                <p class="mb-1"><strong>Entrega prevista:</strong> {{ $order->expected_delivery_date?->format('d/m/Y') ?? '—' }}</p>
            </div>
            <div class="col-md-6">
                <p class="mb-1">
                    <strong>Status:</strong>
                    <span class="badge bg-{{ \App\Models\Order::statusColor($order->status) }}">
                        {{ \App\Models\Order::statusLabel($order->status) }}
                    </span>
                </p>
                <p class="mb-1"><strong>Observações:</strong> {{ $order->notes ?? '—' }}</p>
            </div>
        </div>

        <table class="table table-bordered">
            <thead class="table-light">
                <tr>
                    <th>Produto</th>
                    <th class="text-center">Qtd.</th>
                    <th class="text-end">Preço Unit.</th>
                    <th class="text-end">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($order->items as $item)
                <tr>
                    <td>{{ $item->product->name }}</td>
                    <td class="text-center">{{ $item->quantity }}</td>
                    <td class="text-end">R$ {{ number_format($item->unit_price, 2, ',', '.') }}</td>
                    <td class="text-end">R$ {{ number_format($item->total_price, 2, ',', '.') }}</td>
                </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr>
                    <th colspan="3" class="text-end">Total</th>
                    <th class="text-end">R$ {{ number_format($order->total_amount, 2, ',', '.') }}</th>
                </tr>
            </tfoot>
        </table>

        <div class="d-flex gap-2 mt-2">
            <a href="{{ route('orders.receipt', $order) }}" class="btn btn-outline-dark" target="_blank">
                <i class="bi bi-printer me-1"></i> Recibo
            </a>
            <a href="{{ route('orders.edit', $order) }}" class="btn btn-outline-secondary">
                <i class="bi bi-pencil me-1"></i> Editar Status
            </a>
            <a href="{{ route('orders.index') }}" class="btn btn-outline-secondary">Voltar</a>
        </div>
    </div>
</div>
@endsection
