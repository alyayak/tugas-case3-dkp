<div class="space-y-6">
    {{-- Header --}}
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <flux:heading size="xl">Manajemen Data Inventaris</flux:heading>
            <flux:subheading>
                CRUD berbasis <strong>Livewire</strong> lengkap dengan fitur <strong>Soft Delete &amp; Restore</strong>.
            </flux:subheading>
        </div>

        <flux:button wire:click="openCreateModal" variant="primary" icon="plus" class="w-full sm:w-auto">
            Tambah Barang
        </flux:button>
    </div>

    {{-- Mode Tabs: Aktif vs Sampah (Soft Delete) --}}
    <div class="flex flex-wrap items-center gap-2">
        <flux:button
            wire:click="setViewMode('active')"
            variant="{{ $viewMode === 'active' ? 'primary' : 'outline' }}"
            size="sm"
            icon="archive-box"
        >
            Data Aktif ({{ $activeCount }})
        </flux:button>

        <flux:button
            wire:click="setViewMode('trashed')"
            variant="{{ $viewMode === 'trashed' ? 'danger' : 'outline' }}"
            size="sm"
            icon="trash"
        >
            Tong Sampah / Soft Delete ({{ $trashedCount }})
        </flux:button>
    </div>

    {{-- Filter & Search Controls --}}
    <flux:card>
        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-4">
            <div class="sm:col-span-2">
                <flux:input
                    wire:model.live.debounce.300ms="search"
                    icon="magnifying-glass"
                    placeholder="Cari kode, nama barang, atau lokasi..."
                    clearable
                />
            </div>

            <flux:select wire:model.live="categoryFilter" placeholder="Semua Kategori">
                <flux:select.option value="">Semua Kategori</flux:select.option>
                @foreach ($categories as $categoryOption)
                    <flux:select.option value="{{ $categoryOption }}">{{ $categoryOption }}</flux:select.option>
                @endforeach
            </flux:select>

            <flux:select wire:model.live="conditionFilter" placeholder="Semua Kondisi">
                <flux:select.option value="">Semua Kondisi</flux:select.option>
                @foreach ($conditions as $conditionOption)
                    <flux:select.option value="{{ $conditionOption }}">{{ $conditionOption }}</flux:select.option>
                @endforeach
            </flux:select>
        </div>
    </flux:card>

    {{-- Desktop Table View (md and up) --}}
    <div class="hidden md:block">
        <flux:card>
            <flux:table :paginate="$items">
                <flux:table.columns>
                    <flux:table.column>Kode</flux:table.column>
                    <flux:table.column>Nama Barang</flux:table.column>
                    <flux:table.column>Kategori</flux:table.column>
                    <flux:table.column align="center">Stok</flux:table.column>
                    <flux:table.column>Kondisi</flux:table.column>
                    <flux:table.column>Lokasi</flux:table.column>
                    <flux:table.column align="end">Aksi</flux:table.column>
                </flux:table.columns>

                <flux:table.rows>
                    @forelse ($items as $item)
                        <flux:table.row wire:key="desktop-item-{{ $item->id }}">
                            <flux:table.cell variant="strong">
                                <span class="font-mono text-xs">{{ $item->code }}</span>
                            </flux:table.cell>

                            <flux:table.cell>
                                <div class="font-medium text-zinc-900 dark:text-white">{{ $item->name }}</div>
                                @if ($item->notes)
                                    <div class="text-xs text-zinc-500 truncate max-w-xs">{{ $item->notes }}</div>
                                @endif
                            </flux:table.cell>

                            <flux:table.cell>
                                <flux:badge size="sm" color="zinc">{{ $item->category }}</flux:badge>
                            </flux:table.cell>

                            <flux:table.cell align="center" variant="strong">
                                {{ $item->stock }}
                            </flux:table.cell>

                            <flux:table.cell>
                                <flux:badge
                                    size="sm"
                                    color="{{ $item->condition === 'Baik' ? 'green' : ($item->condition === 'Rusak' ? 'red' : 'yellow') }}"
                                >
                                    {{ $item->condition }}
                                </flux:badge>
                            </flux:table.cell>

                            <flux:table.cell>{{ $item->location }}</flux:table.cell>

                            <flux:table.cell align="end">
                                <div class="inline-flex items-center gap-1.5">
                                    @if ($viewMode === 'active')
                                        <flux:button
                                            wire:click="openEditModal({{ $item->id }})"
                                            size="sm"
                                            variant="subtle"
                                            icon="pencil-square"
                                        >
                                            Edit
                                        </flux:button>
                                        <flux:button
                                            wire:click="softDelete({{ $item->id }})"
                                            size="sm"
                                            variant="danger"
                                            icon="trash"
                                        >
                                            Hapus
                                        </flux:button>
                                    @else
                                        <flux:button
                                            wire:click="restore({{ $item->id }})"
                                            size="sm"
                                            variant="outline"
                                            icon="arrow-uturn-left"
                                        >
                                            Restore
                                        </flux:button>
                                        <flux:button
                                            wire:click="confirmForceDelete({{ $item->id }})"
                                            size="sm"
                                            variant="danger"
                                            icon="x-mark"
                                        >
                                            Permanen
                                        </flux:button>
                                    @endif
                                </div>
                            </flux:table.cell>
                        </flux:table.row>
                    @empty
                        <flux:table.row>
                            <flux:table.cell colspan="7" align="center" class="py-8 text-zinc-500">
                                {{ $viewMode === 'trashed' ? 'Tong sampah kosong.' : 'Tidak ada barang yang cocok dengan filter.' }}
                            </flux:table.cell>
                        </flux:table.row>
                    @endforelse
                </flux:table.rows>
            </flux:table>
        </flux:card>
    </div>

    {{-- Mobile Card View (Mobile-Friendly < md) --}}
    <div class="space-y-3 md:hidden">
        @forelse ($items as $item)
            <flux:card wire:key="mobile-item-{{ $item->id }}" class="space-y-3">
                <div class="flex items-start justify-between gap-2">
                    <div class="min-w-0">
                        <span class="font-mono text-xs text-zinc-500">{{ $item->code }}</span>
                        <h3 class="font-semibold text-base leading-snug">{{ $item->name }}</h3>
                    </div>
                    <flux:badge
                        size="sm"
                        color="{{ $item->condition === 'Baik' ? 'green' : ($item->condition === 'Rusak' ? 'red' : 'yellow') }}"
                    >
                        {{ $item->condition }}
                    </flux:badge>
                </div>

                <div class="flex flex-wrap items-center gap-2 text-xs text-zinc-600 dark:text-zinc-300">
                    <flux:badge size="sm" color="zinc">{{ $item->category }}</flux:badge>
                    <span>Stok: <strong>{{ $item->stock }}</strong></span>
                    <span>&bull;</span>
                    <span>{{ $item->location }}</span>
                </div>

                @if ($item->notes)
                    <p class="text-xs text-zinc-500 dark:text-zinc-400">{{ $item->notes }}</p>
                @endif

                <div class="flex items-center gap-2 pt-1">
                    @if ($viewMode === 'active')
                        <flux:button
                            wire:click="openEditModal({{ $item->id }})"
                            size="sm"
                            variant="outline"
                            icon="pencil-square"
                            class="flex-1"
                        >
                            Edit
                        </flux:button>
                        <flux:button
                            wire:click="softDelete({{ $item->id }})"
                            size="sm"
                            variant="danger"
                            icon="trash"
                            class="flex-1"
                        >
                            Hapus
                        </flux:button>
                    @else
                        <flux:button
                            wire:click="restore({{ $item->id }})"
                            size="sm"
                            variant="outline"
                            icon="arrow-uturn-left"
                            class="flex-1"
                        >
                            Restore
                        </flux:button>
                        <flux:button
                            wire:click="confirmForceDelete({{ $item->id }})"
                            size="sm"
                            variant="danger"
                            icon="x-mark"
                            class="flex-1"
                        >
                            Permanen
                        </flux:button>
                    @endif
                </div>
            </flux:card>
        @empty
            <flux:card class="py-8 text-center text-sm text-zinc-500">
                {{ $viewMode === 'trashed' ? 'Tong sampah kosong.' : 'Tidak ada barang yang cocok dengan filter.' }}
            </flux:card>
        @endforelse

        <div>
            {{ $items->links() }}
        </div>
    </div>

    {{-- Create / Edit Modal --}}
    <flux:modal wire:model="showFormModal" class="w-full max-w-lg">
        <form wire:submit="save" class="space-y-5">
            <div>
                <flux:heading size="lg">
                    {{ $editingId ? 'Edit Data Barang' : 'Tambah Barang Baru' }}
                </flux:heading>
                <flux:subheading>
                    Lengkapi detail barang inventaris di bawah ini.
                </flux:subheading>
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <flux:field>
                    <flux:label>Kode Barang</flux:label>
                    <flux:input wire:model="code" placeholder="INV-ELK-011" required />
                    <flux:error name="code" />
                </flux:field>

                <flux:field>
                    <flux:label>Kategori</flux:label>
                    <flux:select wire:model="category">
                        @foreach ($categories as $categoryOption)
                            <flux:select.option value="{{ $categoryOption }}">{{ $categoryOption }}</flux:select.option>
                        @endforeach
                    </flux:select>
                    <flux:error name="category" />
                </flux:field>
            </div>

            <flux:field>
                <flux:label>Nama Barang</flux:label>
                <flux:input wire:model="name" placeholder="Contoh: Monitor LG 24 Inch" required />
                <flux:error name="name" />
            </flux:field>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <flux:field>
                    <flux:label>Stok</flux:label>
                    <flux:input type="number" min="0" wire:model="stock" required />
                    <flux:error name="stock" />
                </flux:field>

                <flux:field>
                    <flux:label>Kondisi</flux:label>
                    <flux:select wire:model="condition">
                        @foreach ($conditions as $conditionOption)
                            <flux:select.option value="{{ $conditionOption }}">{{ $conditionOption }}</flux:select.option>
                        @endforeach
                    </flux:select>
                    <flux:error name="condition" />
                </flux:field>
            </div>

            <flux:field>
                <flux:label>Lokasi Penyimpanan</flux:label>
                <flux:input wire:model="location" placeholder="Contoh: Lab Komputer 1" required />
                <flux:error name="location" />
            </flux:field>

            <flux:field>
                <div class="flex items-center justify-between mb-1.5">
                    <flux:label>Catatan (Opsional)</flux:label>
                    <span class="text-xs text-zinc-400" x-text="($wire.notes ?? '').length + '/500'"></span>
                </div>
                <flux:textarea
                    wire:model="notes"
                    rows="3"
                    maxlength="500"
                    placeholder="Keterangan tambahan kondisi atau kelengkapan..."
                />
                <flux:error name="notes" />
            </flux:field>

            <div class="flex justify-end gap-2 pt-2">
                <flux:modal.close>
                    <flux:button variant="ghost">Batal</flux:button>
                </flux:modal.close>
                <flux:button type="submit" variant="primary">
                    {{ $editingId ? 'Simpan Perubahan' : 'Simpan Barang' }}
                </flux:button>
            </div>
        </form>
    </flux:modal>

    {{-- Force Delete Confirmation Modal --}}
    <flux:modal wire:model="showDeleteModal" class="w-full max-w-md">
        <div class="space-y-5">
            <div>
                <flux:heading size="lg">Hapus Permanen?</flux:heading>
                <flux:subheading>
                    Data yang dihapus permanen tidak dapat dikembalikan lagi.
                </flux:subheading>
            </div>

            <div class="flex justify-end gap-2">
                <flux:modal.close>
                    <flux:button variant="ghost">Batal</flux:button>
                </flux:modal.close>
                <flux:button wire:click="forceDelete" variant="danger">
                    Ya, Hapus Permanen
                </flux:button>
            </div>
        </div>
    </flux:modal>
</div>
