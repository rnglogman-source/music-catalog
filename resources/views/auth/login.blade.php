@extends('layouts.app')

@section('title', 'Pieslēgties')

@section('content')
<div style="max-width:420px; margin:3rem auto;">
    <h1 style="text-align:center; margin-bottom:1.5rem;">Pieslēgties</h1>

    <div class="card">
        <form action="{{ route('login') }}" method="POST">
            @csrf

            <div class="form-group">
                <label>E-pasts</label>
                <input type="email" name="email" class="form-control"
                       value="{{ old('email') }}" placeholder="tavs@epasts.lv" autofocus>
                @error('email')<div class="field-error">{{ $message }}</div>@enderror
            </div>

            <div class="form-group">
                <label>Parole</label>
                <input type="password" name="password" class="form-control" placeholder="••••••••">
                @error('password')<div class="field-error">{{ $message }}</div>@enderror
            </div>

            <div style="display:flex; align-items:center; gap:.5rem; margin-bottom:1rem;">
                <input type="checkbox" name="remember" id="remember">
                <label for="remember" style="font-size:.85rem; color:#555; margin:0;">Atcerēties mani</label>
            </div>

            <button type="submit" class="btn btn-primary" style="width:100%;">Pieslēgties</button>
        </form>

        <p style="text-align:center; margin-top:1rem; font-size:.875rem; color:#666;">
            Nav konta? <a href="{{ route('register') }}">Reģistrēties</a>
        </p>
    </div>
</div>
@endsection