<div class="sidebar-brand d-flex flex-column align-items-center">
    <a href="{{ route('dashboard') }}">Resto</a>
</div>

<nav class="nav flex-column">
    <a href="{{ route('dashboard') }}" class="nav-link">Dashboard</a>
    @if (Auth::user()->role !== 'owner')
    <a href="{{ route('customers.index') }}" class="nav-link">Customers</a>
    @endif
    @if (Auth::user()->role == 'admin' || Auth::user()->role == 'waiter')
    <a href="{{ route('products.index') }}" class="nav-link">Products</a>
    <a href="{{ route('tables.index') }}" class="nav-link">Tables</a>
    @endif
    @if (Auth::user()->role == 'waiter')
    <a href="{{ route('orders.index') }}" class="nav-link">Orders</a>
    @endif
    @if (Auth::user()->role !== 'admin')
    <a href="{{ route('transactions.index') }}" class="nav-link">Transactions</a>
    @endif
    <form action="{{ route('logout') }}" method="POST" class="mt-3" onsubmit="return confirm('Are you sure you want to logout?')">
        @csrf
        <button class="btn btn-danger w-100" type="submit">Logout</button>
    </form>
</nav>