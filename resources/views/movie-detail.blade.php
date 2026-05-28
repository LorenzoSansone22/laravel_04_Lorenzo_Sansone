<x-layout>
    <div class="row justify-content-center">
        <div class="col-12 col-lg-8">
            <div class="card border-primary shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h2 class="mb-0">{{ $movie['title'] }}</h2>
                </div>
                <div class="card-body">
                    <h4>Regia: <span class="text-secondary">{{ $movie['director'] }}</span></h4>
                    <p class="lead mt-4">{{ $movie['plot'] }}</p>
                    <hr>
                    <a href="{{ route('movies.index') }}" class="btn btn-secondary">Torna alla lista</a>
                </div>
            </div>
        </div>
    </div>
</x-layout>