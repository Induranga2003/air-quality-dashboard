<?php

namespace App\Http\Livewire;

use Livewire\Component;
use App\Models\User;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;

class UserManagement extends Component
{
    use WithPagination;

    // Public properties
    public $name;
    public $email;
    public $password;
    public $password_confirmation;
    public $role = 'user';
    public $userId;
    public $editMode = false;
    public $confirmingUserDeletion = false;
    public $searchQuery = '';
    
    // Reset pagination when search query changes
    public function updatingSearchQuery()
    {
        $this->resetPage();
    }

    // Create a new user
    public function store()
    {
        $this->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => ['required', 'confirmed', Password::defaults()],
            'role' => 'required|in:admin,user',
        ]);

        User::create([
            'name' => $this->name,
            'email' => $this->email,
            'password' => Hash::make($this->password),
            'role' => $this->role,
        ]);

        session()->flash('message', 'User successfully created.');
        $this->reset(['name', 'email', 'password', 'password_confirmation', 'role']);
    }

    // Load user data for editing
    public function edit($id)
    {
        $this->userId = $id;
        $this->editMode = true;
        
        $user = User::findOrFail($id);
        $this->name = $user->name;
        $this->email = $user->email;
        $this->role = $user->role;
    }

    // Update a user
    public function update()
    {
        $this->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,'.$this->userId,
            'role' => 'required|in:admin,user',
            'password' => $this->password ? ['confirmed', Password::defaults()] : '',
        ]);

        $user = User::findOrFail($this->userId);
        
        $userData = [
            'name' => $this->name,
            'email' => $this->email,
            'role' => $this->role,
        ];
        
        if (!empty($this->password)) {
            $userData['password'] = Hash::make($this->password);
        }
        
        $user->update($userData);

        session()->flash('message', 'User successfully updated.');
        $this->reset(['name', 'email', 'password', 'password_confirmation', 'role', 'userId', 'editMode']);
    }

    // Reset form to create mode
    public function create()
    {
        $this->reset(['name', 'email', 'password', 'password_confirmation', 'role', 'userId', 'editMode']);
    }
    
    // Confirm user deletion
    public function confirmUserDeletion($id)
    {
        $this->confirmingUserDeletion = $id;
    }
    
    // Delete a user
    public function deleteUser()
    {
        // Don't allow deleting yourself
        if ($this->confirmingUserDeletion == auth()->id()) {
            session()->flash('error', 'You cannot delete your own account.');
            $this->confirmingUserDeletion = false;
            return;
        }
        
        $user = User::findOrFail($this->confirmingUserDeletion);
        $user->delete();
        
        session()->flash('message', 'User successfully deleted.');
        $this->confirmingUserDeletion = false;
    }

    // Get users based on search query
    public function render()
    {
        $searchTerm = '%'.$this->searchQuery.'%';
        
        $users = User::where('name', 'like', $searchTerm)
                    ->orWhere('email', 'like', $searchTerm)
                    ->paginate(10);
                    
        return view('livewire.user-management', [
            'users' => $users,
        ])->layout('layouts.app');
    }
}
