@extends('layouts.app')

@section('title', 'Rediģēt — ' . $album->title)

@section('content')
<div style="max-width:680px;">
    <a href="{{ route('albums.show', $album) }}" style="font-size:.85rem; color:#888; text-decoration:none;">← Atpakaļ uz albumu</a>
    <h1 style="margin-top:.25rem;">Rediģēt albumu</h1>

    <form action="{{ route('albums.update', $album) }}" method="POST" enctype="multipart/form-data">
        @csrf @method('PUT')

        <div class="card" style="margin-bottom:1rem;">
            <h2>Pamatinformācija</h2>

            <div class="form-row">
                <div class="form-group">
                    <label>Nosaukums *</label>
                    <input type="text" name="title" class="form-control" value="{{ old('title', $album->title) }}">
                    @error('title')<div class="field-error">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label>Izpildītājs *</label>
                    <input type="text" name="artist" class="form-control" value="{{ old('artist', $album->artist) }}">
                    @error('artist')<div class="field-error">{{ $message }}</div>@enderror
                </div>
            </div>

            <div class="form-group">
                <label>Izdošanas gads</label>
                <input type="number" name="release_year" class="form-control"
                       value="{{ old('release_year', $album->release_year) }}"
                       min="1900" max="{{ date('Y') }}" style="max-width:150px;">
                @error('release_year')<div class="field-error">{{ $message }}</div>@enderror
            </div>

            <div class="form-group">
                <label>Vāka attēls</label>
                @if($album->cover_image)
                    <div style="margin-bottom:.75rem;">
                        <img src="{{ Storage::url($album->cover_image) }}" alt="Vāks"
                             style="width:100px; height:100px; object-fit:cover; border-radius:8px; border:1px solid #e5e3de;">
                        <p style="font-size:.8rem; color:#888; margin-top:.25rem;">Esošais attēls — augšupielādē jaunu, lai nomainītu</p>
                    </div>
                @endif
                <input type="file" name="cover_image" class="form-control" accept="image/*" onchange="previewImage(this)">
                <div id="cover-preview" style="margin-top:.75rem; display:none;">
                    <img id="preview-img" src="" alt="Priekšskatījums"
                         style="width:120px; height:120px; object-fit:cover; border-radius:8px; border:1px solid #e5e3de;">
                </div>
                @error('cover_image')<div class="field-error">{{ $message }}</div>@enderror
            </div>

            <div class="form-group">
                <label>Apraksts</label>
                <textarea name="description" class="form-control">{{ old('description', $album->description) }}</textarea>
                @error('description')<div class="field-error">{{ $message }}</div>@enderror
            </div>
        </div>

        <div class="card" style="margin-bottom:1.5rem;">
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:1rem;">
                <h2 style="margin:0;">Dziesmas</h2>
                <button type="button" class="btn btn-outline btn-sm" onclick="addSong()">+ Pievienot dziesmu</button>
            </div>

            <div style="display:grid; grid-template-columns:40px 1fr 100px 36px; gap:.5rem; margin-bottom:.35rem; padding:0 .1rem;">
                <span style="font-size:.75rem; color:#aaa;">#</span>
                <span style="font-size:.75rem; color:#aaa;">Nosaukums</span>
                <span style="font-size:.75rem; color:#aaa;">Ilgums (s)</span>
                <span></span>
            </div>

            <div id="songs-list">
                @foreach($album->songs as $i => $song)
                    <div class="song-row" style="display:grid; grid-template-columns:40px 1fr 100px 36px; gap:.5rem; margin-bottom:.5rem; align-items:center;">
                        <input type="number" name="songs[{{ $i }}][track_number]" class="form-control" value="{{ $song->track_number }}">
                        <input type="text" name="songs[{{ $i }}][title]" class="form-control" value="{{ $song->title }}">
                        <input type="number" name="songs[{{ $i }}][duration_seconds]" class="form-control" value="{{ $song->duration_seconds }}">
                        <button type="button" class="btn btn-danger btn-sm" onclick="this.closest('.song-row').remove()">✕</button>
                    </div>
                @endforeach
            </div>
        </div>

        <div style="display:flex; gap:.75rem;">
            <button type="submit" class="btn btn-primary">Saglabāt izmaiņas</button>
            <a href="{{ route('albums.show', $album) }}" class="btn btn-outline">Atcelt</a>
        </div>
    </form>
</div>

<script>
    let songIndex = {{ $album->songs->count() }};

    function addSong() {
        const i = songIndex++;
        const row = document.createElement('div');
        row.className = 'song-row';
        row.style = 'display:grid; grid-template-columns:40px 1fr 100px 36px; gap:.5rem; margin-bottom:.5rem; align-items:center;';
        row.innerHTML = `
            <input type="number" name="songs[${i}][track_number]" class="form-control" placeholder="#" value="${i+1}">
            <input type="text" name="songs[${i}][title]" class="form-control" placeholder="Dziesmas nosaukums">
            <input type="number" name="songs[${i}][duration_seconds]" class="form-control" placeholder="piem. 214">
            <button type="button" class="btn btn-danger btn-sm" onclick="this.closest('.song-row').remove()">✕</button>
        `;
        document.getElementById('songs-list').appendChild(row);
    }

    function previewImage(input) {
        const preview = document.getElementById('cover-preview');
        const img = document.getElementById('preview-img');
        if (input.files && input.files[0]) {
            img.src = URL.createObjectURL(input.files[0]);
            preview.style.display = 'block';
        }
    }
</script>
@endsection