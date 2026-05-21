<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Prize extends Model
{
    protected $fillable = [
        'name',
        'description',
        'type',
        'value',
        'image',
        'is_active',
    ];

    protected $casts = [
        'value' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    // Get formatted value display
    public function getDisplayValueAttribute(): string
    {
        if ($this->type === 'cash' && $this->value) {
            return '₱' . number_format($this->value, 2);
        }
        return $this->name;
    }

    // Get icon based on type
    public function getIconAttribute(): string
    {
        return match($this->type) {
            'cash' => 'bi-cash-stack',
            'trophy' => 'bi-trophy',
            'medal' => 'bi-medal',
            'certificate' => 'bi-award',
            default => 'bi-gift',
        };
    }
}
