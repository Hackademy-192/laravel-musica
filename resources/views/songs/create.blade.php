<x-layout>
    <h1 class="mb-4">Carica una canzone</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('songs.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="mb-3">
            <label for="title" class="form-label">Titolo</label>
            <input type="text" class="form-control" id="title" name="title" value="{{ old('title') }}">
        </div>

        <div class="mb-3">
            <label for="artist" class="form-label">Artista</label>
            <input type="text" class="form-control" id="artist" name="artist" value="{{ old('artist') }}">
        </div>

        <div class="mb-3">
            <label for="audio" class="form-label">File audio (mp3, wav, ogg)</label>
            <input type="file" class="form-control" id="audio" name="audio">
        </div>

        <div class="mb-3">
            <label for="cover" class="form-label">Immagine di copertina (facoltativa)</label>
            <input type="file" class="form-control" id="cover" name="cover">
        </div>

        <button type="submit" class="btn btn-warning">Carica</button>
    </form>
</x-layout>