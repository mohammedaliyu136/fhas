<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    //
    public function index()
    {
        $facilities = \App\Models\Facility::where('is_approved', true)
            ->where('is_active', true)
            ->orderBy('is_featured', 'desc')
            ->latest()
            ->take(3)
            ->get();

        $equipment = \App\Models\Equipment::where('is_approved', true)
            ->where('is_active', true)
            ->orderBy('is_featured', 'desc')
            ->latest()
            ->take(4)
            ->get();

        return view('landing', compact('facilities', 'equipment'));
    }
}
