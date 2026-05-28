@props(['movie'])

<div class="card h-100 shadow-sm border-0">
    <div class="card-body d-flex flex-column">
        <h5 class="card-title">{{ $movie['title'] }}</h5>
        <p class="card-text text-muted mb-4">{{ $movie['director'] }}</p>
        <a href="{{ route('movies.show', ['id' => $movie['id']]) }}" class="btn btn-outline-primary mt-auto">
            Leggi trama
        </a>
    </div>
</div>
