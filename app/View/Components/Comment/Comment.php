<?php

namespace App\View\Components\Comment;

use Illuminate\View\Component;

class Comment extends Component
{
    public $actionUrl;
    public $app_id;
    public $commentFile;
    public $users;
    /**
     * Create a new component instance.
     *
     * @return void
     */
    public function __construct($attrs = array())
    {
        $this->actionUrl = $attrs['actionUrl'];
        $this->app_id = $attrs['app_id'];
        $this->commentFile = $attrs['commentFile'];
        $this->users = $attrs['users'];

    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\Contracts\View\View|\Closure|string
     */
    public function render()
    {
        return view('components.comment.comment');
    }
}
