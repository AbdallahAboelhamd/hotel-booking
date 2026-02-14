<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ApiResponseController extends Controller
{
    public function hello(){
        $name = "Abdo";
        $stack = "Backend";
        return response()->json([
            "Status" => true,
            "Message" => "data has been sent",
            "data" =>[
               "name" => $name,
               "stack" => $stack
            ]
        ], 404);
    }
}
