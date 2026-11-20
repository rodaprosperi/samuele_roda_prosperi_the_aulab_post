<x-layout>
    <div class="container mt-5">
        <h2 class="mb-4">Articoli nella categoria: {{ $category->name }}</h2>
        <div style="display: flex; flex-wrap: wrap; gap: 1.5rem; justify-content: center;">
            @foreach($articles as $article)
            <x-article-card :article="$article" />
            @endforeach
        </div>
    </div>
</x-layout>
