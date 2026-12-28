<?php

namespace App\Models;

use App\Enums\EnumStatusPayment;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class StatusPayment extends Model
{
    use HasUuids, HasFactory;

    protected $table = "status_payments";
    protected $primaryKey = 'id_status_bayar';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        "status"
    ];

    protected function casts () : array{
        return [
            'status' => EnumStatusPayment::class
        ];
    }


    public function orders(): HasMany
    {
        return $this->hasMany(Order::class, 'id_status_bayar', 'id_status_bayar');
    }
}
