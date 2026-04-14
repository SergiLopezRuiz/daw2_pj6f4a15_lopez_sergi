<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Principal;

class PrincipalController extends Controller
{
    public function index()
    {
        $esgrimistas = Principal::all();
        return view('principal.index', compact('esgrimistas'));
    }

    public function create()
    {
        if (auth()->user()->role !== 'Gestor') {
<<<<<<< HEAD
            \Illuminate\Support\Facades\Auth::logout();
            return redirect('/login')->withErrors(['error' => 'Acceso denegado.']);
=======
            abort(403);
>>>>>>> 90caa7b4df6fc4ef42f30c4c14169c747dd86ba7
        }

        return view('principal.create');
    }

    public function store(Request $request)
    {
        if (auth()->user()->role !== 'Gestor') {
<<<<<<< HEAD
            \Illuminate\Support\Facades\Auth::logout();
            return redirect('/login')->withErrors(['error' => 'Acceso denegado.']);
=======
            abort(403);
>>>>>>> 90caa7b4df6fc4ef42f30c4c14169c747dd86ba7
        }

        Principal::create($request->all());
        return redirect('/principal');
    }

    public function edit($id)
    {
        if (auth()->user()->role !== 'Gestor') {
<<<<<<< HEAD
            \Illuminate\Support\Facades\Auth::logout();
            return redirect('/login')->withErrors(['error' => 'Acceso denegado.']);
=======
            abort(403);
>>>>>>> 90caa7b4df6fc4ef42f30c4c14169c747dd86ba7
        }

        $esgrimista = Principal::findOrFail($id);
        return view('principal.edit', compact('esgrimista'));
    }

    public function update(Request $request, $id)
    {
        if (auth()->user()->role !== 'Gestor') {
<<<<<<< HEAD
            \Illuminate\Support\Facades\Auth::logout();
            return redirect('/login')->withErrors(['error' => 'Acceso denegado.']);
=======
            abort(403);
>>>>>>> 90caa7b4df6fc4ef42f30c4c14169c747dd86ba7
        }

        $esgrimista = Principal::findOrFail($id);
        $esgrimista->update($request->all());

        return redirect('/principal');
    }

    public function destroy($id)
    {
        if (auth()->user()->role !== 'Gestor') {
<<<<<<< HEAD
            \Illuminate\Support\Facades\Auth::logout();
            return redirect('/login')->withErrors(['error' => 'Acceso denegado.']);
=======
            abort(403);
>>>>>>> 90caa7b4df6fc4ef42f30c4c14169c747dd86ba7
        }

        Principal::destroy($id);
        return redirect('/principal');
    }

<<<<<<< HEAD
    public function show($id)
    {
        $esgrimista = Principal::findOrFail($id);
        return view('principal.show', compact('esgrimista'));
    }

=======
>>>>>>> 90caa7b4df6fc4ef42f30c4c14169c747dd86ba7
    public function pdfOne($id)
    {
        $esgrimista = Principal::findOrFail($id);
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('principal.pdf_one', compact('esgrimista'));
        return $pdf->download('esgrimista_'.$id.'.pdf');
    }

    public function pdf()
    {
        $esgrimistas = Principal::all();
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('principal.pdf', compact('esgrimistas'));
        return $pdf->download('esgrimistas.pdf');
    }
}