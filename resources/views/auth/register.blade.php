@extends('layouts.app')

@section('content')
<div class="form-container">
    <h1>Inscription</h1>

    <form action="{{ route('auth.register') }}" method="POST">
        @csrf

        <div class="form-group">
            <input type="text" name="name" placeholder="Nom complet" required>
        </div>

        <div class="form-group">
            <input type="email" name="email" placeholder="Email" required>
        </div>

        <div class="form-group">
            <input type="password" name="password" placeholder="Mot de passe" required>
        </div>

        <div class="form-group">
            <input type="password" name="password_confirmation" placeholder="Confirmer le mot de passe" required>
        </div>

        <button type="submit" class="btn-submit">S'inscrire</button>
    </form>
</div>

<style>
/* Form Container */
.form-container {
    max-width: 400px;
    margin: 3rem auto;
    padding: 2rem;
    background-color: #1b263b;
    border-radius: 12px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.5);
}

/* Form Title */
.form-container h1 {
    text-align: center;
    color: #00b4d8;
    margin-bottom: 1.5rem;
}

/* Input fields */
.form-group {
    margin-bottom: 1rem;
}
.form-group input {
    width: 100%;
    padding: 0.6rem 0.8rem;
    border-radius: 6px;
    border: none;
    background-color: #162447;
    color: #fff;
    font-size: 1rem;
}
.form-group input::placeholder {
    color: #aaa;
}
.form-group input:focus {
    outline: none;
    background-color: #1b263b;
    box-shadow: 0 0 0 2px #00b4d8;
}

/* Submit button */
.btn-submit {
    width: 100%;
    padding: 0.7rem;
    background-color: #00b4d8;
    border: none;
    border-radius: 6px;
    color: #fff;
    font-weight: bold;
    font-size: 1rem;
    cursor: pointer;
    transition: 0.3s;
}
.btn-submit:hover {
    background-color: #ff9f1c;
}
</style>
@endsection
