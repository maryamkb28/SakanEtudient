<?php

namespace App\Http\Controllers;

use App\Models\Candidature;
use App\Models\Document;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CandidatureController extends Controller
{
    public function index()
    {
        $candidatures = Candidature::where('etudiant_id', Auth::id())->get();
        return view('candidature.index', compact('candidatures'));
    }

    public function create()
    {
        return view('candidature.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'concours' => 'required|string|max:255',
        ]);

        Candidature::create([
            'etudiant_id' => Auth::id(),
            'concours'    => $request->concours,
        ]);

        return redirect()->route('dashboard')->with('success', 'Candidature envoyée !');
    }

    public function uploadDocument(Request $request, Candidature $candidature)
    {
        $request->validate([
            'type' => 'required|in:cin,diplome,releve_notes',
            'fichier' => 'required|file|mimes:pdf,jpg,jpeg,png|max:2048',
        ]);

        $path = $request->file('fichier')->store('documents', 'public');

        Document::create([
            'candidature_id' => $candidature->id,
            'type'           => $request->type,
            'chemin'         => $path,
        ]);

        return back()->with('success', 'Document ajouté.');
    }
}
