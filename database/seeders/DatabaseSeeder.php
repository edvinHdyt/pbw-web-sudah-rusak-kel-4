<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Roles;
use App\Models\UserRoles;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    // use WithoutModelEvents;

    public function run(): void
    {

        $this->call([
            RoleSeeder::class,
            ServiceSeeder::class,
            OrderSeeder::class,
            CategorySeeder::class,
            MerkSeeder::class,
            DeviceSeeder::class,
            PriceConsultationSeeder::class,
            StatusConfirmationSeeder::class,
            StatusPaymentSeeder::class,
            CardOrderSeeder::class,
        ]);


        // Create test user if not exists
        if (!User::where('email', 'suadmin@gmail.com')->exists()) {
            $user = User::create([
                'nama' => 'John Su',
                'email' => 'suadmin@gmail.com',
                'password' => Hash::make('password'),
                'no_telpon' => '081234567890',
                'alamat' => 'Bekasi',
                'email_verified_at' => Date::now(),
                'is_accepted' => true
            ]);

            // Assign admin role to test user
            $adminRole = Roles::where('nama_role', 'Super Admin')->first();
            if ($adminRole) {
                UserRoles::create([
                    'id_user' => $user->id_user,
                    'id_role' => $adminRole->id_roles,
                ]);
            }
        }

        if (!User::where('email', 'admin@gmail.com')->exists()) {
            $user = User::create([
                'nama' => 'Jane Min',
                'email' => 'admin@gmail.com',
                'password' => Hash::make('password'),
                'no_telpon' => '081234567890',
                'alamat' => 'Bekasi',
                'email_verified_at' => Date::now(),
                'is_accepted' => true
            ]);

            // Assign admin role to test user
            $adminRole = Roles::where('nama_role', 'Admin')->first();
            if ($adminRole) {
                UserRoles::create([
                    'id_user' => $user->id_user,
                    'id_role' => $adminRole->id_roles,
                ]);
            }
        }

        $teknisi = [
            [
                'name' => 'karsa',
                'emai' => 'teknisi'
            ],
             [
                'name' => 'kyra',
                'emai' => 'kyra'
            ],
             [
                'name' => 'hasim',
                'emai' => 'hasim'
            ],
        ];

        foreach ($teknisi as $key => $value) {
            if (!User::where('email', $value['emai'].'@gmail.com')->exists()) {
                $user = User::create([
                    'nama' => $value['name'],
                    'email' => $value['emai'].'@gmail.com',
                    'password' => Hash::make('password'),
                    'no_telpon' => '081234567890',
                    'alamat' => 'Bekasi',
                    'email_verified_at' => Date::now(),
                    'is_accepted' => true
                ]);

                // Assign admin role to test user
                $adminRole = Roles::where('nama_role', 'Teknisi')->first();
                if ($adminRole) {
                    UserRoles::create([
                        'id_user' => $user->id_user,
                        'id_role' => $adminRole->id_roles,
                    ]);
                }
            }
        }



        $this->call([
            StatusTeknisiSeeder::class,
            TeknisiSeeder::class,


        ]);
    }
}
