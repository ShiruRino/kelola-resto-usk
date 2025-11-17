@extends('layouts.app')
@section('title', 'Edit a table - ' . $table->table_number)
@section('content')
    <a href="{{ route('tables.index') }}" class="btn btn-danger mb-3">Back</a>
    <div class="card">
        <div class="card-header">{{ 'Edit a table - ' . $table->table_number }}</div>
        <div class="card-body">
            <form action="{{ route('tables.update', $table->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label for="table_number" class="form-label">Table Number</label>
                    <input type="text" class="form-control" id="table_number" name="table_number" value="{{ $table->table_number }}" placeholder="Input table number">
                </div>
                <div class="mb-3">
                    <label for="capacity" class="form-label">Capacity</label>
                    <input type="number" class="form-control" id="capacity" name="capacity" value="{{ $table->capacity }}" placeholder="Input table capacity">
                </div>
                <div class="mb-3">
                    <label for="status" class="form-label">Status</label>
                    <select class="form-select" name="status">
                        <option value="" selected disabled>--- Select status ---</option>
                        <option value="available" {{ $table->status === 'available' ? 'selected' : '' }}>
                            <span class="text-success">
                                Available
                            </span>
                        </option>
                        <option value="unavailable" {{ $table->status === 'unavailable' ? 'selected' : '' }}>
                            <span class="text-success">
                                Unavailable
                            </span>
                        </option>
                    </select>
                </div>
                <button class="btn btn-primary" type="submit">Submit</button>    
            </form>
        </div>
    </div>
@endsection