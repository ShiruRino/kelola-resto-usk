@extends('layouts.app')
@section('title', 'Orders')
@section('content')
    <a href="{{ route('orders.create') }}" class="btn btn-success mb-3">Add</a>
    <div class="card">
        <div class="card-header">Orders</div>
        <div class="card-body">
            <table class="table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Customer Name</th>
                        <th>Detail Order</th>
                        <th>Total</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($orders as $i)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $i->customer->name }}</td>
                        <td>
                            @foreach ($i->detailOrders as $j)
                                <div>{{ $j->product->name }} ({{ $j->quantity }})(Rp{{ number_format($j->product->price * $j->quantity, 0, '', '.') }})</div>
                            @endforeach
                        </td>
                        @php
                        $total = $i->detailOrders->sum(function ($j) {
                            return $j->product->price * $j->quantity;
                        });
                        @endphp
                        <td>Rp{{ number_format($total, 0, '', '.') }}</td>
                        <td class="d-flex flex-wrap" style="gap: 0.5rem;">
                            <a href="{{ route('orders.show', $i->id) }}" class="btn btn-primary">Show</a>
                            <form action="{{ route('orders.destroy', $i->id) }}" method="POST" onsubmit="return confirm('Are you sure?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="d-flex justify-content-center">
                {{ $orders->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>
@endsection