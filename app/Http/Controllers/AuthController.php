<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

class AuthController extends Controller
{
    // Afficher la page d'inscription
    public function showRegister()
    {
        return view('auth.register');
    }

    // Enregistrer un nouvel utilisateur (étudiant ou propriétaire)
    public function register(Request $request)
    {
        $data = $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'email', 'max:255', 'unique:users,email'],
            'phone'    => ['nullable', 'string', 'max:20'],
            // l'administrateur ne peut pas être choisi à l'inscription
            'role'     => ['required', 'in:student,owner'],
            'password' => ['required', 'confirmed', 'min:8'],
        ], [
            'name.required'      => 'Le nom est obligatoire.',
            'email.required'     => "L'email est obligatoire.",
            'email.email'        => "Cet email n'est pas valide.",
            'email.unique'       => 'Un compte existe déjà avec cet email.',
            'role.required'      => 'Choisissez votre profil.',
            'role.in'            => 'Profil invalide.',
            'password.required'  => 'Le mot de passe est obligatoire.',
            'password.min'       => 'Le mot de passe doit contenir au moins 8 caractères.',
            'password.confirmed' => 'Les deux mots de passe ne correspondent pas.',
        ]);

        $user = new User();
        $user->name     = $data['name'];
        $user->email    = $data['email'];
        $user->phone    = $data['phone'] ?? null;
        $user->role     = $data['role'];
        $user->password = Hash::make($data['password']);
        $user->save();

        // Connecter directement l'utilisateur après l'inscription
        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('dashboard');
    }

    // Afficher la page de connexion
    public function showLogin()
    {
        return view('auth.login');
    }

    // Connecter un utilisateur
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required'],
        ], [
            'email.required'    => "L'email est obligatoire.",
            'email.email'       => "Cet email n'est pas valide.",
            'password.required' => 'Le mot de passe est obligatoire.',
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            return redirect()->intended(route('dashboard'));
        }

        return back()
            ->withErrors(['email' => 'Email ou mot de passe incorrect.'])
            ->onlyInput('email');
    }

    // Déconnecter l'utilisateur
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }

    // Espace personnel (étudiant, propriétaire ou administrateur)
    public function dashboard()
    {
        $user = Auth::user();

        $stats = match ($user->role) {
            'owner' => [
                'Annonces'                 => $this->countRows('listings', ['user_id' => $user->id]),
                'En attente de validation' => $this->countRows('listings', ['user_id' => $user->id, 'status' => 'pending']),
                'Approuvées'               => $this->countRows('listings', ['user_id' => $user->id, 'status' => 'approved']),
                'Conversations'            => $this->countRows('conversations', ['owner_id' => $user->id]),
            ],
            'admin' => [
                'Utilisateurs'             => $this->countRows('users'),
                'Annonces à valider'       => $this->countRows('listings', ['status' => 'pending']),
                'Signalements en attente'  => $this->countRows('reports', ['status' => 'pending']),
            ],
            default => [
                'Favoris'                  => $this->countRows('favorites', ['user_id' => $user->id]),
                'Conversations'            => $this->countRows('conversations', ['student_id' => $user->id]),
            ],
        };

        // Dernières annonces affichées selon le rôle (vide si la table n'existe pas encore)
        $recent = collect();

        if (Schema::hasTable('listings')) {
            $query = DB::table('listings')
                ->select('id', 'title', 'type', 'city', 'neighborhood', 'price', 'status', 'created_at')
                ->latest('created_at')
                ->limit(5);

            $recent = match ($user->role) {
                'owner' => $query->where('user_id', $user->id)->get(),
                'admin' => $query->where('status', 'pending')->get(),
                default => $query->where('status', 'approved')->get(),
            };
        }

        return view('dashboard', compact('user', 'stats', 'recent'));
    }

    // Compte les lignes d'une table (0 si la table n'existe pas encore)
    private function countRows(string $table, array $where = []): int
    {
        if (! Schema::hasTable($table)) {
            return 0;
        }

        return DB::table($table)->where($where)->count();
    }
}
