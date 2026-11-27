<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class FavoriteController extends Controller
{
    // Page "Mes favoris"
    public function index(Request $request)
    {
        $favorites = DB::table('favorites')
            ->join('listings', 'listings.id', '=', 'favorites.listing_id')
            ->leftJoin('establishments', 'establishments.id', '=', 'listings.establishment_id')
            ->where('favorites.user_id', $request->user()->id)
            ->orderByDesc('favorites.created_at')
            ->select('listings.*', 'establishments.name as establishment_name')
            ->get();

        return view('favorites.index', compact('favorites'));
    }

    // Bouton cœur : ajoute ou retire
    public function toggle(Request $request, int $listing)
    {
        abort_unless(DB::table('listings')->where('id', $listing)->exists(), 404);

        $query = DB::table('favorites')
            ->where('user_id', $request->user()->id)
            ->where('listing_id', $listing);

        if ($query->exists()) {
            $query->delete();
        } else {
            DB::table('favorites')->insert([
                'user_id'    => $request->user()->id,
                'listing_id' => $listing,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        return back();
    }
}
