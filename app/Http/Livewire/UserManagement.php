<?php

namespace App\Http\Livewire;

use Livewire\Component;
use App\Models\User;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;

class UserManagement extends Component
{
    use WithPagination;

    public $name;
    public $email;
    public $password;
    public $password_confirmation;
    public $role = 'admin';
    public $userId;
    public $editMode = false;
    public $searchQuery = '';
    public $confirmingUserDeletion = false;
    public $userToDelete;

    protected $rules = [
        'name' => 'required|string|max:255',
        'email' => 'required|email|max:255',
        'role' => 'required|in:admin',
    ];

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }

    public function create()
    {
        $this->resetValidation();
        $this->resetInputFields();
        $this->editMode = false;
    }

    public function store()
    {
        $this->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'role' => 'required|in:admin',
        ]);

        $user = User::create([
            'name' => $this->name,
            'email' => $this->email,
            'password' => Hash::make($this->password),
            'role' => $this->role,
        ]);

        $this->resetInputFields();
        session()->flash('message', 'User created successfully.');
    }

    public function edit($id)
    {
        $this->resetValidation();
        $user = User::findOrFail($id);
        $this->userId = $id;
        $this->name = $user->name;
        $this->email = $user->email;
        $this->role = $user->role;
        $this->editMode = true;
    }

    public function update()
    {
        $this->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $this->userId,
            'role' => 'required|in:admin',
        ]);

        if ($this->password) {
            $this->validate([
                'password' => ['required', 'confirmed', Rules\Password::defaults()],
            ]);
        }

        $user = User::findOrFail($this->userId);
        
        $userData = [
            'name' => $this->name,
            'email' => $this->email,
            'role' => $this->role,
        ];

        if ($this->password) {
            $userData['password'] = Hash::make($this->password);
        }

        $user->update($userData);

        $this->resetInputFields();
        session()->flash('message', 'User updated successfully.');
    }

    public function confirmUserDeletion($id)
    {
        $this->confirmingUserDeletion = true;
        $this->userToDelete = $id;
    }

    public function deleteUser()
    {
        $user = User::findOrFail($this->userToDelete);
        
        // Don't allow deleting yourself
        if ($user->id === auth()->id()) {
            session()->flash('error', "You cannot delete your own account.");
            $this->confirmingUserDeletion = false;
            $this->userToDelete = null;
            return;
        }
        
        $user->delete();
        $this->confirmingUserDeletion = false;
        $this->userToDelete = null;
        session()->flash('message', 'User deleted successfully.');
    }

    public function resetInputFields()
    {
        $this->name = '';
        $this->email = '';
        $this->password = '';
        $this->password_confirmation = '';
        $this->role = 'admin';
        $this->userId = null;
        $this->editMode = false;
    }

    public function render()
    {
        $query = User::query();
        
        if (!empty($this->searchQuery)) {
            $query->where(function($q) {
                $q->where('name', 'like', '%' . $this->searchQuery . '%')
                  ->orWhere('email', 'like', '%' . $this->searchQuery . '%');
            });
        }
        
        $users = $query->orderBy('name')->paginate(10);
        
        return view('livewire.user-management', [
            'users' => $users,
        ])->layout('layouts.admin', ['header' => 'User Management']);
    }
}
