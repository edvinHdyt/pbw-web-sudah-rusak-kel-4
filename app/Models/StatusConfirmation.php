<?php

namespace App\Models;

use App\Enums\EnumStatusConfirm;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class StatusConfirmation extends Model
{
    use HasFactory, HasUuids;

    protected $table = "status_confirmations";
    protected $primaryKey = 'id_conf_status';
    public $incrementing = false;

    protected $fillable = [
        'status'
    ];

    protected function casts () : array{
        return [
            'status' => EnumStatusConfirm::class
        ];
    }


    public function order():HasMany
    {
        return $this->hasMany(Order::class, 'id_conf_status', 'id_conf_status');
    }

}
