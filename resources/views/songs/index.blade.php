<x-layout>
    <h1 class="mb-4">Le canzoni</h1>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="row">
        @forelse ($songs as $song)
            <div class="col-md-4 mb-4">
                <div class="card bg-secondary text-light h-100">
                    @if ($song->cover_path)
                        <img src="{{ asset('storage/' . $song->cover_path) }}" class="card-img-top" alt="{{ $song->title }}" style="height: 220px; object-fit: cover;">
                    @else
                        <img src="{{ asset('img/default-cover.svg') }}" class="card-img-top" alt="Copertina di default" style="height: 220px; object-fit: cover;">
                    @endif
                    <div class="card-body">
                        <h5 class="card-title">{{ $song->title }}</h5>
                        <p class="card-text">{{ $song->artist }}</p>
                        <audio controls class="w-100">
                            <source src="{{ asset('storage/' . $song->audio_path) }}">
                        </audio>
                    </div>
                </div>
            </div>
        @empty
            <p>Nessuna canzone caricata.</p>
        @endforelse
    </div>
</x-layout>