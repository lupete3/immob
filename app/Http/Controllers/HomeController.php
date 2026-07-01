<?php

namespace App\Http\Controllers;

use App\Models\Plot;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Affiche la page d'accueil de la vitrine publique.
     */
    public function index()
    {
        return view('welcome');
    }

    /**
     * Affiche les détails d'une parcelle spécifique sur la vitrine publique.
     */
    public function showPlot(string $reference)
    {
        $plot = Plot::where('reference', $reference)->firstOrFail();
        return view('showcase.show', compact('plot'));
    }
}
