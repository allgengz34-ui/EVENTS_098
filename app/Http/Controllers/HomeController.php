<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    protected $redirectTo = '/events';

    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        return redirect($this->redirectTo);
    }
}
