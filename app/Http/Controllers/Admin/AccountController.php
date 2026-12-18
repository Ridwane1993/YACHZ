<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Inertia\Inertia;
use Inertia\Response;

class AccountController extends Controller
{
    public function profile(Request $request): Response
    {
        return Inertia::render('Admin/Accounts/Profile', [
            'user' => $request->user()->only(['name', 'email']),
        ]);
    }

    public function index(Request $request): Response
    {
        $users = User::query()->orderBy('name')->get(['id', 'name', 'email', 'is_admin', 'created_at']);

        return Inertia::render('Admin/Accounts/Index', [
            'currentUserId' => $request->user()->id,
            'admins' => $users->where('is_admin', true)->values(),
            'pendingUsers' => $users->where('is_admin', false)->values(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')],
            'password' => ['required', 'string', Password::min(12), 'confirmed'],
        ]);

        User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => $data['password'],
            'is_admin' => false,
        ]);

        return back()->with('success', 'Compte créé en attente de validation. La personne pourra se connecter après activation de son accès.');
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $user = $request->user();
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'current_password' => ['required', 'current_password'],
            'new_password' => ['nullable', 'string', Password::min(12), 'confirmed'],
        ]);

        $user->name = $data['name'];
        $user->email = $data['email'];

        if (filled($data['new_password'] ?? null)) {
            $user->password = $data['new_password'];
        }

        $user->save();
        $request->session()->regenerate();

        return back()->with('success', 'Tes identifiants ont été mis à jour.');
    }

    public function updateAccess(Request $request, User $user): RedirectResponse
    {
        $data = $request->validate(['is_admin' => ['required', 'boolean']]);
        $grantAccess = (bool) $data['is_admin'];

        if ($user->is($request->user()) && ! $grantAccess) {
            return back()->withErrors(['access' => 'Tu ne peux pas retirer ton propre accès administrateur.']);
        }

        $updated = DB::transaction(function () use ($user, $grantAccess) {
            if (! $grantAccess && User::query()->where('is_admin', true)->lockForUpdate()->get(['id'])->count() <= 1) {
                return false;
            }

            User::query()->whereKey($user->id)->update(['is_admin' => $grantAccess]);

            return true;
        });

        if (! $updated) {
            return back()->withErrors(['access' => 'Il faut conserver au moins un compte administrateur actif.']);
        }

        return back()->with('success', $grantAccess
            ? 'Accès administrateur accordé. Ce compte peut maintenant accéder aux mêmes informations et outils.'
            : 'Accès administrateur retiré.');
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        if ($user->is($request->user())) {
            return back()->withErrors(['account' => 'Tu ne peux pas supprimer le compte avec lequel tu es connecté.']);
        }

        if ($user->is_super_admin) {
            return back()->withErrors(['account' => 'Le compte super administrateur ne peut pas être supprimé depuis cette page.']);
        }

        $deleted = DB::transaction(function () use ($user) {
            $target = User::query()->lockForUpdate()->findOrFail($user->id);

            if ($target->is_admin && User::query()->where('is_admin', true)->lockForUpdate()->count() <= 1) {
                return false;
            }

            $target->delete();

            return true;
        });

        if (! $deleted) {
            return back()->withErrors(['account' => 'Il faut conserver au moins un compte administrateur actif.']);
        }

        return back()->with('success', 'Le compte a été supprimé.');
    }
}
