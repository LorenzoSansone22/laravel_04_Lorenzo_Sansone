<x-layout>
    <h1 class="text-center mb-5">I nostri Film</h1>
    <div class="row">
        @foreach($allMovies as $movie)
            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title">{{ $movie['title'] }}</h5>
                        <p class="card-text text-muted">{{ $movie['director'] }}</p>
                        <a href="{{ route('movies.show', ['id' => $movie['id']]) }}" class="btn btn-outline-primary">Leggi trama</a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</x-layout>