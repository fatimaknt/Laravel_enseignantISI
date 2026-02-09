@extends('layouts.app')

@section('content')
    <div class="max-w-5xl mx-auto">
        <div class="section-panel mb-6">
            <div class="flex justify-between items-center">
                <div>
                    <h2 class="text-2xl font-bold tracking-tight">Enseignants</h2>
                    <p class="text-sm text-gray-500">Gérez les enseignants: création, édition, désactivation.</p>
                </div>
                <a href="{{ route('enseignants.create') }}" role="button" class="btn-blue inline-flex items-center gap-2">
                    <span class="material-symbols-outlined">add</span>
                    <span>Nouveau</span>
                </a>
            </div>
        </div>

        {{-- success message rendered in layout; avoid duplicate flash here --}}

        <div class="section-panel">
            <div class="space-y-3">
                @forelse ($enseignants as $e)
                    <div
                        class="p-4 bg-white border border-gray-100 rounded-lg flex justify-between items-center shadow-sm hover:shadow-md transition">
                        <div class="flex items-start gap-4">
                            <div
                                class="h-10 w-10 rounded-full bg-gradient-to-br from-emerald-500 to-emerald-700 text-white grid place-items-center text-sm font-semibold">
                                <span class="material-symbols-outlined">person</span>
                            </div>
                            <div>
                                <a href="{{ route('enseignants.edit', $e) }}" class="text-lg font-semibold hover:underline">
                                    {{ $e->nom }} {{ $e->prenom }}
                                    <span class="text-sm text-gray-500">({{ $e->matricule }})</span>
                                </a>
                                <div class="text-sm text-gray-600">
                                    {{ $e->grade }} • {{ $e->departement }} @if ($e->telephone)
                                        • {{ $e->telephone }}
                                    @endif
                                </div>
                                <div class="mt-1">
                                    <form action="{{ route('enseignants.toggle', $e) }}" method="POST" class="inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit"
                                            class="px-2 py-0.5 rounded-full text-xs font-medium border transition hover:opacity-90 {{ $e->statut === 'actif' ? 'bg-green-50 text-green-700 border-green-200' : 'bg-gray-50 text-gray-700 border-gray-200' }}">
                                            {{ ucfirst($e->statut) }}
                                        </button>
                                    </form>
                                    @if ($e->email)
                                        <span class="ml-2 text-xs text-gray-500">{{ $e->email }}</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                        <div class="flex items-center gap-3">
                            <a href="{{ route('enseignants.edit', $e) }}"
                                class="btn-outline inline-flex items-center gap-2">
                                <span class="material-symbols-outlined">edit</span>
                                <span>Modifier</span>
                            </a>
                            <form action="{{ route('enseignants.destroy', $e) }}" method="post"
                                class="inline-block delete-form hidden">
                                @csrf
                                @method('DELETE')
                            </form>
                            <button type="button" class="btn-delete inline-flex items-center gap-2 delete-open"
                                data-action="{{ route('enseignants.destroy', $e) }}" title="Supprimer">
                                <span class="material-symbols-outlined">delete</span>
                                <span>Supprimer</span>
                            </button>
                        </div>
                    </div>
                @empty
                    <div class="p-4 bg-yellow-50 border rounded">Aucun enseignant trouvé.</div>
                @endforelse
            </div>
        </div>

        <div class="mt-6">{{ $enseignants->links() }}</div>
    </div>
@endsection

@push('scripts')
    <div id="delete-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/40">
        <div class="bg-white rounded-lg shadow-lg w-full max-w-md mx-4">
            <div class="p-4 border-b">
                <h3 class="text-lg font-semibold">Confirmer la suppression</h3>
            </div>
            <div class="p-4">
                <p>Êtes-vous sûr(e) de vouloir supprimer cet enseignant ? Cette action est irréversible.</p>
            </div>
            <div class="p-4 flex justify-end gap-3 border-t">
                <button id="cancel-delete" class="btn-outline">Annuler</button>
                <button id="confirm-delete" class="btn-delete">Supprimer</button>
            </div>
        </div>
    </div>

    <script>
        (function() {
            if (window._deleteModalInitialized) return;
            window._deleteModalInitialized = true;

            const modal = document.getElementById('delete-modal');
            const cancelBtn = document.getElementById('cancel-delete');
            const confirmBtn = document.getElementById('confirm-delete');
            let currentAction = null;

            function openModal(actionUrl) {
                currentAction = actionUrl;
                modal.classList.remove('hidden');
                modal.classList.add('flex');
            }

            function closeModal() {
                modal.classList.remove('flex');
                modal.classList.add('hidden');
                currentAction = null;
            }

            document.querySelectorAll('.delete-open').forEach(btn => {
                btn.addEventListener('click', (e) => {
                    const action = btn.getAttribute('data-action');
                    openModal(action);
                });
            });

            cancelBtn.addEventListener('click', closeModal);

            confirmBtn.addEventListener('click', function() {
                if (!currentAction) {
                    closeModal();
                    return;
                }
                // Remove any pre-existing temporary delete form to avoid double submits
                const existing = document.getElementById('__temp_delete_form');
                if (existing) existing.remove();

                const form = document.createElement('form');
                form.method = 'POST';
                form.action = currentAction;
                form.style.display = 'none';
                form.id = '__temp_delete_form';
                const tokenMeta = document.querySelector('meta[name="csrf-token"]');
                if (tokenMeta) {
                    const token = tokenMeta.getAttribute('content');
                    const inputToken = document.createElement('input');
                    inputToken.type = 'hidden';
                    inputToken.name = '_token';
                    inputToken.value = token;
                    form.appendChild(inputToken);
                }
                const methodInput = document.createElement('input');
                methodInput.type = 'hidden';
                methodInput.name = '_method';
                methodInput.value = 'DELETE';
                form.appendChild(methodInput);
                document.body.appendChild(form);
                form.submit();
            });

            // close on backdrop click
            modal.addEventListener('click', function(e) {
                if (e.target === modal) closeModal();
            });
        })();
    </script>
@endpush
