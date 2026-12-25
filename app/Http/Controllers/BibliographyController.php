<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;

class BibliographyController extends Controller
{
    public function index(): View
    {
        return view('pages.bibliography');
    }
}