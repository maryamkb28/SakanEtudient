<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PageController extends Controller
{
    // Calculateur de budget
    public function budget()
    {
        return view('pages.budget');
    }

    // Guide de la ville (chiffres calculés à partir des annonces de la plateforme)
    public function guide(Request $request)
    {
        $cities = DB::table('establishments')->distinct()->orderBy('city')->pluck('city');
        $city = $request->query('city', $cities->first());

        $establishments = DB::table('establishments')->where('city', $city)->orderBy('name')->get();

        $base = DB::table('listings')
            ->where('status', 'approved')
            ->where('is_available', true)
            ->where('city', $city);

        $listingCount = (clone $base)->count();

        $byType = (clone $base)
            ->select('type', DB::raw('count(*) as total'), DB::raw('round(avg(price)) as avg_price'), DB::raw('min(price) as min_price'))
            ->groupBy('type')
            ->get();

        return view('pages.guide', compact('cities', 'city', 'establishments', 'listingCount', 'byType'));
    }

    public function help()
    {
        return view('pages.help');
    }

    // Notifications déduites des messages et des demandes (pas de table dédiée)
    public function notifications(Request $request)
    {
        $me = $request->user()->id;

        $messages = DB::table('messages')
            ->join('conversations', 'conversations.id', '=', 'messages.conversation_id')
            ->join('users as sender', 'sender.id', '=', 'messages.sender_id')
            ->join('listings', 'listings.id', '=', 'conversations.listing_id')
            ->where(function ($q) use ($me) {
                $q->where('conversations.student_id', $me)->orWhere('conversations.owner_id', $me);
            })
            ->where('messages.sender_id', '!=', $me)
            ->whereNull('messages.read_at')
            ->orderByDesc('messages.id')
            ->limit(20)
            ->select('messages.*', 'sender.name as sender_name', 'listings.title as listing_title')
            ->get();

        $updates = DB::table('visit_requests')
            ->join('listings', 'listings.id', '=', 'visit_requests.listing_id')
            ->where('visit_requests.student_id', $me)
            ->where('visit_requests.status', '!=', 'pending')
            ->orderByDesc('visit_requests.updated_at')
            ->limit(20)
            ->select('visit_requests.*', 'listings.title as listing_title')
            ->get();

        return view('pages.notifications', compact('messages', 'updates'));
    }
}
