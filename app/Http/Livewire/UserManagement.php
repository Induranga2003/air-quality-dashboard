<?php

namespace App\Http\Livewire;

use Livewire\Component;
use App\Models\User;  // Import the User model

class UserManagement extends Component
{
    // Public property to hold users data
    public $users;
    public $selectedRole = 'user';

    // Mount method to load all users initially
    public function mount()
    {
        $this->users = User::all();  // Fetch all users
    }

    // Method to assign a role to a user
    public function assignRole($userId, $role)
    {
        $user = User::find($userId);  // Find the user by ID

        if ($user) {
            $user->role = $role;  // Assign the new role
            $user->save();  // Save the changes
            $this->users = User::all(); // Refresh the users list
        } else {
            session()->flash('error', 'User not found.');
        }
    }

    // Render method to display the component's view
    public function render()
    {
        return view('livewire.user-management');
    }
}
