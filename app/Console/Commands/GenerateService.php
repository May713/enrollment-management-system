<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class GenerateService extends Command
{
    protected $signature = 'generate:service {folder} {path} {name} {--functions=}';
//php artisan generate:service service/Backend Test Service --functions=testFunction
    protected $description = 'Generate a service class with specified functions';

    public function __construct()
    {
        parent::__construct();
    }

    public function handle()
    {
        $name = $this->argument('name');
        $path = $this->argument('path');
        $folder = $this->argument('folder');
        $namespace = 'App\\Service\\' . $path; 
        $folderPath = base_path($folder.'/'. $path);

        File::makeDirectory($folderPath, 0777, true, true);

        $filePath = $folderPath . '/' . $name . '.php';

       
        if (File::exists($filePath)) {
            $this->info("Service file {$name}.php already exists in {$path}. Adding new functions...");

           
            $existingContent = File::get($filePath);

           
            $position = strrpos($existingContent, '}');

          
            $functions = $this->option('functions');
            $functionDeclarations = '';
            if ($functions) {
                $functionNames = explode(',', $functions);
                foreach ($functionNames as $functionName) {
                    $functionDeclarations .= "\n    
                    /**
                     * Service: {$functionName}
                     */
                    public function {$functionName}()
                    {
                        //
                    }";
                }
            }

           
            $newContent = substr_replace($existingContent, $functionDeclarations . "\n\n", $position, 0);

          
            File::put($filePath, $newContent);

            $this->info("Functions added to {$name}.php successfully in {$path}!");
        } else {
           
            $functions = $this->option('functions');
            $functionDeclarations = '';
            if ($functions) {
                $functionNames = explode(',', $functions);
                foreach ($functionNames as $functionName) {
                    $functionDeclarations .= "\n    
                    /**
                     * Service: {$functionName}
                     */
                    public function {$functionName}()
                    {
                        //
                    }";
                }
            }

          
            $content = "<?php

            namespace {$namespace};

            class {$name}
            {
                {$functionDeclarations}
            }
            ";

            // Write content to the new file
            File::put($filePath, $content);

            $this->info("{$name}.php generated successfully in {$path}!");
        }
    }
}
