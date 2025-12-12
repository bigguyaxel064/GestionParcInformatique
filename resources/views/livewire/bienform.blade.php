<div>
    <form wire:submit.prevent="submit">
        <!-- Sélection du type de bien -->
        <label for="typeBien">Type de bien :</label>
        <select wire:model="typeBienId" id="typeBien">
            <option value="">Sélectionnez un type de bien</option>
            @foreach($typesBiens as $type)
                <option value="{{ $type->id }}">{{ $type->nom }}</option>
            @endforeach
        </select>

        <!-- Affichez les champs généraux -->
        <div>
            <label for="marque">Marque :</label>
            <input type="text" wire:model="marque" id="marque">

            <label for="modele">Modèle :</label>
            <input type="text" wire:model="modele" id="modele">

            <label for="num_serie">Numéro de série :</label>
            <input type="text" wire:model="num_serie" id="num_serie">
        </div>

        <!-- Affiche le formulaire spécifique en fonction du type de bien -->
        @if($typesBienId)
            @includeIf('formulaires.' . $typesBiens->firstWhere('id', $typeBienId)->nom)
        @endif

        <button type="submit">Enregistrer</button>
    </form>

    @if (session()->has('message'))
        <div>{{ session('message') }}</div>
    @endif
</div>
