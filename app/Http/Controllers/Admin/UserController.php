<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{

    public function index()
    {
        $users = User::all();
        return view('admin.users.index', compact('users'));
    }


    public function create()
    {
        return view('admin.users.create');
    }


    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|unique:users,name',
            'password' => 'required|min:4',
            'ruolo' => 'required|in:admin,operaio'
        ]);

        User::create([
            'name' => $request->name,
            'password' => Hash::make($request->password),
            'ruolo' => $request->ruolo,
        ]);

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Utente creato correttamente');
    }


    public function edit(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }


    public function update(Request $request, User $user)
    {
        $request->validate([
            'ruolo' => 'required|in:admin,operaio'
        ]);

        $user->update([
            'ruolo' => $request->ruolo,
        ]);

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Utente aggiornato correttamente');
    }


    public function destroy(User $user)
    {
        // BLOCCO 1: impedisce di eliminare se stessi
        if ($user->id === auth()->id()) {

            return redirect()
                ->route('admin.users.index')
                ->with('success', 'Non puoi eliminare il tuo account.');

        }

        // BLOCCO 2: impedisce eliminazione ultimo admin
        if ($user->ruolo === 'admin') {

            $adminCount = User::where('ruolo', 'admin')->count();

            if ($adminCount <= 1) {

                return redirect()
                    ->route('admin.users.index')
                    ->with('success', 'Impossibile eliminare l’ultimo admin.');

            }

        }

        $user->delete();

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Utente eliminato correttamente');
    }



    /*
    |--------------------------------------------------------------------------
    | RESET PASSWORD
    |--------------------------------------------------------------------------
    */

    public function resetPasswordForm(User $user)
    {
        return view('admin.users.reset-password', compact('user'));
    }


    public function resetPassword(Request $request, User $user)
    {
        $request->validate([
            'password' => 'required|min:4|confirmed',
        ]);

        $user->update([
            'password' => Hash::make($request->password),
        ]);

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Password aggiornata correttamente');
    }

}
