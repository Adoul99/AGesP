<div class="mt-8 bg-white p-6 rounded-lg shadow">
    <h3 class="text-xl font-bold mb-4 text-ccibf_green border-b-2 border-ccibf_gold pb-2">
        Liste des Candidats Inscrits (CCI-BF)
    </h3>
    
    <table class="w-full text-left border-collapse">
        <thead>
            <tr class="bg-gray-100 text-gray-700">
                <th class="p-3 border">Nom & Prénom</th>
                <th class="p-3 border">Téléphone</th>
                <th class="p-3 border">N° Permis C</th>
                <th class="p-3 border">Statut</th>
            </tr>
        </thead>
        <tbody>
            @forelse($candidats as $candidat)
            <tr class="hover:bg-gray-50 transition">
                <td class="p-3 border font-medium">
                    {{ $candidat->personne->nom }} {{ $candidat->personne->prenom }}
                </td>
                <td class="p-3 border">{{ $candidat->personne->telephone }}</td>
                <td class="p-3 border font-mono">{{ $candidat->numeroPermisC }}</td>
                <td class="p-3 border text-center">
                    <span class="px-3 py-1 rounded-full text-xs font-bold uppercase {{ $candidat->statut == 'actif' ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-600' }}">
                        {{ $candidat->statut }}
                    </span>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="4" class="p-8 text-center text-gray-500 italic">
                    Aucun candidat enregistré pour le moment.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>