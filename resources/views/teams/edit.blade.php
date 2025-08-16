@extends('layouts.app')

@section('content')
<div class="form-container" style="max-width:600px; margin:2rem auto; background:#0d1b2a; padding:2rem; border-radius:12px; color:#fff;">
    <h2 style="text-align:center; margin-bottom:1.5rem; color:#00b4d8;">Éditer l'Équipe</h2>

    @if ($errors->any())
        <div style="background-color:#d00000; padding:10px; margin-bottom:1rem; border-radius:6px;">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('teams.update', $team->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <label>Nom de l'équipe</label>
        <input type="text" name="name" value="{{ old('name', $team->name) }}" required>

        <label>Date de création</label>
        <input type="date" name="creation_date" value="{{ old('creation_date', $team->creation_date) }}">

        <label>Description</label>
        <textarea name="description" rows="4">{{ old('description', $team->description) }}</textarea>

        <label>Logo actuel</label><br>
        @if($team->logo)
            <img src="{{ asset('storage/' . $team->logo) }}" alt="{{ $team->name }}" style="width:80px; margin-bottom:1rem; border-radius:6px;">
        @endif

        <label>Changer le logo</label>
        <input type="file" name="logo" accept="image/*">

        <button type="submit" style="background-color:#00b4d8; color:#fff; border:none; padding:0.6rem; border-radius:8px;">Mettre à jour</button>
    </form>
</div>
@endsection
