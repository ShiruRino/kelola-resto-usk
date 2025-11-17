@extends('layouts.app')
@section('title', 'Edit product data - ' . $product->name)
@section('content')
    <a href="{{ route('products.index') }}" class="btn btn-danger mb-3">Back</a>
    <div class="card">
        <div class="card-header">{{ 'Edit product data - ' . $product->name }}</div>
        <div class="card-body">
            <form action="{{ route('products.update', $product->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label for="name" class="form-label">Name</label>
                    <input type="text" class="form-control" id="name" name="name" value="{{ $product->name }}" placeholder="Input product's name">
                </div>
                <div class="mb-3">
                    <label for="price" class="form-label">Price</label>
                    <input type="number" class="form-control" id="price" name="price" value="{{ $product->price }}" placeholder="Input product's price">
                </div>
                <button type="submit" class="btn btn-primary">Submit</button>
            </form>
        </div>
    </div>
@endsection