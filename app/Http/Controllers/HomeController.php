<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     *inbuilt not in used
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('home');
    }

    public function Admin(Request $req){
return view('middleware')->withMessage("Admin");
}
public function Dispatch(Request $req){
return view('middleware')->withMessage("Dispatch");
}
}
