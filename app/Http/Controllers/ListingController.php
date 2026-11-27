<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ListingController extends Controller
{
    // Liste + recherche avec filtres
    public function index(Request $request)
    {
        $query = DB::table('listings')
            ->leftJoin('establishments', 'establishments.id', '=', 'listings.establishment_id')
            ->where('listings.status', 'approved')
            ->where('listings.is_available', true)
            ->select('listings.*', 'establishments.name as establishment_name');

        $query->when($request->filled('establishment'), fn ($q) =>
            $q->where('listings.establishment_id', (int) $request->establishment));

        $query->when($request->filled('city'), fn ($q) =>
            $q->where('listings.city', $request->city));

        $query->when($request->filled('type'), fn ($q) =>
            $q->where('listings.type', $request->type));

        $query->when($request->filled('min_price'), fn ($q) =>
            $q->where('listings.price', '>=', (int) $request->min_price));

        $query->when($request->filled('max_price'), fn ($q) =>
            $q->where('listings.price', '<=', (int) $request->max_price));

        $query->when($request->filled('q'), fn ($q) =>
            $q->where(function ($w) use ($request) {
                $w->where('listings.title', 'like', '%' . $request->q . '%')
                  ->orWhere('listings.neighborhood', 'like', '%' . $request->q . '%');
            }));

        match ($request->sort) {
            'price_asc'  => $query->orderBy('listings.price'),
            'price_desc' => $query->orderByDesc('listings.price'),
            default      => $query->orderByDesc('listings.created_at'),
        };

        $listings = $query->paginate(9)->withQueryString();

        $favoriteIds = $request->user()
            ? DB::table('favorites')->where('user_id', $request->user()->id)->pluck('listing_id')->all()
            : [];

        // Tous les établissements (groupés par ville dans la vue) et toutes les villes
        $establishments = DB::table('establishments')->orderBy('city')->orderBy('name')->get(['id', 'name', 'city']);

        $cities = $establishments->pluck('city')
            ->merge(DB::table('listings')->where('status', 'approved')->distinct()->pluck('city'))
            ->filter()->unique()->sort()->values();

        // Nombre d'annonces disponibles par ville
        $listingCounts = DB::table('listings')
            ->where('status', 'approved')->where('is_available', true)
            ->select('city', DB::raw('count(*) as total'))
            ->groupBy('city')->pluck('total', 'city');

        return view('listings.index', compact('listings', 'favoriteIds', 'cities', 'establishments', 'listingCounts'));
    }

    // Page détail d'une annonce
    public function show(Request $request, int $id)
    {
        $listing = DB::table('listings')
            ->leftJoin('establishments', 'establishments.id', '=', 'listings.establishment_id')
            ->leftJoin('users', 'users.id', '=', 'listings.user_id')
            ->where('listings.id', $id)
            ->where('listings.status', 'approved')
            ->select(
                'listings.*',
                'establishments.name as establishment_name',
                'users.name as owner_name',
                'users.phone as owner_phone'
            )
            ->first();

        abort_if(! $listing, 404);

        $isFavorite = $request->user()
            ? DB::table('favorites')->where('user_id', $request->user()->id)->where('listing_id', $id)->exists()
            : false;

        // Lien WhatsApp : 0612345678 devient 212612345678
        $whatsapp = null;
        if (! empty($listing->owner_phone)) {
            $digits = preg_replace('/\D+/', '', $listing->owner_phone);
            if (str_starts_with($digits, '0')) {
                $digits = '212' . substr($digits, 1);
            }
            $text = "Bonjour, je suis intéressé(e) par votre annonce « {$listing->title} » sur SakanEtudiant.";
            $whatsapp = 'https://wa.me/' . $digits . '?text=' . rawurlencode($text);
        }

        return view('listings.show', compact('listing', 'isFavorite', 'whatsapp'));
    }
}

/* Routes à avoir dans routes/web.php (ajoute la 2e ligne) :

Route::get('/logements', [ListingController::class, 'index'])->name('listings.index');
Route::get('/logements/{id}', [ListingController::class, 'show'])->whereNumber('id')->name('listings.show');
*/
