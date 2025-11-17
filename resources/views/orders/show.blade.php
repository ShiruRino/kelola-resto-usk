@extends('layouts.app')
@section('title', 'Order #' . $order->id . ' - ' . $order->customer->name)
@section('content')
    <a href="{{ route('orders.index') }}" class="btn btn-danger mb-3">Back</a>
    <div class="card mb-3">
        <div class="card-header">{{ 'Order #' . $order->id . ' - ' . $order->customer->name }}</div>
        <div class="card-body">
            <ul class="list-group list-group-flush">
                <li class="list-group-item">
                    <strong>Customer's Name:</strong> {{ $order->customer->name }}
                </li>
                <li class="list-group-item">
                    <strong>Waiter's Name:</strong> {{ $order->user->name }}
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
                    @foreach ($order->detailOrders as $i)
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
                        $total = $order->detailOrders->sum(function ($i) {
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