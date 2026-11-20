<x-layout>
    <div class="container mt-5">
        <h2 class="mb-4">Risultati per: "{{ $query }}"</h2>
        <div style="display: flex; flex-wrap: wrap; gap: 1.5rem; justify-content: center;">
            @forelse($articles as $article)
            <x-article-card :article="$article" />
            @endforelse
        </div>
    </div>
</x-layout>
