<?php

namespace App\Livewire;

use App\Jobs\RecordInventoryAuditJob;
use App\Models\AuditLog;
use App\Models\Item;
use Flux\Flux;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts::app')]
#[Title('Dashboard (Cache)')]
class Dashboard extends Component
{
    public function refreshCache(): void
    {
        Item::clearDashboardCache();

        Flux::toast(
            heading: 'Cache Diperbarui',
            text: 'Statistik dashboard berhasil dihitung ulang dari database.',
            variant: 'success',
        );
    }

    public function dispatchAuditJob(): void
    {
        RecordInventoryAuditJob::dispatch(Auth::user()->name);

        Flux::toast(
            heading: 'Job Dikirim ke Queue',
            text: 'Audit inventaris telah dijadwalkan ke antrean (queue:work).',
            variant: 'info',
        );
    }

    public function render()
    {
        $stats = Cache::remember(
            Item::DASHBOARD_CACHE_KEY,
            now()->addMinutes(10),
            function (): array {
                $byCategory = Item::query()
                    ->selectRaw('category, COUNT(*) as items_count, COALESCE(SUM(stock), 0) as total_stock')
                    ->groupBy('category')
                    ->orderByDesc('total_stock')
                    ->get()
                    ->map(fn ($row) => [
                        'category' => $row->category,
                        'items_count' => (int) $row->items_count,
                        'total_stock' => (int) $row->total_stock,
                    ])
                    ->all();

                $recentItems = Item::query()
                    ->latest()
                    ->take(5)
                    ->get(['id', 'code', 'name', 'category', 'stock', 'condition', 'location', 'created_at'])
                    ->map(fn (Item $item) => [
                        'id' => $item->id,
                        'code' => $item->code,
                        'name' => $item->name,
                        'category' => $item->category,
                        'stock' => $item->stock,
                        'condition' => $item->condition,
                        'location' => $item->location,
                    ])
                    ->all();

                return [
                    'total_items' => Item::query()->count(),
                    'total_stock' => (int) Item::query()->sum('stock'),
                    'healthy_items' => Item::query()->where('condition', 'Baik')->count(),
                    'attention_items' => Item::query()->whereIn('condition', ['Perlu Perbaikan', 'Rusak'])->count(),
                    'trashed_items' => Item::onlyTrashed()->count(),
                    'by_category' => $byCategory,
                    'recent_items' => $recentItems,
                    'cached_at' => now()->format('d M Y, H:i:s'),
                    'cache_driver' => config('cache.default'),
                ];
            }
        );

        $auditLogs = AuditLog::query()
            ->latest()
            ->take(5)
            ->get();

        return view('livewire.dashboard', [
            'stats' => $stats,
            'auditLogs' => $auditLogs,
        ]);
    }
}
