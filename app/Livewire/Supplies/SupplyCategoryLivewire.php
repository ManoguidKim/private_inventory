<?php

namespace App\Livewire\Supplies;

use App\Models\Supplies\SupplyCategory;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Livewire\Component;
use Livewire\WithPagination;

class SupplyCategoryLivewire extends Component
{
    use WithPagination;

    public string $search = '';
    public string $typeFilter = '';
    public string $statusFilter = '';

    public bool $showModal = false;
    public ?int $editingId = null;

    public string $name = '';
    public string $slug = '';
    public string $type = 'ammunition';
    public ?string $description = null;
    public string $is_active = '1';

    protected function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],

            'slug' => [
                'required',
                'string',
                'max:255',
                Rule::unique('supply_categories', 'slug')->ignore($this->editingId),
            ],

            'type' => [
                'required',
                Rule::in([
                    'ammunition',
                    'cleaning_supply',
                    'accessory',
                    'consumable',
                    'other',
                ]),
            ],

            'description' => ['nullable', 'string'],
            'is_active' => ['required', 'in:0,1'],
        ];
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingTypeFilter(): void
    {
        $this->resetPage();
    }

    public function updatingStatusFilter(): void
    {
        $this->resetPage();
    }

    public function updatedName(): void
    {
        if (! $this->editingId) {
            $this->slug = Str::slug($this->name);
        }
    }

    public function openCreateModal(): void
    {
        $this->resetForm();
        $this->showModal = true;
    }

    public function openEditModal(int $id): void
    {
        $category = SupplyCategory::findOrFail($id);

        $this->editingId = $category->id;
        $this->name = $category->name;
        $this->slug = $category->slug;
        $this->type = $category->type;
        $this->description = $category->description;
        $this->is_active = $category->is_active ? '1' : '0';

        $this->resetValidation();
        $this->showModal = true;
    }

    public function save(): void
    {
        if (blank($this->slug)) {
            $this->slug = Str::slug($this->name);
        }

        $validated = $this->validate();

        $validated['slug'] = Str::slug($validated['slug']);
        $validated['is_active'] = (bool) $validated['is_active'];

        SupplyCategory::updateOrCreate(
            ['id' => $this->editingId],
            $validated
        );

        session()->flash(
            'success',
            $this->editingId
                ? 'Supply category updated successfully.'
                : 'Supply category created successfully.'
        );

        $this->showModal = false;
        $this->resetForm();
    }

    public function toggleStatus(int $id): void
    {
        $category = SupplyCategory::findOrFail($id);

        $category->update([
            'is_active' => ! $category->is_active,
        ]);

        session()->flash('success', 'Supply category status updated.');
    }

    public function delete(int $id): void
    {
        SupplyCategory::findOrFail($id)->delete();

        session()->flash('success', 'Supply category deleted successfully.');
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
            'name',
            'slug',
            'description',
        ]);

        $this->type = 'ammunition';
        $this->is_active = '1';

        $this->resetValidation();
    }

    public function render()
    {
        $categories = SupplyCategory::query()
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('name', 'like', '%' . $this->search . '%')
                        ->orWhere('slug', 'like', '%' . $this->search . '%')
                        ->orWhere('description', 'like', '%' . $this->search . '%');
                });
            })
            ->when($this->typeFilter, function ($query) {
                $query->where('type', $this->typeFilter);
            })
            ->when($this->statusFilter !== '', function ($query) {
                $query->where('is_active', $this->statusFilter);
            })
            ->latest()
            ->paginate(10);

        return view('livewire.supplies.supply-category-livewire', [
            'categories' => $categories,
            'totalCategories' => SupplyCategory::count(),
            'activeCategories' => SupplyCategory::where('is_active', true)->count(),
            'inactiveCategories' => SupplyCategory::where('is_active', false)->count(),
            'ammunitionCategories' => SupplyCategory::where('type', 'ammunition')->count(),
        ]);
    }
}
