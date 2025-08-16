<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class AdminAppLayout extends Component
{
    public array $navItems = [];

    /**
     * Create a new component instance.
     */
    public function __construct()
    {
        $navItems = [
            [
                'url' => route('dashboard'),
                'icon' => 'bx bx-home-circle',
                'label' => 'Dashboard',
                'key' => 't-dashboards',
            ],
            [
                'url' => route('user.index'),
                'icon' => 'bx bx-user',
                'label' => 'Pengguna',
                'key' => 't-users',
            ]
        ];

        $this->navItems = $navItems;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('layouts.admin-app', [
            'navItems' => $this->navItems,
        ]);
    }
}
