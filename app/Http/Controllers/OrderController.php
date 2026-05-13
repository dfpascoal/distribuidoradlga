<?php
namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\School;
use App\Models\Product;
use App\Models\Distributor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::with('school')->orderByDesc('created_at')->paginate(15);
        return view('orders.index', compact('orders'));
    }

    public function create()
    {
        $schools  = School::orderBy('name')->get();
        $products = Product::orderBy('name')->get();
        return view('orders.create', compact('schools', 'products'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'school_id'              => 'required|exists:schools,id',
            'order_date'             => 'required|date',
            'expected_delivery_date' => 'nullable|date',
            'status'                 => 'required|string',
            'products'               => 'required|array|min:1',
            'products.*.product_id'  => 'required|exists:products,id',
            'products.*.quantity'    => 'required|integer|min:1',
        ]);

        DB::transaction(function () use ($request) {
            $total = 0;
            $items = [];

            foreach ($request->products as $item) {
                $product    = Product::findOrFail($item['product_id']);
                $unitPrice  = $product->sale_price;
                $totalPrice = $unitPrice * $item['quantity'];
                $total     += $totalPrice;

                $items[] = [
                    'product_id'  => $item['product_id'],
                    'quantity'    => $item['quantity'],
                    'unit_price'  => $unitPrice,
                    'total_price' => $totalPrice,
                ];

                // Reduz o estoque ao confirmar o pedido
                $product->decrement('stock_quantity', $item['quantity']);
            }

            $order = Order::create([
                'school_id'              => $request->school_id,
                'order_date'             => $request->order_date,
                'expected_delivery_date' => $request->expected_delivery_date,
                'status'                 => $request->status,
                'total_amount'           => $total,
                'notes'                  => $request->notes,
            ]);

            foreach ($items as $item) {
                $order->items()->create($item);
            }
        });

        return redirect()->route('orders.index')
            ->with('success', 'Pedido registrado com sucesso!');
    }

    public function show(Order $order)
    {
        $order->load('school', 'items.product');
        return view('orders.show', compact('order'));
    }

    public function edit(Order $order)
    {
        $order->load('items.product');
        $schools  = School::orderBy('name')->get();
        $products = Product::orderBy('name')->get();
        return view('orders.edit', compact('order', 'schools', 'products'));
    }

    public function update(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|string',
        ]);

        $order->update($request->only('status', 'expected_delivery_date', 'notes'));

        return redirect()->route('orders.index')
            ->with('success', 'Pedido atualizado com sucesso!');
    }

    public function destroy(Order $order)
    {
        $order->delete();
        return redirect()->route('orders.index')
            ->with('success', 'Pedido excluído com sucesso!');
    }

    public function receipt(Order $order)
    {
        $order->load('school', 'items.product');
        $distributor = Distributor::first();
        return view('orders.receipt', compact('order', 'distributor'));
    }
}
