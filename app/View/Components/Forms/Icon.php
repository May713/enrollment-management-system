<?php

namespace App\View\Components\Forms;

use Illuminate\View\Component;

class Icon extends Component
{
    public $src;
    public $alt;
    public $text;

    /**
     * Create a new component instance.
     *
     * @return void
     */
    public function __construct($src, $alt, $text)
    {
        $this->src = $src;
        $this->alt = $alt;
        $this->text = $text;
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\View\View|string
     */
    public function render()
    {
        return view('components.forms.icon');
    }
}
