@extends('layouts.app')
@section('title', 'Dashboard — DistribuidoraDLGA')
@section('page-title', 'Dashboard')

@section('content')
<div class="row g-3">
    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="rounded-3 p-3 bg-primary bg-opacity-10">
                    <i class="bi bi-box-seam text-primary fs-4"></i>
                </div>
                <div>
                    <div class="text-muted small">Produtos</div>
                    <div class="fw-bold fs-4">{{ $totalProducts }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="rounded-3 p-3 bg-success bg-opacity-10">
                    <i class="bi bi-building text-success fs-4"></i>
                </div>
                <div>
                    <div class="text-muted small">Fornecedores</div>
                    <div class="fw-bold fs-4">{{ $totalSuppliers }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="rounded-3 p-3 bg-warning bg-opacity-10">
                    <i class="bi bi-mortarboard text-warning fs-4"></i>
                </div>
                <div>
                    <div class="text-muted small">Escolas</div>
                    <div class="fw-bold fs-4">{{ $totalSchools }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="rounded-3 p-3 bg-info bg-opacity-10">
                    <i class="bi bi-cart3 text-info fs-4"></i>
                </div>
                <div>
                    <div class="text-muted small">Pedidos</div>
                    <div class="fw-bold fs-4">{{ $totalOrders }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-6 col-md-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="rounded-3 p-3 bg-warning bg-opacity-10">
                    <i class="bi bi-clock-history text-warning fs-4"></i>
                </div>
                <div>
                    <div class="text-muted small">Entregas Pendentes</div>
                    <div class="fw-bold fs-4">{{ $pendingOrders }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-6 col-md-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="rounded-3 p-3 bg-success bg-opacity-10">
                    <i class="bi bi-check-circle text-success fs-4"></i>
                </div>
                <div>
                    <div class="text-muted small">Entregas Concluídas</div>
                    <div class="fw-bold fs-4">{{ $deliveredOrders }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-md-4">
        <div class="card border-0 shadow-sm h-100 {{ $lowStockProducts > 0 ? 'border-danger border' : '' }}">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="rounded-3 p-3 bg-danger bg-opacity-10">
                    <i class="bi bi-exclamation-triangle text-danger fs-4"></i>
                </div>
                <div>
                    <div class="text-muted small">Estoque Baixo</div>
                    <div class="fw-bold fs-4 {{ $lowStockProducts > 0 ? 'text-danger' : '' }}">
                        {{ $lowStockProducts }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
