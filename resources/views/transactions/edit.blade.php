divdiv@extends('layouts.app')
@section('title', 'Edit a transaction - ' . $transaction->id)
@section('content')
    <a href="{{ route('transactions.index') }}" class="btn btn-danger mb-3">Back</a>
    <div class="card">
        <div class="card-header">{{'Edit a transaction - ' . $transaction->id}}</div>
        <div class="card-body">
            <form action="{{ route('transactions.update', $transaction->id) }}" method="POST">
                @csrf
                @method('POST')
                <div class="mb-3">
                    <label for="order_id" class="form-label">Order</label>
                    <select name="order_id" class="form-select" disabled>
                        <option value="" selected disabled>--- Select Order ---</option>
                        @foreach ($orders as $order)
                            <option value="{{ $order->id }}" {{ $transaction->order_id === $order->id }}>Order #{{ $order->id }} - Rp{{ number_format($order->total_price, 0, ',', '.') }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label for="total" class="form-label">Total</label>
                    <div class="input-group">
                        <span class="input-group-text">Rp</span>    
                        <input type="number" class="form-control" id="total" name="total" placeholder="Input total amount" value="{{ $transaction->total }}" readonly>
                    </div>
                </div>
                <div class="mb-3">
                    <label for="paid" class="form-label">Pay</label>
                    <div class="input-group">
                        <span class="input-group-text">Rp</span>    
                        <input type="number" class="form-control" id="paid" name="paid" placeholder="Input paid amount" value="{{ $transaction->paid }}">
                    </div>
                </div>
                <div class="mb-3">
                    <label for="change" class="form-label">Change</label>
                    <div class="input-group">
                        <span class="input-group-text">Rp</span>    
                        <input type="number" class="form-control" id="change" name="change" value="{{ $transaction->paid - $transaction->total }}" placeholder="Change amount" readonly>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary" disabled>Submit</button>
            </form>
        </div>
    </div>
    <script>
        document.getElementById('paid').addEventListener('input', calculateChange);

        function calculateChange() {
            const total = parseFloat(document.getElementById('total').value) || 0;
            const paid = parseFloat(document.getElementById('paid').value) || 0;
            const change = paid - total;
            document.getElementById('change').value = change >= 0 ? change : 0;

            const submitButton = document.querySelector('button[type="submit"]');
            if (paid >= total && total > 0) {
                submitButton.disabled = false;
            } else {
                submitButton.disabled = true;
            }
        }
    </script>
@endsection