<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

// Données de TEST uniquement. Lancer : php artisan db:seed --class=ListingSeeder
class ListingSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        // Établissements d'abord
        $this->call(EstablishmentSeeder::class);

        // Propriétaire de test (owner@sakan.test / password)
        DB::table('users')->updateOrInsert(
            ['email' => 'owner@sakan.test'],
            [
                'name'       => 'Propriétaire Test',
                'password'   => Hash::make('password'),
                'role'       => 'owner',
                'phone'      => '0600000000',
                'created_at' => $now,
                'updated_at' => $now,
            ]
        );
        $ownerId = DB::table('users')->where('email', 'owner@sakan.test')->value('id');

        $rows = [
            ['Chambre calme près de l\'école',     'chambre',     800,  'Sidi Bennour', 'Centre',        12, 1],
            ['Studio meublé tout confort',          'studio',      1500, 'Sidi Bennour', 'Hay Salam',     25, 1],
            ['Appartement 2 chambres étudiants',    'appartement', 2400, 'Sidi Bennour', 'Hay Nahda',     60, 3],
            ['Chambre en colocation',               'colocation',  600,  'Sidi Bennour', 'Centre',        10, 1],
            ['Studio proche de la faculté',         'studio',      1700, 'El Jadida',    'Hay Hassani',   28, 1],
            ['Chambre lumineuse avec balcon',       'chambre',     900,  'El Jadida',    'Centre-ville',  14, 1],
            ['Appartement 3 pièces à partager',     'appartement', 3000, 'El Jadida',    'Route d\'Azemmour', 75, 3],
            ['Colocation étudiantes',               'colocation',  700,  'El Jadida',    'Hay Hassani',   11, 1],
            ['Studio près de la fac des sciences',  'studio',      2200, 'Casablanca',   'Aïn Chock',     30, 1],
            ['Chambre étudiant à Agdal',            'chambre',     1500, 'Rabat',        'Agdal',         13, 1],
            ['Colocation à Guéliz',                 'colocation',  1100, 'Marrakech',    'Guéliz',        12, 1],
        ];

        foreach ($rows as $i => [$title, $type, $price, $city, $hood, $surface, $rooms]) {
            // Établissement de la même ville
            $estId = DB::table('establishments')->where('city', $city)->inRandomOrder()->value('id')
                  ?? DB::table('establishments')->value('id');

            DB::table('listings')->updateOrInsert(
                ['title' => $title],
                [
                    'user_id'          => $ownerId,
                    'establishment_id' => $estId,
                    'description'      => 'Logement de test pour étudiants.',
                    'type'             => $type,
                    'price'            => $price,
                    'city'             => $city,
                    'neighborhood'     => $hood,
                    'address'          => $hood . ', ' . $city,
                    'surface'          => $surface,
                    'rooms'            => $rooms,
                    'is_available'     => true,
                    'status'           => 'approved',
                    'created_at'       => $now->copy()->subDays($i),
                    'updated_at'       => $now,
                ]
            );
        }
    }
}
