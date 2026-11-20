<x-layout>
    <div class="container mt-5">
        <h2>Dashboard Writer</h2>

        @if(session('success'))
           <div class="alert alert-success text-dark">{{ session('success') }}</div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger text-dark">{{ session('error') }}</div>
        @endif

        <h4 class="mt-4">Articoli in revisione</h4>
        <x-writer-articles-table :articles="$toReview" />

        <h4 class="mt-4">Articoli accettati</h4>
        <x-writer-articles-table :articles="$accepted" />

        <h4 class="mt-4">Articoli rifiutati</h4>
        <x-writer-articles-table :articles="$rejected" />
    </div>
</x-layout>
