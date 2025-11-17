<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\Order;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Validator;


class TransactionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $transactions = Transaction::orderBy('created_at', 'desc')->paginate(10);
        return view('transactions.index', compact('transactions'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $orders = Order::doesntHave('transaction')->orderBy('created_at', 'desc')->get();
        return view('transactions.create', compact('orders'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $rules = [
            'order_id' => 'required|exists:orders,id|unique:transactions,order_id',
            'total' => 'required|numeric|min:0',
            'paid' => 'required|numeric|min:0',
        ];
        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }
        $transaction = Transaction::create($request->all());
        $transaction->order->table->update(['status' => 'available']);
        return redirect()->route('transactions.index')->with('success', 'Transaction created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Transaction $transaction)
    {
        return view('transactions.show', compact('transaction'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Transaction $transaction)
    {
        return view('transactions.edit', compact('transaction'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Transaction $transaction)
    {
        $rules = [
            'order_id' => 'required|exists:orders,id|unique:transactions,order_id,' . $transaction->id,
            'total' => 'required|numeric|min:0',
            'paid' => 'required|numeric|min:0',
        ];
        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }
        $transaction->update($request->all());
        return redirect()->route('transactions.index')->with('success', 'Transaction updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Transaction $transaction)
    {
        $transaction->delete();
        return redirect()->route('transactions.index')->with('success', 'Transaction deleted successfully.');
    }
    public function printAll(Request $request){
        $start = $request->start ?? now()->startOfDay();
        $end   = $request->end ?? now()->endOfDay();

        $startDate = is_string($start) ? Carbon::parse($start)->startOfDay() : $start;
        $endDate   = is_string($end)   ? Carbon::parse($end)->endOfDay()   : $end;

        $transactionCount = Transaction::with(['order.table'])
            ->whereBetween('created_at', [$startDate, $endDate])
            ->count();
        if($transactionCount == 0){
            return redirect()->route('transactions.index')->with('error', 'No transaction was found.');
        }
        $transactions = Transaction::with(['order.table'])
            ->whereBetween('created_at', [$startDate, $endDate])
            ->orderBy('created_at', 'ASC')
            ->get();

        $total = $transactions->sum('total');

        $pdf = Pdf::loadView('pdf.printAll', [
            'transactions' => $transactions,
            'total'        => $total,
            'start'        => $startDate->format('d-m-Y'),
            'end'          => $endDate->format('d-m-Y'),
        ]);

        return $pdf->download('Laporan_Keuangan_' . now()->format('d-m-Y') . '.pdf');

    }
    public function generateReceipt(Transaction $transaction){
        $pdf = Pdf::loadView('pdf.receipt', compact('transaction'));
        return $pdf->download('receipt_transaction_'.$transaction->id.'.pdf');
    }
}
