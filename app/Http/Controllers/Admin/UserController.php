<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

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
        // Definiamo i ruoli permessi in base a chi sta scrivendo
        $ruoliPermessi = ['ufficio', 'operaio'];

        // Se è un admin, può creare anche altri admin
        if (auth()->user()->isAdmin()) {
            $ruoliPermessi[] = 'admin';
        }

        $request->validate([
            'name'      => 'required|unique:users,name',
            'password'  => 'required|min:4',
            'ruolo'     => ['required', Rule::in($ruoliPermessi)],
            'matricola' => 'nullable|string|unique:users,matricola'
        ]);

        User::create([
            'name'      => $request->name,
            'password'  => Hash::make($request->password),
            'ruolo'     => $request->ruolo,
            'matricola' => $request->matricola,
        ]);

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Utente creato correttamente');
    }

    /* | NOTA: I metodi Edit, Update e Destroy sono protetti dal middleware 'role:admin'
    | nel file web.php, quindi l'utente Ufficio riceverà un errore 403 se prova ad accedervi.
    */

    public function edit(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'ruolo'     => 'required|in:admin,ufficio,operaio',
            'matricola' => [
                'nullable',
                'string',
                Rule::unique('users', 'matricola')->ignore($user->id)
            ]
        ]);

        $user->update([
            'ruolo'     => $request->ruolo,
            'matricola' => $request->matricola,
        ]);

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Utente aggiornato correttamente');
    }

    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return redirect()
                ->route('admin.users.index')
                ->with('success', 'Non puoi eliminare il tuo account.');
        }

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
    | RESET PASSWORD (SOLO ADMIN)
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
