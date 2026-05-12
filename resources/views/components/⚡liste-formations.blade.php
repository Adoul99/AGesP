<?php

use Livewire\Component;
use App\Models\Formation;

new class extends Component
{
    public function with(): array
    {
        return [
            'formations' => Formation::all(),
        ];
    }
};
?>

<div class="p-6 bg-white rounded-lg shadow">
    <div class="flex justify-between items-center mb-4">
        <h2 class="text-xl font-bold text-gray-800">Gestion des Formations - CCI-BF</h2>
        <button class="px-4 py-2 bg-blue-600 text-white rounded">Ajouter une formation</button>
    </div>

    <table class="min-w-full border">
        <thead>
            <tr class="bg-gray-100">
                <th class="p-2 border text-left">Code</th>
                <th class="p-2 border text-left">Libellé</th>
                <th class="p-2 border text-left">Dates</th>
                <th class="p-2 border text-left">Places</th>
                <th class="p-2 border text-left">Statut</th>
            </tr>
        </thead>
        <tbody>
            @forelse($formations as $formation)
                <tr>
                    <td class="p-2 border">{{ $formation->code_formation }}</td>
                    <td class="p-2 border">{{ $formation->libelle }}</td>
                    <td class="p-2 border">Du {{ $formation->date_debut }} au {{ $formation->date_fin }}</td>
                    <td class="p-2 border">{{ $formation->nombre_places }}</td>
                    <td class="p-2 border">{{ $formation->statut }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="p-4 text-center text-gray-500">Aucune formation enregistrée pour le moment.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>