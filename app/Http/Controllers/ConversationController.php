<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ConversationController extends Controller
{
    // Liste des conversations de l'utilisateur
    public function index(Request $request)
    {
        $me = $request->user()->id;

        $conversations = DB::table('conversations')
            ->join('listings', 'listings.id', '=', 'conversations.listing_id')
            ->join('users as student', 'student.id', '=', 'conversations.student_id')
            ->join('users as owner', 'owner.id', '=', 'conversations.owner_id')
            ->where(function ($q) use ($me) {
                $q->where('conversations.student_id', $me)->orWhere('conversations.owner_id', $me);
            })
            ->select(
                'conversations.*',
                'listings.title as listing_title',
                'student.name as student_name',
                'owner.name as owner_name'
            )
            ->selectSub(
               DB::table('messages')->select('content')
                    ->whereColumn('messages.conversation_id', 'conversations.id')
                    ->orderByDesc('id')->limit(1),
                'last_message'
            )
            ->orderByDesc('conversations.updated_at')
            ->get();

        // Messages non lus par conversation
        $unread = DB::table('messages')
            ->where('sender_id', '!=', $me)
            ->whereNull('read_at')
            ->select('conversation_id', DB::raw('count(*) as total'))
            ->groupBy('conversation_id')
            ->pluck('total', 'conversation_id');

        return view('conversations.index', compact('conversations', 'unread', 'me'));
    }

    // Démarre (ou retrouve) la conversation avec le propriétaire d'une annonce
    public function store(Request $request)
    {
        $data = $request->validate(['listing_id' => ['required', 'integer']]);

        $listing = DB::table('listings')
            ->where('id', $data['listing_id'])
            ->where('status', 'approved')
            ->first();
        abort_if(! $listing, 404);

        $me = $request->user()->id;
        abort_if((int) $listing->user_id === (int) $me, 403, 'Vous ne pouvez pas vous écrire à vous-même.');

        $existing = DB::table('conversations')
            ->where('listing_id', $listing->id)
            ->where('student_id', $me)
            ->first();

        $id = $existing->id ?? DB::table('conversations')->insertGetId([
            'listing_id' => $listing->id,
            'student_id' => $me,
            'owner_id'   => $listing->user_id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('conversations.show', $id);
    }

    // Une conversation + ses messages
   public function show($id)
   {
       $conversation = DB::table('conversations')->find($id);
       abort_if(!$conversation, 404);

       // Vérifier que l'utilisateur fait partie de la conversation
       abort_if($conversation->student_id !== auth()->id() && $conversation->owner_id !== auth()->id(), 403);

       $messages = DB::table('messages')
           ->where('conversation_id', $id)
           ->orderBy('created_at', 'asc')
           ->get();

       return view('conversations.show', compact('conversation', 'messages'));
   }
    // Envoi d'un message
    public function send(Request $request, int $id)
    {
        $me = $request->user()->id;
        $this->findFor($id, $me);

        $data = $request->validate(
            ['body' => ['required', 'string', 'max:2000']],
            ['body.required' => 'Écrivez un message avant d\'envoyer.']
        );

        DB::table('messages')->insert([
            'conversation_id' => $id,
            'sender_id'       => $me,
           'content'         => $data['body'],
            'created_at'      => now(),
            'updated_at'      => now(),
        ]);

        DB::table('conversations')->where('id', $id)->update(['updated_at' => now()]);

        return redirect()->route('conversations.show', $id);
    }

    // Conversation visible seulement par ses deux participants
    private function findFor(int $id, int $me)
    {
        $conversation = DB::table('conversations')
            ->join('listings', 'listings.id', '=', 'conversations.listing_id')
            ->join('users as student', 'student.id', '=', 'conversations.student_id')
            ->join('users as owner', 'owner.id', '=', 'conversations.owner_id')
            ->where('conversations.id', $id)
            ->where(function ($q) use ($me) {
                $q->where('conversations.student_id', $me)->orWhere('conversations.owner_id', $me);
            })
            ->select(
                'conversations.*',
                'listings.title as listing_title',
                'student.name as student_name',
                'owner.name as owner_name'
            )
            ->first();

        abort_if(! $conversation, 404);

        return $conversation;
    }
}
