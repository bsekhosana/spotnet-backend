<?php

namespace App\View\Components;

use Illuminate\View\Component;

class SweetAlert extends Component
{
    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\Contracts\View\View|\Closure|string
     */
    public function render()
    {
        if ($alert = \Session::get('sweetAlert')) {
            return view('components.sweetalert')->with(compact('alert'));
        }
    }
}
