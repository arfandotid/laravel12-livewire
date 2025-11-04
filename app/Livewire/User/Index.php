<?php

namespace App\Livewire\User;

use App\Models\User;
use Livewire\Component;

class Index extends Component
{
    protected $listeners = [
        'confirm-delete' => 'destroy',
    ];

    public function destroy($id)
    {
        $user = User::find($id);

        if ($user) {
            $user->delete();
        }

        $this->redirectRoute('user.index', navigate: true);
    }


    public function render()
    {
        return view('livewire.user.index');
    }
}
