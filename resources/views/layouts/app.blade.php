<!DOCTYPE html>
<html lang="lv">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Mūzikas katalogs')</title>
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: system-ui, -apple-system, sans-serif;
            background: #f8f7f4;
            color: #1a1a1a;
            line-height: 1.6;
        }

        /* Nav */
        nav {
            background: #fff;
            border-bottom: 1px solid #e5e3de;
            padding: 0 2rem;
            display: flex;
            align-items: center;
            gap: 2rem;
            height: 56px;
        }
        nav .brand {
            font-weight: 600;
            font-size: 1.1rem;
            text-decoration: none;
            color: #1a1a1a;
            display: flex;
            align-items: center;
            gap: .4rem;
        }
        nav .brand span { color: #6c63ff; }
        nav .nav-links { display: flex; gap: 1rem; margin-right: auto; }
        nav .nav-links a { text-decoration: none; color: #555; font-size: .9rem; }
        nav .nav-links a:hover { color: #1a1a1a; }
        nav .nav-actions { display: flex; align-items: center; gap: .75rem; }
        nav .nav-user { font-size: .85rem; color: #666; }

        /* Buttons */
        .btn {
            display: inline-flex;
            align-items: center;
            gap: .4rem;
            padding: .45rem 1rem;
            border-radius: 6px;
            font-size: .875rem;
            font-weight: 500;
            cursor: pointer;
            text-decoration: none;
            border: 1px solid transparent;
            transition: all .15s;
        }
        .btn-primary { background: #6c63ff; color: #fff; border-color: #6c63ff; }
        .btn-primary:hover { background: #5a52e0; }
        .btn-outline { background: transparent; color: #555; border-color: #d0cec8; }
        .btn-outline:hover { background: #f0eeea; }
        .btn-danger { background: #dc3545; color: #fff; border-color: #dc3545; }
        .btn-danger:hover { background: #bb2d3b; }
        .btn-sm { padding: .3rem .7rem; font-size: .8rem; }

        /* Container */
        .container { max-width: 1100px; margin: 0 auto; padding: 2rem 1.5rem; }

        /* Flash messages */
        .flash {
            padding: .75rem 1rem;
            border-radius: 8px;
            margin-bottom: 1.25rem;
            font-size: .9rem;
        }
        .flash-success { background: #d1fae5; color: #065f46; border: 1px solid #a7f3d0; }
        .flash-error   { background: #fee2e2; color: #991b1b; border: 1px solid #fca5a5; }

        /* Cards */
        .card {
            background: #fff;
            border: 1px solid #e5e3de;
            border-radius: 10px;
            padding: 1.25rem;
        }

        /* Stars */
        .stars { display: inline-flex; gap: 2px; }
        .star { font-size: 1.1rem; color: #d0cec8; cursor: pointer; }
        .star.filled, .star.active { color: #f59e0b; }
        .star:hover { color: #f59e0b; }

        /* Form */
        .form-group { margin-bottom: 1rem; }
        .form-group label {
            display: block;
            font-size: .85rem;
            font-weight: 500;
            margin-bottom: .35rem;
            color: #374151;
        }
        .form-control {
            width: 100%;
            padding: .5rem .75rem;
            border: 1px solid #d0cec8;
            border-radius: 6px;
            font-size: .9rem;
            background: #fff;
            transition: border-color .15s;
        }
        .form-control:focus { outline: none; border-color: #6c63ff; box-shadow: 0 0 0 3px rgba(108,99,255,.12); }
        textarea.form-control { min-height: 100px; resize: vertical; }
        .field-error { font-size: .8rem; color: #dc3545; margin-top: .25rem; }
        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; }

        /* Album grid */
        .album-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(220px, 1fr)); gap: 1.25rem; }
        .album-card {
            background: #fff;
            border: 1px solid #e5e3de;
            border-radius: 10px;
            overflow: hidden;
            text-decoration: none;
            color: inherit;
            transition: box-shadow .2s, transform .2s;
            display: flex;
            flex-direction: column;
        }
        .album-card:hover { box-shadow: 0 4px 16px rgba(0,0,0,.08); transform: translateY(-2px); }
        .album-cover {
            width: 100%; aspect-ratio: 1;
            background: linear-gradient(135deg, #e0e7ff, #c7d2fe);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 3rem;
        }
        .album-info { padding: .9rem; flex: 1; }
        .album-title { font-weight: 600; font-size: .95rem; margin-bottom: .15rem; }
        .album-artist { font-size: .8rem; color: #666; margin-bottom: .4rem; }
        .album-meta { display: flex; justify-content: space-between; align-items: center; font-size: .8rem; color: #888; }

        /* Search bar */
        .search-bar {
            display: flex;
            gap: .5rem;
            margin-bottom: 1.5rem;
        }
        .search-bar input { flex: 1; }

        /* Song list */
        .song-list { list-style: none; }
        .song-list li {
            display: grid;
            grid-template-columns: 28px 1fr auto;
            gap: .5rem;
            padding: .5rem 0;
            border-bottom: 1px solid #f0eeea;
            align-items: center;
            font-size: .9rem;
        }
        .song-list li:last-child { border-bottom: none; }
        .song-num { color: #999; font-size: .8rem; }
        .song-dur { color: #999; font-size: .8rem; }

        /* Section heading */
        h1 { font-size: 1.6rem; font-weight: 700; margin-bottom: 1.25rem; }
        h2 { font-size: 1.2rem; font-weight: 600; margin-bottom: 1rem; }

        /* Pagination */
        .pagination { display: flex; gap: .5rem; margin-top: 2rem; }
        .pagination a, .pagination span {
            padding: .4rem .75rem;
            border: 1px solid #e5e3de;
            border-radius: 6px;
            text-decoration: none;
            font-size: .85rem;
            color: #555;
        }
        .pagination .active span { background: #6c63ff; color: #fff; border-color: #6c63ff; }

        /* Badge */
        .badge {
            display: inline-block;
            padding: .15rem .5rem;
            border-radius: 4px;
            font-size: .75rem;
            font-weight: 500;
        }
        .badge-admin { background: #ede9fe; color: #5b21b6; }
        .badge-user  { background: #e0f2fe; color: #075985; }

        @media (max-width: 640px) {
            .form-row { grid-template-columns: 1fr; }
            nav .nav-links { display: none; }
        }
    </style>
</head>
<body>

<nav>
    <a href="{{ route('albums.index') }}" class="brand">♪ <span>Mūzikas</span>katalogs</a>
    <div class="nav-links">
        <a href="{{ route('albums.index') }}">Albumi</a>
        @auth
            @if(auth()->user()->isAdmin())
                <a href="{{ route('admin.users.index') }}">Lietotāji</a>
            @endif
        @endauth
    </div>
    <div class="nav-actions">
        @auth
            <span class="nav-user">{{ auth()->user()->name }}</span>
            <a href="{{ route('albums.create') }}" class="btn btn-primary btn-sm">+ Albums</a>
            <form action="{{ route('logout') }}" method="POST" style="display:inline">
                @csrf
                <button type="submit" class="btn btn-outline btn-sm">Iziet</button>
            </form>
        @else
            <a href="{{ route('login') }}" class="btn btn-outline btn-sm">Pieslēgties</a>
            <a href="{{ route('register') }}" class="btn btn-primary btn-sm">Reģistrēties</a>
        @endauth
    </div>
</nav>

<div class="container">
    @if(session('success'))
        <div class="flash flash-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="flash flash-error">{{ session('error') }}</div>
    @endif

    @yield('content')
</div>

</body>
</html>