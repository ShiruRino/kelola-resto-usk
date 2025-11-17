<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Table;
use App\Models\Product;
use App\Models\Customer;
use App\Models\DetailOrder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class OrderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $orders = Order::doesntHave('transaction')->latest()->paginate(10);
        return view('orders.index', compact('orders'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        $table_id = $request->query('table_id');
        $tables = Table::where('status', 'available')->orderBy('table_number')->get();
        $products = Product::orderBy('name')->get();
        return view('orders.create', compact('products', 'tables', 'table_id'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $rules = [
            'table_id' => 'required|exists:tables,id',
            'phone' => 'required|string|exists:customers,phone',
            'products' => 'required|array|min:1',
            'products.*' => 'exists:products,id',
            'quantity' => 'required|array|min:1',
            'quantity.*' => 'integer|min:1',
        ];
        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }
        $data = $request->all();
        $data['customer_id'] = Customer::where('phone', $request->phone)->value('id');
        $data['user_id'] = Auth::id();
        $order = Order::create($data);
        foreach ($request->products as $index => $productId) {
            DetailOrder::create([
                'order_id' => $order->id,
                'product_id' => $productId,
                'quantity' => $request->quantity[$index]
            ]);
        }
        $order->table->update(['status' => 'unavailable']);
        return redirect()->route('orders.index')->with('success', 'Order created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Order $order)
    {
        return view('orders.show', compact('order'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Order $order)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Order $order)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Order $order)
    {
        $order->delete();
        return redirect()->route('orders.index')->with('success', 'Order deleted successfully.');
    }
}
