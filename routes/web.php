<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ListingController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\ConversationController;
use App\Http\Controllers\VisitRequestController;
use App\Http\Controllers\RoommateController;
use App\Http\Controllers\PageController;


// Page d'accueil
Route::get('/', [HomeController::class, 'index'])->name('home');

// Logements (public)
Route::get('/logements', [ListingController::class, 'index'])->name('listings.index');
Route::get('/logements/{id}', [ListingController::class, 'show'])->whereNumber('id')->name('listings.show');

// Inscription
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.store');

// Connexion
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.store');

// Routes protégées
Route::middleware('auth')->group(function () {

    // Tableau de bord (chiffres réels selon le rôle)
    Route::get('/dashboard', function () {
        $user = auth()->user();
        $me = $user->id;

        $unread = DB::table('messages')
            ->join('conversations', 'conversations.id', '=', 'messages.conversation_id')
            ->where(function ($q) use ($me) {
                $q->where('conversations.student_id', $me)->orWhere('conversations.owner_id', $me);
            })
            ->where('messages.sender_id', '!=', $me)
            ->whereNull('messages.read_at')
            ->count();

        $stats = match ($user->role) {
            'owner' => [
                'Mes annonces'     => DB::table('listings')->where('user_id', $me)->count(),
                'Approuvées'       => DB::table('listings')->where('user_id', $me)->where('status', 'approved')->count(),
                'En attente'       => DB::table('listings')->where('user_id', $me)->where('status', 'pending')->count(),
                'Messages non lus' => $unread,
            ],
            'admin' => [
                'Utilisateurs'   => DB::table('users')->count(),
                'Annonces'       => DB::table('listings')->count(),
                'À valider'      => DB::table('listings')->where('status', 'pending')->count(),
                'Établissements' => DB::table('establishments')->count(),
            ],
            default => [
                'Mes favoris'           => DB::table('favorites')->where('user_id', $me)->count(),
                'Mes demandes'          => DB::table('visit_requests')->where('student_id', $me)->count(),
                'Messages non lus'      => $unread,
                'Logements disponibles' => DB::table('listings')->where('status', 'approved')->where('is_available', true)->count(),
            ],
        };

        $recent = match ($user->role) {
            'owner' => DB::table('listings')->where('user_id', $me)->latest()->limit(5)->get(),
            'admin' => DB::table('listings')->where('status', 'pending')->latest()->limit(5)->get(),
            default => DB::table('listings')->where('status', 'approved')->where('is_available', true)->latest()->limit(5)->get(),
        };

        return view('dashboard', compact('user', 'stats', 'recent'));
    })->name('dashboard');

    // Favoris
    Route::get('/favoris', [FavoriteController::class, 'index'])->name('favorites.index');
    Route::post('/favoris/{listing}', [FavoriteController::class, 'toggle'])->name('favorites.toggle');

    // Messages
    Route::get('/messages', [ConversationController::class, 'index'])->name('conversations.index');
    Route::post('/messages', [ConversationController::class, 'store'])->name('conversations.store');
    Route::get('/messages/{id}', [ConversationController::class, 'show'])->whereNumber('id')->name('conversations.show');
    Route::post('/messages/{id}', [ConversationController::class, 'send'])->whereNumber('id')->name('conversations.send');

    // Demandes de visite
    Route::get('/demandes', [VisitRequestController::class, 'index'])->name('requests.index');
    Route::post('/demandes', [VisitRequestController::class, 'store'])->name('requests.store');
    Route::delete('/demandes/{id}', [VisitRequestController::class, 'destroy'])->whereNumber('id')->name('requests.destroy');

    // Colocation
    Route::get('/colocation', [RoommateController::class, 'index'])->name('roommates.index');
    Route::post('/colocation', [RoommateController::class, 'store'])->name('roommates.store');
    Route::delete('/colocation/{id}', [RoommateController::class, 'destroy'])->whereNumber('id')->name('roommates.destroy');

    // Pages utiles
    Route::get('/budget', [PageController::class, 'budget'])->name('budget.index');
    Route::get('/guide', [PageController::class, 'guide'])->name('guide.index');
    Route::get('/notifications', [PageController::class, 'notifications'])->name('notifications.index');
    Route::get('/aide', [PageController::class, 'help'])->name('help.index');

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/password', [PasswordController::class, 'update'])->name('password.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});
