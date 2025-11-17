@extends('layouts.app')
@section('title', 'Transaction details - ' . $transaction->id)
@section('content')
    <a href="{{ route('transactions.index') }}" class="btn btn-danger mb-3">Back</a>
    <div class="card mb-3">
        <div class="card-header">{{'Transaction details - ' . $transaction->id}}</div>
        <div class="card-body">
            <ul class="list-group list-group-flush">
                <li class="list-group-item">
                    <strong>Order ID:</strong> {{ $transaction->order_id }}
                </li>
                <li class="list-group-item">
                    <strong>Total:</strong> Rp{{ number_format($transaction->total, 0, ',', '.') }} 
                </li>
                <li class="list-group-item">
                    <strong>Paid:</strong> Rp{{ number_format($transaction->paid, 0, ',', '.') }}
                </li>
                <li class="list-group-item">
                    <strong>Change:</strong> Rp{{ number_format($transaction->paid - $transaction->total, 0, ',', '.') }}
                </li>
            </ul>
        </div>
    </div>
    <div class="card">
        <div class="card-header">Detail Order</div>
        <div class="card-body">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Product Name</th>
                        <th>Quantity</th>
                        <th>Price</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($transaction->order->detailOrders as $i)
                        <tr>
                            <td>{{ $i->product->name }}</td>
                            <td>{{ $i->product->quantity }}</td>
                            <td>Rp{{ number_format($i->product->price, 0, ',', '.') }}</td>
                            <td>Rp{{ number_format($i->product->price * $i->quantity, 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                    <tr>
                        <td colspan="3" style="text-align: right"><strong>Total:</strong></td>
                        @php
                        $total = $i->order->detailOrders->sum(function ($i) {
                            return $i->product->price * $i->quantity;
                        });
                        @endphp
                        <td>Rp{{ number_format($total, 0, '', '') }}</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
@endsection