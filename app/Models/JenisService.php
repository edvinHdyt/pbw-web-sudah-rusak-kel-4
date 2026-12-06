<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class JenisService extends Model
{
    use HasUuids;

    protected $table = 'jenis_services';
    protected $primaryKey = 'id_jenis_service';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = ['nama_service'];

    public function uniqueIds(): array
    {
        return ['id_jenis_service'];
    }

    public function orders()
    {
        return $this->hasMany(Order::class, 'id_service', 'id_jenis_service');
    }
}