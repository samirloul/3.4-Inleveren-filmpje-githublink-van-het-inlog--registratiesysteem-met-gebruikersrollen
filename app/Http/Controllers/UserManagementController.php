<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserManagementController extends Controller
{
    // Lijst met gebruikers
    public function index()
    {
        $users = User::orderBy('name')->paginate(15);

        return view('Praktijkmanagement.users.index', [
            'title' => 'Gebruikers beheren',
            'users' => $users,
        ]);
    }

    // Formulier: nieuwe gebruiker
    public function create()
    {
        $roles = ['patient', 'tandarts', 'mondhygienist', 'assistent', 'praktijkmanagement'];

        return view('Praktijkmanagement.users.create', [
            'title' => 'Nieuwe gebruiker toevoegen',
            'roles' => $roles,
        ]);
    }

    // Opslaan nieuwe gebruiker
    public function store(Request $request)
    {
        $roles = ['patient', 'tandarts', 'mondhygienist', 'assistent', 'praktijkmanagement'];

        $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
            'rolename' => ['required', 'in:'.implode(',', $roles)],
        ]);

        User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'rolename' => $request->rolename,
        ]);

        return redirect()->route('users.index')->with('status', 'Gebruiker aangemaakt.');
    }

    // Formulier: gebruiker bewerken
    public function edit(User $user)
    {
        $roles = ['patient', 'tandarts', 'mondhygienist', 'assistent', 'praktijkmanagement'];

        return view('Praktijkmanagement.users.edit', [
            'title' => 'Gebruiker bewerken',
            'user'  => $user,
            'roles' => $roles,
        ]);
    }

    // Opslaan wijziging
    public function update(Request $request, User $user)
    {
        $roles = ['patient', 'tandarts', 'mondhygienist', 'assistent', 'praktijkmanagement'];

        $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users,email,'.$user->id],
            'password' => ['nullable', 'string', 'min:8'],
            'rolename' => ['required', 'in:'.implode(',', $roles)],
        ]);

        $user->name = $request->name;
        $user->email = $request->email;
        $user->rolename = $request->rolename;

        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        return redirect()->route('users.index')->with('status', 'Gebruiker bijgewerkt.');
    }

    // Verwijderen
    public function destroy(User $user)
    {
        // Eventueel jezelf niet laten verwijderen:
        if (auth()->id() === $user->id) {
            return back()->with('status', 'Je kunt jezelf niet verwijderen.');
        }

        $user->delete();

        return redirect()->route('users.index')->with('status', 'Gebruiker verwijderd.');
    }
}
