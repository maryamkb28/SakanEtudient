<?php

namespace App\Http\Controllers;

use App\Models\Candidature;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index()
    {
        $candidatures = Candidature::with('etudiant', 'documents')->latest()->get();
        return view('admin.candidatures', compact('candidatures'));
    }

    public function valider(Candidature $candidature)
    {
        $candidature->update(['statut' => 'validee']);
        return back()->with('success', 'Candidature validée.');
    }

    public function rejeter(Candidature $candidature)
    {
        $candidature->update(['statut' => 'rejetee']);
        return back()->with('success', 'Candidature rejetée.');
    }

    public function notes(Request $request, Candidature $candidature)
    {
        $request->validate([
            'note_ecrit' => 'nullable|numeric|min:0|max:20',
            'note_oral'  => 'nullable|numeric|min:0|max:20',
        ]);
        $candidature->update($request->only('note_ecrit', 'note_oral'));
        return back()->with('success', 'Notes enregistrées.');
    }
}
