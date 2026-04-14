<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf; // 🔥 IMPORTANTE

class UserController extends Controller
{
    public function index()
    {
        $users = User::all();
        return view('users.index', compact('users'));
    }

    public function create()
    {
        if (auth()->user()->role !== 'Gestor') {
            return redirect('/dashboard');
        }

        return view('users.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6',
            'role' => 'required'
        ]);

        User::create([
            'name' => ucfirst($request->name),
            'email' => $request->email,
            'password' => bcrypt($request->password),
            'role' => ucfirst($request->role),
        ]);

        return redirect('/users');
    }

    public function edit($id)
    {
        if (auth()->user()->role !== 'Gestor') {
            return redirect('/dashboard');
        }

        $user = User::findOrFail($id);
        return view('users.edit', compact('user'));
    }

    public function update(Request $request, $id)
    {
        if (auth()->user()->role !== 'Gestor') {
            return redirect('/dashboard');
        }

        $user = User::findOrFail($id);

        $user->update([
            'name' => ucfirst($request->name),
            'email' => $request->email,
            'role' => ucfirst($request->role),
        ]);

        return redirect('/users');
    }

    public function destroy($id)
    {
        if (auth()->user()->role !== 'Gestor') {
            return redirect('/dashboard');
        }

        User::destroy($id);
        return redirect('/users');
    }

    public function pdf()
    {
        if (auth()->user()->role !== 'Gestor') {
            return redirect('/dashboard');
        }

        $users = User::all();

        $pdf = Pdf::loadView('users.pdf', compact('users'));

        return $pdf->download('users.pdf');
    }
}