<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Musica</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-dark text-light">
    <nav class="navbar navbar-expand navbar-dark bg-black">
        <div class="container">
            <a class="navbar-brand" href="{{ route('songs.index') }}">🎵 Musica</a>
            <div class="navbar-nav">
                <a class="nav-link" href="{{ route('songs.index') }}">Le canzoni</a>
                <a class="nav-link" href="{{ route('songs.create') }}">Carica canzone</a>
                <a class="nav-link" href="{{ route('articles.index') }}">Articoli</a>
                <a class="nav-link" href="{{ route('articles.create') }}">Scrivi articolo</a>
            </div>
        </div>
    </nav>

    <main class="container py-5">
        {{ $slot }}
    </main>
</body>
</html>