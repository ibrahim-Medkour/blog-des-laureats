<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Contracts\View\View;



class SommeController extends Controller
{
    public function calculer(int $x, int $y):view
    {
        $somme = $x + $y;
        return view("somme", [
            "x" => $x,
            "y" => $y,
            'somme' => $somme
        ]);

    }
}
