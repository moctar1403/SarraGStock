<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class EncaissementController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('encaissements.index');
    }
     /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('encaissements.create');
    }

}
