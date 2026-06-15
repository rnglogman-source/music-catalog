@extends('layouts.app')

@section('title', 'Albumu katalogs')

@section('content')
<h1>Mūzikas albumi</h1>

<form class="search-bar" method="GET" action="{{ route('albums.index') }}">
    <input type="text" name="search" class="form-control"
        placeholder="Meklēt pēc nosaukuma vai izpildītāja..."
        value="{{ request('search') }}">
    <button type="submit" class="btn btn-primary">Meklēt</button>
    @if(request('search'))
        <a href="{{ route('albums.index') }}" class="btn btn-outline">Notīrīt</a>
    @endif
</form>

@if($albums->isEmpty())
    <p style="color:#888; text-align:center; margin-top:3rem;">
        @if(request('search'))
            Nav atrasts neviens albums pēc "{{ request('search') }}"
        @else
            Vēl nav pievienots neviens albums.
        @endif
    </p>
@else
    <div class="album-grid">
        @foreach($albums as $album)
            <a href="{{ route('albums.show', $album) }}" class="album-card">
                <div class="album-cover">
                    @if($album->cover_image)
                        <img src="{{ Storage::url($album->cover_image) }}" alt="{{ $album->title }}"
                             style="width:100%; height:100%; object-fit:cover;">
                    @else
                        🎵
                    @endif
                </div>
                <div class="album-info">
                    <div class="album-title">{{ $album->title }}</div>
                    <div class="album-artist">{{ $album->artist }}</div>
                    <div class="album-meta">
                        <span>{{ $album->songs_count }} dziesmas</span>
                        <span>⭐ {{ $album->averageRating() ?: '—' }}</span>
                    </div>
                </div>
            </a>
        @endforeach
    </div>

    <div class="pagination">
        {{ $albums->links() }}
    </div>
@endif
@endsection
