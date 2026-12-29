<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Filament\Models\Contracts\FilamentUser;
use Filament\Models\Contracts\HasAvatar;
use Filament\Models\Contracts\HasName;
use Filament\Panel;
use Override;

class User extends Authenticatable implements MustVerifyEmail, FilamentUser, HasName, HasAvatar{
    use HasFactory, Notifiable, HasUuids;
    protected $table = 'users';
    protected $primaryKey = 'id_user';
    public $incrementing = false;
    protected $keyType = 'string';
    protected $fillable = [
        'nama',
        'email',
        'password',
        'no_telpon',
        'alamat',
        'profil_pict',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_accepted' => 'boolean'
        ];
    }

    public function roles(): BelongsToMany {
        return $this->belongsToMany(
            Roles::class,
            'user_roles',
            'id_user',
            'id_role',
            'id_user',
            'id_roles'
        )
        ->using(UserRoles::class)
        ->withPivot('id_user_role')
        ->withTimestamps();
    }

    public function hasRole(string $role): bool {
        return $this->roles()
            ->where('nama_role', $role)
            ->exists();
    }

    public function hasAnyRole(array $roles): bool {
        return $this->roles()
            ->whereIn('nama_role', $roles)
            ->exists();
    }

    #[Override]
    public function canAccessPanel(Panel $panel): bool
    {
        return true;
    }

    public function getFilamentName():string{
        return $this->nama ?? $this->email ?? "User Admin";
    }

    public function getFilamentAvatarUrl(): ?string
    {
        return $this->profil_pict ? asset('storage/' . $this->profil_pict) : null;
    }
}
