@extends('layouts.app')

@section('title', 'Lietotāju pārvaldība')

@section('content')
<h1>Lietotāju pārvaldība</h1>

<div class="card">
    <table style="width:100%; border-collapse:collapse; font-size:.9rem;">
        <thead>
            <tr style="border-bottom:2px solid #e5e3de; text-align:left;">
                <th style="padding:.6rem .75rem;">Vārds</th>
                <th style="padding:.6rem .75rem;">E-pasts</th>
                <th style="padding:.6rem .75rem;">Loma</th>
                <th style="padding:.6rem .75rem;">Albumi</th>
                <th style="padding:.6rem .75rem;">Vērtējumi</th>
                <th style="padding:.6rem .75rem;">Darbības</th>
            </tr>
        </thead>
        <tbody>
            @foreach($users as $user)
                <tr style="border-bottom:1px solid #f0eeea;">
                    <td style="padding:.6rem .75rem;">{{ $user->name }}</td>
                    <td style="padding:.6rem .75rem; color:#666;">{{ $user->email }}</td>
                    <td style="padding:.6rem .75rem;">
                        <span class="badge badge-{{ $user->role }}">{{ $user->role }}</span>
                    </td>
                    <td style="padding:.6rem .75rem;">{{ $user->albums_count }}</td>
                    <td style="padding:.6rem .75rem;">{{ $user->ratings_count }}</td>
                    <td style="padding:.6rem .75rem;">
                        @if($user->id !== auth()->id())
                            <form action="{{ route('admin.users.role', $user) }}" method="POST"
                                  style="display:inline-flex; gap:.4rem; align-items:center;">
                                @csrf @method('PUT')
                                <select name="role" class="form-control" style="padding:.25rem .5rem; width:auto; font-size:.8rem;">
                                    <option value="user" {{ $user->role === 'user' ? 'selected' : '' }}>user</option>
                                    <option value="admin" {{ $user->role === 'admin' ? 'selected' : '' }}>admin</option>
                                </select>
                                <button type="submit" class="btn btn-outline btn-sm">Saglabāt</button>
                            </form>

                            <form action="{{ route('admin.users.destroy', $user) }}" method="POST"
                                  style="display:inline;"
                                  onsubmit="return confirm('Dzēst lietotāju {{ $user->name }}?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">Dzēst</button>
                            </form>
                        @else
                            <span style="font-size:.8rem; color:#aaa;">Tu pats</span>
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="pagination" style="margin-top:1rem;">
        {{ $users->links() }}
    </div>
</div>
@endsection