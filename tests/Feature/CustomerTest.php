<?php

namespace Tests\Feature;

use App\Enums\EnumStatusConfirm;
use App\Enums\EnumStatusOrder;
use App\Models\Category;
use App\Models\Device;
use App\Models\Merk;
use App\Models\Order;
use App\Models\Price;
use App\Models\ShippingType;
use App\Models\StatusConfirmation;
use App\Models\StatusOrder;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class CustomerTest extends TestCase
{
    use RefreshDatabase;

    private function seedOrderFixtures(): array
    {
        $statusPengecekan = StatusOrder::create(['nama_status' => EnumStatusOrder::PENGECEKAN->value]);
        $statusProses = StatusOrder::create(['nama_status' => EnumStatusOrder::PROSES_SERVICE->value]);
        $statusDibatalkan = StatusOrder::create(['nama_status' => EnumStatusOrder::DIBATALKAN->value]);
        $statusSelesai = StatusOrder::create(['nama_status' => EnumStatusOrder::SELESAI->value]);

        $confMenunggu = StatusConfirmation::create(['status' => EnumStatusConfirm::MENUNGGU_KONFIRMASI]);
        $confDilanjutkan = StatusConfirmation::create(['status' => EnumStatusConfirm::DILANJUTKAN]);
        $confDibatalkan = StatusConfirmation::create(['status' => EnumStatusConfirm::DIBATALKAN]);

        $shippingDiantar = ShippingType::create(['nama_tipe_pengiriman' => 'Diantar']);
        $shippingDiambil = ShippingType::create(['nama_tipe_pengiriman' => 'Diambil']);

        $category = Category::create([
            'nama_category' => 'Laptop',
            'deskripsi' => 'Laptop kerja dan gaming',
        ]);

        $merk = Merk::create([
            'id_merk' => 'MRK001',
            'merk' => 'Lenovo',
        ]);

        $device = Device::create([
            'id_device' => (string) Str::uuid(),
            'id_category' => $category->id_category,
            'id_merk' => $merk->id_merk,
            'model' => 'LOQ 2022',
        ]);

        $priceKonsul = Price::create([
            'id_price' => (string) Str::uuid(),
            'deskripsi' => 'Biaya Konsultasi & Pengecekan',
            'nominal_harga' => 65000,
        ]);

        $priceRepair = Price::create([
            'id_price' => (string) Str::uuid(),
            'deskripsi' => 'Perbaikan Keyboard / Speaker / Komponen',
            'nominal_harga' => 300000,
        ]);

        $order = Order::create([
            'id_device' => $device->id_device,
            'id_status' => $statusPengecekan->id_status_order,
            'id_tipe_pengiriman' => $shippingDiantar->id_tipe_pengiriman,
            'id_conf_status' => $confMenunggu->id_conf_status,
            'harga_akhir' => 300000,
            'keluhan' => 'Keyboard Rusak',
            'masalah_ditemukan' => 'Keyboard tidak responsif pada beberapa tombol',
            'tanggal_order' => now()->toDateString(),
            'alamat' => 'Jl. Mawar No. 12, Bekasi',
            'nomor_telpon' => '081234567890',
            'nama_customers' => 'John Doe',
        ]);
        $order->update(['no_resi' => 'ORD6X752']);

        return compact(
            'order',
            'priceKonsul',
            'priceRepair',
            'statusPengecekan',
            'statusProses',
            'statusDibatalkan',
            'statusSelesai',
            'confMenunggu',
            'confDilanjutkan',
            'confDibatalkan',
            'shippingDiantar',
            'shippingDiambil',
        );
    }

    public function test_customer_page_can_be_accessed_without_login_and_shows_local_photos(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('SudahRusak');
        $response->assertSee('Lacak Service');
        $response->assertSee('Tentang Kami');
        $response->assertSee('Masuk');
        $response->assertSee('images/customer/workshop-utama.jpg');
        $response->assertSee('images/customer/servis-laptop.jpg');
        $response->assertSee('images/customer/servis-hp.jpg');
    }

    public function test_customer_page_displays_login_button_for_guest_and_dashboard_for_auth_user(): void
    {
        $response = $this->get('/');
        $response->assertSee(route('login'));
        $response->assertSee('Masuk');

        $user = User::factory()->create();
        $responseAuth = $this->actingAs($user)->get('/');
        $responseAuth->assertSee(route('dashboard'));
        $responseAuth->assertSee('Dashboard');
    }

    public function test_customer_can_track_order_by_resi_and_sees_all_four_step_panels(): void
    {
        $fixtures = $this->seedOrderFixtures();
        $order = $fixtures['order'];

        // Exact resi
        $response = $this->get('/?resi=ORD6X752');
        $response->assertStatus(200);
        $response->assertSee('PESANAN');
        $response->assertSee('#ORD6X752');
        $response->assertSee('John Doe');
        $response->assertSee('Lenovo LOQ 2022');
        $response->assertSee('Detail Pesanan Dibuat');
        $response->assertSee('Hasil Pengecekan & Konfirmasi Pelanggan', false);
        $response->assertSee('Status Pengerjaan Perbaikan');
        $response->assertSee('Penyelesaian Servis & Pembayaran QR', false);

        // Search with '#' prefix and lowercase
        $responseHash = $this->get('/?resi=%23ord6x752');
        $responseHash->assertStatus(200);
        $responseHash->assertSee('John Doe');
        $responseHash->assertSee('#ORD6X752');
    }

    public function test_customer_sees_error_for_invalid_receipt_number(): void
    {
        $response = $this->get('/?resi=INVALID123');

        $response->assertStatus(200);
        $response->assertSee('tidak ditemukan');
    }

    public function test_customer_can_update_confirmation_and_delivery_method_on_orders_table(): void
    {
        $fixtures = $this->seedOrderFixtures();
        $order = $fixtures['order'];

        $response = $this->post(route('customer.update', $order->id_order), [
            'status_perbaikan' => 'Setuju Perbaikan',
            'pengantaran' => 'Ambil Sendiri',
        ]);

        $response->assertRedirect(route('customer.index', ['resi' => 'ORD6X752']));

        $order->refresh();
        $this->assertEquals($fixtures['confDilanjutkan']->id_conf_status, $order->id_conf_status);
        $this->assertEquals($fixtures['shippingDiambil']->id_tipe_pengiriman, $order->id_tipe_pengiriman);
        $this->assertEquals($fixtures['statusProses']->id_status_order, $order->id_status);
    }

    public function test_canceling_order_updates_harga_akhir_from_harga_master(): void
    {
        $fixtures = $this->seedOrderFixtures();
        $order = $fixtures['order'];

        // Customer chooses 'Batalkan Perbaikan' -> harga_akhir must pull from prices table (65000)
        $response = $this->post(route('customer.update', $order->id_order), [
            'status_perbaikan' => 'Batalkan Perbaikan',
            'pengantaran' => 'Diantar',
        ]);

        $response->assertRedirect(route('customer.index', ['resi' => 'ORD6X752']));

        $order->refresh();
        $this->assertEquals($fixtures['confDibatalkan']->id_conf_status, $order->id_conf_status);
        $this->assertEquals($fixtures['statusDibatalkan']->id_status_order, $order->id_status);
        $this->assertEquals(65000, $order->harga_akhir);
    }
}
