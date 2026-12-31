<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'tenant_id',
        'name',
        'email',
        'password',
        'role',
        'status',
        'permission_version',
    ];

    protected $hidden = [
        'password',
    ];

    protected function casts(): array
    {
        return [
            'permission_version' => 'integer',
        ];
    }

    /**
     * Semua izin yang dimiliki staff ini.
     */
    public function staffPermissions(): HasMany
    {
        return $this->hasMany(StaffPermission::class);
    }

    /**
     * Ambil daftar nama izin saja (string array), bukan objek lengkap.
     * Dipakai saat membuat klaim 'perms' di JWT.
     */
    public function getPermissionNames(): array
    {
        if ($this->role !== 'staff') {
            return [];
        }

        return $this->staffPermissions()->pluck('permission')->toArray();
    }
}