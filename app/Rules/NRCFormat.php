<?php

namespace App\Rules;

use Illuminate\Contracts\Validation\Rule;

class NRCFormat implements Rule
{
    public function passes($attribute, $value)
    {
        // Regex for the NRC format
        $pattern = '/^[0-9]{1,2}\/[A-Za-z]{3,7}\([A-Z]\)[0-9]{6}$/';

        return preg_match($pattern, $value);
    }

    public function message()
    {
        return 'The :attribute format is invalid. The correct format is xx/xxxxxx(x)xxxxxx';
    }
}
