<?php

namespace App\View\Components\Utils;

use Illuminate\View\Component;

class Link extends Component
{
    public $class;
    public $url;
    public $name;
    public $type;
    public $title;
    /**
     * Create a new component instance.
     *
     * @return void
     */
    public function __construct($attrs = array())
    {
        $this->class = $attrs['class'] ?? '';
        $this->url = $attrs['url'] ?? '';
        $this->name = $attrs['name'] ?? '';
        $this->type = $attrs['type'] ?? '';
        $this->title = $attrs['title'] ?? '';
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\Contracts\View\View|\Closure|string
     */
    public function render()
    {
        return view('components.utils.link');
    }
}
