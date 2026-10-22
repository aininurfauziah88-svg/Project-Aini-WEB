<?php

namespace App\Http\Controllers;

use App\Models\DigitalArt;

class DigitalArtController extends Controller
{
    public function home()
    {
        $arts = DigitalArt::latest()->take(3)->get();

        return view('page.home', compact('arts'));
    }

    public function index()
    {
        $arts = DigitalArt::all();

        return view('gallery.index', compact('arts'));
    }

    public function show($id)
    {
        $art = DigitalArt::findOrFail($id);

        return view('gallery.show', compact('art'));
    }

    public function about()
    {
        return view('page.about');
    }

    public function contact()
    {
        return view('page.contact');
    }
}
