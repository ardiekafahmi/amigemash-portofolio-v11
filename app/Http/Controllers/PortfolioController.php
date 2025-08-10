<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;

class PortfolioController extends Controller
{
    public function welcome()
    {
        return Inertia::render('Welcome', [
            'name' => 'Ardieka Fahmi Radhitya (AMIGEMASH)'
        ]);
    }
}
