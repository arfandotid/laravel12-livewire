<?php

namespace App\Livewire\User;

use App\Models\User;
use Livewire\Attributes\Rule;
use Livewire\Component;

class Edit extends Component
{
    public $user_id;

    #[Rule('required')]
    public $name;

    public $email;

    #[Rule('nullable|min:8|confirmed')]
    public $password;

    #[Rule('nullable')]
    public $password_confirmation;

    public function rules()
    {
        return [
            'email' => 'required|email|unique:users,email,' . $this->user_id,
        ];
    }

    public $show = [
        'password' => false,
        'password_confirmation' => false,
    ];

    public function toggle($field)
    {
        $this->show[$field] = !$this->show[$field];
    }

    public function mount($id)
    {
        $user = User::find($id);

        $this->user_id = $user->id;
        $this->name = $user->name;
        $this->email = $user->email;
    }

    public function update()
    {
        $this->validate();

        // Create the user
        $user = User::findOrFail($this->user_id);
        $user->name = $this->name;
        $user->email = $this->email;

        if (!empty($this->password)) {
            $user->password = bcrypt($this->password);
        }

        $user->save();

        // Redirect to the user list with a success message
        $this->redirectRoute('user.index', navigate: true);
    }

    public function render()
    {
        return view('livewire.user.edit');
    }
}
