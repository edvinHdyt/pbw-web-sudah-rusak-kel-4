<?php

namespace Database\Seeders;

use App\Enums\EnumStatusConfirm;
use App\Enums\EnumStatusOrder;
use App\Enums\EnumStatusPayment;
use App\Models\Device;
use App\Models\Order;
use App\Models\ShippingType;
use App\Models\StatusConfirmation;
use App\Models\StatusOrder;
use App\Models\StatusPayment;
use App\Models\User;
use Illuminate\Database\Seeder;

class CardOrderSeeder extends Seeder
{
    public function run(): void
    {
        $teknisiIds  = User::whereHas('roles', fn ($q) => $q->where('nama_role', 'Teknisi'))
            ->pluck('id_user');
        $deviceIds   = Device::pluck('id_device');
        $statusOrders   = StatusOrder::get();
        $shippingIds = ShippingType::pluck('id_tipe_pengiriman');

        if ($deviceIds->isEmpty() || $statusOrders->isEmpty()) {
            $this->command?->warn('Seed Device dan StatusOrder dulu sebelum OrderSeeder.');
            return;
        }

        $customers = [
            ['Edvin Hidayat',   '085891309623', 'Jl. Melati No. 12, Bekasi'],
            ['Inna Lutfiah Fatih',    '082172274247', 'Jl. Kenanga No. 5, Jakarta Timur'],
            ['Fatimah',   '089637730252', 'Jl. Mawar No. 8, Depok'],
            ['Zaidan Dziaulfawwaz',   '085770197901', 'Jl. Anggrek No. 21, Bogor'],
            ['Belvaria', '08999367690', 'Jl. Dahlia No. 3, Tangerang'],
            ['Magfiroh',    '083891583105', 'Jl. Cempaka No. 17, Jakarta Selatan'],
            ['Park Jisung',  '081234567807', 'Jl. Flamboyan No. 9, Bekasi'],
            ['Carlos Sainz',      '081234567808', 'Jl. Teratai No. 14, Jakarta Barat'],
            ['Zayn Malik',     '081234567809', 'Jl. Seruni No. 2, Depok'],
            ['Harry Style',      '081234567810', 'Jl. Kamboja No. 30, Bogor'],
        ];

        $keluhan = [
            'Layar pecah setelah terjatuh',
            'Baterai cepat habis dan device panas',
            'Tidak bisa charging',
            'Mati total, tidak mau menyala',
            'Speaker tidak bersuara',
            'Touchscreen tidak responsif',
            'Kamera blur dan tidak bisa fokus',
            'Sering restart sendiri',
        ];

        $masalah = [
            'Konektor charger kotor dan longgar',
            'Baterai kembung, perlu diganti',
            'LCD rusak, perlu penggantian',
            'IC power bermasalah',
            'Software corrupt, perlu install ulang',
        ];


        $statusPayment = StatusPayment::where("status", EnumStatusPayment::BELUM_DIBAYAR)->get()->first();
        $statusConfirm = StatusConfirmation::get();
        $arrStatusConf = [];

        foreach ($statusConfirm as $key => $val) {
            array_push($arrStatusConf, ([
                'id' => $val->id_conf_status,
                'status' => $val->status->value
            ]));
        }


        // $test = array_values($arrStatusConf);

        foreach ($customers as $i => [$nama, $telp, $alamat]) {
            $dicek = fake()->boolean(60);
            $statusOrder = $statusOrders->random();

            $statusConf = "";
            if($statusOrder->nama_status == EnumStatusOrder::MENUNGGU_KONFIRMASI->value || $statusOrder->nama_status == EnumStatusOrder::PENGECEKAN->value){
                $statusConf = array_filter($arrStatusConf, function($data) {
                    if($data["status"] == EnumStatusConfirm::MENUNGGU_KONFIRMASI->value){
                        $id = $data['id'];
                        return $id;
                    }
                });
                $statusConf = $statusConf[array_key_first($statusConf)]['id'];
            } else if($statusOrder->nama_status == EnumStatusOrder::SELESAI->value || $statusOrder->nama_status == EnumStatusOrder::PROSES_SERVICE->value) {
                 $statusConf = array_filter($arrStatusConf, function($data) {
                    if($data["status"] == EnumStatusConfirm::DILANJUTKAN->value){
                        $id = $data['id'];
                        return $id;
                    }
                });
                $statusConf = $statusConf[array_key_first($statusConf)]['id'];
            } else if($statusOrder->nama_status == EnumStatusOrder::DIBATALKAN->value){
                $statusConf = array_filter($arrStatusConf, function($data) {
                    if($data["status"] == EnumStatusConfirm::DIBATALKAN->value){
                        $id = $data['id'];
                        return $id;
                    }
                });

                $statusConf = $statusConf[array_key_first($statusConf)]['id'];
            }


            Order::create([
                'id_teknisi'         => $teknisiIds->isNotEmpty() && fake()->boolean(80)
                    ? $teknisiIds->random() : null,
                'id_device'          => $deviceIds->random(),
                'id_status'          => $statusOrder->id_status_order,
                'id_tipe_pengiriman' => $shippingIds->isNotEmpty() ? $shippingIds->random() : null,
                'id_status_bayar'    => $statusPayment->id_status_bayar,
                'id_conf_status'      => $statusConf,
                'harga_akhir'        => $dicek ? fake()->randomElement([75000, 150000, 250000, 450000, 850000]) : null,
                'keluhan'            => fake()->randomElement($keluhan),
                'masalah_ditemukan'  => $dicek ? fake()->randomElement($masalah) : null,
                'tanggal_order'      => now()->subDays($i * 2)->toDateString(),
                'alamat'             => $alamat,
                'nomor_telpon'       => $telp,
                'nama_customers'     => $nama,
            ]);
        }
    }
}
