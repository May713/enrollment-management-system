<?php

namespace App\Http\Requests;

use App\Rules\NRCFormat;
use Illuminate\Foundation\Http\FormRequest;

class EntranceImportRequest extends FormRequest
{
    public function rules()
    {
        return [
            'entrance_file' => 'required|mimes:xlsx,xls|max:2048', // Validate file upload
           
        ];
    }

    public function messages()
    {
        return [
            'entrance_file.required' => 'Excel file is required.',
            'entrance_file.mimes' => 'Uploaded file must be a valid Excel file (xlsx, xls).',
            'entrance_file.max' => 'Uploaded file may not be larger than 2048 KB.',
        ];
    }

    public function authorize()
    {
        return true; // Ensure authorization logic if needed
    }
}