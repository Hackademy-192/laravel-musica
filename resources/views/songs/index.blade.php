<x-layout>
    <h1 class="mb-4">Le canzoni</h1>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="row">
        @forelse ($songs as $song)
            <div class="col-md-4 mb-4">
                <div class="card bg-secondary text-light h-100">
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