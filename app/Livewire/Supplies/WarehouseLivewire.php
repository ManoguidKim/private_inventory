<?php

namespace App\Livewire\Supplies;

use App\Models\Supplies\Warehouse;
use Illuminate\Validation\Rule;
use Livewire\Component;
use Livewire\WithPagination;

class WarehouseLivewire extends Component
{
    use WithPagination;

    public $search = '';
    public $typeFilter = '';
    public $statusFilter = '';

    public $showModal = false;
    public $editingId = null;

    public $code = '';
    public $name = '';
    public $type = 'armory';
    public $location = '';
    public $address = '';
    public $contact_number = '';
    public $is_active = '1';
    public $remarks = '';

    protected function rules()
    {
        return [
            'code' => [
                'required',
                'string',
                'max:255',
                Rule::unique('warehouses', 'code')->ignore($this->editingId),
            ],
            'name' => ['required', 'string', 'max:255'],
            'type' => ['required', 'in:armory,depot,satellite,field,other'],
            'location' => ['nullable', 'string', 'max:255'],
            'address' => ['nullable', 'string'],
            'contact_number' => ['nullable', 'string', 'max:255'],
            'is_active' => ['required', 'in:0,1'],
            'remarks' => ['nullable', 'string'],
        ];
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function openCreateModal()
    {
        $this->resetForm();
        $this->showModal = true;
    }

    public function openEditModal($id)
    {
        $warehouse = Warehouse::findOrFail($id);

        $this->editingId = $warehouse->id;
        $this->code = $warehouse->code;
        $this->name = $warehouse->name;
        $this->type = $warehouse->type;
        $this->location = $warehouse->location;
        $this->address = $warehouse->address;
        $this->contact_number = $warehouse->contact_number;
        $this->is_active = $warehouse->is_active ? '1' : '0';
        $this->remarks = $warehouse->remarks;

        $this->resetValidation();
        $this->showModal = true;
    }

    public function save()
    {
        $validated = $this->validate();

        $validated['is_active'] = (bool) $validated['is_active'];

        Warehouse::updateOrCreate(
            ['id' => $this->editingId],
            $validated
        );

        session()->flash(
            'success',
            $this->editingId ? 'Warehouse updated successfully.' : 'Warehouse created successfully.'
        );

        $this->showModal = false;
        $this->resetForm();
    }

    public function toggleStatus($id)
    {
        $warehouse = Warehouse::findOrFail($id);
        $warehouse->update([
            'is_active' => ! $warehouse->is_active,
        ]);

        session()->flash('success', 'Warehouse status updated.');
    }

    public function delete($id)
    {
        Warehouse::findOrFail($id)->delete();

        session()->flash('success', 'Warehouse deleted successfully.');
    }

    public function resetForm()
    {
        $this->reset([
            'editingId',
            'code',
            'name',
            'location',
            'address',
            'contact_number',
            'remarks',
        ]);

        $this->type = 'armory';
        $this->is_active = '1';

        $this->resetValidation();
    }

    public function closeModal()
    {
        $this->showModal = false;
        $this->resetForm();
    }

    public function render()
    {
        $warehouses = Warehouse::query()
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('code', 'like', '%' . $this->search . '%')
                        ->orWhere('name', 'like', '%' . $this->search . '%')
                        ->orWhere('location', 'like', '%' . $this->search . '%')
                        ->orWhere('contact_number', 'like', '%' . $this->search . '%');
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

        $totalWarehouses = Warehouse::count();
        $activeWarehouses = Warehouse::where('is_active', true)->count();
        $inactiveWarehouses = Warehouse::where('is_active', false)->count();
        $armoryWarehouses = Warehouse::where('type', 'armory')->count();

        return view('livewire.supplies.warehouse-livewire', compact(
            'warehouses',
            'totalWarehouses',
            'activeWarehouses',
            'inactiveWarehouses',
            'armoryWarehouses'
        ));
    }
}
