<?php

namespace App\Models;

use App\Enums\EnumsStatusTeknisi;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class StatusTeknisi extends Model
{
    use HasUuids;

    protected $table="status_teknisi";
    protected $primaryKey = 'id_status_teknisi';
    public $incrementing = false;

    protected $fillable = [
        'status'
    ];

    protected function casts () : array{
        return [
            'status' => EnumsStatusTeknisi::class
        ];
    }


    public function teknisi():HasOne{
        return $this->hasOne(Teknisi::class, 'id_status_teknisi', 'id_status_teknisi');
    }

}
