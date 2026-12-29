<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Builder;

class Stakeholder extends Model
{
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
            'active' => 'boolean'
        ];
    }

    public function  organization(): BelongsTo {
        return $this->belongsTo(Organization::class);
    }

    public function user(): BelongsTo {
        return $this->belongsTo(User::class);
    }

    public function scopeActive(Builder $query, bool $active):void {
        $query->where('active', $active);
    }
    public function scopeForRole(Builder $query, string $role):void {
        $query->where('role', $role);
    }
    public function scopeOrderedByInfluence(Builder $query): void {
        $query->orderByDesc('influence');
    }
    public function scopeSearch(Builder $query, string $term): void {
        $query->where(function(Builder $_query) use ($term) {
            $_query->where('name', 'LIKE', "%{$term}%")
                ->orWhere('email', 'LIKE', "%{$term}%");
        });
    }
}
