<?php

namespace App\Livewire;

use Livewire\Component;

class OpenSource extends Component
{
    public function render()
    {
        return view('livewire.open-source')
            ->layout('components.layouts.app', [
                'title' => __('opensource.tab_title'),
            ]);
    }
}
