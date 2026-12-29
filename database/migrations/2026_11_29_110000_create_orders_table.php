<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->uuid('id_order')->primary();

            $table->foreignUuid('id_teknisi')->nullable()
                ->constrained('users', 'id_user')->nullOnDelete();
            $table->foreignUuid('id_device')->nullable()
                ->constrained('devices', 'id_device')->nullOnDelete();
            $table->foreignUuid('id_status')->nullable()
                ->constrained('status_orders', 'id_status_order')->nullOnDelete();
            $table->foreignUuid('id_tipe_pengiriman')->nullable()
                ->constrained('shipping_type', 'id_tipe_pengiriman')->nullOnDelete();
            $table->foreignUuid('id_conf_status')->nullable()
                ->constrained('status_confirmations',  'id_conf_status')->nullOnDelete();
            $table->foreignUuid('id_status_bayar')->nullable()
                ->constrained('status_payments', 'id_status_bayar')->nullOnDelete();

            $table->string("id_bayar_midtrans", 50)->nullable();
            $table->integer('harga_akhir')->nullable();
            $table->text('keluhan');
            $table->text('masalah_ditemukan')->nullable();
            $table->date('tanggal_order');
            $table->text('alamat');
            $table->string('nomor_telpon', 20);
            $table->string('nama_customers', 20);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
