<?php

namespace App\Models;

use App\Enums\EnumStatusOrder;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Order extends Model
{
    use HasUuids, HasFactory;

    protected $table = 'orders';
    protected $primaryKey = 'id_order';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id_teknisi', 'id_device', 'id_status', 'id_tipe_pengiriman','id_status_bayar', 'id_conf_status',
        'harga_akhir', 'keluhan', 'masalah_ditemukan', 'tanggal_order',
        'alamat', 'nomor_telpon', 'nama_customers', 'no_resi',
    ];

    protected $casts = [
        'tanggal_order' => 'date',
    ];

    public function uniqueIds(): array
    {
        return ['id_order'];
    }

    public function teknisi()
    {
        return $this->belongsTo(User::class, 'id_teknisi', 'id_user');
    }

    public function device()
    {
        return $this->belongsTo(Device::class, 'id_device', 'id_device');
    }

    public function status()
    {
        return $this->belongsTo(StatusOrder::class, 'id_status', 'id_status_order');
    }

    public function ShippingType()
    {
        return $this->belongsTo(ShippingType::class, 'id_tipe_pengiriman', 'id_tipe_pengiriman');
    }

    public function statusConfirmation():BelongsTo
    {
        return $this->belongsTo(StatusConfirmation::class, 'id_conf_status', 'id_conf_status');
    }

    public function statusPayment():BelongsTo
    {
        return $this->belongsTo(StatusPayment::class, 'id_status_bayar', 'id_status_bayar');
    }

    protected static function booted(): void
    {
        static::creating(function (Order $order) {
            if (filled($order->no_resi)){
                return;
            }

            $resi = strtoupper(substr($order->getKey(), 0, 8));

            while (static::where('no_resi', $resi)->exists()) {
                $resi = strtoupper(substr($order->getKey(), 0, 6)) . random_int(10, 99);
            }

            $order->no_resi = $resi;
            if (blank($order->id_status)) {
                $order->id_status = StatusOrder::query()
                    ->where('nama_status', EnumStatusOrder::MENUNGGU_KONFIRMASI->value)
                    ->value('id_status_order');
            }
        });
    }
}
