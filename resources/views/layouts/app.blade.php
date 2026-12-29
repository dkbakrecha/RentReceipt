<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', config('app.name'))</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background:#f5f7fa; color:#17202a; }
        .navbar-brand { font-weight:700; }
        .card { border:1px solid #e1e5ea; border-radius:6px; box-shadow:none; }
        .table td,.table th { vertical-align:middle; }
        .stat-value { font-size:1.7rem; font-weight:700; }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg bg-white border-bottom mb-4">
    <div class="container">
        <a class="navbar-brand" href="{{ route('dashboard') }}">RentReceipt</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav"><span class="navbar-toggler-icon"></span></button>
        <div class="collapse navbar-collapse" id="nav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link" href="{{ route('dashboard') }}">Dashboard</a></li>
                @if(! auth()->user()->isSuperAdmin())
                <li class="nav-item"><a class="nav-link" href="{{ route('properties.index') }}">Properties</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('tenants.index') }}">Tenants</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('agreements.index') }}">Agreements</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('receipts.index') }}">Receipts</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('landlord-profile.edit') }}">Profile</a></li>
                @endif
                @can('manage-users')
                    <li class="nav-item"><a class="nav-link" href="{{ route('admin.users') }}">Users</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('admin.subscriptions') }}">Subscriptions</a></li>
                @endcan
            </ul>
            <form method="POST" action="{{ route('logout') }}">@csrf<button class="btn btn-sm btn-outline-secondary">Logout</button></form>
        </div>
    </div>
</nav>
<main class="container pb-5">
    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    @if($errors->any())<div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
    @yield('content')
</main>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
