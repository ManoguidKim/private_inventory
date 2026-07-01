<?php

namespace App\Livewire;

use Illuminate\Validation\Rule;
use Livewire\Component;
use Livewire\WithPagination;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolesPermissions extends Component
{
    use WithPagination;

    public string $search = '';
    public string $guardFilter = '';

    public bool $showModal = false;
    public ?int $editingId = null;

    public string $name = '';
    public string $guard_name = 'web';
    public array $selectedPermissions = [];

    protected function rules(): array
    {
        return [
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('roles', 'name')
                    ->where('guard_name', $this->guard_name)
                    ->ignore($this->editingId),
            ],
            'guard_name' => ['required', 'string', 'max:255'],
            'selectedPermissions' => ['array'],
            'selectedPermissions.*' => ['string', 'exists:permissions,name'],
        ];
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingGuardFilter(): void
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
        $role = Role::with('permissions')->findOrFail($id);

        $this->editingId = $role->id;
        $this->name = $role->name;
        $this->guard_name = $role->guard_name;
        $this->selectedPermissions = $role->permissions
            ->pluck('name')
            ->toArray();

        $this->resetValidation();
        $this->showModal = true;
    }

    public function save(): void
    {
        $validated = $this->validate();

        $role = Role::updateOrCreate(
            ['id' => $this->editingId],
            [
                'name' => $validated['name'],
                'guard_name' => $validated['guard_name'],
            ]
        );

        $permissions = Permission::query()
            ->where('guard_name', $this->guard_name)
            ->whereIn('name', $this->selectedPermissions)
            ->pluck('name')
            ->toArray();

        $role->syncPermissions($permissions);

        app(PermissionRegistrar::class)->forgetCachedPermissions();

        session()->flash(
            'success',
            $this->editingId
                ? 'Role updated successfully.'
                : 'Role created successfully.'
        );

        $this->showModal = false;
        $this->resetForm();
    }

    public function delete(int $id): void
    {
        $role = Role::findOrFail($id);

        if (strtolower($role->name) === 'super admin') {
            session()->flash('error', 'Super Admin role cannot be deleted.');
            return;
        }

        $role->delete();

        app(PermissionRegistrar::class)->forgetCachedPermissions();

        session()->flash('success', 'Role deleted successfully.');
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
            'selectedPermissions',
        ]);

        $this->guard_name = 'web';

        $this->resetValidation();
    }

    public function render()
    {
        $roles = Role::query()
            ->with('permissions')
            ->withCount('permissions')
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('name', 'like', '%' . $this->search . '%')
                        ->orWhereHas('permissions', function ($permissionQuery) {
                            $permissionQuery->where('name', 'like', '%' . $this->search . '%');
                        });
                });
            })
            ->when($this->guardFilter, function ($query) {
                $query->where('guard_name', $this->guardFilter);
            })
            ->orderBy('name')
            ->paginate(10);

        $permissions = Permission::query()
            ->when($this->guard_name, function ($query) {
                $query->where('guard_name', $this->guard_name);
            })
            ->orderBy('name')
            ->get();

        $groupedPermissions = $permissions->groupBy(function ($permission) {
            $group = explode('.', $permission->name)[0] ?? 'general';

            return ucwords(str_replace(['_', '-'], ' ', $group));
        });

        return view('livewire.roles-permissions', [
            'roles' => $roles,
            'permissions' => $permissions,
            'groupedPermissions' => $groupedPermissions,
            // 'totalRoles' => Role::count(),
            // 'totalPermissions' => Permission::count(),
            // 'rolesWithPermissions' => Role::has('permissions')->count(),
            // 'emptyRoles' => Role::doesntHave('permissions')->count(),
            'guards' => Role::query()
                ->select('guard_name')
                ->distinct()
                ->pluck('guard_name'),
        ]);
    }
}
