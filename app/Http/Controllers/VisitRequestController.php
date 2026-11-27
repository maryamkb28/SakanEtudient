<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class VisitRequestController extends Controller
{
    // Mes demandes de visite
    public function index(Request $request)
    {
        $requests = DB::table('visit_requests')
            ->join('listings', 'listings.id', '=', 'visit_requests.listing_id')
            ->where('visit_requests.student_id', $request->user()->id)
            ->orderByDesc('visit_requests.created_at')
            ->select('visit_requests.*', 'listings.title as listing_title', 'listings.city', 'listings.neighborhood', 'listings.price')
            ->get();

        return view('requests.index', compact('requests'));
    }

    // Envoyer une demande depuis la page d'une annonce
    public function store(Request $request)
    {
        $data = $request->validate([
            'listing_id'    => ['required', 'integer'],
            'proposed_date' => ['required', 'date', 'after_or_equal:today'],
            'message'       => ['nullable', 'string', 'max:500'],
        ], [
            'proposed_date.required'       => 'Choisissez une date de visite.',
            'proposed_date.date'           => 'La date n\'est pas valide.',
            'proposed_date.after_or_equal' => 'La date doit être aujourd\'hui ou plus tard.',
            'message.max'                  => 'Le message est trop long (500 caractères maximum).',
        ]);

        $listing = DB::table('listings')
            ->where('id', $data['listing_id'])
            ->where('status', 'approved')
            ->first();
        abort_if(! $listing, 404);
        abort_if((int) $listing->user_id === (int) $request->user()->id, 403);

        DB::table('visit_requests')->insert([
            'listing_id'    => $listing->id,
            'student_id'    => $request->user()->id,
            'proposed_date' => $data['proposed_date'],
            'message'       => $data['message'] ?? null,
            'status'        => 'pending',
            'created_at'    => now(),
            'updated_at'    => now(),
        ]);

        return redirect()->route('requests.index')->with('status', 'Votre demande de visite a été envoyée.');
    }

    // Annuler une demande encore en attente
    public function destroy(Request $request, int $id)
    {
        DB::table('visit_requests')
            ->where('id', $id)
            ->where('student_id', $request->user()->id)
            ->where('status', 'pending')
            ->delete();

        return redirect()->route('requests.index')->with('status', 'Demande annulée.');
    }
}
