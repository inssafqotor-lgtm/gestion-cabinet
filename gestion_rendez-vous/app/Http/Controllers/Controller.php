<?php

namespace App\Http\Controllers;

abstract class Controller
{
    use App\Models\RendezVous;

class RendezVousController extends Controller
{
    public function index()
    {
        $rendezvous = RendezVous::all();
        return view('rendezvous.index', compact('rendezvous'));
    }

    public function create()
    {
        return view('rendezvous.create');
    }

    public function store(Request $request)
    {
        RendezVous::create($request->all());

        return redirect()->route('rendezvous.index')
            ->with('success', 'Rendez-vous ajouté');
    }

    public function edit($id)
    {
        $rdv = RendezVous::findOrFail($id);

        return view('rendezvous.edit', compact('rdv'));
    }

    public function update(Request $request, $id)
    {
        $rdv = RendezVous::findOrFail($id);

        $rdv->update($request->all());

        return redirect()->route('rendezvous.index')
            ->with('success', 'Rendez-vous modifié');
    }

    public function destroy($id)
    {
        RendezVous::findOrFail($id)->delete();

        return redirect()->route('rendezvous.index')
            ->with('success', 'Rendez-vous supprimé');
    }
}
}
