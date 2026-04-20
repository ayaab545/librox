<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserController extends Controller
{
    function index()
    {
        $users=[
         ['id'=>1,'name'=>"ahmad"],
         ['id'=>2,'name'=>"omar"],
         ['id'=>3,'name'=>"khaled"],

        ];
        return response()->json($users); 
        
    }
    public function CheckUse($id)
    {
        return response()->json($id);
    }
}
