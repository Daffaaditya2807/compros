<?php

namespace App\View\Components;

use Closure;
use App\Models\Company;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class LayoutAdmin extends Component
{
    public $company;
    public function __construct()
    {
        $this->company = Company::first();
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.layout-admin');
    }
}
