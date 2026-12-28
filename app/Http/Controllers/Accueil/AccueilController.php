<?php

namespace App\Http\Controllers\Accueil;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AccueilController extends Controller
{
    public function index_equipes(){
        return view('equipes');
    }

    public function index_projets(){
        return view('projets');
    }

    public function index_portfolio(){
        return view('portefolio');
    }

    public function demande_devis(){
        return view('demande_projet');
    }
}
