<x-layout>
    <div class="p-5 mb-4 bg-white rounded-3 border shadow-sm">
      <div class="container-fluid py-5">
        <h1 class="display-5 fw-bold text-primary">Benvenuti nel Blog Cinema</h1>
        <p class="col-md-8 fs-4">Scopri una selezione di film con regista e trama, in una navigazione semplice e pulita.</p>
        <a href="{{ route('movies.index') }}" class="btn btn-primary btn-lg">Scopri i film</a>
      </div>
    </div>
</x-layout>