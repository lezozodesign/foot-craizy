@extends('layouts.app')

@section('title', 'Connexion')

@section('content')
<h1>Connexion</h1>
<form action="{{ route('login') }}" method="POST">
    @csrf
    <div class="mb-3">
        <input type="email" name="email" class="form-control" placeholder="Email" required>
    </div>
    <div class="mb-3">
        <input type="password" name="password" class="form-control" placeholder="Mot de passe" required>
    </div>
    <button class="btn btn-primary">Se connecter</button>
</form>
@endsection
