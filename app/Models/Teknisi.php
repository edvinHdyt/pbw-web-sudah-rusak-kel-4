<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Teknisi extends Model
{
    use HasUuids;

    protected $table = 'teknisi';
    protected $primaryKey = 'id_teknisi';
    public $incrementing = false;

    protected $fillable = [
        'id_status_teknisi',
        'id_user'
    ];

    public function users():BelongsTo{
        return $this->BelongsTo(User::class, 'id_user', 'id_user');
    }

    public function statusTeknisi():BelongsTo{
        return $this->BelongsTo(StatusTeknisi::class, 'id_status_teknisi', 'id_status_teknisi');
    }
}
