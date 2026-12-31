<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AuditLog extends Model
{
    protected $table = 'audit_log';  // ← tambahkan baris ini

    public $timestamps = false;

    protected $fillable = [
        'actor_id',
        'action',
        'target',
        'changes',
    ];

    protected function casts(): array
    {
        return [
            'changes' => 'array',
            'created_at' => 'datetime',
        ];
    }

    public function actor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'actor_id');
    }

    public static function record(int $actorId, string $action, ?string $target = null, ?array $changes = null): self
    {
        return self::create([
            'actor_id' => $actorId,
            'action' => $action,
            'target' => $target,
            'changes' => $changes,
            'created_at' => now(),
        ]);
    }
}