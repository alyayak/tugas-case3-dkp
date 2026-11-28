<div class="space-y-6">
    {{-- Page Header --}}
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <flux:heading size="xl">Dashboard Ringkasan Inventaris</flux:heading>
            <flux:subheading>
                Data statistik halaman ini dikelola menggunakan <strong>Laravel Cache</strong> (TTL 10 menit).
            </flux:subheading>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <flux:button wire:click="refreshCache" icon="arrow-path" variant="outline" size="sm">
                Refresh Cache
            </flux:button>
            <flux:button wire:click="dispatchAuditJob" icon="queue-list" variant="primary" size="sm">
                Jalankan Audit (Queue Job)
            </flux:button>
        </div>
    </div>

    {{-- Cache Info Banner --}}
    <flux:callout color="blue" icon="bolt">
        <flux:callout.heading>Status Cache Aktif</flux:callout.heading>
        <flux:callout.text>
            Key: <code>{{ \App\Models\Item::DASHBOARD_CACHE_KEY }}</code> &bull;
            Driver: <strong>{{ $stats['cache_driver'] }}</strong> &bull;
            Terakhir di-cache: <strong>{{ $stats['cached_at'] }}</strong>
            <span class="block sm:inline text-xs opacity-80">(Refresh halaman untuk membuktikan timestamp cache tidak berubah hingga cache dihapus/diperbarui)</span>
        </flux:callout.text>
    </flux:callout>

    {{-- Summary Cards (Responsive Grid) --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <flux:card class="space-y-1">
            <flux:text class="text-xs uppercase tracking-wider text-zinc-500">Barang Aktif</flux:text>
            <div class="text-2xl font-bold">{{ $stats['total_items'] }}</div>
            <flux:text class="text-xs text-zinc-500">Total jenis item tercatat</flux:text>
        </flux:card>

        <flux:card class="space-y-1">
            <flux:text class="text-xs uppercase tracking-wider text-zinc-500">Total Unit Stok</flux:text>
            <div class="text-2xl font-bold text-indigo-600 dark:text-indigo-400">{{ $stats['total_stock'] }}</div>
            <flux:text class="text-xs text-zinc-500">Akumulasi seluruh stok aktif</flux:text>
        </flux:card>

        <flux:card class="space-y-1">
            <flux:text class="text-xs uppercase tracking-wider text-zinc-500">Perlu Perhatian</flux:text>
            <div class="text-2xl font-bold text-amber-600 dark:text-amber-400">{{ $stats['attention_items'] }}</div>
            <flux:text class="text-xs text-zinc-500">Kondisi rusak / perlu perbaikan</flux:text>
        </flux:card>

        <flux:card class="space-y-1">
            <flux:text class="text-xs uppercase tracking-wider text-zinc-500">Tong Sampah (Soft Delete)</flux:text>
            <div class="text-2xl font-bold text-rose-600 dark:text-rose-400">{{ $stats['trashed_items'] }}</div>
            <flux:text class="text-xs text-zinc-500">Siap di-restore atau hapus permanen</flux:text>
        </flux:card>
    </div>

    {{-- Category Breakdown & Recent Items (Alpine.js quick filter) --}}
    <div
        x-data="{ categoryQuery: '' }"
        class="grid grid-cols-1 gap-6 lg:grid-cols-2"
    >
        <flux:card class="space-y-4">
            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <flux:heading size="lg">Distribusi Kategori (Cached)</flux:heading>
                    <flux:subheading>Filter cepat menggunakan Alpine.js tanpa request server.</flux:subheading>
                </div>

                <input
                    type="text"
                    x-model="categoryQuery"
                    placeholder="Filter kategori..."
                    class="w-full sm:w-44 rounded-lg border border-zinc-200 dark:border-zinc-700 bg-white dark:bg-zinc-800 px-3 py-1.5 text-sm focus:outline-none focus:ring-2 focus:ring-zinc-400"
                />
            </div>

            <div class="space-y-3">
                @forelse ($stats['by_category'] as $cat)
                    @php
                        $percentage = $stats['total_stock'] > 0
                            ? round(($cat['total_stock'] / $stats['total_stock']) * 100)
                            : 0;
                    @endphp
                    <div
                        x-show="categoryQuery === '' || @js(strtolower($cat['category'])).includes(categoryQuery.toLowerCase())"
                        x-transition
                        class="space-y-1.5"
                    >
                        <div class="flex items-center justify-between text-sm">
                            <span class="font-medium">{{ $cat['category'] }}</span>
                            <span class="text-zinc-500 dark:text-zinc-400">
                                {{ $cat['items_count'] }} jenis &bull; {{ $cat['total_stock'] }} unit ({{ $percentage }}%)
                            </span>
                        </div>
                        <div class="h-2 w-full overflow-hidden rounded-full bg-zinc-100 dark:bg-zinc-800">
                            <div
                                class="h-full rounded-full bg-zinc-800 dark:bg-zinc-200"
                                style="width: {{ $percentage }}%"
                            ></div>
                        </div>
                    </div>
                @empty
                    <flux:text class="text-sm text-zinc-500">Belum ada data barang.</flux:text>
                @endforelse
            </div>
        </flux:card>

        <flux:card class="space-y-4">
            <div class="flex items-center justify-between">
                <div>
                    <flux:heading size="lg">Barang Terbaru (Cached)</flux:heading>
                    <flux:subheading>5 item terakhir yang ditambahkan.</flux:subheading>
                </div>

                <flux:button href="{{ route('items.index') }}" size="sm" variant="subtle" wire:navigate>
                    Kelola Semua
                </flux:button>
            </div>

            <div class="divide-y divide-zinc-200 dark:divide-zinc-800">
                @forelse ($stats['recent_items'] as $recent)
                    <div class="py-2.5 flex items-center justify-between gap-3">
                        <div class="min-w-0">
                            <p class="font-medium text-sm truncate">{{ $recent['name'] }}</p>
                            <p class="text-xs text-zinc-500 dark:text-zinc-400">
                                {{ $recent['code'] }} &bull; {{ $recent['location'] }}
                            </p>
                        </div>
                        <div class="flex items-center gap-2 shrink-0">
                            <flux:badge size="sm" color="{{ $recent['condition'] === 'Baik' ? 'green' : ($recent['condition'] === 'Rusak' ? 'red' : 'yellow') }}">
                                {{ $recent['stock'] }} unit
                            </flux:badge>
                        </div>
                    </div>
                @empty
                    <flux:text class="text-sm text-zinc-500">Belum ada data barang.</flux:text>
                @endforelse
            </div>
        </flux:card>
    </div>

    {{-- Queue & Schedule Audit Logs (Requirement 10) --}}
    <flux:card class="space-y-4">
        <div class="flex flex-col gap-1 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <flux:heading size="lg">Riwayat Audit Inventaris (Job, Queue &amp; Schedule)</flux:heading>
                <flux:subheading>
                    Log diisi oleh <code>RecordInventoryAuditJob</code> dan <code>PurgeOldTrashedItemsJob</code> (terjadwal harian di <code>routes/console.php</code>).
                </flux:subheading>
            </div>
            <flux:badge size="sm" color="zinc">Queue: {{ config('queue.default') }}</flux:badge>
        </div>

        <div class="space-y-2.5">
            @forelse ($auditLogs as $log)
                <div class="rounded-lg border border-zinc-200 dark:border-zinc-800 p-3 flex flex-col gap-1 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <p class="text-sm font-medium">{{ $log->summary }}</p>
                        <p class="text-xs text-zinc-500 dark:text-zinc-400">
                            Dipicu oleh: <strong>{{ $log->triggered_by }}</strong>
                        </p>
                    </div>
                    <span class="text-xs text-zinc-400 shrink-0">
                        {{ $log->created_at->format('d M Y, H:i:s') }}
                    </span>
                </div>
            @empty
                <flux:text class="text-sm text-zinc-500">Belum ada log audit.</flux:text>
            @endforelse
        </div>
    </flux:card>
</div>
