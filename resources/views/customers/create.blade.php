@extends('layouts.app')
@section('title', 'Add a new customer')
@section('content')
    <div class="card">
        <div class="card-header">Customers</div>
        <div class="card-body">
            <form action="{{ route('customers.store') }}" method="POST">
                @csrf
                @method('POST')
                <div class="mb-3">
                    <label for="name" class="form-label">Name</label>
                    <input type="text" placeholder="Input customer's name" name="name" class="form-control">
                </div>
                <div class="mb-3">
                    <label for="gender" class="form-label">Gender</label>
                    <select name="gender" class="form-select">
                        <option value="" disabled selected>--- Select Gender ---</option>
                        <option value="male">Male</option>
                        <option value="female">Female</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label for="phone" class="form-label">Phone</label>
                    <input type="text" placeholder="Input customer's phone number" name="phone" class="form-control">
                </div>
                <div class="mb-3">
                    <label for="address" class="form-label">Address</label>
                    <textarea name="address" rows="3" placeholder="Input customer's address" class="form-control"></textarea>
                </div>
                <button type="submit" class="btn btn-success" type="submit">Submit</button>
            </form>
        </div>
    </div>
    @endsection