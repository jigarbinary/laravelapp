<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class FormController extends Controller
{
    //
    public function index(){
        $date = date('Y-m-d');
        return view('reg',compact('date'));

    }           

    public function form(Request $req)
    {
        echo "<pre>";
        print_r($req->all());
    }

}
