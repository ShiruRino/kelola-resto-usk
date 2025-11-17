@extends('layouts.app')
@section('title', 'Table ' . $table->table_number)
@section('content')
    <a href="{{ route('tables.index') }}" class="btn btn-danger mb-3">Back</a>
    <div class="card mb-3">
        <div class="card-header">{{ 'Table ' . $table->table_number }}</div>
        <div class="card-body">
            <ul class="list-group list-group-flush">
                <li class="list-group-item">
                    <strong>Table Number:</strong> {{ $table->table_number }}
                </li>
                <li class="list-group-item">
                    <strong>Status:</strong> <span class="{{ $table->status === 'available' ? 'text-success' : 'text-danger' }}"></span>{{ Str::upper($table->status) }}
                </li>
                <li class="list-group-item">
                    <strong>Capacity:</strong> {{ $table->Capacity . $table->capacity > 1 ? ' people' : ' person' }}
                </li>
            </ul>
        </div>
    </div>
    @if (Auth::user()->role == 'waiter')
    @if (!$order)
        <a href="{{ route('orders.create', ['table_id' => $table->id]) }}" class="btn btn-primary mb-3">Create Order for this Table</a>
    @else
        <a href="{{ route('orders.show', $order->id) }}" class="btn btn-warning mb-3">View Current Order for this Table</a>
    @endif
    @endif
@endsection 