<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $roles = ['Owner', 'Finance', 'Gudang', 'Kasir', 'Pelanggan'];
        foreach ($roles as $roleName) {
            Role::firstOrCreate(['name' => $roleName]);
        }

        // Hash sekali saja biar seeder ringan & cepat
        $password = Hash::make('password123');

        $users = [
            [
                'name'     => 'H. Hendra Wijaya',
                'username' => 'hendra_owner',
                'email'    => 'owner@tokcer.test',
                'roles'    => ['Owner', 'Finance'], // Owner merangkap Keuangan
            ],
            [
                'name'     => 'Rina Sari',
                'username' => 'rina_kasir',
                'email'    => 'kasir@tokcer.test',
                'roles'    => ['Kasir'],
            ],
            [
                'name'     => 'Deden Kurniawan',
                'username' => 'deden_gudang',
                'email'    => 'gudang@tokcer.test',
                'roles'    => ['Gudang'],
            ],
            [
                'name'     => 'Siti Rahmawati',
                'username' => 'siti_finance',
                'email'    => 'finance@tokcer.test',
                'roles'    => ['Finance'],
            ],
            [
                'name'     => 'Fajar Pratama',
                'username' => 'fajar_admin',
                'email'    => 'admin@tokcer.test',
                'roles'    => ['Kasir', 'Gudang'], // Contoh staf merangkap 2 kerjaan
            ],
            [
                'name'     => 'Warung Mang Ujang',
                'username' => 'mang_ujang',
                'email'    => 'ujang@warung.test',
                'roles'    => ['Pelanggan'],
            ],
            [
                'name'     => 'Kios Bu Yanti',
                'username' => 'bu_yanti',
                'email'    => 'yanti@kios.test',
                'roles'    => ['Pelanggan'],
            ],
        ];

        foreach ($users as $data) {
            $rolesToAssign = $data['roles'];
            unset($data['roles']);

            $user = User::updateOrCreate(
                ['email' => $data['email']],
                array_merge($data, [
                    'password'    => $password,
                    'status_akun' => 'aktif',
                ])
            );

            $user->syncRoles($rolesToAssign);
        }
    }
}
