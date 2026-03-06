<?php

namespace App\Livewire\Admin\Users;

use App\Models\User;
use Livewire\Attributes\Locked;
use Livewire\Component;
use Spatie\Permission\Models\Role;

class EditUserComponent extends Component
{
    #[Locked]
    public $userId = null;

    public $name;
    public $email;
    public $phone;
    public $role;

    public function mount()
    {
        $user = User::findOrFail($this->userId);

        $this->name = $user->name;
        $this->email = $user->email;
        $this->phone = $user->phone;
        $this->role = $user->roles->first()->name;

    }

    public function render()
    {
        $roles = Role::query()
            ->whereNotIn('name', ['tenant', 'landlord'])
            ->get();
        return view('livewire.admin.users.edit-user-component', compact('roles'));
    }

    public function submit()
    {
        $this->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|numeric',
            'role' => 'required|exists:roles,name',
        ]);

        \DB::transaction(function () {
            $user = User::findOrFail($this->userId);
            $user->update([
                'name' => $this->name,
                'email' => $this->email,
                'phone' => $this->phone,
            ]);

            $user->syncRoles([$this->role]);
        });

        return redirect()->route('admin.users-management.index')
            ->with('success', __('User updated successfully.'));

    }
}
