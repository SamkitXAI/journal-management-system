<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PublicationController extends Controller
{
    public function home()
    {
       

        return view('publication.home'
    );
    }
}
