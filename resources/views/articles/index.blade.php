<x-layout>
    <h1 class="mb-4">Articoli</h1>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="row">
        @forelse ($articles as $article)
            <div class="col-md-4 mb-4">
                <div class="card bg-secondary text-light h-100">
                    @if ($article->image_path)
                        <img src="{{ asset('storage/' . $article->image_path) }}" class="card-img-top" alt="{{ $article->title }}" style="height: 220px; object-fit: cover;">
                    @else
                        <img src="{{ asset('img/default-cover.svg') }}" class="card-img-top" alt="Immagine di default" style="height: 220px; object-fit: cover;">
                    @endif
                    <div class="card-body">
                        <h5 class="card-title">{{ $article->title }}</h5>
                        <p class="card-text">{{ $article->content }}</p>
                    </div>
                </div>
            </div>
        @empty
            <p>Nessun articolo pubblicato.</p>
        @endforelse
    </div>
</x-layout>