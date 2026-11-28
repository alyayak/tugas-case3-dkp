<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Cache;

class Item extends Model
{
    use HasFactory, SoftDeletes;

    public const DASHBOARD_CACHE_KEY = 'inventory_dashboard_stats';

    public const CATEGORIES = [
        'Elektronik',
        'Furnitur',
        'Alat Lab',
        'ATK',
        'Lainnya',
    ];

    public const CONDITIONS = [
        'Baik',
        'Perlu Perbaikan',
        'Rusak',
    ];

    protected $fillable = [
        'user_id',
        'code',
        'name',
        'category',
        'stock',
        'condition',
        'location',
        'notes',
    ];

    /**
     * Get the user who owns/created the item.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Invalidate dashboard cache whenever inventory data changes.
     */
    public static function clearDashboardCache(): void
    {
        Cache::forget(self::DASHBOARD_CACHE_KEY);
    }
}
