<?php

namespace App\Http\Controllers;

use App\Models\Poste;
use App\Models\Test;
use App\Models\User;

class AdminController extends Controller
{
    public function dashboard()
    {
        $nbEtudiants = User::where('role', 'user')->count();
        $nbTests = Test::where('statut', 'termine')->count();
        $moyenne = Test::where('statut', 'termine')->avg('note');

        $postes = Poste::withCount('tests')->get();

        return view('admin.dashboard', compact('nbEtudiants', 'nbTests', 'moyenne', 'postes'));
    }
}