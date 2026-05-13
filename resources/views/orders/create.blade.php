@extends('layouts.app')
@section('title','Novo Pedido')
@section('page-title','Novo Pedido')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-body">
        <form action="{{ route('orders.store') }}" method="POST" id="orderForm">
            @csrf
            <div class="row g-3 mb-4">
                <div class="col-12 col-md-6">
                    <label class="form-label">Escola <span class="text-danger">*</span></label>
                    <select name="school_id" class="form-select @error('school_id') is-invalid @enderror" required>
                        <option value="">— Selecione a escola —</option>
                        @foreach ($schools as $school)
                            <option value="{{ $school->id }}" {{ old('school_id') == $school->id ? 'selected' : '' }}>
                                {{ $school->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('school_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-6 col-md-3">
                    <label class="form-label">Data do Pedido <span class="text-danger">*</span></label>
                    <input type="date" name="order_date" class="form-control" value="{{ old('order_date', date('Y-m-d')) }}" required>
                </div>
                <div class="col-6 col-md-3">
                    <label class="form-label">Previsão de Entrega</label>
                    <input type="date" name="expected_delivery_date" class="form-control" value="{{ old('expected_delivery_date') }}">
                </div>
                <div class="col-12 col-md-4">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        <option value="pendente">Pendente</option>
                        <option value="em_separacao">Em Separação</option>
                        <option value="saiu_para_entrega">Saiu para Entrega</option>
                        <option value="entregue">Entregue</option>
                        <option value="cancelado">Cancelado</option>
                    </select>
                </div>
                <div class="col-12">
                    <label class="form-label">Observações</label>
                    <textarea name="notes" class="form-control" rows="2">{{ old('notes') }}</textarea>
                </div>
            </div>

            <h6 class="fw-bold mb-3">Produtos do Pedido</h6>
            <div id="items-container">
                <div class="row g-2 mb-2 item-row">
                    <div class="col-12 col-md-7">
                        <select name="products[0][product_id]" class="form-select product-select" required>
                            <option value="">— Selecione o produto —</option>
                            @foreach ($products as $product)
                                <option value="{{ $product->id }}" data-price="{{ $product->sale_price }}">
                                    {{ $product->name }} — R$ {{ number_format($product->sale_price,2,',','.') }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-6 col-md-3">
                        <input type="number" name="products[0][quantity]" class="form-control item-qty"
                               placeholder="Qtd." min="1" value="1" required>
                    </div>
                    <div class="col-6 col-md-2 d-flex align-items-center">
                        <span class="item-subtotal text-muted small">R$ 0,00</span>
                    </div>
                </div>
            </div>

            <button type="button" id="addItem" class="btn btn-outline-secondary btn-sm mt-2">
                <i class="bi bi-plus-lg me-1"></i> Adicionar Produto
            </button>

            <div class="d-flex justify-content-between align-items-center mt-4 pt-3 border-top">
                <div class="fw-bold fs-5">Total: R$ <span id="totalDisplay">0,00</span></div>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i> Salvar Pedido</button>
                    <a href="{{ route('orders.index') }}" class="btn btn-outline-secondary">Cancelar</a>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
const productsData = @json($products->keyBy('id'));
let itemIndex = 1;

function updateTotals() {
    let total = 0;
    document.querySelectorAll('.item-row').forEach(row => {
        const select = row.querySelector('.product-select');
        const qty    = parseFloat(row.querySelector('.item-qty').value) || 0;
        const price  = select.selectedOptions[0]?.dataset.price || 0;
        const sub    = qty * parseFloat(price);
        total += sub;
        row.querySelector('.item-subtotal').textContent = 'R$ ' + sub.toFixed(2).replace('.', ',');
    });
    document.getElementById('totalDisplay').textContent = total.toFixed(2).replace('.', ',');
}

document.getElementById('addItem').addEventListener('click', () => {
    const container = document.getElementById('items-container');
    const first = container.querySelector('.item-row');
    const clone = first.cloneNode(true);
    clone.querySelectorAll('select, input').forEach(el => {
        el.name = el.name.replace(/\[\d+\]/, `[${itemIndex}]`);
        if (el.tagName === 'SELECT') el.selectedIndex = 0;
        if (el.type === 'number') el.value = 1;
    });
    clone.querySelector('.item-subtotal').textContent = 'R$ 0,00';

    const removeBtn = document.createElement('button');
    removeBtn.type = 'button';
    removeBtn.className = 'btn btn-sm btn-outline-danger ms-1';
    removeBtn.innerHTML = '<i class="bi bi-x-lg"></i>';
    removeBtn.onclick = () => { clone.remove(); updateTotals(); };
    clone.querySelector('.col-6.col-md-2').appendChild(removeBtn);

    container.appendChild(clone);
    clone.querySelectorAll('select, input').forEach(el => el.addEventListener('change', updateTotals));
    itemIndex++;
});

document.addEventListener('change', e => {
    if (e.target.classList.contains('product-select') || e.target.classList.contains('item-qty')) {
        updateTotals();
    }
});
</script>
@endpush
