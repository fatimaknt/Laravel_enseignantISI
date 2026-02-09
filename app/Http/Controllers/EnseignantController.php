<?php

namespace App\Http\Controllers;

use App\Models\Enseignant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Validation\Rule;

class EnseignantController extends Controller
{
    public function index(Request $request)
    {
        $query = Enseignant::query();
        if ($request->filled('q')) {
            $q = $request->input('q');
            $query->where(function ($sub) use ($q) {
                $sub->where('matricule', 'like', "%{$q}%")
                    ->orWhere('nom', 'like', "%{$q}%")
                    ->orWhere('prenom', 'like', "%{$q}%")
                    ->orWhere('departement', 'like', "%{$q}%");
            });
        }

        $enseignants = $query->orderBy('nom')->paginate(10)->withQueryString();
        return view('enseignants.index', compact('enseignants'));
    }

    public function create()
    {
        return view('enseignants.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'matricule' => 'required|string|unique:enseignants,matricule',
            'nom' => 'required|string',
            'prenom' => 'required|string',
            'email' => 'required|email',
            'telephone' => 'nullable|string',
            'grade' => 'required|string',
            'departement' => 'required|string',
        ]);

        $data['statut'] = 'actif';
        Enseignant::create($data);

        return Redirect::route('enseignants.index')->with('success', 'Enseignant créé.');
    }

    public function edit(Enseignant $enseignant)
    {
        return view('enseignants.edit', compact('enseignant'));
    }

    public function update(Request $request, Enseignant $enseignant)
    {
        $data = $request->validate([
            'matricule' => ['required', 'string', Rule::unique('enseignants', 'matricule')->ignore($enseignant->id)],
            'nom' => 'required|string',
            'prenom' => 'required|string',
            'email' => 'required|email',
            'telephone' => 'nullable|string',
            'grade' => 'required|string',
            'departement' => 'required|string',
        ]);

        $enseignant->update($data);

        return Redirect::route('enseignants.index')->with('success', 'Enseignant mis à jour.');
    }

    public function toggle(Enseignant $enseignant)
    {
        $enseignant->statut = $enseignant->statut === 'actif' ? 'inactif' : 'actif';
        $enseignant->save();

        $message = $enseignant->statut === 'actif' ? 'Enseignant activé.' : 'Enseignant désactivé.';
        return Redirect::route('enseignants.index')->with('success', $message);
    }

    public function destroy(Enseignant $enseignant)
    {
        // Hard delete: remove the record from the database
        $enseignant->delete();

        return Redirect::route('enseignants.index')->with('success', 'Enseignant supprimé.');
    }
}
