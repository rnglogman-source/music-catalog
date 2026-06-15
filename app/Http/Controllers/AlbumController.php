<?php

namespace App\Http\Controllers;

use App\Models\Album;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class AlbumController extends Controller
{
    use AuthorizesRequests;

    public function index(Request $request)
    {
        $query = Album::with(['ratings', 'user'])->withCount('songs');

        if ($search = $request->input('search')) {
            $query->search($search);
        }

        $albums = $query->latest()->paginate(12)->withQueryString();
        return view('albums.index', compact('albums'));
    }

    public function show(Album $album)
    {
        $album->load(['songs', 'ratings', 'user']);
        $userRating = $album->userRating(Auth::user());
        return view('albums.show', compact('album', 'userRating'));
    }

    public function create()
    {
        $this->requireAuth();
        return view('albums.create');
    }

    public function store(Request $request)
    {
        $this->requireAuth();

        $data = $request->validate([
            'title'        => 'required|string|max:255',
            'artist'       => 'required|string|max:255',
            'description'  => 'nullable|string|max:2000',
            'release_year' => 'nullable|integer|min:1900|max:' . date('Y'),
            'cover_image'  => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'songs'        => 'nullable|array',
            'songs.*.title'            => 'required_with:songs|string|max:255',
            'songs.*.track_number'     => 'nullable|integer|min:1',
            'songs.*.duration_seconds' => 'nullable|integer|min:1|max:3600',
        ]);

        $coverPath = null;
        if ($request->hasFile('cover_image')) {
            $coverPath = $request->file('cover_image')->store('covers', 'public');
        }

        $album = Album::create([
            'title'        => $data['title'],
            'artist'       => $data['artist'],
            'description'  => $data['description'] ?? null,
            'release_year' => $data['release_year'] ?? null,
            'cover_image'  => $coverPath,
            'user_id'      => Auth::id(),
        ]);

        if (!empty($data['songs'])) {
            foreach ($data['songs'] as $i => $songData) {
                $album->songs()->create([
                    'title'            => $songData['title'],
                    'track_number'     => $songData['track_number'] ?? ($i + 1),
                    'duration_seconds' => $songData['duration_seconds'] ?? null,
                ]);
            }
        }

        return redirect()->route('albums.show', $album)->with('success', 'Albums pievienots!');
    }

    public function edit(Album $album)
    {
        $this->requireCanEdit($album);
        $album->load('songs');
        return view('albums.edit', compact('album'));
    }

    public function update(Request $request, Album $album)
    {
        $this->requireCanEdit($album);

        $data = $request->validate([
            'title'        => 'required|string|max:255',
            'artist'       => 'required|string|max:255',
            'description'  => 'nullable|string|max:2000',
            'release_year' => 'nullable|integer|min:1900|max:' . date('Y'),
            'cover_image'  => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'songs'        => 'nullable|array',
            'songs.*.title'            => 'required_with:songs|string|max:255',
            'songs.*.track_number'     => 'nullable|integer|min:1',
            'songs.*.duration_seconds' => 'nullable|integer|min:1|max:3600',
        ]);

        $coverPath = $album->cover_image;
        if ($request->hasFile('cover_image')) {
            // Dzēšam veco attēlu
            if ($coverPath) {
                Storage::disk('public')->delete($coverPath);
            }
            $coverPath = $request->file('cover_image')->store('covers', 'public');
        }

        $album->update([
            'title'        => $data['title'],
            'artist'       => $data['artist'],
            'description'  => $data['description'] ?? null,
            'release_year' => $data['release_year'] ?? null,
            'cover_image'  => $coverPath,
        ]);

        $album->songs()->delete();
        if (!empty($data['songs'])) {
            foreach ($data['songs'] as $i => $songData) {
                $album->songs()->create([
                    'title'            => $songData['title'],
                    'track_number'     => $songData['track_number'] ?? ($i + 1),
                    'duration_seconds' => $songData['duration_seconds'] ?? null,
                ]);
            }
        }

        return redirect()->route('albums.show', $album)->with('success', 'Albums atjaunināts!');
    }

    public function destroy(Album $album)
    {
        $this->requireCanEdit($album);
        if ($album->cover_image) {
            Storage::disk('public')->delete($album->cover_image);
        }
        $title = $album->title;
        $album->delete();
        return redirect()->route('albums.index')->with('success', "Albums \"{$title}\" dzēsts.");
    }

    private function requireAuth(): void
    {
        if (!Auth::check()) abort(403, 'Lūdzu, pieslēdzies.');
    }

    private function requireCanEdit(Album $album): void
    {
        $this->requireAuth();
        if (!Auth::user()->canEdit($album)) abort(403, 'Nav tiesību rediģēt šo albumu.');
    }
}