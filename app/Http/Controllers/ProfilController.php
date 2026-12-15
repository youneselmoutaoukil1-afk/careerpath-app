<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProfilController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        // Relations (C4) : les CV et les tests de l'étudiant
        $cvs = $user->cvs()->with('poste')->get();
        $tests = $user->tests()->with('poste')->orderBy('created_at', 'desc')->get();

        return view('profil', compact('user', 'cvs', 'tests'));
    }
}
