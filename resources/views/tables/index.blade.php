@extends('layouts.app')
@section('title', 'Tables')
@section('content')
    @if (Auth::user()->role == 'admin')
    <a href="{{ route('tables.create') }}" class="btn btn-success mb-3">Create</a>
    @endif
    <div class="card">
        <div class="card-header">Tables</div>
        <div class="card-body">
            <table class="table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Table Number</th>
                        <th>Capacity</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($tables as $i)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $i->table_number }}</td>
                            <td>{{ $i->capacity }}</td>
                            <td>
                                <span class="{{ $i->status === 'available' ? 'text-success' : 'text-danger' }}">{{ Str::upper($i->status) }}</span>
                            </td>
                            <td class="d-flex flex-wrap" style="gap: 0.5rem;">
                                <a href="{{ route('tables.show', $i->id) }}" class="btn btn-primary">Show</a>
                                @if (Auth::user()->role == 'admin')
                                <a href="{{ route('tables.edit', $i->id) }}" class="btn btn-warning">Edit</a>
                                <form action="{{ route('tables.destroy', $i->id) }}" method="POST" onsubmit="return confirm('Are you sure?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger">Delete</button>
                                </form>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="d-flex justify-content-center">
                {{ $tables->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>
@endsection