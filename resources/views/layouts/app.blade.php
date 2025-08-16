<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Foot Craizy</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">
    <style>
        /* Global */
        body {
            margin: 0;
            font-family: 'Roboto', sans-serif;
            background-color: #0d1b2a;
            color: #fff;
        }

        a {
            color: #00b4d8;
            text-decoration: none;
        }

        a:hover {
            color: #ff9f1c;
        }

        /* Header */
        header {
            background-color: #1b263b;
            padding: 1rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.5);
        }

        header h1 {
            margin: 0;
            font-size: 1.8rem;
            color: #00b4d8;
        }

        nav a {
            margin-left: 1.5rem;
            font-weight: bold;
        }

        /* Main */
        main {
            padding: 2rem;
            min-height: 80vh;
        }

        /* Footer */
        footer {
            background-color: #1b263b;
            text-align: center;
            padding: 1rem;
            color: #fff;
            border-top: 1px solid #00b4d8;
        }

        /* Buttons */
        .btn {
            display: inline-block;
            padding: 0.5rem 1rem;
            background-color: #00b4d8;
            color: #fff;
            border-radius: 6px;
            font-weight: bold;
            transition: 0.3s;
        }

        .btn:hover {
            background-color: #ff9f1c;
        }

        /* Tables */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 1rem;
        }

        th,
        td {
            padding: 0.8rem;
            border-bottom: 1px solid #00b4d8;
            text-align: left;
        }

        th {
            background-color: #1b263b;
        }

        /* Responsive cards */
        .card {
            background-color: #1b263b;
            padding: 1.5rem;
            border-radius: 12px;
            margin-bottom: 2rem;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.3);
        }

        /* Goals Section */
        .goals {
            display: flex;
            flex-wrap: wrap;
            gap: 1rem;
            margin-top: 1rem;
        }

        .goal-card {
            background-color: #162447;
            padding: 1rem;
            border-radius: 10px;
            flex: 1 1 calc(33% - 1rem);
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.5);
            transition: 0.3s;
        }

        .goal-card:hover {
            transform: translateY(-5px);
            background-color: #1b263b;
        }

        .goal-card h4 {
            margin: 0 0 0.5rem 0;
            color: #ff9f1c;
        }

        .goal-card p {
            margin: 0;
            font-size: 0.9rem;
        }

        @media(max-width: 900px) {
            .goal-card {
                flex: 1 1 calc(50% - 1rem);
            }
        }

        @media(max-width: 600px) {
            .goal-card {
                flex: 1 1 100%;
            }

            nav a {
                display: block;
                margin: 0.5rem 0;
            }
        }
    </style>
</head>

<body>
    <header>
        <h1>Foot Craizy</h1>
        @if (Auth::check())
            <nav>
                <a href="{{ route('profile') }}">Mon Profil</a>
                <a href="{{ route('teams.index') }}">Équipes</a>
                <a href="{{ route('players.index') }}">Joueurs</a>
                <a href="{{ route('games.index') }}">Matches</a>
                <a href="{{ route('goals.index') }}">Buts</a>
                @auth
                    <span style="margin-left:1.5rem;">Bonjour, {{ auth()->user()->name }}</span>
                    <form action="{{ route('logout') }}" method="POST" style="display:inline;">
                        @csrf
                        <button type="submit" class="btn" style="margin-left:0.5rem;">Déconnexion</button>
                    </form>
                @else
                @endauth
            </nav>
        @else
            <nav>
                <a href="{{ route('home') }}">Accueil</a>
                <a href="{{ route('auth.login') }}" class="btn" style="margin-left:1.5rem;">Connexion</a>
                <a href="{{ route('auth.register') }}" class="btn" style="margin-left:0.5rem;">Inscription</a>

            </nav>
        @endif


    </header>

    <main>
        @yield('content')
    </main>

    <footer>
        &copy; {{ date('Y') }} Foot Craizy. Tous droits réservés.
    </footer>
</body>

</html>
