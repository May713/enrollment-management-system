<?php

namespace App\Http\Controllers\Dashboard;

use Service\Dashboard\Service;
use App\Http\Controllers\Controller;
use Domain\Application\Usecases\Dashboard\Usecase;

class NewController extends Controller
{
   
    private $service;
    private $base_path = "pages.dashboard.";

    public function __construct(Service $service)
    {
        $this->service = $service;
    }
    
    public function index()
    {  
        $data=$this->service->showDashboard();
        
        // return view('dashboard', ['studentCount' => $studentCount]);
        // dd("Hi");
        return viewPath($this->base_path.'index',['data' => $data  ]);
    }
    /**
     * dashboard index
     */

}
