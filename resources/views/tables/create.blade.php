@extends('layouts.app')
@section('title', 'Create a new table')
@section('content')
    <a href="{{ route('tables.index') }}" class="btn btn-danger mb-3">Back</a>
    <div class="card">
        <div class="card-header">Create a new table</div>
        <div class="card-body">
            <form action="{{ route('tables.store') }}" method="POST">
                @csrf
                @method('POST')
                <div class="mb-3">
                    <label for="table_number" class="form-label">Table Number</label>
                    <input type="text" class="form-control" id="table_number" name="table_number" placeholder="Input table number">
                </div>
                <div class="mb-3">
                    <label for="capacity" class="form-label">Capacity</label>
                    <input type="number" class="form-control" id="capacity" name="capacity" placeholder="Input table capacity">
                </div>
                <button class="btn btn-success" type="submit">Submit</button>
            </form>
        </div>
    </div>
@endsection