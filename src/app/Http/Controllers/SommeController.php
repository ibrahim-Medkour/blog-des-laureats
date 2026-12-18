<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;


class SommeController extends Controller
{
    public function calculer(int $x, int $y)
    {
        $sommes = $x + $y;
        return view("somme", [
            "x" => $x,
            "y" => $y,
            'somme' => $sommes
        ]);

    }
}
