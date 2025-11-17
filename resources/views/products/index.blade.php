@extends('layouts.app')
@section('title', 'Products')
@section('content')
@if (Auth::user()->role == 'admin' || Auth::user()->role == 'waiter')
    <a href="{{ route('products.create') }}" class="btn btn-success mb-3">Create</a>
    @endif
    <div class="card">
        <div class="card-header">Products</div>
        <div class="card-body">
            <table class="table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Price</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($products as $i)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $i->name }}</td>
                        <td>Rp{{ number_format($i->price, 0, '', '.') }}</td>
                        <td class="d-flex flex-wrap" style="gap: 0.5rem;">
                            <a href="{{ route('products.edit', $i->id) }}" class="btn btn-warning">Edit</a>
                            <form action="{{ route('products.destroy', $i->id) }}" method="POST" onsubmit="return confirm('Are you sure?')">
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
                {{ $products->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>
@endsection