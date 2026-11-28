<?php

namespace App\Jobs;

use App\Models\AuditLog;
use App\Models\Item;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class RecordInventoryAuditJob implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct(public string $triggeredBy)
    {
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $totalItems = Item::query()->count();
        $totalStock = (int) Item::query()->sum('stock');
        $trashedCount = Item::onlyTrashed()->count();
        $damagedCount = Item::query()
            ->whereIn('condition', ['Perlu Perbaikan', 'Rusak'])
            ->count();

        AuditLog::query()->create([
            'triggered_by' => $this->triggeredBy,
            'summary' => "Audit inventaris selesai: {$totalItems} barang aktif ({$totalStock} unit), {$damagedCount} perlu perhatian, {$trashedCount} di sampah.",
            'total_items' => $totalItems,
            'total_stock' => $totalStock,
            'trashed_count' => $trashedCount,
        ]);
    }
}
