<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SommeController extends Controller
{
    public function Somcalculer(int $x, int $y)
    {
        return view("nom-de-la-vue", [
            $sommes = $x + $y
        ]);

    }
}
