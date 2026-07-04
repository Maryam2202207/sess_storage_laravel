<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SessionController extends Controller
{
    //
       public function store()
    {
        session()->put('name', 'Maryam');

        return "Session Saved Successfully";
    }

    public function show()
    {
        return session()->get('name');
    }
}
