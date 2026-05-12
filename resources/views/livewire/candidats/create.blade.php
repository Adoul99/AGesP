<?php
use App\Models\Candidat;
use Livewire\Volt\Component;

new class extends Component {
    public function with(): array {
        return [
            'candidats' => Candidat::all(),
        ];
    }
}; ?>

<div>
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Liste des Candidats (CCI-BF)</h2>
        <a href="/candidats/create" wire:navigate class="bg-blue-600 text-white px-4 py-2 rounded shadow">
            + Ajouter un candidat
        </a>
    </div>

    <table class="min-w-full bg-white border border-gray-200">
        <thead>
            <tr class="bg-gray-100 border-b">
                <th class="py-2 px-4 text-left">Nom</th>
                <th class="py-2 px-4 text-left">Prénom</th>
                <th class="py-2 px-4 text-left">Téléphone</th>
            </tr>
        </thead>
        <tbody>
            @forelse($candidats as $candidat)
            <tr class="border-b hover:bg-gray-50">
                <td class="py-2 px-4">{{ $candidat->nom }}</td>
                <td class="py-2 px-4">{{ $candidat->prenom }}</td>
                <td class="py-2 px-4">{{ $candidat->telephone }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="3" class="py-4 text-center text-gray-500">Aucun candidat enregistré pour le moment.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>