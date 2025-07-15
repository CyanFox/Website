<?php

namespace App\Livewire;

use Illuminate\Support\Facades\Http;
use Livewire\Component;

class Projects extends Component
{
    public $projects = [];

    public function mount()
    {
        $this->projects = cache()->remember('github_projects', 3600, function () {
            $response = Http::get('https://api.github.com/users/CyanFox/repos', [
                'Accept' => 'application/vnd.github.v3+json',
                'User-Agent' => 'CyanFox-Website'
            ])->body();
            return json_decode($response, true);
        });
    }

    public function render()
    {
        return view('livewire.projects')
            ->layout('components.layouts.app', [
                'title' => __('projects.tab_title'),
            ]);
    }
}
