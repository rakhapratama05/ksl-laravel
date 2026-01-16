<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Branch; // <--- INI KUNCINYA! Baris ini wajib ada.

class HomeController extends Controller
{
    public function index()
    {
        // Karena baris 'use' di atas sudah ada, sekarang komputer tahu 'Branch' itu siapa.
        $branches = Branch::all(); 
        
        return view('welcome', compact('branches'));
    }
}