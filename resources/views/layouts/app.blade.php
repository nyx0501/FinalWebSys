<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') | Simple POS</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; min-height: 100vh; display: flex; flex-direction: column; font-family: system-ui, -apple-system, "Segoe UI", sans-serif; background: #f4f6f8; color: #1f2933; }
        a { color: #0b6b3a; }

        nav { background: #0b6b3a; padding: 0 24px; display: flex; align-items: center; flex-wrap: wrap; gap: 4px; }
        nav .brand { color: #fff; font-weight: 700; margin-right: 20px; padding: 16px 0; }
        nav a { color: #d7f0e0; text-decoration: none; padding: 16px 12px; }
        nav a:hover { background: #09562e; color: #fff; }
        nav a.active { background: #09562e; color: #fff; font-weight: 600; }
        nav .spacer { flex: 1; }
        nav .who { display: flex; align-items: center; gap: 8px; color: #d7f0e0; font-size: 14px; }
        nav .who img { width: 28px; height: 28px; border-radius: 50%; object-fit: cover; }
        nav .who button { background: none; border: 1px solid #d7f0e0; color: #d7f0e0; border-radius: 4px; padding: 4px 10px; cursor: pointer; }
        nav .who button:hover { background: #09562e; color: #fff; }

        main { flex: 1; width: 100%; max-width: 1040px; margin: 32px auto; padding: 0 24px; }

        main:has(.card.narrow) { display: flex; flex-direction: column; justify-content: center; }
        main:has(.card.narrow) .flash { width: 100%; max-width: 560px; margin-left: auto; margin-right: auto; }
        h1 { margin-top: 0; }
        .card { background: #fff; padding: 24px; border-radius: 6px; box-shadow: 0 1px 3px rgba(0,0,0,.1); }
        .card.narrow { width: 100%; max-width: 560px; margin: 0 auto; }
        .page-head { display: flex; justify-content: space-between; align-items: center; gap: 12px; flex-wrap: wrap; margin-bottom: 16px; }
        .page-head h1 { margin: 0; }
        .muted { color: #7b8794; font-weight: 400; }

        .table-wrap { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; background: #fff; border-radius: 6px; overflow: hidden; box-shadow: 0 1px 3px rgba(0,0,0,.1); }
        th, td { padding: 12px 14px; text-align: left; border-bottom: 1px solid #e4e7eb; vertical-align: middle; }
        th { background: #e8f3ec; }
        td.num, th.num { text-align: right; white-space: nowrap; }
        td.empty { text-align: center; color: #7b8794; padding: 32px; }
        td.actions { white-space: nowrap; text-align: right; }
        td.actions form { display: inline; }
        img.thumb { width: 48px; height: 48px; object-fit: cover; border-radius: 6px; display: block; background: #e4e7eb; }
        img.thumb.round { border-radius: 50%; }

        .btn { display: inline-block; background: #0b6b3a; color: #fff; border: 1px solid #0b6b3a; border-radius: 4px; padding: 9px 16px; font-size: 15px; text-decoration: none; cursor: pointer; }
        .btn:hover { background: #09562e; }
        .btn.secondary { background: #fff; color: #0b6b3a; }
        .btn.secondary:hover { background: #e8f3ec; }
        .btn.danger { background: #fff; color: #b42318; border-color: #b42318; }
        .btn.danger:hover { background: #fdecea; }
        .btn.small { padding: 5px 10px; font-size: 13px; }

        .form-row { margin-bottom: 18px; }
        .form-row label { display: block; font-weight: 600; margin-bottom: 6px; }
        .form-row.checkbox { display: flex; align-items: center; gap: 8px; }
        .form-row.checkbox label { margin: 0; font-weight: 400; }
        input[type=text], input[type=email], input[type=password], input[type=number], input[type=file], select {
            width: 100%; padding: 9px 10px; border: 1px solid #cbd2d9; border-radius: 4px; font-size: 15px; background: #fff;
        }
        input:focus, select:focus { outline: 2px solid #86c9a2; border-color: #0b6b3a; }
        .invalid { border-color: #b42318 !important; background: #fff8f7; }
        .field-error { color: #b42318; font-size: 14px; margin-top: 5px; }
        .hint { color: #7b8794; font-size: 13px; margin-top: 5px; }
        .preview { display: flex; align-items: center; gap: 12px; margin-bottom: 8px; }
        .preview img { width: 72px; height: 72px; object-fit: cover; border-radius: 6px; }
        .form-actions { display: flex; gap: 10px; margin-top: 24px; }

        .flash { padding: 12px 16px; border-radius: 6px; margin-bottom: 20px; }
        .flash.success { background: #e3f6ea; border: 1px solid #9bd6b1; color: #0b5a31; }
        .flash.error { background: #fdecea; border: 1px solid #f1a9a1; color: #8a1c12; }

        .badge { display: inline-block; font-size: 12px; font-weight: 600; padding: 2px 8px; border-radius: 99px; }
        .badge.ok { background: #e3f6ea; color: #0b5a31; }
        .badge.low { background: #fff3d6; color: #8a5a00; }
        .badge.out { background: #fdecea; color: #8a1c12; }

        .stats { display: grid; grid-template-columns: repeat(auto-fit, minmax(160px, 1fr)); gap: 16px; margin: 20px 0; }
        .stat { background: #fff; padding: 18px; border-radius: 6px; box-shadow: 0 1px 3px rgba(0,0,0,.1); }
        .stat .value { font-size: 28px; font-weight: 700; color: #0b6b3a; }
        .stat .label { color: #7b8794; font-size: 14px; }

        .pagination { list-style: none; display: flex; flex-wrap: wrap; gap: 6px; padding: 0; margin: 20px 0 0; }
        .pagination a, .pagination span { display: block; padding: 6px 12px; border: 1px solid #cbd2d9; border-radius: 4px; background: #fff; text-decoration: none; }
        .pagination .active span { background: #0b6b3a; border-color: #0b6b3a; color: #fff; }
        .pagination .disabled span { color: #9aa5b1; }

        footer { text-align: center; color: #7b8794; padding: 24px; font-size: 14px; }
    </style>
</head>
<body>
    <nav>
        <span class="brand">Simple POS</span>
        <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Home</a>

        @auth
            <a href="{{ route('sales.create') }}" class="{{ request()->routeIs('sales.create') ? 'active' : '' }}">Record Sale</a>
            <a href="{{ route('sales.index') }}" class="{{ request()->routeIs('sales.index') ? 'active' : '' }}">Sales History</a>
            <a href="{{ route('products.index') }}" class="{{ request()->routeIs('products.*') ? 'active' : '' }}">Products</a>
            <a href="{{ route('customers.index') }}" class="{{ request()->routeIs('customers.*') ? 'active' : '' }}">Customers</a>
            <a href="{{ route('users.index') }}" class="{{ request()->routeIs('users.*') ? 'active' : '' }}">Staff</a>

            <span class="spacer"></span>
            <div class="who">
                <img src="{{ auth()->user()->avatar_url }}" alt="">
                <span>{{ auth()->user()->full_name }}</span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit">Log out</button>
                </form>
            </div>
        @else
            <span class="spacer"></span>
            <a href="{{ route('login') }}" class="{{ request()->routeIs('login') ? 'active' : '' }}">Staff Login</a>
        @endauth
    </nav>

    <main>
        @if (session('success'))
            <div class="flash success" role="status">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="flash error" role="alert">{{ session('error') }}</div>
        @endif

        @yield('content')
    </main>

    <footer>IT0049 Midterm Project &mdash; Simple POS built with Laravel</footer>
</body>
</html>