<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Model;

class Stakeholder extends Model
{
    /** @use HasFactory<\Database\Factories\StakeholderFactory> */
    use HasFactory;

    protected $fillable = [
        'organization_id',
        'user_id',
        'name',
        'email',
        'role',
        'influence',
        'active',
        'notes',
    ];

    protected function casts(): array {
        return [
            'influence' => 'integer',
            'active' => 'boolean',
        ];
    }

    public function organization(): BelongsTo {
        return $this->belongsTo(Organization::class);
    }

    public function user(): BelongsTo {
        return $this->belongsTo(User::class);
    }
}
