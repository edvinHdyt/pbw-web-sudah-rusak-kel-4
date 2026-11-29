<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class StatusOrder extends Model
{
    use HasUuids;

    protected $table = 'status_orders';
    protected $primaryKey = 'id_status_order';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = ['nama_status'];

    public function uniqueIds(): array
    {
        return ['id_status_order'];
    }

    public function orders()
    {
        return $this->hasMany(Order::class, 'id_status', 'id_status_order');
    }
}