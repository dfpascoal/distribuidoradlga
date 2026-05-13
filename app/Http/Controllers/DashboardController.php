<?php
namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Supplier;
use App\Models\School;
use App\Models\Order;

class DashboardController extends Controller
{
    public function index()
    {
        $data = [
            'totalProducts'    => Product::count(),
            'totalSuppliers'   => Supplier::count(),
            'totalSchools'     => School::count(),
            'totalOrders'      => Order::count(),
            'pendingOrders'    => Order::whereIn('status', ['pendente','em_separacao','saiu_para_entrega'])->count(),
            'deliveredOrders'  => Order::where('status', 'entregue')->count(),
            'lowStockProducts' => Product::whereColumn('stock_quantity', '<=', 'minimum_stock')->count(),
        ];

        return view('dashboard.index', $data);
    }
}
