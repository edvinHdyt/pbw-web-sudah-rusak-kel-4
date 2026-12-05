<?php

namespace Database\Seeders;

use App\Models\Roles;
use App\Models\StatusTeknisi;
use App\Models\Teknisi;
use App\Models\User;
use App\Models\UserRoles;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TeknisiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $idStatus = StatusTeknisi::where('status', 'Tersedia')->first();
        $role = Roles::where('nama_role', 'Teknisi')->first();
        $user = UserRoles::where('id_role', $role->id_roles)->get();

        foreach ($user as $key => $value) {
            Teknisi::create([
                'id_user' => $value->id_user,
                'id_status_teknisi' => $idStatus->id_status_teknisi
            ]);
        }

    }
}
