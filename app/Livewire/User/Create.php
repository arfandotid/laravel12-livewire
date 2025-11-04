<?php

namespace App\Livewire\User;

use App\Models\User;
use Livewire\Attributes\Rule;
use Livewire\Component;

class Create extends Component
{
    #[Rule('required')]
    public $name;

    #[Rule('required|email|unique:users,email')]
    public $email;

    #[Rule('required|min:8|confirmed')]
    public $password;

    #[Rule('required')]
    public $password_confirmation;

    public $show = [
        'password' => false,
        'password_confirmation' => false,
    ];

    public function toggle($field)
    {
        $this->show[$field] = !$this->show[$field];
    }

    public function store()
    {
        $this->validate();

        // Create the user
        $user = new User();
        $user->name = $this->name;
        $user->email = $this->email;
        $user->password = bcrypt($this->password);
        $user->save();

        // Redirect to the user list with a success message
        $this->redirectRoute('user.index', navigate: true);
    }

    public function render()
    {
        return view('livewire.user.create');
    }
}
