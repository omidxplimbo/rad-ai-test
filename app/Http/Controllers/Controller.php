<?php

namespace App\Http\Controllers;

use App\Http\Helper\PodAuthProvider;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;

class Controller extends BaseController
{
    /**
     * @OA\Info(title="RAD API", version="0.1")
     */
    use AuthorizesRequests, DispatchesJobs, ValidatesRequests;

    public function __construct()
    {
        PodAuthProvider::__()->auth();   
    }

    

}
