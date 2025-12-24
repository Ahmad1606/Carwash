<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Carwash')</title>
    @vite(['resources/js/app.js'])
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container-fluid">
        <a class="navbar-brand fw-bold" href="{{ route('dashboard') }}">Carwash</a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#topNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="topNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <span class="nav-link text-white-50">{{ auth()->user()->name }} ({{ auth()->user()->role }})</span>
                </li>
                <li class="nav-item">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="btn btn-sm btn-outline-light ms-2" type="submit">Logout</button>
                    </form>
                </li>
            </ul>
        </div>
    </div>
</nav>

<div class="container-fluid">
    <div class="row">
        <aside class="col-lg-2 bg-white border-end sidebar p-3">
            @if(auth()->user()->role === 'admin')
                <div class="fw-bold mb-2">Admin</div>
                <div class="list-group">
                    <a class="list-group-item list-group-item-action" href="{{ route('admin.dashboard') }}">Dashboard</a>
                    <a class="list-group-item list-group-item-action" href="{{ route('admin.services.index') }}">Services</a>
                    <a class="list-group-item list-group-item-action" href="{{ route('admin.customers.index') }}">Customers</a>
                    <a class="list-group-item list-group-item-action" href="{{ route('admin.vehicles.index') }}">Vehicles</a>
                    <a class="list-group-item list-group-item-action" href="{{ route('admin.orders.index') }}">Orders</a>
                    <a class="list-group-item list-group-item-action" href="{{ route('admin.payments.index') }}">Payments</a>
                </div>
            @else
                <div class="fw-bold mb-2">Staff</div>
                <div class="list-group">
                    <a class="list-group-item list-group-item-action" href="{{ route('staff.orders.index') }}">Assigned Orders</a>
                </div>
            @endif
        </aside>

        <main class="col-lg-10 p-4">
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger">
                    <div class="fw-bold mb-1">Fix the errors:</div>
                    <ul class="mb-0">
                        @foreach($errors->all() as $e)
                            <li>{{ $e }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</div>
</body>
</html>
