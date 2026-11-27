<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EstablishmentSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        $data = [
            'Sidi Bennour' => ['EST Sidi Bennour'],
            'El Jadida'    => ['ENSA El Jadida', 'ENCG El Jadida', 'Faculté des Sciences El Jadida', 'FLSH El Jadida', 'FSJES El Jadida'],
            'Casablanca'   => ['Faculté des Sciences Aïn Chock', 'Faculté des Sciences Ben M\'Sick', 'ENSAM Casablanca', 'EST Casablanca', 'ENCG Casablanca'],
            'Mohammedia'   => ['FST Mohammedia'],
            'Settat'       => ['FST Settat', 'ENCG Settat', 'FSJES Settat'],
            'Rabat'        => ['Faculté des Sciences Rabat', 'ENSIAS Rabat', 'INPT Rabat', 'EMI Rabat'],
            'Kénitra'      => ['ENSA Kénitra', 'Faculté des Sciences Kénitra'],
            'Marrakech'    => ['ENSA Marrakech', 'FST Marrakech', 'Faculté des Sciences Semlalia', 'Faculté de Médecine Marrakech'],
            'Fès'          => ['ENSA Fès', 'FST Fès', 'EST Fès', 'Faculté des Sciences Dhar El Mahraz'],
            'Meknès'       => ['ENSAM Meknès', 'Faculté des Sciences Meknès'],
            'Tanger'       => ['ENSA Tanger', 'FST Tanger', 'ENCG Tanger'],
            'Tétouan'      => ['ENSA Tétouan', 'Faculté des Sciences Tétouan'],
            'Oujda'        => ['ENSA Oujda', 'Faculté des Sciences Oujda'],
            'Agadir'       => ['ENSA Agadir', 'Faculté des Sciences Agadir', 'ENCG Agadir'],
            'Béni Mellal'  => ['FST Béni Mellal', 'ENSA Khouribga'],
            'Safi'         => ['ENSA Safi', 'EST Safi'],
        ];

        foreach ($data as $city => $names) {
            foreach ($names as $name) {
                $isFaculty = str_starts_with($name, 'Faculté') || str_starts_with($name, 'FST')
                          || str_starts_with($name, 'FLSH') || str_starts_with($name, 'FSJES');

                DB::table('establishments')->updateOrInsert(
                    ['name' => $name],
                    [
                        'city'       => $city,
                        'address'    => $city,
                        'type'       => $isFaculty ? 'Faculté' : 'École',
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]
                );
            }
        }
    }
}
