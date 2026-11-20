<x-layout>
    <div class="container mt-5">
        <h2 class="mb-4">Dashboard Revisore</h2>

        @if(session('success'))
            <div class="alert alert-success text-dark">{{ session('success') }}</div>
        @endif

        <x-articles-table :articles="$toReview" title="Da revisionare" />

        <x-articles-table :articles="$accepted" title="Accettati" />

        <x-articles-table :articles="$rejected" title="Rifiutati" />

    </div>
</x-layout>
