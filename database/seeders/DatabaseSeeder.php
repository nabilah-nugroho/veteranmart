<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $accounts = [
            [
                'name' => 'Admin VeteranMart',
                'email' => 'admin@upnvj.ac.id',
                'role' => 'admin',
            ],
            [
                'name' => 'Mahasiswa Buyer',
                'email' => '2510514020@mahasiswa.upnvj.ac.id',
                'nim' => '2510514020',
                'role' => 'mahasiswa',
            ],
            [
                'name' => 'Mahasiswa Seller',
                'email' => '2510514021@mahasiswa.upnvj.ac.id',
                'nim' => '2510514021',
                'role' => 'mahasiswa',
            ],
            [
                'name' => 'Mahasiswa Kedua',
                'email' => '2510514022@mahasiswa.upnvj.ac.id',
                'nim' => '2510514022',
                'role' => 'mahasiswa',
            ],
            [
                'name' => 'Dosen Demo',
                'email' => 'dosen@upnvj.ac.id',
                'role' => 'dosen',
            ],
        ];

        foreach ($accounts as $account) {
            $user = User::updateOrCreate(
                ['email' => $account['email']],
                [
                    'name' => $account['name'],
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
    }
}
