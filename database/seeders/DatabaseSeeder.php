<?php

namespace Database\Seeders;

use App\Models\Album;
use App\Models\Rating;
use App\Models\Song;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::create([
            'name'     => 'Administrators',
            'email'    => 'admin@example.com',
            'password' => Hash::make('password'),
            'role'     => 'admin',
        ]);

        $user = User::create([
            'name'     => 'Jānis Bērziņš',
            'email'    => 'user@example.com',
            'password' => Hash::make('password'),
            'role'     => 'user',
        ]);

        // --- The Beatles — Abbey Road (1969) ---
        $beatles = Album::create([
            'title'        => 'Abbey Road',
            'artist'       => 'The Beatles',
            'description'  => 'The Beatles devītais studijas albums, izdots 1969. gadā. Viens no visu laiku labākajiem albumiem.',
            'release_year' => 1969,
            'user_id'      => $admin->id,
        ]);
        foreach ([
            [1,  'Come Together',                    259],
            [2,  'Something',                        182],
            [3,  "Maxwell's Silver Hammer",          207],
            [4,  'Oh! Darling',                      206],
            [5,  "Octopus's Garden",                 170],
            [6,  'I Want You (She\'s So Heavy)',     467],
            [7,  'Here Comes the Sun',               185],
            [8,  'Because',                          165],
            [9,  'You Never Give Me Your Money',     242],
            [10, 'Sun King',                         146],
            [11, 'Mean Mr. Mustard',                  66],
            [12, 'Polythene Pam',                     72],
            [13, 'She Came In Through the Bathroom Window', 117],
            [14, 'Golden Slumbers',                  91],
            [15, 'Carry That Weight',                97],
            [16, 'The End',                         141],
            [17, 'Her Majesty',                      23],
        ] as [$track, $title, $dur]) {
            $beatles->songs()->create(['track_number' => $track, 'title' => $title, 'duration_seconds' => $dur]);
        }

        // --- Michael Jackson — Thriller (1982) ---
        $thriller = Album::create([
            'title'        => 'Thriller',
            'artist'       => 'Michael Jackson',
            'description'  => 'Vislabāk pārdotais albums vēsturē ar vairāk nekā 70 miljoniem pārdoto eksemplāru. Izdots 1982. gadā.',
            'release_year' => 1982,
            'user_id'      => $admin->id,
        ]);
        foreach ([
            [1, "Wanna Be Startin' Somethin'", 363],
            [2, 'Baby Be Mine',                252],
            [3, 'The Girl Is Mine',            222],
            [4, 'Thriller',                    358],
            [5, 'Beat It',                     258],
            [6, 'Billie Jean',                 294],
            [7, 'Human Nature',                264],
            [8, 'P.Y.T. (Pretty Young Thing)', 239],
            [9, 'The Lady in My Life',         300],
        ] as [$track, $title, $dur]) {
            $thriller->songs()->create(['track_number' => $track, 'title' => $title, 'duration_seconds' => $dur]);
        }

        // --- AC/DC — Back in Black (1980) ---
        $acdc = Album::create([
            'title'        => 'Back in Black',
            'artist'       => 'AC/DC',
            'description'  => 'Viens no vislabāk pārdotajiem rokmūzikas albumiem vēsturē. Pirmais albums ar vokālistu Brianu Džonsonu.',
            'release_year' => 1980,
            'user_id'      => $user->id,
        ]);
        foreach ([
            [1,  'Hells Bells',                          312],
            [2,  'Shoot to Thrill',                      317],
            [3,  'What Do You Do for Money Honey',       212],
            [4,  "Given the Dog a Bone",                 213],
            [5,  'Let Me Put My Love into You',          236],
            [6,  'Back in Black',                        255],
            [7,  "You Shook Me All Night Long",          210],
            [8,  'Have a Drink on Me',                   229],
            [9,  'Shake a Leg',                          228],
            [10, "Rock and Roll Ain't Noise Pollution",  254],
        ] as [$track, $title, $dur]) {
            $acdc->songs()->create(['track_number' => $track, 'title' => $title, 'duration_seconds' => $dur]);
        }

        // Vērtējumi
        Rating::create(['value' => 5, 'album_id' => $beatles->id,  'user_id' => $admin->id]);
        Rating::create(['value' => 4, 'album_id' => $beatles->id,  'user_id' => $user->id]);
        Rating::create(['value' => 5, 'album_id' => $thriller->id, 'user_id' => $admin->id]);
        Rating::create(['value' => 5, 'album_id' => $thriller->id, 'user_id' => $user->id]);
        Rating::create(['value' => 4, 'album_id' => $acdc->id,     'user_id' => $admin->id]);
    }
}