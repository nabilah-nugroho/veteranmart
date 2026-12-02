<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MeetingPointSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $points = [
            ['name' => 'Kantin Gedung Rektorat', 'description' => 'Area meja tengah dekat pintu masuk kantin.', 'is_active' => true],
            ['name' => 'Perpustakaan Pusat Lt. 1', 'description' => 'Lobby depan loker penitipan tas.', 'is_active' => true],
            ['name' => 'Gazebo FIK / Fakultas Ilmu Komputer', 'description' => 'Gazebo utama depan gedung FIK.', 'is_active' => true],
            ['name' => 'Gerbang Utama Pondok Labu', 'description' => 'Pos satpam gerbang utama.', 'is_active' => true],
        ];

        foreach ($points as $point) {
            \App\Models\MeetingPoint::firstOrCreate(['name' => $point['name']], $point);
        }
    }
}
