<x-layout>
    @if(session('success'))
        <div class="container mt-3">
            <div class="alert alert-success">{{ session('success') }}</div>
        </div>
    @endif

    <div class="container mt-5">
        <h2 class="mb-4">Dashboard Revisore</h2>

        <x-articles-table :articles="$toReview" title="Da revisionare" />
        <x-articles-table :articles="$accepted" title="Accettati" />
        <x-articles-table :articles="$rejected" title="Rifiutati" />
    </div>
</x-layout>
