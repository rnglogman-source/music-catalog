@extends('layouts.app')

@section('title', $album->title . ' — ' . $album->artist)

@section('content')
<div style="display:flex; justify-content:space-between; align-items:flex-start; flex-wrap:wrap; gap:1rem; margin-bottom:1.5rem;">
    <div style="display:flex; gap:1.25rem; align-items:flex-start;">
        {{-- Vāka attēls --}}
        <div style="width:130px; height:130px; flex-shrink:0; border-radius:10px; overflow:hidden; border:1px solid #e5e3de; background:linear-gradient(135deg,#e0e7ff,#c7d2fe); display:flex; align-items:center; justify-content:center; font-size:3rem;">
            @if($album->cover_image)
                <img src="{{ Storage::url($album->cover_image) }}" alt="{{ $album->title }}"
                     style="width:100%; height:100%; object-fit:cover;">
            @else
                🎵
            @endif
        </div>
        <div>
            <a href="{{ route('albums.index') }}" style="font-size:.85rem; color:#888; text-decoration:none;">← Atpakaļ</a>
            <h1 style="margin-top:.15rem; margin-bottom:.1rem;">{{ $album->title }}</h1>
            <p style="color:#666; font-size:1rem;">{{ $album->artist }}
                @if($album->release_year)
                    <span style="color:#aaa;">· {{ $album->release_year }}</span>
                @endif
            </p>
        </div>
    </div>

    @auth
        @if(auth()->user()->canEdit($album))
            <div style="display:flex; gap:.5rem;">
                <a href="{{ route('albums.edit', $album) }}" class="btn btn-outline btn-sm">Rediģēt</a>
                <form action="{{ route('albums.destroy', $album) }}" method="POST"
                      onsubmit="return confirm('Dzēst šo albumu?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm">Dzēst</button>
                </form>
            </div>
        @endif
    @endauth
</div>

<div style="display:grid; grid-template-columns:2fr 1fr; gap:2rem; align-items:start;">

    <div>
        @if($album->description)
            <div class="card" style="margin-bottom:1.25rem;">
                <h2>Par albumu</h2>
                <p style="color:#444; font-size:.95rem;">{{ $album->description }}</p>
            </div>
        @endif

        <div class="card">
            <h2>Dziesmu saraksts <span style="font-weight:400; font-size:.9rem; color:#888;">({{ $album->songs->count() }})</span></h2>
            @if($album->songs->isEmpty())
                <p style="color:#888; font-size:.9rem;">Nav pievienotu dziesmu.</p>
            @else
                <ul class="song-list">
                    @foreach($album->songs as $song)
                        <li>
                            <span class="song-num">{{ $song->track_number ?? $loop->iteration }}</span>
                            <span>{{ $song->title }}</span>
                            <span class="song-dur">{{ $song->formattedDuration() }}</span>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
    </div>

    <div>
        <div class="card" style="margin-bottom:1rem;">
            <h2>Vērtējums</h2>
            <div style="font-size:2rem; font-weight:700; color:#f59e0b; margin-bottom:.25rem;">
                {{ $album->averageRating() ?: '—' }}
                <span style="font-size:1rem; color:#aaa;">/ 5</span>
            </div>
            <p style="font-size:.8rem; color:#888; margin-bottom:1rem;">{{ $album->ratings->count() }} vērtējumi</p>

            @auth
                <form action="{{ route('ratings.store', $album) }}" method="POST">
                    @csrf
                    <p style="font-size:.85rem; font-weight:500; margin-bottom:.5rem;">Tavs vērtējums:</p>
                    <div class="stars" id="star-rating">
                        @for($i = 1; $i <= 5; $i++)
                            <label>
                                <input type="radio" name="value" value="{{ $i }}" style="display:none"
                                       {{ $userRating == $i ? 'checked' : '' }}>
                                <span class="star {{ $userRating >= $i ? 'filled' : '' }}" data-value="{{ $i }}">★</span>
                            </label>
                        @endfor
                    </div>
                    <button type="submit" class="btn btn-primary btn-sm" style="margin-top:.75rem; width:100%;">
                        {{ $userRating ? 'Mainīt vērtējumu' : 'Novērtēt' }}
                    </button>
                </form>
                @if($userRating)
                    <form action="{{ route('ratings.destroy', $album) }}" method="POST" style="margin-top:.5rem;">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-outline btn-sm" style="width:100%;">Noņemt vērtējumu</button>
                    </form>
                @endif
            @else
                <p style="font-size:.85rem; color:#888;"><a href="{{ route('login') }}">Pieslēdzies</a>, lai novērtētu.</p>
            @endauth
        </div>

        <div class="card">
            <p style="font-size:.8rem; color:#888;">Pievienoja</p>
            <p style="font-size:.9rem;">{{ $album->user->name }}</p>
        </div>
    </div>
</div>

<script>
    const stars = document.querySelectorAll('.star');
    stars.forEach((star, i) => {
        star.addEventListener('mouseenter', () => stars.forEach((s, j) => s.classList.toggle('active', j <= i)));
        star.addEventListener('mouseleave', () => stars.forEach(s => s.classList.remove('active')));
        star.addEventListener('click', () => {
            star.closest('label').querySelector('input[type=radio]').checked = true;
            stars.forEach((s, j) => s.classList.toggle('filled', j <= i));
        });
    });
</script>
@endsection