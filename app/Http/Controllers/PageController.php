<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    public function howItWorks()
    {
        return view('pages.como-funciona');
    }

    public function forProfessionals()
    {
        return view('pages.para-profesionales');
    }

    public function whyWeExist()
    {
        return view('pages.por-que-existimos');
    }

    public function emergencyHelp()
    {
        return view('pages.ayuda-inmediata');
    }

    public function privacy()
    {
        return view('pages.privacidad');
    }

    public function terms()
    {
        return view('pages.terminos');
    }

    public function contact()
    {
        return view('pages.contacto');
    }
}
