<div class="row g-3">
    <div class="col-12 col-md-8">
        <label class="form-label">Nome do Produto <span class="text-danger">*</span></label>
        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
               value="{{ old('name', $product->name ?? '') }}" required>
        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-12 col-md-4">
        <label class="form-label">Código Interno</label>
        <input type="text" name="code" class="form-control"
               value="{{ old('code', $product->code ?? '') }}">
    </div>
    <div class="col-12 col-md-6">
        <label class="form-label">Fornecedor</label>
        <select name="supplier_id" class="form-select">
            <option value="">— Selecione —</option>
            @foreach ($suppliers as $supplier)
                <option value="{{ $supplier->id }}"
                    {{ old('supplier_id', $product->supplier_id ?? '') == $supplier->id ? 'selected' : '' }}>
                    {{ $supplier->name }}
                </option>
            @endforeach
        </select>
    </div>
    <div class="col-12 col-md-6">
        <label class="form-label">Categoria</label>
        <input type="text" name="category" class="form-control"
               value="{{ old('category', $product->category ?? '') }}">
    </div>
    <div class="col-6 col-md-3">
        <label class="form-label">Preço de Custo</label>
        <div class="input-group">
            <span class="input-group-text">R$</span>
            <input type="number" name="cost_price" step="0.01" min="0" class="form-control"
                   value="{{ old('cost_price', $product->cost_price ?? '0.00') }}">
        </div>
    </div>
    <div class="col-6 col-md-3">
        <label class="form-label">Preço de Venda <span class="text-danger">*</span></label>
        <div class="input-group">
            <span class="input-group-text">R$</span>
            <input type="number" name="sale_price" step="0.01" min="0"
                   class="form-control @error('sale_price') is-invalid @enderror"
                   value="{{ old('sale_price', $product->sale_price ?? '') }}" required>
        </div>
        @error('sale_price')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-6 col-md-3">
        <label class="form-label">Qtd. em Estoque <span class="text-danger">*</span></label>
        <input type="number" name="stock_quantity" min="0"
               class="form-control @error('stock_quantity') is-invalid @enderror"
               value="{{ old('stock_quantity', $product->stock_quantity ?? '0') }}" required>
        @error('stock_quantity')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-6 col-md-3">
        <label class="form-label">Estoque Mínimo <span class="text-danger">*</span></label>
        <input type="number" name="minimum_stock" min="0"
               class="form-control @error('minimum_stock') is-invalid @enderror"
               value="{{ old('minimum_stock', $product->minimum_stock ?? '0') }}" required>
        @error('minimum_stock')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-12 col-md-4">
        <label class="form-label">Unidade de Medida</label>
        <select name="unit" class="form-select">
            @foreach(['un','cx','pct','kg','lt','m','par'] as $u)
                <option value="{{ $u }}" {{ old('unit', $product->unit ?? 'un') == $u ? 'selected' : '' }}>{{ $u }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-12">
        <label class="form-label">Descrição</label>
        <textarea name="description" class="form-control" rows="3">{{ old('description', $product->description ?? '') }}</textarea>
    </div>
</div>
