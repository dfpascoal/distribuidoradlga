<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Recibo — Pedido #{{ $order->id }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { font-size: 14px; }
        @media print {
            .no-print { display: none !important; }
            body { font-size: 12px; }
        }
    </style>
</head>
<body class="p-4">

    {{-- Botão imprimir --}}
    <div class="no-print mb-3">
        <button onclick="window.print()" class="btn btn-dark btn-sm">
            <i class="bi bi-printer me-1"></i> Imprimir
        </button>
        <a href="{{ route('orders.show', $order) }}" class="btn btn-outline-secondary btn-sm ms-2">Voltar</a>
    </div>

    {{-- Cabeçalho --}}
    <div class="d-flex justify-content-between align-items-start border-bottom pb-3 mb-3">
        <div>
            @if ($distributor?->logo)
                <img src="{{ Storage::url($distributor->logo) }}" alt="Logo" style="max-height:60px" class="mb-1 d-block">
            @endif
            <strong>{{ $distributor->name ?? 'DistribuidoraDLGA' }}</strong><br>
            <small class="text-muted">
                {{ $distributor->document ?? '' }}
                @if($distributor?->phone) | {{ $distributor->phone }} @endif
                @if($distributor?->email) | {{ $distributor->email }} @endif
            </small><br>
            <small class="text-muted">{{ $distributor?->address }}{{ $distributor?->city ? ', '.$distributor->city : '' }}{{ $distributor?->state ? '/'.$distributor->state : '' }}</small>
        </div>
        <div class="text-end">
            <h5 class="mb-0">RECIBO DE ENTREGA</h5>
            <small class="text-muted">Pedido #{{ $order->id }}</small>
        </div>
    </div>

    {{-- Dados da escola --}}
    <div class="row mb-3">
        <div class="col-md-6">
            <strong>Para:</strong><br>
            {{ $order->school->name }}<br>
            <small class="text-muted">
                {{ $order->school->document ?? '' }}
                @if($order->school->responsible_name) | Resp.: {{ $order->school->responsible_name }} @endif
            </small><br>
            <small class="text-muted">{{ $order->school->address }}, {{ $order->school->city }}/{{ $order->school->state }}</small>
        </div>
        <div class="col-md-6 text-md-end">
            <small>
                <strong>Data do Pedido:</strong> {{ $order->order_date->format('d/m/Y') }}<br>
                <strong>Entrega Prevista:</strong> {{ $order->expected_delivery_date?->format('d/m/Y') ?? '—' }}<br>
                <strong>Status:</strong>
                <span class="badge bg-{{ \App\Models\Order::statusColor($order->status) }}">
                    {{ \App\Models\Order::statusLabel($order->status) }}
                </span>
            </small>
        </div>
    </div>

    {{-- Itens --}}
    <table class="table table-bordered table-sm">
        <thead class="table-dark">
            <tr>
                <th>Produto</th>
                <th class="text-center">Qtd.</th>
                <th class="text-end">Valor Unit.</th>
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
                <th colspan="3" class="text-end">Total Geral</th>
                <th class="text-end">R$ {{ number_format($order->total_amount, 2, ',', '.') }}</th>
            </tr>
        </tfoot>
    </table>

    @if ($order->notes)
    <p><strong>Observações:</strong> {{ $order->notes }}</p>
    @endif

    {{-- Assinaturas --}}
    <div class="row mt-5">
        <div class="col-6 text-center">
            <div style="border-top:1px solid #000;width:80%;margin:0 auto"></div>
            <small>Responsável pela Distribuidora</small>
        </div>
        <div class="col-6 text-center">
            <div style="border-top:1px solid #000;width:80%;margin:0 auto"></div>
            <small>Responsável pelo Recebimento</small>
        </div>
    </div>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
</body>
</html>
