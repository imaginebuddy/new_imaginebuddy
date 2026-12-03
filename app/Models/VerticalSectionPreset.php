<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VerticalSectionPreset extends Model
{
    protected $table = 'vertical_section_presets';

    protected $fillable = [
        'name',
        'identifier',
        'route_prefix',
        'description',
        'notes',
        'is_active',
        'sections_config',
        'version',
        'previous_config',
        'updated_by',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'sections_config' => 'array',
        'previous_config' => 'array',
        'version' => 'integer',
    ];

    /**
     * Admin user who last updated this preset.
     */
    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    /**
     * Scope to active presets.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Get enabled sections sorted by their array order.
     */
    public function getEnabledSectionsAttribute(): array
    {
        $sections = is_array($this->sections_config) ? $this->sections_config : [];

        return array_values(array_filter($sections, function ($sec) {
            return is_array($sec) && ($sec['is_active'] ?? true);
        }));
    }
}
