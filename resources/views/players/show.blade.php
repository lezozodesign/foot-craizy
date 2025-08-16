@extends('layouts.app') {{-- Assure-toi que ton layout principal s'appelle app.blade.php --}}

@section('content')
<div class="container mx-auto p-6 bg-white rounded shadow-md">
    @if(session('success'))
        <div class="bg-green-200 text-green-800 p-3 mb-4 rounded">
            {{ session('success') }}
        </div>
    @endif

    <h1 class="text-2xl font-bold mb-4">{{ $player->name }}</h1>

    <div class="flex flex-col md:flex-row gap-6">
        {{-- Photo du joueur --}}
        <div class="w-full md:w-1/3">
            @if($player->photo)
                <img src="{{ asset('storage/' . $player->photo) }}" alt="{{ $player->name }}" class="rounded shadow-md w-full">
            @else
                <div class="bg-gray-200 h-64 flex items-center justify-center text-gray-500 rounded">
                    Pas de photo
                </div>
            @endif
        </div>

        {{-- Informations du joueur --}}
        <div class="flex-1">
            <p><strong>Équipe :</strong> {{ $player->team->name ?? 'Non assignée' }}</p>
            <p><strong>Position :</strong> {{ $player->position ?? 'N/A' }}</p>
            <p><strong>Description :</strong> {{ $player->description ?? 'Aucune description' }}</p>
            <p><strong>Date de création :</strong> {{ $player->created_at->format('d/m/Y') }}</p>
        </div>
    </div>

    {{-- Actions --}}
    <div class="mt-6 flex gap-4">
        <a href="{{ route('players.edit', $player->id) }}" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">Modifier</a>

        <form action="{{ route('players.destroy', $player->id) }}" method="POST" onsubmit="return confirm('Voulez-vous vraiment supprimer ce joueur ?');">
            @csrf
            @method('DELETE')
            <button type="submit" class="bg-red-500 text-white px-4 py-2 rounded hover:bg-red-600">Supprimer</button>
        </form>

        <a href="{{ route('players.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">Retour à la liste</a>
    </div>
</div>
@endsection
