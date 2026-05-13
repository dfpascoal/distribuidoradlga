@extends('layouts.app')
@section('title','Editar Pedido')
@section('page-title','Editar Pedido')

@section('content')
<div class="card border-0 shadow-sm" style="max-width:520px">
    <div class="card-body">
        <form action="{{ route('orders.update', $order) }}" method="POST">
            @csrf @method('PUT')
            <div class="mb-3">
                <label class="form-label">Escola</label>
                <input type="text" class="form-control" value="{{ $order->school->name }}" disabled>
            </div>
            <div class="mb-3">
                <label class="form-label">Status</label>
                <select name="status" class="form-select">
                    @foreach(['pendente','em_separacao','saiu_para_entrega','entregue','cancelado'] as $s)
                        <option value="{{ $s }}" {{ $order->status === $s ? 'selected' : '' }}>
                            {{ \App\Models\Order::statusLabel($s) }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label">Previsão de Entrega</label>
                <input type="date" name="expected_delivery_date" class="form-control"
                       value="{{ $order->expected_delivery_date?->format('Y-m-d') }}">
            </div>
            <div class="mb-3">
                <label class="form-label">Observações</label>
                <textarea name="notes" class="form-control" rows="3">{{ $order->notes }}</textarea>
            </div>
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i> Atualizar</button>
                <a href="{{ route('orders.index') }}" class="btn btn-outline-secondary">Cancelar</a>
            </div>
        </form>
    </div>
</div>
@endsection
