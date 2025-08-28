<?php

namespace App\FileUpload;

use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class FileUpload
{

    public static function fileUpload($file, $path, $directory) 
    {
        $disk = "project_production";

        if(env('APP_ENV') == 'local') {
            $disk = 'local';
        }

        $file_content = $file->get();
        $original_name = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
        $file_extension = $file->extension();
        $file_name = strtolower(Str::random(10)). time() .'-'. str_replace_special($original_name);
        $directory = strtolower(str_replace(' ','_', $directory));
        $full_path = $path.'/'.$directory.'/'.$file_name.'.'.$file_extension;
        Storage::disk($disk)->put($full_path, $file_content);
        
        return $full_path;
    }
}