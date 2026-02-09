@extends('layouts.app')

@section('content')
    <div class="max-w-4xl mx-auto">
        <div class="mb-6">
            <h2 class="text-2xl font-bold tracking-tight">Modifier un enseignant</h2>
            <p class="text-sm text-gray-500">Mettez à jour les informations de l'enseignant sélectionné.</p>
        </div>

        @if ($errors->any())
            <div class="mb-4 p-3 bg-red-50 border border-red-200 text-red-800 rounded">
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="bg-white border border-gray-100 rounded-xl p-6 shadow-sm">
            <form action="{{ route('enseignants.update', $enseignant) }}" method="POST" class="space-y-6">
                @csrf
                @method('PUT')
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Matricule</label>
                        <input name="matricule" value="{{ old('matricule', $enseignant->matricule) }}"
                            class="mt-1 w-full border border-gray-300 rounded-md p-3 focus:outline-none focus:ring-2 focus:ring-emerald-500" />
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Email</label>
                        <input name="email" type="email" value="{{ old('email', $enseignant->email) }}"
                            class="mt-1 w-full border border-gray-300 rounded-md p-3 focus:outline-none focus:ring-2 focus:ring-emerald-500" />
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Nom</label>
                        <input name="nom" value="{{ old('nom', $enseignant->nom) }}"
                            class="mt-1 w-full border border-gray-300 rounded-md p-3 focus:outline-none focus:ring-2 focus:ring-emerald-500" />
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Prénom</label>
                        <input name="prenom" value="{{ old('prenom', $enseignant->prenom) }}"
                            class="mt-1 w-full border border-gray-300 rounded-md p-3 focus:outline-none focus:ring-2 focus:ring-emerald-500" />
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Téléphone</label>
                        <input name="telephone" value="{{ old('telephone', $enseignant->telephone) }}"
                            class="mt-1 w-full border border-gray-300 rounded-md p-3 focus:outline-none focus:ring-2 focus:ring-emerald-500" />
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Grade</label>
                        <input name="grade" value="{{ old('grade', $enseignant->grade) }}"
                            class="mt-1 w-full border border-gray-300 rounded-md p-3 focus:outline-none focus:ring-2 focus:ring-emerald-500" />
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-sm font-medium text-gray-700">Département</label>
                        <input name="departement" value="{{ old('departement', $enseignant->departement) }}"
                            class="mt-1 w-full border border-gray-300 rounded-md p-3 focus:outline-none focus:ring-2 focus:ring-emerald-500" />
                        <p class="mt-1 text-xs text-gray-500">Ex: Informatique, Mathématiques, Physique…</p>
                    </div>
                </div>

                <div class="flex items-center gap-3 mt-2">
                    <button type="submit" class="btn-blue">Mettre à jour</button>
                    <a href="{{ route('enseignants.index') }}" class="btn-outline">Annuler</a>
                </div>
            </form>
        </div>
    </div>
@endsection
