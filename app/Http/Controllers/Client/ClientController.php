<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ClientController extends Controller
{
    public function dashboard(){

        return view('Client.dashboard');
    }

    public function projets(){
        return view('Client.Projets.index');
    }

    public function details_projet(){
        return view('Client.Projets.details');
    }

    public function messages(){
        return view('Client.Messages.index');
    }

    public function factures(){
        return view('Client.Factures.index');
    }
}
