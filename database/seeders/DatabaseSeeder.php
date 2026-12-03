<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $accounts = [
            ['name' => 'Admin VeteranMart', 'email' => 'admin@upnvj.ac.id', 'phone' => '081234567890', 'role' => 'admin'],
            ['name' => 'Mahasiswa Buyer', 'email' => '2510514020@mahasiswa.upnvj.ac.id', 'phone' => '081234567891', 'nim' => '2510514020', 'role' => 'mahasiswa'],
            ['name' => 'Mahasiswa Seller', 'email' => '2510514021@mahasiswa.upnvj.ac.id', 'phone' => '081234567892', 'nim' => '2510514021', 'role' => 'mahasiswa'],
            ['name' => 'Mahasiswa Kedua', 'email' => '2510514022@mahasiswa.upnvj.ac.id', 'phone' => '081234567893', 'nim' => '2510514022', 'role' => 'mahasiswa'],
            ['name' => 'Dosen Demo', 'email' => 'dosen@upnvj.ac.id', 'phone' => '081234567894', 'role' => 'dosen'],
        ];

        foreach ($accounts as $account) {
            $user = User::updateOrCreate(
                ['email' => $account['email']],
                [
                    'name' => $account['name'],
                    'phone' => $account['phone'],
                    'nim' => $account['nim'] ?? null,
                    'faculty' => 'Fakultas Demo',
                    'study_program' => 'Program Studi Demo',
                    'password' => 'password',
                    'role' => $account['role'],
                    'status' => 'active',
                ],
            );

            $user->forceFill([
                'email_verified_at' => now(),
                'status' => 'active',
            ])->save();
        }

        $this->call([
            CategorySeeder::class,
            ProductSeeder::class,
            MeetingPointSeeder::class,
        ]);
    }
}
