<?php

namespace App\View\Components;

use Illuminate\View\Component;

class Card extends Component
{
    public $title;
    public $count;
    public $suffix;

    public function __construct($title, $count, $suffix = null)
    {
        $this->title = $title;
        $this->count = $count;
        $this->suffix = $suffix;
    }

    public function render()
    {
        return view('components.card');
    }
}
