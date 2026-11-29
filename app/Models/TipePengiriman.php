<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class TipePengiriman extends Model
{
    use HasUuids;

    protected $table = 'tipe_pengirimans';
    protected $primaryKey = 'id_tipe_pengiriman';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = ['nama_tipe_pengiriman'];

    public function uniqueIds(): array
    {
        return ['id_tipe_pengiriman'];
    }

    public function orders()
    {
        return $this->hasMany(Order::class, 'id_tipe_pengiriman', 'id_tipe_pengiriman');
    }
}