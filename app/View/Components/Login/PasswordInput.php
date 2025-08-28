<?php

namespace App\View\Components\Login;

use Illuminate\View\Component;

class PasswordInput extends Component
{
    public $id;
    public $class;
    public $name;
    public $value;
    public $placeholder;
    public $required;
    public $autocomplete;
    public $readOnly;
    public $disabled;
    public $parentClass;

    public function __construct($attrs = array())
    {
        $this->id = $attrs['id']?? '';
        $this->class = $attrs['class']?? '';
        $this->name = $attrs['name']?? '';
        $this->value = $attrs['value']?? '';
        $this->placeholder = !empty($attrs['placeholder'])?$attrs['placeholder'] : '';
        $this->required = !empty($attrs['required'])?$attrs['required'] : '';
        $this->autocomplete = !empty($attrs['autocomplete'])?$attrs['autocomplete'] : '';
        $this->readOnly = isset($attrs['readOnly']);
        $this->disabled = isset($attrs['disabled']);
        $this->parentClass = !empty($attrs['parentClass'])?$attrs['parentClass'] : '';
    }

    public function render()
    {
        return view('components.login.password-input');
    }
}