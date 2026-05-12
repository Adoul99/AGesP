<?php

use Illuminate\Support\Facades\Route;
use Livewire\Volt\Volt; // Très important d'ajouter cette ligne

Route::get('/', function () {
    return view('welcome');
});

// Cette ligne crée le lien entre l'adresse /candidats et ton interface
Volt::route('/candidats', 'candidats.index');
Volt::route('/candidats/create', 'candidats.create');