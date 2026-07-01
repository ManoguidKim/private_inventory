<?php

namespace App\Livewire;

use App\Models\Supplies\Warehouse;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Livewire\Component;
use Livewire\WithPagination;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class UserLivewire extends Component
{
    use WithPagination;

    public string $search = '';
    public string $statusFilter = '';
    public string $warehouseFilter = '';
    public string $roleFilter = '';

    public bool $showModal = false;
    public ?int $editingId = null;

    public string $name = '';
    public string $email = '';
    public string $password = '';
    public string $password_confirmation = '';
    public string $warehouse_id = '';
    public string $is_active = '1';
    public array $selectedRoles = [];

    protected function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],

            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($this->editingId),
            ],

            'password' => [
                $this->editingId ? 'nullable' : 'required',
                'string',
                'min:8',
                'confirmed',
            ],

            'warehouse_id' => ['nullable', 'exists:warehouses,id'],
            'is_active' => ['required', 'in:0,1'],

            'selectedRoles' => ['array'],
            'selectedRoles.*' => ['string', 'exists:roles,name'],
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

    public function updatingWarehouseFilter(): void
    {
        $this->resetPage();
    }

    public function updatingRoleFilter(): void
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
        $user = User::with('roles')->findOrFail($id);

        $this->editingId = $user->id;
        $this->name = $user->name;
        $this->email = $user->email;
        $this->warehouse_id = $user->warehouse_id ? (string) $user->warehouse_id : '';
        $this->is_active = $user->is_active ? '1' : '0';
        $this->selectedRoles = $user->roles->pluck('name')->toArray();

        $this->password = '';
        $this->password_confirmation = '';

        $this->resetValidation();
        $this->showModal = true;
    }

    public function save(): void
    {
        $validated = $this->validate();

        $data = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'warehouse_id' => $validated['warehouse_id'] ?: null,
            'is_active' => (bool) $validated['is_active'],
        ];

        if (filled($validated['password'])) {
            $data['password'] = Hash::make($validated['password']);
        }

        if ($this->editingId) {
            $user = User::findOrFail($this->editingId);
            $user->update($data);
        } else {
            $user = User::create($data);
        }

        $user->syncRoles($this->selectedRoles);

        app(PermissionRegistrar::class)->forgetCachedPermissions();

        session()->flash(
            'success',
            $this->editingId
                ? 'User updated successfully.'
                : 'User created successfully.'
        );

        $this->showModal = false;
        $this->resetForm();
    }

    public function toggleStatus(int $id): void
    {
        $user = User::findOrFail($id);
        // dd($user);
        if (auth()->user()->id === $user->id) {
            session()->flash('error', 'You cannot deactivate your own account.');
            return;
        }

        // dd(!$user->is_active);
        $user->update([
            'is_active' => !$user->is_active,
        ]);

        session()->flash('success', 'User status updated.');
    }

    public function delete(int $id): void
    {
        $user = User::findOrFail($id);

        if (auth()->user()->id === $user->id) {
            session()->flash('error', 'You cannot delete your own account.');
            return;
        }

        $user->delete();

        session()->flash('success', 'User deleted successfully.');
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
            'email',
            'password',
            'password_confirmation',
            'warehouse_id',
            'selectedRoles',
        ]);

        $this->is_active = '1';

        $this->resetValidation();
    }

    public function render()
    {
        $users = User::query()
            ->with(['warehouse', 'roles'])
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('name', 'like', '%' . $this->search . '%')
                        ->orWhere('email', 'like', '%' . $this->search . '%')
                        ->orWhereHas('warehouse', function ($warehouseQuery) {
                            $warehouseQuery->where('name', 'like', '%' . $this->search . '%')
                                ->orWhere('code', 'like', '%' . $this->search . '%');
                        })
                        ->orWhereHas('roles', function ($roleQuery) {
                            $roleQuery->where('name', 'like', '%' . $this->search . '%');
                        });
                });
            })
            ->when($this->statusFilter !== '', function ($query) {
                $query->where('is_active', $this->statusFilter);
            })
            ->when($this->warehouseFilter, function ($query) {
                $query->where('warehouse_id', $this->warehouseFilter);
            })
            ->when($this->roleFilter, function ($query) {
                $query->role($this->roleFilter);
            })
            ->latest()
            ->paginate(10);

        return view('livewire.user-livewire', [
            'users' => $users,
            'warehouses' => Warehouse::where('is_active', true)->orderBy('name')->get(),
            'roles' => Role::orderBy('name')->get(),
        ]);
    }
}
