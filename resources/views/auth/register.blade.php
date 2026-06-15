@extends('layouts.app')

@section('title', 'Reģistrēties')

@section('content')
<div style="max-width:420px; margin:3rem auto;">
    <h1 style="text-align:center; margin-bottom:1.5rem;">Reģistrēties</h1>

    <div class="card">
        <form action="{{ route('register') }}" method="POST">
            @csrf

            <div class="form-group">
                <label>Vārds</label>
                <input type="text" name="name" class="form-control"
                       value="{{ old('name') }}" placeholder="Tavs vārds" autofocus>
                @error('name')<div class="field-error">{{ $message }}</div>@enderror
            </div>

            <div class="form-group">
                <label>E-pasts</label>
                <input type="email" name="email" class="form-control"
                       value="{{ old('email') }}" placeholder="tavs@epasts.lv">
                @error('email')<div class="field-error">{{ $message }}</div>@enderror
            </div>

            <div class="form-group">
                <label>Parole</label>
                <input type="password" name="password" class="form-control" placeholder="Vismaz 8 simboli">
                @error('password')<div class="field-error">{{ $message }}</div>@enderror
            </div>

            <div class="form-group">
                <label>Apstiprini paroli</label>
                <input type="password" name="password_confirmation" class="form-control" placeholder="••••••••">
            </div>

            <button type="submit" class="btn btn-primary" style="width:100%;">Reģistrēties</button>
        </form>

        <p style="text-align:center; margin-top:1rem; font-size:.875rem; color:#666;">
            Jau ir konts? <a href="{{ route('login') }}">Pieslēgties</a>
        </p>
    </div>
</div>
@endsection