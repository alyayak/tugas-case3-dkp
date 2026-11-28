<?php

namespace App\Livewire;

use App\Models\Item;
use Flux\Flux;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts::app')]
#[Title('Data Inventaris')]
class ItemsIndex extends Component
{
    use WithPagination;

    public string $search = '';
    public string $categoryFilter = '';
    public string $conditionFilter = '';
    public string $viewMode = 'active'; // 'active' | 'trashed'

    public bool $showFormModal = false;
    public bool $showDeleteModal = false;

    public ?int $editingId = null;
    public ?int $confirmingForceDeleteId = null;

    public string $code = '';
    public string $name = '';
    public string $category = 'Elektronik';
    public int|string $stock = 1;
    public string $condition = 'Baik';
    public string $location = '';
    public string $notes = '';

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function updatedCategoryFilter(): void
    {
        $this->resetPage();
    }

    public function updatedConditionFilter(): void
    {
        $this->resetPage();
    }

    public function setViewMode(string $mode): void
    {
        $this->viewMode = in_array($mode, ['active', 'trashed'], true) ? $mode : 'active';
        $this->resetPage();
    }

    public function openCreateModal(): void
    {
        $this->resetForm();
        $this->showFormModal = true;
    }

    public function openEditModal(int $id): void
    {
        $item = Item::query()->findOrFail($id);

        $this->resetValidation();
        $this->editingId = $item->id;
        $this->code = $item->code;
        $this->name = $item->name;
        $this->category = $item->category;
        $this->stock = $item->stock;
        $this->condition = $item->condition;
        $this->location = $item->location;
        $this->notes = $item->notes ?? '';
        $this->showFormModal = true;
    }

    public function save(): void
    {
        $validated = $this->validate([
            'code' => [
                'required',
                'string',
                'max:50',
                Rule::unique('items', 'code')->ignore($this->editingId),
            ],
            'name' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', Rule::in(Item::CATEGORIES)],
            'stock' => ['required', 'integer', 'min:0', 'max:100000'],
            'condition' => ['required', 'string', Rule::in(Item::CONDITIONS)],
            'location' => ['required', 'string', 'max:255'],
            'notes' => ['nullable', 'string', 'max:500'],
        ], [
            'code.unique' => 'Kode barang sudah digunakan.',
            'code.required' => 'Kode barang wajib diisi.',
            'name.required' => 'Nama barang wajib diisi.',
            'location.required' => 'Lokasi wajib diisi.',
        ]);

        if ($this->editingId) {
            $item = Item::query()->findOrFail($this->editingId);
            $item->update($validated);
            $message = "Barang \"{$item->name}\" berhasil diperbarui.";
        } else {
            $item = Item::query()->create([
                ...$validated,
                'user_id' => Auth::id(),
            ]);
            $message = "Barang \"{$item->name}\" berhasil ditambahkan.";
        }

        Item::clearDashboardCache();
        $this->showFormModal = false;
        $this->resetForm();

        Flux::toast(
            heading: 'Berhasil',
            text: $message,
            variant: 'success',
        );
    }

    public function softDelete(int $id): void
    {
        $item = Item::query()->findOrFail($id);
        $name = $item->name;
        $item->delete();

        Item::clearDashboardCache();

        Flux::toast(
            heading: 'Dipindahkan ke Sampah',
            text: "\"{$name}\" masuk ke tab Sampah dan masih bisa dipulihkan.",
            variant: 'warning',
        );
    }

    public function restore(int $id): void
    {
        $item = Item::onlyTrashed()->findOrFail($id);
        $name = $item->name;
        $item->restore();

        Item::clearDashboardCache();

        Flux::toast(
            heading: 'Data Dipulihkan',
            text: "\"{$name}\" berhasil dikembalikan ke daftar aktif.",
            variant: 'success',
        );
    }

    public function confirmForceDelete(int $id): void
    {
        $this->confirmingForceDeleteId = $id;
        $this->showDeleteModal = true;
    }

    public function forceDelete(): void
    {
        if (! $this->confirmingForceDeleteId) {
            return;
        }

        $item = Item::onlyTrashed()->findOrFail($this->confirmingForceDeleteId);
        $name = $item->name;
        $item->forceDelete();

        Item::clearDashboardCache();
        $this->confirmingForceDeleteId = null;
        $this->showDeleteModal = false;

        Flux::toast(
            heading: 'Dihapus Permanen',
            text: "\"{$name}\" telah dihapus permanen dari database.",
            variant: 'danger',
        );
    }

    private function resetForm(): void
    {
        $this->resetValidation();
        $this->editingId = null;
        $this->code = '';
        $this->name = '';
        $this->category = Item::CATEGORIES[0];
        $this->stock = 1;
        $this->condition = Item::CONDITIONS[0];
        $this->location = '';
        $this->notes = '';
    }

    public function render()
    {
        $query = $this->viewMode === 'trashed'
            ? Item::onlyTrashed()
            : Item::query();

        if ($this->search !== '') {
            $term = '%' . trim($this->search) . '%';
            $query->where(function ($q) use ($term): void {
                $q->where('name', 'like', $term)
                    ->orWhere('code', 'like', $term)
                    ->orWhere('location', 'like', $term);
            });
        }

        if ($this->categoryFilter !== '') {
            $query->where('category', $this->categoryFilter);
        }

        if ($this->conditionFilter !== '') {
            $query->where('condition', $this->conditionFilter);
        }

        $items = $query->latest()->paginate(8);

        return view('livewire.items-index', [
            'items' => $items,
            'activeCount' => Item::query()->count(),
            'trashedCount' => Item::onlyTrashed()->count(),
            'categories' => Item::CATEGORIES,
            'conditions' => Item::CONDITIONS,
        ]);
    }
}
