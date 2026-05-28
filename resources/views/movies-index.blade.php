<x-layout>
    <h1 class="text-center mb-5">I nostri film</h1>
    <div class="row g-4">
        @foreach($allMovies as $movie)
            <div class="col-12 col-md-6 col-lg-4">
                <x-movie-card :movie="$movie" />
            </div>
        @endforeach
    </div>
</x-layout>