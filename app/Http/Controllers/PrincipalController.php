<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Principal;

class PrincipalController extends Controller
{
    public function index()
    {
        $principals = Principal::all();
        return view('principal.index', compact('principals'));
    }

    public function create()
    {
        if (auth()->user()->role !== 'Gestor') {
            return redirect('/dashboard');
        }

        return view('principal.create');
    }

    public function store(Request $request)
    {
        Principal::create($request->all());
        return redirect('/principal');
    }

    public function edit($id)
    {
        if (auth()->user()->role !== 'Gestor') {
            return redirect('/dashboard');
        }

        // 🔥 IMPORTANTE → el nombre debe coincidir con la vista
        $esgrimista = Principal::findOrFail($id);

        return view('principal.edit', compact('esgrimista'));
    }

    public function update(Request $request, $id)
    {
        if (auth()->user()->role !== 'Gestor') {
            return redirect('/dashboard');
        }

        $esgrimista = Principal::findOrFail($id);
        $esgrimista->update($request->all());

        return redirect('/principal');
    }

    public function destroy($id)
    {
        if (auth()->user()->role !== 'Gestor') {
            return redirect('/dashboard');
        }

        Principal::destroy($id);

        return redirect('/principal');
    }

    public function pdf()
    {
        $principals = Principal::all();

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('principal.pdf', compact('principals'));

        return $pdf->download('esgrimistas.pdf');
    }

    public function pdfOne($id)
    {
        $esgrimista = Principal::findOrFail($id);

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('principal.pdf_one', compact('esgrimista'));

        return $pdf->download('esgrimista_'.$id.'.pdf');
    }
}