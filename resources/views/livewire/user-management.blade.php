<div>
    <ul>
        @foreach($users as $user)
            <li>
                {{ $user->name }} - {{ $user->role }}
                <button wire:click="assignRole({{ $user->id }}, 'admin')">Assign Admin</button>
            </li>
        @endforeach
    </ul>
</div>
