<?php

namespace App\Http\Controllers;

use App\Models\Album;
use App\Models\Rating;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RatingController extends Controller
{
    /**
     * Saglabā vai atjaunina vērtējumu.
     * Katrs lietotājs var vērtēt katru albumu tikai vienreiz (upsert).
     */
    public function store(Request $request, Album $album)
    {
        if (!Auth::check()) {
            return redirect()->route('login')
                ->with('error', 'Lai vērtētu albumus, lūdzu pieslēdzies.');
        }

        $request->validate([
            'value' => 'required|integer|min:1|max:5',
        ]);

        Rating::updateOrCreate(
            ['album_id' => $album->id, 'user_id' => Auth::id()],
            ['value' => $request->input('value')]
        );

        return back()->with('success', 'Vērtējums saglabāts!');
    }

    /**
     * Dzēš lietotāja vērtējumu albumam.
     */
    public function destroy(Album $album)
    {
        if (!Auth::check()) {
            abort(403);
        }

        Rating::where('album_id', $album->id)
            ->where('user_id', Auth::id())
            ->delete();

        return back()->with('success', 'Vērtējums noņemts.');
    }
}