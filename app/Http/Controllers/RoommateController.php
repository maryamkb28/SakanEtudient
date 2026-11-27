<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RoommateController extends Controller
{
    public function index(Request $request)
    {
        $posts = DB::table('roommate_posts')
            ->join('users', 'users.id', '=', 'roommate_posts.user_id')
            ->leftJoin('establishments', 'establishments.id', '=', 'roommate_posts.establishment_id')
            ->where('roommate_posts.is_active', true)
            ->when($request->filled('city'), fn ($q) => $q->where('roommate_posts.city', $request->city))
            ->orderByDesc('roommate_posts.created_at')
            ->select(
                'roommate_posts.*',
                'users.name as user_name',
                'users.phone as user_phone',
                'establishments.name as establishment_name'
            )
            ->paginate(9)
            ->withQueryString()
            ->through(function ($post) {
                $post->whatsapp = $this->whatsapp(
                    $post->user_phone,
                    'Bonjour, j\'ai vu votre annonce de colocation sur SakanEtudiant.'
                );
                return $post;
            });

        $establishments = DB::table('establishments')->orderBy('city')->orderBy('name')->get(['id', 'name', 'city']);
        $cities = $establishments->pluck('city')->unique()->sort()->values();

        return view('roommates.index', compact('posts', 'establishments', 'cities'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'city'             => ['required', 'string', 'max:100'],
            'establishment_id' => ['nullable', 'integer', 'exists:establishments,id'],
            'budget'           => ['required', 'integer', 'min:0', 'max:100000'],
            'gender_pref'      => ['required', 'in:any,female,male'],
            'description'      => ['required', 'string', 'max:600'],
        ], [
            'city.required'        => 'Choisissez une ville.',
            'budget.required'      => 'Indiquez votre budget.',
            'budget.integer'       => 'Le budget doit être un nombre.',
            'description.required' => 'Décrivez ce que vous cherchez.',
            'description.max'      => 'La description est trop longue (600 caractères maximum).',
        ]);

        DB::table('roommate_posts')->insert([
            'user_id'          => $request->user()->id,
            'city'             => $data['city'],
            'establishment_id' => $data['establishment_id'] ?? null,
            'budget'           => $data['budget'],
            'gender_pref'      => $data['gender_pref'],
            'description'      => $data['description'],
            'is_active'        => true,
            'created_at'       => now(),
            'updated_at'       => now(),
        ]);

        return redirect()->route('roommates.index')->with('status', 'Votre annonce de colocation est publiée.');
    }

    public function destroy(Request $request, int $id)
    {
        DB::table('roommate_posts')
            ->where('id', $id)
            ->where('user_id', $request->user()->id)
            ->delete();

        return redirect()->route('roommates.index')->with('status', 'Annonce supprimée.');
    }

    // 0612345678 devient https://wa.me/212612345678?text=...
    private function whatsapp(?string $phone, string $text): ?string
    {
        if (empty($phone)) {
            return null;
        }

        $digits = preg_replace('/\D+/', '', $phone);
        if (str_starts_with($digits, '0')) {
            $digits = '212' . substr($digits, 1);
        }

        return 'https://wa.me/' . $digits . '?text=' . rawurlencode($text);
    }
}
