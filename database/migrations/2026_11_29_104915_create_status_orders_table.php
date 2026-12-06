<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('status_orders', function (Blueprint $table) {
            $table->uuid('id_status_order')->primary();
            $table->string('nama_status');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('status_orders');
    }
};
