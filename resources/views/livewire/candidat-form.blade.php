<div class="p-6 bg-white rounded-lg shadow">
    <h2 class="text-2xl font-bold mb-4 text-blue-800">Nouveau Candidat (Permis E)</h2>

    @if (session()->has('message'))
        <div class="p-3 mb-4 text-green-700 bg-green-100 rounded">
            {{ session('message') }}
        </div>
    @endif

    <form wire:submit.prevent="save">
        <div class="grid grid-cols-2 gap-4">
            {{-- Nom --}}
            <div>
                <label class="block font-medium">Nom</label>
                <input type="text" wire:model="nom" class="w-full border-gray-300 rounded shadow-sm">
                @error('nom') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            {{-- Prénom --}}
            <div>
                <label class="block font-medium">Prénom</label>
                <input type="text" wire:model="prenom" class="w-full border-gray-300 rounded shadow-sm">
                @error('prenom') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            {{-- Téléphone --}}
            <div>
                <label class="block font-medium">Téléphone</label>
                <input type="text" wire:model="telephone" class="w-full border-gray-300 rounded shadow-sm">
                @error('telephone') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            {{-- Numéro Permis C --}}
            <div>
                <label class="block font-medium">Numéro Permis C</label>
                <input type="text" wire:model="numeroPermisC" class="w-full border-gray-300 rounded shadow-sm">
                @error('numeroPermisC') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>
        </div>

        <button type="submit" class="mt-6 px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
            Enregistrer le Candidat
        </button>
    </form>
</div>