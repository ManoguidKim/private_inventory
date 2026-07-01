<?php

namespace App\Livewire\Supplies\Item;

use App\Models\Supplies\SupplyCategory;
use App\Models\Supplies\SupplyItem;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

class ItemLivewire extends Component
{
    use WithPagination;
    use WithFileUploads;

    public string $search = '';
    public string $categoryFilter = '';
    public string $statusFilter = '';

    public bool $showModal = false;
    public ?int $editingId = null;

    public $category_id = '';
    public string $item_code = '';
    public string $name = '';
    public ?string $brand = null;
    public ?string $caliber = null;
    public ?string $bullet_type = null;
    public $grain = null;
    public string $unit_of_measure = 'piece';
    public $rounds_per_unit = null;
    public $reorder_level = 0;
    public $unit_cost = null;
    public ?string $description = null;
    public string $is_active = '1';

    public $image = null;
    public ?string $existingImagePath = null;

    protected function rules(): array
    {
        return [
            'category_id' => ['required', 'exists:supply_categories,id'],

            'item_code' => [
                'required',
                'string',
                'max:255',
                Rule::unique('supply_items', 'item_code')->ignore($this->editingId),
            ],

            'name' => ['required', 'string', 'max:255'],
            'brand' => ['nullable', 'string', 'max:255'],
            'caliber' => ['nullable', 'string', 'max:255'],
            'bullet_type' => ['nullable', 'string', 'max:255'],
            'grain' => ['nullable', 'integer', 'min:0'],
            'unit_of_measure' => ['required', 'string', 'max:255'],
            'rounds_per_unit' => ['nullable', 'integer', 'min:0'],
            'reorder_level' => ['required', 'integer', 'min:0'],
            'unit_cost' => ['nullable', 'numeric', 'min:0'],
            'description' => ['nullable', 'string'],
            'is_active' => ['required', 'in:0,1'],
            'image' => ['nullable', 'image', 'max:2048'],
        ];
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingCategoryFilter(): void
    {
        $this->resetPage();
    }

    public function updatingStatusFilter(): void
    {
        $this->resetPage();
    }

    public function openCreateModal(): void
    {
        $this->resetForm();
        $this->showModal = true;
    }

    public function openEditModal(int $id): void
    {
        $item = SupplyItem::findOrFail($id);

        $this->editingId = $item->id;
        $this->category_id = $item->category_id;
        $this->item_code = $item->item_code;
        $this->name = $item->name;
        $this->brand = $item->brand;
        $this->caliber = $item->caliber;
        $this->bullet_type = $item->bullet_type;
        $this->grain = $item->grain;
        $this->unit_of_measure = $item->unit_of_measure;
        $this->rounds_per_unit = $item->rounds_per_unit;
        $this->reorder_level = $item->reorder_level;
        $this->unit_cost = $item->unit_cost;
        $this->description = $item->description;
        $this->is_active = $item->is_active ? '1' : '0';
        $this->existingImagePath = $item->image_path;
        $this->image = null;

        $this->resetValidation();
        $this->showModal = true;
    }

    public function save(): void
    {
        $validated = $this->validate();

        $data = collect($validated)->except('image')->toArray();

        $data['is_active'] = (bool) $data['is_active'];
        $data['grain'] = $data['grain'] === '' ? null : $data['grain'];
        $data['rounds_per_unit'] = $data['rounds_per_unit'] === '' ? null : $data['rounds_per_unit'];
        $data['unit_cost'] = $data['unit_cost'] === '' ? null : $data['unit_cost'];

        if ($this->image) {
            if ($this->editingId && $this->existingImagePath) {
                Storage::disk('public')->delete($this->existingImagePath);
            }

            $data['image_path'] = $this->image->store('supply-items', 'public');
        }

        SupplyItem::updateOrCreate(
            ['id' => $this->editingId],
            $data
        );

        session()->flash(
            'success',
            $this->editingId
                ? 'Supply item updated successfully.'
                : 'Supply item created successfully.'
        );

        $this->showModal = false;
        $this->resetForm();
    }

    public function toggleStatus(int $id): void
    {
        $item = SupplyItem::findOrFail($id);

        $item->update([
            'is_active' => ! $item->is_active,
        ]);

        session()->flash('success', 'Supply item status updated.');
    }

    public function delete(int $id): void
    {
        SupplyItem::findOrFail($id)->delete();

        session()->flash('success', 'Supply item deleted successfully.');
    }

    public function closeModal(): void
    {
        $this->showModal = false;
        $this->resetForm();
    }

    public function resetForm(): void
    {
        $this->reset([
            'editingId',
            'category_id',
            'item_code',
            'name',
            'brand',
            'caliber',
            'bullet_type',
            'grain',
            'rounds_per_unit',
            'unit_cost',
            'description',
            'image',
            'existingImagePath',
        ]);

        $this->unit_of_measure = 'piece';
        $this->reorder_level = 0;
        $this->is_active = '1';

        $this->resetValidation();
    }

    public function render()
    {
        $items = SupplyItem::query()
            ->with('category')
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('item_code', 'like', '%' . $this->search . '%')
                        ->orWhere('name', 'like', '%' . $this->search . '%')
                        ->orWhere('brand', 'like', '%' . $this->search . '%')
                        ->orWhere('caliber', 'like', '%' . $this->search . '%')
                        ->orWhere('bullet_type', 'like', '%' . $this->search . '%');
                });
            })
            ->when($this->categoryFilter, function ($query) {
                $query->where('category_id', $this->categoryFilter);
            })
            ->when($this->statusFilter !== '', function ($query) {
                $query->where('is_active', $this->statusFilter);
            })
            ->latest()
            ->paginate(10);

        return view('livewire.supplies.item.item-livewire', [
            'items' => $items,
            'categories' => SupplyCategory::where('is_active', true)->orderBy('name')->get(),
            'ammunitionItems' => SupplyItem::whereHas('category', function ($query) {
                $query->where('type', 'ammunition');
            })->count(),
        ]);
    }
}
