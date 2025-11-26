<?php

namespace App\Livewire\Inventory;

use Livewire\Component;

class Workspace extends Component
{
    public function render()
    {
        return view('livewire.inventory.workspace')
            ->layout('layouts.app', [
                'header' => 'مدیریت موجودی',
            ]);
    }
}
