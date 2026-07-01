<?php

namespace App\Livewire\Supplies\Supplier;

use App\Models\Supplies\Supplier;
use Illuminate\Validation\Rule;
use Livewire\Component;
use Livewire\WithPagination;

class SupplierLivewire extends Component
{
    use WithPagination;

    public string $search = '';
    public string $statusFilter = '';

    public bool $showModal = false;
    public ?int $editingId = null;

    public string $name = '';
    public ?string $contact_person = null;
    public ?string $phone = null;
    public ?string $email = null;
    public ?string $address = null;
    public string $is_active = '1';
    public ?string $remarks = null;

    protected function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'contact_person' => ['nullable', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:255'],

            'email' => [
                'nullable',
                'email',
                'max:255',
                Rule::unique('suppliers', 'email')->ignore($this->editingId),
            ],

            'address' => ['nullable', 'string'],
            'is_active' => ['required', 'in:0,1'],
            'remarks' => ['nullable', 'string'],
        ];
    }

    public function updatingSearch(): void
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
        $supplier = Supplier::findOrFail($id);

        $this->editingId = $supplier->id;
        $this->name = $supplier->name;
        $this->contact_person = $supplier->contact_person;
        $this->phone = $supplier->phone;
        $this->email = $supplier->email;
        $this->address = $supplier->address;
        $this->is_active = $supplier->is_active ? '1' : '0';
        $this->remarks = $supplier->remarks;

        $this->resetValidation();
        $this->showModal = true;
    }

    public function save(): void
    {
        $validated = $this->validate();

        $validated['is_active'] = (bool) $validated['is_active'];

        Supplier::updateOrCreate(
            ['id' => $this->editingId],
            $validated
        );

        session()->flash(
            'success',
            $this->editingId
                ? 'Supplier updated successfully.'
                : 'Supplier created successfully.'
        );

        $this->showModal = false;
        $this->resetForm();
    }

    public function toggleStatus(int $id): void
    {
        $supplier = Supplier::findOrFail($id);

        $supplier->update([
            'is_active' => ! $supplier->is_active,
        ]);

        session()->flash('success', 'Supplier status updated.');
    }

    public function delete(int $id): void
    {
        Supplier::findOrFail($id)->delete();

        session()->flash('success', 'Supplier deleted successfully.');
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
            'contact_person',
            'phone',
            'email',
            'address',
            'remarks',
        ]);

        $this->is_active = '1';

        $this->resetValidation();
    }

    public function render()
    {
        $suppliers = Supplier::query()
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('name', 'like', '%' . $this->search . '%')
                        ->orWhere('contact_person', 'like', '%' . $this->search . '%')
                        ->orWhere('phone', 'like', '%' . $this->search . '%')
                        ->orWhere('email', 'like', '%' . $this->search . '%')
                        ->orWhere('address', 'like', '%' . $this->search . '%');
                });
            })
            ->when($this->statusFilter !== '', function ($query) {
                $query->where('is_active', $this->statusFilter);
            })
            ->latest()
            ->paginate(15);

        return view('livewire.supplies.supplier.supplier-livewire', [
            'suppliers' => $suppliers
        ]);
    }
}
