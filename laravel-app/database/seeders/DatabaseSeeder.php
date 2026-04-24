<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Photo;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'email'    => 'admin@test.ro',
            'password' => Hash::make('admin123'),
            'rol'      => 'admin',
        ]);

        User::factory(2)->admin()->create();

        User::factory(3)->create();

        $poze = [
            [
                'file'        => 'poza1.jpeg',
                'title'       => 'Bun venit la UAIC',
                'description' => 'Voluntariat in cadrul Asociatiei Studentilor Matematicieni Iasi',
            ],
            [
                'file'        => 'poza2.jpeg',
                'title'       => 'FesdusiS',
                'description' => 'Parada FestudiS 2025',
            ],
            [
                'file'        => 'poza3.jpeg',
                'title'       => 'La cafea',
                'description' => 'Poza realizata in Cluj-Napoca in timpul festivalului Untold',
            ],
        ];

        foreach ($poze as $poza) {
            $path = public_path('poze/' . $poza['file']);
            $imageData = file_get_contents($path);
            $imageMime = 'image/jpeg';

            Photo::create([
                'title'       => $poza['title'],
                'description' => $poza['description'],
                'image_data'  => $imageData,
                'image_mime'  => $imageMime,
            ]);
        }
    }
}