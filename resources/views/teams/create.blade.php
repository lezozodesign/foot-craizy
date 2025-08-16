@extends('layouts.app')

@section('content')
<style>
    .form-container {
        max-width: 600px;
        margin: 2rem auto;
        background: #0d1b2a;
        padding: 2rem;
        border-radius: 12px;
        color: #fff;
        box-shadow: 0 4px 15px rgba(0,0,0,0.3);
    }
    .form-container h2 {
        text-align: center;
        margin-bottom: 1.5rem;
        color: #00b4d8;
    }
    .form-container input, .form-container textarea, .form-container button {
        width: 100%;
        padding: 0.8rem;
        margin-bottom: 1rem;
        border-radius: 8px;
        border: none;
    }
    .form-container button {
        background-color: #00b4d8;
        color: #fff;
        font-weight: bold;
        cursor: pointer;
        transition: 0.3s;
    }
    .form-container button:hover {
        background-color: #0096c7;
    }
</style>

<div class="form-container">
    <h2>Créer une Équipe</h2>

    @if ($errors->any())
        <div style="background-color:#d00000; padding:10px; margin-bottom:1rem; border-radius:6px;">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('teams.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <label>Nom de l'équipe</label>
        <input type="text" name="name" value="{{ old('name') }}" required>

        <label>Description</label>
        <textarea name="description" rows="4" placeholder="Description de l'équipe">{{ old('description') }}</textarea>

        <label>Logo / Image</label>
        <input type="file" name="image" accept="image/*">

        <label>Date de création</label>
        <input type="date" name="creation_date" value="{{ old('creation_date', date('Y-m-d')) }}">

        <button type="submit">Créer</button>
    </form>
</div>
@endsection
