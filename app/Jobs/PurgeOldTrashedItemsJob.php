<?php

namespace App\Jobs;

use App\Models\AuditLog;
use App\Models\Item;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class PurgeOldTrashedItemsJob implements ShouldQueue
{
    use Queueable;

    /**
     * Execute the job to permanently remove items soft-deleted more than 30 days ago.
     */
    public function handle(): void
    {
        $expiredItems = Item::onlyTrashed()
            ->where('deleted_at', '<=', now()->subDays(30))
            ->get();

        $purgedCount = $expiredItems->count();

        foreach ($expiredItems as $item) {
            $item->forceDelete();
        }

        if ($purgedCount > 0) {
            Item::clearDashboardCache();
        }

        AuditLog::query()->create([
            'triggered_by' => 'Scheduler Harian',
            'summary' => "Pembersihan otomatis selesai: {$purgedCount} item sampah (>30 hari) dihapus permanen.",
            'total_items' => Item::query()->count(),
            'total_stock' => (int) Item::query()->sum('stock'),
            'trashed_count' => Item::onlyTrashed()->count(),
        ]);
    }
}
